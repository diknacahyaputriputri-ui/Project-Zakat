@extends('layouts.admin.master')

@section('title','Edit Penyaluran')

@section('content')

<div class="container">
    <h4 class="mb-4">Edit Penyaluran</h4>

    <div class="card p-4">
        <form action="{{ route('admin.penyaluran.update', $penyaluran->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- PETUGAS --}}
            <div class="mb-3">
                <label>Petugas</label>
                <input type="text" name="nama_petugas" class="form-control"
                       value="{{ old('nama_petugas', $penyaluran->nama_petugas) }}" required>
            </div>

            {{-- WILAYAH --}}
            <div class="mb-3">
                <label>Wilayah</label>
                <input type="text" name="wilayah_penyaluran" class="form-control"
                       value="{{ old('wilayah_penyaluran', $penyaluran->wilayah_penyaluran) }}" required>
            </div>

            {{-- JUMLAH MUSTAHIQ --}}
            <div class="mb-3">
                <label>Jumlah Mustahiq</label>
                <input type="number" name="jumlah_mustahiq" class="form-control"
                       value="{{ old('jumlah_mustahiq', $penyaluran->jumlah_mustahiq) }}">
            </div>

            {{-- ZAKAT FITRAH --}}
            <div class="mb-3">
                <label>Zakat Fitrah</label>
                <input type="number" name="jumlah_zakat_fitrah" class="form-control"
                       value="{{ old('jumlah_zakat_fitrah', $penyaluran->jumlah_zakat_fitrah) }}">
            </div>

            {{-- ZAKAT MAAL --}}
            <div class="mb-3">
                <label>Zakat Maal</label>
                <input type="number" name="jumlah_zakat_maal" class="form-control"
                       value="{{ old('jumlah_zakat_maal', $penyaluran->jumlah_zakat_maal) }}">
            </div>

            {{-- INFAQ / SHODAQOH --}}
            <div class="mb-3">
                <label>Infaq / Shodaqoh</label>
                <input type="number" name="jumlah_infaq_shodaqoh" class="form-control"
                       value="{{ old('jumlah_infaq_shodaqoh', $penyaluran->jumlah_infaq_shodaqoh) }}">
            </div>

            {{-- FIDYAH --}}
            <div class="mb-3">
                <label>Fidyah</label>
                <input type="number" name="jumlah_fidyah" class="form-control"
                       value="{{ old('jumlah_fidyah', $penyaluran->jumlah_fidyah) }}">
            </div>

            {{-- WAKAF TUNAI --}}
            <div class="mb-3">
                <label>Wakaf Tunai</label>
                <input type="number" name="jumlah_wakaf_tunai" class="form-control"
                       value="{{ old('jumlah_wakaf_tunai', $penyaluran->jumlah_wakaf_tunai) }}">
            </div>

            <div class="mb-3">
    <label for="tanggal" class="form-label">Tanggal Penyaluran</label>
    <input type="date" name="tanggal" id="tanggal" class="form-control" required>
</div>


            {{-- KETERANGAN --}}
            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $penyaluran->keterangan) }}</textarea>
            </div>

            {{-- BUTTON --}}
            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.penyaluran.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
                <button type="submit" class="btn btn-success">
                    Update Data
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
