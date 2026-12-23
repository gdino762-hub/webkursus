@extends('layouts.app')

@push('styles')
    <style>
    .nav-nextgen {
            background-color: #a86506;
        }

        .site-footer {
            background-color: #111827;
        }

        .hero-nextgen {
            position: relative;
            background-image: url('{{ asset('img/background.jpeg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: #fff;
        }

        .hero-nextgen::before {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0,0,0,0.75), rgba(0,0,0,0.55));
            content: '';
            z-index: 0;
        }

    .hero-nextgen > .container {
            position: relative;
            z-index: 1;
        }

        .hero-nextgen .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 1rem;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            font-size: 0.85rem;
            letter-spacing: 0.04em;
            backdrop-filter: blur(4px);
        }

        .hero-nextgen .hero-title {
            font-size: clamp(2.5rem, 6vw, 4rem);
            line-height: 1.15;
            letter-spacing: -0.01em;
            font-weight: 700;
        }

        .hero-nextgen .hero-accent {
            color: #ffdb58;
        }

    .hero-nextgen .hero-logo {
            max-height: 400px;
            filter: drop-shadow(0 24px 40px rgba(0, 0, 0, 0.45));
        }

        .hero-nextgen .hero-stat {
            padding-left: 1rem;
            border-left: 2px solid rgba(255, 255, 255, 0.25);
        }

        .hero-nextgen .hero-stat strong {
            display: block;
            color: #ffc861;
            font-size: 1.5rem;
            line-height: 1.1;
        }

        .hero-nextgen .hero-stat span {
            color: rgba(255, 255, 255, 0.72);
            font-size: 0.82rem;
        }

        .btn-hero-primary {
            border: 0;
            background-color: #0d6efd;
            color: #fff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
            transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-hero-primary:hover,
        .btn-hero-primary:focus-visible {
            background-color: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(13, 110, 253, 0.4);
        }

        .profile-section {
            background: #f8fafc;
        }

    .section-kicker {
            color: #a86506;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
    }

        .section-lead {
            max-width: 640px;
        }

        .vision-card,
        .info-card {
            border: 0;
            border-radius: 1rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .vision-card:hover,
        .info-card:hover {
            transform: translateY(-4px);
        }

        .vision-card {
            box-shadow: 0 14px 34px rgba(15, 23, 42, 0.08);
        }

        .vision-card:hover {
            box-shadow: 0 20px 44px rgba(15, 23, 42, 0.14);
        }

    .feature-icon {
         display: inline-flex;
        width: 52px;
        height: 52px;
        align-items: center;
        justify-content: center;
        border-radius: 0.9rem;
    }

        .info-card {
            background: #fff;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
        }

        .info-card:hover {
            box-shadow: 0 16px 34px rgba(15, 23, 42, 0.12);
        }

        .info-icon {
            display: inline-flex;
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #fff3e0;
            color: #a86506;
        }

        .wa-float {
            position: fixed;
            right: 1.5rem;
            bottom: 1.5rem;
            z-index: 1080;
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: #25d366;
            color: #fff;
            transition: transform 0.2s ease;
        }

        .wa-float:hover{
            color: #fff;
            transform: translateY(-3px) scale(1.05);
        }

        .icon-glyph {
            line-height: 1;
        }

        .hero-badge .icon-glyph {
            font-size: 1rem;
        }

        .btn-hero-primary .icon-glyph {
            font-size: 1.15rem;
        }

        .feature-icon .icon-glyph {
            font-size: 1.5rem;
        }

        .info-icon .icon-glyph {
            font-size: 1.15rem;
        }

        .wa-label {
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.02em;
        }
    </style>
@endpush

@section('content')
    <section class="hero-nextgen">
        <div class="container py-5">
            <div class="row align-items-center g-5 py-lg-4">
                <div class="col-lg-7">
                    <span class="hero-badge mb-4">
                        <span class="icon-glyph" aria-hidden="true">✦</span>
                        Pelatihan skill terbaik
                    </span>
                    <h1 class="hero-title fw-bold mb-3">Selamat Datang di <span class="hero-accent">NextGen Course</span></h1>
                    <p class="lead mb-4" style="color: rgba(255,255,255,.8);">Tersedia berbagai macam pelatihan. Coba sekarang!</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('kursus') }}" class="btn btn-hero-primary btn-lg rounded-pill px-4 d-inline-flex align-items-center gap-2">
                            Selengkapnya
                            <span class="icon-glyph" aria-hidden="true">→</span>
                        </a>
                        <a href="#" class="btn btn-outline-light btn-lg rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalWA">Hubungi Kami</a>
                    </div>
                    <div class="d-flex flex-wrap gap-4 mt-5 pt-2">
                        <div class="hero-stat">
                            <strong>6+</strong>
                            <span>Pilihan Kursus</span>
                        </div>
                        <div class="hero-stat">
                            <strong>{{ $visitorCount ?? 0 }}</strong>
                            <span>Pengunjung</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <img src="{{ asset('img/logo1.png') }}" alt="Logo NextGen Course" class="img-fluid hero-logo">
                </div>
            </div>
        </div>
    </section>

    <section class="profile-section py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="section-kicker">Tentang Kami</span>
                <h2 class="fw-bold mt-2 mb-3">Profile Kami</h2>
                <p class="text-muted section-lead mx-auto mb-0">Tempat pelatihan skill terbaik menurut para Ahli. Berisi orang-orang berkualitas dan kreatif.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card vision-card h-100">
                        <div class="card-body p-4 p-lg-5">
                            <div class="feature-icon bg-warning bg-opacity-10 text-warning mb-4">
                                <span class="icon-glyph" aria-hidden="true">✦</span>
                            </div>
                            <h4 class="fw-bold mb-3">Visi</h4>
                            <p class="text-muted mb-0">Menjadi pusat pelatihan yang berkualitas yang berisi orang bertalenta.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card vision-card h-100">
                        <div class="card-body p-4 p-lg-5">
                            <div class="feature-icon bg-primary bg-opacity-10 text-primary mb-4">
                                <span class="icon-glyph" aria-hidden="true">◎</span>
                            </div>
                            <h4 class="fw-bold mb-3">Misi</h4>
                            <p class="text-muted mb-0">Menciptakan lulusan profesional siap menghadapi masa depan.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    <div class="card info-card h-100">
                        <div class="card-body d-flex align-items-center gap-3 p-4">
                            <span class="info-icon">
                                <span class="icon-glyph" aria-hidden="true">⌖</span>
                            </span>
                            <div>
                                <div class="text-muted small">Alamat Kursus</div>
                                <div class="fw-semibold">Jl. Ambarawa</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card info-card h-100">
                        <div class="card-body d-flex align-items-center gap-3 p-4">
                            <span class="info-icon">
                                <span class="icon-glyph" aria-hidden="true">◷</span>
                            </span>
                            <div>
                                <div class="text-muted small">Jam Buka</div>
                                <div class="fw-semibold">18.00 - 00.00</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <a href="http://wa.me/6287834989024?text=Halo,%20saya%20ingin%20mendaftar%20kursus." target="_blank" data-bs-toggle="modal" data-bs-target="#modalWA" class="btn btn-success rounded-circle bottom-0 end-0 m-4 d-flex justify-content-center align-items-center position-fixed" style="width: 50px; height: 50px; font-size: 23px; z-index: 1080;" title="Hubungi Kami">
    <i class="bi bi-whatsapp"></i>
</a>
@endsection
