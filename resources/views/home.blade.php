@extends('templates.app')

@section('content')
<section class="min-vh-100 d-flex align-items-center position-relative overflow-hidden"
         style="background: linear-gradient(135deg, #00c6ff 0%, #0072ff 100%);">

    <div class="container position-relative z-1">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10 text-center text-white">
                <!-- Main Title -->
                <div class="mb-4">
                    <h1 class="display-3 fw-bold mb-3"
                        style="font-family: 'Titan One', sans-serif; text-shadow: 3px 3px 8px rgba(0,0,0,0.3);">
                        Selamat Datang di <span class="text-warning">Quizku</span> 🎯
                    </h1>
                    <p class="lead fs-4 mb-2">Belajar sambil bermain kuis interaktif.</p>
                    <p class="fs-5 opacity-90">Tingkatkan pengetahuanmu dengan cara yang menyenangkan!</p>
                </div>

                <!-- Stats -->
                <div class="row justify-content-center mb-5">
                    <div class="col-md-3 col-6 mb-3">
                        <div class="bg-white bg-opacity-10 rounded-3 p-3">
                            <h3 class="fw-bold mb-0">1000+</h3>
                            <small class="opacity-90">Pengguna</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="bg-white bg-opacity-10 rounded-3 p-3">
                            <h3 class="fw-bold mb-0">500+</h3>
                            <small class="opacity-90">Kuis</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="bg-white bg-opacity-10 rounded-3 p-3">
                            <h3 class="fw-bold mb-0">10K+</h3>
                            <small class="opacity-90">Pertanyaan</small>
                        </div>
                    </div>
                </div>

                <!-- CTA Buttons -->
                <div class="d-flex flex-wrap justify-content-center gap-3 mb-4">
                    <a href="{{ route('signup')}}"
                       class="btn btn-warning btn-lg px-5 py-3 fw-bold shadow-lg">
                        <i class="fas fa-rocket me-2"></i> Ayo Daftar Sekarang
                    </a>
                    <a href="{{ route('login')}}"
                       class="btn btn-outline-light btn-lg px-5 py-3 fw-bold">
                        <i class="fas fa-sign-in-alt me-2"></i> Masuk ke Akun
                    </a>
                </div>

                <!-- Scroll Indicator -->
                <div class="mt-5">
                    <a href="#features" class="text-white text-decoration-none">
                        <div class="d-flex flex-column align-items-center">
                            <span class="mb-2 opacity-75">Jelajahi Lebih Lanjut</span>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="display-5 fw-bold mb-3 text-primary">Kenapa Memilih Quizku?</h2>
                <p class="lead text-muted">Platform pembelajaran interaktif yang dirancang khusus untuk pengalaman belajar yang menyenangkan</p>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-body p-5 text-center">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-4 d-inline-flex align-items-center justify-content-center mb-4">
                            <i class="fas fa-book-open fa-3x text-primary"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Belajar Interaktif</h4>
                        <p class="text-muted mb-4">Kuis yang dirancang khusus untuk meningkatkan pengetahuan dengan metode pembelajaran yang menyenangkan dan efektif.</p>
                        <div class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">100+ Materi</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-body p-5 text-center">
                        <div class="rounded-circle bg-warning bg-opacity-10 p-4 d-inline-flex align-items-center justify-content-center mb-4">
                            <i class="fas fa-trophy fa-3x text-warning"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Raih Prestasi</h4>
                        <p class="text-muted mb-4">Buktikan kemampuan dan pengetahuanmu melalui sistem ranking dan pencapaian yang menarik.</p>
                        <div class="badge bg-warning bg-opacity-10 text-warning px-3 py-2">Sistem Ranking</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-body p-5 text-center">
                        <div class="rounded-circle bg-success bg-opacity-10 p-4 d-inline-flex align-items-center justify-content-center mb-4">
                            <i class="fas fa-chart-line fa-3x text-success"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Pantau Progress</h4>
                        <p class="text-muted mb-4">Pantau perkembangan belajarmu dengan analisis detail dan rekomendasi pembelajaran yang personal.</p>
                        <div class="badge bg-success bg-opacity-10 text-success px-3 py-2">Analisis Real-time</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Simple Hover Effects */
    .card {
        transition: transform 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .btn-warning {
        transition: all 0.3s ease;
    }

    .btn-warning:hover {
        transform: scale(1.05);
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .display-3 {
            font-size: 2.5rem;
        }

        .btn-lg {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
        }
    }
</style>
@endsection
