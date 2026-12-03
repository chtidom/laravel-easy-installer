<?php

namespace Chtidom\LaravelEasyInstaller\Controllers;

use Illuminate\Routing\Controller;
use Chtidom\LaravelEasyInstaller\Helpers\EnvironmentManager;
use Chtidom\LaravelEasyInstaller\Request\EnvironmentRequest;

/**
 * Class EnvironmentController
 * @package Chtidom\LaravelEasyInstaller\Controllers
 */
class EnvironmentController extends Controller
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
     * Display the Environment page.
     *
     * @return \Illuminate\View\View
     */
    public function getScreen()
    {
        $env        = $this->environmentManager->getEnvContent();
        $rows       = explode(PHP_EOL, $env);
        $wanted     = "APP_NAME|APP_LANGUAGE|ADMIN_LOGIN|ADMIN_EMAIL|ADMIN_PASSWORD|ENCRYPTION_KEY|ENCRYPTION_IV";
        $data       = preg_grep("/$wanted/i", $rows);
        $screenData = $this->environmentManager->parseEnvSettings($data);
        return view('installer::environment', compact('screenData'));
    }

    /**
     * @param EnvironmentRequest $request
     * @return string
     */
    public function save(EnvironmentRequest $request)
    {
        $message = $this->environmentManager->saveFile($request, "environment");
        return $message;
    }

}
