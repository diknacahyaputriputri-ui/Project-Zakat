<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1", charset="UTF-8">
    <title>Aplikasi Zakat Masjid</title>
    <link rel="stylesheet" href="/css/theme.css">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
        <!-- DataTables CSS -->
    <link rel="stylesheet" 
    href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" 
    href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

</head>
<body>

<nav class="navbar navbar-expand-lg" style="background:#0f5132;">
    <div class="container-fluid">

        <a class="navbar-brand text-white fw-bold" href="/">
            🕌 Website Zakat Masjid Biturrahman 
        </a>

        <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a href="/" class="nav-link text-white">Dashboard</a></li>
                <li class="nav-item"><a href="/muzaki" class="nav-link text-white">Muzaki</a></li>
                <li class="nav-item"><a href="/mustahiq" class="nav-link text-white">Mustahiq</a></li>
                <li class="nav-item"><a href="/rekap" class="nav-link text-white">Rekap</a></li>
                <li class="nav-item"><a href="/penyaluran" class="nav-link text-white">Penyaluran</a></li>
                <li class="nav-item"><a href="/pengeluaran" class="nav-link text-white">Pengeluaran</a></li>
                <li class="nav-item"><a href="/beras" class="nav-link text-white">Beras</a></li>
            </ul>
        </div>

    </div>
</nav>

<div class="container mt-4">

    {{-- Pesan Success --}}
    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan Error --}}
    @if ($errors->any())
        <div class="alert-danger">
            <ul>
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    if ($('#datatable-muzaki').length) {
        $('#datatable-muzaki').DataTable({
            "pageLength": 10
        });
    }
});
</script>

<script 
src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js">
</script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
