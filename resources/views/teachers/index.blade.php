@extends('layouts.app')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[1fr_2fr]">
        <div class="card">
            <h2 class="text-lg font-semibold">Tambah Guru</h2>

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

            <form class="mt-4 space-y-3" method="POST" action="{{ url('/teachers') }}">
                @csrf
                <div>
                    <label class="text-sm font-semibold" for="name">Nama</label>
                    <input class="mt-1 form-input" id="name" name="name" value="{{ old('name') }}">
                </div>
                <div>
                    <label class="text-sm font-semibold" for="email">Email</label>
                    <input class="mt-1 form-input" id="email" name="email" value="{{ old('email') }}">
                </div>
                <div>
                    <label class="text-sm font-semibold" for="nip">NIP</label>
                    <input class="mt-1 form-input" id="nip" name="nip" value="{{ old('nip') }}">
                </div>
                <div>
                    <label class="text-sm font-semibold" for="phone">Telepon</label>
                    <input class="mt-1 form-input" id="phone" name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label class="text-sm font-semibold" for="position">Jabatan</label>
                    <input class="mt-1 form-input" id="position" name="position" value="{{ old('position') }}">
                </div>
                <div>
                    <label class="text-sm font-semibold" for="address">Alamat</label>
                    <textarea class="mt-1 form-input" id="address" name="address" rows="2">{{ old('address') }}</textarea>
                </div>
                <div>
                    <label class="text-sm font-semibold" for="password">Password</label>
                    <input class="mt-1 form-input" id="password" name="password" type="password">
                </div>
                <button class="w-full btn-primary" type="submit">
                    Simpan
                </button>
            </form>
        </div>

        <div class="card">
            <h2 class="text-lg font-semibold">Daftar Guru</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr class="border-b text-left text-slate-500">
                            <th class="py-2">Nama</th>
                            <th class="py-2">Email</th>
                            <th class="py-2">NIP</th>
                            <th class="py-2">Telepon</th>
                            <th class="py-2">Jabatan</th>
                            <th class="py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($teachers as $teacher)
                            <tr class="border-b">
                                <td class="py-2">{{ $teacher->name }}</td>
                                <td class="py-2">{{ $teacher->email }}</td>
                                <td class="py-2">{{ $teacher->nip ?? '-' }}</td>
                                <td class="py-2">{{ $teacher->phone ?? '-' }}</td>
                                <td class="py-2">{{ $teacher->position ?? '-' }}</td>
                                <td class="py-2">
                                    <a class="mr-3 text-amber-600 hover:text-amber-800" href="{{ url('/teachers/' . $teacher->id . '/edit') }}">Edit</a>
                                    <form class="inline" method="POST" action="{{ url('/teachers/' . $teacher->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-rose-600 hover:text-rose-800" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="py-3 text-slate-400" colspan="6">Belum ada data guru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
