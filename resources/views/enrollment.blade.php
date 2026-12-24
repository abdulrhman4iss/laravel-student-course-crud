@extends('app')
@section('title', 'Enrollments Page')
@section('content')
<h2>Course Enrollments</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form class="search-form" action="/enrollment" method="GET">
    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by student, email, course or status...">
    <button class="btn" type="submit">🔍 Search</button>
    @if(!empty($search))
        <a class="btn btn-secondary" href="/enrollment">Clear</a>
    @endif
</form>

@can('manage-enrollments')
<a class="btn" href="/enrollment/add">➕ Enroll Student</a>
@endcan

@if(count($enrollments) > 0)
<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>ID</th><th>Student</th><th>Course</th><th>Status</th><th>Course Capacity</th>
            <th>Enrolled At</th>@can('manage-enrollments')<th>Edit</th>@endcan
            @can('delete-records')<th>Delete</th>@endcan
        </tr>
    </thead>
    <tbody>
    @foreach($enrollments as $enrollment)
        <tr>
            <td>{{ $enrollment->id }}</td>
            <td>
                <strong>{{ $enrollment->student->name }}</strong>
                <span class="muted-text">{{ $enrollment->student->email }}</span>
            </td>
            <td>{{ $enrollment->course->name }}</td>
            <td><span class="badge {{ $enrollment->statusBadgeClass() }}">{{ $enrollment->statusLabel() }}</span></td>
            <td>
                <span class="capacity-text">{{ $enrollment->course->enrollments_count }} / {{ $enrollment->course->capacity }}</span>
                @if($enrollment->course->isFull())
                    <span class="badge badge-danger">Full</span>
                @else
                    <span class="badge badge-active">{{ $enrollment->course->seatsLeft() }} seats left</span>
                @endif
            </td>
            <td>{{ $enrollment->created_at->format('Y-m-d') }}</td>
            @can('manage-enrollments')<td><a class="icon-btn" href="{{ route('enrollments.edit', $enrollment->id) }}" aria-label="Edit enrollment">📝</a></td>@endcan
            @can('delete-records')<td>
                <form action="{{ route('enrollment.delete', $enrollment->id) }}" method="POST" onsubmit="return confirm('Delete this enrollment?')">
                    @csrf
                    @method('DELETE')
                    <button class="icon-btn danger" type="submit" aria-label="Delete enrollment">❌</button>
                </form>
            </td>@endcan
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@else
    <p class="empty">No enrollments found!</p>
@endif
@endsection
