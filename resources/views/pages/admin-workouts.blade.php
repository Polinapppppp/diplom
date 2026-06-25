@extends('components/layout')

@section('title', 'Управление тренировками')

@section('content')
    <section class="admin__inner container">
        <header class="admin__inner__header">
            <h1 class="admin__inner__title"><a href="/admin" class="breadcrumbs">Админ-панель ></a> Тренировки</h1>
            <a href="/create-workout" class="btn dark--btn">+ Создать тренировку</a>
        </header>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="admin-tabs">
            <button type="button" class="admin-tab {{ !request()->has('trashed') ? 'active' : '' }}" 
                    onclick="window.location.href='/admin-workouts'">
                Активные тренировки
            </button>
            <button type="button" class="admin-tab {{ request()->has('trashed') ? 'active' : '' }}" 
                    onclick="window.location.href='/admin-workouts?trashed=1'">
                Удаленные
            </button>
        </div>

        <div class="admin-table-wrapper">
            @if($workouts->count() > 0)
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Название</th>
                            <th>Описание</th>
                            <th>Длительность</th>
                            <th>Упражнений</th>
                            <th class="admin-table__cell--right">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($workouts as $workout)
                            <tr>
                                <td>
                                    <span class="admin-table__name">{{ $workout->title }}</span>
                                    @if($workout->trashed())
                                        <span class="badge badge-warning">(удалена)</span>
                                    @endif
                                </span>
                                </span></td>
                                <td>{{ Str::limit($workout->description, 50) }}</span></td>
                                <td>{{ $workout->estimated_duration ? $workout->estimated_duration . ' мин' : '—' }}</span></td>
                                <td><span class="admin-tag">{{ $workout->exercises_count }}</span></span></td>
                                <td class="admin-table__cell--right">
                                    <div class="admin-table__actions">
                                        <a href="/edit-workout/{{ $workout->id }}" class="btn-icon btn-icon--edit" title="Редактировать">✎</a>
                                        
                                        @if($workout->trashed())
                                            <button type="button" class="btn-icon btn-icon--restore" title="Восстановить"
                                                onclick="openRestoreModal({{ $workout->id }}, '{{ addslashes($workout->title) }}')">
                                                ↻
                                            </button>
                                        @else
                                            <button type="button" class="btn-icon btn-icon--delete" title="Удалить"
                                                onclick="openDeleteModal({{ $workout->id }}, '{{ addslashes($workout->title) }}')">🗑</button>
                                        @endif
                                    </div>
                                </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="admin-pagination">{{ $workouts->links() }}</div>
            @else
                <div class="admin-empty">
                    <p class="admin-empty__text">
                        @if(request()->has('trashed'))
                            Корзина пуста
                        @else
                            Тренировки не найдены
                        @endif
                    </p>
                    @if(!request()->has('trashed'))
                        <a href="/create-workout" class="btn dark--btn">Создать первую тренировку</a>
                    @endif
                </div>
            @endif
        </div>
    </section>

    <!-- Модальное окно удаления -->
    <div id="deleteModal" class="modal" hidden>
        <div class="modal__overlay" onclick="closeDeleteModal()"></div>
        <div class="modal__content">
            <div class="modal__header">
                <h3 class="modal__title">Подтвердите удаление</h3>
                <button type="button" class="modal__close" onclick="closeDeleteModal()">&times;</button>
            </div>
            <div class="modal__body">
                <p>Удалить тренировку <strong id="modalWorkoutName"></strong>?</p>
                <p class="modal__warning">Тренировка будет перемещена в корзину. Её можно будет восстановить.</p>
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
                <p>Восстановить тренировку <strong id="restoreWorkoutName"></strong>?</p>
                <p>Тренировка снова появится в каталоге.</p>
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
            document.getElementById('deleteForm').action = '/admin-workouts/' + id + '/delete';
            document.getElementById('modalWorkoutName').textContent = name;
            document.getElementById('deleteModal').hidden = false;
            document.body.style.overflow = 'hidden';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').hidden = true;
            document.body.style.overflow = '';
        }

        function openRestoreModal(id, name) {
            document.getElementById('restoreForm').action = '/admin-workouts/' + id + '/restore';
            document.getElementById('restoreWorkoutName').textContent = name;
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