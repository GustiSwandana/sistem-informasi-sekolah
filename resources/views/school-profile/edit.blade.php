@extends('layouts.app')

@section('content')
    <div class="card">
        <h2 class="text-lg font-semibold">Profil Sekolah</h2>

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

        <form class="mt-4 grid gap-4 md:grid-cols-2" method="POST" action="{{ url('/school-profile') }}">
            @csrf
            @method('PUT')
            <div class="md:col-span-2">
                <label class="text-sm font-semibold" for="name">Nama Sekolah</label>
                <input class="mt-1 form-input" id="name" name="name" value="{{ old('name', $profile->name ?? '') }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="npsn">NPSN</label>
                <input class="mt-1 form-input" id="npsn" name="npsn" value="{{ old('npsn', $profile->npsn ?? '') }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="nss">NSS</label>
                <input class="mt-1 form-input" id="nss" name="nss" value="{{ old('nss', $profile->nss ?? '') }}">
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-semibold" for="address">Alamat</label>
                <input class="mt-1 form-input" id="address" name="address" value="{{ old('address', $profile->address ?? '') }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="city">Kota/Kabupaten</label>
                <input class="mt-1 form-input" id="city" name="city" value="{{ old('city', $profile->city ?? '') }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="province">Provinsi</label>
                <input class="mt-1 form-input" id="province" name="province" value="{{ old('province', $profile->province ?? '') }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="phone">Telepon</label>
                <input class="mt-1 form-input" id="phone" name="phone" value="{{ old('phone', $profile->phone ?? '') }}">
            </div>
            <div>
                <label class="text-sm font-semibold" for="email">Email</label>
                <input class="mt-1 form-input" id="email" name="email" value="{{ old('email', $profile->email ?? '') }}">
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-semibold" for="principal_name">Nama Kepala Sekolah</label>
                <input class="mt-1 form-input" id="principal_name" name="principal_name" value="{{ old('principal_name', $profile->principal_name ?? '') }}">
            </div>
            <div class="md:col-span-2">
                <button class="btn-primary" type="submit">
                    Simpan Profil
                </button>
            </div>
        </form>
    </div>
@endsection
