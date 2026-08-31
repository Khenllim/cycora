/* =========================================
CYCORA — TASK MANAGEMENT
========================================= */

const taskModal = document.getElementById('taskModal');
const openTaskModal = document.getElementById('openTaskModal');
const closeTaskModal = document.getElementById('closeTaskModal');
const cancelTask = document.getElementById('cancelTask');

const taskForm = document.getElementById('taskForm');
const modalTitle = document.getElementById('modalTitle');

const taskAction = document.getElementById('taskAction');
const taskId = document.getElementById('taskId');

const taskTitle = document.getElementById('taskTitle');
const taskDescription = document.getElementById('taskDescription');
const taskSubject = document.getElementById('taskSubject');
const taskPriority = document.getElementById('taskPriority');
const taskDate = document.getElementById('taskDate');

const taskList = document.getElementById('taskList');
const tasksEmpty = document.getElementById('tasksEmpty');

const filterButtons = document.querySelectorAll('.filter-button');
const sortTasks = document.getElementById('sortTasks');

/* =========================================
OPEN MODAL
========================================= */

function openModal() {


if (!taskModal) return;

taskModal.hidden = false;

document.body.style.overflow = 'hidden';

if (taskTitle) {
    taskTitle.focus();
}


}

/* =========================================
CLOSE MODAL
========================================= */

function closeModal() {


if (!taskModal) return;

taskModal.hidden = true;

document.body.style.overflow = '';

if (taskForm) {
    taskForm.reset();
}

if (taskAction) {
    taskAction.value = 'create';
}

if (taskId) {
    taskId.value = '';
}

if (modalTitle) {
    modalTitle.textContent = 'Add a Task';
}


}

/* =========================================
ADD TASK BUTTON
========================================= */

if (openTaskModal) {


openTaskModal.addEventListener('click', () => {

    if (taskForm) {
        taskForm.reset();
    }

    if (taskAction) {
        taskAction.value = 'create';
    }

    if (taskId) {
        taskId.value = '';
    }

    if (modalTitle) {
        modalTitle.textContent = 'Add a Task';
    }

    openModal();

});


}

/* =========================================
CLOSE BUTTONS
========================================= */

if (closeTaskModal) {
closeTaskModal.addEventListener('click', closeModal);
}

if (cancelTask) {
cancelTask.addEventListener('click', closeModal);
}

/* =========================================
CLICK OUTSIDE MODAL
========================================= */

if (taskModal) {


taskModal.addEventListener('click', (event) => {

    if (event.target === taskModal) {
        closeModal();
    }

});

}

/* =========================================
ESCAPE KEY
========================================= */

document.addEventListener('keydown', (event) => {


if (
    event.key === 'Escape' &&
    taskModal &&
    !taskModal.hidden
) {

    closeModal();

}


});

/* =========================================
EDIT TASK
========================================= */

document.addEventListener('click', (event) => {


const button = event.target.closest('.edit-task');

if (!button) {
    return;
}

const task = button.closest('.task-item');

if (!task) {
    return;
}

const titleElement =
    task.querySelector('.task-item-title');

const descriptionElement =
    task.querySelector('.task-item-description');

const id =
    task.dataset.id || '';

const title =
    titleElement
        ? titleElement.textContent.trim()
        : '';

const description =
    descriptionElement
        ? descriptionElement.textContent.trim()
        : '';

const subjectId =
    task.dataset.subjectId || '';

const priority =
    task.dataset.priority || 'normal';

const dueDate =
    task.dataset.date || '';


if (taskAction) {
    taskAction.value = 'edit';
}

if (taskId) {
    taskId.value = id;
}

if (taskTitle) {
    taskTitle.value = title;
}

if (taskDescription) {
    taskDescription.value = description;
}

if (taskSubject) {
    taskSubject.value = subjectId;
}

if (taskPriority) {

    const priorityValue =
        priority.charAt(0).toUpperCase() +
        priority.slice(1).toLowerCase();

    taskPriority.value = priorityValue;

}

if (taskDate) {
    taskDate.value = dueDate;
}

if (modalTitle) {
    modalTitle.textContent = 'Edit Task';
}

openModal();


});

/* =========================================
FORM VALIDATION
========================================= */

if (taskForm) {


taskForm.addEventListener('submit', (event) => {

    if (!taskTitle) {
        return;
    }

    const title =
        taskTitle.value.trim();

    if (!title) {

        event.preventDefault();

        taskTitle.focus();

    }

});


}

/* =========================================
FILTER TASKS
========================================= */

filterButtons.forEach((button) => {


button.addEventListener('click', () => {

    filterButtons.forEach((item) => {

        item.classList.remove('active');

    });

    button.classList.add('active');

    const filter =
        button.dataset.filter;

    const tasks =
        document.querySelectorAll('.task-item');

    const today =
        new Date()
            .toISOString()
            .split('T')[0];


    tasks.forEach((task) => {

        const status =
            task.dataset.status;

        const date =
            task.dataset.date;

        let show = true;


        if (filter === 'completed') {

            show =
                status === 'completed';

        }

        else if (filter === 'today') {

            show =
                date === today &&
                status !== 'completed';

        }

        else if (filter === 'upcoming') {

            show =
                date > today &&
                status !== 'completed';

        }


        task.style.display =
            show ? 'flex' : 'none';

    });


    updateEmptyState();

});


});

/* =========================================
SORT TASKS
========================================= */

if (sortTasks) {


sortTasks.addEventListener('change', () => {

    const value =
        sortTasks.value;

    const tasks =
        Array.from(
            document.querySelectorAll('.task-item')
        );


    if (value === 'priority') {

        const priorityOrder = {
            high: 1,
            normal: 2,
            low: 3
        };

        tasks.sort((a, b) => {

            return (
                priorityOrder[a.dataset.priority] || 99
            ) - (
                priorityOrder[b.dataset.priority] || 99
            );

        });

    }


    else if (value === 'date') {

        tasks.sort((a, b) => {

            const dateA =
                a.dataset.date || '9999-12-31';

            const dateB =
                b.dataset.date || '9999-12-31';

            return dateA.localeCompare(dateB);

        });

    }


    else if (value === 'name') {

        tasks.sort((a, b) => {

            const aName =
                a.querySelector('.task-item-title')
                    ?.textContent
                    .trim() || '';

            const bName =
                b.querySelector('.task-item-title')
                    ?.textContent
                    .trim() || '';

            return aName.localeCompare(bName);

        });

    }


    tasks.forEach((task) => {

        taskList.appendChild(task);

    });

});


}

/* =========================================
EMPTY STATE
========================================= */

function updateEmptyState() {

if (!tasksEmpty) {
    return;
}

const visibleTasks =
    Array.from(
        document.querySelectorAll('.task-item')
    ).filter((task) => {

        return task.style.display !== 'none';

    });


tasksEmpty.hidden =
    visibleTasks.length !== 0;


}

/* =========================================
MOBILE MENU
========================================= */

const menuToggle =
document.getElementById('menuToggle');

const navLinks =
document.getElementById('navLinks');

if (menuToggle && navLinks) {


menuToggle.addEventListener('click', () => {

    navLinks.classList.toggle('open');

});


}

/* =========================================
DARK MODE
========================================= */

const themeToggle =
document.getElementById('themeToggle');

if (themeToggle) {


themeToggle.addEventListener('click', () => {

    const currentTheme =
        document.documentElement
            .getAttribute('data-theme');


    if (currentTheme === 'dark') {

        document.documentElement
            .removeAttribute('data-theme');

        themeToggle.textContent = '☾';

        localStorage.setItem(
            'cycora-theme',
            'light'
        );

    }

    else {

        document.documentElement
            .setAttribute(
                'data-theme',
                'dark'
            );

        themeToggle.textContent = '☀';

        localStorage.setItem(
            'cycora-theme',
            'dark'
        );

    }

});


const savedTheme =
    localStorage.getItem('cycora-theme');


if (savedTheme === 'dark') {

    document.documentElement
        .setAttribute(
            'data-theme',
            'dark'
        );

    themeToggle.textContent = '☀';

}

}
