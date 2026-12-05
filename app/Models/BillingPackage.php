<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BillingPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'pc_category_id',
        'name',
        'duration_minutes',
        'price',
        'is_active',
    ];

    protected $casts = [
        'pc_category_id' => 'integer',
        'duration_minutes' => 'integer',
        'price' => 'integer',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(PcCategory::class, 'pc_category_id');
    }

    public function pcCategory(): BelongsTo
    {
        return $this->belongsTo(PcCategory::class, 'pc_category_id');
    }

    public function billingSessions(): HasMany
    {
        return $this->hasMany(BillingSession::class);
    }

    public function priceForMember(?PcCategory $category = null): int
    {
        $category ??= $this->category;
        $regularRate = (int) ($category?->hourly_rate ?? 0);
        $memberRate = (int) ($category?->member_hourly_rate ?? $regularRate);

        if ($regularRate <= 0 || $memberRate <= 0 || $memberRate >= $regularRate) {
            return (int) $this->price;
        }

        return (int) round(((int) $this->price * $memberRate) / $regularRate);
    }
}
