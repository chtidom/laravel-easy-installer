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
