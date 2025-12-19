<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::query();

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->input('search') . '%');
        }

        $courses = $query->select('id', 'title', 'level', 'start_date', 'seats')->get();

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function show(Course $course)
    {
        $course->load('enrollments');

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'required|string',
            'level' => 'required|in:beginner,intermediate,advanced',
            'start_date' => 'required|date',
            'seats' => 'required|integer|min:0',
        ]);

        $course = Course::create($validatedData);

        return redirect()->route('courses.index')->with('success', 'Course created successfully!');
    }

    public function update(Request $request, Course $course)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'required|string',
            'level' => 'required|in:beginner,intermediate,advanced',
            'start_date' => 'required|date',
            'seats' => 'required|integer|min:0',
        ]);

        $course->update($validatedData);

        return redirect()->route('courses.show', $course->id)->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        abort_if($course->enrollments()->where('status', 'approved')->exists(), 400, 'Cannot delete course with approved enrollments.');

        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully!');
    }
}