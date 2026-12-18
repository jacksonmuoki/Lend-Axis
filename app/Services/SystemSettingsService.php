<?php

namespace App\Services;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SystemSettingsService
{
    public function get(string $key, mixed $default = null): mixed
    {
        $setting = SystemSetting::where('key', $key)->first();

        return $setting
            ? $setting->getDecryptedValue()
            : $default;
    }

    public function set(
        string $group,
        string $key,
        mixed $value,
        string $type = 'string',
        ?string $description = null,
        bool $sensitive = false
    ): SystemSetting {
        return DB::transaction(function () use (
            $group,
            $key,
            $value,
            $type,
            $description,
            $sensitive
        ) {
            $setting = SystemSetting::firstOrNew([
                'key' => $key,
            ]);

            if ($setting->exists && !$setting->is_editable) {
                throw new \RuntimeException(
                    "The setting {$key} cannot be edited."
                );
            }

            $setting->group = $group;
            $setting->type = $type;
            $setting->description = $description;
            $setting->is_sensitive = $sensitive;
            $setting->updated_by = auth()->id();

            $setting->setStoredValue($value);
            $setting->save();

            Cache::forget('lendaxis.system_settings');

            return $setting;
        });
    }

    /**
     * Return all settings grouped by category.
     * Sensitive values are never exposed to the settings view.
     */
    public function all(): array
    {
        return Cache::remember(
            'lendaxis.system_settings',
            now()->addHours(12),
            function () {
                return SystemSetting::orderBy('group')
                    ->get()
                    ->groupBy('group')
                    ->map(function ($settings) {
                        return $settings->mapWithKeys(
                            fn ($setting) => [
                                $setting->key => $setting->is_sensitive
                                    ? '********'
                                    : $setting->getDecryptedValue(),
                            ]
                        )->toArray();
                    })
                    ->toArray();
            }
        );
    }

    public function group(string $group): array
    {
        return $this->all()[$group] ?? [];
    }
}
