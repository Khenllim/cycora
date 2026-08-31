
<?php

require_once 'config/auth.php';
require_once 'config/database.php';

requireLogin();

$userId = getUserId();


/* =========================================
   HANDLE POST ACTIONS
   ========================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";


    /* =====================================
       CREATE SUBJECT
       ===================================== */

    if ($action === "create") {

        $name = trim($_POST["name"] ?? "");

        if (!empty($name)) {

            $stmt = $pdo->prepare(
                "INSERT INTO subjects
                (user_id, name)
                VALUES (?, ?)"
            );

            $stmt->execute([
                $userId,
                $name
            ]);

        }

        header("Location: subjects.php");
        exit;
    }


    /* =====================================
       DELETE SUBJECT
       ===================================== */

    if ($action === "delete") {

        $subjectId =
            (int) ($_POST["subject_id"] ?? 0);

        if ($subjectId > 0) {

            $stmt = $pdo->prepare(
                "DELETE FROM subjects
                 WHERE id = ?
                 AND user_id = ?"
            );

            $stmt->execute([
                $subjectId,
                $userId
            ]);

        }

        header("Location: subjects.php");
        exit;
    }
}


/* =========================================
   GET SUBJECTS
   ========================================= */

$stmt = $pdo->prepare(
    "SELECT
        subjects.id,
        subjects.name,
        subjects.created_at,
        COUNT(tasks.id) AS task_count

     FROM subjects

     LEFT JOIN tasks
        ON tasks.subject_id = subjects.id

     WHERE subjects.user_id = ?

     GROUP BY
        subjects.id,
        subjects.name,
        subjects.created_at

     ORDER BY subjects.name ASC"
);

$stmt->execute([$userId]);

$subjects =
    $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>Cycora — Subjects</title>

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
                class="nav-link active"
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


        <section class="page-header">

            <div>

                <p class="eyebrow">
                    Organization
                </p>

                <h1>
                    Your Subjects
                </h1>

                <p class="page-description">
                    Organize your tasks by subject.
                </p>

            </div>


            <button
                type="button"
                class="button primary"
                id="openSubjectModal"
            >
                + Add Subject
            </button>

        </section>


        <section class="tasks-page-list">


            <?php if (empty($subjects)): ?>

                <div class="tasks-empty">

                    <strong>
                        No subjects yet.
                    </strong>

                    <span>
                        Add your first subject to organize your tasks.
                    </span>

                </div>


            <?php else: ?>


                <?php foreach ($subjects as $subject): ?>

                    <article class="task-item">


                        <div class="task-item-content">

                            <h2 class="task-item-title">

                                <?= htmlspecialchars(
                                    $subject["name"]
                                ) ?>

                            </h2>


                            <div class="task-item-meta">

                                <span>

                                    <?= (int) $subject["task_count"] ?>

                                    <?= (int) $subject["task_count"] === 1
                                        ? "task"
                                        : "tasks" ?>

                                </span>

                            </div>

                        </div>


                        <div class="task-item-actions">

                            <form
                                method="POST"
                                onsubmit="return confirm('Delete this subject? Tasks using it will become unassigned.');"
                            >

                                <input
                                    type="hidden"
                                    name="action"
                                    value="delete"
                                >

                                <input
                                    type="hidden"
                                    name="subject_id"
                                    value="<?= $subject["id"] ?>"
                                >

                                <button
                                    type="submit"
                                    class="task-action delete-task"
                                >
                                    Delete
                                </button>

                            </form>

                        </div>


                    </article>

                <?php endforeach; ?>


            <?php endif; ?>


        </section>

    </div>

</main>


<!-- =========================================
     SUBJECT MODAL
     ========================================= -->

<div
    class="task-modal"
    id="subjectModal"
    hidden
>

    <div class="task-modal-panel">


        <button
            type="button"
            class="modal-close"
            id="closeSubjectModal"
            aria-label="Close"
        >
            ×
        </button>


        <p class="eyebrow">
            Subject
        </p>


        <h2>
            Add a Subject
        </h2>


        <form
            method="POST"
            id="subjectForm"
        >

            <input
                type="hidden"
                name="action"
                value="create"
            >


            <div class="form-field">

                <label for="subjectName">
                    Subject name
                </label>

                <input
                    type="text"
                    id="subjectName"
                    name="name"
                    placeholder="e.g. Data Structures"
                    required
                >

            </div>


            <div class="form-actions">

                <button
                    type="button"
                    class="button"
                    id="cancelSubject"
                >
                    Cancel
                </button>


                <button
                    type="submit"
                    class="button primary"
                >
                    Save Subject
                </button>

            </div>

        </form>

    </div>

</div>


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
     SUBJECT JAVASCRIPT
     ============================== -->

<script src="assets/js/subjects.js"></script>


<!-- ==============================
     NAVIGATION + DARK MODE
     ============================== -->

<script>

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

        themeToggle.setAttribute(
            'aria-label',
            'Switch to light mode'
        );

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

