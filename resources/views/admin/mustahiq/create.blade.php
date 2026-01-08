@extends('layouts.admin.master')

@section('title','Tambah Mustahiq')

@section('content')
<h4 class="mb-3">Tambah Mustahiq</h4>

<div class="card p-4">
    <form method="POST" action="{{ route('admin.mustahiq.store') }}">
        @csrf

        <div class="mb-3">
            <label>Nama Mustahiq</label>
            <input name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori" class="form-control" required>
                <option value="fakir">Fakir</option>
                <option value="miskin">Miskin</option>
                <option value="amil">Amil</option>
                <option value="mualaf">Mualaf</option>
                <option value="gharim">Gharim</option>
                <option value="fi_sabilillah">Fi Sabilillah</option>
                <option value="ibnu_sabil">Ibnu Sabil</option>
            </select>
        </div>

        <div class="mb-3">
    <label class="form-label">Alamat</label>
    <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $mustahiq->alamat ?? '') }}</textarea>
    </div>
    
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.mustahiq.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
