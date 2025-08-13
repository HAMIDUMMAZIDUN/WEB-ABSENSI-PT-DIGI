<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Karyawan; 
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard.
     * Logika baru: Ambil semua karyawan aktif, lalu pasangkan dengan data absensi hari ini.
     */
    public function index()
    {
        $semuaKaryawan = Karyawan::where('status', 'aktif')->orderBy('nama_karyawan', 'asc')->get();
        $absensiHariIni = Absensi::whereDate('tanggal', Carbon::today())
                                 ->get()
                                 ->keyBy('karyawan_id');
        $karyawanWithAbsensi = $semuaKaryawan->map(function ($karyawan) use ($absensiHariIni) {
            if (isset($absensiHariIni[$karyawan->id])) {
                $karyawan->absensiHariIni = $absensiHariIni[$karyawan->id];
            } else {
                $karyawan->absensiHariIni = null;
            }
            return $karyawan;
        });
        return view('dashboard.index', [
            'karyawanWithAbsensi' => $karyawanWithAbsensi
        ]);
    }
}