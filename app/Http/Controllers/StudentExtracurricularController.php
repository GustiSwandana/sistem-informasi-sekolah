<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\Extracurricular;
use App\Models\Student;
use App\Models\StudentExtracurricular;
use Illuminate\Http\Request;

class StudentExtracurricularController extends Controller
{
    public function index(Request $request)
    {
        $filters = $this->filters($request);
        $classes = ClassRoom::orderBy('grade_level')->orderBy('name')->get();
        $extras = Extracurricular::where('is_active', true)->orderBy('name')->get();

        $students = collect();
        $assignments = collect();

        if ($filters['class_id'] && $filters['extracurricular_id']) {
            $students = Student::where('class_id', $filters['class_id'])
                ->where('is_active', true)
                ->orderBy('name')
                ->get();

            $assignments = StudentExtracurricular::where('extracurricular_id', $filters['extracurricular_id'])
                ->where('academic_year', $filters['academic_year'])
                ->where('semester', $filters['semester'])
                ->get()
                ->keyBy('student_id');
        }

        return view('student-extracurriculars.index', [
            'classes' => $classes,
            'extras' => $extras,
            'students' => $students,
            'assignments' => $assignments,
            'filters' => $filters,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'extracurricular_id' => 'required|exists:extracurriculars,id',
            'academic_year' => 'required|string|max:9',
            'semester' => 'required|integer|min:1|max:2',
            'rows' => 'required|array',
            'rows.*.student_id' => 'required|exists:students,id',
            'rows.*.note' => 'nullable|string|max:120',
        ]);

        $allowedStudentIds = Student::where('class_id', $validated['class_id'])
            ->where('is_active', true)
            ->pluck('id')
            ->flip();

        foreach ($validated['rows'] as $row) {
            if (! $allowedStudentIds->has($row['student_id'])) {
                continue;
            }

            if (empty($row['note'])) {
                continue;
            }

            StudentExtracurricular::updateOrCreate(
                [
                    'student_id' => $row['student_id'],
                    'extracurricular_id' => $validated['extracurricular_id'],
                    'academic_year' => $validated['academic_year'],
                    'semester' => $validated['semester'],
                ],
                [
                    'note' => $row['note'],
                ]
            );
        }

        return back()->with('status', [
            'type' => 'success',
            'message' => 'Data ekskul siswa disimpan.',
        ]);
    }

    private function filters(Request $request): array
    {
        $academicYear = $request->query('academic_year');
        if (! $academicYear) {
            $startYear = (int) now()->format('Y');
            $academicYear = $startYear . '/' . ($startYear + 1);
        }

        return [
            'class_id' => $request->query('class_id'),
            'extracurricular_id' => $request->query('extracurricular_id'),
            'academic_year' => $academicYear,
            'semester' => (int) $request->query('semester', 1),
        ];
    }
}
