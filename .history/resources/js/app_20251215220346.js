import "./bootstrap";

import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

// Theme toggle functionality
document.addEventListener("DOMContentLoaded", function () {
    const themeToggle = document.getElementById("theme-toggle");
    const adminThemeToggle = document.getElementById("admin-theme-toggle");
    const html = document.documentElement;

    // Check for saved theme preference or default to light mode
    const savedTheme = localStorage.getItem("theme") || "light";
    applyTheme(savedTheme);

    // Function to apply theme to document
    function applyTheme(theme) {
        html.classList.toggle("dark", theme === "dark");
        localStorage.setItem("theme", theme);

        // Update both toggles if they exist
        const isDark = theme === "dark";
        if (themeToggle) {
            themeToggle.checked = isDark;
        }
        if (adminThemeToggle) {
            adminThemeToggle.checked = isDark;
        }
        updateAllTogglesVisual(isDark);

        // Add smooth transition effect
        document.body.style.transition =
            "background-color 0.3s ease, color 0.3s ease";
        setTimeout(() => {
            document.body.style.transition = "";
        }, 300);
    }

    // Function to update all toggle visual states
    function updateAllTogglesVisual(isDark) {
        // Update regular theme toggle
        const regularToggle = document.querySelector("#theme-toggle + div");
        const regularSunIcon = document.querySelector(
            "#theme-toggle + div .sun"
        );
        const regularMoonIcon = document.querySelector(
            "#theme-toggle + div .moon"
        );

        if (regularToggle && regularSunIcon && regularMoonIcon) {
            if (isDark) {
                regularToggle.classList.add(
                    "bg-gradient-to-r",
                    "from-purple-600",
                    "to-blue-700"
                );
                regularToggle.classList.remove(
                    "from-blue-500",
                    "to-purple-500"
                );
                regularSunIcon.classList.add("hidden");
                regularMoonIcon.classList.remove("hidden");
            } else {
                regularToggle.classList.add(
                    "bg-gradient-to-r",
                    "from-blue-500",
                    "to-purple-500"
                );
                regularToggle.classList.remove(
                    "from-purple-600",
                    "to-blue-700"
                );
                regularSunIcon.classList.remove("hidden");
                regularMoonIcon.classList.add("hidden");
            }
        }

        // Update admin theme toggle
        const adminToggleContainer = document.querySelector(
            "#admin-theme-toggle + label > div"
        );
        const adminSunIcon = document.querySelector(
            "#admin-theme-toggle + label .sun"
        );
        const adminMoonIcon = document.querySelector(
            "#admin-theme-toggle + label .moon"
        );

        if (adminToggleContainer && adminSunIcon && adminMoonIcon) {
            if (isDark) {
                adminSunIcon.classList.add("hidden");
                adminMoonIcon.classList.remove("hidden");
            } else {
                adminSunIcon.classList.remove("hidden");
                adminMoonIcon.classList.add("hidden");
            }
        }
    }

    // Initialize all toggles
    const currentTheme = localStorage.getItem("theme") || "light";
    updateAllTogglesVisual(currentTheme === "dark");

    // Handle regular theme toggle
    if (themeToggle) {
        themeToggle.addEventListener("change", function () {
            const newTheme = this.checked ? "dark" : "light";
            applyTheme(newTheme);
        });
    }

    // Handle admin theme toggle
    if (adminThemeToggle) {
        adminThemeToggle.addEventListener("change", function () {
            const newTheme = this.checked ? "dark" : "light";
            applyTheme(newTheme);
        });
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
