<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawan;
use App\Models\Absensi;
use App\Models\KeteranganKehadiran;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Schema;
use PDF;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        // =================================================================
        // LANGKAH 1: PERSIAPAN FILTER & TANGGAL
        // =================================================================

        $searchQuery = $request->input('search');
        $selectedBulanName = $request->input('bulan', Carbon::now()->isoFormat('MMMM'));
        $selectedTahun = $request->input('tahun', Carbon::now()->year);

        // [MODIFIKASI] Cara yang lebih andal untuk mendapatkan angka bulan
        $daftarBulan = [
            'Januari' => 1, 'Februari' => 2, 'Maret' => 3, 'April' => 4, 'Mei' => 5, 'Juni' => 6,
            'Juli' => 7, 'Agustus' => 8, 'September' => 9, 'Oktober' => 10, 'November' => 11, 'Desember' => 12
        ];
        $bulanAngka = $daftarBulan[$selectedBulanName] ?? Carbon::now()->month;

        // Tentukan tanggal awal dan akhir bulan berdasarkan input
        $startDate = Carbon::create($selectedTahun, $bulanAngka, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        // =================================================================
        // LANGKAH 2: AMBIL DATA DARI DATABASE
        // =================================================================

        $karyawanQuery = Karyawan::query()
            ->when($searchQuery, function ($query, $search) {
                return $query->where('nama_karyawan', 'like', "%{$search}%")
                            ->orWhere('nik', 'like', "%{$search}%")
                            ->orWhere('bagian', 'like', "%{$search}%");
            });

        $karyawan = $karyawanQuery->paginate(8)->appends($request->query());
        $karyawanIds = $karyawan->pluck('id');

        $absensiBulanIni = Absensi::whereIn('karyawan_id', $karyawanIds)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->get()
            ->keyBy(fn($item) => $item->karyawan_id . '-' . Carbon::parse($item->tanggal)->format('Y-m-d'));

        $keteranganBulanIni = collect();
        if (Schema::hasTable('keterangan_kehadirans')) {
            $keteranganBulanIni = KeteranganKehadiran::whereIn('karyawan_id', $karyawanIds)
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->get()
                ->keyBy(fn($item) => $item->karyawan_id . '-' . Carbon::parse($item->tanggal)->format('Y-m-d'));
        }

        // =================================================================
        // LANGKAH 3: PROSES DATA UNTUK VIEW
        // =================================================================

        $rekapAbsensi = [];
        $jamMasukStandar = Carbon::createFromTimeString('09:00:00');

        foreach ($karyawan as $item) {
            $rekapAbsensi[$item->id] = [];
            $period = CarbonPeriod::create($startDate, $endDate);

            foreach ($period as $date) {
                if ($date->isWeekday()) {
                    $minggu = $date->weekOfMonth;
                    $hari = $date->dayOfWeekIso;
                    $key = $item->id . '-' . $date->format('Y-m-d');
                    
                    $status = '-';

                    if ($keteranganBulanIni->has($key)) {
                        $status = $keteranganBulanIni->get($key)->status;
                    } elseif ($absensiBulanIni->has($key)) {
                        $absensiHariIni = $absensiBulanIni->get($key);
                        if ($absensiHariIni->jam_masuk) {
                            $jamMasuk = Carbon::parse($absensiHariIni->jam_masuk);
                            $status = $jamMasuk->gt($jamMasukStandar) ? 'Terlambat' : 'Hadir';
                        }
                    }

                    if ($minggu <= 5 && $hari <= 5) {
                        $rekapAbsensi[$item->id][$minggu][$hari] = $status;
                    }
                }
            }
        }

        // =================================================================
        // LANGKAH 4: KIRIM DATA KE VIEW
        // =================================================================
        return view('rekap-absensi.index', [
            'karyawan' => $karyawan,
            'rekapAbsensi' => $rekapAbsensi,
            'selectedBulan' => $selectedBulanName,
            'selectedTahun' => $selectedTahun,
        ]);
    }
    
    public function showScanPage()
    {
        return view('kehadiran-scan.index');
    }

    /**
     * Method untuk menyimpan data scan absensi (masuk dan pulang).
     */
    public function storeScan(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'karyawan_id' => 'required',
            'action' => 'required|in:masuk,pulang',
        ]);

        $karyawanId = $request->input('karyawan_id');
        $action = $request->input('action');
        $today = Carbon::today();

        // 2. Cari karyawan berdasarkan ID yang diinput
        $karyawan = Karyawan::find($karyawanId);

        if (!$karyawan) {
            return back()->with('error', "ID Karyawan '{$karyawanId}' tidak ditemukan.");
        }

        // 3. Logika untuk Absen MASUK
        if ($action == 'masuk') {
            $absensiHariIni = Absensi::where('karyawan_id', $karyawan->id)
                ->whereDate('tanggal', $today)
                ->first();

            if ($absensiHariIni) {
                return back()->with('error', "{$karyawan->nama_karyawan} sudah melakukan absen masuk hari ini.");
            }

            Absensi::create([
                'karyawan_id' => $karyawan->id,
                'tanggal' => $today,
                'jam_masuk' => Carbon::now(),
            ]);

            return back()->with('success', "Absen Masuk berhasil: Selamat datang, {$karyawan->nama_karyawan}!");
        }

        // 4. Logika untuk Absen PULANG
        if ($action == 'pulang') {
            $absensiHariIni = Absensi::where('karyawan_id', $karyawan->id)
                ->whereDate('tanggal', $today)
                ->first();

            if (!$absensiHariIni) {
                return back()->with('error', "{$karyawan->nama_karyawan} belum melakukan absen masuk hari ini.");
            }

            if ($absensiHariIni->jam_pulang) {
                return back()->with('error', "{$karyawan->nama_karyawan} sudah melakukan absen pulang hari ini.");
            }

            // Update record dengan jam pulang
            $absensiHariIni->update([
                'jam_pulang' => Carbon::now(),
            ]);

            return back()->with('success', "Absen Pulang berhasil: Terima kasih, {$karyawan->nama_karyawan}!");
        }

        return back()->with('error', 'Aksi tidak dikenal.');
    }

    /**
     * Membuat dan mengunduh file PDF rekap absensi.
     */
    public function downloadPDF(Request $request)
    {
        // Langkah 1 & 2: Sama seperti di index, tapi tanpa paginasi
        $searchQuery = $request->input('search');
        $selectedBulanName = $request->input('bulan', Carbon::now()->isoFormat('MMMM'));
        $selectedTahun = $request->input('tahun', Carbon::now()->year);

        try {
            $bulanAngka = Carbon::createFromLocaleFormat('F', $selectedBulanName, 'id_ID')->month;
        } catch (\Exception $e) {
            $bulanAngka = Carbon::now()->month;
        }

        $karyawan = Karyawan::query()
            ->when($searchQuery, function ($query, $search) {
                return $query->where('nama_karyawan', 'like', "%{$search}%")
                            ->orWhere('nik', 'like', "%{$search}%")
                            ->orWhere('bagian', 'like', "%{$search}%");
            })->get(); // Gunakan get() untuk mengambil semua data

        // Langkah 3: Definisikan rentang tanggal
        $startDate = Carbon::create($selectedTahun, $bulanAngka, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        // Langkah 4: Ambil data absensi dan keterangan
        $absensiBulanIni = Absensi::whereBetween('tanggal', [$startDate, $endDate])
            ->get()
            ->keyBy(fn($item) => $item->karyawan_id . '-' . Carbon::parse($item->tanggal)->format('Y-m-d'));
        
        $keteranganBulanIni = collect();
        if (Schema::hasTable('keterangan_kehadirans')) {
            $keteranganBulanIni = KeteranganKehadiran::whereBetween('tanggal', [$startDate, $endDate])
                ->get()
                ->keyBy(fn($item) => $item->karyawan_id . '-' . Carbon::parse($item->tanggal)->format('Y-m-d'));
        }

        // Langkah 5: Proses data
        $rekapAbsensi = [];
        $jamMasukStandar = Carbon::createFromTimeString('09:00:00');

        foreach ($karyawan as $item) {
            $rekapAbsensi[$item->id] = [];
            $period = CarbonPeriod::create($startDate, $endDate);

            foreach ($period as $date) {
                if ($date->isWeekday()) {
                    $minggu = $date->weekOfMonth;
                    $hari = $date->dayOfWeekIso;
                    $key = $item->id . '-' . $date->format('Y-m-d');
                    
                    $status = '-';

                    if ($keteranganBulanIni->has($key)) {
                        $status = $keteranganBulanIni->get($key)->status;
                    } elseif ($absensiBulanIni->has($key)) {
                        $absensiHariIni = $absensiBulanIni->get($key);
                        $jamMasuk = Carbon::parse($absensiHariIni->jam_masuk);
                        $status = $jamMasuk->gt($jamMasukStandar) ? 'Terlambat' : 'Hadir';
                    }

                    if ($minggu <= 5 && $hari <= 5) {
                        $rekapAbsensi[$item->id][$minggu][$hari] = $status;
                    }
                }
            }
        }
        
        // Langkah 6: Siapkan data untuk PDF
        $data = [
            'karyawan' => $karyawan,
            'rekapAbsensi' => $rekapAbsensi,
            'selectedBulan' => $selectedBulanName,
            'selectedTahun' => $selectedTahun,
            'tanggalCetak' => Carbon::now()->isoFormat('D MMMM YYYY'),
        ];

        $pdf = PDF::loadView('rekap-absensi.pdf', $data)->setPaper('a4', 'landscape');
        
        return $pdf->download("rekap-absensi-{$selectedBulanName}-{$selectedTahun}.pdf");
    }
}
