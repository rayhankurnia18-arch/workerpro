<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'user_id',
        'job_title',
        'company',
        'location',
        'salary',
        'status',
        'full_name',
        'phone',
        'address',
        'cv_file',
        'certificate_file',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}