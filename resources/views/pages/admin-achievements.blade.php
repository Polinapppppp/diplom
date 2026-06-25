@extends('components/layout')

@section('title', 'Управление достижениями')

@section('content')
    <section class="admin__inner container">
        <header class="admin__inner__header">
            <h1 class="admin__inner__title"><a href="/admin" class="breadcrumbs">Админ-панель ></a> Достижения</h1>
            <a href="/create-achievement" class="btn dark--btn">+ Создать достижение</a>
        </header>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="admin-tabs">
            <button type="button" class="admin-tab {{ !request()->has('trashed') ? 'active' : '' }}" 
                    onclick="window.location.href='/admin-achievements'">
                Активные достижения
            </button>
            <button type="button" class="admin-tab {{ request()->has('trashed') ? 'active' : '' }}" 
                    onclick="window.location.href='/admin-achievements?trashed=1'">
                Удаленные
            </button>
        </div>

        <div class="admin-table-wrapper">
            @if($achievements->count() > 0)
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Иконка</th>
                            <th>Название</th>
                            <th>Описание</th>
                            <th>Условие</th>
                            <th>Количество</th>
                            <th class="admin-table__cell--right">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($achievements as $achievement)
                            <tr>
                                <td><i class="fas fa-{{ $achievement->icon }}" style="font-size: 24px; color: {{ $achievement->color }};"></i></td>
                                <td>
                                    {{ $achievement->name }}
                                    @if($achievement->trashed())
                                        <span class="badge badge-warning">(удалено)</span>
                                    @endif
                                </span></td>
                                <td>{{ Str::limit($achievement->description, 40) }}</td>
                                <td>
                                    @switch($achievement->condition_type)
                                        @case('completed_workouts')
                                            Всего тренировок
                                            @break
                                        @case('streak_days')
                                            Дней подряд
                                            @break
                                        @case('early_morning')
                                            Тренировок до 9:00
                                            @break
                                        @case('unique_programs')
                                            Уникальных программ
                                            @break
                                        @default
                                            {{ $achievement->condition_type }}
                                    @endswitch
                                </td>
                                <td>{{ $achievement->count }}</td>
                                <td class="admin-table__cell--right">
                                    <div class="admin-table__actions">
                                        <a href="/edit-achievement/{{ $achievement->id }}" class="btn-icon btn-icon--edit" title="Редактировать">✎</a>
                                        
                                        @if($achievement->trashed())
                                            <button type="button" class="btn-icon btn-icon--restore" title="Восстановить"
                                                onclick="openRestoreModal({{ $achievement->id }}, '{{ addslashes($achievement->name) }}')">
                                                ↻
                                            </button>
                                        @else
                                            <button type="button" class="btn-icon btn-icon--delete" title="Удалить"
                                                onclick="openDeleteModal({{ $achievement->id }}, '{{ addslashes($achievement->name) }}')">🗑</button>
                                        @endif
                                    </div>
                                </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="admin-pagination">{{ $achievements->links() }}</div>
            @else
                <div class="admin-empty">
                    <p class="admin-empty__text">
                        @if(request()->has('trashed'))
                            Корзина пуста
                        @else
                            Достижения не найдены
                        @endif
                    </p>
                </div>
            @endif
        </div>
    </section>

    <div id="deleteModal" class="modal" hidden>
        <div class="modal__overlay" onclick="closeDeleteModal()"></div>
        <div class="modal__content">
            <div class="modal__header">
                <h3 class="modal__title">Подтвердите удаление</h3>
                <button type="button" class="modal__close" onclick="closeDeleteModal()">&times;</button>
            </div>
            <div class="modal__body">
                <p>Удалить достижение <strong id="modalAchievementName"></strong>?</p>
                <p class="modal__warning">Достижение будет перемещено в корзину. Его можно будет восстановить.</p>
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

    <div id="restoreModal" class="modal" hidden>
        <div class="modal__overlay" onclick="closeRestoreModal()"></div>
        <div class="modal__content">
            <div class="modal__header">
                <h3 class="modal__title">Подтвердите восстановление</h3>
                <button type="button" class="modal__close" onclick="closeRestoreModal()">&times;</button>
            </div>
            <div class="modal__body">
                <p>Восстановить достижение <strong id="restoreAchievementName"></strong>?</p>
                <p>Достижение снова появится в списке активных.</p>
            </div>
            <div class="modal__footer">
                <button type="button" class="btn btn--secondary" onclick="closeRestoreModal()">Отмена</button>
                <form id="restoreForm" method="POST" action="">
                    @csrf
                    <button type="submit" class="btn dark--btn">Да, восстановить</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(id, name) {
            document.getElementById('deleteForm').action = '/edit-achievement/' + id + '/delete';
            document.getElementById('modalAchievementName').textContent = name;
            document.getElementById('deleteModal').hidden = false;
            document.body.style.overflow = 'hidden';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').hidden = true;
            document.body.style.overflow = '';
        }

        function openRestoreModal(id, name) {
            document.getElementById('restoreForm').action = '/admin-achievements/' + id + '/restore';
            document.getElementById('restoreAchievementName').textContent = name;
            document.getElementById('restoreModal').hidden = false;
            document.body.style.overflow = 'hidden';
        }

        function closeRestoreModal() {
            document.getElementById('restoreModal').hidden = true;
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDeleteModal();
                closeRestoreModal();
            }
        });
    </script>
@endsection