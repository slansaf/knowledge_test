@extends('layouts.app')

@section('title', 'Статистика тестирования по ОБЖ')

@section('content')
<div class="results-card">
    <h2 class="text-center mb-4">📈 Статистика тестирования по ОБЖ</h2>
    
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Всего студентов</h5>
                    <h2 class="display-4">{{ $totalStudents }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Средний балл</h5>
                    <h2 class="display-4">{{ $averageScore }}%</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Вопросов в тесте</h5>
                    <h2 class="display-4">15</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Всего вопросов в БД</h5>
                    <h2 class="display-4">{{ \App\Models\TestQuestion::count() }}</h2>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Статистика по классам -->
    @if($byClass->isNotEmpty())
    <div class="mb-4">
        <h4 class="mb-3">📊 Статистика по классам:</h4>
        <div class="row">
            @foreach($byClass as $classStat)
            <div class="col-md-2 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">{{ $classStat->class }} класс</h5>
                        <h4 class="mb-2">{{ round($classStat->avg_score, 1) }}%</h4>
                        <p class="card-text mb-0">
                            <small>{{ $classStat->count }} учеников</small>
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
    
    <div class="mb-4">
        <h4 class="mb-3">🏆 Топ-10 студентов:</h4>
        <div class="list-group">
            @foreach($topStudents as $index => $student)
            <div class="list-group-item">
                <div class="d-flex w-100 justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">
                            @if($index == 0)🥇 
                            @elseif($index == 1)🥈 
                            @elseif($index == 2)🥉 
                            @else
                            {{ $index + 1 }}.
                            @endif
                            {{ $student->full_name }}
                        </h5>
                        <p class="mb-1">Класс: {{ $student->class }}</p>
                        <small class="text-muted">Прошел: {{ $student->completed_at_formatted }}</small>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-primary rounded-pill fs-5">{{ $student->score }}%</span>
                        <div class="mt-1">
                            <small>{{ $student->answers->where('is_correct', true)->count() }}/15 правильных</small>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    
    <div class="text-center mt-4">
        <a href="{{ route('registration') }}" class="btn btn-primary">Вернуться на главную</a>
    </div>
</div>
@endsection