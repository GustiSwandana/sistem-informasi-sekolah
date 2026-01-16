@extends('layouts.app')

@section('content')
    <div class="card">
        <h1 class="text-2xl font-semibold">Dashboard Siswa</h1>
        @if ($student)
            <p class="mt-2 text-sm text-slate-500">{{ $student->name }} | NIS {{ $student->nis }}</p>
            <p class="text-sm text-slate-500">
                Kelas: {{ $student->classRoom ? ($student->classRoom->grade_level . ' - ' . $student->classRoom->name) : '-' }}
            </p>
        @endif

        <div class="mt-6 overflow-x-auto">
            <table class="table">
                <thead>
                    <tr class="border-b text-left text-slate-500">
                        <th class="py-2">Tanggal</th>
                        <th class="py-2">Status</th>
                        <th class="py-2">Waktu Scan</th>
                        <th class="py-2">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $record)
                        <tr class="border-b">
                            <td class="py-2">{{ $record->attendance_date->format('Y-m-d') }}</td>
                            <td class="py-2">{{ ucfirst($record->status) }}</td>
                            <td class="py-2">{{ optional($record->scanned_at)->format('H:i') }}</td>
                            <td class="py-2">{{ $record->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="py-3 text-slate-400" colspan="4">Belum ada riwayat absensi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
