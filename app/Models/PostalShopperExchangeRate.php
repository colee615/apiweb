<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostalShopperExchangeRate extends Model
{
    protected $table = 'postalshopper_exchange_rates';

    protected $fillable = [
        'buy_rate',
        'sell_rate',
        'source_url',
        'fetched_at',
    ];

    protected $casts = [
        'buy_rate' => 'decimal:6',
        'sell_rate' => 'decimal:6',
        'fetched_at' => 'datetime',
    ];
}
