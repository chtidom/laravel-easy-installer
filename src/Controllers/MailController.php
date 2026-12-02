<?php

namespace Chtidom\LaravelEasyInstaller\Controllers;

use Illuminate\Routing\Controller;
use Chtidom\LaravelEasyInstaller\Helpers\EnvironmentManager;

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
        return view('installer::mail');
    }
}
