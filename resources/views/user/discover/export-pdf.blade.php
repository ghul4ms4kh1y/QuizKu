{{-- resources/views/user/historys/pdf.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Hasil Quiz - {{ $result->quiz->title }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h1, h2, h3 {
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .info {
            margin-bottom: 20px;
        }

        .answer-box {
            border: 1px solid #000;
            border-radius: 6px;
            padding: 10px;
            margin-bottom: 10px;
        }

        .answer-correct {
            background: #d4edda;
        }

        /* hijau muda */
        .answer-wrong {
            background: #f8d7da;
        }

        /* merah muda */
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 50%;
            font-size: 11px;
            font-weight: bold;
            color: #fff;
            margin-right: 8px;
        }

        .badge-correct {
            background: #198754;
        }

        /* hijau */
        .badge-wrong {
            background: #dc3545;
        }

        /* merah */
        .question-text {
            font-weight: bold;
            margin: 0 0 4px 0;
        }

        .status-correct {
            color: green;
            font-weight: bold;
        }

        .status-wrong {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Hasil Quiz</h1>
        <h2>{{ $result->quiz->title }}</h2>
    </div>

    <div class="info">
        <p><strong>Nama Peserta:</strong> {{ $result->participant_name }}</p>
        <p><strong>Tanggal Pengerjaan:</strong> {{ $result->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>Skor:</strong> {{ $result->score }}/{{ $result->total_questions }}
            ({{ round(($result->score / $result->total_questions) * 100, 1) }}%)
        </p>
    </div>

    <h3>Detail Jawaban:</h3>
    @foreach ($result->answers as $index => $answer)
        <div class="answer-box {{ $answer['is_correct'] ? 'answer-correct' : 'answer-wrong' }}">
            <span class="badge {{ $answer['is_correct'] ? 'badge-correct' : 'badge-wrong' }}">
                {{ $index + 1 }}
            </span>
            <p class="question-text">{{ $answer['question_text'] }}</p>
            <span class="{{ $answer['is_correct'] ? 'status-correct' : 'status-wrong' }}">
                {{ $answer['is_correct'] ? '✓ Benar' : '✗ Salah' }}
            </span>
        </div>
    @endforeach
</body>

</html>
