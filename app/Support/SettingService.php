<?php

namespace App\Support;

use App\Models\Setting;

class SettingService
{
    /** @var array<string, string|null>|null */
    private ?array $values = null;

    /**
     * @return array<string, string|null>
     */
    public function all(): array
    {
        if ($this->values === null) {
            $this->values = Setting::query()->pluck('value', 'key')->all();
        }

        return $this->values;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $values = $this->all();

        return array_key_exists($key, $values) && $values[$key] !== null
            ? $values[$key]
            : $default;
    }

    public function bool(string $key, bool $default = false): bool
    {
        $value = $this->get($key);

        if ($value === null || $value === '') {
            return $default;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    public function int(string $key, ?int $default = null): ?int
    {
        $value = $this->get($key);

        return is_numeric($value) ? (int) $value : $default;
    }

    public function float(string $key, ?float $default = null): ?float
    {
        $value = $this->get($key);

        return is_numeric($value) ? (float) $value : $default;
    }

    public function set(string $key, mixed $value, ?string $group = null, string $type = 'string'): Setting
    {
        $setting = Setting::query()->updateOrCreate(
            ['key' => $key],
            [
                'value' => $value === null ? null : (string) $value,
                'group' => $group,
                'type' => $type,
            ]
        );

        $this->values = null;

        return $setting;
    }

    public function forget(string $key): void
    {
        Setting::query()->where('key', $key)->delete();
        $this->values = null;
    }
}
