<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield("title", "Courses Project")</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <nav class="navbar">
        <a class="brand" href="/">🎓 Laravel Project</a>
        <div class="nav-links">
            <a href="/">Home</a>
            <a href="/student">Students</a>
            <a href="/course">Courses</a>
            <a href="/enrollment">Enrollments</a>
        </div>
    </nav>
    <main class="container">
        @yield("content")
    </main>
    <footer>
        Laravel Project &copy; 2027
    </footer>
</body>
</html>
