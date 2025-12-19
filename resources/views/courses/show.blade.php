@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ $course->title }}</h1>
        <div>
            <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-warning">Edit Course</a>
            <form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this course?');">Delete Course</button>
            </form>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            Course Details
        </div>
        <div class="card-body">
            <p><strong>Summary:</strong> {{ $course->summary }}</p>
            <p><strong>Level:</strong> {{ ucfirst($course->level) }}</p>
            <p><strong>Start Date:</strong> {{ \Carbon\Carbon::parse($course->start_date)->format('M d, Y') }}</p>
            <p><strong>Seats Available:</strong> {{ $course->seats }}</p>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Enrollments</h2>
        <a href="{{ route('enrollments.create.for.course', $course->id) }}" class="btn btn-success">Enroll Student</a>
    </div>

    @if ($course->enrollments->isEmpty())
        <p>No enrollments for this course yet.</p>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Seats Requested</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($course->enrollments as $enrollment)
                    <tr>
                        <td>{{ $enrollment->student_name }}</td>
                        <td>{{ $enrollment->seats_requested }}</td>
                        <td>{{ ucfirst($enrollment->status) }}</td>
                        <td>
                            @if ($enrollment->status === 'pending')
                                <form action="{{ route('enrollments.approve', $enrollment->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                </form>
                            @elseif ($enrollment->status === 'approved')
                                <form action="{{ route('enrollments.drop', $enrollment->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-warning btn-sm">Drop</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
