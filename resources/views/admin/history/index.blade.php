@extends('templates.app')

@section('content')

<div class="bg-light min-vh-100">
    <div class="container py-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.historys.trash')}}" class="btn btn-secondary me-2">Data Sampah</a>
        </div>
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
                            @foreach($historys as $history)
                            @php
                            // > 0 : mencegah pembagian dengan 0
                                $percentage = $history->total_questions > 0 ? round(($history->score / $history->total_questions) * 100, 1) : 0;
                            @endphp
                            <tr>
                                <td>{{ $history->participant_name }}</td>
                                <td>{{ $history->quiz->title }}</td>
                                <td>
                                    <span class="badge {{ $percentage >= 80 ? 'bg-success' : ($percentage >= 60 ? 'bg-warning text-dark' : 'bg-danger') }}">
                                        {{ $history->score }}/{{ $history->total_questions }}
                                    </span>
                                </td>
                                <td>{{ $percentage }}%</td>
                                <td>{{ $history->created_at->format('d/m/Y') }}</td>
                                <td class="d-flex justify-content-center">
                                    <form action="{{ route('admin.historys.delete', ['id' => $history['id'] ])}}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
