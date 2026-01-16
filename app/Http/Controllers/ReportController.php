<?php

namespace App\Http\Controllers;

use App\Exports\AttendanceExport;
use App\Models\Attendance;
use App\Models\ClassRoom;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $filters = $this->filters($request);

        $query = Attendance::with(['student.classRoom'])
            ->whereBetween('attendance_date', [$filters['start_date'], $filters['end_date']]);

        if ($filters['class_id']) {
            $query->whereHas('student', function ($builder) use ($filters) {
                $builder->where('class_id', $filters['class_id']);
            });
        }

        $records = $query->orderBy('attendance_date')->orderBy('student_id')->get();
        $classes = ClassRoom::orderBy('grade_level')->orderBy('name')->get();

        return view('reports.index', [
            'records' => $records,
            'classes' => $classes,
            'filters' => $filters,
        ]);
    }

    public function exportExcel(Request $request)
    {
        $filters = $this->filters($request);

        return Excel::download(new AttendanceExport($filters), 'laporan-absensi.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $filters = $this->filters($request);

        $query = Attendance::with(['student.classRoom'])
            ->whereBetween('attendance_date', [$filters['start_date'], $filters['end_date']]);

        if ($filters['class_id']) {
            $query->whereHas('student', function ($builder) use ($filters) {
                $builder->where('class_id', $filters['class_id']);
            });
        }

        $records = $query->orderBy('attendance_date')->orderBy('student_id')->get();

        $pdf = Pdf::loadView('reports.pdf', [
            'records' => $records,
            'filters' => $filters,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-absensi.pdf');
    }

    private function filters(Request $request): array
    {
        $month = $request->query('month');
        if ($month) {
            $startDate = Carbon::parse($month . '-01')->startOfMonth()->toDateString();
            $endDate = Carbon::parse($month . '-01')->endOfMonth()->toDateString();
        } else {
            $startDate = $request->query('start_date', now()->toDateString());
            $endDate = $request->query('end_date', now()->toDateString());
        }

        return [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'class_id' => $request->query('class_id'),
            'month' => $month,
        ];
    }
}
