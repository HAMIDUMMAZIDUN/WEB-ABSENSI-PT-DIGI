@props(['url'])

@php
use Illuminate\Support\Facades\Cache;

// 1. Ambil pengaturan global dari cache
$globalSettings = Cache::get('global_settings', []);

// 2. Cek apakah ada logo kustom yang diunggah di pengaturan
if (isset($globalSettings['company_logo']) && !empty($globalSettings['company_logo'])) {
    // Jika ada, gunakan logo dari storage dengan URL absolut
    $logoUrl = url('storage/' . $globalSettings['company_logo']);
} else {
    // Jika tidak ada, gunakan logo default dengan URL absolut
    $logoUrl = url('images/default-logo.png');
}
@endphp

<tr>
    <td class="header">
        <a href="{{ config('app.url') }}" style="display: inline-block;">
            <img src="{{ $logoUrl }}" class="logo" alt="{{ config('app.name') }} Logo">
        </a>
    </td>
</tr>