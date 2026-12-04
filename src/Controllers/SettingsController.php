<?php

namespace Chtidom\LaravelEasyInstaller\Controllers;

use Illuminate\Routing\Controller;
use Chtidom\LaravelEasyInstaller\Helpers\EnvironmentManager;
use Chtidom\LaravelEasyInstaller\Request\SettingsRequest;

/**
 * Class EnvironmentController
 * @package Chtidom\LaravelEasyInstaller\Controllers
 */
class SettingsController extends Controller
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
        $wanted     = "SHOW_DISABLED_MENUS|TRANSACTION_INTERVAL|TIME_TO_SELECT_CREDIT|DELAY_BEFORE_LOGOUT|TIMELAPSE_START|TIMELAPSE_END|TIMELAPSE_REDUCTION_FACTOR|DELAY_START|DELAY_REDUCTION_FACTOR|BILLING_MODE|RESERVATION_DEFAULT_LANGUAGE|RESERVATION_DEFAULT_TIMEZONE";
        $data       = preg_grep("/$wanted/i", $rows);
        $screenData = $this->environmentManager->parseEnvSettings($data);

        include public_path('booked/config/timezones.php');
        $arTimezones = [];
        foreach ($GLOBALS["APP_TIMEZONES"] as $timezone) {
            $arTimezones[$timezone] = $timezone;
        }
        $arLanguages = [];
        foreach (config("app.languages") as $key => $language){
            $arLanguages[$key."_cfms"] = __($language);
        }
        return view('installer::settings', compact('screenData', 'arTimezones', 'arLanguages'));
    }

    /**
     * @param SettingsRequest $request
     * @return string
     */
    public function save(SettingsRequest $request)
    {
        $message = $this->environmentManager->saveFile($request, "settings");
        return $message;
    }

}
