@extends('layouts.app')

@section('content')
    <div class="card">
        <h2 class="text-lg font-semibold">Ekskul Siswa</h2>

        <form class="mt-4 grid gap-4 md:grid-cols-4" method="GET" action="{{ url('/student-extracurriculars') }}">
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
                <label class="text-sm font-semibold" for="extracurricular_id">Ekskul</label>
                <select class="mt-1 form-input" id="extracurricular_id" name="extracurricular_id">
                    <option value="">Pilih Ekskul</option>
                    @foreach ($extras as $extra)
                        <option value="{{ $extra->id }}" @selected($filters['extracurricular_id'] == $extra->id)>
                            {{ $extra->name }}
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
            <form class="mt-6" method="POST" action="{{ url('/student-extracurriculars') }}">
                @csrf
                <input type="hidden" name="class_id" value="{{ $filters['class_id'] }}">
                <input type="hidden" name="extracurricular_id" value="{{ $filters['extracurricular_id'] }}">
                <input type="hidden" name="academic_year" value="{{ $filters['academic_year'] }}">
                <input type="hidden" name="semester" value="{{ $filters['semester'] }}">

                <div class="overflow-x-auto">
                    <table class="table">
                        <thead>
                            <tr class="border-b text-left text-slate-500">
                                <th class="py-2">NIS</th>
                                <th class="py-2">Nama</th>
                                <th class="py-2">Catatan/Penilaian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($students as $student)
                                @php($assignment = $assignments->get($student->id))
                                <tr class="border-b">
                                    <td class="py-2">{{ $student->nis }}</td>
                                    <td class="py-2">{{ $student->name }}</td>
                                    <td class="py-2">
                                        <input class="w-full rounded border border-slate-200 px-2 py-1" type="text" name="rows[{{ $student->id }}][note]" value="{{ $assignment?->note }}" placeholder="Contoh: Aktif dan disiplin">
                                    </td>
                                    <input type="hidden" name="rows[{{ $student->id }}][student_id]" value="{{ $student->id }}">
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    <button class="btn-dark" type="submit">
                        Simpan Ekskul
                    </button>
                </div>
            </form>
        @elseif($filters['class_id'] || $filters['extracurricular_id'])
            <p class="mt-6 text-sm text-slate-500">Belum ada siswa atau ekskul belum dipilih.</p>
        @endif
    </div>
@endsection
