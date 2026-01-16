@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-md card">
        <h1 class="text-2xl font-semibold">Login Guru/Admin</h1>
        <p class="mt-2 text-sm text-slate-500">Masuk menggunakan email dan password.</p>

        @if (session('status'))
            <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-4 space-y-4" method="POST" action="{{ route('login') }}">
            @csrf
            <div>
                <label class="text-sm font-semibold" for="email">Email</label>
                <input class="mt-1 form-input" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </div>
            <div>
                <label class="text-sm font-semibold" for="password">Password</label>
                <input class="mt-1 form-input" id="password" name="password" type="password" required autocomplete="current-password">
            </div>
            <div class="flex items-center gap-2">
                <input id="remember" name="remember" type="checkbox" value="1">
                <label class="text-sm text-slate-500" for="remember">Ingat saya</label>
            </div>
            <button class="w-full btn-primary" type="submit">
                Login
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-slate-500">
            Siswa? <a class="text-amber-600 hover:text-amber-700" href="{{ route('student.login') }}">Login di sini</a>
        </p>
    </div>
@endsection
