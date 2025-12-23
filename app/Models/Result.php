<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Result extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'quiz_id',
        'participant_name',
        'score',
        'total_questions',
        'answers',
    ];

    protected $casts = [
        'answers' => 'array', // supaya bisa simpan JSON
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

}
