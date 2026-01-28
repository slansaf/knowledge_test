@extends('layouts.app')

@section('title', 'Тестирование')

@section('content')
<div class="question-card">
    <div class="progress mb-4">
        <div class="progress-bar" role="progressbar" style="width: {{ ($question_number / $total_questions) * 100 }}%"></div>
    </div>
    <p class="text-end text-muted">Вопрос {{ $question_number }} из {{ $total_questions }}</p>
    
    <h3 class="mb-4">{{ $question->question }}</h3>
    
    <form method="POST" action="{{ route('test.submit') }}">
        @csrf
        <input type="hidden" name="question_id" value="{{ $question->id }}">
        
        <div class="options">
            @foreach($question->options as $index => $option)
            <div class="mb-2">
                <input type="radio" class="btn-check" name="answer" id="option{{ $index }}" value="{{ $index }}" required>
                <label class="btn btn-outline-primary btn-option" for="option{{ $index }}">
                    {{ $option }}
                </label>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-4">
            <button type="submit" class="btn btn-success btn-lg">
                @if($question_number == $total_questions)
                Завершить тест
                @else
                Следующий вопрос
                @endif
            </button>
        </div>
    </form>
</div>
@endsection