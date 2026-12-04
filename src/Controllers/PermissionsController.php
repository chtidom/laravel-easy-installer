<?php

namespace Chtidom\LaravelEasyInstaller\Controllers;

use Chtidom\LaravelEasyInstaller\Helpers\MenusHelper;
use Illuminate\Routing\Controller;
use Chtidom\LaravelEasyInstaller\Helpers\PermissionsChecker;

class PermissionsController extends Controller
{

    /**
     * @var PermissionsChecker
     */
    protected $permissions;

    /**
     * @param PermissionsChecker $checker
     */
    public function __construct(PermissionsChecker $checker)
    {
        $this->permissions = $checker;
    }

    /**
     * Display the permissions check page.
     *
     * @return \Illuminate\View\View
     */
    public function getScreen()
    {
        $permissions = $this->permissions->check(
            config('installer.permissions')
        );

        if (!isset($permissions['errors'])){
            MenusHelper::complete('permissions');
        }

        return view('installer::permissions', compact('permissions'));
    }
}
