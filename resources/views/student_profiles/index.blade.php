@extends('layouts.app')

@section('content')

<div class="text-center mb-4">
    <h2 class="display-6 fw-bold">معلومات الطلاب والكورسات</h2>
    <p class="text-light">عرض جميع الطلاب مع رقم الهاتف والكورسات المسجلة.</p>
</div>

<div class="card shadow-sm rounded-4 p-4">

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle text-center">
            <thead style="background-color: rgba(0,123,255,0.8); color: #fff;">
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>الكورسات</th>
                    <th>رقم الهاتف</th>
                </tr>
            </thead>

            <tbody>
                @forelse($students as $student)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $student->name }}</td>
                    <td>
                        @forelse($student->courses as $course)
                            <span class="badge bg-success">{{ $course->name }}</span>
                        @empty
                            <span class="text-warning">بدون كورس</span>
                        @endforelse
                    </td>
                    <td>{{ $student->phone ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">لا يوجد بيانات حالياً.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3 d-flex justify-content-center">
        {{ $students->links() }}
    </div>

    <div class="mt-3 text-start">
        <a href="/" class="btn btn-secondary">عودة للصفحة الرئيسية</a>
    </div>

</div>

@endsection
