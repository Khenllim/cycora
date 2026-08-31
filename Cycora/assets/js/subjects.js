document.addEventListener("DOMContentLoaded", function () {
    const subjectModal = document.getElementById("subjectModal");
    const openButton = document.getElementById("openSubjectModal");
    const closeButton = document.getElementById("closeSubjectModal");
    const cancelButton = document.getElementById("cancelSubject");
    const subjectForm = document.getElementById("subjectForm");
    const subjectName = document.getElementById("subjectName");

    function openModal() {
        if (!subjectModal) return;

        subjectModal.hidden = false;
        document.body.style.overflow = "hidden";

        if (subjectName) {
            subjectName.focus();
        }
    }

    function closeModal() {
        if (!subjectModal) return;

        subjectModal.hidden = true;
        document.body.style.overflow = "";

        if (subjectForm) {
            subjectForm.reset();
        }
    }

    if (openButton) {
        openButton.addEventListener("click", function (event) {
            event.preventDefault();
            openModal();
        });
    }

    if (closeButton) {
        closeButton.addEventListener("click", function (event) {
            event.preventDefault();
            closeModal();
        });
    }

    if (cancelButton) {
        cancelButton.addEventListener("click", function (event) {
            event.preventDefault();
            closeModal();
        });
    }

    if (subjectModal) {
        subjectModal.addEventListener("click", function (event) {
            if (event.target === subjectModal) {
                closeModal();
            }
        });
    }

    document.addEventListener("keydown", function (event) {
        if (
            event.key === "Escape" &&
            subjectModal &&
            !subjectModal.hidden
        ) {
            closeModal();
        }
    });

    const menuToggle = document.getElementById("menuToggle");
    const navLinks = document.getElementById("navLinks");

    if (menuToggle && navLinks) {
        menuToggle.addEventListener("click", function () {
            navLinks.classList.toggle("open");
        });
    }

    const themeToggle = document.getElementById("themeToggle");

    if (themeToggle) {
        themeToggle.addEventListener("click", function () {
            const currentTheme =
                document.documentElement.getAttribute("data-theme");

            if (currentTheme === "dark") {
                document.documentElement.removeAttribute("data-theme");
                themeToggle.textContent = "☾";
                localStorage.setItem("cycora-theme", "light");
            } else {
                document.documentElement.setAttribute("data-theme", "dark");
                themeToggle.textContent = "☀";
                localStorage.setItem("cycora-theme", "dark");
            }
        });

        if (localStorage.getItem("cycora-theme") === "dark") {
            document.documentElement.setAttribute("data-theme", "dark");
            themeToggle.textContent = "☀";
        }
    }
});
