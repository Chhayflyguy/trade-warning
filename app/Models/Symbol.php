<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Symbol extends Model
{
    protected $connection = 'mongodb';
    
    protected $fillable = [
        'user_id',
        'symbol',
        'category', // e.g., Forex, Crypto, Stock
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
