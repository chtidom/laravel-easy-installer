<?php

namespace Chtidom\LaravelEasyInstaller\Controllers;

use Chtidom\LaravelEasyInstaller\Helpers\EnvironmentManager;
use Chtidom\LaravelEasyInstaller\Request\LdapRequest;
use Illuminate\Routing\Controller;

class LdapController extends Controller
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
        $wanted     = "LDAP_HOST|LDAP_PORT|LDAP_PROTOCOL|LDAP_PROTOCOL_VERSION|LDAP_BASE_NAME|LDAP_GROUP|LDAP_ADMIN_USERNAME|LDAP_ADMIN_PASSWORD";
        $data       = preg_grep("/$wanted/i", $rows);
        $screenData = $this->environmentManager->parseEnvSettings($data);
        return view('installer::ldap', compact("screenData"));
    }
           
    /**
     * @param LdapRequest $request
     * @return string
     */
    public function save(LdapRequest $request)
    {
        // Modification du fichier env
        $message = $this->environmentManager->saveFile($request, "ldap");
        return $message;       
    }
}
