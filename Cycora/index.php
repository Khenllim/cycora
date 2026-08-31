<?php

require_once 'config/auth.php';
require_once 'config/database.php';

requireLogin();

$userId = getUserId();


// =========================================
// DATE / TIME
// =========================================

$today = date('Y-m-d');
$currentHour = (int) date('G');

if ($currentHour >= 5 && $currentHour < 12) {
    $greeting = "Good morning.";
} elseif ($currentHour >= 12 && $currentHour < 18) {
    $greeting = "Good afternoon.";
} else {
    $greeting = "Good evening.";
}

$todayLabel = date('l · F j');


// =========================================
// HANDLE DASHBOARD TASK TOGGLE
// =========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    if ($action === "toggle") {

        $taskId = (int) ($_POST["task_id"] ?? 0);

        if ($taskId > 0) {

            $stmt = $pdo->prepare(
                "UPDATE tasks
                 SET completed = NOT completed
                 WHERE id = ?
                 AND user_id = ?"
            );

            $stmt->execute([
                $taskId,
                $userId
            ]);
        }

        header("Location: index.php");
        exit;
    }
}


// =========================================
// TODAY'S TASKS
// =========================================

$stmt = $pdo->prepare(
    "SELECT
        tasks.id,
        tasks.title,
        tasks.priority,
        tasks.completed,
        tasks.due_date,
        subjects.name AS subject_name

     FROM tasks

     LEFT JOIN subjects
        ON tasks.subject_id = subjects.id

     WHERE tasks.user_id = ?
     AND tasks.due_date = ?

     ORDER BY
        tasks.completed ASC,
        CASE tasks.priority
            WHEN 'High' THEN 1
            WHEN 'Normal' THEN 2
            WHEN 'Low' THEN 3
            ELSE 4
        END ASC,
        tasks.created_at DESC

     LIMIT 10"
);

$stmt->execute([
    $userId,
    $today
]);

$todayTasks = $stmt->fetchAll(PDO::FETCH_ASSOC);


// =========================================
// TODAY'S TASK COUNTS
// =========================================

$totalToday = count($todayTasks);

$completedToday = 0;

foreach ($todayTasks as $task) {

    if ((int) $task["completed"] === 1) {
        $completedToday++;
    }
}


// =========================================
// FOCUS TIME THIS WEEK
// =========================================

$weekStart = date(
    'Y-m-d 00:00:00',
    strtotime('monday this week')
);

$weekEnd = date(
    'Y-m-d 23:59:59',
    strtotime('sunday this week')
);

$stmt = $pdo->prepare(
    "SELECT
        COALESCE(SUM(duration), 0) AS total_duration

     FROM focus_sessions

     WHERE user_id = ?
     AND started_at >= ?
     AND started_at <= ?
     AND completed = 1"
);

$stmt->execute([
    $userId,
    $weekStart,
    $weekEnd
]);

$studyTimeSeconds =
    (int) $stmt->fetchColumn();


// =========================================
// FORMAT STUDY TIME
// =========================================

$studyHours =
    floor($studyTimeSeconds / 3600);

$studyMinutes =
    floor(($studyTimeSeconds % 3600) / 60);

if ($studyHours > 0) {

    $studyTimeLabel =
        $studyHours . "h " .
        $studyMinutes . "m";

} else {

    $studyTimeLabel =
        $studyMinutes . "m";
}


// =========================================
// COMPLETED TASKS THIS WEEK
// =========================================
//
// We do not assume a completed_at column exists.
// Instead, use the existing tasks data safely.
// =========================================

$stmt = $pdo->prepare(
    "SELECT COUNT(*)
     FROM tasks
     WHERE user_id = ?
     AND completed = 1"
);

$stmt->execute([$userId]);

$completedTasks =
    (int) $stmt->fetchColumn();


// =========================================
// STUDY STREAK
// =========================================
//
// Based on completed focus sessions.
// =========================================

$stmt = $pdo->prepare(
    "SELECT DISTINCT DATE(started_at) AS study_date
     FROM focus_sessions
     WHERE user_id = ?
     AND completed = 1
     ORDER BY study_date DESC"
);

$stmt->execute([$userId]);

$studyDates =
    $stmt->fetchAll(PDO::FETCH_COLUMN);

$streak = 0;

if (!empty($studyDates)) {

    $expectedDate = new DateTime();

    foreach ($studyDates as $date) {

        $dateObject =
            new DateTime($date);

        $expected =
            $expectedDate->format('Y-m-d');

        if ($dateObject->format('Y-m-d') === $expected) {

            $streak++;

            $expectedDate->modify('-1 day');

        } else {

            break;
        }
    }
}


// =========================================
// WEEKLY GOAL
// =========================================

$weeklyGoalMinutes = 600; // 10 hours

$weeklyGoalSeconds =
    $weeklyGoalMinutes * 60;

$progressPercent = 0;

if ($weeklyGoalSeconds > 0) {

    $progressPercent =
        ($studyTimeSeconds / $weeklyGoalSeconds) * 100;

}

$progressPercent =
    min(100, max(0, $progressPercent));


// =========================================
// UPCOMING DEADLINES
// =========================================

$stmt = $pdo->prepare(
    "SELECT
        tasks.title,
        tasks.due_date,
        subjects.name AS subject_name

     FROM tasks

     LEFT JOIN subjects
        ON tasks.subject_id = subjects.id

     WHERE tasks.user_id = ?
     AND tasks.completed = 0
     AND tasks.due_date IS NOT NULL
     AND tasks.due_date >= ?

     ORDER BY tasks.due_date ASC

     LIMIT 5"
);

$stmt->execute([
    $userId,
    $today
]);

$deadlines =
    $stmt->fetchAll(PDO::FETCH_ASSOC);


// =========================================
// FOCUS TASK
// =========================================

$focusTask = null;

if (!empty($todayTasks)) {

    foreach ($todayTasks as $task) {

        if ((int) $task["completed"] === 0) {

            $focusTask = $task["title"];

            break;
        }
    }

    if ($focusTask === null) {

        $focusTask =
            $todayTasks[0]["title"];
    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0"

>

<title>Cycora — Focus. Rest. Repeat.</title>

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
        class="nav-link active"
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
        class="nav-link"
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


<!-- DASHBOARD HEADING -->

<section class="dashboard-header">

    <div>

        <p class="eyebrow">
            <?= htmlspecialchars($todayLabel) ?>
        </p>

        <h1>
            <?= htmlspecialchars($greeting) ?>
        </h1>

    </div>


    <p>
        Keep your focus simple. Finish what matters,
        take your break, and repeat.
    </p>

</section>


<!-- ==============================
     MAIN DASHBOARD
     ============================== -->

<section class="dashboard-grid">


    <!-- ==========================
         TODAY'S TASKS
         ========================== -->

    <div class="card tasks-card">

        <div class="card-header">

            <h2>
                Today's Tasks
            </h2>

            <span>
                <?= $completedToday ?>
                of
                <?= $totalToday ?>
                complete
            </span>

        </div>


        <div class="task-list">


            <?php if (empty($todayTasks)): ?>

                <div class="tasks-empty">

                    <strong>
                        No tasks for today.
                    </strong>

                    <span>
                        Add a task with today's due date.
                    </span>

                </div>


            <?php else: ?>


                <?php foreach ($todayTasks as $task): ?>

                    <?php

                    $priority =
                        strtolower(
                            $task["priority"]
                        );

                    ?>


                    <form
                        method="POST"
                        class="dashboard-task-form"
                    >

                        <input
                            type="hidden"
                            name="action"
                            value="toggle"
                        >

                        <input
                            type="hidden"
                            name="task_id"
                            value="<?= (int) $task["id"] ?>"
                        >


                        <label class="task">

                            <input
                                type="checkbox"
                                class="task-checkbox"
                                onchange="this.form.submit()"
                                <?= (int) $task["completed"] === 1
                                    ? "checked"
                                    : "" ?>
                            >


                            <span class="task-content">

                                <span class="task-title">

                                    <?= htmlspecialchars(
                                        $task["title"]
                                    ) ?>

                                </span>


                                <span class="task-meta">


                                    <?php if (!empty($task["subject_name"])): ?>

                                        <span>

                                            <?= htmlspecialchars(
                                                $task["subject_name"]
                                            ) ?>

                                        </span>

                                        <span>
                                            •
                                        </span>

                                    <?php endif; ?>


                                    <span
                                        class="priority <?= $priority ?>"
                                    >

                                        <?= htmlspecialchars(
                                            $task["priority"]
                                        ) ?>

                                    </span>


                                </span>

                            </span>

                        </label>

                    </form>

                <?php endforeach; ?>


            <?php endif; ?>


        </div>


        <a
            href="tasks.php"
            class="add-task"
        >

            <span>
                +
            </span>

            Add task

        </a>

    </div>


    <!-- ==========================
         FOCUS TIMER
         ========================== -->

    <div class="card timer-card">

        <div class="card-header">

            <h2>
                Focus
            </h2>

            <span>
                25 / 5
            </span>

        </div>


        <div class="timer-body">

            <p class="timer-label">
                Ready to focus?
            </p>


            <div class="timer-display">
                25:00
            </div>


            <p class="timer-task">

                <?= $focusTask
                    ? htmlspecialchars($focusTask)
                    : "Choose a task to focus on" ?>

            </p>


            <div class="timer-controls">

                <a
                    href="timer.php"
                    class="button primary"
                >
                    Start Session
                </a>


                <button
                    type="button"
                    class="button"
                    id="dashboardResetTimer"
                >
                    Reset
                </button>

            </div>

        </div>

    </div>

</section>


<!-- ==============================
     STATISTICS
     ============================== -->

<section class="stats-grid">


    <div class="card stat-card">

        <p class="stat-label">
            Study Time
        </p>

        <p class="stat-value">
            <?= htmlspecialchars($studyTimeLabel) ?>
        </p>

        <p class="stat-description">
            Total focused time this week
        </p>

    </div>


    <div class="card stat-card">

        <p class="stat-label">
            Completed
        </p>

        <p class="stat-value">
            <?= $completedTasks ?>
        </p>

        <p class="stat-description">
            Tasks completed
        </p>

    </div>


    <div class="card stat-card">

        <p class="stat-label">
            Streak
        </p>

        <p class="stat-value">
            <?= $streak ?>
            <?= $streak === 1 ? "day" : "days" ?>
        </p>

        <p class="stat-description">
            Consecutive study days
        </p>

    </div>


</section>


<!-- ==============================
     WEEKLY PROGRESS
     ============================== -->

<section class="card progress-card">

    <div class="progress-header">

        <h2>
            Weekly Progress
        </h2>

        <span>
            <?= htmlspecialchars($studyTimeLabel) ?>
            /
            10h goal
        </span>

    </div>


    <div class="progress-bar">

        <div
            class="progress-fill"
            style="width: <?= $progressPercent ?>%;"
        ></div>

    </div>

</section>


<!-- ==============================
     UPCOMING DEADLINES
     ============================== -->

<section class="card progress-card">

    <div class="progress-header">

        <h2>
            Upcoming Deadlines
        </h2>

        <span>
            This week
        </span>

    </div>


    <div class="deadline-list">


        <?php if (empty($deadlines)): ?>

            <div class="deadline">

                <span class="deadline-title">
                    No upcoming deadlines
                </span>

                <span class="deadline-date">
                    —
                </span>

            </div>


        <?php else: ?>


            <?php foreach ($deadlines as $deadline): ?>

                <div class="deadline">

                    <span class="deadline-title">

                        <?= htmlspecialchars(
                            $deadline["title"]
                        ) ?>

                    </span>


                    <span class="deadline-date">

                        <?= date(
                            "M j",
                            strtotime(
                                $deadline["due_date"]
                            )
                        ) ?>

                    </span>

                </div>

            <?php endforeach; ?>


        <?php endif; ?>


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
    A simple productivity tool for students.
</p>


</div>

</footer>

<!-- ==============================
     BASIC UI JAVASCRIPT
     ============================== -->

<script>


/* ==============================
   MOBILE NAVIGATION
   ============================== */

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


/* ==============================
   DARK MODE
   ============================== */

const themeToggle =
    document.getElementById('themeToggle');


if (themeToggle) {

    themeToggle.addEventListener(
        'click',
        () => {

            const currentTheme =
                document.documentElement.getAttribute(
                    'data-theme'
                );


            if (currentTheme === 'dark') {

                document.documentElement
                    .removeAttribute('data-theme');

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

                document.documentElement
                    .setAttribute(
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


    /* LOAD SAVED THEME */

    const savedTheme =
        localStorage.getItem('cycora-theme');


    if (savedTheme === 'dark') {

        document.documentElement
            .setAttribute(
                'data-theme',
                'dark'
            );

        themeToggle.textContent = '☀';

        themeToggle.setAttribute(
            'aria-label',
            'Switch to light mode'
        );

    }

}


/* ==============================
   DASHBOARD TIMER RESET
   ============================== */

const dashboardResetTimer =
    document.getElementById(
        'dashboardResetTimer'
    );


if (dashboardResetTimer) {

    dashboardResetTimer.addEventListener(
        'click',
        () => {

            window.location.href =
                'timer.php';

        }
    );

}

</script>

</body>

</html>
