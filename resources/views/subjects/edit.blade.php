@extends('layouts.app')

@section('content')
    <div class="card">
        <h2 class="text-lg font-semibold">Edit Mata Pelajaran</h2>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-4 space-y-3" method="POST" action="{{ url('/subjects/' . $subject->id) }}">
            @csrf
            @method('PUT')
            <div>
                <label class="text-sm font-semibold" for="code">Kode</label>
                <input class="mt-1 form-input" id="code" name="code" value="{{ old('code', $subject->code) }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="name">Nama</label>
                <input class="mt-1 form-input" id="name" name="name" value="{{ old('name', $subject->name) }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="grade_level">Tingkat</label>
                <input class="mt-1 form-input" id="grade_level" name="grade_level" value="{{ old('grade_level', $subject->grade_level) }}">
            </div>
            <div class="flex items-center gap-2">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $subject->is_active))>
                <label class="text-sm font-semibold" for="is_active">Aktif</label>
            </div>
            <div class="flex gap-3">
                <button class="btn-primary" type="submit">
                    Simpan Perubahan
                </button>
                <a class="btn-ghost" href="{{ url('/subjects') }}">
                    Kembali
                </a>
            </div>
        </form>
    </div>
@endsection
