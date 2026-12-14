<?php

namespace Chtidom\LaravelEasyInstaller\Helpers;

use Chtidom\LaravelEasyInstaller\Request\DatabaseTestRequest;
use PDO;
use PDOException;

/**
 * Vérifie que le compte administrateur MySQL peut créer bases et utilisateurs.
 */
class DatabaseConnectionTester
{
    private const REQUIRED_PRIVILEGES = ['CREATE', 'CREATE USER'];

    /**
     * @return array{status: string, message: string}
     */
    public function run(DatabaseTestRequest $request): array
    {
        try {
            $pdo = $this->connect($request);
        } catch (PDOException $e) {
            return $this->result('fail', ['Connexion impossible : ' . e($e->getMessage())]);
        }

        $messages = ['Connexion au serveur OK (' . e($pdo->query('SELECT VERSION()')->fetchColumn()) . ')'];

        $missing = $this->missingPrivileges($pdo);
        $messages[] = $missing
            ? 'Privilèges globaux manquants pour ce compte : ' . implode(', ', $missing) . '.'
            : 'Privilèges OK';

        $messages = array_merge(
            $messages,
            $this->existingDatabases($pdo, [$request->DB_DATABASE, $request->DB_DATABASE_RESERVATION]),
            $this->existingUsers($pdo, [$request->DB_USERNAME, $request->DB_USERNAME_RESERVATION])
        );

        return $this->result($missing ? 'fail' : 'success', $messages);
    }

    private function connect(DatabaseTestRequest $request): PDO
    {
        return new PDO(
            sprintf('mysql:host=%s;port=%d', $request->DB_HOST, $request->DB_PORT),
            $request->db_admin,
            (string) $request->db_admin_password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_TIMEOUT => 5,
            ]
        );
    }

    /** Privilèges manquants (vide = tout est bon). */
    private function missingPrivileges(PDO $pdo): array
    {
        $rows = $pdo->query(
            "SELECT PRIVILEGE_TYPE, IS_GRANTABLE
             FROM information_schema.USER_PRIVILEGES
             WHERE GRANTEE = CONCAT(\"'\", REPLACE(CURRENT_USER(), '@', \"'@'\"), \"'\")"
        )->fetchAll(PDO::FETCH_ASSOC);

        $privileges = array_map(fn ($r) => strtoupper($r['PRIVILEGE_TYPE']), $rows);
        $grantable  = in_array('YES', array_column($rows, 'IS_GRANTABLE'), true);

        $missing = array_values(array_diff(self::REQUIRED_PRIVILEGES, $privileges));

        return $missing ?: ($grantable ? [] : ['GRANT OPTION']);
    }

    private function existingDatabases(PDO $pdo, array $names): array
    {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = ?');

        $warnings = [];
        foreach (array_filter($names) as $name) {
            $stmt->execute([$name]);
            if ($stmt->fetchColumn() > 0) {
                $warnings[] = 'La base « ' . e($name) . ' » existe déjà.';
            }
        }

        return $warnings;
    }

    private function existingUsers(PDO $pdo, array $users): array
    {
        $warnings = [];
        foreach (array_filter($users) as $user) {
            try {
                $stmt = $pdo->prepare('SELECT COUNT(*) FROM mysql.user WHERE User = ?');
                $stmt->execute([$user]);
                if ($stmt->fetchColumn() > 0) {
                    $warnings[] = "L'utilisateur « " . e($user) . " » existe déjà (son mot de passe sera réinitialisé).";
                }
            } catch (PDOException) {
                // Pas le droit de lire mysql.user : on ignore.
            }
        }

        return $warnings;
    }

    private function result(string $status, array $messages): array
    {
        return ['status' => $status, 'message' => implode('<br>', $messages)];
    }
}