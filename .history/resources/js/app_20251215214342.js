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
    applyTheme(savedTheme);

    // Update toggle button state
    if (themeToggle) {
        const isDark = savedTheme === "dark";
        themeToggle.checked = isDark;
        updateToggleVisual(isDark);

        // Handle theme toggle
        themeToggle.addEventListener("change", function () {
            const newTheme = this.checked ? "dark" : "light";
            applyTheme(newTheme);
            updateToggleVisual(this.checked);
        });
    }

    // Function to apply theme to document
    function applyTheme(theme) {
        html.classList.toggle("dark", theme === "dark");
        localStorage.setItem("theme", theme);

        // Add smooth transition effect
        document.body.style.transition =
            "background-color 0.3s ease, color 0.3s ease";
        setTimeout(() => {
            document.body.style.transition = "";
        }, 300);
    }

    // Function to update toggle visual state
    function updateToggleVisual(isDark) {
        const dot = document.querySelector(".dot");
        const sunIcon = document.querySelector(".sun");
        const moonIcon = document.querySelector(".moon");
        const toggleContainer = document.querySelector("#theme-toggle + div");

        if (dot && sunIcon && moonIcon && toggleContainer) {
            if (isDark) {
                // Dark mode - move dot to right, show moon
                dot.style.transform = "translateX(24px)";
                sunIcon.classList.add("hidden");
                moonIcon.classList.remove("hidden");
                toggleContainer.classList.add(
                    "bg-gradient-to-r",
                    "from-purple-600",
                    "to-blue-700"
                );
                toggleContainer.classList.remove(
                    "from-blue-500",
                    "to-purple-500"
                );
            } else {
                // Light mode - move dot to left, show sun
                dot.style.transform = "translateX(0px)";
                sunIcon.classList.remove("hidden");
                moonIcon.classList.add("hidden");
                toggleContainer.classList.add(
                    "bg-gradient-to-r",
                    "from-blue-500",
                    "to-purple-500"
                );
                toggleContainer.classList.remove(
                    "from-purple-600",
                    "to-blue-700"
                );
            }
        }
    }
});

// Additional theme utilities
window.setTheme = function (theme) {
    const html = document.documentElement;
    html.classList.toggle("dark", theme === "dark");
    localStorage.setItem("theme", theme);

    // Update toggle if it exists
    const themeToggle = document.getElementById("theme-toggle");
    if (themeToggle) {
        themeToggle.checked = theme === "dark";
    }
};

window.getCurrentTheme = function () {
    const savedTheme = localStorage.getItem("theme");
    return savedTheme || "light";
};
