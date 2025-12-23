<?php

namespace App\Http\Controllers;

use App\Models\Result;
use Illuminate\Http\Request;


class ResultController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $historys = Result::with('quiz')->latest()->get();
        return view('admin.history.index', compact('historys'));
    }

    

    public function chart()
    {
        // mengambil data dari table result kolom created_at yang tidak kosong
        $results = Result::whereNotNull('created_at')
            ->get()
            // mengelompokan berdasarkan tanggal
            // fn : mengubah format created_at menjadi string
            ->groupBy(fn($result) => $result->created_at->format('Y-m-d'));

        return response()->json([
            'labels' => $results->keys()->toArray(),
            'data'   => $results->map->count()->values()->toArray(),
        ]);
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
    }

    /**
     * Display the specified resource.
     */
    public function show(Result $result)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Result $result)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Result $result)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Result $result, $id)
    {
        //
        $result = Result::find($id);

        $deleteData = $result->delete();
        if($deleteData){
            return redirect()->route('admin.historys.index')->with('success', 'Berhasil menghapus data pertanyaan!');
        }else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }
    }

    public function trash()
    {
        $resultTrash = Result::onlyTrashed()->get();
        return view('admin.history.trash', compact('resultTrash'));
    }

    public function restore($id)
    {
        $result = Result::onlyTrashed()->find($id);
        // restore() : mengembalikan
        $result->restore();
        return redirect()->route('admin.historys.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $result = Result::onlyTrashed()->find($id);
        // forceDelete() -> menghapus data secara permanent
        $result->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus permanent!');
    }
}
