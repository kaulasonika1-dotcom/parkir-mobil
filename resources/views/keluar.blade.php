@extends('layouts.app')
@section('judul', 'Kendaraan keluar')

@section('isi')
<div class="head">
    <div>
        <h1>Kendaraan keluar</h1>
        <p class="lead">Pilih kendaraan untuk melihat rincian biaya, lalu selesaikan pembayaran.</p>
    </div>
</div>

@error('id')<div class="msg">{{ $message }}</div>@enderror

<div class="cols">
    <section class="panel">
        <form method="GET" action="{{ route('keluar') }}" id="formPilih">
            <div>
                <label for="id">Kendaraan</label>
                <select id="id" name="id" onchange="this.form.submit()">
                    <option value="">Pilih nomor polisi</option>
                    @foreach ($aktif as $p)
                        <option value="{{ $p->id }}" @selected($terpilih && $terpilih->id === $p->id)>{{ $p->plat }} · {{ $p->pemilik }} · Slot {{ $p->slot }}</option>
                    @endforeach
                </select>
            </div>
            <div class="check">
                <input type="checkbox" id="hilang" name="hilang" value="1" @checked($hilang) onchange="this.form.submit()">
                <label for="hilang">Tiket hilang (denda @rp(\App\Services\TarifService::DENDA_TIKET_HILANG))</label>
            </div>
            @if ($aktif->isEmpty())
                <p class="empty">Tidak ada kendaraan yang sedang parkir.</p>
            @endif
        </form>
    </section>

    <section class="calc">
        @if ($terpilih)
            <h2>{{ $terpilih->plat }}</h2>
            <p style="color:var(--mute);margin-bottom:20px">{{ $terpilih->pemilik }} · Slot {{ $terpilih->slot }} · masuk {{ $terpilih->masuk_at->format('d M Y, H:i') }}</p>
            <dl>
                <dt>Durasi</dt><dd>{{ intdiv($hasil['menit'], 60) }} jam {{ $hasil['menit'] % 60 }} menit</dd>
                <dt>Dihitung sebagai</dt><dd>{{ $hasil['jam'] }} jam</dd>
                <dt>Biaya parkir</dt><dd>@rp($hasil['biaya'])</dd>
                <dt>{{ $hasil['keterangan'] }} ({{ $hasil['persen'] }}%)</dt><dd>− @rp($hasil['diskon'])</dd>
                <dt>Denda tiket hilang</dt><dd>@rp($hasil['denda'])</dd>
                <div class="total"><span>Total bayar</span><b>@rp($hasil['total'])</b></div>
            </dl>
            <form method="POST" action="{{ route('keluar.proses', $terpilih) }}" style="margin-top:24px">
                @csrf
                @if ($hilang)<input type="hidden" name="hilang" value="1">@endif
                <button type="submit" class="btn">Selesaikan pembayaran</button>
            </form>
        @else
            <h2>Rincian biaya</h2>
            <p style="color:var(--mute)">Pilih kendaraan di sebelah kiri untuk menampilkan rincian.</p>
        @endif
    </section>
</div>
@endsection
