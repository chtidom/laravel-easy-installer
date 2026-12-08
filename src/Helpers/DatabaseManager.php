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
                    'label'    => 'CFMS',
                    'name'     => $request->DB_DATABASE,
                    'user'     => $request->DB_USERNAME,
                    'password' => $request->DB_PASSWORD,
                    'schema'   => "$dir/cfms_accounting.sql",
                    'data'     => [
                        "$dir/cfms_accounting_data.sql",
                        "$dir/cfms_accounting_admin.sql"
                    ],
                    'fill'     => "$dir/cfms_accounting_test_data.sql",
                ],
                [
                    'label'    => 'Réservation',
                    'name'     => $request->DB_DATABASE_RESERVATION,
                    'user'     => $request->DB_USERNAME_RESERVATION,
                    'password' => $request->DB_PASSWORD_RESERVATION,
                    'schema'   => "$dir/cfms_reservation.sql",
                    'data'     => [
                        "$dir/cfms_reservation_data.sql",
                        "$dir/cfms_reservation_admin.sql"
                    ],
                    'fill'     => "$dir/cfms_reservation_test_data.sql",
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
     * Seed the database.
     *
     * @return array
     */
    private function seed()
    {

        return $this->response(trans('installer::installer_messages.database.seeded'), 'success');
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
