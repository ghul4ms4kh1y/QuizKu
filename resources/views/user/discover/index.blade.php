@extends('templates.app')
@section('content')
    <div class="container my-5">
        <h5 class="mb-5">Kuis Yang Tersedia</h5>
        {{-- kalau form untuk searching gunakan GET & action dikosongkan mengacu agar tetap dihalaman ini dan memproses ke route ini  --}}
        <form class="row mb-3" method="GET" action="">
            @csrf
            <div class="col-10">
                <input type="text" name="search_quiz" placeholder="Cari Quiz...." class="form-control">
            </div>
            <div class="col-2">
                <button class="btn btn-primary" type="submit">Cari</button>
            </div>
        </form>
        <div class="row justify-content-center">
        @foreach ( $discover as $key => $item )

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
                    {{-- <div class="mt-auto d-flex flex-wrap gap-2">
                        <a href="{{ route('user.quizs.edit', ['id' => $item['id']]) }}" class="btn btn-secondary btn-sm">Edit</a>
                        <form action="{{ route('user.quizs.delete', ['id' => $item['id']]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div> --}}
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-muted">{{ count($item->questions) }} soal</span>
                        <a href="{{ route('user.discovers.question', $item->id) }}"
                        class="btn btn-primary">
                            Kerjakan Quiz
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @endforeach
    </div>
    </div>
@endsection
