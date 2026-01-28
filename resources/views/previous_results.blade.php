@extends('layouts.app')

@section('title', 'Результаты прошлого теста')

@section('content')
<div class="results-card">
    <div class="alert alert-info">
        <h4 class="alert-heading">📋 Вы уже проходили этот тест!</h4>
        <p class="mb-0">Ваши результаты были сохранены ранее.</p>
    </div>
    
    <h2 class="text-center mb-4">📊 Результаты прошлого тестирования</h2>
    
    <div class="text-center mb-4">
        <h3>{{ $student->full_name }}</h3>
        <p class="text-muted">Класс: {{ $student->class }}</p>
        <p class="text-muted">Дата прохождения: {{ $student->completed_at_formatted }}</p>
    </div>
    
    <div class="card text-center mb-4">
        <div class="card-body">
            <h5 class="card-title">Ваш результат</h5>
            <h1 class="display-1">{{ $percentage }}%</h1>
            <p class="card-text">
                Правильных ответов: <strong>{{ $correctAnswers }}</strong> из {{ $totalQuestions }}
            </p>
        </div>
    </div>
    
    <div class="detailed-results">
        <h4 class="mb-3">Детальные результаты:</h4>
        @foreach($answers as $answer)
        <div class="card mb-2">
            <div class="card-body">
                <h6 class="card-title">{{ $answer->question->question }}</h6>
                <p class="card-text">
                    Ваш ответ: <span class="{{ $answer->is_correct ? 'text-success' : 'text-danger' }}">
                        {{ $answer->question->options[$answer->selected_answer] }}
                    </span>
                    @if(!$answer->is_correct)
                    <br>
                    Правильный ответ: <span class="text-success">
                        {{ $answer->question->options[$answer->question->correct_answer] }}
                    </span>
                    @endif
                </p>
            </div>
        </div>
        @endforeach
    </div>
    
    <div class="text-center mt-4">
        <a href="{{ route('registration') }}" class="btn btn-primary">Вернуться на главную</a>
        <a href="{{ route('statistics') }}" class="btn btn-outline-secondary ms-2">Посмотреть статистику</a>
    </div>
</div>
@endsection