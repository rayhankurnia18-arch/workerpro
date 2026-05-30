<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JaminanClaim extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'status',
        'claimed_at',
        'free_until',
        'paid_until',
        'payment_status',
    ];

    protected $casts = [
        'claimed_at' => 'datetime',
        'free_until' => 'datetime',
        'paid_until' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payments()
    {
        return $this->hasMany(JaminanPayment::class);
    }
}