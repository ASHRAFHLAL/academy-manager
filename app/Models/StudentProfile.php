<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    protected $fillable = ['student_id', 'address', 'phone'];

    public function student() {
        return $this->belongsTo(Student::class);
        }
        public function profile() {
    return $this->hasOne(StudentProfile::class);
}
public function courses() {
    return $this->belongsToMany(Course::class);
}

}

