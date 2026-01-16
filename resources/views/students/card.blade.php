@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-xl card">
        <div class="flex flex-wrap items-center gap-6">
            <img class="h-[260px] w-[260px]" src="{{ $qrUrl }}" alt="QR {{ $student->name }}">
            <div>
                <h2 class="text-xl font-semibold">ID Card Siswa</h2>
                <p class="mt-2 text-lg font-semibold">{{ $student->name }}</p>
                <p class="text-sm text-slate-500">NIS: {{ $student->nis }}</p>
                <p class="text-sm text-slate-500">
                    Kelas: {{ $student->classRoom ? ($student->classRoom->grade_level . ' - ' . $student->classRoom->name) : '-' }}
                </p>
                <button class="mt-4 btn-primary" type="button" onclick="window.print()">
                    Cetak
                </button>
            </div>
        </div>
        <p class="mt-4 text-xs text-slate-500">QR berisi: {{ $payload }}</p>
    </div>

    <style>
        @media print {
            header,
            nav,
            button {
                display: none !important;
            }

            body {
                background: #ffffff;
            }
        }
    </style>
@endsection
