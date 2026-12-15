<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Region extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Organisation Relationships
    |--------------------------------------------------------------------------
    */

    public function areas(): HasMany
    {
        return $this->hasMany(Area::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Assigned Regional Manager.
     */
    public function regionManager(): HasOne
    {
        return $this->hasOne(User::class, 'region_id')
            ->whereHas('roles', function ($query) {
                $query->where('name', 'regional_manager')
                    ->where('guard_name', 'web');
            });
    }
}
