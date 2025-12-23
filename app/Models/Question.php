<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Question extends Model
{
    //
    use SoftDeletes;

    protected $fillable = ['quiz_id', 'question', 'option_text', 'is_correct'];

    //casts : memastikan format data
    protected function casts() : array
    {
        return[
            //mengubah format migration option_text jadi array
            'option_text' => 'array',
            'is_correct' => 'array',
        ];
    }


    // question pegang posisi kedua , panggil relasi dengan belongsTo
    // quiz pegang posisi pertama dan jenis (one) jadi gunakan tunggal
    public function quiz(){
        return $this->belongsTo(Quiz::class);
    }
}
