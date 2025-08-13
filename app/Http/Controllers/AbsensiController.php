<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Karyawan; 
use App\Models\Absensi;  
use Carbon\Carbon;       

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        // --- DATA DUMMY (Gantikan dengan data dari database Anda) ---
        $karyawanData = [
            ['id' => 1, 'nama' => 'Hamid Abdul', 'email' => 'hamid.abdul@mail.com', 'nik' => '3215261805040026', 'nomor_hp' => '0812-1401-8947', 'department' => 'Engineer', 'jabatan' => 'Lead, Front End Dev'],
            ['id' => 2, 'nama' => 'Mutiara Fatihah', 'email' => 'mutiara.fth@mail.com', 'nik' => '3215281002040124', 'nomor_hp' => '0819-4390-5690', 'department' => 'Finance', 'jabatan' => 'Lead, Accountant'],
            ['id' => 3, 'nama' => 'Zaky Afrilliansyah', 'email' => 'zakyafrill@mail.com', 'nik' => '3215262804040808', 'nomor_hp' => '0812-1356-9969', 'department' => 'Product', 'jabatan' => 'Lead, Product Manage'],
            ['id' => 4, 'nama' => 'Ibra Halim', 'email' => 'ibra.halim@mail.com', 'nik' => '3215271108092593', 'nomor_hp' => '0821-1118-7905', 'department' => 'Marketing', 'jabatan' => 'Jr. Digital Marketing'],
            ['id' => 5, 'nama' => 'Salsa Syifa', 'email' => 'salsasyf@mail.com', 'nik' => '3215282808041818', 'nomor_hp' => '0858-8236-1592', 'department' => 'Marketing', 'jabatan' => 'Sr. Content Writer'],
            ['id' => 6, 'nama' => 'Zulff Fadilah', 'email' => 'zulf.fadilah@mail.com', 'nik' => '3215241401011110', 'nomor_hp' => '0895-3436-91637', 'department' => 'Engineer', 'jabatan' => 'Sr. DevOps'],
            ['id' => 7, 'nama' => 'Audrey', 'email' => 'audrey@mail.com', 'nik' => '3215240305042658', 'nomor_hp' => '0895-7028-29606', 'department' => 'Product', 'jabatan' => 'Sr. UI/UX Designer'],
            ['id' => 8, 'nama' => 'Zakiyah Risyad', 'email' => 'zakiyah.r@mail.com', 'nik' => '3215222207040135', 'nomor_hp' => '0852-1070-4130', 'department' => 'Finance', 'jabatan' => 'Sr. Accountant'],
        ];
        // Tambahkan lebih banyak data untuk menguji paginasi jika perlu
        for ($i = 9; $i <= 80; $i++) {
            $karyawanData[] = ['id' => $i, 'nama' => "Karyawan $i", 'email' => "karyawan$i@mail.com", 'nik' => '3215'.rand(1000000000, 9999999999), 'nomor_hp' => '08'.rand(1000000000, 9999999999), 'department' => 'Other', 'jabatan' => 'Staff'];
        }

        $statusAbsensi = ['Hadir', 'Terlambat', 'Izin', 'Alpha', 'Sakit', 'Cuti'];
        $rekapAbsensi = [];

        foreach ($karyawanData as $karyawan) {
            // Membuat data absensi 5 minggu x 5 hari secara acak
            for ($minggu = 1; $minggu <= 5; $minggu++) {
                for ($hari = 1; $hari <= 5; $hari++) {
                    $rekapAbsensi[$karyawan['id']][$minggu][$hari] = $statusAbsensi[array_rand($statusAbsensi)];
                }
            }
        }

        // Logika untuk filter pencarian
        $searchQuery = $request->input('search');
        $filteredKaryawan = collect($karyawanData)->when($searchQuery, function ($collection) use ($searchQuery) {
            return $collection->filter(function ($item) use ($searchQuery) {
                // Cari berdasarkan nama, nik, department, atau jabatan
                return str_contains(strtolower($item['nama']), strtolower($searchQuery)) ||
                       str_contains(strtolower($item['nik']), strtolower($searchQuery)) ||
                       str_contains(strtolower($item['department']), strtolower($searchQuery));
            });
        });

        // Logika Paginasi manual
        $page = $request->input('page', 1);
        $perPage = 8;
        $paginatedKaryawan = new LengthAwarePaginator(
            $filteredKaryawan->forPage($page, $perPage),
            $filteredKaryawan->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
        
        // Mengambil nilai filter bulan dan tahun dari request
        $selectedBulan = $request->input('bulan', 'Mei');
        $selectedTahun = $request->input('tahun', '2025');

        return view('rekap-absensi.index', [
            'karyawan' => $paginatedKaryawan,
            'rekapAbsensi' => $rekapAbsensi,
            'selectedBulan' => $selectedBulan,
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
}