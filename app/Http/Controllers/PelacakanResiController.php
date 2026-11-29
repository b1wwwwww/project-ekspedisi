<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\ZonaTarif;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelacakanResiController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'resi' => ['nullable', 'string', 'max:255'],
        ]);

        $paket = null;
        $teleponSamar = null;
        $resi = strtoupper(trim((string) $request->query('resi', '')));

        if ($resi !== '') {
            $paket = Paket::query()
                ->where('no_resi', $resi)
                ->with([
                    'riwayat' => function ($query) {
                        $query->latest('created_at');
                    }
                ])
                ->first();

            if ($paket) {
                // Menjaga privasi dengan menyembunyikan 3 digit depan dan 3 digit belakang.
                $telepon = $paket->penerima_telepon ?? '';
                $panjangTelepon = strlen($telepon);

                if ($panjangTelepon <= 6) {
                    $teleponSamar = str_repeat('*', $panjangTelepon);
                } else {
                    $digitTengah = substr($telepon, 3, $panjangTelepon - 6);
                    $teleponSamar = '***'
                        . $digitTengah
                        . '***';
                }
            }
        }

        $zonaTarif = rescue(fn() => ZonaTarif::orderBy('kode_zona')->get(), collect());

        return view('welcome', compact('paket', 'resi', 'teleponSamar', 'zonaTarif'));
    }
}
