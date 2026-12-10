<?php

namespace Chtidom\LaravelEasyInstaller\Helpers;

use Illuminate\Support\Facades\File;

class InstalledFileManager
{
    /**
     * Create installed file
     *
     * @return int
     */
    public function create()
    {
        file_put_contents(storage_path('installed'), date("Y-m-d H:i:s"));
    }
}
