@extends('layouts.app')

@section('content')
    <div class="card">
        <h2 class="text-lg font-semibold">Edit Kelas</h2>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-4 space-y-3" method="POST" action="{{ url('/classes/' . $classRoom->id) }}">
            @csrf
            @method('PUT')
            <div>
                <label class="text-sm font-semibold" for="grade_level">Tingkat</label>
                <input class="mt-1 form-input" id="grade_level" name="grade_level" value="{{ old('grade_level', $classRoom->grade_level) }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="name">Nama Kelas</label>
                <input class="mt-1 form-input" id="name" name="name" value="{{ old('name', $classRoom->name) }}">
            </div>
            <div class="flex gap-3">
                <button class="btn-primary" type="submit">
                    Simpan Perubahan
                </button>
                <a class="btn-ghost" href="{{ url('/classes') }}">
                    Kembali
                </a>
            </div>
        </form>
    </div>
@endsection
