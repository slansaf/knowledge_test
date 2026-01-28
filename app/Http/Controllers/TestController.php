<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\TestQuestion;
use App\Models\StudentAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TestController extends Controller
{
    // Шаг 1: Регистрация ученика с проверкой
    public function showRegistrationForm()
    {
        return view('registration');
    }

    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'class' => 'required|string|max:20',
        ]);

        // Проверяем, не проходил ли уже тест ученик с такими данными
        $existingStudent = Student::where('first_name', $request->first_name)
            ->where('last_name', $request->last_name)
            ->where('class', $request->class)
            ->first();

        if ($existingStudent) {
            if ($existingStudent->hasCompletedTest()) {
                // Показываем результаты прошлого теста
                session(['student_id' => $existingStudent->id]);
                return redirect()->route('test.previous-results');
            } else {
                // Продолжаем незавершенный тест
                session(['student_id' => $existingStudent->id]);
                return $this->continueTest($existingStudent);
            }
        }

        // Создаем нового студента
        $student = Student::create($request->all());
        
        // Сохраняем ID студента в сессии
        session(['student_id' => $student->id]);

        return redirect()->route('test.start');
    }

    // Продолжение незавершенного теста
    private function continueTest($student)
{
    // Получаем уже отвеченные вопросы
    $answeredQuestions = $student->answers()->pluck('question_id')->toArray();
    
    // Получаем ID всех вопросов из сессии
    $allQuestions = session('questions', []);
    
    // Находим неотвеченные вопросы
    $unansweredQuestions = array_diff($allQuestions, $answeredQuestions);
    
    if (empty($unansweredQuestions)) {
        // Все вопросы отвечены, завершаем тест
        $student->calculateAndSaveScore();
        return redirect()->route('test.results');
    }
    
    // Находим текущий вопрос (первый неотвеченный)
    $currentQuestionIndex = array_search(current($unansweredQuestions), $allQuestions);
    
    // Сохраняем текущий индекс в сессии
    session(['current_question' => $currentQuestionIndex]);
    
    // Получаем текущий вопрос
    $currentQuestionId = $unansweredQuestions[array_key_first($unansweredQuestions)];
    $question = TestQuestion::find($currentQuestionId);
    
    $totalQuestions = count($allQuestions);
    $answeredCount = count($answeredQuestions);
    $currentQuestionNumber = $answeredCount + 1;

    return view('test', [
        'question' => $question,
        'question_number' => $currentQuestionNumber,
        'total_questions' => $totalQuestions,
        'is_continue' => true,
    ]);
}

    // Шаг 2: Начало теста
    public function startTest()
{
    $studentId = session('student_id');
    if (!$studentId) {
        return redirect()->route('registration');
    }

    $student = Student::find($studentId);
    
    // Проверяем, не завершил ли уже студент тест
    if ($student->hasCompletedTest()) {
        return redirect()->route('test.previous-results');
    }

    // Проверяем, есть ли уже отвеченные вопросы
    $answeredQuestions = $student->answers()->pluck('question_id')->toArray();
    
    if (!empty($answeredQuestions)) {
        // Продолжаем тест
        return $this->continueTest($student);
    }

    // Начинаем новый тест с 15 случайными вопросами
    $questions = TestQuestion::getRandomQuestions($student->class, 15);
    
    // Сохраняем прогресс теста
    session([
        'current_question' => 0, 
        'questions' => $questions->pluck('id')->toArray(),
        'selected_grade' => $student->class
    ]);

    return view('test', [
        'question' => $questions->first(),
        'question_number' => 1,
        'total_questions' => $questions->count(),
        'is_continue' => false,
    ]);
}

    // Шаг 3: Обработка ответа
   public function submitAnswer(Request $request)
{
    $request->validate([
        'answer' => 'required|integer',
        'question_id' => 'required|exists:test_questions,id',
    ]);

    $studentId = session('student_id');
    if (!$studentId) {
        return redirect()->route('registration');
    }

    $student = Student::find($studentId);
    
    // Проверяем, не завершил ли уже студент тест
    if ($student->hasCompletedTest()) {
        return redirect()->route('test.previous-results');
    }

    // Проверяем, не отвечал ли уже на этот вопрос
    $existingAnswer = StudentAnswer::where('student_id', $studentId)
        ->where('question_id', $request->question_id)
        ->first();

    if ($existingAnswer) {
        // Обновляем существующий ответ
        $question = TestQuestion::find($request->question_id);
        $existingAnswer->update([
            'selected_answer' => $request->answer,
            'is_correct' => $request->answer == $question->correct_answer,
        ]);
    } else {
        // Сохраняем новый ответ
        $question = TestQuestion::find($request->question_id);
        $isCorrect = $request->answer == $question->correct_answer;

        StudentAnswer::create([
            'student_id' => $studentId,
            'question_id' => $request->question_id,
            'selected_answer' => $request->answer,
            'is_correct' => $isCorrect,
        ]);
    }

    // Обновляем индекс текущего вопроса
    $currentQuestion = session('current_question', 0);
    $questions = session('questions', []);
    $currentQuestion++;

    session(['current_question' => $currentQuestion]);

    // Проверяем, завершен ли тест
    if ($currentQuestion >= count($questions)) {
        // Вычисляем и сохраняем итоговый балл
        $score = $student->calculateAndSaveScore();
        session(['final_score' => $score]);
        
        // Перезагружаем студента с обновленными данными
        $student->refresh();
        
        return redirect()->route('test.results');
    }

    // Получаем следующий вопрос
    $nextQuestionId = $questions[$currentQuestion];
    $question = TestQuestion::find($nextQuestionId);

    $totalQuestions = count($questions);
    $answeredCount = $student->answers()->count();

    return view('test', [
        'question' => $question,
        'question_number' => $answeredCount + 1,
        'total_questions' => $totalQuestions,
        'is_continue' => true,
    ]);
}

    // Шаг 4: Результаты теста (после завершения)
    public function showResults()
    {
        $studentId = session('student_id');
        if (!$studentId) {
            return redirect()->route('registration');
        }

        $student = Student::with('answers.question')->find($studentId);
        
        if (!$student->hasCompletedTest()) {
            return redirect()->route('test.start');
        }

        $answers = $student->answers;
        $score = session('final_score', $student->score);
        
        $correctAnswers = $answers->where('is_correct', true)->count();
        $totalQuestions = $answers->count();

        // Очищаем сессию (кроме student_id для возможного просмотра результатов)
        session()->forget(['current_question', 'questions', 'final_score']);

        return view('results', [
            'student' => $student,
            'answers' => $answers,
            'correctAnswers' => $correctAnswers,
            'totalQuestions' => $totalQuestions,
            'percentage' => $score,
            'is_final' => true,
        ]);
    }

    // Просмотр результатов предыдущего теста
   public function showPreviousResults()
{
    $studentId = session('student_id');
    if (!$studentId) {
        return redirect()->route('registration');
    }

    $student = Student::with('answers.question')->find($studentId);
    
    if (!$student->hasCompletedTest()) {
        return redirect()->route('test.start');
    }

    $answers = $student->answers;
    
    $correctAnswers = $answers->where('is_correct', true)->count();
    $totalQuestions = $answers->count();
    $percentage = $student->score;

    return view('previous_results', [
        'student' => $student,
        'answers' => $answers,
        'correctAnswers' => $correctAnswers,
        'totalQuestions' => $totalQuestions,
        'percentage' => $percentage,
        // Убираем передачу completed_at, так как используем аксессор
    ]);
}

    // Статистика всех студентов
    public function showStatistics()
{
    $students = Student::whereNotNull('completed_at')
        ->orderBy('score', 'desc')
        ->orderBy('completed_at', 'desc')
        ->get();

    $averageScore = Student::whereNotNull('completed_at')->avg('score');
    $totalStudents = Student::whereNotNull('completed_at')->count();
    
    // Группируем по классам
    $byClass = Student::whereNotNull('completed_at')
        ->select('class', DB::raw('COUNT(*) as count'), DB::raw('AVG(score) as avg_score'))
        ->groupBy('class')
        ->orderBy('class')
        ->get();

    $topStudents = Student::whereNotNull('completed_at')
        ->orderBy('score', 'desc')
        ->limit(10)
        ->get();

    return view('statistics', [
        'students' => $students,
        'averageScore' => round($averageScore, 1),
        'totalStudents' => $totalStudents,
        'topStudents' => $topStudents,
        'byClass' => $byClass,
    ]);
}
}