@extends('components/layout')

@section('title', 'Управление упражнениями')

@section('content')
    <section class="admin__inner container">

        <header class="admin__inner__header">
            <h1 class="admin__inner__title"><a href="/admin" class="breadcrumbs">Админ-панель ></a> Упражнения</h1>
            <a href="/create-exercise" class="btn dark--btn">
                + Добавить упражнение
            </a>
        </header>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Панель фильтров -->
        <form class="admin-filters" method="GET" action="/admin-exercises">
            @csrf
            <div class="admin-filters__grid">
                <div class="filter-group">
                    <label class="filter-group__label">Поиск</label>
                    <input type="text" name="search" class="filter-group__input" placeholder="Название упражнения..."
                        value="{{ request('search') }}">
                </div>

                <div class="filter-group">
                    <label class="filter-group__label">Группа мышц</label>
                    <select name="muscle_group" class="filter-group__select">
                        <option value="">Все</option>
                        <option value="chest" {{ request('muscle_group') == 'chest' ? 'selected' : '' }}>Грудь</option>
                        <option value="back" {{ request('muscle_group') == 'back' ? 'selected' : '' }}>Спина</option>
                        <option value="legs" {{ request('muscle_group') == 'legs' ? 'selected' : '' }}>Ноги</option>
                        <option value="shoulders" {{ request('muscle_group') == 'shoulders' ? 'selected' : '' }}>Плечи
                        </option>
                        <option value="arms" {{ request('muscle_group') == 'arms' ? 'selected' : '' }}>Руки</option>
                        <option value="core" {{ request('muscle_group') == 'core' ? 'selected' : '' }}>Пресс</option>
                        <option value="cardio" {{ request('muscle_group') == 'cardio' ? 'selected' : '' }}>Кардио</option>
                    </select>
                </div>

                <div class="filter-group filter-group--actions">
                    <button type="submit" class="btn btn-primary">Поиск</button>
                    <a href="/admin-exercises" class="btn btn-secondary" title="Сбросить">Сбросить</a>
                </div>
            </div>
        </form>

        <div class="admin-table-wrapper">
            @if($exercises->count() > 0)
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Название</th>
                            <th>Группа мышц</th>
                            <th>Оборудование</th>
                            <th>Тип</th>
                            <th>Сложность</th>
                            <th class="admin-table__cell--right">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($exercises as $exercise)
                            <tr>
                                <td>
                                    <span class="admin-table__name">{{ $exercise->name }}</span>
                                </td>

                                <!-- Стало (чисто и понятно) -->
                                <td>{{ $exercise->muscle_group_ru }}</td>
                                <td>{{ $exercise->equipment_ru }}</td>
                                <td>
                                    <span class="admin-tag admin-tag--{{ $exercise->type }}">
                                        {{ $exercise->type_ru === 'Время' ? '⏱ Время' : '🔁 Повторы' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="admin-tag admin-tag--{{ $exercise->difficulty }}">
                                        {{ $exercise->difficulty_ru }}
                                    </span>
                                </td>
                                <td class="admin-table__cell--right">
                                    <div class="admin-table__actions">
                                        <a href="/edit-exercise/{{ $exercise->id }}" class="btn-icon btn-icon--edit"
                                            title="Редактировать">✎</a>
                                        <button type="button" class="btn-icon btn-icon--delete" title="Удалить"
                                            onclick="openDeleteModal({{ $exercise->id }}, '{{ addslashes($exercise->name) }}')">
                                            🗑
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div id="deleteModal" class="modal" hidden>
                    <div class="modal__overlay" onclick="closeDeleteModal()"></div>
                    <div class="modal__content">

                        <div class="modal__header">
                            <h3 class="modal__title">Подтвердите удаление</h3>
                            <button type="button" class="modal__close" onclick="closeDeleteModal()">&times;</button>
                        </div>

                        <div class="modal__body">
                            <p>Вы действительно хотите удалить упражнение <strong id="modalExerciseName"></strong>?</p>
                        </div>

                        <div class="modal__footer">
                            <button type="button" class="btn btn--secondary" onclick="closeDeleteModal()">Отмена</button>

                            <form id="deleteForm" method="POST" action="">
                                @csrf
                                <button type="submit" class="btn btn--danger">Да, удалить</button>
                            </form>
                        </div>

                    </div>
                </div>
                <script>
                    function openDeleteModal(id, name) {
                        const form = document.getElementById('deleteForm');
                        form.action = '/admin-exercises/' + id + '/delete';

                        document.getElementById('modalExerciseName').textContent = name;

                        const modal = document.getElementById('deleteModal');
                        modal.hidden = false;
                        document.body.style.overflow = 'hidden';
                    }

                    function closeDeleteModal() {
                        const modal = document.getElementById('deleteModal');
                        modal.hidden = true;
                        document.body.style.overflow = '';
                    }

                    document.addEventListener('keydown', function (e) {
                        if (e.key === 'Escape') closeDeleteModal();
                    });

                    document.getElementById('deleteModal').addEventListener('click', function (e) {
                        if (e.target === this) closeDeleteModal();
                    });
                </script>
                <!-- Пагинация -->
                <div class="admin-pagination">
                    {{ $exercises->withQueryString()->links() }}
                </div>
            @else
                <div class="admin-empty">
                    <p class="admin-empty__text">Упражнения не найдены</p>
                    <a href="/create-exercise" class="btn dark--btn">Создать первое упражнение</a>
                </div>
            @endif
        </div>

    </section>
@endsection