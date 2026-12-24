@extends('app')
@section('title', 'Students Page')
@section('content')
<h2>Our Students</h2>

    <form class="search-form" action="/student" method="GET">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search students by name, email or phone...">
        <button class="btn" type="submit">🔍 Search</button>
        @if(!empty($search))
            <a class="btn btn-secondary" href="/student">Clear</a>
        @endif
    </form>
    @can('manage-students')
    <a class="btn" href="/student/add">➕ Add Student</a>
    @endcan
    @if(count($students) > 0)
    <div class="table-wrap">
    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Age</th>@can('manage-students')<th>Edit</th>@endcan
            @can('delete-records')<th>Delete</th>@endcan
        </tr>
        @foreach ($students as $s)
            <tr>
                <td>{{ $s->id }}</td>
                <td>{{ $s->name }}</td>
                <td>{{ $s->email }}</td>
                <td>{{ $s->phone }}</td>
                <td>{{ $s->age }}</td>
                @can('manage-students')<td><a class="icon-btn" href="{{ route('students.edit', $s->id) }}">📝</a></td>@endcan
                @can('delete-records')<td>
                    <form action="{{ route('student.delete', $s->id) }}" method="POST" onsubmit="return confirm('Delete this student?')">
                        @csrf
                        @method("DELETE")
                        <button class="icon-btn danger" type="submit">❌</button>
                    </form>
                </td>@endcan
            </tr>
        @endforeach
    </table>
    </div>
    @else
        <p class="empty">No student found!</p>
    @endif
@endsection
