<?php

namespace Chtidom\LaravelEasyInstaller\Controllers;

use Chtidom\LaravelEasyInstaller\Helpers\DatabaseManager;
use Chtidom\LaravelEasyInstaller\Helpers\EnvironmentManager;
use Chtidom\LaravelEasyInstaller\Jobs\CreateDatabasesJob;
use Chtidom\LaravelEasyInstaller\Request\DatabaseRequest;
use Chtidom\LaravelEasyInstaller\Request\DatabaseTestRequest;
use Illuminate\Routing\Controller;
use PDO;

class DatabaseController extends Controller
{

    /**
     * @var DatabaseManager
     */
    private $databaseManager;
     /**
     * @var EnvironmentManager
     */
    protected $environmentManager;

    /**
     * @param DatabaseManager $databaseManager
     */
    public function __construct(DatabaseManager $databaseManager, EnvironmentManager $environmentManager)
    {
        $this->databaseManager = $databaseManager;
        $this->environmentManager = $environmentManager;
    }

    /**
     * Migrate and seed the database.
     *
     * @return \Illuminate\View\View
     */
    public function getScreen()
    {
        $env        = $this->environmentManager->getEnvContent();
        $rows       = explode(PHP_EOL, $env);
        $wanted     = "DB_HOST|DB_PORT|DB_DATABASE|DB_USERNAME|DB_PASSWORD|DB_HOST_RESERVATION|DB_PORT_RESERVATION|DB_DATABASE_RESERVATION|DB_USERNAME_RESERVATION|DB_PASSWORD_RESERVATION";
        $data       = preg_grep("/$wanted/i", $rows);
        $screenData = $this->environmentManager->parseEnvSettings($data);
        return view('installer::database', compact('screenData'));
    }
       
    /**
     * @param DatabaseRequest $request
     * @return string
     */
    public function save(DatabaseRequest $request)
    {
        // Modification du fichier env
        return $this->environmentManager->saveFile($request, "database");
    }

    public function createDatabases(DatabaseRequest $request) 
    {
        // Sometimes migration file and seed files may take more then 30 seconds so we are going to set it 0 that indicates
        // that there is no time limit for execution.
        set_time_limit(0);
        $response = $this->databaseManager->createDatabasesAndSeed($request);
        return $response;   
    }

    public function databasesStatus()
    {
        return response()->json(CreateDatabasesJob::progress());
    }

    public function databasesReset()
    {
        CreateDatabasesJob::forget();
        return response()->json(['status' => 'success']);
    }

    public function test(DatabaseTestRequest $request)
    {
        // 1. Connexion avec le compte administrateur
        try {
            $pdo = new PDO(
                sprintf('mysql:host=%s;port=%d', $request->DB_HOST, $request->DB_PORT),
                $request->db_admin,
                (string) $request->db_admin_password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_TIMEOUT => 5,
                ]
            );
        } catch (\PDOException $e) {
            return response()->json(['status' => 'fail', 'message' => 'Connexion impossible : ' . $e->getMessage()]);
        }

        $lines    = [];
        $warnings = [];

        $version  = $pdo->query('SELECT VERSION()')->fetchColumn();
        $lines[]  = 'Connexion au serveur OK (' . e($version) . ')';

        // 2. Privilèges : il faut pouvoir créer des bases, des utilisateurs et donner des droits
        $stmt = $pdo->query(
            "SELECT PRIVILEGE_TYPE, IS_GRANTABLE
            FROM information_schema.USER_PRIVILEGES
            WHERE GRANTEE = CONCAT(\"'\", REPLACE(CURRENT_USER(), '@', \"'@'\"), \"'\")"
        );
        $privs = [];
        $grantable = false;
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $privs[] = strtoupper($row['PRIVILEGE_TYPE']);
            if ($row['IS_GRANTABLE'] === 'YES') {
                $grantable = true;
            }
        }

        $missing = array_diff(['CREATE', 'CREATE USER'], $privs);
        $canAdmin = empty($missing) && $grantable;

        if (!$canAdmin) {
            $needed = $missing ?: ['GRANT OPTION'];
            $warnings[] = 'Privilèges globaux manquants pour ce compte : ' . implode(', ', $needed) . '.';
        } else {
            $lines[] = "Privilèges OK";
        }


        // 3. Bases et utilisateurs déjà présents (informatif)
        $dbNames = array_filter([
            $request->DB_DATABASE,
            $request->DB_DATABASE_RESERVATION,
        ]);
        foreach ($dbNames as $name) {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = ?');
            $stmt->execute([$name]);
            if ($stmt->fetchColumn() > 0) {
                $warnings[] = "La base « " . e($name) . " » existe déjà.";
            }
        }

        $users = array_filter([$request->DB_USERNAME, $request->DB_USERNAME_RESERVATION]);
        foreach ($users as $u) {
            try {
                $stmt = $pdo->prepare('SELECT COUNT(*) FROM mysql.user WHERE User = ?');
                $stmt->execute([$u]);
                if ($stmt->fetchColumn() > 0) {
                    $warnings[] = "L'utilisateur « " . e($u) . " » existe déjà (son mot de passe sera réinitialisé).";
                }
            } catch (\PDOException $e) {
                // pas le droit de lire mysql.user : on ignore
            }
        }

        $status = $canAdmin ? 'success' : 'fail';

        return response()->json([
            'status'  => $status,
            'message' => implode('<br>', array_merge($lines, $warnings)),
        ]);
    }
}
