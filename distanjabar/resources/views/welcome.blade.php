@extends('layouts.main')

@section('title', 'Distan Jabar - Portal Informasi Pertanian Jawa Barat')

@section('styles')
<style>
    .carousel-item {
        height: 100vh;
        min-height: 600px;
    }
    
    .carousel-caption {
        bottom: 0;
        z-index: 2;
        background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.3) 50%, rgba(0,0,0,0) 100%);
        padding-bottom: 8rem;
    }

    .feature-card {
        border: 1px solid #f3f4f6;
        border-radius: 1.5rem;
        transition: all 0.3s ease;
        background: #fff;
        padding: 2.5rem;
        height: 100%;
    }

    .feature-card:hover {
        border-color: rgba(16, 185, 129, 0.5);
        box-shadow: 0 20px 25px -5px rgba(16, 185, 129, 0.1);
        transform: translateY(-5px);
    }

    .feature-icon-wrapper {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        font-size: 2rem;
        transition: transform 0.3s ease;
    }

    .feature-card:hover .feature-icon-wrapper {
        transform: scale(1.1);
    }

    .cta-section {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        border-radius: 2rem;
        margin: 4rem auto;
    }
</style>
@endsection

@section('content')
    <!-- Hero Section (Carousel) -->
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-pause="false">
        <div class="carousel-indicators mb-5 pb-3">
            @foreach($carouselItems as $index => $item)
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $index }}" class="{{ $loop->first ? 'active' : '' }}" aria-label="Slide {{ $index + 1 }}"></button>
            @endforeach
        </div>
        
        <div class="carousel-inner">
            @foreach($carouselItems as $index => $item)
                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                    <img src="{{ $item['image'] }}" class="d-block w-100 object-fit-cover h-100" style="filter: brightness(0.6);" alt="{{ $item['title'] }}">
                    <div class="carousel-caption d-flex flex-column justify-content-end text-start">
                        <div class="container" data-aos="fade-up" data-aos-duration="1000">
                            <span class="badge bg-success text-white border border-success-subtle rounded-pill px-3 py-2 mb-4 fw-bold text-uppercase" style="letter-spacing: 0.05em; background-color: rgba(5, 150, 105, 0.8) !important;">
                                <i class="bi bi-star-fill me-1 text-warning"></i> Official Dashboard Pertanian
                            </span>
                            <h1 class="display-3 fw-bolder mb-4 text-white" style="line-height: 1.2; text-shadow: 0 2px 10px rgba(0,0,0,0.5);">
                                {{ $item['title'] }}
                            </h1>
                            <p class="lead text-white opacity-75 w-75 mb-5 fs-5">
                                {{ $item['description'] }}
                            </p>
                            <div class="d-flex flex-wrap gap-3">
                                <a href="{{ route('login') }}" class="btn btn-success btn-lg rounded-pill px-5 fw-bold shadow">
                                    Mulai Eksplorasi <i class="bi bi-arrow-right ms-2"></i>
                                </a>
                                <a href="#features" class="btn btn-outline-light btn-lg rounded-pill px-5 fw-bold shadow-sm">
                                    Lihat Fitur
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <button class="carousel-control-prev w-auto px-4" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon rounded-circle bg-dark p-3" aria-hidden="true" style="background-size: 50%;"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next w-auto px-4" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon rounded-circle bg-dark p-3" aria-hidden="true" style="background-size: 50%;"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Features Section -->
    <section id="features" class="py-5 my-5">
        <div class="container">
            <div class="text-center mb-5 pb-3" data-aos="fade-up">
                <h2 class="fw-bolder display-6 mb-3">Kekuatan Data di Genggaman Anda</h2>
                <p class="text-secondary lead mx-auto" style="max-width: 600px;">
                    Aplikasi ini dirancang untuk memudahkan pengambilan keputusan bagi para pemangku kepentingan di sektor pertanian.
                </p>
            </div>

            <div class="row g-4">
                @foreach($features as $index => $feature)
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                        <div class="feature-card">
                            <div class="feature-icon-wrapper bg-{{ $feature['color'] }} bg-opacity-10 text-{{ $feature['color'] }}">
                                <i class="bi {{ $feature['icon'] }}"></i>
                            </div>
                            <h4 class="fw-bold mb-3">{{ $feature['title'] }}</h4>
                            <p class="text-secondary mb-4">{{ $feature['description'] }}</p>
                            <a href="#" class="text-{{ $feature['color'] }} text-decoration-none fw-bold d-inline-flex align-items-center gap-1">
                                Selengkapnya <i class="bi bi-arrow-right transition"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="container mb-5 pb-5">
        <div class="cta-section p-5 shadow-lg position-relative text-center overflow-hidden" data-aos="zoom-in">
            <div class="position-absolute bg-white rounded-circle opacity-10" style="width: 300px; height: 300px; top: -100px; right: -50px; filter: blur(40px);"></div>
            <div class="position-absolute bg-dark rounded-circle opacity-10" style="width: 300px; height: 300px; bottom: -100px; left: -50px; filter: blur(40px);"></div>
            
            <div class="position-relative z-1 mx-auto" style="max-width: 800px;">
                <h2 class="display-5 fw-bolder text-white mb-4">Siap Memajukan Pertanian Jawa Barat?</h2>
                <p class="fs-5 text-white opacity-75 mb-5 px-lg-5">Bergabunglah dengan ribuan pengguna lainnya dalam memonitor dan mengelola data pertanian Jawa Barat.</p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-success shadow py-3">
                        Daftar Sekarang
                    </a>
                    <a href="#" class="btn btn-outline-light btn-lg rounded-pill px-5 fw-bold py-3">
                        Pusat Bantuan
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection