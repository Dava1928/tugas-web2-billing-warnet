<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PcCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'hourly_rate',
        'member_hourly_rate',
        'description',
    ];

    protected $casts = [
        'hourly_rate' => 'integer',
        'member_hourly_rate' => 'integer',
    ];

    public function computers(): HasMany
    {
        return $this->hasMany(Computer::class);
    }

    public function billingPackages(): HasMany
    {
        return $this->hasMany(BillingPackage::class);
    }
}
