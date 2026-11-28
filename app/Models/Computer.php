<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Computer extends Model
{
    use HasFactory;

    protected $fillable = [
        'pc_category_id',
        'pc_number',
        'specs',
        'status',
    ];

    protected $casts = [
        'pc_category_id' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(PcCategory::class, 'pc_category_id');
    }

    public function billingSessions(): HasMany
    {
        return $this->hasMany(BillingSession::class);
    }
}
