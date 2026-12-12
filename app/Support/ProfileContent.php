<?php

namespace App\Support;

class ProfileContent
{
    public static function fields(): array
    {
        return array_merge(...array_column(config('profile.sections'), 'fields'));
    }

    public static function text($settings, string $key): string
    {
        return (string) ($settings['profile_'.$key] ?? self::fields()[$key]['default'] ?? '');
    }
}
