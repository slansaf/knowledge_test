<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['first_name', 'last_name', 'class', 'score', 'completed_at'];

    protected $casts = [
        'completed_at' => 'datetime', // Добавляем кастинг для даты
    ];

    public function answers()
    {
        return $this->hasMany(StudentAnswer::class);
    }

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    // Проверяет, прошел ли студент тест
    public function hasCompletedTest()
    {
        return !is_null($this->completed_at);
    }

    // Вычисляет и сохраняет результат теста
    public function calculateAndSaveScore()
    {
        $correctAnswers = $this->answers()->where('is_correct', true)->count();
        $totalQuestions = $this->answers()->count();
        
        // Вычисляем процент
        $score = $totalQuestions > 0 ? round(($correctAnswers / $totalQuestions) * 100) : 0;
        
        $this->update([
            'score' => $score,
            'completed_at' => now(),
        ]);
        
        return $score;
    }

    // Получаем дату завершения в формате
    public function getCompletedAtFormattedAttribute()
    {
        return $this->completed_at ? $this->completed_at->format('d.m.Y H:i') : null;
    }
}
