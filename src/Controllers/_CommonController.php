<?php

namespace Chtidom\LaravelEasyInstaller\Controllers;

use Chtidom\LaravelEasyInstaller\Helpers\DatabaseManager;
use Chtidom\LaravelEasyInstaller\Helpers\EnvironmentManager;
use Chtidom\LaravelEasyInstaller\Helpers\FormSchema;
use Chtidom\LaravelEasyInstaller\Helpers\MenusHelper;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

/**
 * Socle commun des étapes pilotées par config/installer.php.
 *
 * La vue "installer::{step}" est utilisée si elle existe (pour ajouter du JS ou
 * des blocs spécifiques) ; sinon la vue générique "installer::step".
 */
abstract class _CommonController extends Controller
{
    /**
     * @var EnvironmentManager
     */
    protected $environmentManager;

     /**
     * @var DatabaseManager
     */
    protected $databaseManager;

    public function __construct(EnvironmentManager $environmentManager, DatabaseManager|null $databaseManager = null)
    {
        $this->environmentManager = $environmentManager;
        $this->databaseManager = $databaseManager;
    }

    /** Nom de l'étape : clé de MenusHelper / config('installer.steps'). */
    abstract protected function step(): string;

    /** Données supplémentaires à passer à la vue. */
    protected function extraViewData(): array
    {
        return [];
    }

    public function getScreen()
    {
        $step     = $this->step();
        $config   = MenusHelper::getStep($step);
        $sections = $config['form'] ?? [];

        return view()->first(["installer::{$step}", 'installer::step'], array_merge([
            'step'       => $step,
            'notice'     => $config['notice'] ?? null,
            'sections'   => $sections,
            'screenData' => $this->loadScreenData($sections),
            'nextStep'   => MenusHelper::getNextStep($step),
             // JS généré par le gabarit
            'messagePosition' => $config['message_position'] ?? 'toastr',
            'test'            => $config['test'] ?? false,
            'testRequired'    => FormSchema::testRequiredNames($sections),
            'testError'       => $config['test_error'] ?? [],
            'toastrPosition'  => $config['toastr_position'] ?? null,
        ], $this->extraViewData()));
    }

    protected function saveStep(Request $request)
    {
        return $this->environmentManager->saveFile($request, $this->step());
    }

    /** Lit le .env et ne garde que les champs "env" de l'étape. */
    private function loadScreenData(array $sections): array
    {
        $names = FormSchema::envNames($sections);
        $regex = '/' . implode('|', array_map(fn ($n) => preg_quote($n, '/'), $names)) . '/i';
        $rows  = explode(PHP_EOL, $this->environmentManager->getEnvContent());

        return $this->environmentManager->parseEnvSettings(preg_grep($regex, $rows));
    }
}