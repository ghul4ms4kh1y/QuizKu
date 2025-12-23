<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Quiz extends Model
{
    //
    use SoftDeletes;

    protected $fillable = ['title', 'cover', 'description'];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($quiz) {
            // kalo quiz dihapus quiz bakal ke softdelets , tapi question hapus permanent
            $quiz->questions()->forceDelete();
        });
    }

}
