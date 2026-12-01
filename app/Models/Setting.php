<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public const ASSIGNMENT_TIMEOUT_MINUTES = 'assignment_timeout_minutes';

    public const DEFAULT_ASSIGNMENT_TIMEOUT_MINUTES = 60;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'key',
        'value',
    ];

    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = static::find($key);

        return $setting?->value ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => (string) $value],
        );
    }

    public static function assignmentTimeoutMinutes(): int
    {
        return (int) static::get(
            static::ASSIGNMENT_TIMEOUT_MINUTES,
            static::DEFAULT_ASSIGNMENT_TIMEOUT_MINUTES,
        );
    }
}
