<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawan; // Pastikan model Karyawan di-import
use App\Models\Absensi;  // Pastikan model Absensi di-import
use Carbon\Carbon;       // Import Carbon untuk manajemen waktu

class KehadiranController extends Controller
{
    /**
     * Menampilkan halaman untuk scan kehadiran.
     */
    public function create()
    {
        return view('kehadiran.scan');
    }

    /**
     * Menyimpan data absensi yang di-scan.
     */
    public function store(Request $request)
    {
        // 1. Validasi input dari form
        $request->validate([
            'karyawan_id' => 'required',
            'action' => 'required|in:masuk,pulang',
        ]);

        $karyawanNik = $request->input('karyawan_id');
        $action = $request->input('action');
        $today = Carbon::today();

        // 2. Cari karyawan berdasarkan NIK atau ID unik yang di-scan
        //    Ganti 'nik' jika nama kolom di database Anda berbeda
        $karyawan = Karyawan::where('nik', $karyawanNik)->first();

        if (!$karyawan) {
            return back()->with('error', "ID Karyawan '{$karyawanNik}' tidak ditemukan.");
        }

        // 3. Logika untuk ABSEN MASUK
        if ($action === 'masuk') {
            // Cek apakah karyawan sudah absen masuk HARI INI
            $absensiHariIni = Absensi::where('karyawan_id', $karyawan->id)
                ->whereDate('tanggal', $today)
                ->first();

            // Jika sudah ada, kembalikan pesan error
            if ($absensiHariIni) {
                return back()->with('error', "{$karyawan->nama_karyawan} sudah melakukan absen masuk hari ini.");
            }

            // Jika belum ada, buat record absensi baru
            Absensi::create([
                'karyawan_id' => $karyawan->id,
                'tanggal' => $today,
                'jam_masuk' => Carbon::now(),
            ]);

            return back()->with('success', "Absen Masuk berhasil: Selamat datang, {$karyawan->nama_karyawan}!");
        }

        // 4. Logika untuk ABSEN PULANG
        if ($action === 'pulang') {
            // Cari data absensi masuk HARI INI
            $absensiHariIni = Absensi::where('karyawan_id', $karyawan->id)
                ->whereDate('tanggal', $today)
                ->first();

            // Jika tidak ditemukan, berarti belum absen masuk
            if (!$absensiHariIni) {
                return back()->with('error', "{$karyawan->nama_karyawan} belum melakukan absen masuk hari ini.");
            }

            // Jika jam pulang sudah terisi, berarti sudah absen pulang
            if ($absensiHariIni->jam_pulang) {
                return back()->with('error', "{$karyawan->nama_karyawan} sudah melakukan absen pulang hari ini.");
            }

            // Jika semua kondisi terpenuhi, update jam pulang
            $absensiHariIni->update([
                'jam_pulang' => Carbon::now(),
            ]);

            return back()->with('success', "Absen Pulang berhasil: Terima kasih, {$karyawan->nama_karyawan}!");
        }

        // Fallback jika aksi tidak dikenali
        return back()->with('error', 'Aksi tidak dikenal.');
    }
}