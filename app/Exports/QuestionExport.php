<?php

namespace App\Exports;

use App\Models\Question;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings; // buat bikin th
use Maatwebsite\Excel\Concerns\WithMapping; // buat bikin td

class QuestionExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //menentukan data yang akan dimunculkan di excel
        return Question::orderBy('created_at', 'ASC')->get();  //all : semua, limit : beberapa , orderBy : terbaru-terlama
    }

    //menentukan th
    public function headings(): array
    {
        return ["No", 'Quiz', 'Pertanyaan', 'Pilihan'];
    }

    //menentukan td
    public function map($question): array
    {
        return [
            //menambahkan $key diatas dari 1 dst
            ++$this->key,
            $question->quiz->title,
            $question->question,
            is_array($question->option_text) ? implode(', ', $question->option_text) : $question->option_text
        ];
    }
}
