<?php

require_once 'config/auth.php';

requireLogin();

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Cycora — Rewards</title>

    <link
        rel="stylesheet"
        href="assets/css/style.css">

</head>


<body>


<!-- ==============================
     HEADER
     ============================== -->

<header class="site-header">

    <div class="container nav">


        <a
            href="index.php"
            class="brand">

            <span class="brand-mark">
                C
            </span>

            <span>
                Cycora
            </span>

        </a>


        <nav
            class="nav-links"
            id="navLinks">


            <a
                href="index.php"
                class="nav-link">

                Dashboard

            </a>


            <a
                href="tasks.php"
                class="nav-link">

                Tasks

            </a>


            <a
                href="subjects.php"
                class="nav-link">

                Subjects

            </a>


            <a
                href="timer.php"
                class="nav-link">

                Focus

            </a>


            <a
                href="history.php"
                class="nav-link">

                History

            </a>


            <a
                href="rewards.php"
                class="nav-link active">

                Rewards

            </a>


            <a
                href="logout.php"
                class="nav-link">

                Log out

            </a>


        </nav>


        <div class="nav-actions">


            <button
                type="button"
                class="theme-toggle"
                id="themeToggle"
                aria-label="Switch to dark mode">

                ☾

            </button>


            <button
                type="button"
                class="menu-toggle"
                id="menuToggle"
                aria-label="Open navigation menu"
                aria-expanded="false">

                <span></span>

            </button>


        </div>


    </div>

</header>



<!-- ==============================
     MAIN CONTENT
     ============================== -->

<main>

    <div class="container">


        <section class="coming-soon-page">


            <div class="coming-soon-card">


                <span class="coming-soon-mark">
                    ✦
                </span>


                <p class="eyebrow">
                    Something to look forward to
                </p>


                <h1>
                    Rewards are coming soon.
                </h1>


                <p class="coming-soon-description">
                    We're keeping Cycora focused and simple for now.
                    Rewards and achievements will be added in a future update.
                </p>


                <a
                    href="index.php"
                    class="button primary">

                    Back to Dashboard

                </a>


            </div>


        </section>


    </div>

</main>



<!-- ==============================
     FOOTER
     ============================== -->

<footer>

    <div class="container footer-inner">


        <div>

            <span class="footer-brand">
                Cycora
            </span>

            <p>
                Focus. Rest. Repeat.
            </p>

        </div>


        <p>
            More features coming soon.
        </p>


    </div>

</footer>



<!-- ==============================
     NAVIGATION + DARK MODE
     ============================== -->

<script>


/* Mobile Navigation */

const menuToggle =
    document.getElementById(
        'menuToggle'
    );


const navLinks =
    document.getElementById(
        'navLinks'
    );


if (menuToggle && navLinks) {

    menuToggle.addEventListener(
        'click',
        () => {

            const isOpen =
                navLinks.classList.toggle(
                    'open'
                );

            menuToggle.setAttribute(
                'aria-expanded',
                isOpen
                    ? 'true'
                    : 'false'
            );

        }
    );

}


/* Dark Mode */

const themeToggle =
    document.getElementById(
        'themeToggle'
    );


if (themeToggle) {


    const savedTheme =
        localStorage.getItem(
            'cycora-theme'
        );


    if (savedTheme === 'dark') {

        document.documentElement
            .setAttribute(
                'data-theme',
                'dark'
            );

        themeToggle.textContent =
            '☀';

        themeToggle.setAttribute(
            'aria-label',
            'Switch to light mode'
        );

    }


    themeToggle.addEventListener(
        'click',
        () => {

            const currentTheme =
                document.documentElement
                    .getAttribute(
                        'data-theme'
                    );


            if (
                currentTheme === 'dark'
            ) {

                document.documentElement
                    .removeAttribute(
                        'data-theme'
                    );

                themeToggle.textContent =
                    '☾';

                themeToggle.setAttribute(
                    'aria-label',
                    'Switch to dark mode'
                );

                localStorage.setItem(
                    'cycora-theme',
                    'light'
                );


            } else {

                document.documentElement
                    .setAttribute(
                        'data-theme',
                        'dark'
                    );

                themeToggle.textContent =
                    '☀';

                themeToggle.setAttribute(
                    'aria-label',
                    'Switch to light mode'
                );

                localStorage.setItem(
                    'cycora-theme',
                    'dark'
                );

            }

        }
    );

}


</script>


</body>

</html>
