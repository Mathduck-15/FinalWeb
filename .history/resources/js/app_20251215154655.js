import "./bootstrap";

import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

// Theme toggle functionality
document.addEventListener("DOMContentLoaded", function () {
    const themeToggle = document.getElementById("theme-toggle");
    const html = document.documentElement;

    // Check for saved theme preference or default to light mode
    const savedTheme = localStorage.getItem("theme") || "light";
    html.setAttribute("data-theme", savedTheme);

    // Update toggle button state
    if (themeToggle) {
        const isDark = savedTheme === "dark";
        themeToggle.checked = isDark;

        // Handle theme toggle
        themeToggle.addEventListener("change", function () {
            const newTheme = this.checked ? "dark" : "light";
            html.setAttribute("data-theme", newTheme);
            localStorage.setItem("theme", newTheme);

            // Add smooth transition effect
            document.body.style.transition =
                "background-color 0.3s ease, color 0.3s ease";
            setTimeout(() => {
                document.body.style.transition = "";
            }, 300);
        });
    }
});

// Additional theme utilities
window.setTheme = function (theme) {
    document.documentElement.setAttribute("data-theme", theme);
    localStorage.setItem("theme", theme);
};

window.getCurrentTheme = function () {
    return document.documentElement.getAttribute("data-theme") || "light";
};
