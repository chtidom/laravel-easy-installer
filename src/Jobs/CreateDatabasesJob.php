<?php

namespace Chtidom\LaravelEasyInstaller\Jobs;

use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Cache;
use PDO;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

class CreateDatabasesJob
{
    use Dispatchable; // pas de ShouldQueue : exécution dans le process, sans worker

    public const CACHE_KEY = 'installer.db_progress';

    /**
     * @param array $server    ['host','port','user','password'] (compte admin, jamais persisté)
     * @param array $databases [['label','name','user','password','schema'=>chemin,'data'=>chemin|null], ...]
     * @param bool  $fill      pour charger aussi les données
     */
    public function __construct(
        private array $server,
        private array $databases,
        private bool $fill
    ) {}

    // ---------- Progression (cache "file", indépendant de la base) ----------

    public static function progress(): array
    {
        return Cache::store('file')->get(self::CACHE_KEY, ['state' => 'idle', 'message' => '', 'percent' => 0]);
    }

    public static function report(string $state, string $message, int $percent = 0): void
    {
        Cache::store('file')->put(self::CACHE_KEY, compact('state', 'message', 'percent'), 3600);
    }

    public static function forget(): void
    {
        Cache::store('file')->forget(self::CACHE_KEY);
    }

    // ---------- Exécution ----------

    public function handle(): void
    {
        set_time_limit(0);
        ignore_user_abort(true);

        try {
            $this->checkFiles();

            $pdo = new PDO(
                sprintf('mysql:host=%s;port=%d;charset=utf8mb4', $this->server['host'], $this->server['port']),
                $this->server['user'],
                $this->server['password'],
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 10]
            );

            $count = count($this->databases);
            foreach ($this->databases as $i => $db) {
                $base = (int) floor($i / $count * 100);
                $span = 100 / $count;
                $pct  = fn (float $f) => (int) floor($base + $span * $f);

                $this->report2("Base « {$db['label']} » : création de la base…", $pct(0.1));
                $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$db['name']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

                $this->report2("Base « {$db['label']} » : création de l'utilisateur…", $pct(0.3));
                $this->createUser($pdo, $db);

                if ($this->hasTables($pdo, $db['name'])) {
                    $this->report2("Base « {$db['label']} » : tables déjà présentes, import ignoré.", $pct(0.8));
                } else {
                    $this->report2("Base « {$db['label']} » : import de la structure…", $pct(0.5));
                    $this->importDump($db['name'], $db['schema']);

                    if (!empty($db["data"])) {
                        $this->report2("Base « {$db['label']} » : import des données de base…", $pct(0.6));
                        $this->importDump($db['name'], $db["data"]);
                    }

                    if (!empty($db['admin'])) {
                        $this->report2("Base « {$db['label']} » : création des comptes admin…", $pct(0.7));
                        $this->importDump($db['name'], $db['admin']);
                    }

                    if (!empty($db['fill'])) {
                        $this->report2("Base « {$db['label']} » : import des données du jeu de test…", $pct(0.8));
                        $this->importDump($db['name'], $db['fill']);
                    }
                }

                $this->report2("Base « {$db['label']} » : vérification de la connexion…", $pct(0.9));
                $this->verifyUser($db);
            }   
            self::report('done', 'Bases et utilisateurs créés.', 100);
            sleep(1);
        } catch (\Throwable $e) {
            self::report('error', $e->getMessage(), 0);
        }
    }

    private function report2(string $message, int $percent): void
    {
        self::report('running', $message, $percent);
    }

    /** Échoue tôt, avant de toucher à la base, si un dump manque. */
    private function checkFiles(): void
    {
        foreach ($this->databases as $db) {
            foreach (array_filter([$db['schema'], $db['admin'], $db["data"], $this->fill ? $db['fill'] : null]) as $file) {
                if (!is_file($file) || !is_readable($file)) {
                    throw new \RuntimeException("Dump introuvable ou illisible : $file");
                }
            }
        }
    }

    /** Hôte du compte applicatif : local si le serveur est local, sinon %. */
    private function grantHost(): string
    {
        return in_array($this->server['host'], ['localhost', '127.0.0.1', '::1'], true) ? 'localhost' : '%';
    }

    private function createUser(PDO $pdo, array $db): void
    {
        $h   = $this->grantHost();
        $pwd = $pdo->quote($db['password']);

        // Les identifiants ont été validés (regex) avant d'arriver ici
        $pdo->exec("CREATE USER IF NOT EXISTS '{$db['user']}'@'$h' IDENTIFIED BY $pwd");
        $pdo->exec("ALTER USER '{$db['user']}'@'$h' IDENTIFIED BY $pwd");
        $pdo->exec("GRANT ALL PRIVILEGES ON `{$db['name']}`.* TO '{$db['user']}'@'$h'");
        $pdo->exec('FLUSH PRIVILEGES');
    }

    private function hasTables(PDO $pdo, string $name): bool
    {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = ?');
        $stmt->execute([$name]);
        return $stmt->fetchColumn() > 0;
    }

    private function importDump(string $dbName, string $file): void
    {
        $pdo = new PDO(
            sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $this->server['host'], $this->server['port'], $dbName),
            $this->server['user'],
            $this->server['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true]
        );

        $fh = fopen($file, 'r');
        if (!$fh) {
            throw new \RuntimeException("Impossible d'ouvrir " . basename($file));
        }

        $delimiter = ';';
        $buffer    = '';
        $lineNo    = 0;

        try {
            $pdo->exec('SET FOREIGN_KEY_CHECKS=0');

            while (($line = fgets($fh)) !== false) {
                $lineNo++;
                $trim = trim($line);

                // Commentaires et lignes vides (hors commentaires conditionnels /*! ... */)
                if ($buffer === '' && ($trim === '' || str_starts_with($trim, '--') || (str_starts_with($trim, '/*') && !str_starts_with($trim, '/*!') && str_ends_with($trim, '*/')) || str_starts_with($trim, '#'))) {
                    continue;
                }

                if (preg_match('/^DELIMITER\s+(\S+)\s*$/i', $trim, $m)) {
                    $delimiter = $m[1];
                    continue;
                }

                $buffer .= $line;

                if (str_ends_with(rtrim($buffer), $delimiter)) {
                    $sql = substr(rtrim($buffer), 0, -strlen($delimiter));
                    $buffer = '';
                    if (trim($sql) !== '') {
                        try {
                            $pdo->exec($sql);
                        } catch (\PDOException $e) {
                            throw new \RuntimeException(basename($file) . " (ligne $lineNo) : " . $e->getMessage());
                        }
                    }
                }
            }

            $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
        } finally {
            fclose($fh);
        }
    }

    /** Se connecte avec le compte applicatif : valide le mot de passe et les droits. */
    private function verifyUser(array $db): void
    {
        try {
            $pdo = new PDO(
                sprintf('mysql:host=%s;port=%d;dbname=%s', $this->server['host'], $this->server['port'], $db['name']),
                $db['user'],
                $db['password'],
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 5]
            );
            $pdo->query('SELECT 1');
        } catch (\PDOException $e) {
            throw new \RuntimeException("L'utilisateur « {$db['user']} » ne peut pas se connecter à {$db['name']} : " . $e->getMessage());
        }
    }
}