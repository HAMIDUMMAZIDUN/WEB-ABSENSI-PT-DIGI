<x-app-layout>
    <x-slot name="title">Tambah Data Karyawan</x-slot>

    <x-slot name="header">Tambah Data Karyawan</x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="surface max-w-4xl mx-auto p-6 sm:p-8">

        {{-- Page heading --}}
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
            <div>
                <h1 style="font-size:1.5rem;font-weight:700;color:var(--text-primary)">Tambah Data Karyawan</h1>
                <p style="color:var(--text-muted);margin-top:.25rem;font-size:.875rem">Lengkapi formulir di bawah untuk menambahkan karyawan baru.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('karyawan.index') }}"
                   style="padding:.5rem 1.25rem;border-radius:.5rem;border:1px solid var(--border-color);color:var(--text-secondary);font-weight:600;font-size:.875rem;text-decoration:none;background:var(--bg-surface)">
                    Batalkan
                </a>
                <button type="submit" form="employeeForm"
                        style="padding:.5rem 1.5rem;border-radius:.5rem;background:#10b981;color:#fff;font-weight:600;font-size:.875rem;border:none;cursor:pointer">
                    Simpan
                </button>
            </div>
        </div>

        <form id="employeeForm" method="POST" action="{{ route('karyawan.store') }}" enctype="multipart/form-data" novalidate>
            @csrf

            {{-- Foto --}}
            <div style="display:flex;align-items:center;gap:1.5rem;margin-bottom:2rem">
                <img id="imagePreview"
                     src="{{ asset('images/default_avatar.png') }}"
                     alt="Preview"
                     style="width:5rem;height:5rem;border-radius:9999px;object-fit:cover;border:2px solid var(--border-color)">
                <div>
                    <label for="photo" style="display:block;font-size:.875rem;font-weight:500;color:var(--text-primary);margin-bottom:.25rem">Foto Profil</label>
                    <input type="file" name="photo" id="photo"
                           accept="image/png,image/jpeg"
                           onchange="previewImage(event)"
                           style="font-size:.875rem;color:var(--text-secondary)">
                    <p style="font-size:.75rem;color:var(--text-muted);margin-top:.25rem">JPG atau PNG. Maksimal 2MB.</p>
                    @error('photo')<p style="color:#ef4444;font-size:.75rem;margin-top:.25rem">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Informasi Pribadi --}}
            <fieldset style="margin-bottom:2rem">
                <legend style="font-size:1rem;font-weight:600;color:var(--text-primary);padding-bottom:.75rem;border-bottom:1px solid var(--border-color);width:100%;margin-bottom:1.5rem">
                    Informasi Pribadi
                </legend>
                <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:1.5rem">
                    @foreach([
                        ['nama_karyawan','text','Nama Lengkap',''],
                        ['email','email','Alamat Email',''],
                        ['nik','text','NIK (16 digit)',''],
                        ['kontak','tel','Nomor Handphone',''],
                    ] as [$field,$type,$label,$placeholder])
                    <div>
                        <label for="{{ $field }}" style="display:block;font-size:.875rem;font-weight:500;color:var(--text-secondary);margin-bottom:.375rem">{{ $label }}</label>
                        <input type="{{ $type }}" id="{{ $field }}" name="{{ $field }}"
                               value="{{ old($field) }}"
                               placeholder="{{ $placeholder }}"
                               style="width:100%;padding:.5rem .75rem;border-radius:.5rem;border:1px solid var(--border-color);background:var(--bg-base);color:var(--text-primary);font-size:.875rem;outline:none"
                               onfocus="this.style.borderColor='#10b981'" onblur="this.style.borderColor='var(--border-color)'"
                               required>
                        @error($field)<p style="color:#ef4444;font-size:.75rem;margin-top:.25rem">{{ $message }}</p>@enderror
                    </div>
                    @endforeach
                </div>
            </fieldset>

            {{-- Informasi Pekerjaan --}}
            <fieldset style="margin-bottom:2rem">
                <legend style="font-size:1rem;font-weight:600;color:var(--text-primary);padding-bottom:.75rem;border-bottom:1px solid var(--border-color);width:100%;margin-bottom:1.5rem">
                    Informasi Pekerjaan & RFID
                </legend>
                <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:1.5rem">
                    {{-- Bagian --}}
                    <div>
                        <label for="bagian" style="display:block;font-size:.875rem;font-weight:500;color:var(--text-secondary);margin-bottom:.375rem">Bagian</label>
                        <select id="bagian" name="bagian" required
                                style="width:100%;padding:.5rem .75rem;border-radius:.5rem;border:1px solid var(--border-color);background:var(--bg-base);color:var(--text-primary);font-size:.875rem;outline:none"
                                onfocus="this.style.borderColor='#10b981'" onblur="this.style.borderColor='var(--border-color)'">
                            <option value="" disabled {{ old('bagian') ? '' : 'selected' }}>Pilih Bagian</option>
                            @foreach(['Engineering','Marketing','Finance','Product'] as $b)
                                <option value="{{ $b }}" {{ old('bagian') == $b ? 'selected' : '' }}>{{ $b }}</option>
                            @endforeach
                        </select>
                        @error('bagian')<p style="color:#ef4444;font-size:.75rem;margin-top:.25rem">{{ $message }}</p>@enderror
                    </div>

                    {{-- Role --}}
                    <div>
                        <label for="role" style="display:block;font-size:.875rem;font-weight:500;color:var(--text-secondary);margin-bottom:.375rem">Role / Jabatan</label>
                        <input type="text" id="role" name="role" value="{{ old('role') }}" placeholder="Contoh: Sr. Backend Dev" required
                               style="width:100%;padding:.5rem .75rem;border-radius:.5rem;border:1px solid var(--border-color);background:var(--bg-base);color:var(--text-primary);font-size:.875rem;outline:none"
                               onfocus="this.style.borderColor='#10b981'" onblur="this.style.borderColor='var(--border-color)'">
                        @error('role')<p style="color:#ef4444;font-size:.75rem;margin-top:.25rem">{{ $message }}</p>@enderror
                    </div>

                    {{-- Tanggal Bergabung --}}
                    <div>
                        <label for="tanggal_bergabung" style="display:block;font-size:.875rem;font-weight:500;color:var(--text-secondary);margin-bottom:.375rem">Tanggal Bergabung</label>
                        <input type="date" id="tanggal_bergabung" name="tanggal_bergabung" value="{{ old('tanggal_bergabung') }}" required
                               style="width:100%;padding:.5rem .75rem;border-radius:.5rem;border:1px solid var(--border-color);background:var(--bg-base);color:var(--text-primary);font-size:.875rem;outline:none"
                               onfocus="this.style.borderColor='#10b981'" onblur="this.style.borderColor='var(--border-color)'">
                        @error('tanggal_bergabung')<p style="color:#ef4444;font-size:.75rem;margin-top:.25rem">{{ $message }}</p>@enderror
                    </div>

                    {{-- Nomor Kartu RFID --}}
                    <div>
                        <label for="nomor_kartu" style="display:block;font-size:.875rem;font-weight:500;color:var(--text-secondary);margin-bottom:.375rem">
                            Nomor Kartu RFID
                            <span style="font-size:.7rem;color:var(--text-muted);margin-left:.5rem">(scan atau ketik manual)</span>
                        </label>
                        <input type="text" id="nomor_kartu" name="nomor_kartu" value="{{ old('nomor_kartu') }}"
                               placeholder="Tempelkan kartu atau ketik nomor..."
                               style="width:100%;padding:.5rem .75rem;border-radius:.5rem;border:1px solid var(--border-color);background:var(--bg-base);color:var(--text-primary);font-size:.875rem;outline:none;font-family:monospace"
                               onfocus="this.style.borderColor='#10b981'" onblur="this.style.borderColor='var(--border-color)'">
                        @error('nomor_kartu')<p style="color:#ef4444;font-size:.75rem;margin-top:.25rem">{{ $message }}</p>@enderror
                    </div>
                </div>
            </fieldset>

            {{-- Alamat --}}
            <fieldset>
                <legend style="font-size:1rem;font-weight:600;color:var(--text-primary);padding-bottom:.75rem;border-bottom:1px solid var(--border-color);width:100%;margin-bottom:1.5rem">
                    Alamat Lengkap
                </legend>
                <div>
                    <label for="alamat" style="display:block;font-size:.875rem;font-weight:500;color:var(--text-secondary);margin-bottom:.375rem">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="4" required
                              style="width:100%;padding:.5rem .75rem;border-radius:.5rem;border:1px solid var(--border-color);background:var(--bg-base);color:var(--text-primary);font-size:.875rem;outline:none;resize:vertical"
                              onfocus="this.style.borderColor='#10b981'" onblur="this.style.borderColor='var(--border-color)'">{{ old('alamat') }}</textarea>
                    @error('alamat')<p style="color:#ef4444;font-size:.75rem;margin-top:.25rem">{{ $message }}</p>@enderror
                </div>
            </fieldset>

        </form>
    </div>

    @push('scripts')
    <script>
        function previewImage(event) {
            const input = event.target;
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => document.getElementById('imagePreview').src = e.target.result;
                reader.readAsDataURL(input.files[0]);
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            // RFID via Echo
            const rfidInput = document.getElementById('nomor_kartu');
            if (rfidInput && window.Echo) {
                window.Echo.channel('scan-registrasi')
                    .listen('.RfidScannedForRegistration', (e) => {
                        if (e.rfidTag) {
                            rfidInput.value = e.rfidTag;
                            rfidInput.style.borderColor = '#10b981';
                            setTimeout(() => rfidInput.style.borderColor = 'var(--border-color)', 2500);
                        }
                    });
            }

            // Validasi error
            const validationErrors = @json($errors->all());
            const sessionError     = @json(session('error'));

            if (validationErrors.length > 0 || sessionError) {
                let errorContent = validationErrors.length > 0
                    ? '<ul style="text-align:left;padding-left:1rem;margin-top:.5rem">' + validationErrors.map(e => `<li>${e}</li>`).join('') + '</ul>'
                    : `<p>${sessionError}</p>`;
                Swal.fire({ icon:'error', title:'Gagal Menyimpan', html: errorContent, confirmButtonColor:'#10b981' });
            }
        });
    </script>
    @endpush
</x-app-layout>