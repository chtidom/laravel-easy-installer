<?php

namespace Chtidom\LaravelEasyInstaller\Controllers;

use Chtidom\LaravelEasyInstaller\Helpers\EnvironmentManager;
use Chtidom\LaravelEasyInstaller\Request\MailRequest;
use Illuminate\Routing\Controller;

class MailController extends Controller
{

    /**
     * @var EnvironmentManager
     */
    protected $environmentManager;

    /**
     * @param EnvironmentManager $environmentManager
     */
    public function __construct(EnvironmentManager $environmentManager)
    {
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
        $wanted     = "MAIL_MAILER|MAIL_HOST|MAIL_PORT|MAIL_USERNAME|MAIL_PASSWORD|MAIL_ENCRYPTION|MAIL_FROM_ADDRESS|MAIL_FROM_NAME|MAIL_DEBUG_TO";
        $data       = preg_grep("/$wanted/i", $rows);
        $screenData = $this->environmentManager->parseEnvSettings($data);
        return view('installer::mail', compact("screenData"));
    }

    public function test(MailRequest $request)
    {
        try {
            $service    = $request->MAIL_MAILER;
            $host       = $request->MAIL_HOST;
            $port       = (int) $request->MAIL_PORT;
            $user       = (string) $request->MAIL_USERNAME;
            $pass       = (string) $request->MAIL_PASSWORD;
            $encryption = $request->MAIL_ENCRYPTION;

            // ---- Service d'ENVOI : SMTP ----
            $transport = ($encryption === 'ssl') ? 'ssl://' : '';
            $timeout   = 5;

            $socket = @fsockopen($transport . $host, $port, $errno, $errstr, $timeout);
            if (!$socket) {
                return response()->json([
                    'status'  => 'fail',
                    'message' => "Connexion à $host:$port impossible : $errstr ($errno)",
                ]);
            }
            stream_set_timeout($socket, $timeout);

            // Bannière 220
            $banner = $this->readSmtpLine($socket);
            if (!str_starts_with($banner, '220')) {
                fclose($socket);
                return response()->json(['status' => 'fail', 'message' => "Réponse inattendue du serveur : $banner"]);
            }

            // EHLO
            $this->smtpCommand($socket, 'EHLO ' . parse_url(config('app.url') ?: 'localhost', PHP_URL_HOST));
            $ehlo = $this->collectSmtpReply($socket);

            // STARTTLS si demandé et supporté
            if ($encryption === 'tls') {
                if (!str_contains($ehlo, 'STARTTLS')) {
                    fclose($socket);
                    return response()->json(['status' => 'fail', 'message' => 'Le serveur ne supporte pas STARTTLS.']);
                }
                $this->smtpCommand($socket, 'STARTTLS');
                $reply = $this->readSmtpLine($socket);
                if (!str_starts_with($reply, '220')) {
                    fclose($socket);
                    return response()->json(['status' => 'fail', 'message' => "STARTTLS a échoué : $reply"]);
                }
                if (!@stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                    fclose($socket);
                    return response()->json(['status' => 'fail', 'message' => 'Négociation TLS impossible.']);
                }
                // Re-EHLO après TLS
                $this->smtpCommand($socket, 'EHLO localhost');
                $ehlo = $this->collectSmtpReply($socket);
            }

            // AUTH LOGIN si un compte est saisi
            if ($user !== '') {
                if (!str_contains($ehlo, 'AUTH')) {
                    fclose($socket);
                    return response()->json(['status' => 'fail', 'message' => 'Le serveur ne propose pas d\'authentification.']);
                }
                $this->smtpCommand($socket, 'AUTH LOGIN');
                $this->smtpCommand($socket, base64_encode($user));
                $reply = $this->smtpCommand($socket, base64_encode($pass));
                if (!str_starts_with($reply, '235')) {
                    fclose($socket);
                    return response()->json(['status' => 'fail', 'message' => "Authentification refusée : $reply"]);
                }
            }

            $this->smtpCommand($socket, 'QUIT');
            fclose($socket);

            return response()->json(['status' => 'success', 'message' => 'Connexion SMTP OK' . ($user !== '' ? ' (authentifiée)' : '')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Connexion mail impossible à tester : ' . $e->getMessage()]);
        }
    }

    /** Lit une ligne de réponse SMTP. */
    private function readSmtpLine($socket): string
    {
        $line = fgets($socket, 1024);
        return $line === false ? '' : trim($line);
    }

    /** Envoie une commande et lit la dernière ligne de réponse. */
    private function smtpCommand($socket, string $command): string
    {
        fwrite($socket, $command . "\r\n");
        return $this->readSmtpLine($socket);
    }

    /** Lit la réponse multi-lignes complète d'un EHLO. */
    private function collectSmtpReply($socket): string
    {
        $reply = '';
        while (($line = fgets($socket, 1024)) !== false) {
            $reply .= $line;
            if (isset($line[3]) && $line[3] === ' ') {
                break;
            }
        }
        return $reply;
    }

    /**
     * @param MailRequest $request
     * @return string
     */
    public function save(MailRequest $request)
    {
        // Modification du fichier env
        $message = $this->environmentManager->saveFile($request, "mail");
        return $message;       
    }
}
