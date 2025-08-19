<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterKaryawan;
use App\Models\Karyawan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str; 

class KaryawanController extends Controller
{
    /**
     * Menampilkan daftar karyawan dengan fitur pencarian dan paginasi AJAX.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = MasterKaryawan::query();
        if ($search) {
            $query->where(function($q) use ($search) {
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
        // Mengambil data karyawan beserta absensi hari ini
        $karyawanWithAbsensi = Karyawan::with('absensiHariIni')->get();
        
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
        // Validasi disesuaikan dengan nama input di view
        $validatedData = $request->validate([
            'nama_karyawan'     => 'required|string|max:255',
            'email'             => 'required|email|unique:master_karyawan,email',
            'nik'               => 'required|digits:16|unique:master_karyawan,nik',
            'kontak'            => 'required|string|max:20',
            'alamat'            => 'required|string',
            'bagian'            => 'required|string',
            'role'              => 'required|string',
            'tanggal_bergabung' => 'required|date_format:d/m/Y',
            'photo'             => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $dataToStore = $validatedData;

        // =================================================================
        // [MODIFIKASI] Logika penyimpanan foto sesuai nama karyawan
        // =================================================================
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $namaKaryawan = $validatedData['nama_karyawan'];
            $extension = $file->getClientOriginalExtension();

            // Membuat nama file yang aman (contoh: "budi-santoso")
            $safeName = Str::slug($namaKaryawan, '-');

            // Menambahkan timestamp untuk memastikan nama file unik
            $fileName = $safeName . '-' . time() . '.' . $extension;

            // Simpan file dengan nama baru ke public/photos/karyawan
            $file->move(public_path('photos/karyawan'), $fileName);
            
            // Path yang disimpan ke database
            $dataToStore['foto'] = 'photos/karyawan/' . $fileName;
        }
   
        // Logika warna sudah benar, disesuaikan dengan 'bagian'
        switch ($validatedData['bagian']) {
            case 'Engineering': $dataToStore['dept_colour'] = '#EF4444'; break; 
            case 'Marketing': $dataToStore['dept_colour'] = '#22C55E'; break; 
            case 'Finance': $dataToStore['dept_colour'] = '#A855F7'; break; 
            case 'Product': $dataToStore['dept_colour'] = '#6366F1'; break; 
            default: $dataToStore['dept_colour'] = '#6B7280'; 
        }
        $dataToStore['status'] = 'aktif';
        
        // Format tanggal
        $dataToStore['tanggal_bergabung'] = Carbon::createFromFormat('d/m/Y', $validatedData['tanggal_bergabung'])->format('Y-m-d');

        MasterKaryawan::create($dataToStore);

        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil ditambahkan!');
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
     */public function update(Request $request, MasterKaryawan $karyawan)
{
    // 1. Validasi data sesuai dengan nama input di form edit
    $validatedData = $request->validate([
        'nama_karyawan'     => 'required|string|max:255',
        'email'             => ['required', 'email', 'max:255', Rule::unique('master_karyawan')->ignore($karyawan->id)],
        'nik'               => ['required', 'string', 'max:255', Rule::unique('master_karyawan')->ignore($karyawan->id)],
        'kontak'            => 'required|string|max:255',
        'alamat'            => 'required|string',
        'bagian'            => 'required|string',
        'role'              => 'required|string',
        'tanggal_bergabung' => 'required|date_format:d/m/Y',
        'photo'             => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);
    
    // 2. Siapkan data untuk diupdate
    // Kita langsung gunakan $validatedData karena namanya sudah sesuai
    $dataToUpdate = $validatedData;

    // 3. Proses upload foto baru jika ada
    if ($request->hasFile('photo')) {
        // Hapus foto lama jika ada dan bukan foto default
        if ($karyawan->foto && $karyawan->foto !== 'photos/karyawan/default.png' && file_exists(public_path($karyawan->foto))) {
            unlink(public_path($karyawan->foto));
        }
        
        // Simpan foto baru
        $file = $request->file('photo');
        $namaKaryawan = $validatedData['nama_karyawan'];
        $extension = $file->getClientOriginalExtension();
        $safeName = Str::slug($namaKaryawan, '-');
        $fileName = $safeName . '-' . time() . '.' . $extension;
        $file->move(public_path('photos/karyawan'), $fileName);
        
        $dataToUpdate['foto'] = 'photos/karyawan/' . $fileName;
    }
    unset($dataToUpdate['photo']); // Hapus key 'photo' karena nama kolom di DB adalah 'foto'


    // 4. Handle warna departemen
    switch ($validatedData['bagian']) {
        case 'Engineering': $dataToUpdate['dept_colour'] = '#EF4444'; break;
        case 'Marketing': $dataToUpdate['dept_colour'] = '#22C55E'; break;
        case 'Finance': $dataToUpdate['dept_colour'] = '#A855F7'; break;
        case 'Product': $dataToUpdate['dept_colour'] = '#6366F1'; break;
        default: $dataToUpdate['dept_colour'] = '#6B7280';
    }

    // 5. Format ulang tanggal sebelum disimpan
    $dataToUpdate['tanggal_bergabung'] = Carbon::createFromFormat('d/m/Y', $validatedData['tanggal_bergabung'])->format('Y-m-d');
    
    // 6. Lakukan update pada data karyawan
    $karyawan->update($dataToUpdate);

    return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil diperbarui.');
}

    /**
     * Menghapus data karyawan dari database.
     */
    public function destroy(MasterKaryawan $karyawan)
    {
        try {
            // Hapus foto dari public folder jika ada
            if ($karyawan->photo && file_exists(public_path($karyawan->photo))) {
                unlink(public_path($karyawan->photo));
            }
            $karyawan->delete();
            return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('karyawan.index')->with('error', 'Gagal menghapus data karyawan: ' . $e->getMessage());
        }
    }
}