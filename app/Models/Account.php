<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use App\Models\User;
use App\Models\Trade;

class Account extends Model
{
    protected $connection = 'mongodb';
    
    protected $fillable = [
        'user_id',
        'name',
        'balance',
        'daily_target_percent',
        'max_daily_loss_percent',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function trades()
    {
        return $this->hasMany(Trade::class);
    }
    //
}
