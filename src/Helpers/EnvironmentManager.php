<?php

namespace Chtidom\LaravelEasyInstaller\Helpers;

use Exception;
use Illuminate\Http\Request;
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

    /**
     * Save the edited content to the file.
     *
     * @param Request $input
     * @return string
     */
    public function saveFile(Request $input)
    {
        try {
            $message = __('installer::messages.environment.success');

            $default_language = $input->get("default_language");
            $application_name = $input->get('application_name');
            $crypting_key = $input->get('crypting_key');
            $init_crypting_vector = $input->get('init_crypting_vector');
            $application_admin_id = $input->get('application_admin_id');
            $application_admin_mail = $input->get('application_admin_mail');
            $application_admin_password = $input->get('application_admin_password');

            // Cryptage du mdp
            $ciphertext_raw = openssl_encrypt($application_admin_password, "AES-128-CTR", $crypting_key, OPENSSL_RAW_DATA, $init_crypting_vector);
            $hmac = hash_hmac('sha256', $ciphertext_raw, $crypting_key, true);
            $application_admin_password = base64_encode( $init_crypting_vector.$hmac.$ciphertext_raw );

            $envSetting = [
                'APP_NAME'          => Str::wrap($application_name, '"'),
                'APP_LANGUAGE'      => Str::wrap($default_language, '"'),
                'ADMIN_LOGIN'       => Str::wrap($application_admin_id, '"') ,
                'ADMIN_EMAIL'       => Str::wrap($application_admin_mail, '"'),
                'ADMIN_PASSWORD'    => Str::wrap($application_admin_password, '"')
            ];
            $env = $this->getEnvContent();
            $rows       = explode(PHP_EOL, $env);
            $unwanted   = "APP_NAME|APP_LANGUAGE|ADMIN_LOGIN|ADMIN_EMAIL|ADMIN_PASSWORD";
            $cleanArray = preg_grep("/$unwanted/i", $rows, PREG_GREP_INVERT);
            $cleanString = implode(PHP_EOL, $cleanArray);
            $env = $cleanString.PHP_EOL.implode(PHP_EOL, array_map(
                fn($key, $value) => "{$key}={$value}",
                array_keys($envSetting),
                array_values($envSetting)
            ));

            try {
                file_put_contents($this->envPath, $env);
                $message = __('installer::messages.environment.success');
            } catch (Exception $e) {
                $message = __('installer::messages.environment.errors');
            }

            return Reply::redirect(route('LaravelInstaller::database'), $message);
        } catch (\Exception $e) {
            return Reply::error('Env Error: ' . $e->getMessage());
        }
    }
}
