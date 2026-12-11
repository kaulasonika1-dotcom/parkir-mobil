<?php

namespace App\Http\Controllers;

use App\Models\Parkir;
use App\Services\TarifService;

class DashboardController extends Controller
{
    public function index(TarifService $tarif)
    {
        $aktif = Parkir::aktif()->orderBy('masuk_at')->get();

        $terpakai = [];
        $estimasi = [];
        foreach ($aktif as $p) {
            $terpakai[$p->slot] = $p->plat;
            $estimasi[$p->id]   = $tarif->hitung($p)['total'];
        }

        $hariIni = Parkir::selesai()->whereDate('keluar_at', today());

        return view('dashboard', [
            'aktif'      => $aktif,
            'semuaSlot'  => TarifService::semuaSlot(),
            'terpakai'   => $terpakai,
            'estimasi'   => $estimasi,
            'kapasitas'  => TarifService::kapasitas(),
            'pendapatan' => (clone $hariIni)->sum('total'),
            'transaksi'  => (clone $hariIni)->count(),
            'jenis'      => TarifService::daftarJenis(),
        ]);
    }
}
