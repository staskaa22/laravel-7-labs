@extends('layouts.app')

@section('content')
    <h1>Enroll in Course: {{ $course->title }}</h1>

    <form action="{{ route('enrollments.store') }}" method="POST">
        @csrf
        <input type="hidden" name="course_id" value="{{ $course->id }}">
        <div class="mb-3">
            <label for="student_name" class="form-label">Student Name</label>
            <input type="text" class="form-control" id="student_name" name="student_name" value="{{ old('student_name') }}" required>
            @error('student_name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="seats_requested" class="form-label">Seats Requested</label>
            <input type="number" class="form-control" id="seats_requested" name="seats_requested" value="{{ old('seats_requested') }}" min="1" required>
            @error('seats_requested')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Enroll</button>
        <a href="{{ route('courses.show', $course->id) }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
