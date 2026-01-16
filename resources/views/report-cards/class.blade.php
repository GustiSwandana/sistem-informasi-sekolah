@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-lg font-semibold">Rekap Kelas</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Kelas: {{ $classRoom->grade_level }} - {{ $classRoom->name }}
                </p>
            </div>
            <div class="text-right text-sm text-slate-500">
                <p>Tahun Ajaran: {{ $filters['academic_year'] }}</p>
                <p>Semester: {{ $filters['semester'] === 1 ? 'Ganjil' : 'Genap' }}</p>
            </div>
        </div>

        <h3 class="mt-6 text-base font-semibold">Rata-rata per Mata Pelajaran</h3>
        <div class="mt-3 overflow-x-auto">
            <table class="table">
                <thead>
                    <tr class="border-b text-left text-slate-500">
                        <th class="py-2">Mata Pelajaran</th>
                        <th class="py-2">Rata-rata Pengetahuan</th>
                        <th class="py-2">Rata-rata Keterampilan</th>
                        <th class="py-2">Jumlah Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($subjects as $subject)
                        @php($stat = $subjectStats->get($subject->id))
                        <tr class="border-b">
                            <td class="py-2">{{ $subject->name }}</td>
                            <td class="py-2">{{ $stat ? number_format($stat->avg_knowledge, 1) : '-' }}</td>
                            <td class="py-2">{{ $stat ? number_format($stat->avg_skill, 1) : '-' }}</td>
                            <td class="py-2">{{ $stat?->total ?? 0 }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="py-3 text-slate-400" colspan="4">Belum ada mata pelajaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <h3 class="mt-8 text-base font-semibold">Rata-rata per Siswa</h3>
        <div class="mt-3 overflow-x-auto">
            <table class="table">
                <thead>
                    <tr class="border-b text-left text-slate-500">
                        <th class="py-2">NIS</th>
                        <th class="py-2">Nama</th>
                        <th class="py-2">Rata-rata Pengetahuan</th>
                        <th class="py-2">Rata-rata Keterampilan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($classRoom->students as $student)
                        @php($avg = $studentAverages->get($student->id))
                        <tr class="border-b">
                            <td class="py-2">{{ $student->nis }}</td>
                            <td class="py-2">{{ $student->name }}</td>
                            <td class="py-2">{{ $avg ? number_format($avg->avg_knowledge, 1) : '-' }}</td>
                            <td class="py-2">{{ $avg ? number_format($avg->avg_skill, 1) : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="py-3 text-slate-400" colspan="4">Belum ada siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            <a class="btn-ghost" href="{{ url('/report-cards') }}?class_id={{ $classRoom->id }}&academic_year={{ $filters['academic_year'] }}&semester={{ $filters['semester'] }}&curriculum={{ $filters['curriculum'] }}">
                Kembali
            </a>
        </div>
    </div>
@endsection
