@extends('app')
@section('title', 'Courses Page')
@section('content')
<h2>Our Courses</h2>

    <form class="search-form" action="/course" method="GET">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search courses by name or description...">
        <button class="btn" type="submit">🔍 Search</button>
        @if(!empty($search))
            <a class="btn btn-secondary" href="/course">Clear</a>
        @endif
    </form>
    @can('manage-courses')
    <a class="btn" href="/course/add">➕ Add Course</a>
    @endcan
    @if(count($courses) > 0)
    <div class="table-wrap">
    <table>
        <tr>
            <th>ID</th><th>Image</th><th>Name</th><th>Description</th>
            <th>Capacity</th><th>Start Date</th><th>End Date</th>@can('manage-courses')<th>Edit</th><th>Delete</th>@endcan
        </tr>
        @foreach ($courses as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>
                    @if(Str::startsWith($c->image, 'http'))
                        <img class="thumb" src="{{ $c->image }}" alt="{{ $c->name }}">
                    @else
                        <img class="thumb" src="{{ asset('storage/'.$c->image) }}" alt="{{ $c->name }}">
                    @endif
                </td>
                <td>{{ $c->name }}</td>
                <td>{{ $c->description }}</td>
                <td>
                    <span class="capacity-text">{{ $c->enrollments_count }} / {{ $c->capacity }}</span>
                    @if($c->isFull())
                        <span class="badge badge-danger">Full</span>
                    @else
                        <span class="badge badge-active">{{ $c->seatsLeft() }} seats left</span>
                    @endif
                </td>
                <td>{{ $c->start_date }}</td>
                <td>{{ $c->end_date }}</td>
                @can('manage-courses')<td><a class="icon-btn" href="{{ route('courses.edit', $c->id) }}">📝</a></td>
                <td>
                    <form action="{{ route('course.delete', $c->id) }}" method="POST" onsubmit="return confirm('Delete this course?')">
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
        <p class="empty">No course found!</p>
    @endif
@endsection
