<?php

namespace Chtidom\LaravelEasyInstaller\Controllers;

use Chtidom\LaravelEasyInstaller\Helpers\InstalledFileManager;
use Chtidom\LaravelEasyInstaller\Helpers\MenusHelper;
use Illuminate\Routing\Controller;

class FinalController extends Controller
{
    /**
     * Update installed file and display finished view.
     *
     * @param InstalledFileManager $fileManager
     * @return \Illuminate\View\View
     */
    public function finish(InstalledFileManager $fileManager)
    {
        $finished = true;
        $nextUrl = null;
        foreach (config('installer.steps', []) as $index => $step) {
            if(!$step["showLink"]) continue;
            if (!MenusHelper::isCompleted($index)) {
                $finished = false;
                // première étape non complète
                if (is_null($nextUrl)) {
                    $nextUrl = route('LaravelInstaller::'.$index);
                }
            }
        }
        if ($finished) {
            $fileManager->create();
            $nextUrl = url("/");
        } 
        return view('installer::finished',compact("finished", "nextUrl"));
    }
}
