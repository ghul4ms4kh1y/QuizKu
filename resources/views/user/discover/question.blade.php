@extends('templates.app')

@section('content')

    <div class="container py-5">
        <div class="card shadow-lg">
            <div class="card-body">
                <h1 class="text-center mb-2 fw-bold text-dark">{{ $quiz->title }}</h1>
                <p class="text-center text-muted mb-4">{{ $quiz->description }}</p>

                <form action="{{ route('user.discovers.submit', $quiz->id) }}" method="POST">
                    @csrf

                    <!-- Nama Peserta -->
                    <div class="mb-4">
                        <label for="participant_name" class="form-label">Nama Anda:</label>
                        <input type="text"
                               id="participant_name"
                               name="participant_name"
                               required
                               class="form-control"
                               placeholder="Masukkan nama Anda">
                    </div>

                    <!-- Pertanyaan -->
                    @foreach($quiz->questions as $index => $question)
                    <div class="mb-4 p-4 bg-light border rounded">
                        <div class="d-flex align-items-start mb-3">
                            <span class="badge bg-primary me-3">
                                {{ $index + 1 }}
                            </span>
                            <h3 class="h6 fw-semibold text-dark mb-0">{{ $question->question }}</h3>
                        </div>

                        <div class="ms-4">
                            @foreach($question->option_text as $index => $option)
                                <div class="form-check mb-2">
                                    <input class="form-check-input"
                                           type="radio"
                                           id="option_{{ $index }}"
                                           name="question_{{ $question->id }}"
                                           value="{{ $option }}">
                                    <label class="form-check-label" for="option_{{ $index }}">
                                        {{ $option }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach

                    <!-- Tombol Submit -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                            Kirim Jawaban
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
