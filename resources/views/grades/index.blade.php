@extends('layouts.app')

@section('content')
    <div class="card">
        <h2 class="text-lg font-semibold">Input Nilai Siswa</h2>

        <form class="mt-4 grid gap-4 md:grid-cols-4" method="GET" action="{{ url('/grades') }}">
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
                <label class="text-sm font-semibold" for="subject_id">Mata Pelajaran</label>
                <select class="mt-1 form-input" id="subject_id" name="subject_id">
                    <option value="">Pilih Mata Pelajaran</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected($filters['subject_id'] == $subject->id)>
                            {{ $subject->grade_level }} - {{ $subject->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-semibold" for="academic_year">Tahun Ajaran</label>
                <input class="mt-1 form-input" id="academic_year" name="academic_year" value="{{ $filters['academic_year'] }}" placeholder="2025/2026">
            </div>
            <div>
                <label class="text-sm font-semibold" for="semester">Semester</label>
                <select class="mt-1 form-input" id="semester" name="semester">
                    <option value="1" @selected($filters['semester'] === 1)>Ganjil</option>
                    <option value="2" @selected($filters['semester'] === 2)>Genap</option>
                </select>
            </div>
            <div class="md:col-span-4 flex gap-2">
                <button class="btn-primary" type="submit">
                    Tampilkan
                </button>
            </div>
        </form>

        @if (session('status'))
            @php($status = session('status'))
            <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-700">
                {{ $status['message'] }}
            </div>
        @endif

        @if ($students->isNotEmpty())
            <form class="mt-6" method="POST" action="{{ url('/grades') }}">
                @csrf
                <input type="hidden" name="class_id" value="{{ $filters['class_id'] }}">
                <input type="hidden" name="subject_id" value="{{ $filters['subject_id'] }}">
                <input type="hidden" name="academic_year" value="{{ $filters['academic_year'] }}">
                <input type="hidden" name="semester" value="{{ $filters['semester'] }}">

                <div class="overflow-x-auto">
                    <table class="table">
                        <thead>
                            <tr class="border-b text-left text-slate-500">
                                <th class="py-2">NIS</th>
                                <th class="py-2">Nama</th>
                                <th class="py-2">Pengetahuan</th>
                                <th class="py-2">Keterampilan</th>
                                <th class="py-2">Sikap</th>
                                <th class="py-2">Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($students as $student)
                                @php($grade = $grades->get($student->id))
                                <tr class="border-b">
                                    <td class="py-2">{{ $student->nis }}</td>
                                    <td class="py-2">{{ $student->name }}</td>
                                    <td class="py-2">
                                        <input class="w-24 rounded border border-slate-200 px-2 py-1" type="number" name="grades[{{ $student->id }}][knowledge_score]" value="{{ $grade?->knowledge_score }}" min="0" max="100">
                                    </td>
                                    <td class="py-2">
                                        <input class="w-24 rounded border border-slate-200 px-2 py-1" type="number" name="grades[{{ $student->id }}][skill_score]" value="{{ $grade?->skill_score }}" min="0" max="100">
                                    </td>
                                    <td class="py-2">
                                        <input class="w-24 rounded border border-slate-200 px-2 py-1" type="text" name="grades[{{ $student->id }}][attitude]" value="{{ $grade?->attitude }}" placeholder="A/B/C">
                                    </td>
                                    <td class="py-2">
                                        <input class="w-full rounded border border-slate-200 px-2 py-1" type="text" name="grades[{{ $student->id }}][notes]" value="{{ $grade?->notes }}">
                                    </td>
                                    <input type="hidden" name="grades[{{ $student->id }}][student_id]" value="{{ $student->id }}">
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    <button class="btn-dark" type="submit">
                        Simpan Nilai
                    </button>
                </div>
            </form>
        @elseif($filters['class_id'] || $filters['subject_id'])
            <p class="mt-6 text-sm text-slate-500">Belum ada siswa untuk kelas dan mata pelajaran tersebut.</p>
        @endif
    </div>
@endsection
