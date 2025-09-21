<table class="min-w-full divide-y divide-gray-200">
    <thead class="sticky top-0 bg-gray-100 z-10">
        <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Karyawan</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIK</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor Kartu</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bagian</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
        </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">

        @forelse ($employees as $index => $data)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $employees->firstItem() + $index }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($data->foto && file_exists(public_path($data->foto)) && $data->foto !== 'photos/karyawan/default.png')
                        <img src="{{ asset($data->foto) }}" alt="Foto {{ $data->nama_karyawan }}" class="w-10 h-10 rounded-full object-cover">
                    @else
                        <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background-color: {{ $data->dept_colour ?? '#D1D5DB' }}30;">
                            <span class="font-bold text-lg" style="color: {{ $data->dept_colour ?? '#1F2937' }};">
                                {{ strtoupper(substr($data->nama_karyawan, 0, 1)) }}
                            </span>
                        </div>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">{{ $data->nama_karyawan }} <br> <span class="text-xs text-gray-500">{{ $data->email }}</span></td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $data->nik }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono">{{ $data->nomor_kartu ?? 'N/A' }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{-- [DIPERBAIKI] Menggunakan dept_colour dari database, bukan hardcode --}}
                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full text-white" style="background-color: {{ $data->dept_colour ?? '#6B7280' }};">
                        {{ $data->bagian }}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $data->status == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ ucfirst($data->status) }}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $data->kontak }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    {{-- [DITAMBAHKAN] Kolom Aksi dengan tombol Edit dan Hapus --}}
                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('karyawan.edit', $data->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                        <form action="{{ route('karyawan.destroy', $data->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="12" class="px-6 py-10 text-center text-sm text-gray-500">
                    Data tidak ditemukan.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
