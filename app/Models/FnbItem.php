<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FnbItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'price',
        'stock',
    ];

    protected $casts = [
        'price' => 'integer',
        'stock' => 'integer',
    ];

    public function sessionFnbOrders(): HasMany
    {
        return $this->hasMany(SessionFnbOrder::class);
    }

    public function sessionOrders(): HasMany
    {
        return $this->hasMany(SessionFnbOrder::class);
    }
}
