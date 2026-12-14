@extends('layouts.app')

@push('styles')
<style>
    .galeri-img {
         height: 260px; object-fit: cover;
         }

    @media (max-width: 575.98px) {
        .galeri-img {
            height: 200px;
             }
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <div class="text-center mb-4">
        <h2 class="fw-bold mb-1">Kegiatan Kami</h2>
        <p class="text-muted mb-0">Beberapa momen kegiatan belajar di NextGen Course.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card h-100">
                <img src="{{ asset('img/galeri1.jpg') }}" class="card-img-top galeri-img" alt="Suasana kelas pelatihan komputer">
                <div class="card-body">
                    <p class="card-text text-muted mb-0">Suasana kelas pelatihan komputer yang sangat kondusif.</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <img src="{{ asset('img/galeri2.png') }}" class="card-img-top galeri-img" alt="Poster workshop media kreatif dan digital">
                <div class="card-body">
                    <p class="card-text text-muted mb-0">Poster acara workshop media kreatif dan digital.</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <img src="{{ asset('img/galeri3.jpg') }}" class="card-img-top galeri-img" alt="Sesi latihan presentasi dengan Microsoft Office">
                <div class="card-body">
                    <p class="card-text text-muted mb-0">Sesi latihan presentasi menggunakan slide Microsoft Office.</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <img src="{{ asset('img/galeri4.jpg') }}" class="card-img-top galeri-img" alt="Peserta mempresentasikan strategi pemasaran digital">
                <div class="card-body">
                    <p class="card-text text-muted mb-0">Seseorang sedang mempresentasikan strategi pemasaran digital kepada rekan kerja.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<a href="http://wa.me/6287834989024?text=Halo,%20saya%20ingin%20mendaftar%20kursus." target="_blank" data-bs-toggle="modal" data-bs-target="#modalWA" class="btn btn-success rounded-circle bottom-0 end-0 m-4 d-flex justify-content-center align-items-center position-fixed" style="width: 50px; height: 50px; font-size: 23px; z-index: 1080;" title="Hubungi Kami">
    <i class="bi bi-whatsapp"></i>
</a>
@endsection
