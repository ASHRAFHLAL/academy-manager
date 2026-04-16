<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Teacher;
use App\Http\Requests\CourseRequest;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('teacher')->paginate(10);
        return view('courses.index', compact('courses'));
    }

 public function create()
{
    if (Teacher::count() == 0) {
        return redirect()->route('teachers.create')
            ->with('error', 'يجب إضافة مدرس أولاً قبل إنشاء كورس');
    }

    $teachers = Teacher::all();
    return view('courses.create', compact('teachers'));
}

    public function store(CourseRequest $request)
    {
        Course::create($request->validated());
        return redirect()->route('courses.index');
    }

    public function edit(Course $course)
    {
        $teachers = Teacher::all();
        return view('courses.edit', compact('course', 'teachers'));
    }

    public function update(CourseRequest $request, Course $course)
    {
        $course->update($request->validated());
        return redirect()->route('courses.index');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return back();
    }
}

