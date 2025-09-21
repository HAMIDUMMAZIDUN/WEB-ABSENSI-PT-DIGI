<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterKaryawan;
use App\Models\User;
use App\Models\Absensi;
use App\Models\SystemState;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Events\RfidScanned;
use App\Events\RfidScannedForRegistration;

class KaryawanController extends Controller
{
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

    public function create()
    {
        return view('karyawan.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_karyawan' => 'required|string|max:255',
            'email' => 'required|email|unique:master_karyawan,email|unique:users,email',
            'nik' => 'required|digits:16|unique:master_karyawan,nik',
            'kontak' => 'required|string|max:20',
            'alamat' => 'required|string',
            'bagian' => 'required|string',
            'role' => 'required|string',
            'tanggal_bergabung' => 'required|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'nomor_kartu' => 'required|string|max:50|unique:master_karyawan,nomor_kartu',
        ]);
        
        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => $validatedData['nama_karyawan'],
                'email' => $validatedData['email'],
                'password' => Hash::make($validatedData['nik']),
            ]);

            $dataToStore = $validatedData;
            $dataToStore['user_id'] = $user->id;

            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $namaKaryawan = $validatedData['nama_karyawan'];
                $extension = $file->getClientOriginalExtension();
                $safeName = Str::slug($namaKaryawan, '-');
                $fileName = $safeName . '-' . time() . '.' . $extension;
                $file->move(public_path('photos/karyawan'), $fileName);
                $dataToStore['foto'] = 'photos/karyawan/' . $fileName;
            } else {
                $dataToStore['foto'] = 'images/default_avatar.png';
            }

            switch ($validatedData['bagian']) {
                case 'Engineering': $dataToStore['dept_colour'] = '#EF4444'; break;
                case 'Marketing': $dataToStore['dept_colour'] = '#22C55E'; break;
                case 'Finance': $dataToStore['dept_colour'] = '#A855F7'; break;
                case 'Product': $dataToStore['dept_colour'] = '#6366F1'; break;
                default: $dataToStore['dept_colour'] = '#6B7280';
            }
            
            $dataToStore['status'] = 'aktif';
            
            MasterKaryawan::create($dataToStore);

            DB::commit();
            return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menambahkan data karyawan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(MasterKaryawan $karyawan)
    {
        return view('karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, MasterKaryawan $karyawan)
    {
        $userId = $karyawan->user->id ?? null;
        $validatedData = $request->validate([
            'nama_karyawan' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('master_karyawan')->ignore($karyawan->id), Rule::unique('users')->ignore($userId)],
            'nik' => ['required', 'string', 'max:255', Rule::unique('master_karyawan')->ignore($karyawan->id)],
            'kontak' => 'required|string|max:255',
            'alamat' => 'required|string',
            'bagian' => 'required|string',
            'role' => 'required|string',
            'tanggal_bergabung' => 'required|date',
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
                if ($karyawan->foto && $karyawan->foto !== 'images/default_avatar.png' && file_exists(public_path($karyawan->foto))) {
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
            
            switch ($validatedData['bagian']) {
                case 'Engineering': $dataToUpdate['dept_colour'] = '#EF4444'; break;
                case 'Marketing': $dataToUpdate['dept_colour'] = '#22C55E'; break;
                case 'Finance': $dataToUpdate['dept_colour'] = '#A855F7'; break;
                case 'Product': $dataToUpdate['dept_colour'] = '#6366F1'; break;
                default: $dataToUpdate['dept_colour'] = '#6B7280';
            }
            $karyawan->update($dataToUpdate);
            DB::commit();
            return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(MasterKaryawan $karyawan)
    {
        DB::beginTransaction();
        try {
            if ($karyawan->foto && $karyawan->foto !== 'images/default_avatar.png' && file_exists(public_path($karyawan->foto))) {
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

    public function dashboard(Request $request)
    {
        $searchQuery = $request->query('search');
        $karyawanWithAbsensi = MasterKaryawan::query()
            ->with('absensiHariIni')
            ->when($searchQuery, function ($query, $search) {
                $query->whereRaw('LOWER(nama_karyawan) LIKE ?', ['%' . strtolower($search) . '%']);
            })
            ->orderBy('nama_karyawan', 'asc')
            ->get();
        return view('dashboard.index', compact('karyawanWithAbsensi'));
    }
    
    public function showScanPage()
    {
        return view('kehadiran.scan');
    }

    public function storeScan(Request $request)
    {
        $validator = Validator::make($request->all(), ['karyawan_id' => 'required|string']);
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $idTag = $request->input('karyawan_id');
        $today = Carbon::today();

        $modes = [1 => 'masuk', 2 => 'istirahat', 3 => 'kembali', 4 => 'pulang', 5 => 'pendaftaran'];
        $currentModeValue = SystemState::where('key', 'current_attendance_mode')->value('value');
        
        if (!isset($modes[(int)$currentModeValue])) {
            return response()->json(['error' => 'Mode sistem tidak valid atau belum diset.'], 500);
        }
        $currentModeString = $modes[(int)$currentModeValue];

        $cacheNotification = function ($status, $message, $karyawanName, $action) {
            Cache::put('latest_scan_notification', [
                'status' => $status,
                'data' => ['nama' => $karyawanName, 'action' => strtoupper($action), 'message' => $message]
            ], now()->addSeconds(10));
        };

        $karyawan = MasterKaryawan::where('nomor_kartu', $idTag)->first();

        if (!$karyawan) {
            $errorMessage = "ID Kartu '{$idTag}' tidak ditemukan.";
            $cacheNotification('error', $errorMessage, $idTag, $currentModeString);
            return response()->json(['error' => $errorMessage], 404);
        }

        $absensiHariIni = Absensi::where('karyawan_id', $karyawan->id)->whereDate('tanggal', $today)->first();

        if ($currentModeString === 'masuk') {
            if ($absensiHariIni) {
                $errorMessage = "{$karyawan->nama_karyawan} sudah absen masuk hari ini.";
                $cacheNotification('error', $errorMessage, $karyawan->nama_karyawan, $currentModeString);
                return response()->json(['error' => $errorMessage], 409);
            }
            Absensi::create(['karyawan_id' => $karyawan->id, 'tanggal' => $today, 'jam_masuk' => Carbon::now()]);
            
            if ($karyawan->user) {
                $karyawan->user->update(['attendance_status' => 1]);
            }
            
            $successMessage = "Absen Masuk: Selamat datang, {$karyawan->nama_karyawan}!";
            $cacheNotification('success', $successMessage, $karyawan->nama_karyawan, $currentModeString);
            return response()->json(['success' => $successMessage], 200);
        }

        if (!$absensiHariIni) {
            $errorMessage = "{$karyawan->nama_karyawan} belum melakukan absen masuk hari ini.";
            $cacheNotification('error', $errorMessage, $karyawan->nama_karyawan, $currentModeString);
            return response()->json(['error' => $errorMessage], 412);
        }
        
        if ($currentModeString === 'istirahat') {
            if ($absensiHariIni->jam_istirahat) {
                $errorMessage = "{$karyawan->nama_karyawan} sudah melakukan istirahat hari ini.";
                $cacheNotification('error', $errorMessage, $karyawan->nama_karyawan, $currentModeString);
                return response()->json(['error' => $errorMessage], 409);
            }
            $absensiHariIni->update(['jam_istirahat' => Carbon::now()]);

            if ($karyawan->user) {
                $karyawan->user->update(['attendance_status' => 2]);
            }

            $successMessage = "Istirahat: Selamat istirahat, {$karyawan->nama_karyawan}!";
            $cacheNotification('success', $successMessage, $karyawan->nama_karyawan, $currentModeString);
            return response()->json(['success' => $successMessage], 200);
        }

        if ($currentModeString === 'kembali') {
            if (!$absensiHariIni->jam_istirahat) {
                $errorMessage = "{$karyawan->nama_karyawan} belum mulai istirahat.";
                $cacheNotification('error', $errorMessage, $karyawan->nama_karyawan, $currentModeString);
                return response()->json(['error' => $errorMessage], 412);
            }
            if ($absensiHariIni->jam_kembali) {
                $errorMessage = "{$karyawan->nama_karyawan} sudah kembali dari istirahat.";
                $cacheNotification('error', $errorMessage, $karyawan->nama_karyawan, $currentModeString);
                return response()->json(['error' => $errorMessage], 409);
            }
            $absensiHariIni->update(['jam_kembali' => Carbon::now()]);

            if ($karyawan->user) {
                $karyawan->user->update(['attendance_status' => 3]);
            }

            $successMessage = "Kembali: Selamat bekerja kembali, {$karyawan->nama_karyawan}!";
            $cacheNotification('success', $successMessage, $karyawan->nama_karyawan, $currentModeString);
            return response()->json(['success' => $successMessage], 200);
        }

        if ($currentModeString === 'pulang') {
            if ($absensiHariIni->jam_pulang) {
                $errorMessage = "{$karyawan->nama_karyawan} sudah absen pulang hari ini.";
                $cacheNotification('error', $errorMessage, $karyawan->nama_karyawan, $currentModeString);
                return response()->json(['error' => $errorMessage], 409);
            }
            $absensiHariIni->update(['jam_pulang' => Carbon::now()]);
            
            if ($karyawan->user) {
                $karyawan->user->update(['attendance_status' => 4]);
            }

            $successMessage = "Absen Pulang: Terima kasih, {$karyawan->nama_karyawan}!";
            $cacheNotification('success', $successMessage, $karyawan->nama_karyawan, $currentModeString);
            return response()->json(['success' => $successMessage], 200);
        }

        return response()->json(['error' => 'Aksi tidak dikenal.'], 400);
    }

    public function updateMode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mode_value' => 'required|integer|between:1,4',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }
        $newModeValue = $request->input('mode_value');
        SystemState::updateOrCreate(
            ['key' => 'current_attendance_mode'],
            ['value' => $newModeValue]
        );
        return response()->json(['success' => "Mode value updated to {$newModeValue}"], 200);
    }

    public function getLatestState()
    {
        $notification = Cache::pull('latest_scan_notification');
        $currentModeValue = SystemState::where('key', 'current_attendance_mode')->value('value');
        return response()->json([
            'mode' => $currentModeValue ? (int)$currentModeValue : 1,
            'scan' => $notification
        ]);
    }
    
    public function broadcastRfidRegistration(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'rfidTag' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $rfidTag = $request->input('rfidTag');
        
        $isRegistered = MasterKaryawan::where('nomor_kartu', $rfidTag)->exists();

        if ($isRegistered) {
            return response()->json([
                'success' => false,
                'message' => 'RFID tag ' . $rfidTag . ' sudah terdaftar.'
            ], 409);
        }

        broadcast(new RfidScannedForRegistration($rfidTag))->toOthers();

        return response()->json([
            'success' => true,
            'message' => 'RFID tag ' . $rfidTag . ' broadcasted successfully.'
        ], 200);
    }
}