@extends('app')
@section('title', 'Create First Admin')
@section('content')
<div class="auth-wrap">
    <div class="auth-logo">&gt;_ issa</div>
    <p class="auth-sub">إنشاء أول حساب <strong>Admin</strong><br>
    اختر الاسم والإيميل وكلمة المرور بنفسك. هذه الصفحة تعمل مرة واحدة فقط،
    وبعدها تنشئ بقية المستخدمين (Teacher / Viewer) من صفحة Users.</p>

    <form class="form-card" action="{{ route('setup.store') }}" method="POST">
        @csrf
        <label>Name:
            <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
        </label>
        @error('name')<span class="error">{{ $message }}</span>@enderror

        <label>Email:
            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="name@example.com">
        </label>
        @error('email')<span class="error">{{ $message }}</span>@enderror

        <label>Password:
            <input type="password" name="password" required autocomplete="new-password" placeholder="6 أحرف على الأقل">
        </label>
        @error('password')<span class="error">{{ $message }}</span>@enderror

        <label>Confirm Password:
            <input type="password" name="password_confirmation" required autocomplete="new-password">
        </label>

        <button class="btn btn-accent" type="submit">👑 إنشاء حساب Admin والدخول</button>
    </form>
</div>
@endsection
