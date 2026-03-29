@extends('layouts.main')

@section('title', $title)

@section('content')
<div class="container py-5 my-5">
    <div class="row align-items-center gy-5">
        <div class="col-lg-6" data-aos="fade-right">
            <h1 class="display-4 fw-bolder mb-4 text-success">{{ $title }}</h1>
            <p class="lead text-secondary mb-4">
                Dinas Pertanian Provinsi Jawa Barat berdedikasi untuk memajukan sektor pertanian modern, meningkatkan produksi pangan secara berkelanjutan, dan mensejahterakan para petani di 27 Kabupaten/Kota.
            </p>
            <h4 class="fw-bold mb-3">Misi Kami</h4>
            <ul class="list-unstyled">
                @foreach($mission as $m)
                    <li class="mb-3 d-flex align-items-start">
                        <i class="bi bi-check-circle-fill text-success fs-5 me-3 mt-1"></i>
                        <span class="fs-5 text-dark">{{ $m }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="col-lg-6" data-aos="fade-left">
            <div class="position-relative">
                <div class="position-absolute bg-success rounded-4 opacity-25" style="top: -20px; right: -20px; bottom: 20px; left: 20px; z-index: 0;"></div>
                <img src="https://images.unsplash.com/photo-1592982537447-7440770cbfc9?auto=format&fit=crop&q=80&w=1920" class="img-fluid rounded-4 shadow-lg object-fit-cover w-100 position-relative z-1" style="height: 500px;" alt="Tentang Dinas Pertanian">
            </div>
        </div>
    </div>
</div>
@endsection
