@extends('layouts.app')

@section('title', 'Тестирование по ОБЖ')

@section('content')
<div class="question-card">
    <div class="progress mb-4">
        <div class="progress-bar" role="progressbar" style="width: {{ ($question_number / $total_questions) * 100 }}%"></div>
    </div>
    
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted mb-0">Вопрос {{ $question_number }} из {{ $total_questions }}</p>
        <span class="badge bg-info">ОБЖ</span>
    </div>
    
    <div class="alert alert-secondary">
        <small><strong>📚 Тема:</strong> Основы безопасности жизнедеятельности</small>
    </div>
    
    <h3 class="mb-4">{{ $question->question }}</h3>
    
    <form method="POST" action="{{ route('test.submit') }}">
        @csrf
        <input type="hidden" name="question_id" value="{{ $question->id }}">
        
        <div class="options">
            @foreach($question->options as $index => $option)
            <div class="mb-2">
                <input type="radio" class="btn-check" name="answer" id="option{{ $index }}" value="{{ $index }}" required>
                <label class="btn btn-outline-primary btn-option" for="option{{ $index }}">
                    <span class="option-letter">{{ chr(65 + $index) }})</span> {{ $option }}
                </label>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-4">
            <button type="submit" class="btn btn-success btn-lg px-5">
                @if($question_number == $total_questions)
                ✅ Завершить тест
                @else
                Далее →
                @endif
            </button>
        </div>
    </form>
</div>

<style>
.option-letter {
    font-weight: bold;
    margin-right: 8px;
    color: #495057;
}
.btn-option {
    text-align: left;
    padding: 12px 20px;
    border-radius: 8px;
}
.btn-option:hover {
    transform: translateY(-2px);
    transition: all 0.2s;
}
</style>
@endsection