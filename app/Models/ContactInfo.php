<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInfo extends Model
{
    protected $table = 'contact_info';
    protected $fillable = ['key', 'value', 'label'];

    public static function get(string $key, $default = null)
    {
        $info = static::where('key', $key)->first();
        return $info ? $info->value : $default;
    }

    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
