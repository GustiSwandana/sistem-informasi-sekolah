@extends('layouts.app')

@section('content')
    <div class="card">
        <h2 class="text-lg font-semibold">Edit Siswa</h2>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-4 space-y-3" method="POST" action="{{ url('/students/' . $student->id) }}">
            @csrf
            @method('PUT')
            <div>
                <label class="text-sm font-semibold" for="nis">NIS</label>
                <input class="mt-1 form-input" id="nis" name="nis" value="{{ old('nis', $student->nis) }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="nisn">NISN</label>
                <input class="mt-1 form-input" id="nisn" name="nisn" value="{{ old('nisn', $student->nisn) }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="name">Nama</label>
                <input class="mt-1 form-input" id="name" name="name" value="{{ old('name', $student->name) }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="date_of_birth">Tanggal Lahir</label>
                <input class="mt-1 form-input" id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth', optional($student->date_of_birth)->format('Y-m-d')) }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="address">Alamat</label>
                <textarea class="mt-1 form-input" id="address" name="address" rows="2">{{ old('address', $student->address) }}</textarea>
            </div>
            <div>
                <label class="text-sm font-semibold" for="class_id">Kelas</label>
                <select class="mt-1 form-input" id="class_id" name="class_id">
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" @selected(old('class_id', $student->class_id) == $class->id)>
                            {{ $class->grade_level }} - {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-semibold" for="parent_name">Nama Orang Tua</label>
                <input class="mt-1 form-input" id="parent_name" name="parent_name" value="{{ old('parent_name', $student->parent_name) }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="parent_relation">Hubungan</label>
                <input class="mt-1 form-input" id="parent_relation" name="parent_relation" value="{{ old('parent_relation', $student->parent_relation) }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="parent_phone">Telepon Orang Tua</label>
                <input class="mt-1 form-input" id="parent_phone" name="parent_phone" value="{{ old('parent_phone', $student->parent_phone) }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="parent_address">Alamat Orang Tua</label>
                <textarea class="mt-1 form-input" id="parent_address" name="parent_address" rows="2">{{ old('parent_address', $student->parent_address) }}</textarea>
            </div>
            <div class="flex items-center gap-2">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $student->is_active))>
                <label class="text-sm font-semibold" for="is_active">Aktif</label>
            </div>
            <div class="flex gap-3">
                <button class="btn-primary" type="submit">
                    Simpan Perubahan
                </button>
                <a class="btn-ghost" href="{{ url('/students') }}">
                    Kembali
                </a>
            </div>
        </form>
    </div>
@endsection
