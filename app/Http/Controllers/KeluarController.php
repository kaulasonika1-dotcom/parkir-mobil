<?php

namespace App\Http\Controllers;

use App\Models\Parkir;
use App\Services\TarifService;
use Illuminate\Http\Request;

class KeluarController extends Controller
{
    public function index(Request $request, TarifService $tarif)
    {
        $aktif     = Parkir::aktif()->orderBy('masuk_at')->get();
        $terpilih  = $request->filled('id') ? $aktif->firstWhere('id', (int) $request->id) : null;
        $hilang    = $request->boolean('hilang');
        $hasil     = $terpilih ? $tarif->hitung($terpilih, $hilang) : null;

        return view('keluar', compact('aktif', 'terpilih', 'hilang', 'hasil'));
    }

    public function proses(Request $request, Parkir $parkir, TarifService $tarif)
    {
        if ($parkir->status !== 'parkir') {
            return redirect()->route('keluar')->withErrors(['id' => 'Kendaraan ini sudah checkout.']);
        }

        $keluar = now();
        $hasil  = $tarif->hitung($parkir, $request->boolean('hilang'), $keluar);

        $parkir->update([
            'keluar_at'  => $keluar,
            'durasi_jam' => $hasil['jam'],
            'biaya'      => $hasil['biaya'],
            'diskon'     => $hasil['diskon'],
            'denda'      => $hasil['denda'],
            'total'      => $hasil['total'],
            'status'     => 'selesai',
        ]);

        return redirect()->route('struk', $parkir);
    }

    public function struk(Parkir $parkir)
    {
        abort_unless($parkir->status === 'selesai', 404);

        return view('struk', ['p' => $parkir]);
    }
}
