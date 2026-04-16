@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">نظام إدارة الكورسات</h1>
        <p class="lead text-muted">قم بإدارة الطلاب والمدرسين والكورسات بسهولة وسلاسة</p>
    </div>

    <div class="row g-4 justify-content-center">

        <!-- الطلاب -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 text-center h-100 hover-scale">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bi bi-people-fill fs-1 text-primary"></i>
                    </div>
                    <h4 class="card-title mb-3">الطلاب</h4>
                    <p class="card-text text-muted">إدارة بيانات الطلاب ومتابعة التفاصيل الأكاديمية.</p>
                    <a href="{{ route('students.index') }}" class="btn btn-primary mt-3">اذهب للطلاب</a>
                </div>
            </div>
        </div>

        <!-- المدرسين -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 text-center h-100 hover-scale">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bi bi-person-badge-fill fs-1 text-success"></i>
                    </div>
                    <h4 class="card-title mb-3">المدرسين</h4>
                    <p class="card-text text-muted">إدارة المدرسين وتخصصاتهم ومساراتهم التعليمية.</p>
                    <a href="{{ route('teachers.index') }}" class="btn btn-success mt-3">اذهب للمدرسين</a>
                </div>
            </div>
        </div>

        <!-- الكورسات -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 text-center h-100 hover-scale">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bi bi-journal-bookmark-fill fs-1 text-info"></i>
                    </div>
                    <h4 class="card-title mb-3">الكورسات</h4>
                    <p class="card-text text-muted">إدارة الكورسات والمحتوى التعليمي لكل دورة.</p>
                    <a href="{{ route('courses.index') }}" class="btn btn-info mt-3">اذهب للكورسات</a>
                </div>
            </div>
        </div>

        <!-- معلومات الطلاب الشخصية -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 text-center h-100 hover-scale">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bi bi-person-lines-fill fs-1 text-warning"></i>
                    </div>
                    <h4 class="card-title mb-3">معلومات الطلاب</h4>
                    <p class="card-text text-muted">إدارة عنوان الطالب ورقم الهاتف بسهولة.</p>
                    <a href="{{ route('student_profiles.index') }}" class="btn btn-warning mt-3">اذهب للمعلومات</a>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
.hover-scale {
    transition: transform 0.3s, box-shadow 0.3s;
}
.hover-scale:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}
.card i {
    transition: transform 0.3s;
}
.card:hover i {
    transform: scale(1.2);
}
body {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff;
    min-height: 100vh;
}
.card {
    background-color: rgba(255, 255, 255, 0.1);
}
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
