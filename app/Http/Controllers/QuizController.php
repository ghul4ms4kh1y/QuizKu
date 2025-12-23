<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use App\Models\Result;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;



class QuizController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Model::all() => mengambil semua data di model
        $quizs = Quiz::all();
        //compact()
        return view('user.quiz.index', compact('quizs'));
    }

    public function discover(Request $request)
    {
        ///ambil $request dari input search
        $nameQuiz = $request->search_quiz;
        // cek jika input nama="search_quiz" tidak kosong
        if($nameQuiz != "") {
            // LIKE : mencari data yang mengamdung teks tertentu
            // % didepan : mencari kata belakang, % dibelakang : mencari data didepan, % depan belakang : mencari di depan tengah belakang
            $discover = Quiz::where('title', 'LIKE', '%'.$nameQuiz.'%')->orderBy('created_at', 'DESC')->get();
        }else{
            $discover = Quiz::orderBy('created_at', 'DESC')->get();
        }

        return view('user.discover.index', compact('discover'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('user.quiz.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'title' => 'required',
            'cover' => 'nullable|mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required'
        ]);

        //ambil file dari imput : $request->file('nama_file');
        $cover = $request->file('cover');
        //buat nama baru untuk file nya
        //format file baru yang diharapkan : <acak>-cover.jpg
        //getClientOriginalExtension(); : mengambil extensi yang diupload
        $namaFile = Str::random(10) . "-cover." . $cover->getClientOriginalExtension();
        //simpan file ke folder storage : storeAs("namasubfile", namafile, "visibility");
        $path = $cover->storeAs("cover", $namaFile, "public");

        $createData = Quiz::create([
            'title' => $request->title,
            //cover diisi dengan hasil storeAs(), hasil penyimpanan file di storage sebelumnya
            'cover' => $path,
            'description' => $request->description
        ]);
        if ($createData) {
            return redirect()->route('user.quizs.index')->with('success', 'Berhasil membuat data baru!');
        }else {
            return redirect()->back()->with('Error', 'Silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Quiz $quiz)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Quiz $quiz, $id)
    {
        //edit($id) => $id dari {$id} di route edit
        //quiz::find() => mencari data di table quizs berdasarkan id
        $quiz = Quiz::find($id);
        //dd() => cek data
        // dd($quiz->toArray());
        return view('user.quiz.edit', compact('quiz'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Quiz $quiz, $id)
    {
        //(Request $request, $id) : Request $reqest (ambil data forum), $id ambil parameter placeholder {$id} dari route
        $request->validate([
            'title' => 'required',
            'cover' => 'nullable|mimes:jpg,jpeg,png,svg,webp',
            'description' => 'nullable'
        ]);

        //ambil data sebelumnya
        $quiz = Quiz::find($id);

        //jika input file cover diisi
        if ($request->hasFile('cover')) {
            $filePath = storage_path('app/public/' . $quiz->cover);
            //jika file ada storage path tersebut
            if (file_exists($filePath)) {
                //untuk menghapus file lama
                unlink ($filePath);
            }
            $file = $request->file('cover');
            //buat nama baru untuk file
            $fileName = 'cover' . Str::random(10) . "." .
            $file->getClientOriginalExtension();
            $path = $file->storeAs('cover', $fileName, "public");
        }

        //where("id", $id) -> sebelum diupdate wajib cari datanya, untuk mencarinya salah satunya dengan where
        //format-> where('field_di_fillable', $sumber data)
        $updateData = $quiz->update([
            'title' => $request->title,
            'cover' => $request->hasFile('cover') ? $path : $quiz->cover,
            'description' => $request->description
        ]);

        if ($updateData) {
            return redirect()->route('user.quizs.index')->with('success', 'Berhasil mengubah data!');
        }else {
            return redirect()->back()->with('error', "Silahkan coba lagi");
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quiz $quiz, $id)
    {
        //
        $quiz = Quiz::find($id);

        $deleteData = $quiz->delete();
        if($deleteData){
            return redirect()->route('user.quizs.index')->with('success', 'Berhasil menghapus data quiz!');
        }else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }
    }

    public function trash()
    {
        $quizTrash = Quiz::onlyTrashed()->get();
        return view('user.quiz.trash', compact('quizTrash'));
    }

    public function restore($id)
    {
        $quiz = Quiz::onlyTrashed()->find($id);
        // restore() : mengembalikan
        $quiz->restore();
        return redirect()->route('user.quizs.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $quiz = Quiz::onlyTrashed()->find($id);
        //mencari file cover di storage
        $filePath = storage_path('app/public/' . $quiz->cover);
        if (file_exists($filePath)) {
            //unlink : delete/buang
            unlink ($filePath);
        }
        // forceDelete() -> menghapus data secara permanent
        $quiz->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus permanent!');
    }

    public function export()
    {
        //
        //
        $fileName = "data-quiz.xlsx";
        //
        return Excel::download(new QuizExport, $fileName);
    }

    public function question($id)
    {
        //
        $quiz = Quiz::with('questions')->findOrFail($id);
        return view('user.discover.question', compact('quiz'));
    }

    public function submit(Request $request, $id)
    {
        $request->validate([
            'participant_name' => 'required|string',
        ]);

        $quiz = Quiz::with('questions')->findOrFail($id);
        $score = 0;
        $answers = [];

        foreach ($quiz->questions as $question) {
            $answerKey = 'question_' . $question->id;
            $selectedAnswer = $request->input($answerKey);

            if ($selectedAnswer) {
                // cari index dari jawaban yang dipilih
                $options = $question->option_text;   // array teks jawaban
                $correctFlags = $question->is_correct; // array [0,1,0,0]

                // temukan posisi jawaban yang dipilih
                $selectedIndex = array_search($selectedAnswer, $options);

                // cek apakah index valid dan flag benar
                // 1 = benar
                $isCorrect = ($selectedIndex !== false && $correctFlags[$selectedIndex] == 1);

                if ($isCorrect) {
                    $score++;
                }

                // [] di samping answer untuk menambahkan ke dalam variable answer yang sebelumnya dibuat 
                $answers[] = [
                    'question_id' => $question->id,
                    'selected_answer' => $selectedAnswer,
                    'is_correct' => $isCorrect,
                    'question_text' => $question->question,
                ];
            }
        }

        $result = Result::create([
            'quiz_id' => $quiz->id,
            'participant_name' => $request->participant_name,
            'score' => $score,
            'total_questions' => $quiz->questions->count(),
            'answers' => $answers,
        ]);

        return redirect()->route('user.discovers.result', $result->id);
    }

    public function result($id)
    {
        $result = Result::with('quiz')->findOrFail($id);
        return view('user.discover.result', compact('result'));
    }

    public function exportPdf($id)
    {
        $result = Result::with('quiz')->findOrFail($id);

        $pdf = Pdf::loadView('user.discover.export-pdf', compact('result'));
        return $pdf->download('hasil_quiz_'.$result->participant_name.'.pdf');
    }
}
