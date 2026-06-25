@extends('components/layout')

@section('title', 'Добавить упражнение')

@section('content')
    <div class="form-wrapper container">
        <form action="/create-exercise/store" method="POST">
            @csrf

            <h1 class="form-title">Новое упражнение</h1>
            <p class="form-subtitle">Заполните информацию для добавления в каталог</p>

            <div class="form-group">
                <label for="name" class="form-label">Название упражнения <span class="required_input">*</span></label>
                <input type="text" id="name" name="name" class="form-input" placeholder="Например: Приседания со штангой"
                    value="{{ old('name') }}">
                @error('name') <p class="error">{{ $message }}</p> @enderror
            </div>

            <!-- Группа мышц и Оборудование (в две колонки) -->
            <div class="form-row">
                <div class="form-group">
                    <label for="muscle_group" class="form-label">Группа мышц <span class="required_input">*</span></label>
                    <select id="muscle_group" name="muscle_group" class="form-input">
                        <option value="">Выберите...</option>
                        <option value="chest" {{ old('muscle_group') == 'chest' ? 'selected' : '' }}>Грудь</option>
                        <option value="back" {{ old('muscle_group') == 'back' ? 'selected' : '' }}>Спина</option>
                        <option value="legs" {{ old('muscle_group') == 'legs' ? 'selected' : '' }}>Ноги</option>
                        <option value="shoulders" {{ old('muscle_group') == 'shoulders' ? 'selected' : '' }}>Плечи</option>
                        <option value="arms" {{ old('muscle_group') == 'arms' ? 'selected' : '' }}>Руки</option>
                        <option value="core" {{ old('muscle_group') == 'core' ? 'selected' : '' }}>Пресс</option>
                        <option value="cardio" {{ old('muscle_group') == 'cardio' ? 'selected' : '' }}>Кардио</option>
                    </select>
                    @error('muscle_group') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="equipment" class="form-label">Оборудование</label>
                    <select id="equipment" name="equipment" class="form-input">
                        <option value="">Выберите...</option>
                        <option value="bodyweight" {{ old('equipment') == 'bodyweight' ? 'selected' : '' }}>Собственный вес
                        </option>
                        <option value="dumbbell" {{ old('equipment') == 'dumbbell' ? 'selected' : '' }}>Гантели</option>
                        <option value="barbell" {{ old('equipment') == 'barbell' ? 'selected' : '' }}>Штанга</option>
                        <option value="machine" {{ old('equipment') == 'machine' ? 'selected' : '' }}>Тренажёр</option>
                        <option value="resistance_band" {{ old('equipment') == 'resistance_band' ? 'selected' : '' }}>Эспандер
                        </option>
                        <option value="kettlebell" {{ old('equipment') == 'kettlebell' ? 'selected' : '' }}>Гиря</option>
                    </select>
                </div>
            </div>

            <!-- Сложность и Тип выполнения -->
            <div class="form-row">
                <div class="form-group">
                    <label for="difficulty" class="form-label">Уровень сложности <span
                            class="required_input">*</span></label>
                    <select id="difficulty" name="difficulty" class="form-input">
                        <option value="beginner" {{ old('difficulty', 'beginner') == 'beginner' ? 'selected' : '' }}>Новичок
                        </option>
                        <option value="intermediate" {{ old('difficulty') == 'intermediate' ? 'selected' : '' }}>Средний
                        </option>
                        <option value="advanced" {{ old('difficulty') == 'advanced' ? 'selected' : '' }}>Продвинутый</option>
                    </select>
                    @error('difficulty') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Тип выполнения <span class="required_input">*</span></label>
                    <div style="display: flex; gap: 20px; align-items: center; height: 42px;">
                        <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                            <input type="radio" name="type" value="reps" {{ old('type', 'reps') == 'reps' ? 'checked' : '' }}
                                style="accent-color: var(--text); cursor: pointer;" onchange="toggleExerciseType()">
                            <span style="font-size: 14px;">Повторения</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                            <input type="radio" name="type" value="time" {{ old('type') == 'time' ? 'checked' : '' }}
                                style="accent-color: var(--text); cursor: pointer;" onchange="toggleExerciseType()">
                            <span style="font-size: 14px;">Время</span>
                        </label>
                    </div>
                    @error('type') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Единое поле для значения -->
            <div class="form-group">
                <label for="default_value" class="form-label">
                    <span id="value-label">Целевое количество повторений</span>
                    <span class="required_input">*</span>
                </label>

                <input type="number" id="default_value" name="default_value" class="form-input"
                    value="{{ old('default_value') }}" placeholder="Например: 12">

                <p style="font-size: 12px; color: #888; margin-top: 4px;" id="value-hint">
                    Рекомендуемое значение по умолчанию
                </p>
                @error('default_value') <p class="error">{{ $message }}</p> @enderror
            </div>

            <!-- Время отдыха -->
            <div class="form-group">
                <label for="rest_time" class="form-label">Время отдыха после подхода (сек) <span
                        class="required_input">*</span></label>
                <input type="number" id="rest_time" name="rest_time" class="form-input" value="{{ old('rest_time', 60) }}"
                    min="0" max="300" placeholder="60">
                <p style="font-size: 12px; color: #888; margin-top: 4px;">Рекомендуемый отдых между подходами</p>
                @error('rest_time') <p class="error">{{ $message }}</p> @enderror
            </div>

            <!-- Описание техники -->
            <div class="form-group">
                <label for="description" class="form-label">Описание техники <span class="required_input">*</span></label>
                <textarea id="description" name="description" class="form-input"
                    style="min-height: 120px; resize: vertical;"
                    placeholder="Пошаговая инструкция: 1) Исходное положение... 2) Движение... 3) Возврат...">{{ old('description') }}</textarea>
                @error('description') <p class="error">{{ $message }}</p> @enderror
            </div>

            <!-- Рекомендации -->
            <div class="form-group">
                <label for="recomendations" class="form-label">Рекомендации и типичные ошибки</label>
                <textarea id="recomendations" name="recomendations" class="form-input"
                    style="min-height: 80px; resize: vertical;"
                    placeholder="На что обратить внимание, частые ошибки...">{{ old('recomendations') }}</textarea>
                @error('recomendations') <p class="error">{{ $message }}</p> @enderror
            </div>

            <!-- Медиа (видео) -->
            <div class="form-group">
                <label for="media" class="form-label">Ссылка на видео <span class="required_input">*</span></label>
                <input type="url" id="media" name="media" class="form-input" value="{{ old('media') }}"
                    placeholder="https://rutube.ru/video/...">
                <p style="font-size: 12px; color: #888; margin-top: 4px;">URL изображения с техникой выполнения</p>
                @error('media') <p class="error">{{ $message }}</p> @enderror
            </div>

            <!-- Кнопки -->
            <button type="submit" class="btn-primary">Создать упражнение</button>
            <p class="form-link"><a href="/admin-exercises">← Вернуться к списку</a></p>
        </form>
    </div>

    <script>
        function toggleExerciseType() {
            const type = document.querySelector('input[name="type"]:checked').value;
            const label = document.getElementById('value-label');
            const input = document.getElementById('default_value');
            const hint = document.getElementById('value-hint');

            if (type === 'time') {
                label.textContent = 'Целевое время (секунды)';
                input.placeholder = 'Например: 30';
                hint.textContent = 'Рекомендуемая длительность по умолчанию';
            } else {
                label.textContent = 'Целевое количество повторений';
                input.placeholder = 'Например: 12';
                hint.textContent = 'Рекомендуемое значение по умолчанию';
            }
        }

        document.addEventListener('DOMContentLoaded', toggleExerciseType);
    </script>
@endsection