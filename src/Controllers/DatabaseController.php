<?php

namespace Chtidom\LaravelEasyInstaller\Controllers;

use Chtidom\LaravelEasyInstaller\Helpers\DatabaseManager;
use Chtidom\LaravelEasyInstaller\Helpers\EnvironmentManager;
use Chtidom\LaravelEasyInstaller\Request\DatabaseRequest;
use Illuminate\Routing\Controller;

class DatabaseController extends Controller
{

    /**
     * @var DatabaseManager
     */
    private $databaseManager;
     /**
     * @var EnvironmentManager
     */
    protected $environmentManager;

    /**
     * @param DatabaseManager $databaseManager
     */
    public function __construct(DatabaseManager $databaseManager, EnvironmentManager $environmentManager)
    {
        $this->databaseManager = $databaseManager;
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
        $wanted     = "DB_HOST|DB_PORT|DB_DATABASE|DB_USERNAME|DB_PASSWORD|DB_HOST_RESERVATION|DB_PORT_RESERVATION|DB_DATABASE_RESERVATION|DB_USERNAME_RESERVATION|DB_PASSWORD_RESERVATION";
        $data       = preg_grep("/$wanted/i", $rows);
        $screenData = $this->environmentManager->parseEnvSettings($data);
        return view('installer::database', compact('screenData'));
    }
       
    /**
     * @param DatabaseRequest $request
     * @return string
     */
    public function save(DatabaseRequest $request)
    {
        // Modification du fichier env
        $message = $this->environmentManager->saveFile($request, "database");
        return $message;

        // Sometimes migration file and seed files may take more then 30 seconds so we are going to set it 0 that indicates
        // that there is no time limit for execution.
        set_time_limit(0);
        $response = $this->databaseManager->migrateAndSeed($request);
        return $response;
        
    }
}
