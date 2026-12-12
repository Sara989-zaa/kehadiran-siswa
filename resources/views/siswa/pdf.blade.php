<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Siswa</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }

        .kop { width: 100%; border-bottom: 3px solid #0f766e; padding-bottom: 10px; margin-bottom: 14px; }
        .kop td { vertical-align: middle; }
        .kop img { width: 60px; }
        .kop .judul { font-size: 16px; font-weight: bold; color: #0f766e; }
        .kop .sub { font-size: 10px; color: #64748b; }

        h3 { text-align: center; margin: 0 0 4px; }
        .sub-judul { text-align: center; margin: 0 0 4px; color: #475569; }
        .filter { text-align: center; font-size: 10px; color: #64748b; margin: 0 0 6px; }

        table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data th {
            background: #0f766e; color: #fff; padding: 7px 5px;
            border: 1px solid #0f766e; font-size: 10px;
        }
        table.data td { border: 1px solid #cbd5e1; padding: 5px; }
        table.data tr:nth-child(even) td { background: #f1f5f9; }
        .center { text-align: center; }

        .total { margin-top: 10px; }
        .tanggal { text-align: right; margin-top: 18px; }
    </style>
</head>
<body>

    <!-- KOP -->
    <table class="kop">
        <tr>
            @if ($logo)
                <td width="70"><img src="{{ $logo }}" alt="Logo"></td>
            @endif
            <td>
                <div class="judul">SIPRESI - SISTEM INFORMASI KEHADIRAN SISWA</div>
                <div class="sub">Laporan Data Siswa</div>
            </td>
        </tr>
    </table>

    <h3>LAPORAN DATA SISWA</h3>
    <p class="sub-judul">{{ $judul }}</p>

    @if (count($infoFilter) > 0)
        <p class="filter">{{ implode('  |  ', $infoFilter) }}</p>
    @endif

    <!-- TABEL -->
    <table class="data">
        <thead>
            <tr>
                <th width="6%">No</th>
                <th width="16%">NIS</th>
                <th>Nama Siswa</th>
                <th width="18%">Jenis Kelamin</th>
                <th width="18%">Kelas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($siswa as $s)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $s->nis }}</td>
                    <td>{{ $s->nama }}</td>
                    <td class="center">{{ $s->jenis_kelamin }}</td>
                    <td class="center">{{ $s->kelas->nama_kelas ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="center">Data siswa tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">Total: <strong>{{ $siswa->count() }}</strong> siswa</div>

    <div class="tanggal">
        Tanggal cetak: {{ now()->translatedFormat('d F Y') }}
    </div>

</body>
</html>