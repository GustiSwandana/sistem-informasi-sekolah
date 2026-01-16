@extends('layouts.app')

@section('content')
    <div class="card">
        <h2 class="text-lg font-semibold">Edit Guru</h2>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-4 space-y-3" method="POST" action="{{ url('/teachers/' . $teacher->id) }}">
            @csrf
            @method('PUT')
            <div>
                <label class="text-sm font-semibold" for="name">Nama</label>
                <input class="mt-1 form-input" id="name" name="name" value="{{ old('name', $teacher->name) }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="email">Email</label>
                <input class="mt-1 form-input" id="email" name="email" value="{{ old('email', $teacher->email) }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="nip">NIP</label>
                <input class="mt-1 form-input" id="nip" name="nip" value="{{ old('nip', $teacher->nip) }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="phone">Telepon</label>
                <input class="mt-1 form-input" id="phone" name="phone" value="{{ old('phone', $teacher->phone) }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="position">Jabatan</label>
                <input class="mt-1 form-input" id="position" name="position" value="{{ old('position', $teacher->position) }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="address">Alamat</label>
                <textarea class="mt-1 form-input" id="address" name="address" rows="2">{{ old('address', $teacher->address) }}</textarea>
            </div>
            <div>
                <label class="text-sm font-semibold" for="password">Password Baru (opsional)</label>
                <input class="mt-1 form-input" id="password" name="password" type="password">
            </div>
            <div class="flex gap-3">
                <button class="btn-primary" type="submit">
                    Simpan Perubahan
                </button>
                <a class="btn-ghost" href="{{ url('/teachers') }}">
                    Kembali
                </a>
            </div>
        </form>
    </div>
@endsection
