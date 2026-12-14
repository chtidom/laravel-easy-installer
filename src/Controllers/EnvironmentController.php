<?php

namespace Chtidom\LaravelEasyInstaller\Controllers;

use Chtidom\LaravelEasyInstaller\Request\EnvironmentRequest;

class EnvironmentController extends _CommonController
{
    protected function step(): string
    {
        return 'environment';
    }

    public function save(EnvironmentRequest $request)
    {
        return $this->saveStep($request);
    }
}