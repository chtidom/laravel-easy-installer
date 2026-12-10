<?php

namespace Chtidom\LaravelEasyInstaller\Helpers;

use Chtidom\LaravelEasyInstaller\Jobs\CreateDatabasesJob;
use Chtidom\LaravelEasyInstaller\Request\DatabaseRequest;
use Exception;

class DatabaseManager
{
    /**
     * Creates the databases.
     *
     * @return array
     */
    public function createDatabasesAndSeed(DatabaseRequest $request)
    {
        try {
            if ((CreateDatabasesJob::progress()['state'] ?? '') === 'running') {
                return response()->json(['status' => 'fail', 'message' => 'Un traitement est déjà en cours.'], 409);
            }
            $dir = base_path('database/install');
            $databases = [
                [
                    'label'    => 'database',
                    'name'     => $request->DB_DATABASE,
                    'user'     => $request->DB_USERNAME,
                    'password' => $request->DB_PASSWORD,
                    'schema'   => "$dir/dump_schema.sql",
                    'admin'    => "$dir/dump_admin.sql",
                    'data'     => "$dir/dump_data.sql",
                    'test'     => "$dir/dump_test_data.sql",
                ],
            ];

            // Évite que le polling voie un état "idle" entre la réponse et le démarrage du job
            CreateDatabasesJob::report('running', 'Démarrage…', 0);
            CreateDatabasesJob::dispatchAfterResponse(
                [
                    'host'     => $request->DB_HOST,
                    'port'     => (int) $request->DB_PORT,
                    'user'     => $request->db_admin,
                    'password' => (string) $request->db_admin_password,
                ],
                $databases,
                $request->input('FILL_DATABASE') === '1'
            );

            return response()->json(['status' => 'success', 'message' => 'Traitement lancé']);
        } catch (Exception $e) {
            return $this->response($e->getMessage());
        }
    }

    /**
     * Return a formatted error messages.
     *
     * @param $message
     * @param string $status
     * @return array
     */
    private function response($message, $status = 'danger')
    {
        return array(
            'status' => $status,
            'message' => $message
        );
    }
}
