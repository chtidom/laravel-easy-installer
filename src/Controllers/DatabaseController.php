<?php

namespace Chtidom\LaravelEasyInstaller\Controllers;

use Chtidom\LaravelEasyInstaller\Helpers\DatabaseConnectionTester;
use Chtidom\LaravelEasyInstaller\Jobs\CreateDatabasesJob;
use Chtidom\LaravelEasyInstaller\Request\DatabaseRequest;
use Chtidom\LaravelEasyInstaller\Request\DatabaseTestRequest;

class DatabaseController extends _CommonController
{
    protected function step(): string
    {
        return 'database';
    }

    public function save(DatabaseRequest $request)
    {
        return $this->saveStep($request);
    }

    public function createDatabases(DatabaseRequest $request)
    {
        // La migration et le seed peuvent dépasser 30 s : pas de limite de temps.
        set_time_limit(0);

        return $this->databaseManager->createDatabasesAndSeed($request);
    }

    public function databasesStatus()
    {
        return response()->json(CreateDatabasesJob::progress());
    }

    public function databasesReset()
    {
        CreateDatabasesJob::forget();

        return response()->json(['status' => 'success']);
    }

    public function test(DatabaseTestRequest $request, DatabaseConnectionTester $tester)
    {
        return response()->json($tester->run($request));
    }
}