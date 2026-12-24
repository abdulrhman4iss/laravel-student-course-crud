@extends('app')
@section('title', 'Home Page')
@section('content')
<div class="hero">
    <h1>Welcome to our Laravel Project</h1>
    <p>Manage students, courses and enrollments easily: add, edit, delete and search.</p>
    <div class="hero-actions">
        <a class="btn" href="/student">👨‍🎓 Students</a>
        <a class="btn btn-secondary" href="/course">📚 Courses</a>
        <a class="btn btn-accent" href="/enrollment">📝 Enrollments</a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@auth
<div class="role-card">
    <h3>👤 {{ auth()->user()->name }} — <span class="role-badge role-{{ auth()->user()->role }}">{{ auth()->user()->roleLabel() }}</span></h3>
    @if(auth()->user()->isAdmin())
        <p>صلاحياتك <strong>Admin</strong> كاملة:</p>
        <ul>
            <li>إضافة / تعديل / حذف الطلاب والكورسات والتسجيلات.</li>
            <li>إدارة المستخدمين من صفحة <a href="/users">👥 Users</a> (إنشاء Teacher وViewer وتعديل أدوارهم).</li>
        </ul>
    @elseif(auth()->user()->isTeacher())
        <p>صلاحياتك <strong>Teacher</strong>:</p>
        <ul>
            <li>عرض الطلاب والكورسات والتسجيلات والبحث فيها.</li>
            <li>إضافة وتعديل الطلاب والتسجيلات.</li>
            <li>الكورسات عرض فقط، ولا يوجد حذف.</li>
        </ul>
    @else
        <p>صلاحياتك <strong>Viewer</strong>: عرض القوائم والبحث فقط، دون إضافة أو تعديل أو حذف.</p>
    @endif
</div>
@endauth
@endsection
