<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->query('date', now()->toDateString());

        $records = Attendance::with('student')
            ->where('attendance_date', $date)
            ->orderBy('check_in_at')
            ->get();

        return view('attendance.index', [
            'records' => $records,
            'date' => $date,
        ]);
    }
}
