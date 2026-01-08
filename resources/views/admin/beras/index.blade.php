@extends('admin.layouts.admin')

@section('content')
<div class="card-islami">

    <div class="d-flex justify-content-between">
        <h2>Data Beras</h2>
        <a href="{{ route('beras.create') }}" class="btn btn-islami">+ Tambah Data Beras</a>
    </div>

    <div class="table-responsive">
        <table id="datatable-beras" class="table-islami">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jumlah (Liter)</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($data as $b)
                <tr>
                    <td>{{ $b->tanggal }}</td>
                    <td>{{ $b->liter }}</td>
                    <td>{{ $b->keterangan }}</td>
                    <td>
                        <a href="{{ route('beras.edit', $b->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form method="POST" action="{{ route('beras.destroy', $b->id) }}" style="display:inline;">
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
