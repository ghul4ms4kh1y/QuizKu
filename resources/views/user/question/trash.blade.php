@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('user.questions.index')}}" class="btn btn-secondary">Kembali</a>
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

        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Quiz</th>
                <th>Pertanyaan</th>
                <th>Pilihan</th>
                <th>Aksi</th>
            </tr>
            @forelse ($questionTrash as $key => $item)
                <tr>

                    <td >{{ $key + 1 }}</td>
                    {{-- memunculkan detail relasi : $item['namarelasi']['data'] --}}
                    <td>{{ $item['quiz']['title'] }}</td>

                    <td>{{$item['question']}}</td>
                    <td>
                        <ul class="mb-0">
                            @forelse ($item['option_text'] as $index => $option)
                                <li>
                                    {{ $option }}
                                    @if (!empty($item->is_correct[$index]))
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
                        <form action="{{ route('user.questions.restore', $item->id)}}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success ms-2">Kembalikan</button>
                        </form>
                        <form action="{{ route('user.questions.delete-permanent', $item->id)}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger ms-2">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <div class="col-12">
                    <div class="alert alert-warning text-center">Belum ada data Sampah kuis.</div>
                </div>
            @endforelse
        </table>
    </div>
@endsection
