<?php

namespace App\Actions;

use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;

class ApproveEnrollmentAction
{
    public function execute(Enrollment $enrollment): Enrollment
    {
        abort_if($enrollment->status !== 'pending', 400, 'Enrollment can only be approved if its status is pending.');

        return DB::transaction(function () use ($enrollment) {
            $enrollment->course->decrement('seats', $enrollment->seats_requested);
            $enrollment->update(['status' => 'approved']);

            return $enrollment;
        });
    }
}
