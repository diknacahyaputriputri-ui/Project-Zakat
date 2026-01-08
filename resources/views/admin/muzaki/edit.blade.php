@extends('layouts.admin.master')

@section('title','Edit Muzaki')

@section('content')
<h4 class="mb-3">Edit Muzaki</h4>

<div class="card p-4">
    <form method="POST" action="{{ route('admin.muzaki.update', $muzaki->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>NIK</label>
            <input type="text" name="nik" class="form-control" value="{{ $muzaki->nik }}">
        </div>

        <div class="mb-3">
            <label>Nama Muzaki</label>
            <input name="nama" class="form-control" value="{{ $muzaki->nama }}" required>
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control">{{ $muzaki->alamat }}</textarea>
        </div>

        <div class="mb-3">
            <label>Jenis Zakat</label>
            <select name="jenis_zakat" class="form-control">
                <option value="fitrah" {{ $muzaki->jenis_zakat=='fitrah'?'selected':'' }}>Zakat Fitrah</option>
                <option value="mal" {{ $muzaki->jenis_zakat=='mal'?'selected':'' }}>Zakat Mal</option>
                <option value="infak" {{ $muzaki->jenis_zakat=='infak'?'selected':'' }}>Infak</option>
                <option value="sedekah" {{ $muzaki->jenis_zakat=='sedekah'?'selected':'' }}>Sedekah</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Jumlah Uang</label>
            <input type="number" name="jumlah_uang" class="form-control" value="{{ $muzaki->jumlah_uang }}">
        </div>

        <div class="mb-3">
            <label>Beras (Liter)</label>
            <input type="number" step="0.1" name="jumlah_beras_liter" class="form-control"
                value="{{ $muzaki->jumlah_beras_liter }}">
        </div>

        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $muzaki->tanggal }}">
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('admin.muzaki.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
