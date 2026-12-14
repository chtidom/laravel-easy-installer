<?php

namespace Chtidom\LaravelEasyInstaller\Helpers;

use Chtidom\LaravelEasyInstaller\Helpers\FormSchema;
use Illuminate\Support\Facades\File;

class MenusHelper
{
    private static function path(): string
    {
        return storage_path('installer_progress.json');
    }

    public static function all(): array
    {
        return File::exists(self::path())
            ? (json_decode(File::get(self::path()), true) ?: [])
            : [];
    }

    public static function complete(string $step): void
    {
        $steps = array_unique([...self::all(), $step]);
        File::put(self::path(), json_encode(array_values($steps)));
    }

    public static function isCompleted(string $step): bool
    {
        return in_array($step, self::all(), true);
    }

    public static function reset(): void
    {
        File::delete(self::path());
    }

    public static function getNextStep($currentStep) {
        $arStepsNotCompleted = [];
        foreach (config('installer.steps', []) as $key => $step) {
            if (!$step["showLink"]) continue;
            if (!self::isCompleted($key)) {
                $arStepsNotCompleted[] = $key;
            }
        }

        // si l'étape courante est la dernière non complétée => on redirige sur final
        if (in_array($currentStep, $arStepsNotCompleted) && count($arStepsNotCompleted) == 1){
            return "final";
        } else {
            foreach ($arStepsNotCompleted as $key) {
                if ($key !== $currentStep) {
                    return $key;
                }
            }
        }
    }

    public static function getStep(string $key): ?array
    {
        $config = config('installer.steps');
        return $config[$key];
    }
}