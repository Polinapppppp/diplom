@extends('components/layout')

@section('title', 'Редактировать тренировку')

@section('content')
    {{-- Передаем ошибки и старые значения в JS --}}
    <script>
        const validationErrors = @json($errors->getBag('default')->getMessages());
        const oldInputValues = @json(old('exercises', [])); 
    </script>

    <div class="form-wrapper container">
        <form action="/edit-workout/{{ $workout->id }}/update" method="POST" id="workoutForm" enctype="multipart/form-data">
            @csrf

            <h1 class="form-title">Редактировать тренировку</h1>
            <p class="form-subtitle">Измените состав и параметры занятий</p>

            <div class="form-group">
                <label class="form-label">Обложка тренировки</label>
                <input type="file" name="image" id="workoutImage" class="form-input"
                    accept="image/jpeg,image/png,image/jpg,image/webp">
                <p style="font-size: 12px; color: #888; margin-top: 4px;">JPG, PNG, WEBP до 2 МБ</p>

                {{-- Предпросмотр изображения --}}
                <div id="imagePreview" style="margin-top: 12px; display: none;">
                    <img id="previewImg" src="" alt="Предпросмотр"
                        style="max-width: 200px; border-radius: var(--radius16); border: 1px solid #eee;">
                    <button type="button" id="removeImage"
                        style="margin-top: 8px; font-size: 12px; color: #ef4444; background: none; border: none; cursor: pointer;">✕
                        Удалить изображение</button>
                </div>

                @error('image') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Название <span class="required_input">*</span></label>
                <input type="text" name="title" class="form-input" value="{{ old('title', $workout->title) }}">
                @error('title') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Описание <span class="required_input">*</span></label>
                <textarea name="description" class="form-input"
                    style="min-height:80px;resize:vertical;">{{ old('description', $workout->description) }}</textarea>
                @error('description') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Ориентировочное время (мин)</label>
                <input type="number" name="estimated_duration" class="form-input"
                    value="{{ old('estimated_duration', $workout->estimated_duration) }}" min="1" placeholder="45">
                @error('estimated_duration') <p class="error">{{ $message }}</p> @enderror
            </div>

            <hr style="border:0;border-top:1px solid #eee;margin:24px 0;">

            {{-- Динамические упражнения --}}
            <h3 class="form-title" style="font-size:20px;margin-bottom:16px;">Состав тренировки</h3>
            <div id="exercisesList"></div>

            <button type="button" class="btn btn--secondary" onclick="addExerciseRow()"
                style="width:auto;margin-bottom:24px;">
                + Добавить упражнение
            </button>

            @error('exercises') <p class="error" style="margin-bottom:12px;">{{ $message }}</p> @enderror

            <button type="submit" class="btn-primary">Сохранить изменения</button>
            <p class="form-link"><a href="/admin-workouts">← Вернуться к списку</a></p>
        </form>
    </div>

    <template id="exerciseRowTemplate">
        <div class="exercise-row"
            style="background:#f9f9f9;padding:16px;border-radius:var(--radius16);margin-bottom:12px;border:1px solid #eee;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                <span style="font-weight:600;color:#555;">Упражнение #<span class="row-index">1</span></span>
                <button type="button" class="btn-icon btn-icon--delete" onclick="removeRow(this)">✕</button>
            </div>

            <div class="form-row" style="margin-bottom:12px;">
                <div class="form-group" style="margin:0;">
                    <label class="form-label">Упражнение <span class="required_input">*</span></label>
                    <select name="exercises[__INDEX__][exercise_id]" class="form-input exercise-select"
                        data-key="exercise_id" onchange="updateExerciseType(this)">
                        <option value="">-- Выберите --</option>
                        @foreach($exercises as $ex)
                            <option value="{{ $ex->id }}" data-type="{{ $ex->type }}">{{ $ex->name }}</option>
                        @endforeach
                    </select>
                    <span class="dynamic-error" data-key="exercise_id"></span>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="margin:0;">
                    <label class="form-label target-label">Значение <span class="required_input">*</span></label>
                    <input type="number" name="exercises[__INDEX__][target_value]" class="form-input" placeholder="12"
                        data-key="target_value">
                    <span class="dynamic-error" data-key="target_value"></span>
                </div>
                <div class="form-group" style="margin:0;">
                    <label class="form-label">Отдых (сек) <span class="required_input">*</span></label>
                    <input type="number" name="exercises[__INDEX__][rest_time_sec]" class="form-input" placeholder="60"
                        data-key="rest_time_sec">
                    <span class="dynamic-error" data-key="rest_time_sec"></span>
                </div>
            </div>
        </div>
    </template>

    <script>
        let rowIndex = 0;
        const list = document.getElementById('exercisesList');
        const template = document.getElementById('exerciseRowTemplate');

        function addExerciseRow(data = null) {
            rowIndex++;
            const clone = template.content.cloneNode(true);
            const row = clone.querySelector('.exercise-row');

            row.querySelectorAll('[name]').forEach(el => {
                el.name = el.name.replace('__INDEX__', rowIndex - 1);
            });
            row.querySelector('.row-index').textContent = rowIndex;

            const idx = rowIndex - 1;

            ['exercise_id', 'target_value', 'rest_time_sec'].forEach(field => {
                const errorKey = `exercises.${idx}.${field}`;
                const span = row.querySelector(`.dynamic-error[data-key="${field}"]`);
                const input = row.querySelector(`[data-key="${field}"]`);

                if (validationErrors[errorKey]?.[0]) {
                    if (span) {
                        span.textContent = validationErrors[errorKey][0];
                        span.classList.add('error');
                    }
                    if (input) input.classList.add('form-input--error');
                }

                if (input && oldInputValues[idx]?.[field] !== undefined) {
                    input.value = oldInputValues[idx][field];
                }
            });

            if (data) {
                const select = row.querySelector('.exercise-select');
                const targetInput = row.querySelector('[name$="[target_value]"]');
                const restInput = row.querySelector('[name$="[rest_time_sec]"]');

                if (select) select.value = data.exercise_id;
                if (targetInput) targetInput.value = data.target_value;
                if (restInput) restInput.value = data.rest_time_sec;

                if (data.type) {
                    updateExerciseType(select, data.type);
                }
            }

            list.appendChild(row);
        }

        function removeRow(btn) {
            btn.closest('.exercise-row').remove();
            reindexRows();
        }

        function reindexRows() {
            rowIndex = 0;
            document.querySelectorAll('.exercise-row').forEach(row => {
                rowIndex++;
                row.querySelector('.row-index').textContent = rowIndex;
                row.querySelectorAll('[name]').forEach(el => {
                    const m = el.name.match(/exercises\[(\d+)\]\[(\w+)\]/);
                    if (m) el.name = `exercises[${rowIndex - 1}][${m[2]}]`;
                });
            });
        }

        function updateExerciseType(select, forcedType = null) {
            const row = select.closest('.exercise-row');
            const type = forcedType || select.options[select.selectedIndex]?.dataset.type;

            if (!type) return;

            const label = row.querySelector('.target-label');
            const input = row.querySelector('[name$="[target_value]"]');

            if (type === 'time') {
                label.textContent = 'Время (сек)';
                input.placeholder = '30';
            } else {
                label.textContent = 'Повторения';
                input.placeholder = '12';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {

            @if(isset($workout) && $workout->exercises->isNotEmpty())
                @foreach($workout->exercises as $ex)
                    addExerciseRow({
                        exercise_id: {{ $ex->id }},
                        target_value: {{ $ex->pivot->target_time ?? $ex->pivot->target_reps }},
                        rest_time_sec: {{ $ex->pivot->rest_time_sec }},
                        type: '{{ $ex->type }}' // Тип нужен, чтобы правильно подписать поле (Время/Повторы)
                    });
                @endforeach
            @else
                addExerciseRow();
            @endif
            });
    </script>
@endsection