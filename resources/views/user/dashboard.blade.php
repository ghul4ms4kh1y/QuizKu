@extends('templates.app')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #00c6ff, #0072ff);">
    <div class="container py-5">
        <!-- Hero Section -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 col-md-10 col-12 text-center">
                <div class="mb-4">
                    <h1 class="display-4 fw-bold text-white mb-3">
                        <i class="fas fa-brain me-3"></i>Selamat Datang di Quizku!
                    </h1>
                    <p class="lead text-white mb-4 fs-5" style="opacity: 0.9;">
                        Platform belajar interaktif dengan kuis-kuis menarik dari berbagai kategori
                    </p>
                </div>

                <div class="d-flex flex-wrap justify-content-center gap-3 mb-5">
                    <a href="{{ route('user.quizs.index') }}" class="btn btn-light btn-lg px-4 py-3 shadow-sm">
                        <i class="fas fa-play-circle me-2"></i>Mulai Kuis
                    </a>
                    <a href="{{ route('user.discovers.index') }}" class="btn btn-outline-light btn-lg px-4 py-3">
                        <i class="fas fa-compass me-2"></i>Jelajahi Kuis
                    </a>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="row g-4 justify-content-center">
            <div class="col-lg-5 col-md-6">
                <div class="card text-center h-100 border-0 shadow-lg" style="border-radius: 20px; background: rgba(255, 255, 255, 0.95);">
                    <div class="card-body p-5">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-4 mx-auto mb-4"
                             style="width: 100px; height: 100px; background: linear-gradient(135deg, rgba(0, 198, 255, 0.1), rgba(0, 114, 255, 0.1));">
                            <i class="fas fa-puzzle-piece fa-3x" style="background: linear-gradient(135deg, #00c6ff, #0072ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;"></i>
                        </div>
                        <h3 class="card-title fw-bold mb-3" style="background: linear-gradient(135deg, #00c6ff, #0072ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                            My Quiz
                        </h3>
                        <p class="card-text text-muted mb-4 fs-5">
                            Akses dan kelola semua kuis yang telah Anda buat atau kerjakan dalam satu tempat
                        </p>
                        <a href="{{ route('user.quizs.index') }}"
                           class="btn btn-lg px-4 py-2 w-100"
                           style="background: linear-gradient(135deg, #00c6ff, #0072ff); border: none; color: white;">
                            <i class="fas fa-arrow-right me-2"></i>Lihat Kuis Saya
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 col-md-6">
                <div class="card text-center h-100 border-0 shadow-lg" style="border-radius: 20px; background: rgba(255, 255, 255, 0.95);">
                    <div class="card-body p-5">
                        <div class="rounded-circle bg-success bg-opacity-10 p-4 mx-auto mb-4"
                             style="width: 100px; height: 100px; background: linear-gradient(135deg, rgba(0, 198, 255, 0.1), rgba(0, 114, 255, 0.1));">
                            <i class="fas fa-compass fa-3x" style="background: linear-gradient(135deg, #00c6ff, #0072ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;"></i>
                        </div>
                        <h3 class="card-title fw-bold mb-3" style="background: linear-gradient(135deg, #00c6ff, #0072ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                            Discover
                        </h3>
                        <p class="card-text text-muted mb-4 fs-5">
                            Temukan kuis-kuis menarik dari berbagai kategori dan tingkat kesulitan
                        </p>
                        <a href="{{ route('user.discovers.index') }}"
                           class="btn btn-lg px-4 py-2 w-100"
                           style="background: linear-gradient(135deg, #00c6ff, #0072ff); border: none; color: white;">
                            <i class="fas fa-search me-2"></i>Jelajahi Kuis
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Info -->
        <div class="row mt-5">
            <div class="col-12 text-center">
                <div class="rounded-3 p-4 d-inline-block" style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px);">
                    <p class="text-white mb-0 fs-5">
                        <i class="fas fa-lightbulb me-2"></i>
                        Mulai petualangan belajarmu sekarang dan raih prestasi!
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        transition: all 0.3s ease;
        backdrop-filter: blur(5px);
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15) !important;
    }

    .rounded-circle {
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .card:hover .rounded-circle {
        transform: rotate(15deg) scale(1.1);
        background: linear-gradient(135deg, rgba(0, 198, 255, 0.2), rgba(0, 114, 255, 0.2)) !important;
    }

    .btn {
        border-radius: 12px;
        transition: all 0.3s ease;
        font-weight: 500;
        position: relative;
        overflow: hidden;
    }

    .btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s ease;
    }

    .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 114, 255, 0.3) !important;
    }

    .btn:hover::before {
        left: 100%;
    }

    .btn-light {
        background-color: white;
        color: #0072ff;
        border: none;
    }

    .btn-light:hover {
        background-color: #f8f9fa;
        color: #0056cc;
    }

    .btn-outline-light {
        border: 2px solid white;
        color: white;
        background: transparent;
    }

    .btn-outline-light:hover {
        background-color: rgba(255, 255, 255, 0.1);
        border-color: white;
        color: white;
    }
</style>
@endsection
