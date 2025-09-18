<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterKaryawan;
use App\Models\User;
// [DITAMBAHKAN] Import model Absensi
use App\Models\Absensi;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
// [DITAMBAHKAN] Import Validator dan Cache untuk API
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;

class KaryawanController extends Controller
{
    /**
     * Menampilkan daftar karyawan dengan fitur pencarian dan paginasi AJAX.
     */
    public function index(Request $request)
    {
        
        $search = $request->input('search');
        $query = MasterKaryawan::with('user');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_karyawan', 'like', '%' . $search . '%')
                    ->orWhere('nik', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('bagian', 'like', '%' . $search . '%');
            });
        }
        $employees = $query->paginate(8);
        if ($request->ajax()) {
            return view('karyawan.karyawan-table', ['employees' => $employees])->render();
        }
        $totalEmployees = MasterKaryawan::count();
        return view('karyawan.index', [
            'employees' => $employees,
            'totalEmployees' => $totalEmployees,
            'search' => $search
        ]);
    }

    /**
     * Menampilkan halaman dashboard.
     */
    public function dashboard()
    {

        $karyawanWithAbsensi = MasterKaryawan::with('absensiHariIni')->get();

        // Mengirim data ke view 'dashboard'
        return view('dashboard.index', [
            'karyawanWithAbsensi' => $karyawanWithAbsensi,
        ]);
    }

    /**
     * Menampilkan form untuk membuat karyawan baru.
     */
    public function create()
    {
        return view('karyawan.create');
    }

    /**
     * Menyimpan data karyawan baru ke database.
     */
    public function store(Request $request)
    {
        // [BARU] Menambahkan validasi untuk nomor_kartu
        $validatedData = $request->validate([
            'nama_karyawan' => 'required|string|max:255',
            'email' => 'required|email|unique:master_karyawan,email|unique:users,email',
            'nik' => 'required|digits:16|unique:master_karyawan,nik',
            'kontak' => 'required|string|max:20',
            'alamat' => 'required|string',
            'bagian' => 'required|string',
            'role' => 'required|string',
            'tanggal_bergabung' => 'required|date_format:d/m/Y',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'nomor_kartu' => 'required|string|max:50|unique:master_karyawan,nomor_kartu',
        ]);

        DB::beginTransaction(); // Mulai transaction

        try {
            $user = User::create([
                'name' => $validatedData['nama_karyawan'],
                'email' => $validatedData['email'],
                'password' => Hash::make($validatedData['nik']),
            ]);

            $dataToStore = $validatedData;
            $dataToStore['id'] = $user->id;
            
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $namaKaryawan = $validatedData['nama_karyawan'];
                $extension = $file->getClientOriginalExtension();
                $safeName = Str::slug($namaKaryawan, '-');
                $fileName = $safeName . '-' . time() . '.' . $extension;
                $file->move(public_path('photos/karyawan'), $fileName);
                $dataToStore['foto'] = 'photos/karyawan/' . $fileName;
            }

            switch ($validatedData['bagian']) {
                case 'Engineering': $dataToStore['dept_colour'] = '#EF4444'; break;
                case 'Marketing': $dataToStore['dept_colour'] = '#22C55E'; break;
                case 'Finance': $dataToStore['dept_colour'] = '#A855F7'; break;
                case 'Product': $dataToStore['dept_colour'] = '#6366F1'; break;
                default: $dataToStore['dept_colour'] = '#6B7280';
            }
            $dataToStore['status'] = 'aktif';
            $dataToStore['tanggal_bergabung'] = Carbon::createFromFormat('d/m/Y', $validatedData['tanggal_bergabung'])->format('Y-m-d');

            // Data nomor_kartu sudah ada di dalam $dataToStore dari validasi
            MasterKaryawan::create($dataToStore);

            DB::commit();

            return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menambahkan data karyawan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menampilkan form untuk mengedit data karyawan.
     */
    public function edit(MasterKaryawan $karyawan)
    {
        return view('karyawan.edit', compact('karyawan'));
    }

    /**
     * Memperbarui data karyawan di database.
     */
    public function update(Request $request, MasterKaryawan $karyawan)
    {
        // [PENTING] Tambahkan juga validasi nomor_kartu di sini jika Anda membuat halaman edit
        $userId = $karyawan->id;
        
        $validatedData = $request->validate([
            'nama_karyawan' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('master_karyawan')->ignore($karyawan->id), Rule::unique('users')->ignore($userId)],
            'nik' => ['required', 'string', 'max:255', Rule::unique('master_karyawan')->ignore($karyawan->id)],
            'kontak' => 'required|string|max:255',
            'alamat' => 'required|string',
            'bagian' => 'required|string',
            'role' => 'required|string',
            'tanggal_bergabung' => 'required|date_format:d/m/Y',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        DB::beginTransaction();

        try {
            if($karyawan->user) {
                $karyawan->user->update([
                    'name' => $validatedData['nama_karyawan'],
                    'email' => $validatedData['email'],
                ]);
            }

            $dataToUpdate = $validatedData;

            if ($request->hasFile('photo')) {
                if ($karyawan->foto && $karyawan->foto !== 'photos/karyawan/default.png' && file_exists(public_path($karyawan->foto))) {
                    unlink(public_path($karyawan->foto));
                }
                $file = $request->file('photo');
                $namaKaryawan = $validatedData['nama_karyawan'];
                $extension = $file->getClientOriginalExtension();
                $safeName = Str::slug($namaKaryawan, '-');
                $fileName = $safeName . '-' . time() . '.' . $extension;
                $file->move(public_path('photos/karyawan'), $fileName);
                $dataToUpdate['foto'] = 'photos/karyawan/' . $fileName;
            }
            unset($dataToUpdate['photo']);

            switch ($validatedData['bagian']) {
                case 'Engineering': $dataToUpdate['dept_colour'] = '#EF4444'; break;
                case 'Marketing': $dataToUpdate['dept_colour'] = '#22C55E'; break;
                case 'Finance': $dataToUpdate['dept_colour'] = '#A855F7'; break;
                case 'Product': $dataToUpdate['dept_colour'] = '#6366F1'; break;
                default: $dataToUpdate['dept_colour'] = '#6B7280';
            }

            $dataToUpdate['tanggal_bergabung'] = Carbon::createFromFormat('d/m/Y', $validatedData['tanggal_bergabung'])->format('Y-m-d');
            $karyawan->update($dataToUpdate);
            
            DB::commit();

            return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menghapus data karyawan dari database.
     */
    public function destroy(MasterKaryawan $karyawan)
    {
        DB::beginTransaction();
        try {
            if ($karyawan->foto && $karyawan->foto !== 'photos/karyawan/default.png' && file_exists(public_path($karyawan->foto))) {
                unlink(public_path($karyawan->foto));
            }
            
            if ($karyawan->user) {
                $karyawan->user->delete();
            }

            $karyawan->delete();
            
            DB::commit();
            return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('karyawan.index')->with('error', 'Gagal menghapus data karyawan: ' . $e->getMessage());
        }
    }

    // --- METHOD UNTUK HALAMAN SCAN & API ---

    /**
     * Menampilkan halaman untuk scan kehadiran (untuk browser).
     */
    public function showScanPage()
    {
        return view('kehadiran.scan');
    }

    /**
     * Method ini khusus untuk menerima data dari ESP32/Arduino.
     */
    public function storeScan(Request $request)
    {
        // 1. Validasi input dari API
        $validator = Validator::make($request->all(), [
            'karyawan_id' => 'required|string',
            'action' => 'required|in:masuk,istirahat,kembali,pulang',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $idTag = $request->input('karyawan_id');
        $action = $request->input('action');
        $today = Carbon::today();
        
        // Fungsi helper untuk menyimpan error ke cache
        $cacheError = function ($message) use ($idTag, $action) {
            Cache::put('latest_scan_notification', [
                'status' => 'error',
                'data' => [
                    'nama' => $idTag, // Tampilkan ID Kartu saat error
                    'action' => $action, // Aksi yang sedang dicoba
                    'message' => $message
                ]
            ], now()->addSeconds(10));
        };

        $karyawan = MasterKaryawan::where('nomor_kartu', $idTag)->first();

        if (!$karyawan) {
            $errorMessage = "ID Kartu '{$idTag}' tidak ditemukan.";
            $cacheError($errorMessage);
            return response()->json(['error' => $errorMessage], 404);
        }

        $absensiHariIni = Absensi::where('karyawan_id', $karyawan->id)
            ->whereDate('tanggal', $today)
            ->first();
        
        if ($action === 'masuk') {
            if ($absensiHariIni) {
                $errorMessage = "{$karyawan->nama_karyawan} sudah absen masuk hari ini.";
                $cacheError($errorMessage);
                return response()->json(['error' => $errorMessage], 409);
            }
            Absensi::create(['karyawan_id' => $karyawan->id, 'tanggal' => $today, 'jam_masuk' => Carbon::now()]);
            return response()->json(['success' => "Absen Masuk: Selamat datang, {$karyawan->nama_karyawan}!"], 200);
        }

        if (!$absensiHariIni) {
            $errorMessage = "{$karyawan->nama_karyawan} belum melakukan absen masuk hari ini.";
            $cacheError($errorMessage);
            return response()->json(['error' => $errorMessage], 412);
        }

        if ($action === 'istirahat') {
            if ($absensiHariIni->jam_istirahat) {
                $errorMessage = "{$karyawan->nama_karyawan} sudah melakukan istirahat hari ini.";
                $cacheError($errorMessage);
                return response()->json(['error' => $errorMessage], 409);
            }
            $absensiHariIni->update(['jam_istirahat' => Carbon::now()]);
            return response()->json(['success' => "Istirahat: Selamat istirahat, {$karyawan->nama_karyawan}!"], 200);
        }
        
        if ($action === 'kembali') {
            if (!$absensiHariIni->jam_istirahat) {
                $errorMessage = "{$karyawan->nama_karyawan} belum mulai istirahat.";
                $cacheError($errorMessage);
                return response()->json(['error' => $errorMessage], 412);
            }
            if ($absensiHariIni->jam_kembali) {
                $errorMessage = "{$karyawan->nama_karyawan} sudah kembali dari istirahat.";
                $cacheError($errorMessage);
                return response()->json(['error' => $errorMessage], 409);
            }
            $absensiHariIni->update(['jam_kembali' => Carbon::now()]);
            return response()->json(['success' => "Kembali: Selamat bekerja kembali, {$karyawan->nama_karyawan}!"], 200);
        }

        if ($action === 'pulang') {
            if ($absensiHariIni->jam_pulang) {
                $errorMessage = "{$karyawan->nama_karyawan} sudah absen pulang hari ini.";
                $cacheError($errorMessage);
                return response()->json(['error' => $errorMessage], 409);
            }
            $absensiHariIni->update(['jam_pulang' => Carbon::now()]);
            return response()->json(['success' => "Absen Pulang: Terima kasih, {$karyawan->nama_karyawan}!"], 200);
        }

        return response()->json(['error' => 'Aksi tidak dikenal.'], 400);
    }

    /**
     * [DIPERBARUI] Mengambil data scan terakhir (sukses atau error) untuk ditampilkan di halaman.
     */
    public function getLatestScan()
    {
        // Prioritas utama: Cek cache untuk notifikasi (bisa sukses atau error)
        if (Cache::has('latest_scan_notification')) {
            $notification = Cache::pull('latest_scan_notification'); // Ambil dan langsung hapus
            return response()->json($notification);
        }

        // Fallback: Jika tidak ada notifikasi error, cari data sukses terakhir
        $latestScan = Absensi::with('karyawan')
                            ->orderBy('updated_at', 'desc')
                            ->first();

        if ($latestScan && $latestScan->karyawan && $latestScan->updated_at->diffInSeconds(now()) < 10) {
            
            $lastAction = 'MASUK';
            if ($latestScan->jam_pulang) $lastAction = 'PULANG';
            elseif ($latestScan->jam_kembali) $lastAction = 'KEMBALI';
            elseif ($latestScan->jam_istirahat) $lastAction = 'ISTIRAHAT';

            $message = "Absen {$lastAction} berhasil: {$latestScan->karyawan->nama_karyawan}";

            return response()->json([
                'status' => 'success',
                'data' => [
                    'nama' => $latestScan->karyawan->nama_karyawan,
                    'action' => $lastAction,
                    'message' => $message
                ]
            ]);
        }

        // Jika tidak ada scan terbaru, kembalikan null
        return response()->json(null);
    }
}

