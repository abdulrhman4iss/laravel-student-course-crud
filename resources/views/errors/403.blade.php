@extends('app')
@section('title', '403 — No Permission')
@section('content')
<div class="auth-wrap">
    <div class="auth-logo">403</div>
    <p class="auth-sub">
        ⛔ ليس لديك صلاحية للوصول إلى هذه الصفحة.<br>
        {{ $exception->getMessage() ?: 'هذه الصفحة مخصصة لدور آخر.' }}
    </p>
    <p class="setup-note"><a class="btn" href="/">🏠 الرجوع للرئيسية</a></p>
</div>
@endsection
