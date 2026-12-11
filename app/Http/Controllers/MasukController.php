<?php

namespace App\Http\Controllers;

use App\Models\Parkir;
use App\Services\TarifService;
use Illuminate\Http\Request;

class MasukController extends Controller
{
    public function create()
    {
        $terisi = Parkir::aktif()->count();

        return view('masuk', [
            'jenis'  => TarifService::daftarJenis(),
            'kosong' => TarifService::kapasitas() - $terisi,
        ]);
    }

    public function store(Request $request)
    {
        $request->merge(['plat' => strtoupper(trim((string) $request->plat))]);

        $data = $request->validate([
            'plat'    => ['required', 'regex:/^[A-Z]{1,2}\s?\d{1,4}\s?[A-Z]{0,3}$/'],
            'jenis'   => ['required', 'in:sedan,suv,mpv,premium'],
            'pemilik' => ['required', 'string', 'max:60'],
        ], [
            'plat.required'  => 'Nomor polisi wajib diisi.',
            'plat.regex'     => 'Format nomor polisi tidak valid. Contoh: BH 1234 AB.',
            'jenis.required' => 'Pilih jenis kendaraan.',
            'jenis.in'       => 'Jenis kendaraan tidak tersedia.',
            'pemilik.required' => 'Nama pemilik wajib diisi.',
        ]);

        $plat = preg_replace('/\s+/', ' ', $data['plat']);

        // LOGIKA: tolak bila kendaraan yang sama masih parkir.
        if (Parkir::aktif()->where('plat', $plat)->exists()) {
            return back()->withInput()->withErrors(['plat' => "Kendaraan {$plat} masih tercatat parkir."]);
        }

        // LOGIKA: tolak bila area penuh.
        $slot = TarifService::slotBerikut();
        if ($slot === null) {
            return back()->withInput()->withErrors(['plat' => 'Area parkir penuh. Tunggu kendaraan lain keluar.']);
        }

        Parkir::create([
            'plat'     => $plat,
            'jenis'    => $data['jenis'],
            'pemilik'  => $data['pemilik'],
            'member'   => $request->boolean('member'),
            'slot'     => $slot,
            'masuk_at' => now(),
            'status'   => 'parkir',
        ]);

        return redirect()->route('dashboard')->with('sukses', "{$plat} diarahkan ke slot {$slot}.");
    }
}
