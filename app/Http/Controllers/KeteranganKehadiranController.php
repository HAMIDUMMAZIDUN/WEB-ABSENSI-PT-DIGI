<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterKaryawan;
use Carbon\Carbon;
use PDF; // <-- Import facade PDF

class KeteranganKehadiranController extends Controller
{
    /**
     * Menampilkan halaman keterangan kehadiran dengan filter.
     */
    public function index(Request $request)
    {
        // Ambil input dari filter
        $filterBagian = $request->query('bagian');
        $searchQuery = $request->query('search');

        // Mulai query ke database
        $karyawanQuery = MasterKaryawan::query();

        // Terapkan filter jika ada
        if ($filterBagian) {
            $karyawanQuery->where('bagian', $filterBagian);
        }

        if ($searchQuery) {
            $karyawanQuery->where('nama_karyawan', 'like', '%' . $searchQuery . '%');
        }

        // [PERBAIKAN UTAMA] Lakukan paginasi SEKARANG, bukan ->get()
        // Angka 15 adalah jumlah item per halaman, bisa diubah sesuai kebutuhan.
        $dataKehadiran = $karyawanQuery->paginate(15);

        // Ambil semua karyawan yang cocok dengan filter (tanpa paginasi) HANYA untuk perhitungan total.
        // Ini mungkin bisa dioptimalkan, tapi kita pertahankan logika awal Anda untuk saat ini.
        $karyawanUntukCount = MasterKaryawan::query();
        if ($filterBagian) {
            $karyawanUntukCount->where('bagian', $filterBagian);
        }
        if ($searchQuery) {
            $karyawanUntukCount->where('nama_karyawan', 'like', '%' . $searchQuery . '%');
        }
        $semuaKaryawan = $karyawanUntukCount->get();
        $koleksiKehadiranLengkap = $this->tambahkanDataAbsensi($semuaKaryawan);


        // [MODIFIKASI] Tambahkan data absensi dummy ke item yang sudah dipaginasi
        $dataKehadiran->getCollection()->transform(function ($karyawan) {
            // Logika ini sama dengan helper function Anda, kita terapkan di sini
            $statuses = ['Hadir', 'Alpha', 'Terlambat', 'Izin'];
            $keteranganIzin = ['Sakit', 'Acara Keluarga'];
            
            $status = $statuses[array_rand($statuses)];
            $karyawan->status_kehadiran = $status;
            $karyawan->keterangan_text = '-';
            $karyawan->tanggal = Carbon::now(); // Tambahkan properti tanggal

            if ($status === 'Hadir' || $status === 'Terlambat') {
                $karyawan->waktu_masuk = Carbon::createFromTime(rand(7, 9), rand(0, 59))->format('H:i');
                $karyawan->waktu_pulang = Carbon::createFromTime(rand(16, 17), rand(0, 59))->format('H:i');
            } else {
                $karyawan->waktu_masuk = '-';
                $karyawan->waktu_pulang = '-';
            }

            if ($status === 'Izin') {
                $karyawan->keterangan_text = $keteranganIzin[array_rand($keteranganIzin)];
            }
            
            return $karyawan;
        });

        // Ambil daftar unik 'bagian' untuk dropdown filter
        $daftarBagian = MasterKaryawan::select('bagian')->distinct()->pluck('bagian');

        // Menghitung jumlah untuk setiap status dari koleksi yang lengkap
        $counts = [
            'hadir' => $koleksiKehadiranLengkap->where('status_kehadiran', 'Hadir')->count(),
            'alpha' => $koleksiKehadiranLengkap->where('status_kehadiran', 'Alpha')->count(),
            'terlambat' => $koleksiKehadiranLengkap->where('status_kehadiran', 'Terlambat')->count(),
            'izin' => $koleksiKehadiranLengkap->where('status_kehadiran', 'Izin')->count(),
        ];

        // Kirim semua data yang diperlukan ke view
        return view('keterangan-kehadiran.index', [
            'dataKehadiran' => $dataKehadiran, // Ini sekarang adalah objek Paginator
            'counts' => $counts,
            'daftarBagian' => $daftarBagian,
            'filterBagian' => $filterBagian,
            'searchQuery' => $searchQuery,
        ]);
    }

    /**
     * Membuat dan mengunduh laporan PDF.
     */
    public function downloadPDF(Request $request)
    {
        // Logika filter dan pencarian sama persis dengan method index
        $filterBagian = $request->query('bagian');
        $searchQuery = $request->query('search');

        $karyawanQuery = MasterKaryawan::query();

        if ($filterBagian) {
            $karyawanQuery->where('bagian', $filterBagian);
        }
        if ($searchQuery) {
            $karyawanQuery->where('nama_karyawan', 'like', '%' . $searchQuery . '%');
        }

        // Untuk PDF, kita ambil semua data (menggunakan ->get())
        $semuaKaryawan = $karyawanQuery->get();
        $dataKehadiran = $this->tambahkanDataAbsensi($semuaKaryawan);
        
        // Data untuk dikirim ke view PDF
        $data = [
            'dataKehadiran' => $dataKehadiran,
            'tanggal' => Carbon::now()->isoFormat('D MMMM YYYY'),
            'filterBagian' => $filterBagian,
            'searchQuery' => $searchQuery,
        ];

        // Membuat PDF dari view 'keterangan-kehadiran.pdf'
        $pdf = PDF::loadView('keterangan-kehadiran.pdf', $data);
        
        // Mengatur nama file dan mengunduh
        return $pdf->download('laporan-kehadiran-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Helper function untuk menambahkan data absensi dummy.
     * Fungsi ini tetap berguna untuk method downloadPDF.
     */
    private function tambahkanDataAbsensi($collection)
    {
        $statuses = ['Hadir', 'Alpha', 'Terlambat', 'Izin'];
        $keteranganIzin = ['Sakit', 'Acara Keluarga'];

        return $collection->map(function ($karyawan) use ($statuses, $keteranganIzin) {
            $status = $statuses[array_rand($statuses)];
            $karyawan->status_kehadiran = $status;
            $karyawan->keterangan_text = '-';
            $karyawan->tanggal = Carbon::now(); // Tambahkan properti tanggal

            if ($status === 'Hadir' || $status === 'Terlambat') {
                $karyawan->waktu_masuk = Carbon::createFromTime(rand(7, 9), rand(0, 59))->format('H:i');
                $karyawan->waktu_pulang = Carbon::createFromTime(rand(16, 17), rand(0, 59))->format('H:i');
            } else {
                $karyawan->waktu_masuk = '-';
                $karyawan->waktu_pulang = '-';
            }

            if ($status === 'Izin') {
                $karyawan->keterangan_text = $keteranganIzin[array_rand($keteranganIzin)];
            }
            
            return $karyawan;
        });
    }
}
