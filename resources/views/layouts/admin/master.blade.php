<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZIS Admin – @yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* ============================
           LIGHT THEME
        ============================= */
        :root {
            --bg: #f5f7fa;
            --text: #212529;
            --card-bg: #ffffff;
            --sidebar-bg: #ffffff;
            --primary: #198754;
            --border-color: rgba(0,0,0,0.1);
        }

        /* ============================
                DARK THEME
        ============================= */
        [data-theme="dark"] {
            --bg: #121417;
            --text: #f1f1f1;
            --card-bg: #1c1f24;
            --sidebar-bg: #181b20;
            --primary: #2dd4bf;
            --border-color: rgba(255,255,255,0.08);
        }

        body {
            background: var(--bg);
            color: var(--text);
            transition: 0.3s ease-in-out;
        }

        /* ============================
           SIDEBAR
        ============================= */
        .sidebar {
            width: 240px;
            height: 100vh;
            background: var(--sidebar-bg);
            padding: 20px;
            position: fixed;
            top: 0; left: 0;
            border-right: 1px solid var(--border-color);
            transition: 0.3s ease;
            z-index: 999;
        }

        .sidebar a {
            display: block;
            padding: 12px 14px;
            border-radius: 8px;
            color: var(--text);
            text-decoration: none;
            margin-bottom: 6px;
            font-weight: 500;
            transition: 0.2s;
            opacity: 0.85;
        }

        .sidebar a:hover {
            background: var(--primary);
            color: #000;
            opacity: 1;
            transform: translateX(4px);
        }

        .content {
            margin-left: 260px;
            padding: 25px;
            transition: 0.3s;
        }

        @media(max-width: 768px) {
            .sidebar {
                left: -260px;
            }
            .sidebar.active {
                left: 0;
            }
            .content {
                margin-left: 0;
            }

            nav.navbar {
                margin-left: 0 !important;
            }
        }

        /* ============================
           CARD
        ============================= */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.25);
        }

        /* TEKS CARD BISA TERLIHAT DI DARK MODE */
        [data-theme="dark"] .card * {
            color: #f1f1f1 !important;
        }

        [data-theme="dark"] .text-muted {
            color: #d0d0d0 !important;
        }

        /* ============================
        TABLE STYLES (LIGHT + DARK)
        ============================ */

        /* Base style (both light & dark) */
        .table-custom {
            width: 100%;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
            font-size: 0.95rem;
            line-height: 1.4;
            transition: 0.25s ease-in-out;
        }

        .table-custom thead th {
            padding: 12px 14px;
            font-weight: 600;
            text-transform: none;
        }

        .table-custom td {
            padding: 10px 14px;
            vertical-align: middle;
        }

        .table-custom tbody tr {
            transition: background-color 0.18s ease, transform 0.18s ease;
        }
        .table-custom tbody tr:hover {
            transform: translateY(-1px);
        }

        /* Rounded wrapper for responsive table */
        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        /* =============== DARK MODE =============== */
        [data-theme="dark"] .table-custom {
            background: #1c1f24;
            color: #f1f1f1;
            border: 1px solid rgba(255,255,255,0.08);
        }

        [data-theme="dark"] .table-custom thead th {
            background: #2a2d33;
            color: #ffffff;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        [data-theme="dark"] .table-custom tbody td {
            background: #2a2d33;
            color: #ffffff;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        [data-theme="dark"] .table-custom tbody tr {
            background: #1c1f24;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        [data-theme="dark"] .table-custom tbody tr:nth-child(even) {
            background: #181b20;
        }

        [data-theme="dark"] .table-custom tbody tr:hover {
            background: #2f333b;
        }

        /* Pagination dark */
        [data-theme="dark"] .pagination li a,
        [data-theme="dark"] .pagination li span {
            color: #f1f1f1;
            background: #1c1f24;
            border: 1px solid rgba(255,255,255,0.08);
        }

        [data-theme="dark"] .pagination li.active span,
        [data-theme="dark"] .pagination li.active a {
            background: var(--primary);
            border-color: var(--primary);
            color: #000;
        }

        /* Search box + length select dark */
        [data-theme="dark"] .dataTables_filter input,
        [data-theme="dark"] .dataTables_length select {
            background-color: #181b20;
            color: #fff;
            border: 1px solid rgba(255,255,255,0.2);
        }

        /* Buttons in table dark mode */
        [data-theme="dark"] .table-custom .btn {
            border-color: rgba(255,255,255,0.1);
            color: #f1f1f1;
        }
        [data-theme="dark"] .table-custom .btn:hover {
            background: var(--primary);
            color: #000;
        }

        /* ============================
           NAVBAR
        ============================= */
        nav.navbar {
            background: var(--sidebar-bg) !important;
            border-bottom: 1px solid var(--border-color);
            margin-left: 240px;
            transition: 0.3s;
        }

        /* TOGGLE */
        .btn-toggle {
            cursor: pointer;
        }
        /* ============================
        INPUT FORM FIX FOR DARK MODE
        ============================ */

        [data-theme="dark"] input.form-control,
        [data-theme="dark"] textarea.form-control,
        [data-theme="dark"] select.form-control {
            background-color: #181b20 !important;
            color: #f1f1f1 !important;
            border: 1px solid rgba(255,255,255,0.25) !important;
        }

        /* Placeholder fix */
        [data-theme="dark"] input.form-control::placeholder,
        [data-theme="dark"] textarea.form-control::placeholder, {
            color: rgba(255,255,255,0.5) !important;
        }

        /* On focus */
        [data-theme="dark"] input.form-control:focus,
        [data-theme="dark"] textarea.form-control:focus,
        [data-theme="dark"] select.form-control:focus {
            background-color: #1f2228 !important;
            color: #ffffff !important;
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 2px rgba(45, 212, 191, 0.4) !important; /* warna fokus */
        }

        /* Label fix */
        [data-theme="dark"] label {
            color: #f1f1f1 !important;
        }

        /* Form group fix */
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            transition: .2s ease;
        }
        
        [data-theme="dark"] select option {
            background-color: #1c1f24 !important;
            color: #f1f1f1 !important;
        }

        [data-theme="dark"] select option:hover,
        [data-theme="dark"] select option:focus,
        [data-theme="dark"] select option:checked {
            background-color: #3a3a3a !important;
            color: #fff;
        }

        /* =========================
        DARK MODE (data-theme="dark")
        ========================= */
        [data-theme="dark"] .modal-content {
            background-color: #1f1f1f !important;
            color: #f1f1f1 !important;
            border: 1px solid #333;
            border-radius: 10px;
        }

        [data-theme="dark"] .modal-header,
        [data-theme="dark"] .modal-footer {
            border-color: #333 !important;
        }

        [data-theme="dark"] .modal-title {
            color: #ffffff !important;
        }

        [data-theme="dark"] .btn-close {
            filter: invert(1) brightness(150%);
        }

        /* Input */
        [data-theme="dark"] .form-control {
            background-color: #2a2a2a !important;
            border: 1px solid #444 !important;
            color: #f1f1f1 !important;
        }

        [data-theme="dark"] .form-control::placeholder {
            color: #bbbbbb;
        }

        /* File selector */
        [data-theme="dark"] .form-control::file-selector-button {
            background-color: #323232 !important;
            border: 1px solid #555 !important;
            color: #fff !important;
        }

        /* Label */
        [data-theme="dark"] .form-label {
            color: #e0e0e0 !important;
        }

        /* Button */
        [data-theme="dark"] .btn-primary {
            background-color: #375a7f !important;
            border-color: #2f4d6b !important;
        }

        [data-theme="dark"] .btn-primary:hover {
            background-color: #2c4565 !important;
        }

        /* Select + Option — sesuai format contoh kamu */
        [data-theme="dark"] select,
        [data-theme="dark"] select option {
            background-color: #1c1f24 !important;
            color: #f1f1f1 !important;
        }

/* ====== LIGHT MODE MODAL ====== */
.modal-content {
    background-color: #ffffff;
    color: #1a1a1a;
    border-radius: 10px;
    border: 1px solid #ddd;
}

/* Header & Footer */
.modal-header,
.modal-footer {
    border-color: #e5e5e5;
}

/* Title modal */
.modal-title {
    font-weight: 600;
    color: #222;
}

/* Close button */
.btn-close {
    filter: none;
}

/* ====== INPUT FILE ====== */
.form-control {
    background-color: #ffffff;
    border: 1px solid #cccccc;
    color: #333;
}

.form-control:focus {
    background-color: #ffffff;
    border-color: #1976d2;
    box-shadow: 0 0 0 0.2rem rgba(25, 118, 210, 0.25);
}

/* File selector button */
.form-control::file-selector-button {
    background-color: #f4f4f4;
    color: #333;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.form-control::file-selector-button:hover {
    background-color: #e9e9e9;
}

/* Label */
.form-label {
    color: #333;
    font-weight: 500;
}

/* ====== PRIMARY BUTTON ====== */
.btn-primary {
    background-color: #0d6efd;
    border-color: #0d6efd;
    color: white;
    font-weight: 500;
}

.btn-primary:hover {
    background-color: #0b5ed7;
    border-color: #0a58ca;
}

/* ====== BACKDROP ====== */
.modal-backdrop.show {
    opacity: 0.4; /* default 0.5, dibuat lebih halus */
}

    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <h5 class="fw-bold mb-4">Admin ZIS</h5>

    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.muzaki.index') }}">Muzaki</a>
    <a href="{{ route('admin.mustahiq.index') }}">Mustahiq</a>
    <a href="{{ route('admin.penyaluran.index') }}">Penyaluran</a>
    <a href="{{ route('admin.pengeluaran.index') }}">Pengeluaran</a>

    <hr>

    <a href="#" class="btn-toggle" onclick="toggleTheme()">Dark Mode</a>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-light shadow-sm px-3">
    <span class="btn btn-outline-success d-md-none" onclick="toggleSidebar()">Menu</span>
</nav>

<!-- CONTENT -->
<div class="content" id="content">
    @yield('content')
</div>

<script>
    function toggleSidebar() {
        document.getElementById("sidebar").classList.toggle("active");
    }

    function toggleTheme() {
        let html = document.documentElement;
        let theme = html.getAttribute("data-theme");

        if (theme === "light") {
            html.setAttribute("data-theme", "dark");
            localStorage.setItem("theme", "dark");
        } else {
            html.setAttribute("data-theme", "light");
            localStorage.setItem("theme", "light");
        }
    }

    // Load theme from localStorage
    if (localStorage.getItem("theme")) {
        document.documentElement.setAttribute("data-theme", localStorage.getItem("theme"));
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
