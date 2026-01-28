<?php

namespace Database\Seeders;

use App\Models\TestQuestion;
use Illuminate\Database\Seeder;

class TestQuestionsSeeder extends Seeder
{
    public function run()
    {
        $questions = [
            [
                'question' => 'Столица России?',
                'options' => ['Москва', 'Санкт-Петербург', 'Казань', 'Новосибирск'],
                'correct_answer' => 0,
            ],
            [
                'question' => 'Сколько планет в Солнечной системе?',
                'options' => ['7', '8', '9', '10'],
                'correct_answer' => 1,
            ],
            [
                'question' => 'Кто написал "Евгений Онегин"?',
                'options' => ['Лев Толстой', 'Александр Пушкин', 'Федор Достоевский', 'Михаил Лермонтов'],
                'correct_answer' => 1,
            ],
            [
                'question' => 'Сколько будет 2 + 2 × 2?',
                'options' => ['6', '8', '4', '10'],
                'correct_answer' => 0,
            ],
            [
                'question' => 'Какой химический элемент обозначается как O?',
                'options' => ['Золото', 'Кислород', 'Олово', 'Осмий'],
                'correct_answer' => 1,
            ],
            [
                'question' => 'Какой год считается годом основания Древнего Рима?',
                'options' => ['1000 до н.э.', '753 до н.э.', '500 до н.э.', '27 до н.э.'],
                'correct_answer' => 1,
            ],
            [
                'question' => 'Сколько цветов у радуги?',
                'options' => ['5', '6', '7', '8'],
                'correct_answer' => 2,
            ],
            [
                'question' => 'Кто открыл закон всемирного тяготения?',
                'options' => ['Альберт Эйнштейн', 'Исаак Ньютон', 'Галилео Галилей', 'Никола Тесла'],
                'correct_answer' => 1,
            ],
            [
                'question' => 'Самая большая планета Солнечной системы?',
                'options' => ['Земля', 'Сатурн', 'Юпитер', 'Нептун'],
                'correct_answer' => 2,
            ],
            [
                'question' => 'Столица Франции?',
                'options' => ['Лондон', 'Берлин', 'Париж', 'Мадрид'],
                'correct_answer' => 2,
            ],
        ];

        foreach ($questions as $question) {
            TestQuestion::create($question);
        }
    }
}