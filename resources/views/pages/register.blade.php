@extends('components/layout')

@section('title', 'Регистрация')

@section('content')
    <div class="form-wrapper container">
        <form action="/register" method="POST">
            <h1 class="form-title">Создать аккаунт</h1>
            <p class="form-subtitle">Начните свой путь к идеальной форме уже сегодня</p>

            <div class="form-group">
                <label for="surname" class="form-label">Фамилия<span class="required_input">*</span></label>
                <input type="text" id="surname" name="surname" class="form-input" placeholder="Иванов" value="{{ old('surname') }}">
                @error('surname')
                    <p class="error"> {{$message}}</p>
                @enderror
            </div>
            <div class="form-group">
                <label for="name" class="form-label">Имя<span class="required_input">*</span></label>
                <input type="text" id="name" name="name" class="form-input" placeholder="Иван" value="{{ old('name') }}">
                @error('name')
                    <p class="error"> {{$message}}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Электронная почта<span class="required_input">*</span></label>
                <input type="email" id="email" name="email" class="form-input" placeholder="hello@example.com" value="{{ old('email') }}">
                @error('email')
                    <p class="error"> {{$message}}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Пароль</label>
                <input type="password" id="password" name="password" class="form-input" placeholder="••••••••">
                @error('password')
                    <p class="error"> {{$message}}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Повторите пароль</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-input"
                    placeholder="••••••••">
                @error('password_confirmation')
                    <p class="error"> {{$message}}</p>
                @enderror
            </div>

            <div class=" form-group">
                <input type="checkbox" id="terms" name="agreement" class="checkbox-input">
                <label for="agreement" class="checkbox-label">
                    Я согласен с <a href="/policy">Политикой конфиденциальности</a>
                </label>
                 @error('agreement')
                    <p class="error"> {{$message}}</p>
                @enderror
            </div>

            <button type="submit" class="btn-primary">Зарегистрироваться</button>

            <p class="form-link">Если у вас уже есть аккаунт, то <a href="/login">войдите</a></p>
        </form>
    </div>
@endsection