document.addEventListener('DOMContentLoaded', () => {
    const prefersDarkScheme = window.matchMedia('(prefers-color-scheme: dark)');
    const darkModeToggle = document.querySelector('#darkModeToggle');
    const rootElement = document.documentElement;
    const storedTheme = localStorage.getItem('cms-theme');

    const applyTheme = (theme) => {
        if (theme === 'dark') {
            document.body.classList.add('dark-mode');
            rootElement.setAttribute('data-bs-theme', 'dark');
            if (darkModeToggle) {
                darkModeToggle.innerHTML = '<i class="fa-solid fa-sun me-2"></i>Light Mode';
            }
        } else {
            document.body.classList.remove('dark-mode');
            rootElement.setAttribute('data-bs-theme', 'light');
            if (darkModeToggle) {
                darkModeToggle.innerHTML = '<i class="fa-solid fa-moon me-2"></i>Dark Mode';
            }
        }
    };

    if (storedTheme) {
        applyTheme(storedTheme);
    } else if (prefersDarkScheme.matches) {
        applyTheme('dark');
    } else {
        applyTheme('light');
    }

    if (darkModeToggle) {
        darkModeToggle.addEventListener('click', () => {
            const isDark = document.body.classList.toggle('dark-mode');
            const theme = isDark ? 'dark' : 'light';
            rootElement.setAttribute('data-bs-theme', theme);
            localStorage.setItem('cms-theme', theme);
            applyTheme(theme);
        });
    }

    if (typeof AOS !== 'undefined') {
        AOS.init({
            once: true,
            offset: 120,
            duration: 600,
            easing: 'ease-in-out',
        });
    }

    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', function (event) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                event.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start',
                });
            }
        });
    });
});

