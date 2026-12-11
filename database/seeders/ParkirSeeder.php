<?php

namespace Database\Seeders;

use App\Models\Parkir;
use App\Services\TarifService;
use Illuminate\Database\Seeder;

class ParkirSeeder extends Seeder
{
    public function run(): void
    {
        $tarif = new TarifService();

        // Kendaraan yang sedang parkir.
        $aktif = [
            ['BH 1234 AB', 'sedan',   'Rizky Pratama',  false, 'A1', 95],
            ['BH 7788 CD', 'suv',     'Nadia Safitri',  true,  'A2', 250],
            ['BH 2201 EF', 'premium', 'Hendra Wijaya',  true,  'A3', 40],
            ['BG 4510 GH', 'mpv',     'Siti Aminah',    false, 'B1', 380],
            ['BH 9012 IJ', 'sedan',   'Dimas Anggara',  false, 'B2', 20],
        ];
        foreach ($aktif as [$plat, $jenis, $pemilik, $member, $slot, $menitLalu]) {
            Parkir::create([
                'plat' => $plat, 'jenis' => $jenis, 'pemilik' => $pemilik,
                'member' => $member, 'slot' => $slot,
                'masuk_at' => now()->subMinutes($menitLalu), 'status' => 'parkir',
            ]);
        }

        // Riwayat transaksi selesai (dihitung memakai logika yang sama).
        $riwayat = [
            ['BH 3321 KL', 'sedan',   'Andi Saputra',   false, 'C1', 150, 60],
            ['BH 5566 MN', 'suv',     'Laila Hasanah',  true,  'C2', 420, 300],
            ['BA 1020 OP', 'mpv',     'Budi Santoso',   false, 'C3', 90,  20],
            ['BH 8844 QR', 'premium', 'Maya Kusuma',    true,  'C4', 700, 120],
            ['BH 6001 ST', 'sedan',   'Fajar Ramadhan', false, 'C5', 60,  45],
            ['BH 7312 UV', 'suv',     'Rina Oktaviani', false, 'C6', 1800, 200],
        ];
        foreach ($riwayat as [$plat, $jenis, $pemilik, $member, $slot, $lamaMenit, $selesaiMenitLalu]) {
            $keluar = now()->subMinutes($selesaiMenitLalu);
            $p = new Parkir([
                'plat' => $plat, 'jenis' => $jenis, 'pemilik' => $pemilik,
                'member' => $member, 'slot' => $slot,
                'masuk_at' => $keluar->copy()->subMinutes($lamaMenit),
            ]);
            $h = $tarif->hitung($p, false, $keluar);

            $p->fill([
                'keluar_at' => $keluar, 'durasi_jam' => $h['jam'],
                'biaya' => $h['biaya'], 'diskon' => $h['diskon'],
                'denda' => $h['denda'], 'total' => $h['total'],
                'status' => 'selesai',
            ])->save();
        }
    }
}
