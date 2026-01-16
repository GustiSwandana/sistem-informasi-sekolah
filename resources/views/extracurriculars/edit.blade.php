@extends('layouts.app')

@section('content')
    <div class="card">
        <h2 class="text-lg font-semibold">Edit Ekskul</h2>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-4 space-y-3" method="POST" action="{{ url('/extracurriculars/' . $extracurricular->id) }}">
            @csrf
            @method('PUT')
            <div>
                <label class="text-sm font-semibold" for="name">Nama</label>
                <input class="mt-1 form-input" id="name" name="name" value="{{ old('name', $extracurricular->name) }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="description">Deskripsi</label>
                <textarea class="mt-1 form-input" id="description" name="description" rows="2">{{ old('description', $extracurricular->description) }}</textarea>
            </div>
            <div class="flex items-center gap-2">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $extracurricular->is_active))>
                <label class="text-sm font-semibold" for="is_active">Aktif</label>
            </div>
            <div class="flex gap-3">
                <button class="btn-primary" type="submit">
                    Simpan Perubahan
                </button>
                <a class="btn-ghost" href="{{ url('/extracurriculars') }}">
                    Kembali
                </a>
            </div>
        </form>
    </div>
@endsection
