@extends('templates.app')

@section('content')
    <div class="container my-5">
        <form method="POST" action="{{ route('user.questions.update', $question->id) }}">
            @csrf
            {{-- route method menggunakan patch kerna hanya akan mengubah sebagian data : question, option_text --}}
            @method('PATCH')

            <div class="mb-3">
                <label for="quiz_id" class="col-form-label">Quiz</label>
                {{-- dibuat disabled agar tidak dapat diubah --}}
                <input type="text" name="quiz_id" id="quiz_id" value="{{ $question['quiz']['title'] }}"
                    class="form-control" disabled>
            </div>

            <div class="mb-3">
                <label for="question" class="form-label">Pertanyaan</label>
                <input type="text" name="question" id="question" class="form-control @error('question') is-invalid @enderror" value="{{ $question ['question'] }}">
                @error('question')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label for="option_text" class="form-label">Pilihan</label>
                {{-- munculkan sejumlah array --}}
                @foreach ($question['option_text'] as $index => $option_text)
                    <div class="d-flex align-items-center option-item">
                        <div class="input-group">
                            <input type="text" name="option_text[]" id="option_text" class="form-control my-2" value="{{ $option_text }}">
                            <span class="input-grup-text">
                                <input type="checkbox" name="is_correct" value="{{ $question['is_correct']}}">
                            </span>
                        </div>
                        @if ($index > 0)
                            <i class="fa-solid fa-circle-xmark text-danger" style="font-size: 1.5rem; cursor: pointer"
                                onclick="this.closest('.option-item').remove()"></i>
                        @endif
                    </div>
                @endforeach
                <div id="additionalInput"></div>
                <span class="text-primary my-3" style="cursor:pointer" onclick="addInput()">+ Tambah Input</span>
                @if ($errors->has('option_text.*'))
                    <br>
                    <small class="text-danger">{{ $errors->first('option_text.*') }}</small>
                @endif
            </div>

            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
            <button type="submit" class="btn btn-primary">Kirim</button>
        </form>
    </div>
@endsection

@push('script')
    <script>
        function addInput() {
            let content = `<div class="d-flex align-items-center option-additional">
                        <input type="text" name="option_text[]" id="option_text" class="form-control my-2">
                        <i class="fa-solid fa-circle-xmark text-danger" style="font-size: 1.5rem; cursor: pointer" onclick="this.closest('.option-additional').remove()"></i>
                        </div>`;
            document.querySelector("#additionalInput").innerHTML += content;
        }
    </script>
@endpush
