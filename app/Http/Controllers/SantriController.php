<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SantriController extends Controller
{
    /**
     * Show the Santri Portal for student role.
     */
    public function portal()
    {
        $user = Auth::user();

        // If admin visits, allow them to view or redirect to admin dashboard
        if ($user->isAdmin() && !$user->student_id) {
            // Admin can see sample santri view or go to dashboard
            $student = Student::first();
        } else {
            $student = $user->student;
            
            // If student record not linked, try matching by email or name
            if (!$student) {
                $student = Student::where('name', $user->name)->first() ?? Student::first();
            }
        }

        $grade = $student ? $student->latestGrade : null;
        $attendance = $student ? $student->latestAttendance : null;

        return view('santri.portal', compact('user', 'student', 'grade', 'attendance'));
    }
}
