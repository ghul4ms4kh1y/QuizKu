@extends("templates.app")

@section('content')
    <div class="w-75 d-block mx-auto my-5 p-4">
        <h5 class="text-center mb-3">Tambah Data Quiz</h5>
        <form method="POST" action="{{ route('user.quizs.store')}}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Judul Quiz</label>
                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror">
                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="cover" class="form-label">Cover File</label>
                <input type="file" name="cover" id="cover" class="form-control @error('cover')
                is-invalid @enderror">
                @error('cover')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">deskripsi</label>
                <textarea name="description" id="description" rows="5" class="form-control @error('description') is-invalid @enderror"></textarea>
                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Kirim</button>
        </form>
    </div>
@endsection
