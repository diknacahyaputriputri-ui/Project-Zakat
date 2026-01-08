@extends('layouts.admin.master')

@section('title', 'Dashboard')

@section('content')
<h3 class="fw-bold mb-3">Dashboard</h3>
<p class="text-muted">Ringkasan transaksi ZIS terbaru.</p>

<!-- Total Keseluruhan -->
<div class="row g-3 mb-4">

    <div class="col-6 col-md-4 col-lg-3">
        <div class="card shadow-sm p-3">
            <p class="text-muted">Total Mustahiq</p>
            <h2 class="fw-bold">{{ $total_mustahiq }}</h2>
        </div>
    </div>

    <div class="col-6 col-md-4 col-lg-3">
        <div class="card shadow-sm p-3">
            <p class="text-muted">Total Zakat Fitrah</p>
            <h2 class="fw-bold">Rp {{ number_format($total_zakat_fitrah) }}</h2>
        </div>
    </div>

    <div class="col-6 col-md-4 col-lg-3">
        <div class="card shadow-sm p-3">
            <p class="text-muted">Total Zakat Maal</p>
            <h2 class="fw-bold">Rp {{ number_format($total_zakat_maal) }}</h2>
        </div>
    </div>

    <div class="col-6 col-md-4 col-lg-3">
        <div class="card shadow-sm p-3">
            <p class="text-muted">Total Infaq/Shodaqoh</p>
            <h2 class="fw-bold">Rp {{ number_format($total_infaq_shodaqoh) }}</h2>
        </div>
    </div>

    <div class="col-6 col-md-4 col-lg-3">
        <div class="card shadow-sm p-3">
            <p class="text-muted">Total Fidyah</p>
            <h2 class="fw-bold">Rp {{ number_format($total_fidyah) }}</h2>
        </div>
    </div>

    <div class="col-6 col-md-4 col-lg-3">
        <div class="card shadow-sm p-3">
            <p class="text-muted">Total Wakaf Tunai</p>
            <h2 class="fw-bold">Rp {{ number_format($total_wakaf_tunai) }}</h2>
        </div>
    </div>

    <div class="col-6 col-md-4 col-lg-3">
        <div class="card shadow-sm p-3">
            <p class="text-muted">Total Keseluruhan</p>
            <h2 class="fw-bold">Rp {{ number_format($total_uang) }}</h2>
        </div>
    </div>
</div>

<a href="{{ route('admin.export.all') }}"
   class="btn btn-success mb-3">
   <i class="bi bi-file-earmark-excel"></i> Export Semua Data
</a>

<!-- Rekap Harian -->
<div class="card p-3 shadow-sm">
    <h5 class="fw-bold mb-3">Rekap Harian Penyaluran</h5>
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-custom">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Mustahiq</th>
                    <th>Zakat Fitrah</th>
                    <th>Zakat Maal</th>
                    <th>Infaq/Shodaqoh</th>
                    <th>Fidyah</th>
                    <th>Wakaf Tunai</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rekap_harian as $r)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($r->tanggal)->format('d M Y') }}</td>
                    <td>{{ $r->total_mustahiq }}</td>
                    <td>Rp {{ number_format($r->total_zakat_fitrah) }}</td>
                    <td>Rp {{ number_format($r->total_zakat_maal) }}</td>
                    <td>Rp {{ number_format($r->total_infaq_shodaqoh) }}</td>
                    <td>Rp {{ number_format($r->total_fidyah) }}</td>
                    <td>Rp {{ number_format($r->total_wakaf_tunai) }}</td>
                    <td>Rp {{ number_format($r->total_uang) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
