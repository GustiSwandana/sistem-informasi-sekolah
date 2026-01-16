<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Absensi Siswa') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="relative overflow-hidden bg-slate-900 text-white">
        <div class="absolute inset-0 opacity-40" style="background-image: radial-gradient(circle at 10% 20%, rgba(251, 191, 36, 0.35), transparent 55%), radial-gradient(circle at 85% 30%, rgba(14, 116, 144, 0.4), transparent 50%);"></div>
        <div class="app-shell relative flex flex-wrap items-center justify-between gap-4 py-6">
            <div>
                <p class="text-xl font-semibold tracking-wide">SIA Sekolah Dasar</p>
                <p class="text-sm text-amber-100">Dashboard akademik terintegrasi</p>
            </div>
            <nav class="flex flex-wrap items-center gap-3 text-sm font-semibold">
                @auth
                    @if (auth()->user()->role === 'student')
                        <a class="rounded-full border border-amber-200/30 px-4 py-2 text-amber-100 hover:border-amber-200 hover:text-white" href="{{ route('student.dashboard') }}">Dashboard Siswa</a>
                    @else
                        <a class="rounded-full border border-white/20 px-4 py-2 text-white/80 hover:border-amber-200 hover:text-white" href="{{ url('/') }}">Dashboard</a>
                        <a class="rounded-full border border-white/20 px-4 py-2 text-white/80 hover:border-amber-200 hover:text-white" href="{{ url('/scan') }}">Scan</a>
                        <a class="rounded-full border border-white/20 px-4 py-2 text-white/80 hover:border-amber-200 hover:text-white" href="{{ url('/students') }}">Siswa</a>
                        <a class="rounded-full border border-white/20 px-4 py-2 text-white/80 hover:border-amber-200 hover:text-white" href="{{ url('/classes') }}">Kelas</a>
                        <a class="rounded-full border border-white/20 px-4 py-2 text-white/80 hover:border-amber-200 hover:text-white" href="{{ url('/teachers') }}">Guru</a>
                        <a class="rounded-full border border-white/20 px-4 py-2 text-white/80 hover:border-amber-200 hover:text-white" href="{{ url('/subjects') }}">Mapel</a>
                        <a class="rounded-full border border-white/20 px-4 py-2 text-white/80 hover:border-amber-200 hover:text-white" href="{{ url('/grades') }}">Nilai</a>
                        <a class="rounded-full border border-white/20 px-4 py-2 text-white/80 hover:border-amber-200 hover:text-white" href="{{ url('/report-cards') }}">Rapor</a>
                        <a class="rounded-full border border-white/20 px-4 py-2 text-white/80 hover:border-amber-200 hover:text-white" href="{{ url('/school-profile') }}">Profil Sekolah</a>
                        <a class="rounded-full border border-white/20 px-4 py-2 text-white/80 hover:border-amber-200 hover:text-white" href="{{ url('/extracurriculars') }}">Ekskul</a>
                        <a class="rounded-full border border-white/20 px-4 py-2 text-white/80 hover:border-amber-200 hover:text-white" href="{{ url('/student-extracurriculars') }}">Ekskul Siswa</a>
                        <a class="rounded-full border border-white/20 px-4 py-2 text-white/80 hover:border-amber-200 hover:text-white" href="{{ url('/reports') }}">Laporan</a>
                    @endif
                    <form method="POST" action="{{ auth()->user()->role === 'student' ? route('student.logout') : route('logout') }}">
                        @csrf
                        <button class="btn-ghost border-white/30 text-white/80 hover:text-white" type="submit">
                            Logout
                        </button>
                    </form>
                @else
                    <a class="rounded-full border border-white/20 px-4 py-2 text-white/80 hover:border-amber-200 hover:text-white" href="{{ route('login') }}">Login Guru/Admin</a>
                    <a class="rounded-full border border-white/20 px-4 py-2 text-white/80 hover:border-amber-200 hover:text-white" href="{{ route('student.login') }}">Login Siswa</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="app-shell py-10">
        @yield('content')
    </main>
</body>
</html>
