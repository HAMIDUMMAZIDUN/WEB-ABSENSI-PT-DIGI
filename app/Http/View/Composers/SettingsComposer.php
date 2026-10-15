<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

class SettingsComposer
{
    /**
     * Inject data global settings ke layout 'layouts.app'.
     */
    public function compose(View $view): void
    {
        try {
            $globalSettings = Cache::remember('global_settings', now()->addHour(), function () {
                $admin = User::find(1);
                return $admin ? ($admin->settings ?? []) : [];
            });
        } catch (\Throwable $e) {
            $globalSettings = [];
        }

        $logoPath = $globalSettings['company_logo'] ?? null;
        $logoUrl = $logoPath
            ? asset('storage/' . $logoPath)
            : asset('images/default-logo.png');

        $companyName = $globalSettings['company_name'] ?? 'PT. DIGI TEKNO INDONESIA';

        $theme = $globalSettings['theme'] ?? 'light';

        $view->with([
            'globalSettings' => $globalSettings,
            'logoUrl'        => $logoUrl,
            'companyName'    => $companyName,
            'globalTheme'    => $theme,
        ]);
    }
}
