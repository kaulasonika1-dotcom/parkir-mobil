<?php

namespace App\Http\Controllers;

use App\Models\Parkir;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $query = Parkir::selesai()->orderByDesc('keluar_at');
        if ($q !== '') {
            $query->where('plat', 'like', '%' . strtoupper($q) . '%');
        }

        $data = $query->limit(100)->get();

        // PERULANGAN (foreach): rekap total pendapatan dan rata-rata durasi.
        $total = 0;
        $jam   = 0;
        foreach ($data as $row) {
            $total += $row->total;
            $jam   += $row->durasi_jam;
        }
        $rataJam = $data->count() > 0 ? round($jam / $data->count(), 1) : 0;

        return view('riwayat', compact('data', 'q', 'total', 'rataJam'));
    }
}
