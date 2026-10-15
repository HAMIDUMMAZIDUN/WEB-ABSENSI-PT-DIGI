<table style="width:100%;border-collapse:collapse">
    <thead>
        <tr>
            @foreach(['No.','Foto','Nama Karyawan','NIK','Nomor Kartu','Bagian','Status','Kontak','Aksi'] as $col)
            <th style="padding:.75rem 1rem;text-align:{{ $loop->last ? 'right' : 'left' }};font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--text-secondary);background:var(--bg-hover);border-bottom:1px solid var(--border-color);white-space:nowrap">
                {{ $col }}
            </th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @forelse ($employees as $index => $data)
        <tr style="border-bottom:1px solid var(--border-color)" onmouseover="this.style.background='var(--bg-hover)'" onmouseout="this.style.background='transparent'">

            {{-- No --}}
            <td style="padding:.875rem 1rem;font-size:.875rem;color:var(--text-muted);white-space:nowrap">
                {{ $employees->firstItem() + $index }}
            </td>

            {{-- Foto --}}
            <td style="padding:.875rem 1rem;white-space:nowrap">
                @if($data->foto && file_exists(public_path($data->foto)) && $data->foto !== 'photos/karyawan/default.png')
                    <img src="{{ asset($data->foto) }}" alt="{{ $data->nama_karyawan }}"
                         style="width:2.25rem;height:2.25rem;border-radius:9999px;object-fit:cover;border:2px solid var(--border-color)">
                @else
                    <div style="width:2.25rem;height:2.25rem;border-radius:9999px;display:flex;align-items:center;justify-content:center;background:{{ $data->dept_colour ?? '#6B7280' }}25">
                        <span style="font-weight:700;font-size:.9rem;color:{{ $data->dept_colour ?? '#6B7280' }}">
                            {{ strtoupper(substr($data->nama_karyawan, 0, 1)) }}
                        </span>
                    </div>
                @endif
            </td>

            {{-- Nama --}}
            <td style="padding:.875rem 1rem;white-space:nowrap">
                <p style="font-weight:600;font-size:.875rem;color:var(--text-primary)">{{ $data->nama_karyawan }}</p>
                <p style="font-size:.75rem;color:var(--text-muted)">{{ $data->email }}</p>
            </td>

            {{-- NIK --}}
            <td style="padding:.875rem 1rem;font-size:.875rem;color:var(--text-secondary);white-space:nowrap">{{ $data->nik }}</td>

            {{-- Nomor Kartu --}}
            <td style="padding:.875rem 1rem;font-size:.8rem;font-family:monospace;color:var(--text-secondary);white-space:nowrap">{{ $data->nomor_kartu ?? 'N/A' }}</td>

            {{-- Bagian --}}
            <td style="padding:.875rem 1rem;white-space:nowrap">
                <span style="padding:.2rem .6rem;border-radius:9999px;font-size:.75rem;font-weight:600;color:#fff;background:{{ $data->dept_colour ?? '#6B7280' }}">
                    {{ $data->bagian }}
                </span>
            </td>

            {{-- Status --}}
            <td style="padding:.875rem 1rem;white-space:nowrap">
                <span style="padding:.2rem .6rem;border-radius:9999px;font-size:.75rem;font-weight:600;{{ $data->status == 'aktif' ? 'background:#d1fae5;color:#065f46' : 'background:#fee2e2;color:#991b1b' }}">
                    {{ ucfirst($data->status) }}
                </span>
            </td>

            {{-- Kontak --}}
            <td style="padding:.875rem 1rem;font-size:.875rem;color:var(--text-secondary);white-space:nowrap">{{ $data->kontak }}</td>

            {{-- Aksi --}}
            <td style="padding:.875rem 1rem;white-space:nowrap;text-align:right">
                @if(Auth::user()?->isAdmin())
                <div style="display:flex;justify-content:flex-end;gap:.5rem;align-items:center">
                    <a href="{{ route('karyawan.edit', $data->id) }}"
                       style="padding:.375rem .75rem;border-radius:.5rem;background:#e0e7ff;color:#3730a3;font-size:.8rem;font-weight:600;text-decoration:none;transition:background .15s"
                       onmouseover="this.style.background='#c7d2fe'" onmouseout="this.style.background='#e0e7ff'">
                        Edit
                    </a>

                    @if($data->isProtected())
                        <span style="padding:.375rem .65rem;border-radius:.5rem;background:#fef3c7;color:#92400e;font-size:.75rem;font-weight:600" title="Akun Administrator utama dilindungi dan tidak dapat dihapus">
                            Dilindungi
                        </span>
                    @else
                        <form action="{{ route('karyawan.destroy', $data->id) }}" method="POST" class="delete-form" style="margin:0">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                    class="btn-delete"
                                    data-name="{{ $data->nama_karyawan }}"
                                    style="padding:.375rem .75rem;border-radius:.5rem;background:#fee2e2;color:#991b1b;font-size:.8rem;font-weight:600;border:none;cursor:pointer;transition:background .15s"
                                    onmouseover="this.style.background='#fecaca'" onmouseout="this.style.background='#fee2e2'">
                                Hapus
                            </button>
                        </form>
                    @endif
                </div>
                @else
                <span style="color:var(--text-muted);font-size:.75rem;font-style:italic">Hanya Lihat</span>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="9" style="padding:2.5rem 1rem;text-align:center;color:var(--text-muted);font-size:.875rem">
                Data tidak ditemukan.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.btn-delete').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const nama  = this.getAttribute('data-name');
            const form  = this.closest('.delete-form');
            Swal.fire({
                icon: 'warning',
                title: 'Konfirmasi Hapus',
                html: `Apakah Anda yakin ingin menghapus data <strong>${nama}</strong>?<br><small style="color:#6b7280">Tindakan ini tidak dapat dibatalkan.</small>`,
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });
</script>
