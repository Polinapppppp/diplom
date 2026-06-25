@extends('components/layout')

@section('title', 'Редактировать профиль')

@section('content')
    <div class="form-wrapper container">
        <form action="/edit-profile/update" method="POST" enctype="multipart/form-data">
            @csrf

            <h1 class="form-title">Редактировать профиль</h1>
            <p class="form-subtitle">Измените личную информацию</p>

            <div class="form-group" style="text-align: center; margin-bottom: 24px;">
                <div style="position: relative; display: inline-block;">
                    @if($user->image)
                        <img src="{{ asset('storage/' . $user->image) }}" alt="Аватар"
                            style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid var(--border);">
                    @else
                        <img src="{{ asset('assets/images/advantages/1.png') }}"
                            style="width: 120px; height: 120px; border-radius: 50%; background: var(--background2); border: 3px solid var(--border); display: flex; align-items: center; justify-content: center; font-size: 48px; color: var(--text-secondary);">
                    @endif

                    <label for="image"
                        style="position: absolute; bottom: 0; right: 0; width: 36px; height: 36px; background: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 3px solid var(--bg);">
                        📷
                    </label>
                    <input type="file" id="image" name="image" accept="image/*" style="display: none;"
                        onchange="previewimage(this)">
                </div>
                @error('image') <p class="error" style="margin-top: 8px;">{{ $message }}</p> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="surname" class="form-label">Фамилия <span class="required_input">*</span></label>
                    <input type="text" id="surname" name="surname" class="form-input" placeholder="Иванов"
                        value="{{ old('surname', $user->surname) }}">
                    @error('surname') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="name" class="form-label">Имя <span class="required_input">*</span></label>
                    <input type="text" id="name" name="name" class="form-input" placeholder="Иван"
                        value="{{ old('name', $user->name) }}">
                    @error('name') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Email --}}
            <div class="form-group">
                <label for="email" class="form-label">Электронная почта <span class="required_input">*</span></label>
                <input type="email" id="email" name="email" class="form-input" placeholder="ivanov@example.com"
                    value="{{ old('email', $user->email) }}">
                @error('email') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="height" class="form-label">Рост (см)</label>
                    <input type="number" id="height" name="height" class="form-input" placeholder="175"
                        value="{{ old('height', $user->height) }}" step="1">
                    @error('height') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="age" class="form-label">Возраст (лет)</label>
                    <input type="number" id="age" name="age" class="form-input" placeholder="25"
                        value="{{ old('age', $user->age) }}">
                    @error('age') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>

            <hr style="margin: 30px 0; border: none; border-top: 1px solid var(--border);">

            <h3 style="margin-bottom: 20px; font-size: 18px;">Смена пароля</h3>
            <p class="form-subtitle" style="margin-bottom: 20px;">Если не хотите менять пароль — оставьте поля пустыми</p>

            <div class="form-row">
                <div class="form-group">
                    <label for="password" class="form-label">Новый пароль</label>
                    <input type="password" id="password" name="password" class="form-input" placeholder="Новый пароль">
                    @error('password') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Подтверждение пароля</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-input"
                        placeholder="Повторите новый пароль">
                </div>
            </div>

            <button type="submit" class="btn-primary">Сохранить изменения</button>
            <p class="form-link"><a href="/profile">← Вернуться в профиль</a></p>
        </form>
    </div>
@endsection

<script>
    function previewimage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const img = document.querySelector('.form-group img');
                if (img) {
                    img.src = e.target.result;
                } else {
                    const div = document.querySelector('.form-group div div');
                    if (div && div.tagName === 'DIV') {
                        div.outerHTML = `<img src="${e.target.result}" alt="Аватар" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid var(--border);">`;
                    }
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>