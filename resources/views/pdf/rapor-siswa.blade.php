<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rapor Perkembangan Belajar — {{ $pendaftaran->nama_siswa }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #18181b; font-size: 12px; line-height: 1.5; }
        .header { border-bottom: 2px solid #0284c7; padding-bottom: 12px; margin-bottom: 20px; }
        .brand { font-size: 18px; font-weight: bold; color: #0284c7; }
        .meta { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .meta td { padding: 6px 8px; border: 1px solid #e4e4e7; }
        .label { font-weight: bold; background-color: #f4f4f5; width: 30%; }
        .score-box { background: #f0f9ff; border: 1px solid #bae6fd; padding: 14px; border-radius: 6px; margin-bottom: 18px; }
        .footer { margin-top: 36px; text-align: right; font-size: 11px; color: #52525b; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">BIMBEL AQILA — LAPORAN PERKEMBANGAN BELAJAR</div>
        <div>Periode Evaluasi: <strong>{{ $laporan->periode }}</strong></div>
    </div>

    <table class="meta">
        <tr>
            <td class="label">Kode Pendaftaran</td>
            <td>{{ $pendaftaran->kode_pendaftaran }}</td>
        </tr>
        <tr>
            <td class="label">Nama Siswa</td>
            <td>{{ $pendaftaran->nama_siswa }}</td>
        </tr>
        <tr>
            <td class="label">Program & Materi</td>
            <td>{{ $pendaftaran->paketBelajar?->nama_paket }} — {{ $pendaftaran->materi_dipilih }}</td>
        </tr>
        <tr>
            <td class="label">Mentor Pengajar</td>
            <td>{{ $pendaftaran->selectedMentor?->user?->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Total Kehadiran</td>
            <td>{{ $laporan->total_hadir }} Pertemuan</td>
        </tr>
    </table>

    <div class="score-box">
        <strong>Nilai Rata-Rata Evaluasi:</strong> {{ number_format((float) $laporan->rata_rata_nilai, 2) }} / 100
    </div>

    <div>
        <strong>Catatan Evaluasi & Rekomendasi Mentor:</strong>
        <p>{{ $laporan->catatan_akhir }}</p>
    </div>

    <div class="footer">
        Dicetak resmi oleh Sistem Akademik Bimbel Aqila pada {{ $generatedAt->format('d/m/Y H:i') }} WIB
    </div>
</body>
</html>