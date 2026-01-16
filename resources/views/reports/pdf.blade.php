<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; }
        h1 { margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d1d5db; padding: 6px; text-align: left; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>
    <h1>Laporan Absensi</h1>
    <p>Periode: {{ $filters['start_date'] }} s/d {{ $filters['end_date'] }}</p>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Status</th>
                <th>Waktu Scan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($records as $record)
                <tr>
                    <td>{{ $record->attendance_date->format('Y-m-d') }}</td>
                    <td>{{ $record->student->nis }}</td>
                    <td>{{ $record->student->name }}</td>
                    <td>{{ $record->student->classRoom?->name }}</td>
                    <td>{{ ucfirst($record->status) }}</td>
                    <td>{{ optional($record->scanned_at)->format('H:i:s') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
