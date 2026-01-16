@extends('layouts.app')

@section('content')
    <div class="card">
        <h2>Rekap Absensi</h2>
        <form method="GET" action="{{ url('/attendance') }}" style="margin-bottom: 16px;">
            <label for="date">Tanggal</label>
            <input type="date" id="date" name="date" value="{{ $date }}">
            <div style="margin-top: 12px;">
                <button type="submit">Tampilkan</button>
            </div>
        </form>

        <table>
            <thead>
                <tr>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Masuk</th>
                    <th>Pulang</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($records as $record)
                    <tr>
                        <td>{{ $record->student->nis }}</td>
                        <td>{{ $record->student->name }}</td>
                        <td>{{ $record->student->class_name }}</td>
                        <td>{{ optional($record->check_in_at)->format('H:i') ?? '-' }}</td>
                        <td>{{ optional($record->check_out_at)->format('H:i') ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="muted">Belum ada absensi pada tanggal ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
