<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IntegrationConfig extends Model
{
    protected $table = 'integration_configs';

    protected $fillable = ['key', 'value'];

    public $timestamps = true;

    /**
     * Get a configuration value by key.
     */
    public static function getValue(string $key, mixed $default = null): mixed
    {
        $config = static::where('key', $key)->first();

        return $config ? $config->value : $default;
    }

    /**
     * Set a configuration value by key.
     */
    public static function setValue(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Get all integration configs as a key-value array.
     */
    public static function getAllConfigs(): array
    {
        return static::pluck('value', 'key')->toArray();
    }
}
