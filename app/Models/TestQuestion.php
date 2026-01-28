<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestQuestion extends Model
{
     use HasFactory;

    protected $fillable = ['question', 'options', 'correct_answer'];

    protected $casts = [
        'options' => 'array',
    ];

    public function answers()
    {
        return $this->hasMany(StudentAnswer::class, 'question_id');
    }
}
