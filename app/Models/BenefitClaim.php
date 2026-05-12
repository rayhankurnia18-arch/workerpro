<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BenefitClaim extends Model
{
    protected $fillable = [
        'user_id',
        'claim_number',
        'claim_type',
        'description',
        'status',
        'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];
}
