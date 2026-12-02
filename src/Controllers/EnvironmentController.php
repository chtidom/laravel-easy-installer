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
        return view('installer::environment');
    }

    /**
     * @param EnvironmentRequest $request
     * @return string
     */
    public function save(EnvironmentRequest $request)
    {

        $message = $this->environmentManager->saveFile($request);
        return $message;

    }

}
