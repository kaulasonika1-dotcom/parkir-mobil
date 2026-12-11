@extends('layouts.app')
@section('judul', 'Riwayat')

@section('isi')
<div class="head">
    <div>
        <h1>Riwayat transaksi</h1>
        <p class="lead">Seratus transaksi terakhir yang sudah selesai.</p>
    </div>
    <form method="GET" action="{{ route('riwayat') }}" style="display:flex;gap:14px;align-items:end;grid-template-columns:none">
        <div><label for="q">Cari nomor polisi</label><input type="search" id="q" name="q" value="{{ $q }}" placeholder="BH 1234"></div>
        <button class="btn ghost sm" type="submit">Cari</button>
    </form>
</div>

<section class="stats">
    <div class="stat"><b>{{ $data->count() }}</b><span>Transaksi ditampilkan</span></div>
    <div class="stat"><b>@rp($total)</b><span>Total pendapatan</span></div>
    <div class="stat"><b>{{ $rataJam }}</b><span>Rata-rata durasi (jam)</span></div>
</section>

<section class="panel">
    <div class="tablewrap">
        <table>
            <thead><tr><th>Nomor polisi</th><th>Slot</th><th>Masuk</th><th>Keluar</th><th class="num">Durasi</th><th class="num">Total</th><th></th></tr></thead>
            <tbody>
            @forelse ($data as $row)
                <tr>
                    <td><span class="plat">{{ $row->plat }}</span>@if($row->member)<span class="tag">Member</span>@endif</td>
                    <td>{{ $row->slot }}</td>
                    <td>{{ $row->masuk_at->format('d M, H:i') }}</td>
                    <td>{{ $row->keluar_at->format('d M, H:i') }}</td>
                    <td class="num">{{ $row->durasi_jam }} jam</td>
                    <td class="num">@rp($row->total)</td>
                    <td class="num"><a class="btn ghost sm" href="{{ route('struk', $row) }}">Struk</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty">Belum ada transaksi yang cocok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
