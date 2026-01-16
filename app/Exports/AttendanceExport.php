<?php

namespace App\Exports;

use App\Models\Attendance;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AttendanceExport implements FromCollection, WithHeadings
{
    public function __construct(private readonly array $filters)
    {
    }

    public function collection(): Collection
    {
        $query = Attendance::with(['student.classRoom'])
            ->whereBetween('attendance_date', [$this->filters['start_date'], $this->filters['end_date']]);

        if ($this->filters['class_id']) {
            $query->whereHas('student', function ($builder) {
                $builder->where('class_id', $this->filters['class_id']);
            });
        }

        return $query->orderBy('attendance_date')->orderBy('student_id')->get()->map(function ($attendance) {
            return [
                'Tanggal' => $attendance->attendance_date->format('Y-m-d'),
                'NIS' => $attendance->student->nis,
                'Nama' => $attendance->student->name,
                'Kelas' => $attendance->student->classRoom?->name,
                'Status' => ucfirst($attendance->status),
                'Waktu Scan' => optional($attendance->scanned_at)->format('H:i:s'),
            ];
        });
    }

    public function headings(): array
    {
        return ['Tanggal', 'NIS', 'Nama', 'Kelas', 'Status', 'Waktu Scan'];
    }
}
