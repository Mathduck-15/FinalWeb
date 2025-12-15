import "./bootstrap";

import Alpine from "alpinejs";

import { Chart, registerables } from "chart.js";
Chart.register(...registerables);

window.Alpine = Alpine;

Alpine.start();

// Theme toggle functionality with cool animations
document.addEventListener("DOMContentLoaded", function () {
    const themeToggle = document.getElementById("theme-toggle");
    const adminThemeToggle = document.getElementById("admin-theme-toggle");
    const html = document.documentElement;

    // Check for saved theme preference or default to light mode
    const savedTheme = localStorage.getItem("theme") || "light";
    applyTheme(savedTheme);

    // Function to create ripple effect
    function createRipple(element, event) {
        const ripple = document.createElement("span");
        const rect = element.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = event.clientX - rect.left - size / 2;
        const y = event.clientY - rect.top - size / 2;

        ripple.style.cssText = `
            position: absolute;
            width: ${size}px;
            height: ${size}px;
            left: ${x}px;
            top: ${y}px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transform: scale(0);
            animation: ripple 0.6s ease-out;
            pointer-events: none;
        `;

        element.style.position = "relative";
        element.style.overflow = "hidden";
        element.appendChild(ripple);

        setTimeout(() => {
            ripple.remove();
        }, 600);
    }

    // Add ripple animation CSS
    if (!document.querySelector("#ripple-styles")) {
        const style = document.createElement("style");
        style.id = "ripple-styles";
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(2);
                    opacity: 0;
                }
            }
            
            @keyframes slideInMomentum {
                0% { transform: translateX(0) scale(1); }
                50% { transform: translateX(20px) scale(1.1); }
                100% { transform: translateX(28px) scale(1); }
            }
            
            @keyframes slideOutMomentum {
                0% { transform: translateX(28px) scale(1); }
                50% { transform: translateX(8px) scale(1.1); }
                100% { transform: translateX(0) scale(1); }
            }
            
            @keyframes iconRotate {
                0% { transform: rotate(0deg) scale(1); }
                50% { transform: rotate(180deg) scale(1.2); }
                100% { transform: rotate(360deg) scale(1); }
            }
            
            @keyframes iconPop {
                0% { transform: scale(0) rotate(0deg); opacity: 0; }
                50% { transform: scale(1.2) rotate(180deg); opacity: 1; }
                100% { transform: scale(1) rotate(360deg); opacity: 1; }
            }
            
            .toggle-dot-animate {
                animation: slideInMomentum 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            }
            
            .toggle-dot-animate-back {
                animation: slideOutMomentum 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            }
            
            .icon-animate {
                animation: iconPop 0.5s ease-out;
            }
            
            .gradient-shift {
                background: linear-gradient(45deg, #3b82f6, #8b5cf6, #06b6d4, #10b981);
                background-size: 400% 400%;
                animation: gradientShift 2s ease infinite;
            }
            
            @keyframes gradientShift {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }
            
            .glow-effect {
                box-shadow: 0 0 20px rgba(59, 130, 246, 0.5);
                transition: box-shadow 0.3s ease;
            }
            
            .glow-effect.dark {
                box-shadow: 0 0 20px rgba(139, 92, 246, 0.5);
            }
            
            @keyframes pulseGlow {
                0%, 100% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.5); }
                50% { box-shadow: 0 0 30px rgba(59, 130, 246, 0.8); }
            }
            
            .pulse-glow {
                animation: pulseGlow 1.5s ease-in-out infinite;
            }
        `;
        document.head.appendChild(style);
    }

    // Function to apply theme to document
    function applyTheme(theme) {
        const isDark = theme === "dark";

        // Apply theme class to html element
        html.classList.toggle("dark", isDark);
        localStorage.setItem("theme", theme);

        // Update both toggles if they exist
        if (themeToggle) {
            themeToggle.checked = isDark;
        }
        if (adminThemeToggle) {
            adminThemeToggle.checked = isDark;
        }

        // Update all toggle visual states
        updateAllTogglesVisual(isDark);

        // Apply theme-aware CSS custom properties
        updateCSSCustomProperties(isDark);

        // Add smooth transition effect
        document.body.style.transition =
            "background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease";
        setTimeout(() => {
            document.body.style.transition = "";
        }, 300);
    }

    // Function to update CSS custom properties for theme-aware styling
    function updateCSSCustomProperties(isDark) {
        const root = document.documentElement;

        if (isDark) {
            // Dark mode values
            root.style.setProperty("--admin-bg", "#111827");
            root.style.setProperty(
                "--admin-sidebar-bg",
                "rgba(31, 41, 55, 0.95)"
            );
            root.style.setProperty(
                "--admin-sidebar-border",
                "rgba(75, 85, 99, 0.5)"
            );
        } else {
            // Light mode values
            root.style.setProperty("--admin-bg", "#f3f4f6");
            root.style.setProperty(
                "--admin-sidebar-bg",
                "rgba(255, 255, 255, 0.95)"
            );
            root.style.setProperty(
                "--admin-sidebar-border",
                "rgba(229, 231, 235, 0.5)"
            );
        }
    }

    // Function to update all toggle visual states with animations
    function updateAllTogglesVisual(isDark) {
        // Update regular theme toggle
        const regularToggle = document.querySelector("#theme-toggle + div");
        const regularDot = document.querySelector("#theme-toggle + div .dot");
        const regularSunIcon = document.querySelector(
            "#theme-toggle + div .sun"
        );
        const regularMoonIcon = document.querySelector(
            "#theme-toggle + div .moon"
        );

        if (regularToggle && regularSunIcon && regularMoonIcon) {
            if (isDark) {
                // Add momentum animation to the dot
                if (regularDot) {
                    regularDot.classList.add("toggle-dot-animate");
                    setTimeout(() => {
                        regularDot.classList.remove("toggle-dot-animate");
                    }, 400);
                }

                regularToggle.classList.add(
                    "bg-gradient-to-r",
                    "from-purple-600",
                    "to-blue-700"
                );
                regularToggle.classList.remove(
                    "from-blue-500",
                    "to-purple-500"
                );
                regularToggle.classList.add(
                    "glow-effect",
                    "dark",
                    "pulse-glow"
                );

                // Animate icon transitions
                regularSunIcon.classList.add("icon-animate");
                setTimeout(() => {
                    regularSunIcon.classList.add("hidden");
                    regularSunIcon.classList.remove("icon-animate");
                    regularMoonIcon.classList.remove("hidden");
                    regularMoonIcon.classList.add("icon-animate");
                    setTimeout(() => {
                        regularMoonIcon.classList.remove("icon-animate");
                        regularToggle.classList.remove("pulse-glow");
                    }, 500);
                }, 200);
            } else {
                // Add momentum animation to the dot
                if (regularDot) {
                    regularDot.classList.add("toggle-dot-animate-back");
                    setTimeout(() => {
                        regularDot.classList.remove("toggle-dot-animate-back");
                    }, 400);
                }

                regularToggle.classList.add(
                    "bg-gradient-to-r",
                    "from-blue-500",
                    "to-purple-500"
                );
                regularToggle.classList.remove(
                    "from-purple-600",
                    "to-blue-700"
                );
                regularToggle.classList.remove(
                    "glow-effect",
                    "dark",
                    "pulse-glow"
                );

                // Animate icon transitions
                regularMoonIcon.classList.add("icon-animate");
                setTimeout(() => {
                    regularMoonIcon.classList.add("hidden");
                    regularMoonIcon.classList.remove("icon-animate");
                    regularSunIcon.classList.remove("hidden");
                    regularSunIcon.classList.add("icon-animate");
                    setTimeout(() => {
                        regularSunIcon.classList.remove("icon-animate");
                    }, 500);
                }, 200);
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
                adminToggleContainer.classList.add(
                    "glow-effect",
                    "dark",
                    "pulse-glow"
                );
                adminSunIcon.classList.add("icon-animate");
                setTimeout(() => {
                    adminSunIcon.classList.add("hidden");
                    adminSunIcon.classList.remove("icon-animate");
                    adminMoonIcon.classList.remove("hidden");
                    adminMoonIcon.classList.add("icon-animate");
                    setTimeout(() => {
                        adminMoonIcon.classList.remove("icon-animate");
                        adminToggleContainer.classList.remove("pulse-glow");
                    }, 500);
                }, 200);
            } else {
                adminToggleContainer.classList.remove(
                    "glow-effect",
                    "dark",
                    "pulse-glow"
                );
                adminMoonIcon.classList.add("icon-animate");
                setTimeout(() => {
                    adminMoonIcon.classList.add("hidden");
                    adminMoonIcon.classList.remove("icon-animate");
                    adminSunIcon.classList.remove("hidden");
                    adminSunIcon.classList.add("icon-animate");
                    setTimeout(() => {
                        adminSunIcon.classList.remove("icon-animate");
                    }, 500);
                }, 200);
            }
        }
    }

    // Initialize all toggles
    const currentTheme = localStorage.getItem("theme") || "light";
    updateAllTogglesVisual(currentTheme === "dark");

    // Handle regular theme toggle with ripple effect
    if (themeToggle) {
        const toggleContainer = themeToggle.nextElementSibling;

        themeToggle.addEventListener("change", function (e) {
            // Create ripple effect
            if (toggleContainer) {
                createRipple(toggleContainer, e);
            }

            const newTheme = this.checked ? "dark" : "light";
            applyTheme(newTheme);
        });

        // Add hover effects
        if (toggleContainer) {
            toggleContainer.addEventListener("mouseenter", function () {
                this.style.transform = "scale(1.05)";
                this.style.transition =
                    "transform 0.2s cubic-bezier(0.68, -0.55, 0.265, 1.55)";
            });

            toggleContainer.addEventListener("mouseleave", function () {
                this.style.transform = "scale(1)";
            });
        }
    }

    // Handle admin theme toggle with ripple effect
    if (adminThemeToggle) {
        const adminLabel = adminThemeToggle.nextElementSibling;

        adminThemeToggle.addEventListener("change", function (e) {
            // Create ripple effect
            if (adminLabel) {
                createRipple(adminLabel, e);
            }

            const newTheme = this.checked ? "dark" : "light";
            applyTheme(newTheme);
        });

        // Add hover effects
        if (adminLabel) {
            adminLabel.addEventListener("mouseenter", function () {
                this.style.transform = "scale(1.05)";
                this.style.transition =
                    "transform 0.2s cubic-bezier(0.68, -0.55, 0.265, 1.55)";
            });

            adminLabel.addEventListener("mouseleave", function () {
                this.style.transform = "scale(1)";
            });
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
