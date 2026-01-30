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

    // Получить случайные вопросы для конкретного класса
    public static function getRandomQuestions($grade = null, $limit = 20)
    {
        // Если класс не указан, возвращаем общие вопросы
        if (!$grade) {
            return self::whereNull('grade')
                ->inRandomOrder()
                ->limit($limit)
                ->get();
        }

        // Сначала получаем вопросы для указанного класса
        $classQuestions = self::where('grade', $grade)
            ->inRandomOrder()
            ->limit($limit)
            ->get();

        // Если не хватает вопросов для класса
        if ($classQuestions->count() < $limit) {
            $needed = $limit - $classQuestions->count();
            
            // Добавляем общие вопросы
            $generalQuestions = self::whereNull('grade')
                ->whereNotIn('id', $classQuestions->pluck('id')->toArray())
                ->inRandomOrder()
                ->limit($needed)
                ->get();
            
            $classQuestions = $classQuestions->merge($generalQuestions);
        }

        return $classQuestions;
    }
}