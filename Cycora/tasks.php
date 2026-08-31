<?php

require_once 'config/auth.php';
require_once 'config/database.php';

requireLogin();

$userId = getUserId();


// =========================================
// HANDLE POST ACTIONS
// =========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";


    // =====================================
    // CREATE TASK
    // =====================================

    if ($action === "create") {

        $title = trim($_POST["title"] ?? "");
        $description = trim($_POST["description"] ?? "");

        $subjectId = !empty($_POST["subject_id"])
            ? (int) $_POST["subject_id"]
            : null;

        $priority = $_POST["priority"] ?? "Normal";

        $dueDate = !empty($_POST["due_date"])
            ? $_POST["due_date"]
            : null;


        $allowedPriorities = [
            "Low",
            "Normal",
            "High"
        ];


        if (!in_array($priority, $allowedPriorities, true)) {
            $priority = "Normal";
        }


        if (!empty($title)) {

            if ($subjectId !== null) {

                $subjectCheck = $pdo->prepare(
                    "SELECT id
                     FROM subjects
                     WHERE id = ?
                     AND user_id = ?"
                );

                $subjectCheck->execute([
                    $subjectId,
                    $userId
                ]);


                if (!$subjectCheck->fetch()) {
                    $subjectId = null;
                }
            }


            $stmt = $pdo->prepare(
                "INSERT INTO tasks
                (
                    user_id,
                    subject_id,
                    title,
                    description,
                    priority,
                    due_date
                )
                VALUES (?, ?, ?, ?, ?, ?)"
            );


            $stmt->execute([
                $userId,
                $subjectId,
                $title,
                $description,
                $priority,
                $dueDate
            ]);
        }


        header("Location: tasks.php");
        exit;
    }


    // =====================================
    // EDIT TASK
    // =====================================

    if ($action === "edit") {

        $taskId = (int) ($_POST["task_id"] ?? 0);

        $title = trim($_POST["title"] ?? "");
        $description = trim($_POST["description"] ?? "");

        $subjectId = !empty($_POST["subject_id"])
            ? (int) $_POST["subject_id"]
            : null;

        $priority = $_POST["priority"] ?? "Normal";

        $dueDate = !empty($_POST["due_date"])
            ? $_POST["due_date"]
            : null;


        $allowedPriorities = [
            "Low",
            "Normal",
            "High"
        ];


        if (!in_array($priority, $allowedPriorities, true)) {
            $priority = "Normal";
        }


        if ($taskId > 0 && !empty($title)) {

            if ($subjectId !== null) {

                $subjectCheck = $pdo->prepare(
                    "SELECT id
                     FROM subjects
                     WHERE id = ?
                     AND user_id = ?"
                );

                $subjectCheck->execute([
                    $subjectId,
                    $userId
                ]);


                if (!$subjectCheck->fetch()) {
                    $subjectId = null;
                }
            }


            $stmt = $pdo->prepare(
                "UPDATE tasks
                 SET
                    subject_id = ?,
                    title = ?,
                    description = ?,
                    priority = ?,
                    due_date = ?
                 WHERE id = ?
                 AND user_id = ?"
            );


            $stmt->execute([
                $subjectId,
                $title,
                $description,
                $priority,
                $dueDate,
                $taskId,
                $userId
            ]);
        }


        header("Location: tasks.php");
        exit;
    }


    // =====================================
    // DELETE TASK
    // =====================================

    if ($action === "delete") {

        $taskId = (int) ($_POST["task_id"] ?? 0);


        if ($taskId > 0) {

            $stmt = $pdo->prepare(
                "DELETE FROM tasks
                 WHERE id = ?
                 AND user_id = ?"
            );


            $stmt->execute([
                $taskId,
                $userId
            ]);
        }


        header("Location: tasks.php");
        exit;
    }


    // =====================================
    // TOGGLE COMPLETE
    // =====================================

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


        header("Location: tasks.php");
        exit;
    }
}


// =========================================
// GET SUBJECTS
// =========================================

$subjectStmt = $pdo->prepare(
    "SELECT id, name
     FROM subjects
     WHERE user_id = ?
     ORDER BY name ASC"
);

$subjectStmt->execute([$userId]);

$subjects = $subjectStmt->fetchAll(PDO::FETCH_ASSOC);


// =========================================
// GET TASKS
// =========================================

$taskStmt = $pdo->prepare(
    "SELECT
        tasks.id,
        tasks.title,
        tasks.description,
        tasks.priority,
        tasks.due_date,
        tasks.completed,
        tasks.subject_id,
        subjects.name AS subject_name

     FROM tasks

     LEFT JOIN subjects
        ON tasks.subject_id = subjects.id

     WHERE tasks.user_id = ?

     ORDER BY
        tasks.completed ASC,
        tasks.due_date IS NULL ASC,
        tasks.due_date ASC,
        tasks.created_at DESC"
);

$taskStmt->execute([$userId]);

$tasks = $taskStmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>Cycora — Tasks</title>

<link
    rel="stylesheet"
    href="assets/css/style.css"
>

</head>

<body>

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
            class="nav-link active"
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

<main>

<div class="container">


    <section class="page-header">

        <div>

            <p class="eyebrow">
                Productivity
            </p>

            <h1>
                Your Tasks
            </h1>

            <p class="page-description">
                Keep track of what needs to get done.
            </p>

        </div>


        <button
            type="button"
            class="button primary"
            id="openTaskModal"
        >
            + Add Task
        </button>

    </section>


    <section class="task-toolbar">

        <div class="task-filters">

            <button
                type="button"
                class="filter-button active"
                data-filter="all"
            >
                All
            </button>

            <button
                type="button"
                class="filter-button"
                data-filter="today"
            >
                Today
            </button>

            <button
                type="button"
                class="filter-button"
                data-filter="upcoming"
            >
                Upcoming
            </button>

            <button
                type="button"
                class="filter-button"
                data-filter="completed"
            >
                Completed
            </button>

        </div>


        <select
            class="sort-select"
            id="sortTasks"
        >

            <option value="default">
                Sort: Default
            </option>

            <option value="priority">
                Sort: Priority
            </option>

            <option value="date">
                Sort: Due Date
            </option>

            <option value="name">
                Sort: Name
            </option>

        </select>

    </section>


    <section
        class="tasks-page-list"
        id="taskList"
    >

        <?php if (empty($tasks)): ?>

            <div
                class="tasks-empty"
                id="tasksEmpty"
            >

                <strong>
                    Nothing here.
                </strong>

                <span>
                    Add your first task to get started.
                </span>

            </div>


        <?php else: ?>

            <div
                class="tasks-empty"
                id="tasksEmpty"
                hidden
            >

                <strong>
                    Nothing here.
                </strong>

                <span>
                    No tasks match this filter.
                </span>

            </div>


            <?php foreach ($tasks as $task): ?>

                <?php

                $status =
                    $task["completed"]
                        ? "completed"
                        : "pending";

                $priorityClass =
                    strtolower(
                        $task["priority"]
                    );

                ?>


                <article
                    class="task-item <?= $task["completed"] ? "completed" : "" ?>"
                    data-id="<?= $task["id"] ?>"
                    data-status="<?= $status ?>"
                    data-date="<?= htmlspecialchars($task["due_date"] ?? "") ?>"
                    data-priority="<?= htmlspecialchars($priorityClass) ?>"
                    data-subject-id="<?= htmlspecialchars($task["subject_id"] ?? "") ?>"
                >


                    <form
                        method="POST"
                        class="task-checkbox-form"
                    >

                        <input
                            type="hidden"
                            name="action"
                            value="toggle"
                        >

                        <input
                            type="hidden"
                            name="task_id"
                            value="<?= $task["id"] ?>"
                        >

                        <input
                            type="checkbox"
                            class="task-checkbox task-complete"
                            onchange="this.form.submit()"
                            <?= $task["completed"] ? "checked" : "" ?>
                        >

                    </form>


                    <div class="task-item-content">

                        <h2 class="task-item-title">

                            <?= htmlspecialchars(
                                $task["title"]
                            ) ?>

                        </h2>


                        <?php if (!empty($task["description"])): ?>

                            <p class="task-item-description">

                                <?= nl2br(
                                    htmlspecialchars(
                                        $task["description"]
                                    )
                                ) ?>

                            </p>

                        <?php endif; ?>


                        <div class="task-item-meta">

                            <?php if (!empty($task["subject_name"])): ?>

                                <span>
                                    <?= htmlspecialchars(
                                        $task["subject_name"]
                                    ) ?>
                                </span>

                                <span>•</span>

                            <?php endif; ?>


                            <span
                                class="task-priority <?= $priorityClass ?>"
                            >

                                <?= htmlspecialchars(
                                    $task["priority"]
                                ) ?>

                            </span>


                            <?php if ($task["completed"]): ?>

                                <span>•</span>

                                <span>
                                    Completed
                                </span>


                            <?php elseif (!empty($task["due_date"])): ?>

                                <span>•</span>

                                <span>
                                    Due
                                    <?= date(
                                        "M j",
                                        strtotime(
                                            $task["due_date"]
                                        )
                                    ) ?>
                                </span>

                            <?php endif; ?>

                        </div>

                    </div>


                    <div class="task-item-actions">

                        <button
                            type="button"
                            class="task-action edit-task"
                            data-id="<?= $task["id"] ?>"
                        >
                            Edit
                        </button>


                        <form
                            method="POST"
                            onsubmit="return confirm('Delete this task?');"
                        >

                            <input
                                type="hidden"
                                name="action"
                                value="delete"
                            >

                            <input
                                type="hidden"
                                name="task_id"
                                value="<?= $task["id"] ?>"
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
     TASK MODAL
     ========================================= -->

<div
    class="task-modal"
    id="taskModal"
    hidden
>

<div class="task-modal-panel">

    <button
        type="button"
        class="modal-close"
        id="closeTaskModal"
        aria-label="Close"
    >
        ×
    </button>


    <p class="eyebrow">
        Task
    </p>


    <h2 id="modalTitle">
        Add a Task
    </h2>


    <form
        method="POST"
        id="taskForm"
    >

        <input
            type="hidden"
            name="action"
            id="taskAction"
            value="create"
        >

        <input
            type="hidden"
            name="task_id"
            id="taskId"
            value=""
        >


        <div class="form-field">

            <label for="taskTitle">
                Task name
            </label>

            <input
                type="text"
                id="taskTitle"
                name="title"
                placeholder="e.g. Review DSA Trees"
                required
            >

        </div>


        <div class="form-field">

            <label for="taskDescription">
                Description
            </label>

            <textarea
                id="taskDescription"
                name="description"
                rows="4"
                placeholder="Optional description"
            ></textarea>

        </div>


        <div class="form-grid">

            <div class="form-field">

                <label for="taskSubject">
                    Subject
                </label>

                <select
                    id="taskSubject"
                    name="subject_id"
                >

                    <option value="">
                        No subject
                    </option>


                    <?php foreach ($subjects as $subject): ?>

                        <option
                            value="<?= $subject["id"] ?>"
                        >
                            <?= htmlspecialchars(
                                $subject["name"]
                            ) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <div class="form-field">

                <label for="taskPriority">
                    Priority
                </label>

                <select
                    id="taskPriority"
                    name="priority"
                >

                    <option value="Low">
                        Low
                    </option>

                    <option
                        value="Normal"
                        selected
                    >
                        Normal
                    </option>

                    <option value="High">
                        High
                    </option>

                </select>

            </div>

        </div>


        <div class="form-field">

            <label for="taskDate">
                Due date
            </label>

            <input
                type="date"
                id="taskDate"
                name="due_date"
            >

        </div>


        <div class="form-actions">

            <button
                type="button"
                class="button"
                id="cancelTask"
            >
                Cancel
            </button>


            <button
                type="submit"
                class="button primary"
            >
                Save Task
            </button>

        </div>

    </form>

</div>

</div>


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


<script src="assets/js/tasks.js"></script>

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
