<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\RfidScanned;

class RfidController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nokartu' => 'required|string|max:255',
        ]);

        $nomorKartu = $validated['nokartu'];

        // Siaran paling sederhana
        broadcast(new RfidScanned($nomorKartu));

        return response()->json([
            'status' => 'success',
            'message' => 'Nomor kartu diterima dan disiarkan.',
            'nokartu' => $nomorKartu
        ]);
    }
}