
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

    <title>Cycora — Focus</title>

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
                    class="nav-link active">

                    Focus

                </a>


                <a
                    href="history.php"
                    class="nav-link">

                    History

                </a>


                <a
                    href="rewards.php"
                    class="nav-link">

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
                    aria-label="Switch to dark mode"
                >
                    ☾
                </button>



                <button
                    type="button"
                    class="menu-toggle"
                    id="menuToggle"
                    aria-label="Open navigation menu"
                    aria-expanded="false"
                >
                    <span></span>
                </button>


            </div>


        </div>

    </header>



    <!-- ==============================
         MAIN
         ============================== -->

    <main>

        <div class="container">


            <!-- ==========================
                 PAGE HEADER
                 ========================== -->

            <section class="page-header timer-page-header">


                <div>

                    <p class="eyebrow">
                        Study Session
                    </p>


                    <h1>
                        Focus.
                    </h1>


                    <p class="page-description">
                        Choose a task, set your time, and get to work.
                    </p>

                </div>


            </section>



            <!-- ==========================
                 TIMER
                 ========================== -->

            <section class="focus-layout">


                <!-- TIMER CARD -->

                <div class="focus-card">


                    <div class="focus-card-top">


                        <div>

                            <span
                                class="focus-mode"
                                id="timerMode">

                                FOCUS

                            </span>


                            <p
                                class="focus-status"
                                id="timerStatus">

                                Ready when you are.

                            </p>

                        </div>


                        <span
                            class="session-count"
                            id="sessionCount">

                            Session 1

                        </span>


                    </div>



                    <!-- TIMER DISPLAY -->

                    <div
                        class="large-timer"
                        id="timerDisplay">

                        25:00

                    </div>



                    <!-- CURRENT TASK -->

                    <div class="current-task">


                        <span>
                            CURRENT TASK
                        </span>


                        <strong
                            id="currentTask">

                            Finish Java Assignment

                        </strong>


                    </div>



                    <!-- CONTROLS -->

                    <div class="focus-controls">


                        <button
                            type="button"
                            class="button primary"
                            id="startButton">

                            Start

                        </button>


                        <button
                            type="button"
                            class="button"
                            id="resetButton">

                            Reset

                        </button>


                    </div>


                </div>



                <!-- ==========================
                     SETTINGS
                     ========================== -->

                <aside class="focus-settings">


                    <!-- TASK -->

                    <div class="focus-setting-card">


                        <div class="setting-heading">

                            <h2>
                                Task
                            </h2>

                            <span>
                                What are you working on?
                            </span>

                        </div>


                        <select
                            id="taskSelect"
                            class="focus-select">


                            <option value="Finish Java Assignment">
                                Finish Java Assignment
                            </option>


                            <option value="Review DSA Trees">
                                Review DSA Trees
                            </option>


                            <option value="Networking Quiz">
                                Networking Quiz
                            </option>


                            <option value="Read Networking Chapter 5">
                                Read Networking Chapter 5
                            </option>


                        </select>


                    </div>



                    <!-- PRESETS -->

                    <div class="focus-setting-card">


                        <div class="setting-heading">

                            <h2>
                                Presets
                            </h2>

                            <span>
                                Choose your focus cycle.
                            </span>

                        </div>


                        <div class="preset-grid">


                            <button
                                type="button"
                                class="preset active"
                                data-focus="25"
                                data-break="5">

                                <strong>
                                    25 / 5
                                </strong>

                                <small>
                                    Short focus
                                </small>

                            </button>


                            <button
                                type="button"
                                class="preset"
                                data-focus="50"
                                data-break="10">

                                <strong>
                                    50 / 10
                                </strong>

                                <small>
                                    Deep work
                                </small>

                            </button>


                            <button
                                type="button"
                                class="preset"
                                data-focus="90"
                                data-break="20">

                                <strong>
                                    90 / 20
                                </strong>

                                <small>
                                    Long session
                                </small>

                            </button>


                        </div>


                    </div>



                    <!-- CUSTOM -->

                    <div class="focus-setting-card">


                        <div class="setting-heading">

                            <h2>
                                Custom
                            </h2>

                            <span>
                                Set your own cycle.
                            </span>

                        </div>


                        <div class="custom-time">


                            <div>

                                <label
                                    for="customFocus">

                                    Focus

                                </label>


                                <input
                                    type="number"
                                    id="customFocus"
                                    min="1"
                                    max="180"
                                    value="25">

                            </div>


                            <div>

                                <label
                                    for="customBreak">

                                    Break

                                </label>


                                <input
                                    type="number"
                                    id="customBreak"
                                    min="1"
                                    max="60"
                                    value="5">

                            </div>


                            <button
                                type="button"
                                class="button"
                                id="applyCustom">

                                Apply

                            </button>


                        </div>


                    </div>



                    <!-- BREAK SUGGESTION -->

                    <div class="break-suggestion">


                        <span>
                            BREAK IDEA
                        </span>


                        <strong
                            id="breakSuggestion">

                            Drink some water.

                        </strong>


                        <button
                            type="button"
                            id="newSuggestion">

                            Another idea →

                        </button>


                    </div>


                </aside>


            </section>



            <!-- ==========================
                 SIMPLE CYCLE INDICATOR
                 ========================== -->

            <section class="cycle-section">


                <div class="cycle-title">

                    <p class="eyebrow">
                        The Cycle
                    </p>

                    <h2>
                        Focus. Rest. Repeat.
                    </h2>

                </div>


                <div class="cycle">


                    <div class="cycle-step active">

                        <span>
                            01
                        </span>

                        <strong>
                            Focus
                        </strong>

                        <small>
                            Do the work.
                        </small>

                    </div>


                    <div class="cycle-line"></div>


                    <div class="cycle-step">

                        <span>
                            02
                        </span>

                        <strong>
                            Break
                        </strong>

                        <small>
                            Step away.
                        </small>

                    </div>


                    <div class="cycle-line"></div>


                    <div class="cycle-step">

                        <span>
                            03
                        </span>

                        <strong>
                            Repeat
                        </strong>

                        <small>
                            Keep going.
                        </small>

                    </div>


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
                Make the next session count.
            </p>


        </div>

    </footer>



    <!-- ==============================
         JAVASCRIPT
         ============================== -->

    <script src="assets/js/timer.js"></script>



    <!-- NAVIGATION + THEME -->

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
                        isOpen ? 'true' : 'false'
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


            if (
                savedTheme === 'dark'
            ) {

                document.documentElement
                    .setAttribute(
                        'data-theme',
                        'dark'
                    );


                themeToggle.textContent =
                    '☀';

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

