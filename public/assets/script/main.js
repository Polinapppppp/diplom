const burgerBtn = document.getElementById('burgerBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const headerInner = document.querySelector('.header__inner');

    if (burgerBtn && mobileMenu) {
        burgerBtn.addEventListener('click', () => {
            burgerBtn.classList.toggle('active');
            mobileMenu.classList.toggle('active');

            if (mobileMenu.classList.contains('active')) {
                if (headerInner) headerInner.style.background = '#2c2c2c82';
                document.body.style.overflow = 'hidden';
            } else {
                if (headerInner) headerInner.style.background = '#2c2c2c82';
                document.body.style.overflow = '';
            }
        });

        const mobileLinks = mobileMenu.querySelectorAll('.nav__link');
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                burgerBtn.classList.remove('active');
                mobileMenu.classList.remove('active');
                if (headerInner) headerInner.style.background = '#2c2c2c82';
                document.body.style.overflow = '';
            });
        });

        document.addEventListener('click', (e) => {
            if (!burgerBtn.contains(e.target) && !mobileMenu.contains(e.target)) {
                burgerBtn.classList.remove('active');
                mobileMenu.classList.remove('active');
                if (headerInner) headerInner.style.background = '#2c2c2c82';
                document.body.style.overflow = '';
            }
        });
    }