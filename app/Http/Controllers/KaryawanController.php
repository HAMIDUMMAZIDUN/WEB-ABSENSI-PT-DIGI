<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterKaryawan;
use App\Models\User; 
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash; 
use Illuminate\Support\Facades\DB;   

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
}
