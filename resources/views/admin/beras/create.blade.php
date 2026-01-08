@extends('admin.layouts.admin')

@section('content')
<div class="card-islami">
    <h2>Tambah Data Beras</h2>@if ($errors->any())
<div style="background: #ffdddd; padding:10px; margin-bottom:15px; border-left: 4px solid red;">
    <ul>
        @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
        @endforeach
    </ul>
</div>
@endif
    <form action="{{ route('beras.store') }}" method="POST">
        @csrf
        <label>Tanggal</label>
        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}">

        <label>Liter</label>
        <input type="number" step="0.01" name="liter" id="liter" oninput="updateKg()">

        <label>Kg (otomatis)</label>
        <input type="text" id="kg_display" readonly>

        <label>Keterangan</label>
        <input type="text" name="keterangan">

        <button type="submit">Simpan</button>
    </form>
</div>

<script>
function updateKg() {
    const liter = parseFloat(document.getElementById('liter').value) || 0;
    const kg = (liter * 0.75).toFixed(2);
    document.getElementById('kg_display').value = kg;
}
</script>
@endsection
