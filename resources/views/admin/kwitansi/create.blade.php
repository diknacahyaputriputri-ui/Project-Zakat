@extends('layouts.admin.master')

@section('title','Buat Kwitansi')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Buat Kwitansi untuk: {{ $muzaki->nama }}</h4>
    <a href="{{ route('admin.muzaki.show', $muzaki->id) }}" class="btn btn-secondary btn-sm">Kembali</a>
</div>

@if($errors->any())
<div class="alert alert-danger">
    <ul>@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
</div>
@endif

<div class="card p-3">
    <form action="{{ route('admin.kwitansi.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="muzaki_id" value="{{ $muzaki->id }}">

        <div class="mb-3">
            <label class="form-label">Jumlah Pembayaran (Rp)</label>
            <input type="number" name="jumlah_pembayaran" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">File Kwitansi (opsional)</label>
            <input type="file" name="kwitansi_file" class="form-control" accept="image/*,application/pdf">
        </div>

        <button class="btn btn-success">Generate Kwitansi</button>
    </form>
</div>
@endsection
