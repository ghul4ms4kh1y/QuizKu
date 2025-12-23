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
            <a href="{{ route('user.quizs.index')}}" class="btn btn-secondary">Kembali</a>
        </div>

        <h5 class="mb-4">Data Sampah Quiz</h5>

        <div class="row">
            @forelse ($quizTrash as $item)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        @if ($item->cover)
                            <img src="{{ asset('storage/' . $item['cover']) }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="cover Quiz">
                        @else
                            <img src="https://mdbcdn.b-cdn.net/img/new/standard/nature/111.webp" class="card-img-top" alt="Default Image">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $item['title'] }}</h5>
                            <p class="card-text">{{ $item['description'] }}</p>
                            <div class="d-flex">
                                <form action="{{ route('user.quizs.restore', $item->id)}}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-success ms-2">Kembalikan</button>
                                </form>
                                <form action="{{ route('user.quizs.delete-permanent', $item->id)}}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger ms-2">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-warning text-center">Belum ada data Sampah kuis.</div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
