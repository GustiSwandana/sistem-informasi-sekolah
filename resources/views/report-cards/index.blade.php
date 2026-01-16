@extends('layouts.app')

@section('content')
    <div class="card">
        <h2 class="text-lg font-semibold">Rapor & Rekap Nilai</h2>

        <form class="mt-4 grid gap-4 md:grid-cols-5" method="GET" action="{{ url('/report-cards') }}">
            <div>
                <label class="text-sm font-semibold" for="class_id">Kelas</label>
                <select class="mt-1 form-input" id="class_id" name="class_id">
                    <option value="">Pilih Kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" @selected($filters['class_id'] == $class->id)>
                            {{ $class->grade_level }} - {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-semibold" for="academic_year">Tahun Ajaran</label>
                <input class="mt-1 form-input" id="academic_year" name="academic_year" value="{{ $filters['academic_year'] }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="semester">Semester</label>
                <select class="mt-1 form-input" id="semester" name="semester">
                    <option value="1" @selected($filters['semester'] === 1)>Ganjil</option>
                    <option value="2" @selected($filters['semester'] === 2)>Genap</option>
                </select>
            </div>
            <div>
                <label class="text-sm font-semibold" for="curriculum">Kurikulum</label>
                <select class="mt-1 form-input" id="curriculum" name="curriculum">
                    <option value="km" @selected($filters['curriculum'] === 'km')>Kurikulum Merdeka</option>
                    <option value="k13" @selected($filters['curriculum'] === 'k13')>Kurikulum 2013</option>
                </select>
            </div>
            <div class="flex items-end">
                <button class="btn-primary" type="submit">
                    Tampilkan
                </button>
            </div>
        </form>

        @if ($filters['class_id'] && $students->isNotEmpty())
            <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                <h3 class="text-base font-semibold">Daftar Siswa</h3>
                <a
                    class="btn-ghost text-xs"
                    href="{{ url('/report-cards/class/' . $filters['class_id']) }}?academic_year={{ $filters['academic_year'] }}&semester={{ $filters['semester'] }}&curriculum={{ $filters['curriculum'] }}"
                >
                    Lihat Rekap Kelas
                </a>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr class="border-b text-left text-slate-500">
                            <th class="py-2">NIS</th>
                            <th class="py-2">Nama</th>
                            <th class="py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            <tr class="border-b">
                                <td class="py-2">{{ $student->nis }}</td>
                                <td class="py-2">{{ $student->name }}</td>
                                <td class="py-2">
                                    <a class="text-amber-600 hover:text-amber-800" href="{{ url('/report-cards/student/' . $student->id) }}?academic_year={{ $filters['academic_year'] }}&semester={{ $filters['semester'] }}&curriculum={{ $filters['curriculum'] }}">
                                        Lihat Rapor
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @elseif ($filters['class_id'])
            <p class="mt-6 text-sm text-slate-500">Belum ada siswa aktif di kelas ini.</p>
        @endif
    </div>
@endsection
