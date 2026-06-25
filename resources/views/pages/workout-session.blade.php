@extends('components/layout')

@section('title', $log->workout->title . ' — Тренировка')

@section('content')
    <main class="container margin workout-session">

        <div class="workout-header">
            <a href="/profile" class="workout-back-link">← Назад в профиль</a>
            <h1 class="workout-title">{{ $log->workout->title }}</h1>
            <p class="workout-progress-text">
                Упражнение {{ $currentIndex + 1 }} из {{ $totalExercises }}
            </p>
        </div>

        <div class="workout-progress-bar">
            <div class="workout-progress-fill" id="progressFill" style="width: {{ $progress }}%"></div>
        </div>

        @if($currentExercise)
            <div class="exercise-card {{ $currentExercise->type === 'time' ? 'exercise-time-mode' : 'exercise-reps-mode' }}"
                id="exerciseCard" data-type="{{ $currentExercise->type }}"
                data-target="{{ $currentExercise->type === 'time' ? ($currentExercise->pivot->target_time ?? 0) : ($currentExercise->pivot->target_reps ?? 0) }}"
                data-rest="{{ $currentExercise->pivot->rest_time_sec ?? 30 }}"
                data-is-last="{{ $currentIndex + 1 >= $totalExercises ? 'true' : 'false' }}">

                <!-- Шапка -->
                <div class="exercise-instructions" onclick="openExerciseModal()">
                    <div>
                        <h2 class="exercise-card__title">{{ $currentExercise->name }}</h2>
                        <div class="exercise-mini-card__info">
                            <div class="exercise-mini-card__meta">Узнать технику выполнения, рекомендации, видео об упражнении
                            </div>
                        </div>
                    </div>
                </div>
                @if($currentExercise->type === 'reps')
                    <div class="exercise-target">
                        <p class="exercise-target__label">Ваша цель:</p>
                        <div class="exercise-target__value exercise-target__value--reps">
                            {{ $currentExercise->pivot->target_reps ?? 0 }}
                            <span class="exercise-target__unit">раз</span>
                        </div>
                    </div>

                    <div class="exercise-actions">
                        @if($currentIndex + 1 >= $totalExercises)
                            <button type="button" class="btn light--btn" onclick="completeWorkout()">
                                Завершить тренировку 🎉
                            </button>
                        @else
                            <button type="button" class="btn btn--secondary" onclick="skipExercise()">Пропустить</button>
                            <button type="button" class="btn light--btn" onclick="completeRepsExercise()">Выполнено →</button>
                        @endif
                    </div>
                @else
                    <div class="exercise-target">
                        <p class="exercise-target__label">Ваша цель:</p>
                        <div class="exercise-target__value exercise-target__value--time">
                            <span id="targetDisplay">{{ gmdate('H:i:s', $currentExercise->pivot->target_time ?? 0) }}</span>
                            <span class="exercise-target__unit">сек</span>
                        </div>
                    </div>

                    <div class="exercise-timer" id="exerciseTimer" style="display: none;">
                        <div class="timer-with-circle">
                            <div class="timer-circle-wrapper">
                                <div id="circularTimerContainer"></div>
                            </div>
                            <div class="timer-digits-wrapper">
                                <div class="exercise-timer__display" id="timerCountdown">
                                    {{ gmdate('H:i:s', $currentExercise->pivot->target_time ?? 0) }}
                                </div>
                                <p class="exercise-timer__label">Осталось времени</p>
                            </div>
                        </div>
                    </div>

                    <div class="exercise-actions" id="timerControls">
                        <button type="button" class="btn btn--primary" id="startTimerBtn">▶ Начать упражнение</button>
                        <button type="button" class="btn btn--secondary" id="pauseTimerBtn" style="display: none;">⏸ Пауза</button>
                    </div>

                    <div class="exercise-actions" id="finishControls" style="display: none; margin-top: 12px;">
                        @if($currentIndex + 1 >= $totalExercises)
                            <button type="button" class="btn light--btn" style="width: 100%;" onclick="completeWorkout()">
                                Завершить тренировку 🎉
                            </button>
                        @else
                            <button type="button" class="btn btn--primary" id="finishBtn" onclick="completeTimeExercise()"
                                style="flex:2;">
                                Выполнено →
                            </button>
                            <button type="button" class="btn btn--secondary" onclick="skipExercise()"
                                style="flex:1;">Пропустить</button>
                        @endif
                    </div>
                @endif



                <form id="nextExerciseForm" method="POST" action="{{ route('workout.next', ['log' => $log->id]) }}"
                    style="display: none;">
                    @csrf
                    <input type="hidden" name="exercise_id" value="{{ $currentExercise->id }}">
                    <input type="hidden" name="actual_value" id="actualValueInput" value="">
                    <input type="hidden" name="is_completed" id="isCompletedInput" value="1">
                </form>

                <form id="skipExerciseForm" method="POST" action="{{ route('workout.skip', ['log' => $log->id]) }}"
                    style="display: none;">
                    @csrf
                    <input type="hidden" name="exercise_id" value="{{ $currentExercise->id }}">
                </form>

                <div id="workoutCompleteScreen" class="workout-complete-inline"
                    style="display: none; text-align: center; padding: 40px 20px; background: var(--bg-card); border-radius: var(--radius24); margin-top: 24px;">
                    <div style="font-size: 64px; margin-bottom: 16px;">🎉</div>
                    <h2 style="font-size: 28px; font-weight: 700; color: var(--text-primary); margin-bottom: 8px;">
                        Тренировка завершена!
                    </h2>
                    <p style="color: var(--text-secondary); margin-bottom: 24px;">
                        Отличная работа! Ваш прогресс сохранён.
                    </p>
                    <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                        <a href="/profile" class="btn light--btn">Вернуться в профиль</a>
                    </div>
                </div>
            </div>
            <div class="exercise-card rest-timer" id="restTimerCard" style="display: none;">
                <div class="exercise-card__header">
                    <div class="exercise-card__icon">
                        <i class="fas fa-coffee"></i>
                    </div>
                    <div>
                        <h2 class="exercise-card__title">Отдых</h2>
                        <p class="exercise-card__meta">Подготовьтесь к следующему упражнению</p>
                    </div>
                </div>

                <div class="exercise-timer">
                    <div class="timer-with-circle">
                        <div class="timer-circle-wrapper">
                            <div id="circularRestContainer"></div>
                        </div>
                        <div class="timer-digits-wrapper">
                            <div class="exercise-timer__display" id="restCountdown">
                                {{ gmdate('H:i:s', $currentExercise->pivot->rest_time_sec ?? 30) }}
                            </div>
                            <p class="exercise-timer__label">секунд до следующего упражнения</p>
                        </div>
                    </div>
                    <div class="timer-controls">
                        <button type="button" class="btn btn--secondary" id="skipRestBtn">⏭ Пропустить отдых</button>
                    </div>
                </div>

                @if(isset($log->exercises[$currentIndex + 1]))
                    @php $nextExercise = $log->exercises[$currentIndex + 1]; @endphp
                    <div class="rest-preview">
                        <p class="rest-preview__label">Далее:</p>
                        <div class="rest-preview__next">
                            <div class="rest-preview__next-icon">
                                <i class="fas fa-{{ $nextExercise->icon ?? 'dumbbell' }}"></i>
                            </div>
                            <span class="rest-preview__next-name">{{ $nextExercise->name }}</span>
                        </div>
                    </div>
                @endif
            </div>
            <div id="exerciseModal" class="exerciseModal">
                <div class="modal__content">
                    <button class="modal__close" onclick="closeExerciseModal()">✕</button>
                    <a href="#" class="modal-back-btn" onclick="closeExerciseModal()">
                        ← Вернуться к тренировке
                    </a>
                    <div id="modalContent">
                    </div>
                </div>
            </div>

            <script>
                const currentExerciseData = {
                    id: {{ $currentExercise->id }},
                    name: `{{ $currentExercise->name }}`,
                    description: `{{ addslashes($currentExercise->description) }}`,
                    recomendations: `{{ addslashes($currentExercise->recomendations) }}`,
                    muscle_group: `{{ $currentExercise->muscle_group }}`,
                    equipment: `{{ $currentExercise->equipment ?? 'Не указано' }}`,
                    difficulty: `{{ $currentExercise->difficulty }}`,
                    media: `{{ $currentExercise->media }}`,
                    type: `{{ $currentExercise->type }}`
                };

                function formatDescription(text) {
                    if (!text || text === 'null') return '<p>Нет описания</p>';
                    text = text.replace(/\\'/g, "'").replace(/\\"/g, '"');
                    const sentences = text.split(/(?<=[.!?])\s+/);
                    if (sentences.length > 1) {
                        let html = '<ol class="modal-description-list">';
                        sentences.forEach(sentence => {
                            if (sentence.trim()) {
                                html += `<li>${sentence.trim()}</li>`;
                            }
                        });
                        html += '</ol>';
                        return html;
                    }
                    return `<p>${text}</p>`;
                }

                function getDifficultyText(difficulty) {
                    const difficulties = {
                        'beginner': 'Новичок',
                        'intermediate': 'Средний',
                        'advanced': 'Продвинутый'
                    };
                    return difficulties[difficulty] || difficulty;
                }

                function getEmbedUrl(url) {
                    if (!url) return '';
                    const videoId = url.match(/(?:video\/(?:private\/)?|play\/embed\/)([0-9a-f]{32})/i)?.[1];
                    const pKey = url.match(/[?&]p=([a-zA-Z0-9]+)/)?.[1];
                    if (videoId) {
                        return `https://rutube.ru/play/embed/${videoId}/` + (pKey ? `?p=${pKey}` : '');
                    }
                    return url;
                }

                window.openExerciseModal = function () {
                    const modal = document.getElementById('exerciseModal');
                    const modalContent = document.getElementById('modalContent');

                    modalContent.innerHTML = `
                    <div class="modal-exercise-title">${currentExerciseData.name}</div>
                    ${currentExerciseData.media && currentExerciseData.media.includes('rutube.ru') ? `
                        <div class="modal-video">
                            <iframe src="${getEmbedUrl(currentExerciseData.media)}" 
                                    title="${currentExerciseData.name}" 
                                    frameborder="0"
                                    allow="clipboard-write; autoplay" 
                                    allowfullscreen>
                            </iframe>
                        </div>
                    ` : ''}
                    <div class="modal-section">
                        <div class="modal-section-title">Техника выполнения</div>
                        ${formatDescription(currentExerciseData.description)}
                    </div>
                    ${currentExerciseData.recomendations && currentExerciseData.recomendations !== 'null' ? `
                        <div class="modal-section">
                            <div class="modal-section-title">💡 Рекомендации и ошибки</div>
                            ${formatDescription(currentExerciseData.recomendations)}
                        </div>
                    ` : ''}
                                     `;
                    modal.classList.add('active');
                };

                window.closeExerciseModal = function () {
                    const modal = document.getElementById('exerciseModal');
                    modal.classList.remove('active');
                };
            </script>

        @else
            <div class="workout-complete">
                <p class="workout-complete__text">🎉 Все упражнения выполнены!</p>
                <form method="POST" action="{{ route('training-logs.complete', ['id' => $log->id]) }}">
                    @csrf
                    <button type="submit" class="btn btn--primary">Завершить тренировку</button>
                </form>
            </div>
        @endif

        <div class="workout-plan">
            <h3 class="workout-plan__title">План тренировки</h3>
            <div class="workout-plan__list">
                @foreach($log->exercises as $index => $exercise)
                    <div
                        class="workout-plan__item {{ $index == $currentIndex ? 'workout-plan__item--current' : '' }} {{ $index < $currentIndex ? 'workout-plan__item--completed' : '' }}">
                        <span
                            class="workout-plan__index {{ $exercise->pivot->is_completed ? 'workout-plan__index--completed' : ($index == $currentIndex ? 'workout-plan__index--current' : 'workout-plan__index--pending') }}">
                            {{ $exercise->pivot->is_completed ? '✓' : $index + 1 }}
                        </span>
                        <span class="workout-plan__name">{{ $exercise->name }}</span>
                    </div>
                @endforeach
            </div>
        </div>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const exerciseCard = document.getElementById('exerciseCard');
            const restTimerCard = document.getElementById('restTimerCard');
            const restCountdown = document.getElementById('restCountdown');
            const skipRestBtn = document.getElementById('skipRestBtn');
            const nextExerciseForm = document.getElementById('nextExerciseForm');
            const skipExerciseForm = document.getElementById('skipExerciseForm');
            const progressFill = document.getElementById('progressFill');

            let exerciseInterval = null;
            let restInterval = null;
            let isRunning = false;
            let isPaused = false;
            let currentExerciseTimeLeft = 0;
            let circularTimer = null;  
            let audioElement = null;

            function initAudio() {
                if (!audioElement) {
                    audioElement = new Audio('/sounds/timer-end.mp3');
                    audioElement.preload = 'auto';
                    audioElement.volume = 0.7;
                    audioElement.load();
                }
            }

            function playSound() {
                try {
                    if (!audioElement) {
                        initAudio();
                    }
                    audioElement.pause();
                    audioElement.currentTime = 0;
                    const playPromise = audioElement.play();

                    if (playPromise !== undefined) {
                        playPromise.catch(e => {
                            document.addEventListener('click', function unlockAudio() {
                                audioElement.play().catch(() => { });
                                document.removeEventListener('click', unlockAudio);
                            }, { once: true });
                        });
                    }
                } catch (e) {
                    console.log('Ошибка воспроизведения звука:', e);
                }
            }

            document.addEventListener('click', function initAudioOnClick() {
                initAudio();
                document.removeEventListener('click', initAudioOnClick);
            }, { once: true });


            function formatTime(seconds) {
                const hours = Math.floor(seconds / 3600);
                const minutes = Math.floor((seconds % 3600) / 60);
                const secs = seconds % 60;
                return `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
            }

            function createCircularTimer(containerId, duration, onComplete) {
                const container = document.getElementById(containerId);
                if (!container) return null;

                container.innerHTML = '';

                const svgNS = "http://www.w3.org/2000/svg";
                const svg = document.createElementNS(svgNS, "svg");
                svg.setAttribute("viewBox", "0 0 120 120");
                svg.setAttribute("class", "progress-ring");
                svg.style.width = "120px";
                svg.style.height = "120px";
                svg.style.margin = "0 auto";

                const bgCircle = document.createElementNS(svgNS, "circle");
                bgCircle.setAttribute("cx", "60");
                bgCircle.setAttribute("cy", "60");
                bgCircle.setAttribute("r", "54");
                bgCircle.setAttribute("fill", "none");
                bgCircle.setAttribute("stroke", "rgba(255,255,255,0.1)");
                bgCircle.setAttribute("stroke-width", "6");

                const activeCircle = document.createElementNS(svgNS, "circle");
                activeCircle.setAttribute("cx", "60");
                activeCircle.setAttribute("cy", "60");
                activeCircle.setAttribute("r", "54");
                activeCircle.setAttribute("fill", "none");
                activeCircle.setAttribute("stroke", "#f9f4cc");
                activeCircle.setAttribute("stroke-width", "6");
                activeCircle.setAttribute("stroke-linecap", "round");
                activeCircle.setAttribute("stroke-dasharray", `${2 * Math.PI * 54}`);
                activeCircle.setAttribute("stroke-dashoffset", `${2 * Math.PI * 54}`);
                activeCircle.setAttribute("transform", "rotate(-90 60 60)");

                const text = document.createElementNS(svgNS, "text");
                text.setAttribute("x", "60");
                text.setAttribute("y", "65");
                text.setAttribute("text-anchor", "middle");
                text.setAttribute("fill", "white");
                text.setAttribute("font-size", "20");
                text.setAttribute("font-weight", "bold");
                text.textContent = "100%";

                svg.appendChild(bgCircle);
                svg.appendChild(activeCircle);
                svg.appendChild(text);
                container.appendChild(svg);

                let timeLeft = duration;
                const totalTime = duration;
                let interval = null;

                const updateProgress = () => {
                    const percent = (timeLeft / totalTime) * 100;
                    const radius = 54;
                    const circumference = 2 * Math.PI * radius;
                    const offset = circumference - (percent / 100) * circumference;
                    activeCircle.style.strokeDashoffset = offset;
                    text.textContent = `${Math.round(percent)}%`;
                };

                const start = () => {
                    updateProgress();
                    interval = setInterval(() => {
                        if (timeLeft <= 0) {
                            clearInterval(interval);
                            if (onComplete) onComplete();
                        } else {
                            timeLeft--;
                            updateProgress();
                        }
                    }, 1000);
                };

                const stop = () => {
                    if (interval) clearInterval(interval);
                };

                return { start, stop };
            }

            window.completeRepsExercise = function () {
                const targetReps = parseInt(exerciseCard?.dataset.target) || 0;
                const actualValueInput = document.getElementById('actualValueInput');
                if (actualValueInput) actualValueInput.value = targetReps;

                const isLastExercise = exerciseCard?.dataset.isLast === 'true';
                if (isLastExercise) {
                    completeWorkout();
                    return;
                }

                playSound(); 
                startRestTimer();
            };

            window.skipExercise = function () {
                const isLastExercise = exerciseCard?.dataset.isLast === 'true';
                if (isLastExercise) {
                    completeWorkout();
                    return;
                }

                const isCompletedInput = document.getElementById('isCompletedInput');
                if (isCompletedInput) isCompletedInput.value = '0';

                startRestTimer();
            };
            function submitNextExercise() {
                nextExerciseForm?.submit();
            }

            if (exerciseCard && exerciseCard.dataset.type === 'time') {
                const targetSeconds = parseInt(exerciseCard.dataset.target) || 30;
                const timerDisplay = document.getElementById('timerCountdown');
                const exerciseTimer = document.getElementById('exerciseTimer');
                const startBtn = document.getElementById('startTimerBtn');
                const pauseBtn = document.getElementById('pauseTimerBtn');
                const finishControls = document.getElementById('finishControls');
                const isLastExercise = exerciseCard.dataset.isLast === 'true';
                const circularContainer = document.getElementById('circularTimerContainer');

                currentExerciseTimeLeft = targetSeconds;

                if (timerDisplay) timerDisplay.textContent = formatTime(currentExerciseTimeLeft);

                window.pauseExercise = function () {
                    if (!isRunning) return;
                    isRunning = false;
                    isPaused = true;
                    clearInterval(exerciseInterval);
                    if (circularTimer) circularTimer.stop();
                    if (startBtn) {
                        startBtn.style.display = 'inline-block';
                        startBtn.textContent = '▶ Продолжить';
                    }
                    if (pauseBtn) pauseBtn.style.display = 'none';
                };

                function finishExercise() {
                    if (circularTimer) circularTimer.stop();
                    playSound();  // ЗВУК ЕСТЬ
                    if (isLastExercise) {
                        completeWorkout();
                    } else {
                        startRestTimer();
                    }
                }

                startBtn?.addEventListener('click', function startHandler() {
                    if (isPaused) {
                        isPaused = false;
                        isRunning = true;
                        startBtn.style.display = 'none';
                        if (pauseBtn) pauseBtn.style.display = 'inline-block';

                        if (circularContainer) {
                            if (circularTimer) circularTimer.stop();
                            circularTimer = createCircularTimer('circularTimerContainer', currentExerciseTimeLeft, finishExercise);
                            circularTimer.start();
                        }

                        exerciseInterval = setInterval(() => {
                            if (currentExerciseTimeLeft <= 0) {
                                clearInterval(exerciseInterval);
                                finishExercise();
                            } else {
                                currentExerciseTimeLeft--;
                                if (timerDisplay) timerDisplay.textContent = formatTime(currentExerciseTimeLeft);
                                const actualValueInput = document.getElementById('actualValueInput');
                                if (actualValueInput) actualValueInput.value = targetSeconds - currentExerciseTimeLeft;
                            }
                        }, 1000);
                        return;
                    }

                    if (isRunning) return;
                    isRunning = true;
                    startBtn.style.display = 'none';
                    exerciseTimer.style.display = 'block';
                    if (finishControls) finishControls.style.display = 'flex';
                    if (pauseBtn) pauseBtn.style.display = 'inline-block';

                    if (circularContainer) {
                        circularTimer = createCircularTimer('circularTimerContainer', targetSeconds, finishExercise);
                        circularTimer.start();
                    }

                    exerciseInterval = setInterval(() => {
                        if (currentExerciseTimeLeft <= 0) {
                            clearInterval(exerciseInterval);
                            finishExercise();
                        } else {
                            currentExerciseTimeLeft--;
                            if (timerDisplay) timerDisplay.textContent = formatTime(currentExerciseTimeLeft);
                            const actualValueInput = document.getElementById('actualValueInput');
                            if (actualValueInput) actualValueInput.value = targetSeconds - currentExerciseTimeLeft;
                        }
                    }, 1000);
                });

                pauseBtn?.addEventListener('click', function () {
                    window.pauseExercise();
                });
            }

            window.startRestTimer = function () {
                console.log('startRestTimer вызван');

                const isLastExercise = exerciseCard?.dataset.isLast === 'true';

                if (isLastExercise) {
                    completeWorkout();
                    return;
                }

                const restSeconds = parseInt(exerciseCard?.dataset.rest) || 30;
                const circularRestContainer = document.getElementById('circularRestContainer');

                if (exerciseCard) exerciseCard.style.display = 'none';
                if (restTimerCard) restTimerCard.style.display = 'block';

                let restTimeLeft = restSeconds;
                const restCountdownEl = document.getElementById('restCountdown');
                if (restCountdownEl) restCountdownEl.textContent = formatTime(restTimeLeft);

                let restCircularTimer = null;
                if (circularRestContainer) {
                    restCircularTimer = createCircularTimer('circularRestContainer', restSeconds, () => {
                        console.log('Отдых закончился');
                        clearInterval(restInterval);
                        nextExerciseForm?.submit();
                    });
                    restCircularTimer.start();
                }

                restInterval = setInterval(() => {
                    if (restTimeLeft <= 0) {
                        clearInterval(restInterval);
                        if (restCircularTimer) restCircularTimer.stop();
                        nextExerciseForm?.submit();
                    } else {
                        restTimeLeft--;
                        if (restCountdownEl) restCountdownEl.textContent = formatTime(restTimeLeft);
                    }
                }, 1000);
            };

            window.completeTimeExercise = function () {
                console.log('completeTimeExercise вызван');
                console.log('exerciseCard:', exerciseCard);
                console.log('restTimerCard:', restTimerCard);
                console.log('isLast:', exerciseCard?.dataset.isLast);

                console.log('completeTimeExercise вызван');

                if (exerciseInterval) {
                    clearInterval(exerciseInterval);
                    exerciseInterval = null;
                }

                if (circularTimer) {
                    circularTimer.stop();
                    circularTimer = null;
                }

                const actualValueInput = document.getElementById('actualValueInput');
                if (actualValueInput && currentExerciseTimeLeft !== undefined) {
                    const targetSeconds = parseInt(exerciseCard?.dataset.target) || 0;
                    actualValueInput.value = targetSeconds - currentExerciseTimeLeft;
                }
                playSound();
                startRestTimer();
            };

            skipRestBtn?.addEventListener('click', function () {
                if (restInterval) clearInterval(restInterval);
                goToNextExercise();
            });

            function goToNextExercise() {
                if (exerciseInterval) clearInterval(exerciseInterval);
                if (restInterval) clearInterval(restInterval);
                nextExerciseForm?.submit();
            }

            window.completeWorkout = function () {
                if (exerciseInterval) clearInterval(exerciseInterval);
                if (restInterval) clearInterval(restInterval);

                if (exerciseCard) exerciseCard.style.display = 'none';
                if (restTimerCard) restTimerCard.style.display = 'none';

                const completeScreen = document.getElementById('workoutCompleteScreen');
                if (completeScreen) completeScreen.style.display = 'block';

                if (progressFill) progressFill.style.width = '100%';

                const progressText = document.querySelector('.workout-progress-text');
                if (progressText) progressText.textContent = 'Тренировка завершена!';

                playSound();

                fetch("{{ route('training-logs.complete', ['id' => $log->id]) }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }).catch(err => console.error('Ошибка сохранения:', err));
            };

            window.addEventListener('beforeunload', function () {
                if (exerciseInterval) clearInterval(exerciseInterval);
                if (restInterval) clearInterval(restInterval);
            });
        });
    </script>

    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection