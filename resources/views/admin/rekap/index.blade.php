@extends('admin.layouts.admin')

@section('content')
<div class="card-islami">

    <div class="d-flex justify-content-between">
        <h2>Data Rekap</h2>
        <a href="{{ route('rekap.create') }}" class="btn btn-islami">+ Tambah Rekap</a>
    </div>

    <div class="table-responsive">
        <table id="datatable-rekap" class="table-islami">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Total Muzaki</th>
                    <th>Total Zakat Uang</th>
                    <th>Total Beras (Liter)</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($data as $r)
                <tr>
                    <td>{{ $r->tanggal }}</td>
                    <td>{{ $r->total_muzaki }}</td>
                    <td>{{ $r->total_zakat_uang }}</td>
                    <td>{{ $r->total_beras_liter }}</td>
                    <td>{{ $r->keterangan }}</td>
                    <td>
                        <a href="{{ route('rekap.edit', $r->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form method="POST" action="{{ route('rekap.destroy', $r->id) }}" style="display:inline;">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection
