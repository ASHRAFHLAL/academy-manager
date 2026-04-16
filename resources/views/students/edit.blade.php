@extends('layouts.app')

@section('content')
<h2 class="mb-4 text-center">تعديل بيانات الطالب</h2>

<div class="card shadow-sm rounded-4 p-4">
    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>الاسم</label>
            <input type="text" name="name" value="{{ $student->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" value="{{ $student->email }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>رقم الهاتف</label>
            <input type="text" name="phone" value="{{ $student->phone }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>اختر الكورس (إجباري)</label>
            <select name="courses[]" class="form-control" multiple required>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}"
                        {{ $student->courses->contains($course->id) ? 'selected' : '' }}>
                        {{ $course->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-warning">تعديل</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">عودة</a>
    </form>
</div>
@endsection
