@extends('templates.app')

@section('content')

<div class="bg-light min-vh-100">
    <div class="container py-5">
        <div class="card shadow-lg">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <h1 class="fw-bold text-dark mb-2">Hasil Quiz</h1>
                    <p>asli</p>
                    <h2 class="fw-semibold text-primary">{{ $result->quiz->title }}</h2>
                </div>

                <div class="bg-primary bg-opacity-10 border border-primary rounded p-4 mb-5">
                    <div class="row text-center">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <div class="fs-1 fw-bold text-primary">{{ $result->score }}</div>
                            <div class="text-muted">Skor</div>
                        </div>
                        <div class="col-md-4 mb-3 mb-md-0">
                            <div class="fs-1 fw-bold text-success">{{ $result->total_questions }}</div>
                            <div class="text-muted">Total Soal</div>
                        </div>
                        <div class="col-md-4">
                            @php
                                $percentage = $result->total_questions > 0 ? round(($result->score / $result->total_questions) * 100, 1) : 0;
                                $color = $percentage >= 80 ? 'text-success' : ($percentage >= 60 ? 'text-warning' : 'text-danger');
                            @endphp
                            <div class="fs-1 fw-bold {{ $color }}">{{ $percentage }}%</div>
                            <div class="text-muted">Persentase</div>
                        </div>
                    </div>

                    <div class="mt-4 text-center">
                        <p class="text-dark">
                            <span class="fw-semibold">{{ $result->participant_name }}</span>,
                            Anda menjawab benar {{ $result->score }} dari {{ $result->total_questions }} soal.
                        </p>
                    </div>
                </div>

                <h3 class="fs-4 fw-semibold text-dark mb-3">Detail Jawaban:</h3>
                <div class="d-flex flex-column gap-3">
                    @foreach($result->answers as $index => $answer)
                    <div class="border rounded p-3 {{ $answer['is_correct'] ? 'bg-success bg-opacity-10' : 'bg-danger bg-opacity-10' }}">
                        <div class="d-flex align-items-start mb-2">
                            <span class="badge rounded-pill {{ $answer['is_correct'] ? 'bg-success' : 'bg-danger' }} me-3 fs-6">
                                {{ $index + 1 }}
                            </span>
                            <div class="flex-grow-1">
                                <p class="fw-semibold text-dark mb-1">{{ $answer['question_text'] }}</p>
                                <span class="fw-medium {{ $answer['is_correct'] ? 'text-success' : 'text-danger' }}">
                                    {{ $answer['is_correct'] ? '✓ Benar' : '✗ Salah' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-5 d-flex flex-column flex-md-row justify-content-center gap-3">
                    <a href="{{ route('user.discovers.question', $result->quiz->id) }}"
                       class="btn btn-primary px-4 py-2">
                        Ulangi Quiz
                    </a>
                    <a href="{{ route('user.discovers.index') }}"
                       class="btn btn-secondary px-4 py-2">
                        Kembali ke Daftar Quiz
                    </a>
                    <a href="{{ route('user.discovers.exportPdf', $result->id) }}"
                        class="btn btn-danger px-4 py-2">
                        Export PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
