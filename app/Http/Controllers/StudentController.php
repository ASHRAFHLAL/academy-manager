<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Http\Requests\StudentRequest;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('courses')->paginate(10);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('students.create', compact('courses'));
    }

    public function store(StudentRequest $request)
    {
        $student = Student::create($request->validated());

      
        $student->courses()->sync($request->courses);

        return redirect()->route('students.index')
            ->with('success', 'تم إضافة الطالب بنجاح');
    }

    public function edit(Student $student)
    {
        $courses = Course::all();
        return view('students.edit', compact('student', 'courses'));
    }

    public function update(StudentRequest $request, Student $student)
    {
        $student->update($request->validated());
        $student->courses()->sync($request->courses);

        return redirect()->route('students.index')
            ->with('success', 'تم تعديل الطالب');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return back();
    }
}
