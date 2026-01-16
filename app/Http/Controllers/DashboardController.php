<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $totalStudents = Student::where('is_active', true)->count();

        $counts = Attendance::where('attendance_date', $today)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $hadir = (int) ($counts['hadir'] ?? 0);
        $sakit = (int) ($counts['sakit'] ?? 0);
        $izin = (int) ($counts['izin'] ?? 0);
        $alpha = max(0, $totalStudents - ($hadir + $sakit + $izin));

        return view('dashboard', [
            'today' => $today,
            'totalStudents' => $totalStudents,
            'summary' => compact('hadir', 'sakit', 'izin', 'alpha'),
        ]);
    }
}
