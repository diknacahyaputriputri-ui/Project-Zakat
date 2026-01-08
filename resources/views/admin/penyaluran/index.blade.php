@extends('layouts.admin.master')

@section('title','Data Penyaluran')

@section('content')
<style>
/* =========================
   CARD & BODY
========================= */
.card-islami, .card {
    background: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.1);
    margin-top: 20px;
    border-top: 4px solid #0f5132;
    transition: background 0.3s, border-color 0.3s;
}

/* =========================
   TABLE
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
    transition: background 0.3s, color 0.3s;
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
</style>

</script>

<div class="d-flex justify-content-between mb-3">
    <h4>Data Penyaluran</h4>
    <a href="{{ route('admin.penyaluran.create') }}" class="btn btn-success">Tambah Penyaluran</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover table-custom">
            <thead>
                <tr>
                    <th>Petugas</th>
                    <th>Wilayah</th>
                    <th>Jumlah Mustahiq</th>
                    <th>Zakat Fitrah</th>
                    <th>Zakat Maal</th>
                    <th>Infaq/Shodaqoh</th>
                    <th>Fidyah</th>
                    <th>Wakaf Tunai</th>
                    <th>Total</th>
                    <th>Tanggal Penyaluran</th>
                    <th>Keterangan</th>
                    <th width="150px">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($data as $p)
                <tr>
                    <td>{{ $p->nama_petugas }}</td>
                    <td>{{ $p->wilayah_penyaluran }}</td>
                    <td>{{ $p->jumlah_mustahiq }}</td>
                    <td>Rp {{ number_format($p->jumlah_zakat_fitrah ?? 0) }}</td>
                    <td>Rp {{ number_format($p->jumlah_zakat_maal ?? 0) }}</td>
                    <td>Rp {{ number_format($p->jumlah_infaq_shodaqoh ?? 0) }}</td>
                    <td>Rp {{ number_format($p->jumlah_fidyah ?? 0) }}</td>
                    <td>Rp {{ number_format($p->jumlah_wakaf_tunai ?? 0) }}</td>
                    <td>Rp {{ number_format($p->total ?? 0) }}</td>
                    <td>{{ $p->tanggal}}</td>
                    <td>{{ $p->keterangan ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.penyaluran.edit', $p->id) }}" class="btn btn-primary btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.penyaluran.destroy', $p->id) }}" class="d-inline">
                            @csrf 
                            @method('DELETE')
                            <button onclick="return confirm('Hapus data ini?')" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
    {{ $data->links() }}
</div>
@endsection
