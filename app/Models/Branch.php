<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Branch extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'area_id',
        'name',
        'code',
        'phone',
        'email',
        'address',
        'city',
        'is_head_office',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_head_office' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Organisation Relationships
    |--------------------------------------------------------------------------
    */

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Assigned Branch Manager.
     *
     * The manager is identified by the branch_id stored
     * on the users table.
     */
    public function branchManager(): HasOne
    {
        return $this->hasOne(User::class, 'branch_id')
            ->whereHas('roles', function ($query) {
                $query->where('name', 'branch_manager')
                    ->where('guard_name', 'web');
            });
    }
}
