<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionFnbOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'billing_session_id',
        'fnb_item_id',
        'quantity',
        'unit_price',
        'subtotal',
        'order_status',
    ];

    protected $casts = [
        'billing_session_id' => 'integer',
        'fnb_item_id' => 'integer',
        'quantity' => 'integer',
        'unit_price' => 'integer',
        'subtotal' => 'integer',
    ];

    public function billingSession(): BelongsTo
    {
        return $this->belongsTo(BillingSession::class);
    }

    public function fnbItem(): BelongsTo
    {
        return $this->belongsTo(FnbItem::class);
    }
}
