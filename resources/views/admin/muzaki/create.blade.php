@extends('layouts.admin.master')

@section('title','Tambah Muzaki')

@section('content')
<h4 class="mb-3">Tambah Muzaki</h4>

<div class="card p-4">
    <form method="POST" action="{{ route('admin.muzaki.store') }}">
        @csrf
         
        <div class="mb-3">
            <label>NIK</label>
            <input type="text" name="nik" class="form-control">
        </div>
        
        <div class="mb-3">
            <label>Nama Muzaki</label>
            <input name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Alamat (Opsional)</label>
            <textarea name="alamat" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Jenis Zakat</label>
            <select name="jenis_zakat" class="form-control" required>
                <option value="fitrah">Zakat Fitrah</option>
                <option value="mal">Zakat Mal</option>
                <option value="infak">Infak</option>
                <option value="sedekah">Sedekah</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Jumlah Uang (Opsional)</label>
            <input type="number" name="jumlah_uang" class="form-control">
        </div>

        <div class="mb-3">
            <label>Beras (Liter) (Opsional)</label>
            <input type="number" step="0.1" name="jumlah_beras_liter" class="form-control">
        </div>

        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.muzaki.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
