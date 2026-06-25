@extends('components/layout')

@section('title', 'Создать достижение')

@section('content')
    <div class="form-wrapper container">
        <form action="/create-achievement" method="POST">
            @csrf

            <h1 class="form-title">Новое достижение</h1>
            <p class="form-subtitle">Заполните информацию о достижении</p>

            <!-- Иконка -->
            <div class="form-group">
                <label class="form-label">Иконка <span class="required_input">*</span></label>

                <!-- Селектор с иконками -->
                <select name="icon" id="iconSelect" class="form-input" style="font-size: 16px;">
                    <optgroup label="🏆 Достижения и награды">
                        <option value="trophy" data-icon="trophy">🏆 Трофей</option>
                        <option value="medal" data-icon="medal">🏅 Медаль</option>
                        <option value="award" data-icon="award">🎖️ Награда</option>
                        <option value="star" data-icon="star">⭐ Звезда</option>
                        <option value="crown" data-icon="crown">👑 Корона</option>
                    </optgroup>

                    <optgroup label="🔥 Активность и энергия">
                        <option value="fire" data-icon="fire">🔥 Огонь</option>
                        <option value="bolt" data-icon="bolt">⚡ Молния</option>
                        <option value="running" data-icon="running">🏃 Бег</option>
                    </optgroup>

                    <optgroup label="💪 Сила и спорт">
                        <option value="dumbbell" data-icon="dumbbell">🏋️ Гантеля</option>
                        <option value="dumbbell" data-icon="dumbbell">💪 Бицепс</option>
                        <option value="heart-pulse" data-icon="heart-pulse">❤️ Пульс</option>
                        <option value="stopwatch" data-icon="stopwatch">⏲️ Таймер</option>
                    </optgroup>

                    <optgroup label="🎯 Цели и прогресс">
                        <option value="target" data-icon="target">🎯 Мишень</option>
                        <option value="bullseye" data-icon="bullseye">🎯 Яблочко</option>
                        <option value="chart-line" data-icon="chart-line">📈 График</option>
                        <option value="flag-checkered" data-icon="flag-checkered">🏁 Финиш</option>
                    </optgroup>

                    <optgroup label="⏰ Время">
                        <option value="clock" data-icon="clock">⏰ Часы</option>
                        <option value="calendar" data-icon="calendar">📅 Календарь</option>
                        <option value="calendar-check" data-icon="calendar-check">✅ Отмеченный день</option>
                        <option value="hourglass" data-icon="hourglass">⏳ Песочные часы</option>
                    </optgroup>

                    <optgroup label="🎁 Прочее">
                        <option value="gift" data-icon="gift">🎁 Подарок</option>
                        <option value="rocket" data-icon="rocket">🚀 Ракета</option>
                        <option value="gem" data-icon="gem">💎 Кристалл</option>
                        <option value="lightbulb" data-icon="lightbulb">💡 Лампочка</option>
                        <option value="heart" data-icon="heart">❤️ Сердце</option>
                    </optgroup>
                </select>

                <p style="font-size: 12px; color: #888; margin-top: 8px;">
                    Выберите иконку из списка.
                </p>

                @error('icon') <p class="error">{{ $message }}</p> @enderror
            </div>

            <!-- Название -->
            <div class="form-group">
                <label class="form-label">Название <span class="required_input">*</span></label>
                <input type="text" name="name" class="form-input" value="{{ old('name') }}"
                    placeholder="Например: Первые 10" maxlength="255">
                @error('name') <p class="error">{{ $message }}</p> @enderror
            </div>

            <!-- Описание -->
            <div class="form-group">
                <label class="form-label">Описание <span class="required_input">*</span></label>
                <textarea name="description" class="form-input" style="min-height:80px; resize:vertical;"
                    placeholder="Что нужно сделать для получения">{{ old('description') }}</textarea>
                @error('description') <p class="error">{{ $message }}</p> @enderror
            </div>

            <!-- Требуемое количество -->
            <div class="form-group">
                <label class="form-label">Требуемое количество <span class="required_input">*</span></label>
                <input type="number" name="count" class="form-input" value="{{ old('count', 1) }}" min="1" max="1000"
                    placeholder="10">
                <p style="font-size: 12px; color: #888; margin-top: 4px;">
                    Сколько раз нужно выполнить действие для получения достижения
                </p>
                @error('count') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Тип условия <span class="required_input">*</span></label>
                <select name="condition_type" id="conditionType" class="form-input" onchange="updateCountHint()">
                    <option value="completed_workouts" {{ old('condition_type') == 'completed_workouts' ? 'selected' : '' }}>
                        Всего завершённых тренировок
                    </option>
                    <option value="streak_days" {{ old('condition_type') == 'streak_days' ? 'selected' : '' }}>
                        Дней тренировок подряд
                    </option>
                    <option value="early_morning" {{ old('condition_type') == 'early_morning' ? 'selected' : '' }}>
                        Тренировок до 09:00
                    </option>
                    <option value="unique_programs" {{ old('condition_type') == 'unique_programs' ? 'selected' : '' }}>
                        Уникальных программ тренировок
                    </option>
                </select>
                <p style="font-size: 12px; color: #888; margin-top: 4px;" id="countHint">
                    Сколько раз нужно выполнить действие.
                </p>
            </div>

            <script>
                function updateCountHint() {
                    const type = document.getElementById('conditionType').value;
                    const hint = document.getElementById('countHint');
                    const hints = {
                        'completed_workouts': 'Общее количество завершённых тренировок.',
                        'streak_days': 'Сколько дней подряд нужно тренироваться без пропусков.',
                        'early_morning': 'Сколько раз нужно начать тренировку до 9 утра.',
                        'unique_programs': 'Сколько разных программ из каталога нужно попробовать.'
                    };
                    hint.textContent = hints[type] || '';
                }
            </script>

            <div class="form-group">
                <label class="form-label">Цвет карточки</label>
                <div style="display: flex; gap: 12px; align-items: center;">
                    <input type="color" name="color" id="colorPicker" class="form-input"
                        value="#{{ substr(md5(rand()), 0, 6) }}"
                        style="width: 60px; height: 42px; padding: 2px; cursor: pointer;">

                    <input type="text" id="colorHex" class="form-input"
                        style="flex-grow: 1; background: #f9f9f9; color: #666;">

                    <button type="button" class="btn btn--secondary" onclick="randomizeColor()"
                        style="width: auto; padding: 10px 16px;">
                        🎲 Случайный
                    </button>
                </div>
                <p style="font-size: 12px; color: #888; margin-top: 4px;">
                    Выберите цвет или нажмите "Случайный" для генерации яркого оттенка.
                </p>
            </div>

            <script>
                const colorPicker = document.getElementById('colorPicker');
                const colorHex = document.getElementById('colorHex');
                const colorPreview = document.getElementById('colorPreview');

                function isValidHex(hex) {
                    return /^#[0-9A-Fa-f]{6}$/i.test(hex);
                }

                function updatePreview() {
                    if (colorPicker && colorPreview) {
                        colorPreview.style.background = colorPicker.value;
                    }
                }

                if (colorPicker && colorHex) {
                    colorPicker.addEventListener('input', function () {
                        colorHex.value = this.value;
                        updatePreview();
                    });
                }

                if (colorHex && colorPicker) {
                    colorHex.addEventListener('input', function () {
                        let value = this.value.trim();

                        // Если пользователь ввёл 6 символов без #, добавляем #
                        if (value && !value.startsWith('#') && /^[0-9A-Fa-f]{6}$/i.test(value)) {
                            value = '#' + value;
                            this.value = value;
                        }

                        // Если HEX валидный, обновляем color picker и превью
                        if (isValidHex(value)) {
                            colorPicker.value = value;
                            updatePreview();
                        } else if (value === '') {
                            // Пустое поле - ничего не делаем
                        } else {
                            // Невалидный ввод - подсвечиваем ошибку
                            this.style.borderColor = '#ef4444';
                            setTimeout(() => {
                                this.style.borderColor = '';
                            }, 1500);
                        }
                    });
                }

                function randomizeColor() {
                    let r, g, b;
                    do {
                        r = Math.floor(Math.random() * 256);
                        g = Math.floor(Math.random() * 256);
                        b = Math.floor(Math.random() * 256);
                    } while ((r + g + b) / 3 < 100); // Исключаем слишком тёмные цвета

                    const hex = "#" + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1).toUpperCase();

                    if (colorPicker) colorPicker.value = hex;
                    if (colorHex) colorHex.value = hex;
                    updatePreview();
                }

                function updateCountHint() {
                    const type = document.getElementById('conditionType').value;
                    const hint = document.getElementById('countHint');
                    const hints = {
                        'completed_workouts': 'Общее количество завершённых тренировок.',
                        'streak_days': 'Сколько дней подряд нужно тренироваться без пропусков.',
                        'early_morning': 'Сколько раз нужно начать тренировку до 9 утра.',
                        'unique_programs': 'Сколько разных программ из каталога нужно попробовать.'
                    };
                    hint.textContent = hints[type] || 'Сколько раз нужно выполнить действие.';
                }

                window.addEventListener('DOMContentLoaded', function () {
                    randomizeColor();

                    const conditionType = document.getElementById('conditionType');
                    if (conditionType) {
                        conditionType.addEventListener('change', updateCountHint);
                    }
                });
            </script>

            <button type="submit" class="btn-primary">Создать достижение</button>
            <p class="form-link"><a href="/admin-achievements">← Вернуться к списку</a></p>
        </form>
    </div>
@endsection