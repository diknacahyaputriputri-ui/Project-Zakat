@extends('layouts.admin.master')

@section('title','Edit Mustahiq')

@section('content')
<h4 class="mb-3">Edit Mustahiq</h4>

<div class="card p-4">
    <form method="POST" action="{{ route('admin.mustahiq.update', $mustahiq->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Mustahiq</label>
            <input name="nama" class="form-control" value="{{ $mustahiq->nama }}" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori" class="form-control" required>
                <option value="fakir" {{ $mustahiq->kategori=='fakir'?'selected':'' }}>Fakir</option>
                <option value="miskin" {{ $mustahiq->kategori=='miskin'?'selected':'' }}>Miskin</option>
                <option value="amil" {{ $mustahiq->kategori=='amil'?'selected':'' }}>Amil</option>
                <option value="mualaf" {{ $mustahiq->kategori=='mualaf'?'selected':'' }}>Mualaf</option>
                <option value="gharim" {{ $mustahiq->kategori=='gharim'?'selected':'' }}>Gharim</option>
                <option value="fi_sabilillah" {{ $mustahiq->kategori=='fi_sabilillah'?'selected':'' }}>Fi Sabilillah</option>
                <option value="ibnu_sabil" {{ $mustahiq->kategori=='ibnu_sabil'?'selected':'' }}>Ibnu Sabil</option>
            </select>
        </div>

        <div class="mb-3">
    <label class="form-label">Alamat</label>
    <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $mustahiq->alamat ?? '') }}</textarea>
    </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('admin.mustahiq.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
