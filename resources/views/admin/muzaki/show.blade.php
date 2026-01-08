<h5 class="mt-4">Kwitansi</h5>
<table class="table table-hover table-custom">
<thead>
<tr><th>No Kwitansi</th><th>Jumlah</th><th>Tanggal</th><th>File</th></tr>
</thead>
<tbody>
@foreach($muzaki->kwitansi as $k)
<tr>
    <td>{{ $k->kwitansi_no }}</td>
    <td>Rp {{ number_format($k->jumlah_pembayaran) }}</td>
    <td>{{ $k->tanggal ? $k->tanggal->format('Y-m-d') : $k->created_at->format('Y-m-d') }}</td>
    <td>
        @if($k->kwitansi_file)
            <a href="{{ asset('storage/'.$k->kwitansi_file) }}" target="_blank">Lihat</a>
        @else
            -
        @endif
    </td>
</tr>
@endforeach
</tbody>
</table>

<a href="{{ route('admin.kwitansi.create', $muzaki->id) }}" class="btn btn-success btn-sm">Buat Kwitansi Baru</a>

<form action="{{ route('admin.scans.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="muzaki_id" value="{{ $muzaki->id }}">
    <div class="mb-3">
        <label>Upload Scan (KTP/KK/Doc)</label>
        <input type="file" name="scan" class="form-control" accept="image/*" required>
    </div>
    <button class="btn btn-primary btn-sm">Upload & OCR</button>
</form>
