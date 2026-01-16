<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('classRoom')
            ->orderBy('class_id')
            ->orderBy('name')
            ->get();

        $classes = ClassRoom::orderBy('grade_level')->orderBy('name')->get();

        return view('students.index', compact('students', 'classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|string|max:32|unique:students,nis',
            'nisn' => 'nullable|string|max:32|unique:students,nisn',
            'name' => 'required|string|max:120',
            'date_of_birth' => 'required|date',
            'address' => 'nullable|string|max:500',
            'parent_name' => 'nullable|string|max:120',
            'parent_relation' => 'nullable|string|max:60',
            'parent_phone' => 'nullable|string|max:30',
            'parent_address' => 'nullable|string|max:500',
            'class_id' => 'required|exists:classes,id',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $student = Student::create($validated);
        $this->ensureStudentUser($student);

        return back()->with('status', [
            'type' => 'success',
            'message' => 'Siswa berhasil ditambahkan.',
        ]);
    }

    public function edit(Student $student)
    {
        $classes = ClassRoom::orderBy('grade_level')->orderBy('name')->get();

        return view('students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'nis' => 'required|string|max:32|unique:students,nis,' . $student->id,
            'nisn' => 'nullable|string|max:32|unique:students,nisn,' . $student->id,
            'name' => 'required|string|max:120',
            'date_of_birth' => 'required|date',
            'address' => 'nullable|string|max:500',
            'parent_name' => 'nullable|string|max:120',
            'parent_relation' => 'nullable|string|max:60',
            'parent_phone' => 'nullable|string|max:30',
            'parent_address' => 'nullable|string|max:500',
            'class_id' => 'required|exists:classes,id',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $student->update($validated);
        $this->ensureStudentUser($student);

        return back()->with('status', [
            'type' => 'success',
            'message' => 'Data siswa diperbarui.',
        ]);
    }

    public function destroy(Student $student)
    {
        User::where('student_id', $student->id)->delete();
        $student->delete();

        return back()->with('status', [
            'type' => 'success',
            'message' => 'Data siswa dihapus.',
        ]);
    }

    public function card(Student $student)
    {
        $payload = $student->nis;
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=260x260&data='
            . urlencode($payload);

        return view('students.card', [
            'student' => $student->load('classRoom'),
            'payload' => $payload,
            'qrUrl' => $qrUrl,
        ]);
    }

    public function generateAccounts()
    {
        $students = Student::whereNotNull('date_of_birth')->get();
        $created = 0;

        foreach ($students as $student) {
            $wasNew = $this->ensureStudentUser($student);
            if ($wasNew) {
                $created++;
            }
        }

        return back()->with('status', [
            'type' => 'success',
            'message' => "Akun siswa diperbarui. Total akun baru: {$created}.",
        ]);
    }

    private function ensureStudentUser(Student $student): bool
    {
        $user = User::updateOrCreate(
            ['student_id' => $student->id],
            [
                'name' => $student->name,
                'email' => $this->studentEmail($student->nis),
                'password' => Hash::make($student->date_of_birth->format('Y-m-d')),
                'role' => 'student',
            ]
        );

        return $user->wasRecentlyCreated;
    }

    private function studentEmail(string $nis): string
    {
        return strtolower($nis) . '@student.local';
    }
}
