<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseHistory extends Model
{
    protected $fillable = [
        'user_id',
        'topup_id',
        'game_user_id',
        'game_server_id',
        'status',
        'amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function topup()
    {
        return $this->belongsTo(Topup::class);
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }
}