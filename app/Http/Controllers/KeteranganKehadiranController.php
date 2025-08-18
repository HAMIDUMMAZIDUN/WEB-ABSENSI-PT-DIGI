<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterKaryawan; 
use App\Models\Absensi;
use Carbon\Carbon;
use PDF;

class KeteranganKehadiranController extends Controller
{
    public function index(Request $request)
    {
        $filterBagian = $request->query('bagian');
        $searchQuery = $request->query('search');

        $karyawanQuery = MasterKaryawan::with(['absensi' => function ($query) {
            $query->whereDate('tanggal', Carbon::today());
        }]);

        if ($filterBagian) {
            $karyawanQuery->where('bagian', $filterBagian);
        }

        if ($searchQuery) {
            $karyawanQuery->where('nama_karyawan', 'like', '%' . $searchQuery . '%');
        }

        $semuaKaryawanFiltered = $karyawanQuery->orderBy('id', 'asc')->get();
        $koleksiKehadiranLengkap = $this->prosesDataKehadiran($semuaKaryawanFiltered);

        // [DIUBAH] Menghilangkan 'alpha' dari perhitungan kartu ringkasan
        $counts = [
            'hadir'     => $koleksiKehadiranLengkap->where('status_kehadiran', 'Hadir')->count(),
            'terlambat' => $koleksiKehadiranLengkap->where('status_kehadiran', 'Terlambat')->count(),
            'izin'      => $koleksiKehadiranLengkap->where('status_kehadiran', 'Izin')->count(),
        ];

        $perPage = 15;
        $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage('page');
        $currentPageItems = $koleksiKehadiranLengkap->slice(($currentPage - 1) * $perPage, $perPage)->all();
        $dataKehadiran = new \Illuminate\Pagination\LengthAwarePaginator($currentPageItems, count($koleksiKehadiranLengkap), $perPage, $currentPage, [
            'path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(),
            'pageName' => 'page',
        ]);

        $daftarBagian = MasterKaryawan::select('bagian')->distinct()->pluck('bagian');

        return view('keterangan-kehadiran.index', [
            'dataKehadiran' => $dataKehadiran,
            'counts'        => $counts,
            'daftarBagian'  => $daftarBagian,
        ]);
    }

    public function downloadPDF(Request $request)
    {
        $filterBagian = $request->query('bagian');
        $searchQuery = $request->query('search');

        $karyawanQuery = MasterKaryawan::with(['absensi' => function ($query) {
            $query->whereDate('tanggal', Carbon::today());
        }]);

        if ($filterBagian) {
            $karyawanQuery->where('bagian', $filterBagian);
        }
        if ($searchQuery) {
            // Seharusnya mencari berdasarkan nama_karyawan, bukan id
            $karyawanQuery->where('nama_karyawan', 'like', '%' . $searchQuery . '%');
        }

        $semuaKaryawan = $karyawanQuery->orderBy('id', 'asc')->get();
        $dataKehadiran = $this->prosesDataKehadiran($semuaKaryawan);

        $data = [
            'dataKehadiran' => $dataKehadiran,
            'tanggal'       => Carbon::now()->isoFormat('D MMMM YYYY'),
            'filterBagian'  => $filterBagian,
            'searchQuery'   => $searchQuery,
        ];

        $pdf = PDF::loadView('keterangan-kehadiran.pdf', $data)->setPaper('a4', 'landscape');
        return $pdf->download('laporan-kehadiran-' . date('Y-m-d') . '.pdf');
    }

    private function prosesDataKehadiran($collection)
    {
        $batasWaktuMasuk = Carbon::today()->setTime(8, 0, 0); // Atur batas waktu telat

        return $collection->map(function ($karyawan) use ($batasWaktuMasuk) {
            $absensiHariIni = $karyawan->absensi->first();

            if ($absensiHariIni) {
                $jamMasuk = Carbon::parse($absensiHariIni->jam_masuk);
                $karyawan->status_kehadiran = $jamMasuk->lte($batasWaktuMasuk) ? 'Hadir' : 'Terlambat';
                $karyawan->waktu_masuk = $jamMasuk->format('H:i:s');
                $karyawan->waktu_pulang = $absensiHariIni->jam_pulang ? Carbon::parse($absensiHariIni->jam_pulang)->format('H:i:s') : '-';
                $karyawan->keterangan_text = $absensiHariIni->keterangan ?? '-';
            } else {
                // [DIUBAH] Ganti status 'Alpha' menjadi '-'
                $karyawan->status_kehadiran = '-';
                $karyawan->waktu_masuk = '-';
                $karyawan->waktu_pulang = '-';
                $karyawan->keterangan_text = 'Belum Absen';
            }
            $karyawan->tanggal = Carbon::today();
            return $karyawan;
        });
    }
}