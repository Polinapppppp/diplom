@extends('components/layout')

@section('title', 'Тренировки')

@section('content')
    <section style="background-image: url({{asset('assets/images/banners/banner2.png')}});" class="banner_main flex_row">
        <div class="banner__content container">
            <div class="breadcrumbs_banner_content">
                <nav class="breadcrumbs" aria-label="Хлебные крошки">
                    <ol class="breadcrumbs__list">
                        <li class="breadcrumbs__item">
                            <a class="breadcrumbs__link" href="/">Главная</a>
                        </li>
                        &nbsp;
                        <li class="breadcrumbs__separator">/</li>
                        &nbsp;
                        <li class="breadcrumbs__item">
                            <a class="breadcrumbs__link" href="/workouts">Тренировки</a>
                        </li>
                    </ol>
                </nav>

                <h1 class="cases_title_h1">Тренировки</h1>
            </div>
        </div>
    </section>

    <section class="section text_block__v1 container top_mar_64 btm_pad">
        <div class="title_content gap_10">
            <p class="subtitle">Очередь за Вами</p>
            <h2 class="title">Выбери свою тренировку</h2>
        </div>

        <div class="text_block__v3--cards flex_column gap_16 grid-2">
            @forelse($workouts as $workout)
                <div class="text_block__v3--card" style="background-image: url({{ asset('storage/' . $workout->image) }});"
                    onclick="window.location.href='/workout-single/{{ $workout->id }}'">

                    <div class="text_block__v3--content">
                        <div class="text_block__v3_main_info">
                            <h3 class="tag">{{ $workout->title }}</h3>
                            <a href="/workout-single/{{ $workout->id }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 50 50" fill="none"
                                    class="start_workout">
                                    <foreignObject x="-9" y="-9" width="68" height="68">
                                        <div xmlns="http://www.w3.org/1999/xhtml"
                                            style="clip-path:url(#bgblur_0_284_76_clip_path);height:100%;width:100%">
                                        </div>
                                    </foreignObject>
                                    <rect data-figma-bg-blur-radius="9" width="50" height="50" rx="25" fill="#2c2c2c"
                                        class="start_workout_bg" />
                                    <path
                                        d="M19.0081 18.6682C18.9506 17.1297 20.5802 16.1059 21.9413 16.8254L33.6813 23.0309C35.0424 23.7503 35.1143 25.6735 33.8106 26.4925L22.5665 33.5569C21.2629 34.3759 19.5614 33.4766 19.504 31.938L19.0081 18.6682Z"
                                        fill="#F9F4CC" class="start_workout_polygon" />
                                    <defs>
                                        <clipPath id="bgblur_0_284_76_clip_path" transform="translate(9 9)">
                                            <rect width="50" height="50" rx="25" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </a>
                        </div>

                        <div class="text_block__v3_full_info">
                            <h3>{{ $workout->title }}</h3>
                            <p style="color: #fff; margin: 12px 0 20px; opacity: 0.9;">
                                {{ Str::limit($workout->description, 100) }}
                            </p>

                            @auth
                                @php
                                    $userStatus = $userTodayLogs[$workout->id] ?? null;

                                    $logId = null;
                                    if ($userStatus) {
                                        $logId = \App\Models\TrainingLog::where('user_id', Auth::id())
                                            ->where('workout_id', $workout->id)
                                            ->whereDate('scheduled_date', now()->toDateString())
                                            ->value('id');
                                    }
                                @endphp

                                @if($userStatus === 'in_progress' && $logId)
                                    <a href="/workout-session/{{ $logId }}" class="light--btn text_block__v3_full_info-btn"
                                        onclick="event.stopPropagation();">
                                        ▶ Продолжить тренировку
                                    </a>

                                @elseif($userStatus === 'planned' && $logId)
                                    <form action="/training-logs/{{ $logId }}/start" method="POST" style="display:inline;"
                                        onclick="event.stopPropagation();">
                                        @csrf
                                        <button type="submit" class="light--btn text_block__v3_full_info-btn">
                                            ▶ Запустить тренировку
                                        </button>
                                    </form>

                                @elseif($userStatus === 'completed')
                                    <span class="light--btn text_block__v3_full_info-btn" style="opacity: 0.7; cursor: default;"
                                        onclick="event.stopPropagation();">
                                        ✓ Выполнена сегодня
                                    </span>

                                @else
                                    <form action="{{ route('workouts.start-now', ['id' => $workout->id]) }}" method="POST"
                                        style="display:inline;" onclick="event.stopPropagation();">
                                        @csrf
                                        <button type="submit" class="light--btn text_block__v3_full_info-btn" title="Начать тренировку">
                                            ▶ Запустить тренировку
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="light--btn text_block__v3_full_info-btn"
                                    onclick="event.stopPropagation();">
                                    ▶ Запустить тренировку
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @empty
                <p>Тренировок пока нет.</p>
            @endforelse
        </div>
        <div class="admin-pagination">{{ $workouts->links() }}</div>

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