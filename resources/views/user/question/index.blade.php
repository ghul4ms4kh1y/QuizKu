@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('user.quizs.index')}}" class="btn btn-primary me-2">Kembali ke Quiz</a>
            <a href="{{ route('user.questions.export')}}" class="btn btn-secondary me-2"> Export (.xlsx)</a>
            <a href="{{ route('user.questions.trash')}}" class="btn btn-secondary me-2">Data Sampah</a>
            {{-- menggunakan button karena model bukan pindah halaman --}}
            {{-- jika isi modal berubah, panggil dengan JS, jika tidak berubah dengan bootstrap --}}
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAdd">Tambah Data</button>
        </div>

        <h3 class="my-3">Data Pertanyaan</h3>
        @if (Session::get('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger">
                {{ Session::get('error') }}
            </div>
        @endif
        @if (Session::get('jawaban'))
            <div class="alert alert-danger">
                {{ Session::get('jawaban') }}
            </div>
        @endif

        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Quiz</th>
                <th>Pertanyaan</th>
                <th>Pilihan</th>
                <th>Aksi</th>
            </tr>
            @foreach ($questions as $key => $question)
                <tr>

                    <td >{{ $key + 1 }}</td>
                    {{-- memunculkan detail relasi : $item['namarelasi']['data'] --}}
                    <td>{{ $question['quiz']['title'] }}</td>

                    <td>{{$question['question']}}</td>
                    <td>
                        <ul class="mb-0">
                            @forelse ($question['option_text'] as $index => $option)
                                <li>
                                    {{ $option }}
                                    @if (!empty($question->is_correct[$index]))
                                        <span class="badge bg-success">Benar</span>
                                    @else
                                        <span class="badge bg-secondary">Salah</span>
                                    @endif
                                </li>
                            @empty
                                <li><em>Belum ada pilihan</em></li>
                            @endforelse
                        </ul>
                    </td>
                    <td class="d-flex">
                        {{-- <a href="{{ route('user.questions.edit', $question->id)}}" class="btn btn-primary">Edit</a> --}}
                        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $question->id }}">Edit</a>
                        <form action="{{ route('user.questions.delete', $question->id)}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger ms-2">Hapus</button>
                        </form>
                    </td>
                </tr>

                {{-- modal edit --}}
        <div class="modal fade" id="modalEdit{{ $question->id }}" tabindex="-1" aria-labelledby="modalEditLabel{{ $question->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalEditLabel{{ $question->id }}">Edit Data</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form method="POST" action="{{ route('user.questions.update', $question->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">

                            <div class="mb-3">
                                <label for="quiz_id{{ $question->id }}" class="form-label">Quiz:</label>
                                <select name="quiz_id" id="quiz_id{{ $question->id }}" class="form-select @error('quiz_id') is-invalid @enderror">
                                    @foreach ($quizs as $quiz)
                                        <option value="{{ $quiz['id'] }}" {{ $quiz['id'] == $question['quiz_id'] ? 'selected' : '' }}>
                                            {{ $quiz['title'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('quiz_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="question{{ $question->id }}" class="form-label">Pertanyaan:</label>
                                <input name="question" id="question{{ $question->id }}" type="text"
                                    value="{{ $question['question'] }}"
                                    class="form-control @error('question') is-invalid @enderror">
                                @error('question')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pilihan</label>
                                @foreach ($question['option_text'] as $index => $option)
                                    <div class="input-group mt-2">
                                        <input type="text" name="option_text[]" class="form-control"
                                            value="{{ $option }}">
                                        <span class="input-group-text">
                                            <input type="checkbox" name="is_correct[{{ $index }}]" value="1"
                                                {{ !empty($question->is_correct[$index]) ? 'checked' : '' }}>
                                        </span>
                                    </div>
                                @endforeach
                                <div id="additionalInputEdit{{ $question->id }}"></div>
                                <button class="btn btn-outline-primary mt-2" type="button"
                                    onclick="addInputEdit({{ $question->id }})">+ Tambah Input</button>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
            @endforeach
        </table>

        {{-- modal --}}
        <div class="modal fade" id="modalAdd" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form method="POST" action="{{ route('user.questions.store') }}">
                        @csrf
                        <div class="modal-body">

                            <div class="mb-3">
                                <label for="quiz_id" class="form-label">Quiz:</label>
                                <select name="quiz_id" id="quiz_id" type="text"
                                    class="form-select @error('quiz_id') is-invalid @enderror">
                                    <option disabled hidden selected>Pilih Quiz</option>
                                    {{-- munculkan opsi sesuai data dari quizs --}}
                                    @foreach ($quizs as $quiz)
                                        {{-- karna Fk quiz_id perlu data id dari quiz, jadi value ambil ['id'], tulisan yang dimunculkan nama quiznya --}}
                                        <option value="{{ $quiz['id'] }}">{{ $quiz['title'] }}</option>
                                    @endforeach
                                </select>
                                @error('quiz_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="question" class="form-label">Pertanyaan:</label>
                                <input name="question" id="question" type="text"
                                    class="form-select @error('question') is-invalid @enderror">
                                @error('question')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            @if ($errors->has('option_text.*'))
                                {{-- jika ada error option_text array, ambil 1 error  --}}
                                <small class="text-danger">{{ $errors->first('option_text.*') }}</small>
                            @endif

                            <div class="mb-3">
                                <label for="option_text" class="form-label">Pilihan</label>
                                <div class="input-group">
                                    <input type="text" name="option_text[]" id="option_text" class="form-control @if ($errors->has('option_text.*')) is-invalid @endif">
                                    <span class="input-group-text">
                                        <input type="checkbox" name="is_correct[0]" value="1">
                                    </span>
                                </div>
                                {{-- sediakan tempat untuk penambahan input baru dari JS, gunakan id untuk pemanggilan JS  --}}
                                <div id="additionalInput"></div>
                                {{-- button untuk menambahkan inputan baru --}}
                                <button class="btn btn-outline-primary mt-2" type="button" onclick="addInput()">+ Tambah Input</button>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                            <button type="submit" class="btn btn-primary">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    </div>
@endsection

@push('script')
    <script>

        let index = 1;

        function addInput() {
            let content = `<div class="input-group mt-2"><input type="text" name="option_text[]" id="option_text" class="form-control"><span class="input-group-text"><input type="checkbox" name="is_correct[${index}]" value="1"></span></div>`;
            // ambil tempat input akan disimpan
            document.querySelector("#additionalInput").insertAdjacentHTML('beforeend', content);
            index++;
            // karna input akan terus bertambah, gunakan +=
            wadah.innerHTML += content;
        }

        function addInputEdit(questionId) {
            let container = document.querySelector("#additionalInputEdit" + questionId);
            let index = container.querySelectorAll('.input-group').length;
            let content = `<div class="input-group mt-2">
                <input type="text" name="option_text[]" class="form-control">
                <span class="input-group-text">
                    <input type="checkbox" name="is_correct[${index}]" value="1">
                </span>
            </div>`;
            container.insertAdjacentHTML('beforeend', content);
        }

    </script>
    {{-- pengecekan pho jika ada error validasi apapun --}}
    @if ($errors->any())
        {{-- jika ada error , modal jangan ditutup, buka kembali --}}
        <script>
            let modalAdd = document.querySelector("#modalAdd");
            new bootstrap.Modal(modalAdd).show();
        </script>
    @endif
@endpush
