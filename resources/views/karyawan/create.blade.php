<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Karyawan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F3F4F6]">

    <div class="container mx-auto p-8">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Tambah Data<span class="text-emerald-500">+</span></h1>
                <p class="text-gray-500 mt-1">Menambahkan data karyawan baru</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('karyawan.index') }}" class="px-6 py-2 text-sm font-semibold text-emerald-600 bg-white border border-emerald-500 rounded-lg hover:bg-gray-50">
                    Batalkan
                </a>
                <button type="submit" form="employeeForm" class="px-8 py-2 text-sm font-semibold text-white bg-emerald-500 rounded-lg hover:bg-emerald-600">
                    Simpan
                </button>
            </div>
        </div>

        <div class="bg-white p-8 rounded-lg shadow-sm">
        {{-- HANYA ADA SATU FORM INI, YANG MEMBUNGKUS SEMUANYA --}}
        <form id="employeeForm" method="POST" action="{{ route('karyawan.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- Bagian Upload Foto --}}
            <div class="flex items-center space-x-6 mb-8">
            {{-- Bagian Upload Foto --}}
                <div class="flex items-center space-x-6 mb-8">
                    {{-- Placeholder untuk image preview --}}
                    <img src="{{ asset('images/default_avatar.png') }}" alt="Preview Foto" class="w-24 h-24 rounded-full object-cover bg-gray-200">
                    
                    <div>
                        <label for="photo" class="block text-sm font-medium text-gray-600 mb-1">Foto Profil</label>
                        <input type="file" name="photo" id="photo" class="block w-full text-sm text-gray-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-full file:border-0
                            file:text-sm file:font-semibold
                            file:bg-emerald-50 file:text-emerald-700
                            hover:file:bg-emerald-100
                        " onchange="previewImage(event)">
                        <p class="text-xs text-gray-500 mt-2">JPG atau PNG. Maksimal 2MB.</p>
                        @error('photo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Informasi Pribadi --}}
            <fieldset class="mb-8">
                <legend class="text-xl font-semibold text-gray-700 mb-6">Informasi Pribadi</legend>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    <div>
                        <label for="nama_karyawan" class="block text-sm font-medium text-gray-600 mb-1">Nama Lengkap</label>
                        <input type="text" id="nama_karyawan" name="nama_karyawan" value="{{ old('nama_karyawan') }}" class="w-full ...">
                        @error('nama_karyawan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-600 mb-1">Alamat Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full ...">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="nik" class="block text-sm font-medium text-gray-600 mb-1">NIK</label>
                        <input type="text" id="nik" name="nik" value="{{ old('nik') }}" class="w-full ...">
                        @error('nik') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        {{-- PERUBAHAN: name="phone" menjadi name="kontak" --}}
                        <label for="kontak" class="block text-sm font-medium text-gray-600 mb-1">Nomor Handphone</label>
                        <input type="tel" id="kontak" name="kontak" value="{{ old('kontak') }}" class="w-full ...">
                        @error('kontak') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </fieldset>
            
            {{-- Informasi Pekerjaan --}}
            <fieldset class="mb-8">
                <legend class="text-xl font-semibold text-gray-700 mb-6">Informasi Pekerjaan</legend>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    <div>
                        {{-- PERUBAHAN: name="dept" menjadi name="bagian" --}}
                        <label for="bagian" class="block text-sm font-medium text-gray-600 mb-1">Bagian</label>
                        <select id="bagian" name="bagian" class="w-full ...">
                            <option disabled selected>Pilih Bagian</option>
                            <option value="Engineering" {{ old('bagian') == 'Engineering' ? 'selected' : '' }}>Engineering</option>
                            <option value="Marketing" {{ old('bagian') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                            <option value="Finance" {{ old('bagian') == 'Finance' ? 'selected' : '' }}>Finance</option>
                            <option value="Product" {{ old('bagian') == 'Product' ? 'selected' : '' }}>Product</option>
                            {{-- Tambahkan bagian lain jika perlu --}}
                        </select>
                        @error('bagian') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-600 mb-1">Role</label>
                        <input type="text" id="role" name="role" value="{{ old('role') }}" placeholder="Contoh: Sr. Backend Dev" class="w-full ...">
                        @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        {{-- PERUBAHAN: name="join_date" menjadi name="tanggal_bergabung" --}}
                        <label for="tanggal_bergabung" class="block text-sm font-medium text-gray-600 mb-1">Tanggal Bergabung</label>
                        <input type="text" id="tanggal_bergabung" name="tanggal_bergabung" value="{{ old('tanggal_bergabung') }}" placeholder="DD/MM/YYYY" class="w-full ...">
                        @error('tanggal_bergabung') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </fieldset>

            {{-- Alamat --}}
            <fieldset>
                <legend class="text-xl font-semibold text-gray-700 mb-6">Alamat Lengkap</legend>
                <div>
                    <label for="alamat" class="block text-sm font-medium text-gray-600 mb-1">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="4" class="w-full ...">{{ old('alamat') }}</textarea>
                    @error('alamat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </fieldset>
        </form> 
    </div>
</div>

</body>
</html>
