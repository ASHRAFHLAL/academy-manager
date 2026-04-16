<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\StudentProfile; 

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'phone'];

    public function courses()
    {
        return $this->belongsToMany(Course::class);
    }


    public function profile()
    {
        return $this->hasOne(StudentProfile::class);
    }
}

