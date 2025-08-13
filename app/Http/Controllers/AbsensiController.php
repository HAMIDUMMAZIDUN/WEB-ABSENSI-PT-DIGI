<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawan;
use App\Models\Absensi;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class AbsensiController extends Controller
{
    /**
     * Menampilkan halaman rekap absensi dengan data dari database.
     */
    public function index(Request $request)
    {
        // 1. Mengambil nilai filter dari request, dengan nilai default bulan & tahun saat ini
        $searchQuery = $request->input('search');
        $selectedBulanName = $request->input('bulan', Carbon::now()->isoFormat('MMMM'));
        $selectedTahun = $request->input('tahun', Carbon::now()->year);

        // Konversi nama bulan (String) ke angka (Integer)
        // Menggunakan 'id_ID' untuk memastikan parsing nama bulan Bahasa Indonesia
        try {
            $bulanAngka = Carbon::createFromLocaleFormat('F', $selectedBulanName, 'id_ID')->month;
        } catch (\Exception $e) {
            // Fallback ke bulan saat ini jika nama bulan tidak valid
            $bulanAngka = Carbon::now()->month;
        }

        // 2. Mengambil data karyawan dari database dengan filter dan paginasi
        $karyawanQuery = Karyawan::query()
            ->when($searchQuery, function ($query, $search) {
                return $query->where('nama_karyawan', 'like', "%{$search}%")
                             ->orWhere('nik', 'like', "%{$search}%")
                             ->orWhere('bagian', 'like', "%{$search}%"); // 'bagian' diasumsikan sebagai department
            });

        // Terapkan paginasi, misalnya 8 karyawan per halaman
        $karyawan = $karyawanQuery->paginate(8);

        // 3. Mengambil semua data absensi untuk bulan dan tahun yang dipilih
        $startDate = Carbon::create($selectedTahun, $bulanAngka, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $absensiBulanIni = Absensi::whereBetween('tanggal', [$startDate, $endDate])
            ->get()
            ->keyBy(function ($item) {
                // Buat kunci unik: 'karyawan_id-tanggal' untuk pencarian cepat
                return $item->karyawan_id . '-' . Carbon::parse($item->tanggal)->format('Y-m-d');
            });

        // 4. Memproses data absensi ke dalam format yang dibutuhkan view (5x5 grid)
        $rekapAbsensi = [];
        $jamMasukStandar = Carbon::createFromTimeString('09:00:00'); // Tentukan jam masuk standar di sini

        foreach ($karyawan as $item) {
            $rekapAbsensi[$item->id] = [];
            $period = CarbonPeriod::create($startDate, $endDate);

            foreach ($period as $date) {
                // Hanya proses hari kerja (Senin-Jumat)
                if ($date->isWeekday()) {
                    $minggu = $date->weekOfMonth;
                    $hari = $date->dayOfWeekIso; // 1 untuk Senin, 5 untuk Jumat

                    // Cek jika ada data absensi untuk karyawan ini pada tanggal ini
                    $key = $item->id . '-' . $date->format('Y-m-d');
                    $absensiHariIni = $absensiBulanIni->get($key);

                    $status = 'Alpha'; // Default status jika tidak ada data

                    if ($absensiHariIni) {
                        $jamMasuk = Carbon::parse($absensiHariIni->jam_masuk);
                        // Tentukan status berdasarkan jam masuk
                        $status = $jamMasuk->gt($jamMasukStandar) ? 'Terlambat' : 'Hadir';
                    }
                    // CATATAN: Untuk status 'Izin', 'Sakit', 'Cuti', Anda perlu mengambil
                    // data dari tabel lain (misal: 'keterangan_kehadiran') dan menambahkannya di sini.

                    // Masukkan status ke dalam grid 5x5
                    if ($minggu <= 5 && $hari <= 5) {
                        $rekapAbsensi[$item->id][$minggu][$hari] = $status;
                    }
                }
            }
        }

        // 5. Kirim data ke view
        return view('rekap-absensi.index', [
            'karyawan' => $karyawan,
            'rekapAbsensi' => $rekapAbsensi,
            'selectedBulan' => $selectedBulanName,
            'selectedTahun' => $selectedTahun,
        ]);
    }

    /**
     * Menampilkan halaman untuk scan QR Code.
     */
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
}
