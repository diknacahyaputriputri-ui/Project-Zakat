@extends('layouts.admin.master')

@section('title', 'Edit Pengeluaran')

@section('content')
<h4 class="mb-3">Edit Pengeluaran</h4>

<div class="card p-4">
    <form method="POST" action="{{ route('admin.pengeluaran.update', $pengeluaran->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_pengeluaran">Nama Pengeluaran</label>
            <input type="text" id="nama_pengeluaran" name="nama_pengeluaran" class="form-control"
                   value="{{ old('nama_pengeluaran', $pengeluaran->nama_pengeluaran) }}" required>
        </div>

        <div class="mb-3">
            <label for="keterangan">Keterangan (Opsional)</label>
            <input type="text" id="keterangan" name="keterangan" class="form-control"
                   value="{{ old('keterangan', $pengeluaran->keterangan) }}">
        </div>

        <div class="mb-3">
            <label for="besar_harga">Besar Harga (Rp)</label>
            <input type="number" id="besar_harga" name="besar_harga" class="form-control"
                   value="{{ old('besar_harga', $pengeluaran->besar_harga) }}" >
        </div>

        <div class="mb-3">
            <label for="petugas">Petugas</label>
            <input type="text" id="petugas" name="petugas" class="form-control"
                   value="{{ old('petugas', $pengeluaran->petugas) }}" required>
        </div>

        <div class="mb-3">
            <label for="tanggal">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" class="form-control"
                   value="{{ old('tanggal', $pengeluaran->tanggal) }}" required>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.pengeluaran.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
