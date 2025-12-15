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

        // Update toggle visual state
        updateToggleVisual(isDark);

        // Handle theme toggle
        themeToggle.addEventListener("change", function () {
            const newTheme = this.checked ? "dark" : "light";
            html.setAttribute("data-theme", newTheme);
            localStorage.setItem("theme", newTheme);

            // Update toggle visual state
            updateToggleVisual(this.checked);

            // Add smooth transition effect
            document.body.style.transition =
                "background-color 0.3s ease, color 0.3s ease";
            setTimeout(() => {
                document.body.style.transition = "";
            }, 300);
        });
    }

    // Function to update toggle visual state
    function updateToggleVisual(isDark) {
        const dot = document.querySelector(".dot");
        const sunIcon = document.querySelector(".sun");
        const moonIcon = document.querySelector(".moon");
        const toggle = document.querySelector("#theme-toggle + div");

        if (dot && sunIcon && moonIcon && toggle) {
            if (isDark) {
                // Dark mode - move dot to right, show moon
                dot.style.transform = "translateX(24px)";
                sunIcon.classList.add("hidden");
                moonIcon.classList.remove("hidden");
                toggle.classList.add(
                    "bg-gradient-to-r",
                    "from-purple-600",
                    "to-blue-700"
                );
                toggle.classList.remove("from-blue-500", "to-purple-500");
            } else {
                // Light mode - move dot to left, show sun
                dot.style.transform = "translateX(0px)";
                sunIcon.classList.remove("hidden");
                moonIcon.classList.add("hidden");
                toggle.classList.add(
                    "bg-gradient-to-r",
                    "from-blue-500",
                    "to-purple-500"
                );
                toggle.classList.remove("from-purple-600", "to-blue-700");
            }
        }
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
