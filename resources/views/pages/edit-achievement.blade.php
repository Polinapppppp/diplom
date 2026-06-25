@extends('components/layout')

@section('title', 'Редактировать достижение')

@section('content')
    <div class="form-wrapper container">
        <form action="/edit-achievement/{{ $achievement->id }}/update" method="POST">
            @csrf

            <h1 class="form-title">Редактировать достижение</h1>
            <p class="form-subtitle">Измените информацию о достижении</p>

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
                        <option value="person-running" data-icon="person-running">🏃 Бегущий человек</option>
                    </optgroup>

                    <optgroup label="💪 Сила и спорт">
                        <option value="dumbbell" data-icon="dumbbell">🏋️ Гантеля</option>
                        <option value="dumbbell" data-icon="dumbbell">💪 Бицепс</option>
                        <option value="heart-pulse" data-icon="heart-pulse">❤️ Пульс</option>
                        <option value="stopwatch" data-icon="stopwatch">⏱️ Секундомер</option>
                        <option value="stopwatch" data-icon="stopwatch">⏲️ Таймер</option>
                    </optgroup>

                    <optgroup label="🎯 Цели и прогресс">
                        <option value="target" data-icon="target">🎯 Мишень</option>
                        <option value="bullseye" data-icon="bullseye">🎯 Яблочко</option>
                        <option value="chart-line" data-icon="chart-line">📈 График</option>
                        <option value="trophy" data-icon="trophy">📊 Диаграмма</option>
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
                <input type="text" name="name" class="form-input" value="{{ old('name', $achievement->name) }}"
                    placeholder="Например: Первые 10" maxlength="255">
                @error('name') <p class="error">{{ $message }}</p> @enderror
            </div>

            <!-- Описание -->
            <div class="form-group">
                <label class="form-label">Описание <span class="required_input">*</span></label>
                <textarea name="description" class="form-input" style="min-height:80px; resize:vertical;"
                    placeholder="Что нужно сделать для получения">{{ old('description', $achievement->description) }}</textarea>
                @error('description') <p class="error">{{ $message }}</p> @enderror
            </div>

            <!-- Требуемое количество -->
            <div class="form-group">
                <label class="form-label">Требуемое количество <span class="required_input">*</span></label>
                <input type="number" name="count" class="form-input" value="{{ old('count', $achievement->count) }}" min="1"
                    max="1000" placeholder="10">
                <p style="font-size: 12px; color: #888; margin-top: 4px;">
                    Сколько раз нужно выполнить действие для получения достижения
                </p>
                @error('count') <p class="error">{{ $message }}</p> @enderror
            </div>
            <!-- Тип условия -->
            <div class="form-group">
                <label class="form-label">Тип условия <span class="required_input">*</span></label>
                <select name="condition_type" id="conditionType" class="form-input" onchange="updateCountHint()">
                    <option value="completed_workouts" {{ old('condition_type', $achievement->condition_type) == 'completed_workouts' ? 'selected' : '' }}>
                        Всего завершённых тренировок
                    </option>
                    <option value="streak_days" {{ old('condition_type', $achievement->condition_type) == 'streak_days' ? 'selected' : '' }}>
                        Дней тренировок подряд
                    </option>
                    <option value="early_morning" {{ old('condition_type', $achievement->condition_type) == 'early_morning' ? 'selected' : '' }}>
                        Тренировок до 09:00
                    </option>
                    <option value="unique_programs" {{ old('condition_type', $achievement->condition_type) == 'unique_programs' ? 'selected' : '' }}>
                        Уникальных программ тренировок
                    </option>
                </select>
                <p style="font-size: 12px; color: #888; margin-top: 4px;" id="countHint">
                    {{ 
                old('condition_type', $achievement->condition_type) === 'streak_days' ? 'Сколько дней подряд нужно тренироваться без пропусков.' :
        (old('condition_type', $achievement->condition_type) === 'early_morning' ? 'Сколько раз нужно начать тренировку до 9 утра.' :
            (old('condition_type', $achievement->condition_type) === 'unique_programs' ? 'Сколько разных программ из каталога нужно попробовать.' :
                'Сколько раз нужно выполнить действие.'))
            }}
                </p>
                @error('condition_type') <p class="error">{{ $message }}</p> @enderror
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
            <!-- Цвет карточки -->
            <div class="form-group">
                <label class="form-label">Цвет карточки</label>
                <div style="display: flex; gap: 12px; align-items: center;">
                    <input type="color" name="color" id="colorPicker" class="form-input"
                        value="{{ old('color', $achievement->color) }}"
                        style="width: 60px; height: 42px; padding: 2px; cursor: pointer;">

                    <input type="text" id="colorHex" class="form-input" value="{{ old('color', $achievement->color) }}"
                        style="flex-grow: 1; background: #f9f9f9; color: #666;">

                    <button type="button" class="btn btn--secondary" onclick="randomizeColor()"
                        style="width: auto; padding: 10px 16px;">
                        🎲 Случайный
                    </button>
                </div>
                <p style="font-size: 12px; color: #888; margin-top: 4px;">
                    Выберите цвет или нажмите "Случайный" для генерации яркого оттенка.
                    <br>Оставьте текущий цвет, если не хотите менять.
                </p>
            </div>

            <!-- Кнопки -->
            <button type="submit" class="btn-primary">Сохранить изменения</button>
            <p class="form-link"><a href="/admin-achievements">← Вернуться к списку</a></p>
        </form>
    </div>

    <script>
        const colorPicker = document.getElementById('colorPicker');
        const colorHex = document.getElementById('colorHex');
        const iconSelect = document.getElementById('iconSelect');

        function isValidHex(hex) {
            return /^#[0-9A-Fa-f]{6}$/.test(hex);
        }

        if (colorPicker && colorHex) {
            colorPicker.addEventListener('input', function () {
                colorHex.value = this.value;
            });
        }

        if (colorHex && colorPicker) {
            colorHex.addEventListener('input', function () {
                let value = this.value.trim();

                if (value && !value.startsWith('#') && /^[0-9A-Fa-f]{6}$/.test(value)) {
                    value = '#' + value;
                    this.value = value;
                }

                if (isValidHex(value)) {
                    colorPicker.value = value;
                } else if (value === '') {
                } else {
                    this.style.borderColor = '#ef4444';
                    setTimeout(() => {
                        this.style.borderColor = '';
                    }, 1500);
                }
            });
        }

        window.addEventListener('DOMContentLoaded', function () {
            if (colorPicker && colorHex) {
                if (colorPicker.value && !colorHex.value) {
                    colorHex.value = colorPicker.value;
                } else if (colorHex.value && !colorPicker.value) {
                    if (isValidHex(colorHex.value)) {
                        colorPicker.value = colorHex.value;
                    }
                }
            }

            if (iconSelect) {
                const savedIcon = "{{ old('icon', $achievement->icon) }}";
                if (savedIcon) {
                    for (let option of iconSelect.options) {
                        if (option.value === savedIcon) {
                            iconSelect.value = savedIcon;
                            break;
                        }
                    }
                }
            }
        });

        function randomizeColor() {
            let r, g, b;
            do {
                r = Math.floor(Math.random() * 256);
                g = Math.floor(Math.random() * 256);
                b = Math.floor(Math.random() * 256);
            } while ((r + g + b) / 3 < 100);

            const hex = "#" + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1).toUpperCase();

            if (colorPicker) colorPicker.value = hex;
            if (colorHex) colorHex.value = hex;
        }
    </script>
@endsection