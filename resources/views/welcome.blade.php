@extends('components/layout')

@section('title', 'Главная страница')

@section('content')
    <section style="background-image: url({{asset('assets/images/banners/Image.png')}});" class="banner_main flex_row">
        <div class="banner_main__content container">
            <h1>Отслеживай. Улучшай. Превосходи.</h1>
            <p>Индивидуальный подход, составление графика и видимые изменения в теле</p>
            <a href="/workouts"><button class="light--btn banner_btn">Начать тренировку</button></a>
        </div>
    </section>

    <section class="section text_block__v1 container top_mar_64">
        <div class="text_block__v1--cards flex_column">
            <div class="text_block__v1--content gap_16 grid-3">
                <div class="card span-2">
                    <img class="abs-cover" src="{{ asset('assets/images/advantages/1.jpg') }}" alt="">
                </div>
                <div class="text_block__v1--mini_cards flex_column ">
                    <div class="text_block__v1--card card">
                        <h3 class="text_block__v1_title1">100 тыс.
                            пользователей
                        </h3>
                        <p class="text_block__v1_text1">использующих приложение для удобства составления графика
                            тренировок и отслеживания прогресса в одном месте</p>
                    </div>
                    <div class="text_block__v1--card card-2">
                        <h3 class="text_block__v1_title1">50+
                            упражнений
                        </h3>
                        <p class="text_block__v1_text1">полный спектр тренировочных возможностей на каждую группу мышц</p>
                    </div>
                </div>
            </div>
            <div class="text_block__v1--content gap_16 grid-3">
                <div class="text_block__v1--mini_cards flex_column ">
                    <div class="text_block__v1--card card">
                        <h3 class="text_block__v1_title1">Система
                            достижений
                        </h3>
                        <p class="text_block__v1_text1">комплексная система мотивационного проектирования с цветовыми наградами</p>
                    </div>
                    <div class="text_block__v1--card card-2">
                        <h3 class="text_block__v1_title1">Таймеры
                            упражнений
                        </h3>
                        <p class="text_block__v1_text1">встроенный отсчёт времени выполнения и отдыха с круговым индикатором прогресса</p>
                    </div>
                </div>
                <div class="card span-2">
                    <img class="abs-cover" src="{{ asset('assets/images/advantages/2.jpg') }}" alt="">
                </div>
            </div>
        </div>
    </section>

    <section class="section text_block__v1 container top_mar_64">
        <div class="title_content gap_10">
            <p class="subtitle">Очередь за Вами</p>
            <h2 class="title">Выбери свою тренировку</h2>
        </div>

        <div class="text_block__v3--cards flex_column gap_16 grid-2">
            @forelse($latestWorkouts as $workout)
                <div class="text_block__v3--card" style="background-image: url({{ asset('storage/' . $workout->image) }});"
                    onclick="window.location.href='/workout-single/{{ $workout->id }}'">

                    <div class="text_block__v3--content">
                        <div class="text_block__v3_main_info">
                            <h3 class="tag">{{ $workout->title }}</h3>
                        </div>

                        <div class="text_block__v3_full_info">
                            <h3>{{ $workout->title }}</h3>
                            <p style="color: #fff; margin: 12px 0 20px; opacity: 0.9;">
                                {{ Str::limit($workout->description, 100) }}
                            </p>

                            {{-- 🔍 ПРОВЕРКА: есть ли эта тренировка у пользователя сегодня --}}
                            @php
                                $userStatus = $userTodayLogs[$workout->id] ?? null;
                            @endphp

                            @if($userStatus === 'in_progress')
                                {{-- ✅ Уже в процессе — кнопка "Продолжить" --}}
                                @php
                                    $logId = \App\Models\TrainingLog::where('user_id', Auth::id())
                                        ->where('workout_id', $workout->id)
                                        ->whereDate('scheduled_date', now()->toDateString())
                                        ->where('status', 'in_progress')
                                        ->value('id');
                                @endphp
                                <a href="/workout-session/{{ $logId }}" class="light--btn text_block__v3_full_info-btn">
                                    ▶ Продолжить тренировку
                                </a>

                            @elseif($userStatus === 'planned')
                                {{-- 📅 Уже запланирована — кнопка "Начать" --}}
                                @php
                                    $logId = \App\Models\TrainingLog::where('user_id', Auth::id())
                                        ->where('workout_id', $workout->id)
                                        ->whereDate('scheduled_date', now()->toDateString())
                                        ->where('status', 'planned')
                                        ->value('id');
                                @endphp
                                <form action="/training-logs/{{ $logId }}/start" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="light--btn text_block__v3_full_info-btn">
                                        ▶ Запустить тренировку
                                    </button>
                                </form>

                            @elseif($userStatus === 'completed')
                                {{-- ✅ Уже завершена сегодня — показываем статус --}}
                                <span class="light--btn text_block__v3_full_info-btn" style="opacity: 0.7; cursor: default;">
                                    ✓ Выполнена сегодня
                                </span>

                            @else
                                {{-- 🔘 Тренировки ещё нет — кнопка "Добавить и начать" --}}
                                <form action="{{ route('workouts.start-now', ['id' => $workout->id]) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    <button type="submit" class="light--btn text_block__v3_full_info-btn" title="Начать тренировку">
                                        ▶ Запустить тренировку
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty

            @endforelse
        </div>

        @if($totalWorkouts > 2)
            <div style="text-align: center; margin-top: 24px;">
                <a href="/workouts" class="btn dark--btn btn-catalog">
                    Смотреть все тренировки
                </a>
            </div>
        @endif
    </section>

    <section class="section text_block__v1 container top_mar_64">
        <div class="title_content gap_10">
            <p class="subtitle">Миссия Фиттрекера</p>
            <h2 class="title">Твои тренировки — на календаре</h2>
        </div>
        <div class="text_block__v1--cards flex_column">
            <div class="text_block__v1--content gap_16 grid-3">
                <div class="text_block__v1--card card">
                    <h3 class="text_block__v1_title">ДИНАМИКА ЗАМЕРОВ
                    </h3>
                    <p class="text_block__v1_text">Визуализируй изменения своего тела: графики веса, груди, талии и бёдер помогут наглядно увидеть прогресс от тренировки к тренировке.</p>
                </div>
                <div class="card span-2">
                    <img class="abs-cover" src="{{ asset('assets/images/mission/3.jpg') }}" alt="">
                </div>
            </div>
            <div class="text_block__v1--content gap_16 grid-3">
                <div class="card span-2">
                    <img class="abs-cover" src="{{ asset('assets/images/mission/4.jpg') }}" alt="">
                </div>
                <div class="text_block__v1--card card">
                    <h3 class="text_block__v1_title">ИСТОРИЯ АКТИВНОСТИ
                    </h3>
                    <p class="text_block__v1_text">Все твои тренировки, замеры и достижения в одном месте. Отслеживай свой путь!</p>
                </div>
            </div>
        </div>
    </section>

    <div class="container top_pad btm_pad">
        <section class="section text_block__v2 pad_24"
            style="background-image: url({{ asset('assets/images/form/form.jpg') }});">
            <div class="text_block__v2--content">
                <div class="text_block__v2--title">
                    <h2><span class="form-span">Бесплатный доступ</span> ко всем базовым функциям. <br>
                        Зарегистрируйтесь и стройте прогресс уже сегодня.</h2>
                    <p>Знакомство с интерфейсом, графиками и историей тренировок — бесплатно и без ограничений по времени
                    </p>
                </div>
                <div class="form_buttons gap_24 flex_row">
                    <button class="light--btn form_btn"><a href="/register">Пройти регистрацию</a></button>
                    <button class="dark--btn form_btn"><a href="/how-it-works">Узнать подробности</a></button>
                </div>

            </div>
        </section>
    </div>
@endsection