@extends('layouts.admin.master')

@section('title','Tambah Penyaluran')

@section('content')
<h4 class="mb-3">Tambah Penyaluran</h4>

<div class="card p-4">
    <form method="POST" action="{{ route('admin.penyaluran.store') }}">
        @csrf

        <select name="mustahiq_id">
    @foreach($mustahiqs as $mustahiq)
        <option value="{{ $mustahiq->id }}">{{ $mustahiq->nama }}</option>
    @endforeach
</select>

        <div class="mb-3">
            <label>Petugas</label>
            <input type="text" name="nama_petugas" class="form-control" value="{{ auth()->user()->name }}">
        </div>

        <div class="mb-3">
            <label>Wilayah</label>
            <input type="text" name="wilayah_penyaluran" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Jumlah Mustahiq</label>
            <input type="number" name="jumlah_mustahiq" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Zakat Fitrah</label>
            <input type="number" name="jumlah_zakat_fitrah" class="form-control" value="0">
        </div>

        <div class="mb-3">
            <label>Zakat Maal</label>
            <input type="number" name="jumlah_zakat_maal" class="form-control" value="0">
        </div>

        <div class="mb-3">
            <label>Infaq/Shodaqoh</label>
            <input type="number" name="jumlah_infaq_shodaqoh" class="form-control" value="0">
        </div>

        <div class="mb-3">
            <label>Fidyah</label>
            <input type="number" name="jumlah_fidyah" class="form-control" value="0">
        </div>

        <div class="mb-3">
            <label>Wakaf Tunai</label>
            <input type="number" name="jumlah_wakaf_tunai" class="form-control" value="0">
        </div>

        <div class="mb-3">
    <label for="tanggal" class="form-label">Tanggal Penyaluran</label>
    <input type="date" name="tanggal" id="tanggal" class="form-control" required>
</div>

        <div class="mb-3">
            <label>Keterangan</label>
            <input name="keterangan" class="form-control">
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.penyaluran.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
    @if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

</div>
@endsection
