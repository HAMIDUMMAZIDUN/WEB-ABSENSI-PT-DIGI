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
use App\Events\RfidScanned;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $searchQuery = $request->input('search');
        $selectedBulanName = $request->input('bulan', Carbon::now()->isoFormat('MMMM'));
        $selectedTahun = $request->input('tahun', Carbon::now()->year);

        $daftarBulan = [
            'Januari' => 1, 'Februari' => 2, 'Maret' => 3, 'April' => 4, 'Mei' => 5, 'Juni' => 6,
            'Juli' => 7, 'Agustus' => 8, 'September' => 9, 'Oktober' => 10, 'November' => 11, 'Desember' => 12
        ];
        $bulanAngka = $daftarBulan[$selectedBulanName] ?? Carbon::now()->month;

        $startDate = Carbon::create($selectedTahun, $bulanAngka, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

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

                    // Hanya proses data untuk 4 minggu pertama
                    if ($minggu <= 4 && $hari <= 5) {
                        $rekapAbsensi[$item->id][$minggu][$hari] = $status;
                    }
                }
            }
        }

        return view('rekap-absensi.index', [
            'karyawan' => $karyawan,
            'rekapAbsensi' => $rekapAbsensi,
            'selectedBulan' => $selectedBulanName,
            'selectedTahun' => $selectedTahun,
        ]);
    }
    
    public function showScanPage()
    {
        return view('kehadiran.scan');
    }

    public function storeScan(Request $request)
    {
        $validated = $request->validate([
            'karyawan_id' => 'required|string',
            'action'      => 'required|in:masuk,istirahat,kembali,pulang',
        ]);

        $nokartu = $validated['karyawan_id'];
        $action = $validated['action'];

        broadcast(new RfidScanned($nokartu, $action));
        
        $today = Carbon::today();
        $karyawan = Karyawan::where('nomor_kartu', $nokartu)->first();

        if (!$karyawan) {
            return response()->json(['status' => 'error', 'message' => 'Kartu tidak terdaftar'], 404);
        }

        $absensiHariIni = Absensi::where('karyawan_id', $karyawan->id)
            ->whereDate('tanggal', $today)
            ->first();

        if (!$absensiHariIni && $action === 'masuk') {
            Absensi::create([
                'karyawan_id' => $karyawan->id,
                'tanggal'     => $today,
                'jam_masuk'   => Carbon::now(),
            ]);
            return response()->json(['status' => 'success', 'message' => "Selamat datang, {$karyawan->nama_karyawan}!"]);
        }

        if ($absensiHariIni) {
            switch ($action) {
                case 'istirahat':
                    if (!$absensiHariIni->jam_istirahat_mulai) {
                        $absensiHariIni->update(['jam_istirahat_mulai' => Carbon::now()]);
                        return response()->json(['status' => 'success', 'message' => "Selamat istirahat, {$karyawan->nama_karyawan}."]);
                    }
                    break;
                case 'kembali':
                    if (!$absensiHariIni->jam_istirahat_selesai) {
                        $absensiHariIni->update(['jam_istirahat_selesai' => Carbon::now()]);
                        return response()->json(['status' => 'success', 'message' => "Selamat datang kembali, {$karyawan->nama_karyawan}."]);
                    }
                    break;
                case 'pulang':
                    if (!$absensiHariIni->jam_pulang) {
                        $absensiHariIni->update(['jam_pulang' => Carbon::now()]);
                        return response()->json(['status' => 'success', 'message' => "Terima kasih, {$karyawan->nama_karyawan}."]);
                    }
                    break;
            }
        }
        
        return response()->json(['status' => 'ignored', 'message' => 'Aksi diabaikan (kemungkinan duplikat).'], 208);
    }

    public function downloadPDF(Request $request)
    {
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
            })->get();
        $startDate = Carbon::create($selectedTahun, $bulanAngka, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        $absensiBulanIni = Absensi::whereBetween('tanggal', [$startDate, $endDate])
            ->get()
            ->keyBy(fn($item) => $item->karyawan_id . '-' . Carbon::parse($item->tanggal)->format('Y-m-d'));
        $keteranganBulanIni = collect();
        if (Schema::hasTable('keterangan_kehadirans')) {
            $keteranganBulanIni = KeteranganKehadiran::whereBetween('tanggal', [$startDate, $endDate])
                ->get()
                ->keyBy(fn($item) => $item->karyawan_id . '-' . Carbon::parse($item->tanggal)->format('Y-m-d'));
        }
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
                    if ($minggu <= 4 && $hari <= 5) {
                        $rekapAbsensi[$item->id][$minggu][$hari] = $status;
                    }
                }
            }
        }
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
