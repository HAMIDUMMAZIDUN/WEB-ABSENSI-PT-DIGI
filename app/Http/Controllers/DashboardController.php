<?php

namespace App\Http\Controllers;

// Model dan Library yang akan digunakan
use App\Models\Absensi;
use Illuminate\Http\Request;
use Carbon\Carbon; 

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard.
     * Method ini hanya akan mengambil karyawan yang memiliki data absensi hari ini.
     */
    public function index()
    {
        // 1. Ambil semua data absensi untuk HARI INI, dan muat relasi 'karyawan'.
        $absensiHariIni = Absensi::with('karyawan')
                                 ->whereDate('tanggal', Carbon::today())
                                 ->get();

        // 2. Ubah (transformasi) koleksi absensi menjadi koleksi karyawan.
        //    Ini dilakukan agar struktur data cocok dengan yang diharapkan oleh view.
        $karyawanWithAbsensi = $absensiHariIni->map(function ($absensi) {
            // Ambil objek karyawan dari relasi
            $karyawan = $absensi->karyawan;

            // Pastikan objek karyawan ada untuk menghindari error
            if ($karyawan) {
                $karyawan->absensiHariIni = $absensi;
                return $karyawan;
            }
            
            return null;
        })->filter(); 

        // 3. Kirim data yang sudah diolah ke view.
        return view('dashboard.index', [
            'karyawanWithAbsensi' => $karyawanWithAbsensi
        ]);
    }
}
