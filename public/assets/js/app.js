document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("appSidebar");
    const toggle = document.getElementById("sidebarToggle");
    const backdrop = document.getElementById("sidebarBackdrop");

    function closeSidebar() {
        sidebar?.classList.remove("is-open");
        backdrop?.classList.remove("is-visible");
    }

    toggle?.addEventListener("click", function () {
        sidebar?.classList.toggle("is-open");
        backdrop?.classList.toggle("is-visible");
    });

    backdrop?.addEventListener("click", closeSidebar);

    document.querySelectorAll(".delete-form").forEach(function (form) {
        form.addEventListener("submit", function (event) {
            const name = form.dataset.studentName || "this student";
            if (!window.confirm("Delete " + name + "? This action cannot be undone.")) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll(".flash-message").forEach(function (alert) {
        window.setTimeout(function () {
            alert.classList.add("is-leaving");
            window.setTimeout(function () {
                alert.remove();
            }, 250);
        }, 4500);
    });

    const searchInput = document.getElementById("studentSearch");
    const clearSearch = document.getElementById("clearSearch");
    clearSearch?.addEventListener("click", function () {
        if (searchInput) {
            searchInput.value = "";
            searchInput.form?.submit();
        }
    });

    document.querySelectorAll(".student-form input, .student-form select").forEach(function (field) {
        field.addEventListener("input", function () {
            field.closest(".form-field")?.classList.remove("has-error");
        });
    });
});
