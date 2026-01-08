@extends('user.layouts.landing')

@section('content')
<style>
    /* =========================
   HOME PAGE STYLE
========================= */

/* HERO */
.hero {
    background-image: url('../images/hero-mesjid.jpeg'); /* pastikan path benar */
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    color: white;
    text-align: center;
    padding: 150px 20px;
    position: relative;
    text-shadow: 2px 2px 6px rgba(0,0,0,0.6);
    border-radius: 12px;
    margin-bottom: 50px;
}

/* Overlay gelap agar teks terbaca */
.hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.4);
    z-index: 0;
}

.hero h1, .hero a {
    position: relative;
    z-index: 1; /* agar muncul di atas overlay */
}

.hero-title {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 20px;
}

.hero .btn {
    margin-top: 20px;
    padding: 10px 25px;
    font-weight: 600;
    border-radius: 6px;
    transition: 0.3s;
}

.hero .btn:hover {
    background: rgba(255,255,255,0.9);
    color: #0f5132;
}

/* =========================
   KARTU ZAKAT
========================= */
.zakat-card {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.1);
    padding: 20px;
    transition: transform 0.3s, box-shadow 0.3s;
    border-top: 4px solid #0f5132;
}

.zakat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}

.zakat-card .icon {
    font-size: 40px;
    margin-bottom: 15px;
}

/* Judul & deskripsi */
.zakat-card h5 {
    font-weight: 700;
    margin-bottom: 10px;
}

.zakat-card p {
    font-size: 14px;
    color: #6c757d;
}

/* =========================
   RESPONSIVE
========================= */
@media (max-width: 768px) {
    .hero {
        padding: 100px 15px;
    }

    .hero-title {
        font-size: 28px;
    }

    .zakat-card .icon {
        font-size: 35px;
    }
}

@media (max-width: 576px) {
    .hero {
        padding: 80px 10px;
    }

    .hero-title {
        font-size: 22px;
    }

    .zakat-card .icon {
        font-size: 30px;
    }

    .zakat-card p {
        font-size: 13px;
    }
}
</style>
{{-- HERO --}}
<div class="hero text-center">
    <h1 class="hero-title">Selamat Datang di Website Zakat Masjid Baiturrahman</h1>

    {{-- TOMBOL ADMIN --}}
    <a href="/admin/dashboard" class="btn btn-light mt-4 fw-semibold">
        Masuk Admin
    </a>
</div>
{{-- HERO SELESAI --}}

<div class="container py-5">

    {{-- SECTION KARTU --}}
    <div class="row g-4">

        <div class="col-md-3">
            <div class="card zakat-card h-100">
                <div class="card-body text-center">
                    <div class="icon mb-3">❤️</div>
                    <h5 class="fw-bold">Zakat</h5>
                    <p class="text-muted small">
                        Kewajiban bagi umat Islam untuk membersihkan harta.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card zakat-card h-100">
                <div class="card-body text-center">
                    <div class="icon mb-3">💰</div>
                    <h5 class="fw-bold">Infak</h5>
                    <p class="text-muted small">
                        Pengeluaran harta secara sukarela di jalan Allah.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card zakat-card h-100">
                <div class="card-body text-center">
                    <div class="icon mb-3">🤲</div>
                    <h5 class="fw-bold">Sedekah</h5>
                    <p class="text-muted small">
                        Pemberian ikhlas untuk membantu sesama.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card zakat-card h-100">
                <div class="card-body text-center">
                    <div class="icon mb-3">🍚</div>
                    <h5 class="fw-bold">Fidyah</h5>
                    <p class="text-muted small">
                        Pengganti ibadah puasa yang ditinggalkan.
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
