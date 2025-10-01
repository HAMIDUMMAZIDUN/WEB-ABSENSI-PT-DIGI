<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawan; 
use App\Models\Absensi;  
use Carbon\Carbon;       

class KehadiranController extends Controller
{
    public function create()
    {
        return view('kehadiran.scan');
    }
    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required',
            'action' => 'required|in:masuk,pulang',
        ]);

        $karyawanNik = $request->input('karyawan_id');
        $action = $request->input('action');
        $today = Carbon::today();
        $karyawan = Karyawan::where('nik', $karyawanNik)->first();

        if (!$karyawan) {
            return back()->with('error', "ID Karyawan '{$karyawanNik}' tidak ditemukan.");
        }
        if ($action === 'masuk') {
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
        if ($action === 'pulang') {
            $absensiHariIni = Absensi::where('karyawan_id', $karyawan->id)
                ->whereDate('tanggal', $today)
                ->first();
            if (!$absensiHariIni) {
                return back()->with('error', "{$karyawan->nama_karyawan} belum melakukan absen masuk hari ini.");
            }
            if ($absensiHariIni->jam_pulang) {
                return back()->with('error', "{$karyawan->nama_karyawan} sudah melakukan absen pulang hari ini.");
            }
            $absensiHariIni->update([
                'jam_pulang' => Carbon::now(),
            ]);

            return back()->with('success', "Absen Pulang berhasil: Terima kasih, {$karyawan->nama_karyawan}!");
        }
        return back()->with('error', 'Aksi tidak dikenal.');
    }
}