<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield("title", "Courses Project")</title>
    <script>(function(){try{var t=localStorage.getItem('laravel-theme');if(!t)t=window.matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';document.documentElement.dataset.theme=t;}catch(e){}})();</script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <nav class="navbar">
        <a class="brand" href="/">🎓 Laravel Project</a>
        <div class="nav-links">
            <a href="/" @class(['active' => request()->is('/')]) @if(request()->is('/')) aria-current="page" @endif>Home</a>
            <a href="/student" @class(['active' => request()->is('student*')]) @if(request()->is('student*')) aria-current="page" @endif>Students</a>
            <a href="/course" @class(['active' => request()->is('course*')]) @if(request()->is('course*')) aria-current="page" @endif>Courses</a>
            <a href="/enrollment" @class(['active' => request()->is('enrollment*')]) @if(request()->is('enrollment*')) aria-current="page" @endif>Enrollments</a>
            @can('manage-users')
            <a href="/users" @class(['active' => request()->is('users*')]) @if(request()->is('users*')) aria-current="page" @endif>👥 Users</a>
            @endcan
            @auth
            <span class="nav-user">👤 {{ auth()->user()->name }} <span class="role-badge role-{{ auth()->user()->role }}">{{ auth()->user()->roleLabel() }}</span></span>
            <form class="logout-form" action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">Logout ⏻</button>
            </form>
            @else
            <a href="/login" @class(['active' => request()->is('login')])>🔐 Login</a>
            @endauth
            <button type="button" class="theme-toggle" id="themeToggle" aria-label="Toggle dark and light mode" title="Dark / Light">🌙</button>
        </div>
    </nav>
    <main class="container">
        @yield("content")
    </main>
    <footer>
        Laravel Project &copy; 2027
    </footer>
<script>(function(){var b=document.getElementById('themeToggle');function icon(){b.textContent=document.documentElement.dataset.theme==='dark'?'☀️':'🌙';}icon();b.addEventListener('click',function(){var t=document.documentElement.dataset.theme==='dark'?'light':'dark';document.documentElement.dataset.theme=t;try{localStorage.setItem('laravel-theme',t);}catch(e){}icon();});})();</script>
</body>
</html>
