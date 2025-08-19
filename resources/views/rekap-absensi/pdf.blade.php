<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Absensi</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 5px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-center { text-align: center; }
        .header-info { margin-bottom: 20px; }
        h1 { font-size: 18px; }
        .karyawan-nama { font-weight: bold; }
        .karyawan-email { font-size: 9px; color: #555; }

        /* Kode status untuk PDF agar lebih ringkas */
        .status-H { background-color: #e6fffa; color: #38a169; } /* Hadir */
        .status-T { background-color: #fffaf0; color: #dd6b20; } /* Terlambat */
        .status-I { background-color: #ebf8ff; color: #3182ce; } /* Izin */
        .status-S { background-color: #f7fafc; color: #718096; } /* Sakit */
        .status-C { background-color: #f3e8ff; color: #805ad5; } /* Cuti */
        .status-A { background-color: #fff5f5; color: #e53e3e; } /* Alpha */

        /* Style untuk tabel keterangan */
        .legend-table { margin-bottom: 20px; width: 80%; }
        .legend-table td { border: 1px solid #eee; padding: 4px; }
        .legend-code { font-weight: bold; text-align: center; }

    </style>
</head>
<body>
    <div class="header-info">
        <h1>Rekap Absensi Karyawan</h1>
        <p><strong>Bulan:</strong> {{ $selectedBulan }} {{ $selectedTahun }}</p>
        <p><strong>Tanggal Cetak:</strong> {{ $tanggalCetak }}</p>
    </div>
    
    {{-- ====================================================== --}}
    {{-- [BARU] Tabel Keterangan Warna --}}
    {{-- ====================================================== --}}
    <h4>Keterangan:</h4>
    <table class="legend-table">
        <tr>
            <td class="status-H legend-code">H</td>
            <td>Hadir</td>
            <td class="status-T legend-code">T</td>
            <td>Terlambat</td>
            <td class="status-I legend-code">I</td>
            <td>Izin</td>
        </tr>
        <tr>
            <td class="status-S legend-code">S</td>
            <td>Sakit</td>
            <td class="status-C legend-code">C</td>
            <td>Cuti</td>
            <td class="status-A legend-code">-</td>
            <td>Alpha / Kosong</td>
        </tr>
    </table>
    {{-- ====================================================== --}}


    <table>
        <thead>
            <tr>
                <th rowspan="2" style="width: 15%;">Nama Karyawan</th>
                <th rowspan="2" style="width: 10%;">Bagian</th>
                @for ($i = 1; $i <= 5; $i++)
                    <th colspan="5" class="text-center">Minggu ke {{ $i }}</th>
                @endfor
            </tr>
            <tr>
                @for ($i = 1; $i <= 5; $i++)
                    @for ($j = 1; $j <= 5; $j++)
                        <th class="text-center">{{ $j }}</th>
                    @endfor
                @endfor
            </tr>
        </thead>
        <tbody>
            @forelse ($karyawan as $item)
                <tr>
                    <td>
                        <div class="karyawan-nama">{{ $item->nama_karyawan }}</div>
                        <div class="karyawan-email">{{ $item->email }}</div>
                    </td>
                    <td>{{ $item->bagian }}</td>
                    
                    @php
                        $absensiKaryawan = $rekapAbsensi[$item->id] ?? [];
                    @endphp
                    @for ($minggu = 1; $minggu <= 5; $minggu++)
                        @for ($hari = 1; $hari <= 5; $hari++)
                            @php
                                $status = $absensiKaryawan[$minggu][$hari] ?? '-'; // Default is now '-'
                                $statusSingkat = '-';
                                $statusClass = '';
                                
                                if ($status !== '-') {
                                    $singkatan = strtoupper(substr($status, 0, 1));
                                    $statusSingkat = $singkatan;
                                    $statusClass = 'status-' . $singkatan;
                                } else {
                                    $statusClass = 'status-A'; // Use Alpha style for '-'
                                }
                            @endphp
                            <td class="text-center {{ $statusClass }}">
                                {{ $statusSingkat }}
                            </td>
                        @endfor
                    @endfor
                </tr>
            @empty
                <tr>
                    <td colspan="27" class="text-center">Tidak ada data karyawan ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>