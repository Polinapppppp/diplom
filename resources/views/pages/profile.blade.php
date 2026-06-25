@extends('components/layout')

@section('title', 'Профиль')

@section('content')
    <main class="container margin">

        <div class="profile-grid grid-2">
            <div class="profile-card">
                <a href="/edit-profile" class="settings">
                    <img src="{{ asset('assets/images/form/settings.svg') }}" alt="">
                </a>
                <img src="{{ $user->image ? asset('storage/' . $user->image) : asset('assets/images/advantages/1.png') }}"
                    alt="Profile" class="profile-photo">
                <h2 class="profile-name">{{ $user->name }} {{ $user->surname }}</h2>
                <p class="profile-since">
                    На платформе с
                    @php
                        $months = [
                            1 => 'января',
                            2 => 'февраля',
                            3 => 'марта',
                            4 => 'апреля',
                            5 => 'мая',
                            6 => 'июня',
                            7 => 'июля',
                            8 => 'августа',
                            9 => 'сентября',
                            10 => 'октября',
                            11 => 'ноября',
                            12 => 'декабря'
                        ];
                        $monthNum = $user->created_at->month;
                        $monthRu = $months[$monthNum];
                    @endphp
                    {{ $monthRu }} {{ $user->created_at->format('Y') }}
                </p>
                <div class="profile-stats">
                    <div class="stat-item">
                        <div class="stat-label">Рост</div>
                        <div class="stat-value">{{ $user->height ?? '—' }}</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-label">Вес</div>
                        <div class="stat-value">{{ $user->weight ?? '—' }}</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-label">Возраст</div>
                        <div class="stat-value">{{ $user->age ?? '—' }}</div>
                    </div>
                </div>
            </div>

            <div class="achievements-card">
                <h3 class="achievements-title">Достижения</h3>

                @forelse($achievements as $achievement)
                    @php
                        $hex = ltrim($achievement->color ?? '#667eea', '#');
                        $r = hexdec(substr($hex, 0, 2));
                        $g = hexdec(substr($hex, 2, 2));
                        $b = hexdec(substr($hex, 4, 2));

                        $bgColor = "rgba({$r}, {$g}, {$b}, 0.20)";
                        $borderColor = "rgb({$r}, {$g}, {$b})";
                        $iconBgColor = "rgba({$r}, {$g}, {$b}, 0.30)";
                        $iconColor = "rgb({$r}, {$g}, {$b})";
                    @endphp

                    <div class="achievement-item {{ $achievement->unlocked ? 'unlocked' : 'locked' }}"
                        style="background: {{ $bgColor }}; border: 1px solid {{ $borderColor }}; border-left: 4px solid {{ $borderColor }};">

                        <div class="achievement-icon" style="background: {{ $iconBgColor }}; color: {{ $iconColor }};">
                            <i class="fas fa-{{ $achievement->icon }}"></i>
                        </div>

                        <div class="achievement-info">
                            <h4 style="color: {{ $achievement->unlocked ? 'var(--text-primary)' : 'var(--text-secondary)' }}">
                                {{ $achievement->name }}
                            </h4>
                            <p style="color: {{ $achievement->unlocked ? 'rgba(255,255,255,0.8)' : 'var(--text-secondary)' }}">
                                {{ $achievement->description }}
                            </p>
                            @if($achievement->unlocked && $achievement->unlocked_at)
                                <small class="achievement-unlocked-badge" style="color: {{ $iconColor }}">
                                    ✓ {{ \Carbon\Carbon::parse($achievement->unlocked_at)->format('d.m.Y') }}
                                </small>
                            @endif
                        </div>
                    </div>
                @empty
                    <p style="text-align: center; color: var(--text-secondary); padding: 20px;">
                        У вас пока нет достижений. Начните тренироваться! 💪
                    </p>
                @endforelse
            </div>
        </div>

        <div class="data_calendar grid-2 gap_16 top_pad btm_pad">

            @php
                $todayMeasurement = $measurements->first(function ($measurement) {
                    return \Carbon\Carbon::parse($measurement->recorded_at)->toDateString() === now()->toDateString();
                });

                $hasTodayMeasurement = !is_null($todayMeasurement);
            @endphp

            <section class="records-section">
                <h3 class="records-title">Мои замеры</h3>

                @if($hasTodayMeasurement)
                    <div
                        style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius16); padding: 16px 20px; text-align: center; margin-bottom: 24px;">
                        <p style="margin: 0 0 8px; font-weight: 600;">Замеры на сегодня уже записаны</p>
                        <p style="margin: 0; color: var(--text-secondary); font-size: 14px;">
                            Следующая запись будет доступна {{ now()->addDay()->format('d.m.Y') }}
                        </p>
                    </div>
                @else
                    <form action="/profile/measurements" method="POST" class="records-form">
                        @csrf
                        <div class="records-grid">
                            <div class="records-input-group">
                                <label class="form-label">Вес (кг)</label>
                                <input type="number" step="0.1" name="weight" class="form-input" placeholder="70.5"
                                    value="{{ old('weight') }}">
                                @error('weight')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="records-input-group">
                                <label class="form-label">Грудь (см)</label>
                                <input type="number" step="0.1" name="chest" class="form-input" placeholder="95"
                                    value="{{ old('chest') }}">
                                @error('chest')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="records-input-group">
                                <label class="form-label">Талия (см)</label>
                                <input type="number" step="0.1" name="waist" class="form-input" placeholder="80"
                                    value="{{ old('waist') }}">
                                @error('waist')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="records-input-group">
                                <label class="form-label">Бедра (см)</label>
                                <input type="number" step="0.1" name="hips" class="form-input" placeholder="90"
                                    value="{{ old('hips') }}">
                                @error('hips')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <button type="submit" class="btn-primary records-submit">
                        Сохранить замеры ({{ now()->format('d.m.Y') }})
                        </button>
                    </form>
                @endif

                <div class="records-table-wrapper">
                    <table class="records-table">
                        <thead>
                            <tr>
                                <th>Дата</th>
                                <th>Вес</th>
                                <th>Грудь</th>
                                <th>Талия</th>
                                <th>Бедра</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($measurements as $m)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($m->recorded_at)->format('d.m.Y') }}</td>
                                    <td>{{ $m->weight ? $m->weight . ' кг' : '—' }}</td>
                                    <td>{{ $m->chest ? $m->chest . ' см' : '—' }}</td>
                                    <td>{{ $m->waist ? $m->waist . ' см' : '—' }}</td>
                                    <td>{{ $m->hips ? $m->hips . ' см' : '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="records-empty">
                                        Пока нет записей. Добавьте замеры!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="measurements-chart">
                <h3 class="records-title">Динамика замеров</h3>

                @if($measurements->count() > 0)
                    <div class="measurements-chart_graphic">
                        <canvas id="measurementsChart"></canvas>
                    </div>

                    <div style="display: flex; gap: 8px; margin-top: 16px; flex-wrap: wrap; justify-content: center;">
                        <button type="button" class="btn btn--secondary btn--sm chart-filter active"
                            data-metric="weight">Вес</button>
                        <button type="button" class="btn btn--secondary btn--sm chart-filter" data-metric="chest">Грудь</button>
                        <button type="button" class="btn btn--secondary btn--sm chart-filter" data-metric="waist">Талия</button>
                        <button type="button" class="btn btn--secondary btn--sm chart-filter" data-metric="hips">Бедра</button>
                    </div>
                @else
                    <p style="text-align: center; color: var(--text-secondary); padding: var(--space-24);">
                        Добавьте первые замеры, чтобы увидеть график динамики
                    </p>
                @endif
            </section>
        </div>

        <div id="dayModal" class="modal" hidden>
            <div class="modal__overlay" onclick="closeDayModal()"></div>
            <div class="modal__content modal__content--scrollable"
                style="max-width: 500px; max-height: 80vh; display: flex; flex-direction: column;">
                <div class="modal__header" style="flex-shrink: 0;">
                    <h3 class="modal__title" id="dayModalTitle">Тренировки на день</h3>
                    <button type="button" class="modal__close" onclick="closeDayModal()">&times;</button>
                </div>
                <div class="modal__body modal__body--scrollable" id="dayModalBody"
                    style="flex: 1; overflow-y: auto; padding: 0 20px;">
                    <p style="text-align: center; color: var(--text-secondary); padding: 20px 0;">Загрузка...</p>
                </div>
                <div class="modal__footer" style="flex-shrink: 0; border-top: 1px solid var(--border); padding-top: 16px;">
                    <button type="button" class="btn btn--secondary" onclick="closeDayModal()">Закрыть</button>
                    <button type="button" class="btn dark--btn" onclick="openAddWorkoutModalForDate()">
                        + Добавить тренировку
                    </button>
                </div>
            </div>
        </div>

        <div class="data_calendar grid-2 gap_16">
            <section class="calendar-section">
                <div class="calendar-header">
                    <h3 class="calendar-title">Календарь тренировок</h3>
                    <div class="calendar-header_inner">
                        <div class="calendar-nav">
                            <button type="button" onclick="changeMonth(-1)">‹</button>
                            <div class="calendar-month">
                                <select id="monthSelect" onchange="navigateToMonth()">
                                    @php $monthsRu = ['Янв', 'Фев', 'Мар', 'Апр', 'Май', 'Июн', 'Июл', 'Авг', 'Сен', 'Окт', 'Ноя', 'Дек']; @endphp
                                    @foreach(range(1, 12) as $m)
                                        <option value="{{ $m }}" {{ $viewMonth == $m ? 'selected' : '' }}>
                                            {{ $monthsRu[$m - 1] }}
                                        </option>
                                    @endforeach
                                </select>
                                <select id="yearSelect" onchange="navigateToMonth()">
                                    @foreach(range(now()->year - 2, now()->year + 2) as $y)
                                        <option value="{{ $y }}" {{ $viewYear == $y ? 'selected' : '' }}>
                                            {{ $y }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="button" onclick="changeMonth(1)">›</button>
                        </div>
                        <button type="button" class="btn btn--secondary btn--sm" onclick="openAddWorkoutModal()">
                            + Добавить
                        </button>
                    </div>
                </div>

                <div class="calendar-grid">
                    @foreach(['ПН', 'ВТ', 'СР', 'ЧТ', 'ПТ', 'СБ', 'ВС'] as $day)
                        <div class="calendar-day-header">{{ $day }}</div>
                    @endforeach
                    @php
                        $firstDay = \Carbon\Carbon::createFromDate($viewYear, $viewMonth, 1);
                        $padding = ($firstDay->dayOfWeekIso - 1);
                        $daysInMonth = $firstDay->daysInMonth;
                        $todayKey = now()->format('Y-m-d');
                    @endphp
                    @for ($i = 0; $i < $padding; $i++)
                        <div class="calendar-day empty"></div>
                    @endfor
                    @for ($day = 1; $day <= $daysInMonth; $day++)
                        @php
                            $dateKey = sprintf('%04d-%02d-%02d', $viewYear, $viewMonth, $day);
                            $event = $calendarEvents[$dateKey] ?? null;
                            $isToday = ($dateKey === $todayKey);
                            $isPast = $dateKey < $todayKey;

                            if ($event && $isPast && $event['status'] !== 'completed') {
                                $event['status'] = 'skipped';
                            }
                        @endphp
                        <div class="calendar-day {{ $event ? 'has-event' : '' }} {{ $isToday ? 'today' : '' }}"
                            data-date="{{ $dateKey }}" data-log-id="{{ $event['log_id'] ?? '' }}"
                            data-status="{{ $event['status'] ?? '' }}" onclick="openDayModal('{{ $dateKey }}')">
                            {{ $day }}
                            @if($event)
                                @php
                                    $dotColors = [
                                        'planned' => '#60A5FA',
                                        'in_progress' => '#FBBF24',
                                        'completed' => '#4ADE80',
                                        'skipped' => '#94A3B8',
                                    ];
                                @endphp
                                <span class="calendar-event-dot"
                                    style="background: {{ $dotColors[$event['status']] ?? '#60A5FA' }}">
                                </span>
                            @endif
                        </div>
                    @endfor
                </div>
            </section>

            <section class="today-section">
                <h3 class="scheduled-title">Сегодня, {{ now()->format('d.m.Y') }}</h3>

                @forelse($todayWorkouts as $log)
                    @php
                        $showWorkout = ($log->workout !== null && !$log->workout->trashed())
                            || $log->status === 'completed';
                    @endphp

                    @if($showWorkout)
                        @php
                            $statusLabels = [
                                'planned' => ['text' => 'Запланирована', 'color' => '#60A5FA', 'bg' => 'rgba(96,165,250,0.1)'],
                                'in_progress' => ['text' => 'В процессе', 'color' => '#FBBF24', 'bg' => 'rgba(251,191,36,0.1)'],
                            ];
                            $statusInfo = $statusLabels[$log->status] ?? $statusLabels['planned'];
                        @endphp

                        <div class="workout-item"
                            style="background: {{ $statusInfo['bg'] }}; border: 2px solid {{ $statusInfo['color'] }};">
                            <div class="workout-info">
                                <h4>{{ $log->workout?->title ?? 'Тренировка' }}</h4>
                                <p>
                                    <span style="font-size: 12px; color: {{ $statusInfo['color'] }}; font-weight: 600;">
                                        {{ $statusInfo['text'] }}
                                    </span>
                                </p>
                            </div>
                            <div class="workout-actions">
                                @if($log->status === 'planned' && $log->workout && !$log->workout->trashed())
                                    <form action="/training-logs/{{ $log->id }}/start" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="workout-play" title="Начать тренировку">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M8 5v14l11-7z" />
                                            </svg>
                                        </button>
                                    </form>
                                @elseif($log->status === 'in_progress' && $log->workout && !$log->workout->trashed())
                                    <a href="/workout-session/{{ $log->id }}" class="workout-play" title="Продолжить"
                                        style="background: {{ $statusInfo['color'] }};">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M8 5v14l11-7z" />
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                @empty
                    <p
                        style="text-align: center; color: var(--text-secondary); padding: 16px; background: var(--bg); border-radius: var(--radius16);">
                        На сегодня тренировок нет.
                    </p>
                @endforelse
            </section>
        </div>

        <div class="profile_exit">
            <form action="/logout" method="post">
                @csrf
                <button class="dark--btn">Выход из аккаунта</button>
            </form>

        </div>
        <div class="top_pad btm_pad">
            <section class="section text_block__v2 pad_24"
                style="background-image: url({{ asset('assets/images/form/form.jpg') }});">
                <div class="text_block__v2--content">
                    <div class="text_block__v2--title">
                        <h2>Аккаунт готов. <br><span class="form-span">Что дальше?</span></h2>
                        <p>Ваша первая тренировка уже ждёт. Начните с лёгкого старта или переходите к полной аналитике —
                            решение за вами.</p>
                    </div>
                    <div class="form_buttons gap_24 flex_row">
                        <button class="light--btn form_btn"><a href="/workouts">Выбрать тренировку</a></button>
                        <button class="dark--btn form_btn"><a href="/how-it-works">Узнать подробности</a></button>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <div id="addWorkoutModal" class="modal" hidden>
        <div class="modal__overlay" onclick="closeAddWorkoutModal()"></div>
        <div class="modal__content">
            <div class="modal__header">
                <h3 class="modal__title">Добавить тренировку</h3>
                <button type="button" class="modal__close" onclick="closeAddWorkoutModal()">&times;</button>
            </div>
            <form id="addWorkoutForm" action="/training-logs" method="POST">
                @csrf
                <div class="modal__body">
                    <div class="form-group">
                        <label class="form-label">Тренировка</label>
                        <select name="workout_id" class="form-input" required>
                            <option value="">Выберите тренировку</option>
                            @foreach($workouts as $workout)
                                <option value="{{ $workout->id }}">{{ $workout->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Дата</label>
                        <input type="date" name="scheduled_date" class="form-input" value="{{ now()->toDateString() }}"
                            min="{{ now()->toDateString() }}" required>
                    </div>
                </div>
                <div class="modal__footer">
                    <div id="addWorkoutError" style="color: #ef4444; font-size: 14px; margin-bottom: 12px; display: none;">
                    </div>
                    <button type="button" class="btn btn--secondary" onclick="closeAddWorkoutModal()">Отмена</button>
                    <button type="submit" class="btn dark--btn" id="addWorkoutSubmitBtn">Добавить</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('measurementsChart');
            if (ctx) {
                const measurementsData = @json($chartData);
                const labels = measurementsData.map(d => d.date);
                const weights = measurementsData.map(d => d.weight);
                const chests = measurementsData.map(d => d.chest);
                const waists = measurementsData.map(d => d.waist);
                const hips = measurementsData.map(d => d.hips);
                const chartConfig = {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Вес (кг)',
                            data: weights,
                            borderColor: '#60A5FA',
                            backgroundColor: 'rgba(96, 165, 250, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false, 
                        resizeDelay: 100, 
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                                callbacks: {
                                    label: function (context) {
                                        return context.parsed.y ? context.parsed.y + (context.dataset.label.includes('Вес') ? ' кг' : ' см') : '—';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: false,
                                grid: { color: 'rgba(0,0,0,0.05)' },
                                ticks: { color: 'var(--text-secondary)' }
                            },
                            x: {
                                grid: { display: false },
                                ticks: {
                                    color: 'var(--text-secondary)',
                                    maxRotation: 45,
                                    minRotation: 45
                                }
                            }
                        },
                        interaction: {
                            mode: 'nearest',
                            axis: 'x',
                            intersect: false
                        }
                    }
                };
                let chart = new Chart(ctx, chartConfig);
                const metricColors = {
                    weight: { border: '#60A5FA', bg: 'rgba(96, 165, 250, 0.1)', label: 'Вес (кг)' },
                    chest: { border: '#4ADE80', bg: 'rgba(74, 222, 128, 0.1)', label: 'Грудь (см)' },
                    waist: { border: '#FBBF24', bg: 'rgba(251, 191, 36, 0.1)', label: 'Талия (см)' },
                    hips: { border: '#A78BFA', bg: 'rgba(167, 139, 250, 0.1)', label: 'Бедра (см)' }
                };

                document.querySelectorAll('.chart-filter').forEach(btn => {
                    btn.addEventListener('click', function () {
                        document.querySelectorAll('.chart-filter').forEach(b => b.classList.remove('active'));
                        this.classList.add('active');

                        const metric = this.dataset.metric;
                        const colors = metricColors[metric];
                        const dataIndex = { weight: 'weight', chest: 'chest', waist: 'waist', hips: 'hips' }[metric];
                        const data = measurementsData.map(d => d[dataIndex]);

                        chart.data.datasets[0].label = colors.label;
                        chart.data.datasets[0].data = data;
                        chart.data.datasets[0].borderColor = colors.border;
                        chart.data.datasets[0].backgroundColor = colors.bg;
                        chart.update();
                    });
                });
            }
        });

        function changeMonth(delta) {
            let month = parseInt(document.getElementById('monthSelect').value);
            let year = parseInt(document.getElementById('yearSelect').value);

            month += delta;
            if (month < 1) { month = 12; year--; }
            if (month > 12) { month = 1; year++; }

            document.getElementById('monthSelect').value = month;
            document.getElementById('yearSelect').value = year;
            window.location.href = `/profile?month=${month}&year=${year}`;
        }

        function navigateToMonth() {
            const month = document.getElementById('monthSelect').value;
            const year = document.getElementById('yearSelect').value;
            window.location.href = `/profile?month=${month}&year=${year}`;
        }

        let selectedDate = null;

        function openDayModal(date) {
            selectedDate = date;
            document.getElementById('dayModalTitle').textContent = `Тренировки на ${formatDateRussian(date)}`;
            document.getElementById('dayModal').hidden = false;
            document.body.style.overflow = 'hidden';
            loadDayWorkouts(date);
        }

        function closeDayModal() {
            document.getElementById('dayModal').hidden = true;
            document.body.style.overflow = '';
            selectedDate = null;
        }

        function formatDateRussian(dateStr) {
            const [y, m, d] = dateStr.split('-');
            const months = ['января', 'февраля', 'марта', 'апреля', 'мая', 'июня', 'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря'];
            return `${parseInt(d)} ${months[parseInt(m) - 1]} ${y} г.`;
        }

        function loadDayWorkouts(date) {
    const body = document.getElementById('dayModalBody');
    body.innerHTML = '<p class="day-workouts-loading">Загрузка...</p>';

    fetch(`/api/day-workouts?date=${date}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(async r => {
        if (!r.ok) {
            const text = await r.text();
            throw new Error(`HTTP ${r.status}: ${text}`);
        }
        return r.json();
    })
    .then(data => {
        if (data.workouts.length === 0) {
            body.innerHTML = `<div class="day-workouts-empty"><p>На ${formatDateRussian(date)} тренировок нет.</p></div>`;
            return;
        }

        const today = new Date().toISOString().split('T')[0];
        const isPast = date < today;
        const isToday = date === today;

        let html = '<div class="day-workouts-list">';
        data.workouts.forEach(log => {
            const isDeleted = log.workout_deleted ?? false;

            let displayStatus = log.status;
            if (isPast && log.status !== 'completed') {
                displayStatus = 'skipped';
            }

            if (isDeleted && displayStatus !== 'completed') return;

            const statusClass = `day-workout-card--${displayStatus}`;
            const statusTextClass = `day-workout-status--${displayStatus}`;
            const statusLabels = {
                'planned': 'Запланирована',
                'in_progress': 'В процессе',
                'completed': 'Завершена',
                'skipped': 'Пропущена',
            };
            const statusText = statusLabels[displayStatus] || 'Запланирована';

            let actionsHtml = '';
            if (isToday && !isDeleted) {
                if (log.status === 'planned') {
                    actionsHtml = `<form action="/training-logs/${log.id}/start" method="POST" class="inline-form" data-redirect="true">
                        <input type="hidden" name="_token" value="${data.csrf}">
                        <button type="submit" class="day-workout-btn day-workout-btn--start">Начать</button>
                    </form>`;
                } else if (log.status === 'in_progress') {
                    actionsHtml = `<a href="/workout-session/${log.id}" class="day-workout-btn day-workout-btn--continue">Продолжить</a>`;
                }
            }

            html += `<div class="day-workout-card ${statusClass} ${isDeleted ? 'day-workout-card--deleted' : ''}">
                        <div class="day-workout-info">
                            <strong class="day-workout-title">${escapeHtml(log.workout_title)}</strong>
                            <small class="day-workout-status ${statusTextClass}">${statusText}</small>
                        </div>
                        <div class="day-workout-actions">${actionsHtml}</div>
                    </div>`;
        });
        html += '</div>';
        body.innerHTML = html;

        document.querySelectorAll('#dayModalBody .inline-form').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                
                fetch(this.action, {
                    method: 'POST',
                    body: new FormData(this),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (response.redirected) {
                        window.location.href = response.url;
                        return;
                    }
                    return response.json();
                })
                .then(data => {
                    if (data && data.redirect_url) {
                        window.location.href = data.redirect_url;
                        return;
                    }
                    closeDayModal();
                    location.reload();
                })
                .catch(err => {
                    console.error('Ошибка:', err);
                    location.reload();
                });
            });
        });
    })
    .catch(err => {
        console.error('Ошибка загрузки тренировок:', err);
        body.innerHTML = `<div class="day-workouts-error">
            <p>Не удалось загрузить тренировки</p>
            <small>${err.message || 'Проверьте соединение'}</small>
            <button onclick="loadDayWorkouts('${date}')" class="btn btn--secondary btn--sm">Повторить</button>
        </div>`;
    });
}

        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function (m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }

        function openAddWorkoutModal() {
            document.getElementById('addWorkoutModal').hidden = false;
            document.body.style.overflow = 'hidden';
            const errorDiv = document.getElementById('addWorkoutError');
            if (errorDiv) {
                errorDiv.style.display = 'none';
                errorDiv.innerHTML = '';
            }
        }

        function closeAddWorkoutModal() {
            document.getElementById('addWorkoutModal').hidden = true;
            document.body.style.overflow = '';
            document.getElementById('addWorkoutForm')?.reset();
        }

        function openAddWorkoutModalForDate() {
            closeDayModal();
            openAddWorkoutModal();
            if (selectedDate) {
                const dateInput = document.querySelector('#addWorkoutForm input[name="scheduled_date"]');
                if (dateInput) dateInput.value = selectedDate;
            }
        }

        document.getElementById('addWorkoutForm')?.addEventListener('submit', async function (e) {
            e.preventDefault();

            const submitBtn = document.getElementById('addWorkoutSubmitBtn');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Добавление...';

            const errorDiv = document.getElementById('addWorkoutError');
            errorDiv.style.display = 'none';
            errorDiv.innerHTML = '';

            const formData = new FormData(this);

            try {
                const response = await fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    closeAddWorkoutModal();
                    showNotification('Тренировка успешно добавлена!', 'success');
                    setTimeout(() => location.reload(), 500);
                } else {
                    errorDiv.style.display = 'block';
                    if (data.errors) {
                        errorDiv.innerHTML = Object.values(data.errors).flat().join('<br>');
                    } else if (data.message) {
                        errorDiv.innerHTML = data.message;
                    } else {
                        errorDiv.innerHTML = 'Произошла ошибка при добавлении тренировки';
                    }
                }
            } catch (error) {
                errorDiv.style.display = 'block';
                errorDiv.innerHTML = 'Ошибка соединения. Пожалуйста, попробуйте снова.';
                console.error('Error:', error);
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });

        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.style.cssText = `
                                            position: fixed;
                                            top: 20px;
                                            right: 20px;
                                            background: ${type === 'success' ? '#4ADE80' : '#ef4444'};
                                            color: white;
                                            padding: 12px 20px;
                                            border-radius: 8px;
                                            z-index: 10000;
                                            animation: slideIn 0.3s ease;
                                            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                                        `;
            notification.textContent = message;
            document.body.appendChild(notification);

            if (!document.querySelector('#notification-styles')) {
                const style = document.createElement('style');
                style.id = 'notification-styles';
                style.textContent = `@keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }`;
                document.head.appendChild(style);
            }

            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100%)';
                notification.style.transition = 'all 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                closeDayModal();
                closeAddWorkoutModal();
            }
        });
    </script>
@endsection