<?php

require_once 'config/auth.php';
require_once 'config/database.php';

requireLogin();

$userId = getUserId();


// =========================================
// GET FOCUS HISTORY
// =========================================

$stmt = $pdo->prepare(
    "SELECT
        focus_sessions.id,
        focus_sessions.duration,
        focus_sessions.started_at,
        focus_sessions.ended_at,
        focus_sessions.completed,
        tasks.title AS task_name,
        subjects.name AS subject_name

     FROM focus_sessions

     LEFT JOIN tasks
        ON focus_sessions.task_id = tasks.id

     LEFT JOIN subjects
        ON focus_sessions.subject_id = subjects.id

     WHERE focus_sessions.user_id = ?

     ORDER BY focus_sessions.started_at DESC"
);

$stmt->execute([$userId]);

$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);


// =========================================
// CALCULATE TOTAL FOCUS TIME
// =========================================

$totalMinutes = 0;

foreach ($sessions as $session) {

    $totalMinutes += (int) $session["duration"];

}


$totalHours =
    intdiv($totalMinutes, 60);

$remainingMinutes =
    $totalMinutes % 60;


?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Cycora — History</title>

    <link
        rel="stylesheet"
        href="assets/css/style.css"
    >

</head>


<body>


<!-- ==============================
     HEADER
     ============================== -->

<header class="site-header">

    <div class="container nav">


        <a
            href="index.php"
            class="brand"
        >

            <span class="brand-mark">
                C
            </span>

            <span>
                Cycora
            </span>

        </a>


        <nav
            class="nav-links"
            id="navLinks"
        >


            <a
                href="index.php"
                class="nav-link"
            >
                Dashboard
            </a>


            <a
                href="tasks.php"
                class="nav-link"
            >
                Tasks
            </a>


            <a
                href="subjects.php"
                class="nav-link"
            >
                Subjects
            </a>


            <a
                href="timer.php"
                class="nav-link"
            >
                Focus
            </a>


            <a
                href="history.php"
                class="nav-link active"
            >
                History
            </a>


            <a
                href="rewards.php"
                class="nav-link"
            >
                Rewards
            </a>


            <a
                href="logout.php"
                class="nav-link"
            >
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
     MAIN CONTENT
     ============================== -->

<main>

    <div class="container">


        <!-- ==========================
             PAGE HEADER
             ========================== -->

        <section class="page-header">


            <div>

                <p class="eyebrow">
                    Progress
                </p>


                <h1>
                    Focus History
                </h1>


                <p class="page-description">
                    Look back at the sessions you've completed.
                </p>

            </div>


        </section>



        <!-- ==========================
             TOTAL FOCUS
             ========================== -->

        <section class="stats-grid">


            <div class="card stat-card">

                <p class="stat-label">
                    Total Focus Time
                </p>


                <p class="stat-value">

                    <?php if ($totalHours > 0): ?>

                        <?= $totalHours ?>h
                        <?= $remainingMinutes ?>m

                    <?php else: ?>

                        <?= $totalMinutes ?>m

                    <?php endif; ?>

                </p>


                <p class="stat-description">
                    Total recorded focus time
                </p>

            </div>


            <div class="card stat-card">

                <p class="stat-label">
                    Sessions
                </p>


                <p class="stat-value">
                    <?= count($sessions) ?>
                </p>


                <p class="stat-description">
                    Focus sessions recorded
                </p>

            </div>


            <div class="card stat-card">

                <p class="stat-label">
                    Completed
                </p>


                <p class="stat-value">

                    <?php

                    $completedCount = 0;

                    foreach ($sessions as $session) {

                        if ($session["completed"]) {
                            $completedCount++;
                        }

                    }

                    echo $completedCount;

                    ?>

                </p>


                <p class="stat-description">
                    Completed focus sessions
                </p>

            </div>


        </section>



        <!-- ==========================
             HISTORY LIST
             ========================== -->

        <section class="card history-card">


            <div class="card-header">

                <h2>
                    Recent Sessions
                </h2>


                <span>
                    <?= count($sessions) ?> sessions
                </span>

            </div>



            <?php if (empty($sessions)): ?>


                <div class="tasks-empty">


                    <strong>
                        No focus sessions yet.
                    </strong>


                    <span>
                        Complete your first focus session and it will appear here.
                    </span>


                </div>


            <?php else: ?>


                <div class="history-list">


                    <?php foreach ($sessions as $session): ?>


                        <article class="history-item">


                            <div class="history-item-content">


                                <div class="history-item-main">


                                    <h3>

                                        <?= htmlspecialchars(
                                            $session["task_name"]
                                                ?? "Focus Session"
                                        ) ?>

                                    </h3>


                                    <?php if (!empty($session["subject_name"])): ?>

                                        <span class="history-subject">

                                            <?= htmlspecialchars(
                                                $session["subject_name"]
                                            ) ?>

                                        </span>

                                    <?php endif; ?>


                                </div>


                                <div class="history-item-meta">


                                    <span>

                                        <?= (int) $session["duration"] ?>
                                        min

                                    </span>


                                    <span>
                                        •
                                    </span>


                                    <span>

                                        <?= date(
                                            "M j, Y · g:i A",
                                            strtotime(
                                                $session["started_at"]
                                            )
                                        ) ?>

                                    </span>


                                </div>


                            </div>


                            <div class="history-status">


                                <?php if ($session["completed"]): ?>

                                    <span class="history-completed">
                                        Completed
                                    </span>

                                <?php else: ?>

                                    <span class="history-incomplete">
                                        Incomplete
                                    </span>

                                <?php endif; ?>


                            </div>


                        </article>


                    <?php endforeach; ?>


                </div>


            <?php endif; ?>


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
            Keep it simple.
        </p>


    </div>

</footer>



<!-- ==============================
     NAVIGATION + DARK MODE
     ============================== -->

<script>


/* Mobile Navigation */

const menuToggle =
    document.getElementById('menuToggle');


const navLinks =
    document.getElementById('navLinks');


if (menuToggle && navLinks) {

    menuToggle.addEventListener(
        'click',
        () => {

            const isOpen =
                navLinks.classList.toggle('open');

            menuToggle.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );

        }
    );

}



/* Dark Mode */

const themeToggle =
    document.getElementById('themeToggle');


if (themeToggle) {


    const savedTheme =
        localStorage.getItem('cycora-theme');


    if (savedTheme === 'dark') {

        document.documentElement.setAttribute(
            'data-theme',
            'dark'
        );

        themeToggle.textContent = '☀';

    }


    themeToggle.addEventListener(
        'click',
        () => {

            const currentTheme =
                document.documentElement.getAttribute(
                    'data-theme'
                );


            if (currentTheme === 'dark') {

                document.documentElement.removeAttribute(
                    'data-theme'
                );

                themeToggle.textContent = '☾';

                themeToggle.setAttribute(
                    'aria-label',
                    'Switch to dark mode'
                );

                localStorage.setItem(
                    'cycora-theme',
                    'light'
                );


            } else {

                document.documentElement.setAttribute(
                    'data-theme',
                    'dark'
                );

                themeToggle.textContent = '☀';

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
