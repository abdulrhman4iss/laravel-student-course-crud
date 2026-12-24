@extends('app')
@section('title', 'Users')
@section('content')
<h2>👥 Users — المستخدمون والصلاحيات</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@error('user')<div class="alert alert-danger">{{ $message }}</div>@enderror

<a class="btn" href="{{ route('users.create') }}">➕ Add User</a>

<div class="table-wrap">
<table>
    <thead>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Permissions</th><th>Edit</th><th>Delete</th></tr>
    </thead>
    <tbody>
    @foreach($users as $u)
        <tr>
            <td>{{ $u->id }}</td>
            <td>{{ $u->name }} @if($u->id === auth()->id()) <span class="muted-text">(أنت)</span> @endif</td>
            <td>{{ $u->email }}</td>
            <td><span class="role-badge role-{{ $u->role }}">{{ $u->roleLabel() }}</span></td>
            <td>
                @if($u->isAdmin()) كل شيء: CRUD كامل + إدارة المستخدمين
                @elseif($u->isTeacher()) عرض الكل + إضافة/تعديل طلاب وتسجيلات، بلا حذف
                @else عرض فقط
                @endif
            </td>
            <td><a class="icon-btn" href="{{ route('users.edit', $u->id) }}" aria-label="Edit user">📝</a></td>
            <td>
                @if($u->id !== auth()->id())
                <form action="{{ route('users.delete', $u->id) }}" method="POST" onsubmit="return confirm('Delete this user?')">
                    @csrf
                    @method('DELETE')
                    <button class="icon-btn danger" type="submit" aria-label="Delete user">❌</button>
                </form>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
