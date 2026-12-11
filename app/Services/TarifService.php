<?php

namespace App\Services;

use App\Models\Parkir;
use Carbon\Carbon;
use InvalidArgumentException;

/**
 * Seluruh logika bisnis parkir: tarif, diskon, denda, dan penentuan slot.
 */
class TarifService
{
    public const DENDA_TIKET_HILANG = 50000;
    public const DISKON_MEMBER      = 15; // persen
    public const DISKON_PARKIR_LAMA = 5;  // persen, untuk non-member >= 6 jam
    public const BLOK               = ['A', 'B', 'C'];
    public const SLOT_PER_BLOK      = 8;

    public static function daftarJenis(): array
    {
        return [
            'sedan'   => 'Sedan',
            'suv'     => 'SUV',
            'mpv'     => 'MPV',
            'premium' => 'Premium',
        ];
    }

    /** LOGIKA 1 (switch-case): tarif berdasarkan jenis kendaraan. */
    public static function tarifJenis(string $jenis): array
    {
        switch ($jenis) {
            case 'sedan':
                return ['pertama' => 8000, 'lanjut' => 5000, 'maks' => 60000];
            case 'suv':
            case 'mpv':
                return ['pertama' => 10000, 'lanjut' => 6000, 'maks' => 75000];
            case 'premium':
                return ['pertama' => 20000, 'lanjut' => 12000, 'maks' => 150000];
            default:
                throw new InvalidArgumentException("Jenis kendaraan tidak dikenal: {$jenis}");
        }
    }

    /** PERULANGAN (foreach + for): daftar seluruh kode slot, mis. A1..C8. */
    public static function semuaSlot(): array
    {
        $slot = [];
        foreach (self::BLOK as $blok) {
            for ($i = 1; $i <= self::SLOT_PER_BLOK; $i++) {
                $slot[] = $blok . $i;
            }
        }
        return $slot;
    }

    public static function kapasitas(): int
    {
        return count(self::BLOK) * self::SLOT_PER_BLOK;
    }

    /** Slot kosong pertama, atau null bila penuh. */
    public static function slotBerikut(): ?string
    {
        $terpakai = Parkir::aktif()->pluck('slot')->all();

        foreach (self::semuaSlot() as $kode) {
            if (! in_array($kode, $terpakai, true)) {
                return $kode;
            }
        }
        return null;
    }

    /**
     * Hitung biaya parkir.
     * @return array{menit:int,jam:int,hari:int,biaya:int,persen:int,keterangan:string,diskon:int,denda:int,total:int}
     */
    public function hitung(Parkir $parkir, bool $tiketHilang = false, ?Carbon $keluar = null): array
    {
        $keluar ??= now();
        $tarif   = self::tarifJenis($parkir->jenis);

        $menit = (int) max(0, floor($parkir->masuk_at->diffInMinutes($keluar)));
        $jam   = max(1, (int) ceil($menit / 60)); // dibulatkan ke atas, minimal 1 jam

        // PERULANGAN (while): pisahkan hari penuh (24 jam) yang dikenai tarif maksimum harian.
        $sisaJam = $jam;
        $hari    = 0;
        while ($sisaJam > 24) {
            $hari++;
            $sisaJam -= 24;
        }

        // LOGIKA 2 (if-else): jam pertama vs jam lanjutan.
        if ($sisaJam <= 1) {
            $biayaSisa = $tarif['pertama'];
        } else {
            $biayaSisa = $tarif['pertama'] + ($sisaJam - 1) * $tarif['lanjut'];
        }
        $biayaSisa = min($biayaSisa, $tarif['maks']);
        $biaya     = ($hari * $tarif['maks']) + $biayaSisa;

        // LOGIKA 3 (if-elseif-else): diskon member / parkir lama.
        if ($parkir->member) {
            $persen     = self::DISKON_MEMBER;
            $keterangan = 'Diskon member';
        } elseif ($jam >= 6) {
            $persen     = self::DISKON_PARKIR_LAMA;
            $keterangan = 'Diskon parkir 6 jam atau lebih';
        } else {
            $persen     = 0;
            $keterangan = 'Tanpa diskon';
        }
        $diskon = (int) round($biaya * $persen / 100);

        // LOGIKA 4 (if): denda tiket hilang.
        $denda = $tiketHilang ? self::DENDA_TIKET_HILANG : 0;

        return [
            'menit'      => $menit,
            'jam'        => $jam,
            'hari'       => $hari,
            'biaya'      => $biaya,
            'persen'     => $persen,
            'keterangan' => $keterangan,
            'diskon'     => $diskon,
            'denda'      => $denda,
            'total'      => $biaya - $diskon + $denda,
        ];
    }
}
