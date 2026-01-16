<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\SchoolProfile;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Models\StudentExtracurricular;
use App\Models\Subject;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportCardController extends Controller
{
    public function index(Request $request)
    {
        $filters = $this->filters($request);
        $classes = ClassRoom::orderBy('grade_level')->orderBy('name')->get();
        $students = collect();

        if ($filters['class_id']) {
            $students = Student::where('class_id', $filters['class_id'])
                ->where('is_active', true)
                ->orderBy('name')
                ->get();
        }

        return view('report-cards.index', [
            'classes' => $classes,
            'students' => $students,
            'filters' => $filters,
        ]);
    }

    public function student(Student $student, Request $request)
    {
        $filters = $this->filters($request);
        $student->load('classRoom');

        $grades = StudentGrade::with('subject')
            ->where('student_id', $student->id)
            ->where('academic_year', $filters['academic_year'])
            ->where('semester', $filters['semester'])
            ->get()
            ->sortBy('subject.name')
            ->values();

        return view('report-cards.student', [
            'student' => $student,
            'grades' => $grades,
            'filters' => $filters,
        ]);
    }

    public function print(Student $student, Request $request)
    {
        $filters = $this->filters($request);
        $student->load('classRoom');

        $grades = StudentGrade::with('subject')
            ->where('student_id', $student->id)
            ->where('academic_year', $filters['academic_year'])
            ->where('semester', $filters['semester'])
            ->get()
            ->sortBy('subject.name')
            ->values();

        $period = $this->periodRange($filters['academic_year'], $filters['semester']);
        $attendanceQuery = Attendance::where('student_id', $student->id);
        if ($period) {
            $attendanceQuery->whereBetween('attendance_date', [$period['start'], $period['end']]);
        }

        $attendanceCounts = $attendanceQuery
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $attendanceSummary = [
            'hadir' => (int) ($attendanceCounts['hadir'] ?? 0),
            'sakit' => (int) ($attendanceCounts['sakit'] ?? 0),
            'izin' => (int) ($attendanceCounts['izin'] ?? 0),
            'alpha' => (int) ($attendanceCounts['alpha'] ?? 0),
        ];

        $school = SchoolProfile::first();

        $extras = StudentExtracurricular::with('extracurricular')
            ->where('student_id', $student->id)
            ->where('academic_year', $filters['academic_year'])
            ->where('semester', $filters['semester'])
            ->get();

        $curriculum = $filters['curriculum'];

        return view('report-cards.print', [
            'school' => $school,
            'student' => $student,
            'grades' => $grades,
            'filters' => $filters,
            'attendance' => $attendanceSummary,
            'extras' => $extras,
            'period' => $period,
            'curriculum' => $curriculum,
        ]);
    }

    public function classRecap(ClassRoom $classRoom, Request $request)
    {
        $filters = $this->filters($request);
        $classRoom->load(['students' => function ($query) {
            $query->where('is_active', true)->orderBy('name');
        }]);

        $subjectStats = StudentGrade::query()
            ->selectRaw('subject_id, avg(knowledge_score) as avg_knowledge, avg(skill_score) as avg_skill, count(*) as total')
            ->where('academic_year', $filters['academic_year'])
            ->where('semester', $filters['semester'])
            ->whereIn('student_id', $classRoom->students->pluck('id'))
            ->groupBy('subject_id')
            ->get()
            ->keyBy('subject_id');

        $subjects = Subject::where('is_active', true)->orderBy('grade_level')->orderBy('name')->get();

        $studentAverages = StudentGrade::query()
            ->selectRaw('student_id, avg(knowledge_score) as avg_knowledge, avg(skill_score) as avg_skill')
            ->where('academic_year', $filters['academic_year'])
            ->where('semester', $filters['semester'])
            ->whereIn('student_id', $classRoom->students->pluck('id'))
            ->groupBy('student_id')
            ->get()
            ->keyBy('student_id');

        return view('report-cards.class', [
            'classRoom' => $classRoom,
            'subjects' => $subjects,
            'subjectStats' => $subjectStats,
            'studentAverages' => $studentAverages,
            'filters' => $filters,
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
            'academic_year' => $academicYear,
            'semester' => (int) $request->query('semester', 1),
            'curriculum' => $request->query('curriculum', 'km'),
        ];
    }

    private function periodRange(string $academicYear, int $semester): ?array
    {
        if (! str_contains($academicYear, '/')) {
            return null;
        }

        [$startYear, $endYear] = array_map('intval', explode('/', $academicYear));
        if (! $startYear || ! $endYear) {
            return null;
        }

        if ($semester === 1) {
            $start = Carbon::create($startYear, 7, 1)->startOfDay();
            $end = Carbon::create($startYear, 12, 31)->endOfDay();
        } else {
            $start = Carbon::create($endYear, 1, 1)->startOfDay();
            $end = Carbon::create($endYear, 6, 30)->endOfDay();
        }

        return [
            'start' => $start->toDateString(),
            'end' => $end->toDateString(),
        ];
    }
}
