<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Course;

class Teacher extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'specialization',
    ];

    public function courses()
    {
        return $this->belongsToMany(Course::class);
    }
}

