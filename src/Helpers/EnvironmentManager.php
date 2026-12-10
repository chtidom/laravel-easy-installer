<?php

namespace Chtidom\LaravelEasyInstaller\Helpers;

use Illuminate\Http\Request;
use RuntimeException;

class EnvironmentManager
{
    protected string $envPath;
    protected string $envExamplePath;

    public function __construct()
    {
        $this->envPath = base_path('.env');
        $this->envExamplePath = base_path('.env.example');
    }

    public function getEnvContent()
    {
        if (!file_exists($this->envPath)) {
            if (file_exists($this->envExamplePath)) {
                copy($this->envExamplePath, $this->envPath);
            } else {
                touch($this->envPath);
            }
        }

        return file_get_contents($this->envPath);
    }

    public function parseEnvSettings(array $lines): array
    {
        $envSetting = [];

        foreach ($lines as $line) {
            if (!preg_match('/^([A-Z0-9_]+)=(.*)$/', trim($line), $m)) {
                continue;
            }

            $value = $m[2];

            if (preg_match('/^"(.*)"$/', $value, $q)) {
                // retire les guillemets et l'échappement
                $value = preg_replace('/\\\\([\\\\"$])/', '$1', $q[1]);
            }

            $envSetting[$m[1]] = $value;
        }

        return $envSetting;
    }

    /** Appelle la méthode {étape}Step() puis écrit son résultat dans le .env */
    public function saveFile(Request $input, $step = null)
    {
        try {
            $method = $step . 'Step';

            if (!method_exists($this, $method)) {
                throw new RuntimeException("Étape d'installation inconnue : {$step}");
            }

            // résolue avant l'écriture : une config incomplète ne modifie rien
            $nextRoute = $this->nextRoute($step);

            $this->writeEnv($this->{$method}($input));
            MenusHelper::complete($step);

            return Reply::redirect(
                route($nextRoute),
                __("installer::messages.{$step}.success")
            );
        } catch (\Throwable $e) {
            return Reply::error('Env Error: ' . $e->getMessage());
        }
    }

    /** Lit le 'nextRoute' de l'étape dans config/installer.php */
    protected function nextRoute(string $step): string
    {
        $next = collect(config('installer.steps'))->firstWhere('key', $step)['nextRoute'] ?? null;

        if (!$next) {
            throw new RuntimeException("'nextRoute' manquant pour l'étape : {$step}");
        }

        return 'LaravelInstaller::' . $next;
    }

    protected function writeEnv(array $settings): void
    {
        $env = $this->getEnvContent();

        foreach ($settings as $key => $value) {
            $line    = $key . '=' . $this->formatEnvValue($value);
            $pattern = '/^' . preg_quote($key, '/') . '=[^\r\n]*/m';

            if (preg_match($pattern, $env)) {
                // callback : évite que les $ soient lus comme des références
                $env = preg_replace_callback($pattern, fn() => $line, $env);
            } else {
                $env = rtrim($env) . PHP_EOL . $line . PHP_EOL;
            }
        }

        if (file_put_contents($this->envPath, $env) === false) {
            throw new RuntimeException("Impossible d'écrire le fichier .env");
        }
    }

    protected function formatEnvValue(?string $value): string
    {
        // échappe \ " et $
        return '"' . addcslashes($value ?? '', '\\"$') . '"';
    }

    /** Raccourci : ['CLE' => valeur du champ CLE] */
    protected function inputs(Request $input, array $keys): array
    {
        $values = [];

        foreach ($keys as $key) {
            $values[$key] = $input->get($key);
        }

        return $values;
    }
}