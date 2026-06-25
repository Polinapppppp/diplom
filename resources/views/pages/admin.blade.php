@extends('components/layout')

@section('title', 'Админ-панель')

@section('content')
    <section class="admin-dashboard container">

        <header class="admin-header">
            <h1 class="admin-title">👋 Админ-панель</h1>
            <p class="admin-subtitle">Управление контентом платформы «ФитТрекер»</p>
        </header>

        <div class="admin-grid">

            <article class="admin-card admin-card--blue">
                <div class="admin-card__header">
                    <div class="admin-card__icon">🏋️</div>
                    <div class="admin-card__info">
                        <h3 class="admin-card__title">Упражнения</h3>
                        <span class="admin-card__desc">Каталог упражнений</span>
                    </div>
                </div>

                <p class="admin-card__text">
                    Добавляйте, редактируйте и удаляйте упражнения с описанием техники, изображениями и параметрами
                    выполнения.
                </p>

                <div class="admin-card__actions">
                    <a href="/admin-exercises" class="btn btn-secondary btn--block">
                        Управление упражнениями
                    </a>
                    <a href="/create-exercise" class="btn btn-primary btn--block">
                        + Добавить новое
                    </a>
                </div>
            </article>

            <article class="admin-card admin-card--green">
                <div class="admin-card__header">
                    <div class="admin-card__icon">📋</div>
                    <div class="admin-card__info">
                        <h3 class="admin-card__title">Тренировки</h3>
                        <span class="admin-card__desc">Программы занятий</span>
                    </div>
                </div>

                <p class="admin-card__text">
                    Создавайте готовые программы тренировок, добавляйте упражнения с параметрами и настраивайте порядок
                    выполнения.
                </p>

                <div class="admin-card__actions">
                    <a href="/admin-workouts" class="btn btn-secondary btn--block">
                        Управление тренировками
                    </a>
                    <a href="/create-workout" class="btn btn-primary btn--block">
                        + Создать программу
                    </a>
                </div>
            </article>

            <article class="admin-card admin-card--blue">
                <div class="admin-card__header">
                    <div class="admin-card__icon">🏋️</div>
                    <div class="admin-card__info">
                        <h3 class="admin-card__title">Достижения</h3>
                        <span class="admin-card__desc">Каталог достижений</span>
                    </div>
                </div>

                <p class="admin-card__text">
                    Добавляйте, редактируйте и удаляйте упражнения с описанием техники, изображениями и параметрами
                    выполнения.
                </p>

                <div class="admin-card__actions">
                    <a href="/admin-achievements" class="btn btn-secondary btn--block">
                        Управление достижениями
                    </a>
                    <a href="/create-achievement" class="btn btn-primary btn--block">
                        + Добавить новое
                    </a>
                </div>
            </article>

        </div>

        <section class="admin-stats">
            <h3 class="admin-stats__title">Быстрая статистика</h3>
            <div class="admin-stats__grid">
                <div class="stat-item">
                    <div class="stat-item__value">{{ $stats['exercises'] ?? 0 }}</div>
                    <div class="stat-item__label">Упражнений</div>
                </div>
                <div class="stat-item">
                    <div class="stat-item__value">{{ $stats['workouts'] ?? 0 }}</div>
                    <div class="stat-item__label">Тренировок</div>
                </div>
                <div class="stat-item">
                    <div class="stat-item__value">{{ $stats['users'] ?? 0 }}</div>
                    <div class="stat-item__label">Пользователей</div>
                </div>
                <div class="stat-item">
                    <div class="stat-item__value">{{ $stats['logs'] ?? 0 }}</div>
                    <div class="stat-item__label">Завершённых занятий</div>
                </div>
            </div>
        </section>

    </section>
@endsection