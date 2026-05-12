<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'user_id', 'job_title', 'company', 'location', 'salary', 'status', 'note'
    ];
}
