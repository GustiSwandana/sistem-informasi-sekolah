@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-md card">
        <h1 class="text-2xl font-semibold">Login Siswa</h1>
        <p class="mt-2 text-sm text-slate-500">Masuk menggunakan NIS dan tanggal lahir.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-4 space-y-4" method="POST" action="{{ route('student.login.store') }}">
            @csrf
            <div>
                <label class="text-sm font-semibold" for="nis">NIS</label>
                <input class="mt-1 form-input" id="nis" name="nis" type="text" value="{{ old('nis') }}" autofocus>
            </div>
            <div>
                <label class="text-sm font-semibold" for="date_of_birth">Tanggal Lahir</label>
                <input class="mt-1 form-input" id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth') }}">
            </div>
            <button class="w-full btn-primary" type="submit">
                Masuk
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-slate-500">
            Guru/Admin? <a class="text-amber-600 hover:text-amber-700" href="{{ route('login') }}">Login di sini</a>
        </p>
    </div>
@endsection
