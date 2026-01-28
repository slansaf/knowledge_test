@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<div class="question-card">
    <div class="alert alert-info">
        <h5 class="alert-heading">📌 Важная информация</h5>
        <p class="mb-0">• Каждый ученик может пройти тест только один раз<br>
           • Результаты сохраняются в базе данных<br>
           • Тест состоит из 15 случайных вопросов по ОБЖ<br>
           • Вопросы подбираются в соответствии с вашим классом</p>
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
            <select class="form-select" id="class" name="class" required>
                <option value="">Выберите класс</option>
                <option value="7">7 класс</option>
                <option value="8">8 класс</option>
                <option value="9">9 класс</option>
                <option value="10">10 класс</option>
                <option value="11">11 класс</option>
            </select>
            <small class="text-muted">Вам будут предложены вопросы, соответствующие вашему классу</small>
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-primary btn-lg">Начать тест (15 вопросов)</button>
            <a href="{{ route('statistics') }}" class="btn btn-outline-secondary btn-lg ms-2">Статистика</a>
        </div>
        <p class="text-muted text-center mt-3">
            <small>* Обязательные поля</small>
        </p>
    </form>
</div>
@endsection