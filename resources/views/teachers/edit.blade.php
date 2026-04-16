@extends('layouts.app')

@section('content')

<div class="container py-5">
    <div class="text-center mb-4">
        <h2 class="display-6 fw-bold">تعديل بيانات المدرس</h2>
    </div>

    <div class="card shadow-sm rounded-4 p-4 mx-auto" style="max-width: 600px;">

        <form action="{{ route('teachers.update', $teacher->id) }}" method="POST">
            @csrf
            @method('PUT') {{-- مهم جدًا للتحديث --}}

            <div class="mb-3">
                <label class="form-label">الاسم</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $teacher->name) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">التخصص</label>
                <input type="text" name="specialization" class="form-control" value="{{ old('specialization', $teacher->specialization) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $teacher->email) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">رقم الهاتف</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $teacher->phone) }}">
            </div>

            <div class="text-end mt-3">
                <button type="submit" class="btn btn-success">تحديث</button>
                <a href="{{ route('teachers.index') }}" class="btn btn-secondary">عودة</a>
            </div>
        </form>

    </div>
</div>

@endsection
    