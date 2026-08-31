/* =========================================
CYCORA — GLOBAL UI
Navigation + Dark Mode
========================================= */

/* =========================================
MOBILE NAVIGATION
========================================= */

const menuToggle =
document.getElementById('menuToggle');

const navLinks =
document.getElementById('navLinks');

if (menuToggle && navLinks) {


menuToggle.addEventListener(
    'click',
    () => {

        navLinks.classList.toggle('open');

        const isOpen =
            navLinks.classList.contains('open');

        menuToggle.setAttribute(
            'aria-expanded',
            isOpen
        );

    }
);


/* Close menu after clicking a link */

navLinks.querySelectorAll('a').forEach(
    (link) => {

        link.addEventListener(
            'click',
            () => {

                navLinks.classList.remove('open');

                menuToggle.setAttribute(
                    'aria-expanded',
                    'false'
                );

            }
        );

    }
);


/* Close menu when clicking outside */

document.addEventListener(
    'click',
    (event) => {

        if (
            !navLinks.contains(event.target) &&
            !menuToggle.contains(event.target)
        ) {

            navLinks.classList.remove('open');

            menuToggle.setAttribute(
                'aria-expanded',
                'false'
            );

        }

    }
);


}

/* =========================================
DARK MODE
========================================= */

const themeToggle =
document.getElementById('themeToggle');

function applyTheme(theme) {


if (theme === 'dark') {

    document.documentElement
        .setAttribute(
            'data-theme',
            'dark'
        );

    if (themeToggle) {

        themeToggle.textContent = '☀';

        themeToggle.setAttribute(
            'aria-label',
            'Switch to light mode'
        );

    }

}

else {

    document.documentElement
        .removeAttribute('data-theme');

    if (themeToggle) {

        themeToggle.textContent = '☾';

        themeToggle.setAttribute(
            'aria-label',
            'Switch to dark mode'
        );

    }

}


}

/* =========================================
LOAD SAVED THEME
========================================= */

const savedTheme =
localStorage.getItem('cycora-theme');

if (savedTheme === 'dark') {


applyTheme('dark');


}

else {


applyTheme('light');


}

/* =========================================
TOGGLE THEME
========================================= */

if (themeToggle) {

themeToggle.addEventListener(
    'click',
    () => {

        const currentTheme =
            document.documentElement
                .getAttribute('data-theme');


        if (currentTheme === 'dark') {

            localStorage.setItem(
                'cycora-theme',
                'light'
            );

            applyTheme('light');

        }

        else {

            localStorage.setItem(
                'cycora-theme',
                'dark'
            );

            applyTheme('dark');

        }

    }
);


}

/* =========================================
ESCAPE KEY
========================================= */

document.addEventListener(
'keydown',
(event) => {


    if (event.key !== 'Escape') {
        return;
    }


    if (navLinks && menuToggle) {

        navLinks.classList.remove('open');

        menuToggle.setAttribute(
            'aria-expanded',
            'false'
        );

    }

}


);
