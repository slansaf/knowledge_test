@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<div class="question-card">
    <div class="alert alert-info">
        <h5 class="alert-heading">📌 Важная информация</h5>
        <p class="mb-0">Каждый ученик может пройти тест только один раз. Результаты сохраняются в базе данных.</p>
    </div>
    
    <h2 class="text-center mb-4">📝 Регистрация ученика</h2>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label for="first_name" class="form-label">Имя *</label>
            <input type="text" class="form-control" id="first_name" name="first_name" required>
        </div>
        <div class="mb-3">
            <label for="last_name" class="form-label">Фамилия *</label>
            <input type="text" class="form-control" id="last_name" name="last_name" required>
        </div>
        <div class="mb-4">
            <label for="class" class="form-label">Класс *</label>
            <input type="text" class="form-control" id="class" name="class" required placeholder="Например: 10А">
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-primary btn-lg">Начать тест</button>
            <a href="{{ route('statistics') }}" class="btn btn-outline-secondary btn-lg ms-2">Статистика</a>
        </div>
        <p class="text-muted text-center mt-3">
            <small>* Обязательные поля</small>
        </p>
    </form>
</div>
@endsection