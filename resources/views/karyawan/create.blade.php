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
        /* Style untuk transisi yang mulus */
        .form-input {
            transition: all 0.3s ease-in-out;
        }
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
        <form id="employeeForm" method="POST" action="{{ route('karyawan.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- Bagian Upload Foto --}}
            <div class="flex items-center space-x-6 mb-8">
                <img id="imagePreview" src="{{ asset('images/default_avatar.png') }}" alt="Preview Foto" class="w-24 h-24 rounded-full object-cover bg-gray-200">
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

            {{-- Informasi Pribadi --}}
            <fieldset class="mb-8">
                <legend class="text-xl font-semibold text-gray-700 mb-6">Informasi Pribadi</legend>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    <div>
                        <label for="nama_karyawan" class="block text-sm font-medium text-gray-600 mb-1">Nama Lengkap</label>
                        <input type="text" id="nama_karyawan" name="nama_karyawan" value="{{ old('nama_karyawan') }}" class="form-input w-full p-2 border border-gray-300 rounded-md focus:ring-emerald-500 focus:border-emerald-500">
                        @error('nama_karyawan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-600 mb-1">Alamat Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-input w-full p-2 border border-gray-300 rounded-md focus:ring-emerald-500 focus:border-emerald-500">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="nik" class="block text-sm font-medium text-gray-600 mb-1">NIK</label>
                        <input type="text" id="nik" name="nik" value="{{ old('nik') }}" class="form-input w-full p-2 border border-gray-300 rounded-md focus:ring-emerald-500 focus:border-emerald-500">
                        @error('nik') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="kontak" class="block text-sm font-medium text-gray-600 mb-1">Nomor Handphone</label>
                        <input type="tel" id="kontak" name="kontak" value="{{ old('kontak') }}" class="form-input w-full p-2 border border-gray-300 rounded-md focus:ring-emerald-500 focus:border-emerald-500">
                        @error('kontak') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </fieldset>
            
            {{-- Informasi Pekerjaan --}}
            <fieldset class="mb-8">
                <legend class="text-xl font-semibold text-gray-700 mb-6">Informasi Pekerjaan & RFID</legend>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    <div>
                        <label for="bagian" class="block text-sm font-medium text-gray-600 mb-1">Bagian</label>
                        <select id="bagian" name="bagian" class="form-input w-full p-2 border border-gray-300 rounded-md focus:ring-emerald-500 focus:border-emerald-500">
                            <option disabled selected>Pilih Bagian</option>
                            <option value="Engineering" {{ old('bagian') == 'Engineering' ? 'selected' : '' }}>Engineering</option>
                            <option value="Marketing" {{ old('bagian') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                            <option value="Finance" {{ old('bagian') == 'Finance' ? 'selected' : '' }}>Finance</option>
                            <option value="Product" {{ old('bagian') == 'Product' ? 'selected' : '' }}>Product</option>
                        </select>
                        @error('bagian') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-600 mb-1">Role</label>
                        <input type="text" id="role" name="role" value="{{ old('role') }}" placeholder="Contoh: Sr. Backend Dev" class="form-input w-full p-2 border border-gray-300 rounded-md focus:ring-emerald-500 focus:border-emerald-500">
                        @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tanggal_bergabung" class="block text-sm font-medium text-gray-600 mb-1">Tanggal Bergabung</label>
                        <input type="text" id="tanggal_bergabung" name="tanggal_bergabung" value="{{ old('tanggal_bergabung') }}" placeholder="DD/MM/YYYY" class="form-input w-full p-2 border border-gray-300 rounded-md focus:ring-emerald-500 focus:border-emerald-500">
                        @error('tanggal_bergabung') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <!-- [BARU] Field untuk Nomor Kartu RFID -->
                    <div>
                        <label for="nomor_kartu" class="block text-sm font-medium text-gray-600 mb-1">Nomor Kartu RFID</label>
                        <input type="text" id="nomor_kartu" name="nomor_kartu" value="{{ old('nomor_kartu') }}" placeholder="Tempelkan kartu pada scanner" class="form-input w-full p-2 border border-gray-300 rounded-md focus:ring-emerald-500 focus:border-emerald-500" readonly>
                        @error('nomor_kartu') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </fieldset>

            {{-- Alamat --}}
            <fieldset>
                <legend class="text-xl font-semibold text-gray-700 mb-6">Alamat Lengkap</legend>
                <div>
                    <label for="alamat" class="block text-sm font-medium text-gray-600 mb-1">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="4" class="form-input w-full p-2 border border-gray-300 rounded-md focus:ring-emerald-500 focus:border-emerald-500">{{ old('alamat') }}</textarea>
                    @error('alamat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </fieldset>
        </form> 
        </div>
    </div>
    
    {{-- [BARU] Skrip untuk menangani preview gambar dan listener RFID --}}
    @vite(['resources/js/app.js'])
    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const output = document.getElementById('imagePreview');
                output.src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }

        document.addEventListener('DOMContentLoaded', function () {
            const rfidInput = document.getElementById('nomor_kartu');

            if (rfidInput && window.Echo) {
                console.log('Mendengarkan siaran untuk pendaftaran kartu...');
                
                // Channel dan Event harus sama dengan yang disiarkan dari backend
                window.Echo.channel('scan-kehadiran')
                    .listen('.RfidScanned', (e) => {
                        console.log('Kartu di-scan untuk pendaftaran:', e);
                        
                        // Mengisi input dengan data dari broadcast
                        rfidInput.value = e.karyawan_id; 
                        
                        // Memberikan feedback visual
                        rfidInput.classList.remove('border-gray-300');
                        rfidInput.classList.add('border-emerald-500', 'bg-emerald-50');
                        setTimeout(() => {
                           rfidInput.classList.remove('border-emerald-500', 'bg-emerald-50');
                           rfidInput.classList.add('border-gray-300');
                        }, 2500);
                    });
            } else {
                console.error('Laravel Echo tidak ditemukan atau field RFID tidak ada.');
            }
        });
    </script>
</body>
</html>
