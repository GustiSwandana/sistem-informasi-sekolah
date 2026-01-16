@extends('layouts.app')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[1fr_2fr]">
        <div class="card">
            <h2 class="text-lg font-semibold">Tambah Siswa</h2>

            @if (session('status'))
                @php($status = session('status'))
                <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-700">
                    {{ $status['message'] }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form class="mt-4 space-y-3" method="POST" action="{{ url('/students') }}">
                @csrf
                <div>
                    <label class="text-sm font-semibold" for="nis">NIS</label>
                    <input class="mt-1 form-input" id="nis" name="nis" value="{{ old('nis') }}">
                </div>
                <div>
                    <label class="text-sm font-semibold" for="nisn">NISN</label>
                    <input class="mt-1 form-input" id="nisn" name="nisn" value="{{ old('nisn') }}">
                </div>
                <div>
                    <label class="text-sm font-semibold" for="name">Nama</label>
                    <input class="mt-1 form-input" id="name" name="name" value="{{ old('name') }}">
                </div>
                <div>
                    <label class="text-sm font-semibold" for="date_of_birth">Tanggal Lahir</label>
                    <input class="mt-1 form-input" id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth') }}">
                </div>
                <div>
                    <label class="text-sm font-semibold" for="address">Alamat</label>
                    <textarea class="mt-1 form-input" id="address" name="address" rows="2">{{ old('address') }}</textarea>
                </div>
                <div>
                    <label class="text-sm font-semibold" for="class_id">Kelas</label>
                    <select class="mt-1 form-input" id="class_id" name="class_id">
                        <option value="">Pilih Kelas</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>
                                {{ $class->grade_level }} - {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm font-semibold" for="parent_name">Nama Orang Tua</label>
                    <input class="mt-1 form-input" id="parent_name" name="parent_name" value="{{ old('parent_name') }}">
                </div>
                <div>
                    <label class="text-sm font-semibold" for="parent_relation">Hubungan</label>
                    <input class="mt-1 form-input" id="parent_relation" name="parent_relation" value="{{ old('parent_relation') }}" placeholder="Ayah/Ibu/Wali">
                </div>
                <div>
                    <label class="text-sm font-semibold" for="parent_phone">Telepon Orang Tua</label>
                    <input class="mt-1 form-input" id="parent_phone" name="parent_phone" value="{{ old('parent_phone') }}">
                </div>
                <div>
                    <label class="text-sm font-semibold" for="parent_address">Alamat Orang Tua</label>
                    <textarea class="mt-1 form-input" id="parent_address" name="parent_address" rows="2">{{ old('parent_address') }}</textarea>
                </div>
                <div class="flex items-center gap-2">
                    <input id="is_active" name="is_active" type="checkbox" value="1" checked>
                    <label class="text-sm font-semibold" for="is_active">Aktif</label>
                </div>
                <button class="w-full btn-primary" type="submit">
                    Simpan
                </button>
            </form>
        </div>

        <div class="card">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-lg font-semibold">Daftar Siswa</h2>
                <form method="POST" action="{{ url('/students/generate-accounts') }}">
                    @csrf
                    <button class="btn-ghost text-xs" type="submit">
                        Generate Akun Siswa
                    </button>
                </form>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr class="border-b text-left text-slate-500">
                            <th class="py-2">NIS</th>
                            <th class="py-2">NISN</th>
                            <th class="py-2">Nama</th>
                            <th class="py-2">Kelas</th>
                            <th class="py-2">Orang Tua</th>
                            <th class="py-2">Status</th>
                            <th class="py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($students as $student)
                            <tr class="border-b">
                                <td class="py-2">{{ $student->nis }}</td>
                                <td class="py-2">{{ $student->nisn ?? '-' }}</td>
                                <td class="py-2">{{ $student->name }}</td>
                                <td class="py-2">
                                    {{ $student->classRoom ? ($student->classRoom->grade_level . ' - ' . $student->classRoom->name) : '-' }}
                                </td>
                                <td class="py-2">{{ $student->parent_name ?? '-' }}</td>
                                <td class="py-2">{{ $student->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                                <td class="py-2">
                                    <a class="mr-3 text-slate-600 hover:text-slate-800" href="{{ url('/students/' . $student->id . '/card') }}">ID Card</a>
                                    <a class="mr-3 text-amber-600 hover:text-amber-800" href="{{ url('/students/' . $student->id . '/edit') }}">Edit</a>
                                    <form class="inline" method="POST" action="{{ url('/students/' . $student->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-rose-600 hover:text-rose-800" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="py-3 text-slate-400" colspan="7">Belum ada data siswa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
