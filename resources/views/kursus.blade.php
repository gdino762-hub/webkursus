@extends('layouts.app')


@push('styles')
<style>
    .kursus-page {
        color: #1f2937;
    }

    .kursus-header h1 {
        font-size: 2rem;
        font-weight: 700;
        letter-spacing: -0.02em;
    }

    .kursus-header p {
        color: #6b7280;
        max-width: 640px;
        margin: 0 auto;
    }

    .course-card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        transition: box-shadow 0.2s ease, transform 0.2s ease;
    }

    .course-card:hover {
        box-shadow: 0 8px 24px rgba(17, 24, 39, 0.08);
        transform: translateY(-2px);
    }

    .course-card .card-img-top {
        height: 220px;
        object-fit: cover;
    }

    .course-card .card-body {
        padding: 1.25rem;
    }

    .course-card .card-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #111827;
    }

    .course-card .card-text {
        color: #6b7280;
        font-size: 0.95rem;
        margin-bottom: 1rem;
    }

    .course-price {
        font-size: 1rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 1rem;
    }

    .btn-course {
        background-color: #b45309;
        border: 1px solid #b45309;
        color: #fff;
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 8px;
    }

    .btn-course:hover,
    .btn-course:focus {
        background-color: #92400e;
        border-color: #92400e;
        color: #fff;
    }

    .wa-float {
        width: 52px;
        height: 52px;
        font-size: 20px;
        z-index: 1080;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
</style>
@endpush

@section('content')
<div class="container py-5 kursus-page">
    <div class="kursus-header text-center mb-5">
        <h1 class="mb-2">Pilihan Kursus</h1>
        <p>Temukan program belajar yang sesuai dengan kebutuhan dan tujuan karier Anda.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="card course-card h-100">
                <img src="{{ asset('img/sedia.jpg') }}" class="card-img-top" alt="Kursus Web Programming">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Web Programming</h5>
                    <p class="card-text">Pelajari dasar-dasar pembuatan website dari nol hingga siap membangun halaman web sendiri.</p>
                    <p class="course-price mt-auto">Rp 1.500.000</p>
                    <button type="button" class="btn btn-course align-self-start" data-bs-toggle="modal" data-bs-target="#modalWA">Daftar Sekarang</button>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card course-card h-100">
                <img src="{{ asset('img/desain.jpg') }}" class="card-img-top" alt="Kursus Desain Grafis">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Desain Grafis</h5>
                    <p class="card-text">Kuasai teknik dasar desain visual untuk membuat materi promosi dan konten digital yang menarik.</p>
                    <p class="course-price mt-auto">Rp 500.000</p>
                    <button type="button" class="btn btn-course align-self-start" data-bs-toggle="modal" data-bs-target="#modalWA">Daftar Sekarang</button>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card course-card h-100">
                <img src="{{ asset('img/office.jpg') }}" class="card-img-top" alt="Kursus Microsoft Office">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Microsoft Office</h5>
                    <p class="card-text">Tingkatkan keterampilan mengolah dokumen, data, dan presentasi untuk kebutuhan kerja sehari-hari.</p>
                    <p class="course-price mt-auto">Rp 700.000</p>
                    <button type="button" class="btn btn-course align-self-start" data-bs-toggle="modal" data-bs-target="#modalWA">Daftar Sekarang</button>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card course-card h-100">
                <img src="{{ asset('img/digital.jpg') }}" class="card-img-top" alt="Kursus Digital Marketing">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Digital Marketing</h5>
                    <p class="card-text">Pelajari strategi pemasaran digital untuk membantu mempromosikan produk dan mengembangkan bisnis.</p>
                    <p class="course-price mt-auto">Rp 580.000</p>
                    <button type="button" class="btn btn-course align-self-start" data-bs-toggle="modal" data-bs-target="#modalWA">Daftar Sekarang</button>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card course-card h-100">
                <img src="{{ asset('img/admin.jpg') }}" class="card-img-top" alt="Kursus Administrasi Perkantoran">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Administrasi Perkantoran</h5>
                    <p class="card-text">Bangun keterampilan administrasi dan pengelolaan dokumen secara rapi, terstruktur, dan profesional.</p>
                    <p class="course-price mt-auto">Rp 600.000</p>
                    <button type="button" class="btn btn-course align-self-start" data-bs-toggle="modal" data-bs-target="#modalWA">Daftar Sekarang</button>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card course-card h-100">
                <img src="{{ asset('img/pyt.jpg') }}" class="card-img-top" alt="Kursus Pemrograman Python">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Pemrograman Python</h5>
                    <p class="card-text">Mulai belajar Python dari dasar dengan materi bertahap yang didampingi oleh mentor berpengalaman.</p>
                    <p class="course-price mt-auto">Rp 899.000</p>
                    <button type="button" class="btn btn-course align-self-start" data-bs-toggle="modal" data-bs-target="#modalWA">Daftar Sekarang</button>
                </div>
            </div>
        </div>
    </div>
</div>

<a href="http://wa.me/6287834989024?text=Halo,%20saya%20ingin%20mendaftar%20kursus." target="_blank" data-bs-toggle="modal" data-bs-target="#modalWA" class="btn btn-success rounded-circle bottom-0 end-0 m-4 d-flex justify-content-center align-items-center position-fixed" style="width: 50px; height: 50px; font-size: 23px; z-index: 1080;" title="Hubungi Kami">
    <i class="bi bi-whatsapp"></i>
</a>
@endsection
