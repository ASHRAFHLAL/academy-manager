@extends('layouts.app')

@section('content')
<div class="text-center mb-4">
    <h2 class="display-6 fw-bold">الكورسات</h2>
    <p class="text-light">إدارة جميع الكورسات والمحتوى التعليمي</p>
</div>

<div class="card shadow-sm rounded-4 p-4">
    <div class="d-flex justify-content-between mb-3">

      
        <a href="{{ url('/') }}" class="btn btn-secondary">عودة</a>


        <a href="{{ route('courses.create') }}" class="btn btn-info">إضافة كورس جديد</a>

    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle text-center">
            <thead style="background-color: rgba(23,162,184,0.8); color: #fff;">
                <tr>
                    <th>#</th>
                    <th>اسم الكورس</th>
                    <th>المدرس</th>
                    <th>الوصف</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($courses as $course)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->teacher->name ?? '-' }}</td>
                    <td>{{ $course->description }}</td>
                    <td>
                        <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-sm btn-warning">تعديل</a>
                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>
                @endforeach

                @if($courses->isEmpty())
                <tr>
                    <td colspan="5">لا يوجد كورسات حالياً.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
