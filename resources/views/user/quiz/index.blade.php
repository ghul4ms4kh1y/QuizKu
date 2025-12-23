@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('user.questions.index')}}" class="btn btn-primary me-2">Kelola Pertanyaan</a>
            <a href="{{ route('user.quizs.trash')}}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('user.quizs.create') }}" class="btn btn-success">Tambah Data</a>
        </div>

        <h5 class="mb-4">Data Quiz</h5>

        <div class="row">
            @forelse ($quizs as $item)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        @if ($item->cover)
                            <img src="{{ asset('storage/' . $item['cover']) }}" class="card-img-top" style="height: 200px;" alt="cover Quiz">
                        @else
                            <img src="https://mdbcdn.b-cdn.net/img/new/standard/nature/111.webp" class="card-img-top" alt="Default Image">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $item['title'] }}</h5>
                            <p class="card-text">{{ $item['description'] }}</p>
                            <div class="mt-auto d-flex flex-wrap gap-2">
                                <a href="{{ route('user.quizs.edit', ['id' => $item['id']]) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form action="{{ route('user.quizs.delete', ['id' => $item['id']]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-warning text-center">Belum ada data kuis tersedia.</div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
