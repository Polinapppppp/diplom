@extends('components/layout')

@section('title', $workout->title)

@section('content')
    <section style="background-image: url({{ asset('storage/' . $workout->image)}});" class="banner_main flex_row">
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
                        &nbsp;
                        <li class="breadcrumbs__separator">/</li>
                        &nbsp;
                        <li class="breadcrumbs__item">
                            <span class="breadcrumbs__current">{{ $workout->title }}</span>
                        </li>
                    </ol>
                </nav>

                <h1 class="cases_title_h1">{{ $workout->title }}</h1>
                <p class="workout-banner-description">{{ $workout->description }}</p>

                @auth
                    @php
                        $userStatus = $userTodayLog['status'] ?? null;
                        $logId = $userTodayLog['id'] ?? null;
                    @endphp

                    @if($userStatus === 'in_progress' && $logId)
                        <a href="/workout-session/{{ $logId }}" class="light--btn form_btn">
                            ▶ Продолжить тренировку
                        </a>

                    @elseif($userStatus === 'planned' && $logId)
                        <form action="/training-logs/{{ $logId }}/start" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="light--btn form_btn">
                                ▶ Запустить тренировку
                            </button>
                        </form>

                    @elseif($userStatus === 'completed')
                        <span class="light--btn form_btn" style="opacity: 0.7; cursor: default;">
                            ✓ Выполнена сегодня
                        </span>

                    @else
                        <form action="{{ route('workouts.start-now', ['id' => $workout->id]) }}" method="POST"
                            style="display:inline;">
                            @csrf
                            <button type="submit" class="light--btn form_btn">
                                ▶ Запустить тренировку
                            </button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="light--btn form_btn">
                        ▶ Запустить тренировку
                    </a>
                @endauth
            </div>
        </div>
    </section>
    @php
        $muscleGroups = [
            'chest' => 'Грудь',
            'back' => 'Спина',
            'legs' => 'Ноги',
            'shoulders' => 'Плечи',
            'arms' => 'Руки',
            'core' => 'Пресс',
            'cardio' => 'Кардио',
        ];

        $equipmentList = [
            'bodyweight' => 'Собственный вес',
            'dumbbell' => 'Гантели',
            'barbell' => 'Штанга',
            'machine' => 'Тренажёр',
            'resistance_band' => 'Эспандер',
            'kettlebell' => 'Гиря',
        ];

        $difficultyList = [
            'beginner' => 'Новичок',
            'intermediate' => 'Средний',
            'advanced' => 'Продвинутый',
        ];
    @endphp
    <main class="container top_pad workout-detail-page">

        <div class="workout-exercises-list">
            @foreach($workout->exercises as $index => $exercise)
                <article class="exercise-card" id="exercise-{{ $exercise->id }}">
                    <div class="exercise-card__number">№{{ $index + 1 }}</div>

                    <div class="exercise-card__content">
                        <h2 class="exercise-card__title">{{ $exercise->name }}</h2>

                        @if($exercise->media && Str::contains($exercise->media, 'rutube.ru'))
                            @php
                                $videoId = preg_match('/(?:video\/(?:private\/)?|play\/embed\/)([0-9a-f]{32})/i', $exercise->media, $m) ? $m[1] : null;
                                $pKey = preg_match('/[?&]p=([a-zA-Z0-9]+)/', $exercise->media, $m) ? $m[1] : null;
                                $embedUrl = $videoId ? "https://rutube.ru/play/embed/{$videoId}/" . ($pKey ? "?p={$pKey}" : "") : '';
                            @endphp
                            @if($videoId)
                                <div
                                    style="margin-bottom: 16px; border-radius: var(--radius16); overflow: hidden; background: #000; position: relative; padding-top: 56.25%;">
                                    <iframe src="{{ $embedUrl }}" frameborder="0" allow="clipboard-write; autoplay"
                                        webkitallowfullscreen mozallowfullscreen allowfullscreen loading="lazy"
                                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none;">
                                    </iframe>
                                </div>
                            @endif
                        @endif

                        <div class="exercise-card__description">
                            @php
                                $descriptionSentences = preg_split('/(?<=[.!?])\s+/', $exercise->description, -1, PREG_SPLIT_NO_EMPTY);
                            @endphp
                            @if(count($descriptionSentences) > 1)
                                <ol class="exercise-description-list">
                                    @foreach($descriptionSentences as $sentence)
                                        <li>{{ trim($sentence) }}</li>
                                    @endforeach
                                </ol>
                            @else
                                <p>{{ $exercise->description }}</p>
                            @endif

                            @if($exercise->recomendations)
                                @php
                                    $recommendationSentences = preg_split('/(?<=[.!?])\s+/', $exercise->recomendations, -1, PREG_SPLIT_NO_EMPTY);
                                @endphp
                                <div class="exercise-card__tip">
                                    <div class="tip-content">
                                        <strong>💡 Рекомендации:</strong>
                                        @if(count($recommendationSentences) > 1)
                                            <ol class="exercise-tip-list">
                                                @foreach($recommendationSentences as $sentence)
                                                    <li>{{ trim($sentence) }}</li>
                                                @endforeach
                                            </ol>
                                        @else
                                            <p>{{ $exercise->recomendations }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="exercise-card__target">
                            <span>Цель:</span>
                            <strong>
                                @php
                                    $isTimeBased = ($exercise->type === 'time');
                                    $targetValue = $isTimeBased
                                        ? ($exercise->pivot->target_time ?? 0)
                                        : ($exercise->pivot->target_reps ?? 0);
                                @endphp
                                {{ $targetValue }} {{ $isTimeBased ? 'сек' : 'раз' }}
                            </strong>
                        </div>

                        <div class="exercise-card__target">
                            <span>Отдых:</span>
                            <strong>{{ $exercise->pivot->rest_time_sec ?? 60 }} сек</strong>
                        </div>
                        <div class="exercise-card__target">
                            <span>Группа мышц:</span>
                            <strong>{{ $muscleGroups[$exercise->muscle_group] ?? $exercise->muscle_group}}</strong>
                        </div>
                        <div class="exercise-card__target">
                            <span>Тип оборудования:</span>
                            <strong>{{ $equipmentList[$exercise->equipment] ?? $exercise->equipment}}</strong>
                        </div>
                        <div class="exercise-card__target">
                            <span>Уровень сложности:</span>
                            <strong>{{ $difficultyList[$exercise->difficulty] ?? $exercise->difficulty}}</strong>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @php
            $userStatus = $userTodayLog['status'] ?? null;
            $logId = $userTodayLog['id'] ?? null;
        @endphp

        <div class="top_pad btm_pad">
            <section class="section text_block__v2 pad_24"
                style="background-image: url({{ asset('assets/images/form/form.jpg') }});">
                <div class="text_block__v2--content">
                    <div class="text_block__v2--title">
                        <h2>Начни тренировку <br> <span class="form-span">прямо сейчас!</span></h2>
                        <p>Подбери тренировку под свой уровень: от новичка до профи.
                            Индивидуальный план — гарантия результата!
                        </p>
                    </div>
                    <div class="form_buttons gap_24 flex_row">
                        @if($userStatus === 'in_progress' && $logId)
                            <a href="/workout-session/{{ $logId }}" class="light--btn form_btn">
                                ▶ Продолжить тренировку
                            </a>

                        @elseif($userStatus === 'planned' && $logId)
                            <form action="/training-logs/{{ $logId }}/start" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="light--btn form_btn">
                                    ▶ Запустить тренировку
                                </button>
                            </form>

                        @elseif($userStatus === 'completed')
                            <span class="light--btn form_btn" style="opacity: 0.7; cursor: default;">
                                ✓ Выполнена сегодня
                            </span>

                        @else
                            <form action="{{ route('workouts.start-now', ['id' => $workout->id]) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                <button type="submit" class="light--btn form_btn">
                                    ▶ Запустить тренировку
                                </button>
                            </form>
                        @endif

                        <button class="dark--btn form_btn"><a href="/how-it-works">Узнать подробности</a></button>
                    </div>
                </div>
            </section>
        </div>

    </main>
@endsection