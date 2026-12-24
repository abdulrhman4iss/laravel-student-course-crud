@extends('app')
@section('title', 'Edit User')
@section('content')
<h2>📝 Edit User — تعديل مستخدم</h2>
<form class="form-card" action="{{ route('users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Name:
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required autofocus>
    </label>
    @error('name')<span class="error">{{ $message }}</span>@enderror

    <label>Email:
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
    </label>
    @error('email')<span class="error">{{ $message }}</span>@enderror

    <label>Role — الدور والصلاحيات:
        <select name="role" required>
            <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin — صلاحيات كاملة + إدارة المستخدمين</option>
            <option value="teacher" @selected(old('role', $user->role) === 'teacher')>Teacher — عرض + إضافة/تعديل طلاب وتسجيلات، بلا حذف</option>
            <option value="viewer" @selected(old('role', $user->role) === 'viewer')>Viewer — عرض فقط</option>
        </select>
    </label>
    @error('role')<span class="error">{{ $message }}</span>@enderror

    <label>New Password (اتركها فارغة للإبقاء على الحالية):
        <input type="password" name="password" autocomplete="new-password" placeholder="••••••••">
    </label>
    @error('password')<span class="error">{{ $message }}</span>@enderror

    <label>Confirm New Password:
        <input type="password" name="password_confirmation" autocomplete="new-password">
    </label>

    <button class="btn" type="submit">Update</button>
    <a class="btn btn-secondary" href="{{ route('users.index') }}">Back</a>
</form>
@endsection
