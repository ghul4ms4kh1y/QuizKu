@extends('templates.app')

@section('content')

<div class="bg-light min-vh-100">
    <div class="container py-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <h1 class="text-center mb-4 fw-bold text-dark">Semua Hasil Quiz</h1>

        <div class="card shadow-lg">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Peserta</th>
                                <th>Quiz</th>
                                <th>Skor</th>
                                <th>Persentase</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($resultTrash as $history)
                            @php
                                $percentage = $history->total_questions > 0 ? round(($history->score / $history->total_questions) * 100, 1) : 0;
                            @endphp
                            <tr>
                                <td>{{ $history->participant_name }}</td>
                                <td>{{ $history->quiz->title }}</td>
                                <td>
                                    <span class="badge
                                        {{ $percentage >= 80 ? 'bg-success' :
                                           ($percentage >= 60 ? 'bg-warning text-dark' :
                                           'bg-danger') }}">
                                        {{ $history->score }}/{{ $history->total_questions }}
                                    </span>
                                </td>
                                <td>{{ $percentage }}%</td>
                                <td>{{ $history->created_at->format('d/m/Y H:i') }}</td>
                                <td class="d-flex justify-content-center">
                                    <form action="{{ route('admin.historys.restore', $history->id)}}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-success ms-2">Kembalikan</button>
                                    </form>
                                    <form action="{{ route('admin.historys.delete-permanent', $history->id)}}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger ms-2">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center">
                        <a href="{{ route('admin.historys.index')}}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
