<header class="header">
    <div class="container">
        <div class="header__inner ">
            <div class="header__top">
                <a class="logo" href="/">
                    <img src="{{ asset('assets/images/logo/logo.png') }}" alt="" class="logo_img"> 
                </a>

                <nav aria-label="Основная навигация" class="desktop-nav">
                    <ul class="nav__list">
                        <?php if (auth()->check() && auth()->user()->role == 'admin'): ?>
                        <li class="nav__item"><a class="nav__link" href="/admin">Админ-панель</a></li>
                        <?php else:?>
                        <li class="nav__item"><a class="nav__link" href="/">Главная</a></li>
                        <li class="nav__item"><a class="nav__link" href="/workouts">Тренировки</a></li>
                        <li class="nav__item"><a class="nav__link" href="/how-it-works">Как это работает?</a></li>
                        <?php endif?>
                    </ul>
                </nav>
                <div class="buttons_header">
                    <?php if (auth()->user()):?>
                    <a href="/profile"><button class="dark--btn header_btn">Профиль</button></a>
                    <?php else:?>
                    <a href="/login"><button class="light--btn header_btn">Войти</button></a>
                    <?php endif?>

                    <button class="burger-btn" id="burgerBtn" type="button">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>

            <div class="mobile-menu" id="mobileMenu">
                <ul class="nav__list">
                    @if(auth()->check() && auth()->user()->role == 'admin')
                        <li class="nav__item"><a class="nav__link" href="/admin">Админ-панель</a></li>
                    @else
                        <li class="nav__item"><a class="nav__link" href="/">Главная</a></li>
                        <li class="nav__item"><a class="nav__link" href="/workouts">Тренировки</a></li>
                        <li class="nav__item"><a class="nav__link" href="/how-it-works">Как это работает?</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</header>