<?php

namespace Chtidom\LaravelEasyInstaller\Helpers;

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

    public static function isLinkable($step){
        $arSteps = config('installer.steps', []);
        $showLink = collect($arSteps)->firstWhere('key', $step)['showLink'] ?? [];
        $result = collect($showLink)->every(
            fn ($required) => self::isCompleted($required)
        );
        return $result;
    }
}