@extends('app')
@section('title', 'Add User')
@section('content')
<h2>➕ Add User — إنشاء مستخدم</h2>
<form class="form-card" action="{{ route('users.store') }}" method="POST">
    @csrf
    <label>Name:
        <input type="text" name="name" value="{{ old('name') }}" required autofocus>
    </label>
    @error('name')<span class="error">{{ $message }}</span>@enderror

    <label>Email:
        <input type="email" name="email" value="{{ old('email') }}" required placeholder="name@example.com">
    </label>
    @error('email')<span class="error">{{ $message }}</span>@enderror

    <label>Password:
        <input type="password" name="password" required autocomplete="new-password" placeholder="6 أحرف على الأقل">
    </label>
    @error('password')<span class="error">{{ $message }}</span>@enderror

    <label>Confirm Password:
        <input type="password" name="password_confirmation" required autocomplete="new-password">
    </label>

    <label>Role — الدور والصلاحيات:
        <select name="role" required>
            <option value="admin" @selected(old('role') === 'admin')>Admin — صلاحيات كاملة + إدارة المستخدمين</option>
            <option value="teacher" @selected(old('role', 'teacher') === 'teacher')>Teacher — عرض + إضافة/تعديل طلاب وتسجيلات، بلا حذف</option>
            <option value="viewer" @selected(old('role') === 'viewer')>Viewer — عرض فقط</option>
        </select>
    </label>
    @error('role')<span class="error">{{ $message }}</span>@enderror

    <button class="btn" type="submit">Save</button>
    <a class="btn btn-secondary" href="{{ route('users.index') }}">Back</a>
</form>
@endsection
