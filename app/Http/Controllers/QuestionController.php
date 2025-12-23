<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\QuestionExport;


class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $quizs = Quiz::all();

        //with() : memanggil detail relasi, tidak hanya angka di id saja
        //isi with() dari function relasi di model
        $questions = Question::with(['quiz'])->get();
        return view('user.question.index', compact('quizs', 'questions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'quiz_id' => 'required',
            'question' => 'required',
            //karna option_text array, yang divalidasi isi itemnya menggunakan (.*)
            'option_text.*' => 'required',
            'is_correct.*' => 'nullable|boolean',
        ]);


        //memberikan nilai default
        $option_text = $request->option_text ?? [];
        $is_correct_raw = $request->is_correct ?? [];

        // mengecek benar salah (kalo di blade di bagian checkboxnya apakah di ceklis atau tidak)
        $is_correct = [];
        foreach ($option_text as $index => $option) {
            //isset : mengecek dulu apakah data itu ada sebelum lanjut
            $is_correct[$index] = isset($is_correct_raw[$index]) ? 1 : 0;

        }

        if (!in_array(1, $is_correct)) {
        return redirect()->back()->with(['jawaban' => 'Minimal harus ada 1 jawaban benarnya']);
        }

        //updateOrCreate([1],[2]) : mengecek berdasarkan array 1 , jika ada maka update array 2, jika tidak ada tambahkan data array dari array 1 dan 2
        //create() : langsung membuat data baru
        $createData = Question::create([
            'quiz_id' => $request->quiz_id,
            'question' => $request->question,
            //jam menggabungkan sebelum dan baru dari proses diatas
            'option_text' => $request->option_text,
            'is_correct' => $is_correct,
        ]);

        if($createData){
            return redirect()->route('user.questions.index')->with('success', 'Berhasil menambahkan data!');
        }else{
            return  redirect()->back()->with('error', 'Gagal! coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Question $question)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Question $question)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Question $question, $id)
    {
        //
        //(Request $request, $id) : Request $reqest (ambil data forum), $id ambil parameter placeholder {$id} dari route
        $request->validate([
            'quiz_id' => 'required',
            'question' => 'required',
            //karna option_text array, yang divalidasi isi itemnya menggunakan (.*)
            'option_text.*' => 'required',
            'is_correct.*' => 'nullable|boolean',
        ]);

        //memberikan nilai default
        $option_text = $request->option_text ?? [];
        $is_correct_raw = $request->is_correct ?? [];

        // mengecek benar salah (kalo di blade di bagian checkboxnya apakah di ceklis atau tidak)
        $is_correct = [];
        foreach ($option_text as $index => $option) {
            //isset : mengecek dulu apakah data itu ada sebelum lanjut
            $is_correct[$index] = isset($is_correct_raw[$index]) ? 1 : 0;
        }

        $question = question::find($id);

        //where("id", $id) -> sebelum diupdate wajib cari datanya, untuk mencarinya salah satunya dengan where
        //format-> where('field_di_fillable', $sumber data)
        $updateData = $question->update([
            'quiz_id' => $request->quiz_id,
            'question' => $request->question,
            //jam menggabungkan sebelum dan baru dari proses diatas
            'option_text' => $request->option_text,
            'is_correct' => $is_correct,
        ]);

        if ($updateData) {
            return redirect()->route('user.questions.index')->with('success', 'Berhasil mengubah data!');
        }else {
            return redirect()->back()->with('error', "Silahkan coba lagi");
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Question $question, $id)
    {
        //
        $question = question::find($id);

        $deleteData = $question->delete();
        if($deleteData){
            return redirect()->route('user.questions.index')->with('success', 'Berhasil menghapus data pertanyaan!');
        }else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }
    }

    public function trash()
    {
        $questionTrash = Question::onlyTrashed()->get();
        return view('user.question.trash', compact('questionTrash'));
    }

    public function restore($id)
    {
        $question = Question::onlyTrashed()->find($id);
        // restore() : mengembalikan
        $question->restore();
        return redirect()->route('user.questions.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $question = Question::onlyTrashed()->find($id);
        // forceDelete() -> menghapus data secara permanent
        $question->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus permanent!');
    }

    public function export()
    {
        //
        //
        $fileName = "data-pertanyaan.xlsx";
        //
        return Excel::download(new QuestionExport, $fileName);
    }
}

