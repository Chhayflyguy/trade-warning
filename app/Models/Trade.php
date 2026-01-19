<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Trade extends Model
{
    protected $connection = 'mongodb';
    
    protected $fillable = [
        'account_id',
        'symbol',
        'direction',
        'status',
        'entry_price',
        'stop_loss',
        'take_profit',
        'risk_percent',
        'reward_percent',
        'exit_price',
        'pnl',
        'setup_image_path',
        'description',
        'mistakes',
        'trade_date',
    ];

    protected $casts = [
        'entry_price' => 'decimal:2',
        'stop_loss' => 'decimal:2',
        'take_profit' => 'decimal:2',
        'risk_percent' => 'decimal:2',
        'reward_percent' => 'decimal:2',
        'exit_price' => 'decimal:2',
        'pnl' => 'decimal:2',
        'trade_date' => 'datetime',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
