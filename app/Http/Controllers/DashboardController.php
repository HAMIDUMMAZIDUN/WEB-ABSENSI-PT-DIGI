<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard dengan fungsionalitas pencarian.
     */
    public function index(Request $request): View
    {
        $searchQuery = $request->query('search');

        // Mengambil data karyawan dan LANGSUNG menyertakan relasi absensiHariIni
        $karyawanWithAbsensi = Karyawan::query()
            // Cukup panggil nama relasi yang sudah Anda buat di model
            ->with('absensiHariIni')
            //->where('status', 'aktif')
            // Terapkan filter pencarian jika ada
            ->when($searchQuery, function ($query, $search) {
                // Mencari berdasarkan nama karyawan (case-insensitive)
                $query->whereRaw('LOWER(nama_karyawan) LIKE ?', ['%' . strtolower($search) . '%']);
            })
            ->orderBy('id', 'asc')
            ->get();

        // Tidak perlu lagi ada ->transform() di sini.
        // Data sudah siap digunakan oleh view.

        return view('dashboard.index', [
            'karyawanWithAbsensi' => $karyawanWithAbsensi
        ]);
    }
}