<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Database\QueryException;

class ScanController extends Controller
{
    public function show()
    {
        return view('scan');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'barcode' => 'required|string|max:64',
        ]);

        $student = Student::where('nis', $validated['barcode'])
            ->where('is_active', true)
            ->with('classRoom')
            ->first();

        if (!$student) {
            return $this->jsonResponse([
                'status' => 'error',
                'message' => 'Barcode tidak dikenal atau siswa tidak aktif.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $today = now()->toDateString();
        $attendance = Attendance::where('student_id', $student->id)
            ->where('attendance_date', $today)
            ->first();

        if ($attendance) {
            return $this->jsonResponse([
                'status' => 'info',
                'message' => 'Siswa sudah absen hari ini.',
                'student' => $this->studentPayload($student),
            ], Response::HTTP_OK);
        }

        try {
            $attendance = Attendance::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'attendance_date' => $today,
                ],
                [
                    'status' => 'hadir',
                    'scanned_at' => now(),
                    'teacher_id' => optional($request->user())->id,
                ]
            );
        } catch (QueryException $exception) {
            return $this->jsonResponse([
                'status' => 'info',
                'message' => 'Siswa sudah absen hari ini.',
                'student' => $this->studentPayload($student),
            ], Response::HTTP_OK);
        }

        if (! $attendance->wasRecentlyCreated) {
            return $this->jsonResponse([
                'status' => 'info',
                'message' => 'Siswa sudah absen hari ini.',
                'student' => $this->studentPayload($student),
            ], Response::HTTP_OK);
        }

        return $this->jsonResponse([
            'status' => 'success',
            'message' => 'Absen berhasil.',
            'student' => $this->studentPayload($student),
        ], Response::HTTP_CREATED);
    }

    public function manualStore(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|string|max:32',
            'status' => 'required|in:hadir,sakit,izin,alpha',
            'notes' => 'nullable|string|max:255',
        ]);

        $student = Student::where('nis', $validated['nis'])
            ->where('is_active', true)
            ->with('classRoom')
            ->first();

        if (!$student) {
            return $this->jsonResponse([
                'status' => 'error',
                'message' => 'NIS tidak ditemukan atau siswa tidak aktif.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $today = now()->toDateString();
        try {
            $attendance = Attendance::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'attendance_date' => $today,
                ],
                [
                    'status' => $validated['status'],
                    'scanned_at' => now(),
                    'teacher_id' => optional($request->user())->id,
                    'notes' => $validated['notes'] ?? null,
                ]
            );
        } catch (QueryException $exception) {
            return $this->jsonResponse([
                'status' => 'info',
                'message' => 'Siswa sudah absen hari ini.',
                'student' => $this->studentPayload($student),
            ], Response::HTTP_OK);
        }

        if (! $attendance->wasRecentlyCreated) {
            return $this->jsonResponse([
                'status' => 'info',
                'message' => 'Siswa sudah absen hari ini.',
                'student' => $this->studentPayload($student),
            ], Response::HTTP_OK);
        }

        return $this->jsonResponse([
            'status' => 'success',
            'message' => 'Absensi manual tersimpan.',
            'student' => $this->studentPayload($student),
        ], Response::HTTP_CREATED);
    }

    private function jsonResponse(array $payload, int $status)
    {
        if (request()->expectsJson()) {
            return response()->json($payload, $status);
        }

        return back()->with('status', $payload);
    }

    private function studentPayload(Student $student): array
    {
        return [
            'name' => $student->name,
            'nis' => $student->nis,
            'class' => $student->classRoom?->name,
        ];
    }
}
