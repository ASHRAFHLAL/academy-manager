@extends('layouts.app')

@section('content')

<div class="text-center mb-4">
    <h2 class="display-6 fw-bold">الطلاب</h2>
    <p class="text-light">إدارة جميع بيانات الطلاب بسهولة وسلاسة</p>
</div>

<div class="card shadow-sm rounded-4 p-4">
    <div class="d-flex justify-content-between mb-3">

      
        <a href="/" class="btn btn-secondary">عودة</a>


        <a href="{{ route('students.create') }}" class="btn btn-primary">إضافة طالب جديد</a>

    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle text-center">
            <thead style="background-color: rgba(0,123,255,0.8); color: #fff;">
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>البريد الإلكتروني</th>
                    <th>رقم الهاتف</th>
                    <th>الكورسات</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>

            <tbody>
                @forelse($students as $student)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>

                    <td>
                        @forelse($student->courses as $course)
                            <span class="badge bg-success">{{ $course->name }}</span>
                        @empty
                            <span class="text-warning">بدون كورس</span>
                        @endforelse
                    </td>

                    <td>
                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning">تعديل</a>
                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="6">لا يوجد طلاب حالياً.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
