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
        foreach (config('installer.steps', []) as $index => $step) {
            if(!$index) continue;
            if (!MenusHelper::isCompleted($step["key"])) {
                $finished = false;
            }
        }
        if ($finished) {
            $fileManager->create();
            return view('installer::finished');
        }

        
    }
}
