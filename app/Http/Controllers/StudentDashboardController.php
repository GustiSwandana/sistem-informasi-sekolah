<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class StudentDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $student = $user?->student?->load('classRoom');

        $records = $student
            ? Attendance::where('student_id', $student->id)->orderByDesc('attendance_date')->limit(30)->get()
            : collect();

        return view('students.dashboard', [
            'student' => $student,
            'records' => $records,
        ]);
    }
}
