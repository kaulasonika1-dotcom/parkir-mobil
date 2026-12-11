@extends('layouts.app')
@section('judul', 'Struk')

@section('isi')
<div class="msg ok" role="status">Pembayaran selesai. Slot {{ $p->slot }} kini kosong kembali.</div>
<article class="struk">
    <h3>Aurelia Valet</h3>
    <p class="sub">STRUK PARKIR #{{ str_pad($p->id, 5, '0', STR_PAD_LEFT) }}</p>
    <div class="ln"><span>Nomor polisi</span><b>{{ $p->plat }}</b></div>
    <div class="ln"><span>Pemilik</span><span>{{ $p->pemilik }}</span></div>
    <div class="ln"><span>Jenis</span><span>{{ \App\Services\TarifService::daftarJenis()[$p->jenis] }}</span></div>
    <div class="ln"><span>Slot</span><span>{{ $p->slot }}</span></div>
    <hr>
    <div class="ln"><span>Masuk</span><span>{{ $p->masuk_at->format('d/m/Y H:i') }}</span></div>
    <div class="ln"><span>Keluar</span><span>{{ $p->keluar_at->format('d/m/Y H:i') }}</span></div>
    <div class="ln"><span>Durasi</span><span>{{ $p->durasi_jam }} jam</span></div>
    <hr>
    <div class="ln"><span>Biaya parkir</span><span>@rp($p->biaya)</span></div>
    <div class="ln"><span>Diskon</span><span>− @rp($p->diskon)</span></div>
    <div class="ln"><span>Denda</span><span>@rp($p->denda)</span></div>
    <hr>
    <div class="ln gt"><span>Total</span><span>@rp($p->total)</span></div>
    <p class="sub" style="margin:18px 0 0">TERIMA KASIH ATAS KUNJUNGAN ANDA</p>
</article>
<div class="acts">
    <button class="btn ghost" onclick="window.print()">Cetak struk</button>
    <a class="btn" href="{{ route('keluar') }}">Kendaraan berikutnya</a>
</div>
@endsection
