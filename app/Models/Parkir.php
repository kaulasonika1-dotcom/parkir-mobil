<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Parkir extends Model
{
    protected $fillable = [
        'plat', 'jenis', 'pemilik', 'member', 'slot',
        'masuk_at', 'keluar_at', 'durasi_jam',
        'biaya', 'diskon', 'denda', 'total', 'status',
    ];

    protected $casts = [
        'member'    => 'boolean',
        'masuk_at'  => 'datetime',
        'keluar_at' => 'datetime',
    ];

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', 'parkir');
    }

    public function scopeSelesai(Builder $query): Builder
    {
        return $query->where('status', 'selesai');
    }
}
