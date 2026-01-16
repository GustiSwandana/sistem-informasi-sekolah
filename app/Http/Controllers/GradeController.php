<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Models\Subject;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $classes = ClassRoom::orderBy('grade_level')->orderBy('name')->get();
        $subjects = Subject::where('is_active', true)->orderBy('grade_level')->orderBy('name')->get();

        $filters = $this->filters($request);

        $students = collect();
        $grades = collect();

        if ($filters['class_id'] && $filters['subject_id']) {
            $students = Student::with('classRoom')
                ->where('class_id', $filters['class_id'])
                ->where('is_active', true)
                ->orderBy('name')
                ->get();

            $grades = StudentGrade::where('subject_id', $filters['subject_id'])
                ->where('academic_year', $filters['academic_year'])
                ->where('semester', $filters['semester'])
                ->get()
                ->keyBy('student_id');
        }

        return view('grades.index', [
            'classes' => $classes,
            'subjects' => $subjects,
            'students' => $students,
            'grades' => $grades,
            'filters' => $filters,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'academic_year' => 'required|string|max:9',
            'semester' => 'required|integer|min:1|max:2',
            'grades' => 'required|array',
            'grades.*.student_id' => 'required|exists:students,id',
            'grades.*.knowledge_score' => 'nullable|integer|min:0|max:100',
            'grades.*.skill_score' => 'nullable|integer|min:0|max:100',
            'grades.*.attitude' => 'nullable|string|max:10',
            'grades.*.notes' => 'nullable|string|max:120',
        ]);

        $allowedStudentIds = Student::where('class_id', $validated['class_id'])
            ->where('is_active', true)
            ->pluck('id')
            ->flip();

        foreach ($validated['grades'] as $row) {
            if (! $allowedStudentIds->has($row['student_id'])) {
                continue;
            }

            if (
                $row['knowledge_score'] === null
                && $row['skill_score'] === null
                && empty($row['attitude'])
                && empty($row['notes'])
            ) {
                continue;
            }

            StudentGrade::updateOrCreate(
                [
                    'student_id' => $row['student_id'],
                    'subject_id' => $validated['subject_id'],
                    'academic_year' => $validated['academic_year'],
                    'semester' => $validated['semester'],
                ],
                [
                    'knowledge_score' => $row['knowledge_score'],
                    'skill_score' => $row['skill_score'],
                    'attitude' => $row['attitude'] ?: null,
                    'notes' => $row['notes'] ?: null,
                ]
            );
        }

        return back()->with('status', [
            'type' => 'success',
            'message' => 'Nilai siswa berhasil disimpan.',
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
            'subject_id' => $request->query('subject_id'),
            'academic_year' => $academicYear,
            'semester' => (int) $request->query('semester', 1),
        ];
    }
}
