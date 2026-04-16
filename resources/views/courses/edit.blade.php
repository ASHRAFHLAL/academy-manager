@extends('layouts.app')

@section('content')
<h2 class="mb-4 text-center">تعديل الكورس</h2>
<div class="card shadow-sm rounded-4 p-4">
    <form action="{{ route('courses.update', $course->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>اسم الكورس</label>
            <input type="text" name="name" value="{{ $course->name }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>المدرس</label>
            <select name="teacher_id" class="form-control" required>
                <option value="">اختر مدرس</option>
                @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}" {{ $course->teacher_id == $teacher->id ? 'selected' : '' }}>
                        {{ $teacher->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>الوصف</label>
            <textarea name="description" class="form-control" rows="3">{{ $course->description }}</textarea>
        </div>
        <button type="submit" class="btn btn-warning">تعديل</button>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">عودة</a>
    </form>
</div>
@endsection
