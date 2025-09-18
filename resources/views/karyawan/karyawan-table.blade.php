<table class="min-w-full divide-y divide-gray-200">
    <thead class="sticky top-0 bg-gray-100 z-10">
        <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User ID</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIK</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Karyawan</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bagian</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Bergabung</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak (Phone)</th>
            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
        </tr>
    </thead>
    <tbody>

        @if ($employees->count() > 0)
            @foreach ($employees as $index => $data)
                <tr class="{{ $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' }}">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $employees->firstItem() + $index }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $data->id ?? 'N/A' }}</td>

                    <td class="px-6 py-4 whitespace-nowrap">

                        @if($data->foto && $data->foto !== 'photos/karyawan/default.png')

                        <img src="{{ asset($data->foto) }}" alt="Foto {{ $data->nama_karyawan }}" class="w-10 h-10 rounded-full object-cover">
                        @else

                            <div class="w-10 h-10 rounded-full bg-emerald-200 flex items-center justify-center">
                                <span class="font-bold text-lg text-emerald-700">
                                    {{ strtoupper(substr($data->nama_karyawan, 0, 1)) }}
                                </span>
                            </div>
                        @endif
                    </td>
                    
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $data->nik }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $data->nama_karyawan }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $data->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    @php
                        $deptColors = [
                            'IT Support'  => 'bg-red-500',
                            'Finance'     => 'bg-blue-500',
                            'HRMD'        => 'bg-green-500',
                            'Marketing'   => 'bg-orange-500', // perbaikan typo 'arketing'
                            'Sales'       => 'bg-purple-500',
                            'Engineering' => 'bg-yellow-500',
                            'Product'     => 'bg-indigo-500',
                            'Operations'  => 'bg-teal-500',
                        ];
                        $currentDeptColorClass = $deptColors[$data->bagian] ?? 'bg-gray-500';
                    @endphp
                    
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $currentDeptColorClass }} text-white">
                        {{ $data->bagian }}
                    </span>
                  </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="12" class="px-6 py-4 text-center text-sm text-gray-500">
                    Data tidak ditemukan.
                </td>
            </tr>
        @endif
    </tbody>
</table>
