@extends('components/layout')

@section('title', 'Вход в аккаунт')

@section('content')
    <div class="form-wrapper container">
        <form action="/login" method="POST">
            <h1 class="form-title">Вход в аккаунт</h1>
            <p class="form-subtitle">Начните свой путь к идеальной форме уже сегодня</p>

            <div class="form-group">
                <label for="email" class="form-label">Электронная почта <span class="required_input">*</span></label>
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

            <button type="submit" class="btn-primary">Вход</button>

            <p class="form-link">Если у вас еще нет аккаунта, то <a href="/register">зарегистрируйтесь</a></p>
        </form>
    </div>
@endsection