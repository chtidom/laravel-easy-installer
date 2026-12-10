<?php

namespace Chtidom\LaravelEasyInstaller\Helpers;

use Chtidom\LaravelEasyInstaller\Helpers\MenusHelper;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Encryption\Encrypter;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class EnvironmentManager
{
    /**
     * @var string
     */
    private $envPath;

    /**
     * @var string
     */
    private $envExamplePath;

    /**
     * Set the .env and .env.example paths.
     */
    public function __construct()
    {
        $this->envPath = base_path('.env');
        $this->envExamplePath = base_path('.env.example');
    }

    /**
     * Get the content of the .env file.
     *
     * @return string
     */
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

    private function formatEnvValue(?string $value): string
    {
        // échappe \ " et $
        return '"' . addcslashes($value ?? '', '\\"$') . '"';
    }

    /**
     * Save the edited content to the file.
     *
     * @param Request $input
     * @return string
     */
    public function saveFile(Request $input, $step = null)
    {
        try {
            $message = __('installer::messages.environment.success');
            $envSetting = [];
            $route = null;
            $successMessage = "";
            $errorMessage = "";

            if ($step == "environment"){
                $default_language = $input->get("APP_LANGUAGE");
                $application_name = $input->get('APP_NAME');
                $crypting_key = $input->get('ENCRYPTION_KEY');
                $init_crypting_vector = $input->get('ENCRYPTION_IV');
                $application_admin_id = $input->get('ADMIN_LOGIN');
                $application_admin_mail = $input->get('ADMIN_EMAIL');
                $application_admin_password = $input->get('ADMIN_PASSWORD');

                // Cryptage du mdp
                $ciphertext_raw = openssl_encrypt($application_admin_password, "AES-128-CTR", $crypting_key, OPENSSL_RAW_DATA, $init_crypting_vector);
                $hmac = hash_hmac('sha256', $ciphertext_raw, $crypting_key, true);
                $application_admin_password = base64_encode( $init_crypting_vector.$hmac.$ciphertext_raw );

                $envSetting = [
                    'FQDN_CFMS'      => str_replace($_SERVER["REQUEST_SCHEME"]."://", "", $_SERVER["HTTP_ORIGIN"]),
                    'HTTP_PROTOCOL'  => $_SERVER["REQUEST_SCHEME"],
                    'APP_NAME'       => $application_name,
                    'APP_LANGUAGE'   => $default_language,
                    'APP_KEY'        => 'base64:' . base64_encode(Encrypter::generateKey(config('app.cipher'))),
                    'ADMIN_LOGIN'    => $application_admin_id,
                    'ADMIN_EMAIL'    => $application_admin_mail,
                    'ADMIN_PASSWORD' => $application_admin_password,
                    'ENCRYPTION_KEY' => $crypting_key,
                    'ENCRYPTION_IV'  => $init_crypting_vector
                ];

                MenusHelper::complete('environment');
                // Prépare les données pour insertion dans les db CFMS et booked
                $sql = "INSERT INTO
                    `users`
                VALUES (
                        1,'".
                        $application_admin_id."',
                        '".bcrypt($input->get('ADMIN_PASSWORD'))."',
                        'Admin',
                        'CFMS',
                        '".$application_admin_mail."',
                        NOW(),
                        NOW(),
                        NULL
                    );";
                $path = database_path('install/cfms_accounting_admin.sql');
                File::ensureDirectoryExists(dirname($path));
                File::put($path, $sql);

                $salt = Str::random(8);
                $encryptedPassword = sha1($input->get('ADMIN_PASSWORD') . $salt);
                $sql = "REPLACE INTO
                    `users`
                VALUES (
                        1,
                        'Admin',
                        'Booked',
                        '".$application_admin_id."',
                        '".$application_admin_mail."',
                        '".$encryptedPassword."',
                        '".$salt."',
                        NULL,
                        NULL,
                        NULL,
                        'Europe/Paris',
                        '".$default_language."_cfms',
                        2,
                        NOW(),
                        NOW(),
                        NOW(),
                        1,
                        NULL,
                        NULL,
                        '".Str::random(20)."',
                        0,
                        NULL,
                        0.00,
                        NULL
                    );";
                $path = database_path('install/cfms_reservation_admin.sql');
                File::ensureDirectoryExists(dirname($path));
                File::put($path, $sql);

                $route = 'LaravelInstaller::settings';
                $successMessage = __('installer::messages.environment.success');
                $errorMessage = __('installer::messages.environment.errors');
            } elseif ($step == "settings"){
                $envSetting = [
                    'SHOW_DISABLED_MENUS'           => $input->get("SHOW_DISABLED_MENUS"),
                    'TRANSACTION_INTERVAL'          => $input->get("TRANSACTION_INTERVAL"),
                    'TIME_TO_SELECT_CREDIT'         => $input->get("TIME_TO_SELECT_CREDIT"),
                    'DELAY_BEFORE_LOGOUT'           => $input->get("DELAY_BEFORE_LOGOUT"),
                    'TIMELAPSE_START'               => $input->get("TIMELAPSE_START"),
                    'TIMELAPSE_END'                 => $input->get("TIMELAPSE_END"),
                    'TIMELAPSE_REDUCTION_FACTOR'    => $input->get("TIMELAPSE_REDUCTION_FACTOR"),
                    'DELAY_START'                   => $input->get("DELAY_START"),
                    'DELAY_REDUCTION_FACTOR'        => $input->get("DELAY_REDUCTION_FACTOR"),
                    'BILLING_MODE'                  => $input->get("BILLING_MODE"),
                    'RESERVATION_DEFAULT_LANGUAGE'  => $input->get("RESERVATION_DEFAULT_LANGUAGE"),
                    'RESERVATION_DEFAULT_TIMEZONE'  => $input->get("RESERVATION_DEFAULT_TIMEZONE"),
                ];
                MenusHelper::complete('settings');
                $route = 'LaravelInstaller::database';
                $successMessage = __('installer::messages.settings.success');
                $errorMessage = __('installer::messages.settings.errors');
            } elseif ($step == "database"){
                $envSetting = [
                    'DB_HOST'                   => $input->get("DB_HOST"),
                    'DB_PORT'                   => $input->get("DB_PORT"),
                    'DB_DATABASE'               => $input->get("DB_DATABASE"),
                    'DB_USERNAME'               => $input->get("DB_USERNAME"),
                    'DB_PASSWORD'               => $input->get("DB_PASSWORD"),
                    'DB_HOST_RESERVATION'       => $input->get("DB_HOST"),
                    'DB_PORT_RESERVATION'       => $input->get("DB_PORT"),
                    'DB_DATABASE_RESERVATION'   => $input->get("DB_DATABASE_RESERVATION"),
                    'DB_USERNAME_RESERVATION'   => $input->get("DB_USERNAME_RESERVATION"),
                    'DB_PASSWORD_RESERVATION'   => $input->get("DB_PASSWORD_RESERVATION")
                ];
                MenusHelper::complete('database');
                $route = 'LaravelInstaller::ldap';
                $successMessage = __('installer::messages.database.success');
                $errorMessage = __('installer::messages.database.errors');
            } elseif ($step == "ldap"){
                $envSetting = [
                    'LDAP_HOST'             => $input->get("LDAP_HOST"),
                    'LDAP_PORT'             => $input->get("LDAP_PORT"),
                    'LDAP_PROTOCOL'         => $input->get("LDAP_PROTOCOL"),
                    'LDAP_PROTOCOL_VERSION' => $input->get("LDAP_PROTOCOL_VERSION"),
                    'LDAP_BASE_NAME'        => $input->get("LDAP_BASE_NAME"),
                    'LDAP_GROUP'            => $input->get("LDAP_GROUP"),
                    'LDAP_ADMIN_USERNAME'   => $input->get("LDAP_ADMIN_USERNAME"),
                    'LDAP_ADMIN_PASSWORD'   => $input->get("LDAP_ADMIN_PASSWORD")
                ];
                MenusHelper::complete('ldap');
                $route = 'LaravelInstaller::mail';
                $successMessage = __('installer::messages.ldap.success');
                $errorMessage = __('installer::messages.ldap.errors');
            } elseif ($step == "mail"){
                $envSetting = [
                    'MAIL_MAILER'       => $input->get("MAIL_MAILER"),
                    'MAIL_HOST'         => $input->get("MAIL_HOST"),
                    'MAIL_PORT'         => $input->get("MAIL_PORT"),
                    'MAIL_FROM_ADDRESS' => $input->get("MAIL_FROM_ADDRESS"),
                    'MAIL_FROM_NAME'    => $input->get("MAIL_FROM_NAME"),
                    'MAIL_DEBUG_TO'     => $input->get("MAIL_DEBUG_TO"),
                    'MAIL_USERNAME'     => $input->get("MAIL_USERNAME"),
                    'MAIL_PASSWORD'     => $input->get("MAIL_PASSWORD"),
                    'MAIL_ENCRYPTION'   => $input->get("MAIL_ENCRYPTION")
                ];
                MenusHelper::complete('mail');
                $route = 'LaravelInstaller::final';
                $successMessage = __('installer::messages.mail.success');
                $errorMessage = __('installer::messages.mail.errors');
            }
            $env    = $this->getEnvContent();

            foreach ($envSetting as $key => $value) {
                $line    = $key . '=' . $this->formatEnvValue($value);
                $pattern = '/^' . preg_quote($key, '/') . '=[^\r\n]*/m';

                if (preg_match($pattern, $env)) {
                    // callback : évite que les $ soient lus comme des références
                    $env = preg_replace_callback($pattern, fn() => $line, $env);
                } else {
                    $env = rtrim($env) . PHP_EOL . $line . PHP_EOL;
                }
            }

            try {
                file_put_contents($this->envPath, $env);
                $message = $successMessage;
            } catch (Exception $e) {
                $message = $errorMessage." ".$e->getMessage();
            }

            return Reply::redirect(route($route), $message);
        } catch (\Exception $e) {
            return Reply::error('Env Error: ' . $e->getMessage());
        }
    }
}
