@extends('layouts.app')

@section('content')
    <div class="card">
        <h1 class="text-2xl font-semibold">Dashboard</h1>
        <p class="mt-2 text-sm text-slate-500">Ringkasan kehadiran tanggal {{ $today }}</p>

        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4">
                <p class="text-sm text-emerald-700">Hadir</p>
                <p class="text-2xl font-semibold text-emerald-900">{{ $summary['hadir'] }}</p>
            </div>
            <div class="rounded-lg border border-amber-200 bg-amber-50 p-4">
                <p class="text-sm text-amber-700">Sakit</p>
                <p class="text-2xl font-semibold text-amber-900">{{ $summary['sakit'] }}</p>
            </div>
            <div class="rounded-lg border border-sky-200 bg-sky-50 p-4">
                <p class="text-sm text-sky-700">Izin</p>
                <p class="text-2xl font-semibold text-sky-900">{{ $summary['izin'] }}</p>
            </div>
            <div class="rounded-lg border border-rose-200 bg-rose-50 p-4">
                <p class="text-sm text-rose-700">Alpha</p>
                <p class="text-2xl font-semibold text-rose-900">{{ $summary['alpha'] }}</p>
            </div>
        </div>

        <p class="mt-6 text-sm text-slate-500">Total siswa aktif: {{ $totalStudents }}</p>
    </div>
@endsection
