<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BenefitClaim extends Model
{
    protected $table = 'benefit_claims';

    protected $fillable = [
        'user_id',
        'claim_number',
        'claim_type',
        'description',
        'status',
        'approved_at',
        'expires_at',
        'paid_at',
        'payment_status',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'expires_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isProcessing()
    {
        return $this->status === 'Diproses';
    }

    public function isApproved()
    {
        return $this->status === 'Diterima';
    }

    public function isRejected()
    {
        return $this->status === 'Ditolak';
    }

    public function isExpired()
    {
        return $this->expires_at && now()->greaterThan($this->expires_at);
    }

    public function needsRenewal()
    {
        return $this->isApproved() && $this->isExpired();
    }
}