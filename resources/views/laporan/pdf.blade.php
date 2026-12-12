<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kehadiran</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }

        .kop { width: 100%; border-bottom: 3px solid #0f766e; padding-bottom: 10px; margin-bottom: 16px; }
        .kop td { vertical-align: middle; }
        .kop img { width: 60px; }
        .kop .judul { font-size: 16px; font-weight: bold; color: #0f766e; }
        .kop .sub { font-size: 10px; color: #64748b; }

        .info td { padding: 2px 6px 2px 0; }

        table.data { width: 100%; border-collapse: collapse; margin-top: 12px; }
        table.data th {
            background: #0f766e; color: #fff; padding: 7px 5px;
            border: 1px solid #0f766e; font-size: 10px;
        }
        table.data td { border: 1px solid #cbd5e1; padding: 5px; }
        table.data tr:nth-child(even) td { background: #f1f5f9; }
        .center { text-align: center; }

        .ringkasan { width: 100%; margin-top: 14px; border-collapse: collapse; }
        .ringkasan td {
            border: 1px solid #cbd5e1; padding: 8px; text-align: center; width: 20%;
        }
        .ringkasan .angka { font-size: 16px; font-weight: bold; }

        .ttd { width: 100%; margin-top: 36px; }
        .ttd td { width: 50%; text-align: center; vertical-align: top; }
    </style>
</head>
<body>

    <!-- KOP LAPORAN -->
    <table class="kop">
        <tr>
            @if ($logo)
                <td width="70"><img src="{{ $logo }}" alt="Logo"></td>
            @endif
            <td>
                <div class="judul">SIPRESI - SISTEM INFORMASI KEHADIRAN SISWA</div>
                <div class="sub">Laporan Rekapitulasi Kehadiran Siswa</div>
            </td>
        </tr>
    </table>

    <!-- IDENTITAS LAPORAN -->
    <table class="info">
        <tr>
            <td width="90">Kelas</td>
            <td>: {{ $kelas->nama_kelas }}</td>
        </tr>
        <tr>
            <td>Wali Kelas</td>
            <td>: {{ $kelas->wali_kelas ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tahun Ajaran</td>
            <td>: {{ $kelas->tahun_ajaran }}</td>
        </tr>
        <tr>
            <td>Periode</td>
            <td>: {{ $periode->translatedFormat('F Y') }}</td>
        </tr>
    </table>

    <!-- TABEL REKAP -->
    <table class="data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="14%">NIS</th>
                <th>Nama Siswa</th>
                <th width="8%">Hadir</th>
                <th width="8%">Izin</th>
                <th width="8%">Sakit</th>
                <th width="8%">Alpa</th>
                <th width="8%">Total</th>
                <th width="10%">% Hadir</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekap as $r)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $r->nis }}</td>
                    <td>{{ $r->nama }}</td>
                    <td class="center">{{ $r->hadir }}</td>
                    <td class="center">{{ $r->izin }}</td>
                    <td class="center">{{ $r->sakit }}</td>
                    <td class="center">{{ $r->alpa }}</td>
                    <td class="center">{{ $r->total }}</td>
                    <td class="center">{{ $r->persen }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="center">Belum ada siswa di kelas ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- RINGKASAN -->
    <table class="ringkasan">
        <tr>
            <td><div class="angka">{{ $ringkasan['hadir'] }}</div>Hadir</td>
            <td><div class="angka">{{ $ringkasan['izin'] }}</div>Izin</td>
            <td><div class="angka">{{ $ringkasan['sakit'] }}</div>Sakit</td>
            <td><div class="angka">{{ $ringkasan['alpa'] }}</div>Alpa</td>
            <td><div class="angka">{{ $ringkasan['persen'] }}%</div>Rata-rata Hadir</td>
        </tr>
    </table>

    <!-- TANDA TANGAN -->
    <table class="ttd">
        <tr>
            <td></td>
            <td>
                Dicetak pada {{ now()->translatedFormat('d F Y') }}<br>
                Wali Kelas,
                <br><br><br><br>
                <strong>{{ $kelas->wali_kelas ?? '....................' }}</strong>
            </td>
        </tr>
    </table>

</body>
</html>