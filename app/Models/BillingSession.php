<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BillingSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_code',
        'computer_id',
        'user_id',
        'member_id',
        'billing_package_id',
        'customer_name',
        'billing_type',
        'start_time',
        'end_time',
        'duration_minutes',
        'pc_total_cost',
        'fnb_total_cost',
        'grand_total',
        'payment_status',
        'session_status',
    ];

    protected $casts = [
        'computer_id' => 'integer',
        'user_id' => 'integer',
        'member_id' => 'integer',
        'billing_package_id' => 'integer',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'duration_minutes' => 'integer',
        'pc_total_cost' => 'integer',
        'fnb_total_cost' => 'integer',
        'grand_total' => 'integer',
    ];

    public function computer(): BelongsTo
    {
        return $this->belongsTo(Computer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(User::class, 'member_id');
    }

    public function billingPackage(): BelongsTo
    {
        return $this->belongsTo(BillingPackage::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(BillingPackage::class, 'billing_package_id');
    }

    public function sessionFnbOrders(): HasMany
    {
        return $this->hasMany(SessionFnbOrder::class, 'billing_session_id');
    }

    public function fnbOrders(): HasMany
    {
        return $this->hasMany(SessionFnbOrder::class, 'billing_session_id');
    }

    public function getAppliedHourlyRateAttribute(): int
    {
        $category = $this->computer?->category;

        if (! $category) {
            return 0;
        }

        if ($this->member_id !== null && $category->member_hourly_rate !== null) {
            return (int) $category->member_hourly_rate;
        }

        return (int) ($category->hourly_rate ?? 0);
    }
}
