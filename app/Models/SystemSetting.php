<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class SystemSetting extends Model
{
    protected $fillable = [
        'group',
        'key',
        'value',
        'type',
        'description',
        'is_sensitive',
        'is_editable',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_sensitive' => 'boolean',
            'is_editable' => 'boolean',
        ];
    }

    public function getDecryptedValue(): mixed
    {
        if ($this->value === null) {
            return null;
        }

        if ($this->is_sensitive) {
            try {
                return Crypt::decryptString($this->value);
            } catch (\Throwable $e) {
                return null;
            }
        }

        return match ($this->type) {
            'boolean' => filter_var($this->value, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $this->value,
            'float' => (float) $this->value,
            'json' => json_decode($this->value, true),
            default => $this->value,
        };
    }

    public function setStoredValue(mixed $value): void
    {
        if ($this->is_sensitive && $value !== null && $value !== '') {
            $this->value = Crypt::encryptString((string) $value);
            return;
        }

        if ($this->type === 'json') {
            $this->value = json_encode($value);
            return;
        }

        $this->value = $value === null ? null : (string) $value;
    }
}
