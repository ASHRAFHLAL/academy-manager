@extends('layouts.app')

@section('content')
<h2 class="mb-4 text-center">إضافة طالب جديد</h2>

<div class="card shadow-sm rounded-4 p-4">
    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">الاسم</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">رقم الهاتف</label>
            <input type="text" name="phone" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">اختر الكورس</label>
            <select name="courses[]" class="form-control" multiple>
                <option value="" disabled selected>-- اختر كورس --</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">إضافة</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary px-4">عودة</a>
        </div>

    </form>
</div>
@endsection
