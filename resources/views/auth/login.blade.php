@extends('app')
@section('title', 'Login')
@section('content')
<div class="auth-wrap">
    <div class="auth-logo">&gt;_ issa</div>
    <p class="auth-sub">تسجيل الدخول — Login<br>ادخل بالإيميل وكلمة المرور الخاصة بحسابك.</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form class="form-card" action="{{ route('login.store') }}" method="POST">
        @csrf
        <label>Email:
            <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="name@example.com">
        </label>
        @error('email')<span class="error">{{ $message }}</span>@enderror

        <label>Password:
            <input type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
        </label>
        @error('password')<span class="error">{{ $message }}</span>@enderror

        <label class="remember-row">
            <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
            Remember me — تذكّرني
        </label>

        <button class="btn btn-accent" type="submit">🔐 Login — دخول</button>
    </form>

    @if($needsSetup ?? false)
        <p class="setup-note">
            لا يوجد أي مستخدم بعد.<br>
            <a class="btn" href="{{ route('setup') }}">➕ إنشاء أول حساب Admin</a>
        </p>
    @endif
</div>
@endsection
