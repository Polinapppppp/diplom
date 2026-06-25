@extends('components/layout')

@section('title', 'Создать тренировку')

@section('content')
    <script>
        const validationErrors = @json($errors->getBag('default')->getMessages());
        const oldInputValues = @json(old('exercises', [])); 
    </script>

    <div class="form-wrapper container">
        <form action="/create-workout/store" method="POST" id="workoutForm" enctype="multipart/form-data">
            @csrf

            <h1 class="form-title">Новая тренировка</h1>
            <p class="form-subtitle">Настройте состав и параметры занятий</p>

            {{-- Основные поля --}}
             <div class="form-group">
                <label class="form-label">Обложка тренировки</label>
                <input type="file" name="image" id="workoutImage" class="form-input" accept="image/jpeg,image/png,image/jpg,image/webp">
                <p style="font-size: 12px; color: #888; margin-top: 4px;">JPG, PNG, WEBP до 2 МБ</p>
                
                {{-- Предпросмотр изображения --}}
                <div id="imagePreview" style="margin-top: 12px; display: none;">
                    <img id="previewImg" src="" alt="Предпросмотр" style="max-width: 200px; border-radius: var(--radius16); border: 1px solid #eee;">
                    <button type="button" id="removeImage" style="margin-top: 8px; font-size: 12px; color: #ef4444; background: none; border: none; cursor: pointer;">✕ Удалить изображение</button>
                </div>
                
                @error('image') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Название <span class="required_input">*</span></label>
                <input type="text" name="title" class="form-input" value="{{ old('title') }}">
                @error('title') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Описание <span class="required_input">*</span></label>
                <textarea name="description" class="form-input"
                    style="min-height:80px;resize:vertical;">{{ old('description') }}</textarea>
                @error('description') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Ориентировочное время (мин)</label>
                <input type="number" name="estimated_duration" class="form-input" value="{{ old('estimated_duration') }}"
                    min="1" placeholder="45">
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

            <button type="submit" class="btn-primary">Сохранить тренировку</button>
            <p class="form-link"><a href="/admin-workouts">← Вернуться к списку</a></p>
        </form>
    </div>

    <template id="exerciseRowTemplate">
        <div class="exercise-row">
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

    if (oldInputValues && typeof oldInputValues === 'object' && !Array.isArray(oldInputValues)) {
        const arr = [];
        Object.keys(oldInputValues).forEach(key => {
            const idx = parseInt(key);
            if (!isNaN(idx)) arr[idx] = oldInputValues[key];
        });
        window.oldInputValues = arr.filter(item => item !== undefined);
    } else {
        window.oldInputValues = oldInputValues || [];
    }

    const imageInput = document.getElementById('workoutImage');
    const preview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    const removeBtn = document.getElementById('removeImage');

    if (imageInput) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    alert('Размер файла не должен превышать 2 МБ');
                    this.value = '';
                    return;
                }
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });
    }

    if (removeBtn) {
        removeBtn.addEventListener('click', function() {
            imageInput.value = '';
            preview.style.display = 'none';
            previewImg.src = '';
        });
    }

    let rowIndex = 0;
    const list = document.getElementById('exercisesList');
    const template = document.getElementById('exerciseRowTemplate');

    function addExerciseRow(data = null, index = null) {
        if (index === null) {
            index = rowIndex;
        }
        rowIndex = Math.max(rowIndex, index + 1);

        const clone = template.content.cloneNode(true);
        const row = clone.querySelector('.exercise-row');

        row.querySelectorAll('[name]').forEach(el => {
            el.name = el.name.replace('__INDEX__', index);
        });
        
        row.querySelector('.row-index').textContent = index + 1;

        ['exercise_id', 'target_value', 'rest_time_sec'].forEach(field => {
            const errorKey = `exercises.${index}.${field}`;
            const span = row.querySelector(`.dynamic-error[data-key="${field}"]`);
            const input = row.querySelector(`[data-key="${field}"]`);

            if (validationErrors[errorKey]?.[0]) {
                if (span) {
                    span.textContent = validationErrors[errorKey][0];
                    span.style.display = 'block';
                    span.style.color = '#ef4444';
                    span.style.fontSize = '12px';
                }
                if (input) {
                    input.style.borderColor = '#ef4444';
                    input.classList.add('form-input--error');
                }
            }

            if (input && data?.[field] !== undefined && data[field] !== null) {
                input.value = data[field];
                
                if (field === 'exercise_id' && data.exercise_id) {
                    const selectedOption = input.querySelector(`option[value="${data.exercise_id}"]`);
                    if (selectedOption?.dataset.type) {
                        updateExerciseType(input, selectedOption.dataset.type);
                    }
                }
            }
        });

        list.appendChild(row);
    }

    function removeRow(btn) {
        btn.closest('.exercise-row').remove();
        reindexRows();
    }

    function reindexRows() {
        rowIndex = 0;
        document.querySelectorAll('.exercise-row').forEach(row => {
            row.querySelector('.row-index').textContent = rowIndex + 1;
            row.querySelectorAll('[name]').forEach(el => {
                el.name = el.name.replace(/exercises\[\d+\]/, `exercises[${rowIndex}]`);
            });
            rowIndex++;
        });
    }

    function updateExerciseType(select, forcedType = null) {
        let type = forcedType;
        if (!type && select) {
            const option = select.options[select.selectedIndex];
            if (option) type = option.dataset.type;
        }
        if (!type) return;
        
        const row = select.closest('.exercise-row');
        const label = row.querySelector('.target-label');
        const input = row.querySelector('[name$="[target_value]"]');
        
        if (type === 'time') {
            label.innerHTML = 'Время (сек) <span class="required_input">*</span>';
            input.placeholder = '30';
        } else {
            label.innerHTML = 'Повторения <span class="required_input">*</span>';
            input.placeholder = '12';
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (window.oldInputValues.length > 0) {
            window.oldInputValues.forEach((exerciseData, index) => {
                addExerciseRow(exerciseData, index);
            });
        } else {
            addExerciseRow();
        }
    });
</script>
@endsection