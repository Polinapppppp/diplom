@extends('components/layout')

@section('title', 'Как это работает')

@section('content')
    <section class="how-it-works-page">
        <section style="background-image: url({{asset('assets/images/banners/4.png')}});"
            class="banner_main flex_row">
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
                                <a class="breadcrumbs__link" href="/how-it-works">Как это работает?</a>
                            </li>
                        </ol>
                    </nav>

                    <h1 class="cases_title_h1">Как это работает?</h1>
                    <a href="/workouts" class="light--btn form_btn">Выбрать первую тренировку</a>
                </div>
            </div>
        </section>

        <section class="hiw-steps top_mar btm_pad">
            <div class="container">
                <div class="title_content gap_10">
                    <p class="subtitle">Пошаговое руководство</p>
                    <h2 class="title">Начни за 4 шага</h2>
                </div>
                <div class="hiw-steps__grid top_pad">
                    <div class="hiw-step">
                        <div class="hiw-step__number">01</div>
                        <div class="hiw-step__image">
                            <img src="{{ asset('assets/images/mission/image.png') }}" alt="Выбор тренировки">
                        </div>
                        <h3 class="hiw-step__title">Выбери тренировку</h3>
                        <p class="hiw-step__text">
                            Ознакомься с каталогом программ. Каждая тренировка имеет уровень сложности,
                            целевые мышцы и необходимое оборудование.
                        </p>
                        <ul class="hiw-step__list">
                            <li>Фильтр по уровню: новичок, средний, продвинутый</li>
                            <li>Просмотр упражнений до старта</li>
                            <li>Видео-инструкции к каждому упражнению</li>
                        </ul>
                    </div>

                    <div class="hiw-step">
                        <div class="hiw-step__number">02</div>
                        <div class="hiw-step__image">
                            <img src="{{ asset('assets/images/mission/image2.png') }}" alt="Выполнение упражнений">
                        </div>
                        <h3 class="hiw-step__title">Выполняй упражнения</h3>
                        <p class="hiw-step__text">
                            Следуй плану тренировки: таймер подскажет время, счётчик — повторения.
                            Отдых между подходами контролируется автоматически.
                        </p>
                        <ul class="hiw-step__list">
                            <li>Встроенный таймер с круговым прогрессом</li>
                            <li>Звуковые сигналы окончания тренировки</li>
                            <li>Возможность поставить на паузу</li>
                        </ul>
                    </div>

                    <div class="hiw-step">
                        <div class="hiw-step__number">03</div>
                        <div class="hiw-step__image">
                            <img src="{{ asset('assets/images/mission/image3.png') }}" alt="Замеры и прогресс">
                        </div>
                        <h3 class="hiw-step__title">Отслеживай прогресс</h3>
                        <p class="hiw-step__text">
                            Записывай замеры веса, груди, талии и бёдер. График наглядно покажет динамику
                            изменений.
                        </p>
                        <ul class="hiw-step__list">
                            <li>Ежедневные замеры в личном кабинете</li>
                            <li>График динамики по каждому параметру</li>
                            <li>История всех записей в таблице</li>
                        </ul>
                    </div>

                    <div class="hiw-step">
                        <div class="hiw-step__number">04</div>
                        <div class="hiw-step__image">
                            <img src="{{ asset('assets/images/mission/image4.png') }}" alt="Достижения">
                        </div>
                        <h3 class="hiw-step__title">Получай достижения</h3>
                        <p class="hiw-step__text">
                            За регулярные тренировки и достижение целей начисляются награды.
                            Собери всю коллекцию!
                        </p>
                        <ul class="hiw-step__list">
                            <li>Цветные карточки достижений в профиле</li>
                            <li>Дата разблокировки каждой награды</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="hiw-calendar top_pad btm_pad">
            <div class="container">
                <div class="hiw-calendar__grid">
                    <div class="hiw-calendar__image">
                        <img src="{{ asset('assets/images/mission/image5.png') }}" alt="Календарь тренировок">
                    </div>
                    <div class="hiw-calendar__content">
                        <p class="hiw-calendar__subtitle">Планирование</p>
                        <h2 class="hiw-calendar__title">Календарь тренировок</h2>
                        <p class="hiw-calendar__text">
                            Запланируй тренировки на неделю вперёд. Цветные метки показывают статус:
                            синий — запланирована, жёлтый — в процессе, зелёный — выполнена, серая — пропущена.
                        </p>
                        <ul class="hiw-calendar__features">
                            <li>
                                <span class="hiw-dot" style="background: #60A5FA;"></span>
                                Запланирована
                            </li>
                            <li>
                                <span class="hiw-dot" style="background: #FBBF24;"></span>
                                В процессе
                            </li>
                            <li>
                                <span class="hiw-dot" style="background: #4ADE80;"></span>
                                Выполнена
                            </li>
                            <li>
                                <span class="hiw-dot" style="background: #94A3B8;"></span>
                                Пропущена
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="section  faq-mobile-accordion text_block__v7 container top_pad btm_pad40">
            <div class="title_content gap_10">
                <p class="subtitle">Ответы на вопросы</p>
                <h2 class="title">Часто спрашивают</h2>
            </div>
            <div class="text_block__v7--conetnt">
                <div class="questions_block__tabs">
                    <div class="questions_tab">
                        <p> Нужно ли оборудование для тренировок?
                        </p>
                    </div>
                    <div class="questions_tab">
                        <p> Как часто нужно тренироваться?
                        </p>
                    </div>
                    <div class="questions_tab">
                        <p> Что делать, если пропустил тренировку?
                        </p>
                    </div>
                    <div class="questions_tab">
                        <p> Как правильно делать замеры?
                        </p>
                    </div>
                    <div class="questions_tab">
                        <p> Можно ли менять уровень сложности?
                        </p>
                    </div>
                </div>
                <div class="questions_block__right">
                    <div class="question_content flex_column active">
                        <div class="questions_title">
                            <p class="questions_title_subtitle">ОБЩИЕ ВОПРОСЫ</p>
                            <h3 class="questions_title_title">Нужно ли оборудование для тренировок?</h3>
                            <p class="questions_text">
                                Нет — у нас есть программы на собственный вес. Но для прогресса рекомендуем
                                минимальный набор: гантели, коврик и эспандер. В карточке каждой тренировки
                                указано необходимое оборудование.
                            </p>
                        </div>

                    </div>
                    <div class="question_content flex_column">
                        <div class="questions_title">
                            <p class="questions_title_subtitle">ОБЩИЕ ВОПРОСЫ</p>
                            <h3 class="questions_title_title">Как часто нужно тренироваться?</h3>
                            <p class="questions_text">
                                Оптимально — 3–4 раза в неделю с перерывами между днями. Начинающим
                                достаточно 2–3 тренировок. Главное — регулярность, а не интенсивность.
                            </p>
                        </div>

                    </div>
                    <div class="question_content flex_column">
                        <div class="questions_title">
                            <p class="questions_title_subtitle">ОБЩИЕ ВОПРОСЫ</p>
                            <h3 class="questions_title_title">Что делать, если пропустил тренировку?</h3>
                            <p class="questions_text">
                                Пропущенная тренировка автоматически отмечается в календаре серым цветом.
                                Не переживай — просто продолжи по плану со следующей. Не пытайся «нагнать»
                                двумя тренировками подряд.
                            </p>
                        </div>
                    </div>
                    <div class="question_content flex_column">
                        <div class="questions_title">
                            <p class="questions_title_subtitle">ОБЩИЕ ВОПРОСЫ</p>
                            <h3 class="questions_title_title">Как правильно делать замеры?</h3>
                            <p class="questions_text">
                                Замеры делаются утром натощак, 1 раз в день. Грудь — по соскам на выдохе,
                                талия — в самом узком месте, бёдра — по наибольшей окружности. Используй
                                одну и ту же рулетку.
                            </p>
                        </div>

                    </div>
                    <div class="question_content flex_column">
                        <div class="questions_title">
                            <p class="questions_title_subtitle">ОБЩИЕ ВОПРОСЫ</p>
                            <h3 class="questions_title_title">Можно ли менять уровень сложности?</h3>
                            <p class="questions_text">
                                Да — в любой момент. Если программа даётся легко, переходи на уровень выше.
                                Если сложно — снизь нагрузку. Слушай своё тело, а не амбиции.
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <div class="top_pad container btm_pad">
            <section class="section text_block__v2 pad_24"
                style="background-image: url({{ asset('assets/images/form/form.jpg') }});">
                <div class="text_block__v2--content">
                    <div class="text_block__v2--title">
                        <h2>Готов<span class="form-span"> начать?</span></h2>
                        <p>Первая тренировка уже ждёт. Регистрация занимает меньше минуты.</p>
                    </div>
                    <div class="form_buttons gap_24 flex_row">
                        <button class="light--btn form_btn"><a href="/workouts">Выбрать тренировку</a></button>
                        <button class="dark--btn form_btn"><a href="/register">Создать аккаунт</a></button>
                    </div>
                </div>
            </section>
        </div>
    </section>
    <script>
        const faqSection = document.querySelector('.faq-mobile-accordion');
        if (faqSection) {
            const tabs = Array.from(faqSection.querySelectorAll('.questions_tab'));
            const contents = Array.from(faqSection.querySelectorAll('.question_content'));
            const rightContainer = faqSection.querySelector('.questions_block__right');
            const MOBILE_BREAKPOINT = 1100;
            let activeIndex = 0;
            let isMobileMode = window.innerWidth <= MOBILE_BREAKPOINT;
            function initMobileLayout() {
                if (window.innerWidth <= MOBILE_BREAKPOINT) {
                    contents.forEach((content, index) => {
                        if (rightContainer && content.parentElement === rightContainer) {
                            rightContainer.removeChild(content);
                        }
                        if (tabs[index]) {
                            tabs[index].after(content);
                        }
                    });
                    isMobileMode = true;
                }
            }
            tabs.forEach((tab, index) => {
                tab.addEventListener('click', function (e) {
                    e.preventDefault();
                    const isMobile = window.innerWidth <= MOBILE_BREAKPOINT;
                    if (isMobile) {
                        const isAlreadyActive = tab.classList.contains('active');
                        if (isAlreadyActive) {
                            tab.classList.remove('active');
                            contents[index].classList.remove('active');
                            contents[index].style.maxHeight = null;
                            return;
                        }
                        tab.classList.add('active');
                        contents[index].classList.add('active');
                        contents[index].style.maxHeight =
                            contents[index].scrollHeight + 'px';
                        tabs.forEach((t, i) => {
                            if (i !== index) {
                                t.classList.remove('active');
                                contents[i].classList.remove('active');
                                contents[i].style.maxHeight = null;
                            }
                        });
                        scrollToActiveTab(tab);
                    } else {
                        tabs.forEach((t, i) => {
                            if (i === index) {
                                t.classList.add('active');
                                contents[i].classList.add('active');
                            } else {
                                t.classList.remove('active');
                                contents[i].classList.remove('active');
                            }
                        });
                        activeIndex = index;
                    }
                });
            });
            let resizeTimer;
            window.addEventListener('resize', function () {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function () {
                    const mobileNow = window.innerWidth <= MOBILE_BREAKPOINT;
                    if (mobileNow !== isMobileMode) {
                        if (mobileNow) {
                            contents.forEach((content, index) => {
                                if (rightContainer && content.parentElement === rightContainer) {
                                    rightContainer.removeChild(content);
                                }
                                if (tabs[index]) {
                                    tabs[index].after(content);
                                }
                            });
                        } else {
                            contents.forEach(content => {
                                if (rightContainer && content.parentElement !== rightContainer) {
                                    rightContainer.appendChild(content);
                                }
                            });
                        }
                        isMobileMode = mobileNow;
                    }
                }, 250);
            });
            initMobileLayout();
            if (tabs.length) {
                tabs[0].classList.add('active');
                contents[0].classList.add('active');

                contents[0].style.maxHeight =
                    contents[0].scrollHeight + 'px';
            }
        }
    </script>
@endsection