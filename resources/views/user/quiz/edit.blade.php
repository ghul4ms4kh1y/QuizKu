@extends("templates.app")

@section('content')
    <div class="w-75 d-block mx-auto my-5 p-4">
        <h5 class="text-center mb-3">Edit Data Quiz</h5>
        <form method="POST" action="{{ route('user.quizs.update', ['id' => $quiz['id'] ])}} " enctype="multipart/form-data">
            @csrf
            {{-- menimpa method='POST' html menjadi PUT --}}
            @method('PUT')
            <div class="mb-3">
                <label for="title" class="form-label">Judul Quiz</label>
                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ $quiz['title']}}">
                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="cover" class="form-label">Cover File</label>
                <img src="{{ asset('storage/' . $quiz->cover)}}" style="height: 150px; objecy-fit: cover" class="d-block mx-auto mb-3">
                <input type="file" name="cover" id="cover" class="form-control @error('cover')
                is-invalid @enderror">
                @error('cover')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">deskripsi</label>
                <textarea name="description" id="description" rows="5" class="form-control @error('description') is-invalid @enderror">{{ $quiz['description']}}</textarea>
                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Kirim</button>
        </form>
    </div>
@endsection
