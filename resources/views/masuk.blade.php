@extends('layouts.app')
@section('judul', 'Kendaraan masuk')

@section('isi')
<div class="head">
    <div>
        <h1>Kendaraan masuk</h1>
        <p class="lead">Catat data kendaraan. Slot kosong pertama akan dipilihkan otomatis. Tersisa {{ $kosong }} slot.</p>
    </div>
</div>

<section class="panel" style="max-width:720px">
    <form method="POST" action="{{ route('masuk.simpan') }}" novalidate>
        @csrf
        <div class="row">
            <div>
                <label for="plat">Nomor polisi</label>
                <input type="text" id="plat" name="plat" value="{{ old('plat') }}" placeholder="BH 1234 AB" autocomplete="off" style="text-transform:uppercase">
                @error('plat')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="jenis">Jenis kendaraan</label>
                <select id="jenis" name="jenis">
                    <option value="">Pilih jenis</option>
                    @foreach ($jenis as $kunci => $nama)
                        <option value="{{ $kunci }}" @selected(old('jenis') === $kunci)>{{ $nama }}</option>
                    @endforeach
                </select>
                @error('jenis')<p class="err">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label for="pemilik">Nama pemilik</label>
            <input type="text" id="pemilik" name="pemilik" value="{{ old('pemilik') }}" placeholder="Nama lengkap">
            @error('pemilik')<p class="err">{{ $message }}</p>@enderror
        </div>
        <div class="check">
            <input type="checkbox" id="member" name="member" value="1" @checked(old('member'))>
            <label for="member">Pelanggan member (diskon 15%)</label>
        </div>
        <div><button type="submit" class="btn">Simpan kendaraan masuk</button></div>
    </form>
</section>
@endsection
