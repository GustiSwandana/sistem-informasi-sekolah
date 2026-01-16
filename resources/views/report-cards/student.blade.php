@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-lg font-semibold">Rapor Siswa</h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $student->name }} | NIS {{ $student->nis }}
                </p>
                <p class="text-sm text-slate-500">
                    Kelas: {{ $student->classRoom ? ($student->classRoom->grade_level . ' - ' . $student->classRoom->name) : '-' }}
                </p>
            </div>
            <div class="text-right text-sm text-slate-500">
                <p>Tahun Ajaran: {{ $filters['academic_year'] }}</p>
                <p>Semester: {{ $filters['semester'] === 1 ? 'Ganjil' : 'Genap' }}</p>
            </div>
        </div>

        <div class="mt-6 overflow-x-auto">
            <table class="table">
                <thead>
                    <tr class="border-b text-left text-slate-500">
                        <th class="py-2">Mata Pelajaran</th>
                        <th class="py-2">Pengetahuan</th>
                        <th class="py-2">Keterampilan</th>
                        <th class="py-2">Sikap</th>
                        <th class="py-2">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($grades as $grade)
                        <tr class="border-b">
                            <td class="py-2">{{ $grade->subject->name }}</td>
                            <td class="py-2">{{ $grade->knowledge_score ?? '-' }}</td>
                            <td class="py-2">{{ $grade->skill_score ?? '-' }}</td>
                            <td class="py-2">{{ $grade->attitude ?? '-' }}</td>
                            <td class="py-2">{{ $grade->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="py-3 text-slate-400" colspan="5">Belum ada nilai pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            <a class="mr-2 btn-dark" href="{{ url('/report-cards/student/' . $student->id . '/print') }}?academic_year={{ $filters['academic_year'] }}&semester={{ $filters['semester'] }}&curriculum={{ $filters['curriculum'] }}" target="_blank">
                Cetak Rapor
            </a>
            <a class="btn-ghost" href="{{ url('/report-cards') }}?class_id={{ $student->class_id }}&academic_year={{ $filters['academic_year'] }}&semester={{ $filters['semester'] }}&curriculum={{ $filters['curriculum'] }}">
                Kembali
            </a>
        </div>
    </div>
@endsection
