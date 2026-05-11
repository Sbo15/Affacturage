<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlatformSetting extends Model
{
    protected $guarded = ['id'];

    public static function get(string $key, $default = null)
    {
        return self::query()->where('key', $key)->value('value') ?? $default;
    }

    public static function put(string $key, $value, string $group = 'general', string $type = 'string'): self
    {
        return self::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group, 'type' => $type]
        );
    }
}
