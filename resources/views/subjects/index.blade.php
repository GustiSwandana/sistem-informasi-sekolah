@extends('layouts.app')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[1fr_2fr]">
        <div class="card">
            <h2 class="text-lg font-semibold">Tambah Mata Pelajaran</h2>

            @if (session('status'))
                @php($status = session('status'))
                <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-700">
                    {{ $status['message'] }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form class="mt-4 space-y-3" method="POST" action="{{ url('/subjects') }}">
                @csrf
                <div>
                    <label class="text-sm font-semibold" for="code">Kode</label>
                    <input class="mt-1 form-input" id="code" name="code" value="{{ old('code') }}">
                </div>
                <div>
                    <label class="text-sm font-semibold" for="name">Nama</label>
                    <input class="mt-1 form-input" id="name" name="name" value="{{ old('name') }}">
                </div>
                <div>
                    <label class="text-sm font-semibold" for="grade_level">Tingkat</label>
                    <input class="mt-1 form-input" id="grade_level" name="grade_level" value="{{ old('grade_level') }}" placeholder="Contoh: 1">
                </div>
                <div class="flex items-center gap-2">
                    <input id="is_active" name="is_active" type="checkbox" value="1" checked>
                    <label class="text-sm font-semibold" for="is_active">Aktif</label>
                </div>
                <button class="w-full btn-primary" type="submit">
                    Simpan
                </button>
            </form>
        </div>

        <div class="card">
            <h2 class="text-lg font-semibold">Daftar Mata Pelajaran</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr class="border-b text-left text-slate-500">
                            <th class="py-2">Kode</th>
                            <th class="py-2">Nama</th>
                            <th class="py-2">Tingkat</th>
                            <th class="py-2">Status</th>
                            <th class="py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($subjects as $subject)
                            <tr class="border-b">
                                <td class="py-2">{{ $subject->code }}</td>
                                <td class="py-2">{{ $subject->name }}</td>
                                <td class="py-2">{{ $subject->grade_level }}</td>
                                <td class="py-2">{{ $subject->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                                <td class="py-2">
                                    <a class="mr-3 text-amber-600 hover:text-amber-800" href="{{ url('/subjects/' . $subject->id . '/edit') }}">Edit</a>
                                    <form class="inline" method="POST" action="{{ url('/subjects/' . $subject->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-rose-600 hover:text-rose-800" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="py-3 text-slate-400" colspan="5">Belum ada mata pelajaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
