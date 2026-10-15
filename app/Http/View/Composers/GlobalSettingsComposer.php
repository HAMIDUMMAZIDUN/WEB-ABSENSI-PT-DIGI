<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class GlobalSettingsComposer
{
    public function compose(View $view)
    {
        try {
            $globalSettings = Cache::remember('global_settings', now()->addHour(), function () {
                $admin = User::find(1);
                return $admin ? $admin->settings : [];
            });
        } catch (\Throwable $e) {
            $globalSettings = [];
        }

        $backgroundPath = $globalSettings['login_background'] ?? null;
        $backgroundUrl = $backgroundPath 
            ? asset('storage/' . $backgroundPath) 
            : asset('images/loginptdigitekno.png');

        $logoPath = $globalSettings['company_logo'] ?? null;
        $logoUrl = $logoPath
            ? asset('storage/' . $logoPath)
            : asset('images/digitekno.png');

        $companyName = $globalSettings['company_name'] ?? 'PT. DIGI TEKNO INDONESIA';

        // Pastikan variabel $logoUrl ada di sini
        $view->with([
            'backgroundUrl' => $backgroundUrl,
            'logoUrl'       => $logoUrl,
            'companyName'   => $companyName,
        ]);
    }
}