@extends('layouts.app')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[1fr_2fr]">
        <div class="card">
            <h2 class="text-lg font-semibold">Tambah Kelas</h2>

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

            <form class="mt-4 space-y-3" method="POST" action="{{ url('/classes') }}">
                @csrf
                <div>
                    <label class="text-sm font-semibold" for="grade_level">Tingkat</label>
                    <input class="mt-1 form-input" id="grade_level" name="grade_level" value="{{ old('grade_level') }}" placeholder="Contoh: X">
                </div>
                <div>
                    <label class="text-sm font-semibold" for="name">Nama Kelas</label>
                    <input class="mt-1 form-input" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: IPA 1">
                </div>
                <button class="w-full btn-primary" type="submit">
                    Simpan
                </button>
            </form>
        </div>

        <div class="card">
            <h2 class="text-lg font-semibold">Daftar Kelas</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr class="border-b text-left text-slate-500">
                            <th class="py-2">Tingkat</th>
                            <th class="py-2">Nama</th>
                            <th class="py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($classes as $class)
                            <tr class="border-b">
                                <td class="py-2">{{ $class->grade_level }}</td>
                                <td class="py-2">{{ $class->name }}</td>
                                <td class="py-2">
                                    <a class="mr-3 text-amber-600 hover:text-amber-800" href="{{ url('/classes/' . $class->id . '/edit') }}">Edit</a>
                                    <form class="inline" method="POST" action="{{ url('/classes/' . $class->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-rose-600 hover:text-rose-800" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="py-3 text-slate-400" colspan="3">Belum ada data kelas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
