@extends('layouts.app')

@section('content')
    <div class="card">
        <h2 class="text-lg font-semibold">Laporan Absensi</h2>

        <form class="mt-4 grid gap-4 md:grid-cols-5" method="GET" action="{{ url('/reports') }}">
            <div>
                <label class="text-sm font-semibold" for="month">Bulan</label>
                <input class="mt-1 form-input" id="month" name="month" type="month" value="{{ $filters['month'] }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="start_date">Tanggal Mulai</label>
                <input class="mt-1 form-input" id="start_date" name="start_date" type="date" value="{{ $filters['start_date'] }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="end_date">Tanggal Selesai</label>
                <input class="mt-1 form-input" id="end_date" name="end_date" type="date" value="{{ $filters['end_date'] }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="class_id">Kelas</label>
                <select class="mt-1 form-input" id="class_id" name="class_id">
                    <option value="">Semua Kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" @selected($filters['class_id'] == $class->id)>
                            {{ $class->grade_level }} - {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button class="btn-primary" type="submit">
                    Filter
                </button>
                <a class="btn-ghost" href="{{ url('/reports/export/pdf') }}?start_date={{ $filters['start_date'] }}&end_date={{ $filters['end_date'] }}&class_id={{ $filters['class_id'] }}&month={{ $filters['month'] }}">
                    PDF
                </a>
                <a class="btn-ghost" href="{{ url('/reports/export/excel') }}?start_date={{ $filters['start_date'] }}&end_date={{ $filters['end_date'] }}&class_id={{ $filters['class_id'] }}&month={{ $filters['month'] }}">
                    Excel
                </a>
            </div>
        </form>

        <div class="mt-6 overflow-x-auto">
            <table class="table">
                <thead>
                    <tr class="border-b text-left text-slate-500">
                        <th class="py-2">Tanggal</th>
                        <th class="py-2">NIS</th>
                        <th class="py-2">Nama</th>
                        <th class="py-2">Kelas</th>
                        <th class="py-2">Status</th>
                        <th class="py-2">Waktu Scan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $record)
                        <tr class="border-b">
                            <td class="py-2">{{ $record->attendance_date->format('Y-m-d') }}</td>
                            <td class="py-2">{{ $record->student->nis }}</td>
                            <td class="py-2">{{ $record->student->name }}</td>
                            <td class="py-2">{{ $record->student->classRoom?->name }}</td>
                            <td class="py-2">{{ ucfirst($record->status) }}</td>
                            <td class="py-2">{{ optional($record->scanned_at)->format('H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="py-3 text-slate-400" colspan="6">Tidak ada data sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
