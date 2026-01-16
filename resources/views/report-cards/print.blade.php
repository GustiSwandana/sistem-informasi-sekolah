<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rapor Siswa</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: "Times New Roman", serif; color: #111827; margin: 0; }
        .page { padding: 28px 36px; }
        .header { text-align: center; border-bottom: 2px solid #111827; padding-bottom: 12px; }
        .header h1 { margin: 0; font-size: 18px; letter-spacing: 1px; }
        .header p { margin: 4px 0 0; font-size: 12px; }
        .section { margin-top: 18px; }
        .section h2 { margin: 0 0 8px; font-size: 14px; text-transform: uppercase; }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 6px 20px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #1f2937; padding: 6px; }
        th { background: #f3f4f6; text-align: left; }
        .signature { margin-top: 28px; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; text-align: center; font-size: 12px; }
        .signature p { margin: 0; }
        .print-actions { margin-top: 16px; text-align: right; }
        .btn { border: 1px solid #1f2937; padding: 6px 12px; font-size: 12px; background: #111827; color: #fff; cursor: pointer; }
        @media print {
            .print-actions { display: none; }
            .page { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <h1>RAPOR PESERTA DIDIK</h1>
            <p>
                {{ $school?->name ?? 'Nama Sekolah' }}
                @if ($school?->npsn)
                    | NPSN {{ $school->npsn }}
                @endif
            </p>
            <p>
                {{ $school?->address ?? 'Alamat Sekolah' }}
                @if ($school?->city)
                    , {{ $school->city }}
                @endif
                @if ($school?->province)
                    , {{ $school->province }}
                @endif
            </p>
        </div>

        <div class="section">
            <h2>Identitas Peserta Didik</h2>
            <div class="grid">
                <div>Nama: {{ $student->name }}</div>
                <div>NIS / NISN: {{ $student->nis }} / {{ $student->nisn ?? '-' }}</div>
                <div>Kelas: {{ $student->classRoom ? ($student->classRoom->grade_level . ' - ' . $student->classRoom->name) : '-' }}</div>
                <div>Tahun Ajaran: {{ $filters['academic_year'] }}</div>
                <div>Semester: {{ $filters['semester'] === 1 ? 'Ganjil' : 'Genap' }}</div>
                <div>Alamat: {{ $student->address ?? '-' }}</div>
                <div>Orang Tua/Wali: {{ $student->parent_name ?? '-' }}</div>
                <div>Hubungan: {{ $student->parent_relation ?? '-' }}</div>
            </div>
        </div>

        <div class="section">
            <h2>Nilai Akademik - {{ $curriculum === 'k13' ? 'Kurikulum 2013' : 'Kurikulum Merdeka' }}</h2>
            <table>
                <thead>
                    <tr>
                        <th>Mata Pelajaran</th>
                        @if ($curriculum === 'k13')
                            <th>Pengetahuan</th>
                            <th>Deskripsi Pengetahuan</th>
                            <th>Keterampilan</th>
                            <th>Deskripsi Keterampilan</th>
                        @else
                            <th>Pengetahuan</th>
                            <th>Keterampilan</th>
                            <th>Capaian</th>
                            <th>Catatan</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($grades as $grade)
                        <tr>
                            <td>{{ $grade->subject->name }}</td>
                            <td>{{ $grade->knowledge_score ?? '-' }}</td>
                            @php
                                $kn = $grade->knowledge_score ?? 0;
                                $sk = $grade->skill_score ?? 0;
                                $avg = ($kn + $sk) / 2;
                                if ($avg >= 90) { $predikat = 'SB'; $desc = 'Sangat baik, menunjukkan penguasaan yang tinggi.'; }
                                elseif ($avg >= 80) { $predikat = 'B'; $desc = 'Baik, kompetensi tercapai dengan konsisten.'; }
                                elseif ($avg >= 70) { $predikat = 'C'; $desc = 'Cukup, masih perlu penguatan.'; }
                                else { $predikat = 'D'; $desc = 'Perlu pendampingan lebih lanjut.'; }
                                $descKnowledge = $grade->notes ?? $desc;
                                $descSkill = $grade->notes ?? $desc;
                            @endphp
                            @if ($curriculum === 'k13')
                                <td>{{ $descKnowledge }}</td>
                                <td>{{ $grade->skill_score ?? '-' }}</td>
                                <td>{{ $descSkill }}</td>
                            @else
                                <td>{{ $grade->skill_score ?? '-' }}</td>
                                <td>{{ $predikat }}</td>
                                <td>{{ $grade->notes ?? $desc }}</td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Belum ada nilai pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="section">
            <h2>Ekstrakurikuler</h2>
            <table>
                <thead>
                    <tr>
                        <th>Kegiatan</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($extras as $extra)
                        <tr>
                            <td>{{ $extra->extracurricular->name }}</td>
                            <td>{{ $extra->note ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2">Belum ada data ekskul.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="section">
            <h2>Rekap Kehadiran</h2>
            <table>
                <thead>
                    <tr>
                        <th>Hadir</th>
                        <th>Sakit</th>
                        <th>Izin</th>
                        <th>Alpha</th>
                        <th>Periode</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $attendance['hadir'] }}</td>
                        <td>{{ $attendance['sakit'] }}</td>
                        <td>{{ $attendance['izin'] }}</td>
                        <td>{{ $attendance['alpha'] }}</td>
                        <td>
                            @if ($period)
                                {{ $period['start'] }} s/d {{ $period['end'] }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="section">
            <h2>Catatan Wali Kelas</h2>
            <table>
                <tr>
                    <td style="height: 70px;">Siswa menunjukkan perkembangan yang baik selama semester ini.</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h2>Penguatan Karakter</h2>
            <table>
                <tr>
                    <td style="height: 50px;">Menunjukkan sikap disiplin, tanggung jawab, dan kerja sama yang baik.</td>
                </tr>
            </table>
        </div>

        <div class="signature">
            <div>
                <p>Orang Tua/Wali</p>
                <p style="margin-top: 60px;">(...............................)</p>
            </div>
            <div>
                <p>Wali Kelas</p>
                <p style="margin-top: 60px;">(...............................)</p>
            </div>
            <div>
                <p>Kepala Sekolah</p>
                <p style="margin-top: 60px;">( {{ $school?->principal_name ?? '...............................' }} )</p>
            </div>
        </div>

        <div class="print-actions">
            <button class="btn" onclick="window.print()">Cetak</button>
        </div>
    </div>
</body>
</html>
