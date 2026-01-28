<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestQuestion extends Model
{
    use HasFactory;

    protected $fillable = ['question', 'options', 'correct_answer', 'grade'];

    protected $casts = [
        'options' => 'array',
    ];

    public function answers()
    {
        return $this->hasMany(StudentAnswer::class, 'question_id');
    }

    // Scope для фильтрации по классу
    public function scopeForGrade($query, $grade)
    {
        return $query->where(function($q) use ($grade) {
            $q->where('grade', $grade)
              ->orWhereNull('grade')
              ->orWhere('grade', '');
        });
    }

    // Получить случайные вопросы
    public static function getRandomQuestions($grade = null, $limit = 15)
    {
        $query = self::query();
        
        if ($grade) {
            $query->forGrade($grade);
        }
        
        return $query->inRandomOrder()->limit($limit)->get();
    }
}