@extends('layouts.admin.master')

@section('title','Data Muzaki')

@section('content')
<style>
/* =========================
   CARD MUZAKI
========================= */
.card-islami, .card {
    background: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.1);
    margin-top: 20px;
    border-top: 4px solid #0f5132;
    transition: background 0.3s, border-color 0.3s, color 0.3s;
}

/* =========================
   TABLE MUZAKI
========================= */
.table-islami, .table-custom {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.table-islami th, .table-custom th {
    background: #0f5132;
    color: #fff;
    padding: 10px;
    text-align: left;
    white-space: nowrap !important;
}

.table-islami td, .table-custom td {
    background: #ffffff;
    padding: 10px;
    border-bottom: 1px solid #ddd;
    white-space: nowrap !important;
    transition: background 0.3s, color 0.3s;
}

.table-islami tr:hover td, .table-custom tr:hover td {
    background: #e9f7ef;
}

.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* =========================
   BUTTONS
========================= */
.btn-islami, .btn-success {
    background: #198754;
    color: #fff;
    padding: 8px 14px;
    border-radius: 6px;
    text-decoration: none;
    border: none;
    margin-top: 10px;
    display: inline-block;
    font-size: 14px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-islami:hover, .btn-success:hover {
    background: #157347;
}

.btn-primary {
    background: #0d6efd;
    color: #fff;
}

.btn-primary:hover {
    background: #0a58ca;
}

.btn-danger {
    background: #dc3545;
    color: #fff;
}

.btn-danger:hover {
    background: #b02a37;
}

.btn-sm {
    padding: 4px 8px;
    font-size: 13px;
    margin-bottom: 3px;
}

/* =========================
   FORMS
========================= */
input, select, textarea {
    width: 100%;
    padding: 9px 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    margin-bottom: 15px;
    font-size: 16px;
    transition: background 0.3s, color 0.3s, border 0.3s;
}

label {
    font-weight: 600;
    margin-bottom: 5px;
    display: block;
}

/* =========================
   ALERTS
========================= */
.alert-success {
    background: #d1e7dd;
    padding: 12px;
    border-left: 5px solid #0f5132;
    margin-bottom: 20px;
}

.alert-danger {
    background: #f8d7da;
    padding: 12px;
    border-left: 5px solid #b02a37;
    margin-bottom: 20px;
}

/* =========================
   PAGINATION
========================= */
.pagination {
    font-size: 12px;
}

.pagination .page-item .page-link {
    padding: 4px 8px;
    border-radius: 4px;
    transition: background 0.3s, color 0.3s;
}

.pagination .page-item.active .page-link {
    background-color: #198754;
    border-color: #198754;
    color: #fff;
}

/* =========================
   RESPONSIVE
========================= */
@media (max-width: 576px) {
    h1, h2, h3, h4 {
        font-size: 18px !important;
    }

    .table-islami th, .table-islami td,
    .table-custom th, .table-custom td {
        padding: 6px;
        font-size: 13px;
    }

    .btn-islami, .btn-primary, .btn-danger, .btn-success {
        font-size: 12px;
        padding: 6px 10px;
    }

    body {
        padding: 5px;
    }
}

/* =========================
   ALIGN TEXT RIGHT FOR CURRENCY
========================= */
.table-islami td.text-right, .table-custom td.text-right {
    text-align: right;
}

/* =========================
   DARK MODE
========================= */
body.dark-mode {
    background: #1e1e1e;
    color: #e0e0e0;
}

body.dark-mode .card-islami, body.dark-mode .card {
    background: #2c2c2c;
    border-top-color: #198754;
}

body.dark-mode .table-islami td,
body.dark-mode .table-custom td {
    background: #2c2c2c;
    color: #e0e0e0;
    border-bottom: 1px solid #444;
}

body.dark-mode .table-islami th,
body.dark-mode .table-custom th {
    background: #198754;
    color: #fff;
}

body.dark-mode .table-islami tr:hover td,
body.dark-mode .table-custom tr:hover td {
    background: #155724;
}

body.dark-mode .btn-islami, 
body.dark-mode .btn-success {
    background: #28a745;
    color: #fff;
}

body.dark-mode .btn-islami:hover, 
body.dark-mode .btn-success:hover {
    background: #218838;
}

body.dark-mode .btn-primary {
    background: #0b5ed7;
}

body.dark-mode .btn-primary:hover {
    background: #084298;
}

body.dark-mode .btn-danger {
    background: #c82333;
}

body.dark-mode .btn-danger:hover {
    background: #a71d2a;
}

body.dark-mode input, body.dark-mode select, body.dark-mode textarea {
    background: #3a3a3a;
    color: #e0e0e0;
    border: 1px solid #555;
}

body.dark-mode .alert-success {
    background: #155724;
    color: #e0e0e0;
    border-left-color: #28a745;
}

body.dark-mode .alert-danger {
    background: #a71d2a;
    color: #fff;
    border-left-color: #dc3545;
}

body.dark-mode .pagination .page-item.active .page-link {
    background-color: #28a745;
    border-color: #28a745;
}
</style>

<div class="d-flex justify-content-between mb-3">
    <h4>Data Muzaki</h4>

    <div>
        <!-- Tombol SCAN OCR -->
        <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#scanGlobalModal">
            Scan OCR
        </button>

        <!-- Tombol Create Muzaki -->
        <a href="{{ route('admin.muzaki.create') }}" class="btn btn-success">Tambah Muzaki</a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover table-custom">
            <thead>
                <tr>
                    <th>Kwitansi</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Jenis Zakat</th>
                    <th>Uang</th>
                    <th>Beras (L)</th>
                    <th>Tanggal</th>
                    <th width="150px">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($muzakis as $m)
                <tr>
                    <td>
                        @if($m->latestKwitansi)
                            <strong>{{ $m->latestKwitansi->kwitansi_no }}</strong>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $m->nik ?? '-' }}</td>
                    <td>{{ $m->nama }}</td>
                    <td>{{ ucfirst($m->jenis_zakat) }}</td>
                    <td>Rp {{ $m->jumlah_uang ? number_format($m->jumlah_uang, 0, ',', '.') : '-' }}</td>
                    <td>{{ $m->jumlah_beras_liter }}</td>
                    <td>{{ $m->tanggal }}</td>
                    <td>
                        <a href="{{ route('admin.muzaki.edit', $m->id) }}" class="btn btn-primary btn-sm">Edit</a>

                        <form class="d-inline" method="POST"
                            action="{{ route('admin.muzaki.destroy', $m->id) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

    {{ $muzakis->links() }}
</div>
<!-- Modal Scan OCR -->
<div class="modal fade" id="scanGlobalModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.muzaki.scan.createNew') }}" 
              method="POST" enctype="multipart/form-data">
            @csrf

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Scan OCR - Input Muzaki Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Upload Dokumen</label>
                        <input type="file" name="scan" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Proses OCR</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection
