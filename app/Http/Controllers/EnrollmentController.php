<?php

namespace App\Http\Controllers;

use App\Actions\ApproveEnrollmentAction;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function createForCourse(Course $course)
    {
        return view('enrollments.create', compact('course'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'student_name' => 'required|string|max:255',
            'seats_requested' => 'required|integer|min:1',
        ]);

        $enrollment = Enrollment::create($validatedData);

        return redirect()->route('courses.show', $enrollment->course_id)->with('success', 'Enrollment created successfully!');
    }

    public function approve(Enrollment $enrollment, ApproveEnrollmentAction $approveEnrollmentAction)
    {
        $approvedEnrollment = $approveEnrollmentAction->execute($enrollment);

        return redirect()->route('courses.show', $approvedEnrollment->course_id)->with('success', 'Enrollment approved successfully!');
    }

    public function drop(Enrollment $enrollment)
    {
        abort_if($enrollment->status !== 'approved', 400, 'Enrollment can only be dropped if its status is approved.');

        $enrollment->update(['status' => 'dropped']);

        return redirect()->route('courses.show', $enrollment->course_id)->with('success', 'Enrollment dropped successfully!');
    }
}
