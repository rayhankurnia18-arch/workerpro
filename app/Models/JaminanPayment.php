<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JaminanPayment extends Model
{
    protected $fillable = [
        'user_id',
        'jaminan_claim_id',
        'order_id',
        'amount',
        'status',
        'payment_type',
        'transaction_id',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function claim()
    {
        return $this->belongsTo(JaminanClaim::class, 'jaminan_claim_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}