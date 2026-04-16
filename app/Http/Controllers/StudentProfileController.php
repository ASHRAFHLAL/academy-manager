<?php

namespace App\Http\Controllers;

use App\Models\Student;

class StudentProfileController extends Controller
{

public function index()
{
    $students = Student::paginate(10);


    return view('student_profiles.index', compact('students'));
}

}
