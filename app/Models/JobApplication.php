<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class JobApplication extends Model
{
    protected $fillable = [
        'name',
        'email',
        'cv_path',
        'cv_original_name',
        'motivation',
    ];

}