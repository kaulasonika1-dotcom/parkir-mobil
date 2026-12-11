@extends('layouts.app')
@section('judul', 'Ringkasan')

@section('isi')
<div class="head">
    <div>
        <h1>Parkir yang tertata,<br>setiap kendaraan terjaga.</h1>
        <p class="lead">Pantau slot, kendaraan yang sedang parkir, dan pendapatan hari ini dalam satu layar.</p>
    </div>
    <a href="{{ route('masuk') }}" class="btn">Catat kendaraan masuk</a>
</div>

<section class="stats">
    <div class="stat"><b>{{ count($terpakai) }}<small style="font-size:1.2rem;color:var(--mute)"> / {{ $kapasitas }}</small></b><span>Slot terisi</span></div>
    <div class="stat"><b>{{ $kapasitas - count($terpakai) }}</b><span>Slot tersedia</span></div>
    <div class="stat"><b>{{ $transaksi }}</b><span>Transaksi selesai hari ini</span></div>
    <div class="stat"><b>@rp($pendapatan)</b><span>Pendapatan hari ini</span></div>
</section>

<div class="cols">
    <section class="panel">
        <h2>Denah slot</h2>
        <p style="color:var(--mute)">Tiga blok, masing-masing delapan slot.</p>
        <div class="slots">
            @foreach ($semuaSlot as $kode)
                <div class="slot {{ isset($terpakai[$kode]) ? 'used' : '' }}" title="{{ $terpakai[$kode] ?? 'Kosong' }}">
                    <b>{{ $kode }}</b>
                    <span>{{ isset($terpakai[$kode]) ? 'Terisi' : 'Kosong' }}</span>
                </div>
            @endforeach
        </div>
        <div class="legend"><span><i></i>Kosong</span><span><i class="u"></i>Terisi</span></div>
    </section>

    <section class="panel">
        <h2>Tarif</h2>
        <p style="color:var(--mute)">Jam pertama, jam berikutnya, dan batas harian.</p>
        <div class="tarif" style="grid-template-columns:1fr 1fr">
            @foreach ($jenis as $kunci => $nama)
                @php $t = \App\Services\TarifService::tarifJenis($kunci); @endphp
                <div>
                    <h3>{{ $nama }}</h3>
                    <p>@rp($t['pertama']) jam pertama<br>@rp($t['lanjut']) per jam<br>Maks. @rp($t['maks']) per hari</p>
                </div>
            @endforeach
        </div>
        <p style="color:var(--mute);margin-top:16px;font-size:.9rem">Member mendapat diskon 15%. Non-member 5% untuk parkir 6 jam atau lebih.</p>
    </section>
</div>

<section class="panel">
    <div class="head" style="margin-bottom:16px"><h2>Sedang parkir</h2>
        <a href="{{ route('keluar') }}" class="btn ghost sm">Proses kendaraan keluar</a></div>
    <div class="tablewrap">
        <table>
            <thead><tr><th>Nomor polisi</th><th>Pemilik</th><th>Jenis</th><th>Slot</th><th>Masuk</th><th class="num">Estimasi biaya</th></tr></thead>
            <tbody>
            @forelse ($aktif as $p)
                <tr>
                    <td><span class="plat">{{ $p->plat }}</span>@if($p->member)<span class="tag">Member</span>@endif</td>
                    <td>{{ $p->pemilik }}</td>
                    <td>{{ $jenis[$p->jenis] }}</td>
                    <td>{{ $p->slot }}</td>
                    <td>{{ $p->masuk_at->format('d M, H:i') }}</td>
                    <td class="num">@rp($estimasi[$p->id])</td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">Belum ada kendaraan yang parkir. Catat kendaraan masuk untuk memulai.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
