@extends('layouts.app')

@section('content')
<div class="text-center mb-4">
    <h2 class="display-6 fw-bold">المدرسين</h2>
    <p class="text-light">إدارة جميع بيانات المدرسين ومساراتهم التعليمية</p>
</div>

<div class="card shadow-sm rounded-4 p-4">
    <div class="d-flex justify-content-between mb-3">

        <a href="{{ url('/') }}" class="btn btn-secondary">عودة</a>

        <a href="{{ route('teachers.create') }}" class="btn btn-success">إضافة مدرس جديد</a>

    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle text-center">
            <thead style="background-color: rgba(40,167,69,0.8); color: #fff;">
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>التخصص</th>
                    <th>البريد الإلكتروني</th>
                    <th>رقم الهاتف</th> {{-- أضفنا هذا العمود --}}
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($teachers as $teacher)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $teacher->name }}</td>
                    <td>{{ $teacher->specialization }}</td>
                    <td>{{ $teacher->email }}</td>
                    <td>{{ $teacher->phone ?? '-' }}</td> {{-- عرض الهاتف --}}
                    <td>
                        <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn btn-sm btn-warning">تعديل</a>
                        <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>
                @endforeach

                @if($teachers->isEmpty())
                <tr>
                    <td colspan="6">لا يوجد مدرسين حالياً.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
