<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Employee extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE     = 'Active';
    public const STATUS_AWOL       = 'AWOL';
    public const STATUS_RETIRED    = 'Retired';
    public const STATUS_DISCHARGED = 'Discharged';
    public const STATUS_KIA        = 'KIA';

    public const STATUSES = [
        self::STATUS_ACTIVE,
        self::STATUS_AWOL,
        self::STATUS_RETIRED,
        self::STATUS_DISCHARGED,
        self::STATUS_KIA,
    ];

    public const RANKS = [
        // Enlisted
        'PVT'   => 'PVT — Private',
        'PFC'   => 'PFC — Private First Class',
        'CPL'   => 'CPL — Corporal',
        'SGT'   => 'SGT — Sergeant',
        'SSGT'  => 'SSGT — Staff Sergeant',
        'TSGT'  => 'TSGT — Technical Sergeant',
        'MSGT'  => 'MSGT — Master Sergeant',
        'FSGT'  => 'FSGT — First Sergeant',
        // Officers
        '2LT'   => '2LT — Second Lieutenant',
        '1LT'   => '1LT — First Lieutenant',
        'CPT'   => 'CPT — Captain',
        'MAJ'   => 'MAJ — Major',
        'LTCOL' => 'LTCOL — Lieutenant Colonel',
        'COL'   => 'COL — Colonel',
    ];

    public const UNITS = [
        'HHC, Signal Regiment',
        'Alpha Company, Signal Regiment',
        'Bravo Company, Signal Regiment',
        'Charlie Company, Signal Regiment',
        'Delta Company, Signal Regiment',
        'Support Company, Signal Regiment',
    ];

    protected $fillable = [
        'serial_number',
        'rank',
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'unit',
        'status',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    /**
     * Full name accessor: "RANK First Last"
     */
    protected function fullName(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(
            get: fn () => "{$this->rank} {$this->first_name} {$this->last_name}",
        );
    }

    /**
     * Scope: search by name, serial number, or rank.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('first_name', 'ilike', "%{$term}%")
                ->orWhere('last_name', 'ilike', "%{$term}%")
                ->orWhere('serial_number', 'ilike', "%{$term}%")
                ->orWhere('rank', 'ilike', "%{$term}%")
                ->orWhereRaw("first_name || ' ' || last_name ilike ?", ["%{$term}%"]);
        });
    }

    /**
     * Scope: filter by unit.
     */
    public function scopeUnit(Builder $query, ?string $unit): Builder
    {
        if (blank($unit)) {
            return $query;
        }

        return $query->where('unit', $unit);
    }

    /**
     * Scope: filter by status.
     */
    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        if (blank($status)) {
            return $query;
        }

        return $query->where('status', $status);
    }

    public function user()
    {
        return $this->hasOne(User::class, 'serial_number', 'serial_number');
    }
    
}
