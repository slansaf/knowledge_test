@extends('layouts.app')

@section('title', 'Статистика')

@section('content')
<div class="results-card">
    <h2 class="text-center mb-4">📈 Статистика тестирования</h2>
    
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Всего студентов</h5>
                    <h2 class="display-4">{{ $totalStudents }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Средний балл</h5>
                    <h2 class="display-4">{{ $averageScore }}%</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Лучший результат</h5>
                    <h2 class="display-4">
                        @if($topStudents->isNotEmpty())
                        {{ $topStudents->first()->score }}%
                        @else
                        -
                        @endif
                    </h2>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mb-4">
        <h4 class="mb-3">🏆 Топ-5 студентов:</h4>
        <div class="list-group">
            @foreach($topStudents as $index => $student)
            <div class="list-group-item">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1">{{ $index + 1 }}. {{ $student->full_name }}</h5>
                    <span class="badge bg-primary rounded-pill">{{ $student->score }}%</span>
                </div>
                <p class="mb-1">Класс: {{ $student->class }}</p>
                <small class="text-muted">Прошел: {{ $student->completed_at_formatted }}</small>
            </div>
            @endforeach
        </div>
    </div>
    
    <div class="table-responsive">
        <h4 class="mb-3">📋 Все результаты:</h4>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>ФИО</th>
                    <th>Класс</th>
                    <th>Балл</th>
                    <th>Дата</th>
                    <th>Правильно</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $index => $student)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $student->full_name }}</td>
                    <td>{{ $student->class }}</td>
                    <td>
                        <span class="badge bg-{{ $student->score >= 80 ? 'success' : ($student->score >= 60 ? 'warning' : 'danger') }}">
                            {{ $student->score }}%
                        </span>
                    </td>
                    <td>{{ $student->completed_at_formatted }}</td>
                    <td>
                        {{ $student->answers->where('is_correct', true)->count() }} из {{ $student->answers->count() }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="text-center mt-4">
        <a href="{{ route('registration') }}" class="btn btn-primary">Вернуться на главную</a>
    </div>
</div>
@endsection