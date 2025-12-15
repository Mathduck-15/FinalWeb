import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.blade.php",
        "./resources/views/**/*.blade.php",
    ],

    darkMode: "class",

    theme: {
        extend: {
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Custom Light Mode Color Palette
                primary: {
                    50: "#eff6ff",
                    100: "#dbeafe",
                    200: "#bfdbfe",
                    300: "#93c5fd",
                    400: "#60a5fa",
                    500: "#3b82f6",
                    600: "#2563eb",
                    700: "#1d4ed8",
                    800: "#1e40af",
                    900: "#1e3a8a",
                },
                secondary: {
                    50: "#f8fafc",
                    100: "#f1f5f9",
                    200: "#e2e8f0",
                    300: "#cbd5e1",
                    400: "#94a3b8",
                    500: "#64748b",
                    600: "#475569",
                    700: "#334155",
                    800: "#1e293b",
                    900: "#0f172a",
                },
                accent: {
                    50: "#fffbeb",
                    100: "#fef3c7",
                    200: "#fde68a",
                    300: "#fcd34d",
                    400: "#fbbf24",
                    500: "#f59e0b",
                    600: "#d97706",
                    700: "#b45309",
                    800: "#92400e",
                    900: "#78350f",
                },
                success: {
                    50: "#f0fdf4",
                    100: "#dcfce7",
                    200: "#bbf7d0",
                    300: "#86efac",
                    400: "#4ade80",
                    500: "#22c55e",
                    600: "#16a34a",
                    700: "#15803d",
                    800: "#166534",
                    900: "#14532d",
                },
                warning: {
                    50: "#fffbeb",
                    100: "#fef3c7",
                    200: "#fde68a",
                    300: "#fcd34d",
                    400: "#fbbf24",
                    500: "#f59e0b",
                    600: "#d97706",
                    700: "#b45309",
                    800: "#92400e",
                    900: "#78350f",
                },
                error: {
                    50: "#fef2f2",
                    100: "#fee2e2",
                    200: "#fecaca",
                    300: "#fca5a5",
                    400: "#f87171",
                    500: "#ef4444",
                    600: "#dc2626",
                    700: "#b91c1c",
                    800: "#991b1b",
                    900: "#7f1d1d",
                },
                // Service-specific colors
                electrician: {
                    light: "#fef3c7",
                    DEFAULT: "#f59e0b",
                    dark: "#d97706",
                },
                plumber: {
                    light: "#dbeafe",
                    DEFAULT: "#3b82f6",
                    dark: "#2563eb",
                },
                technician: {
                    light: "#dcfce7",
                    DEFAULT: "#22c55e",
                    dark: "#16a34a",
                },
            },
            backgroundImage: {
                "gradient-primary":
                    "linear-gradient(135deg, #3b82f6 0%, #1e40af 100%)",
                "gradient-secondary":
                    "linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%)",
                "gradient-accent":
                    "linear-gradient(135deg, #f59e0b 0%, #d97706 100%)",
                "gradient-electrician":
                    "linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%)",
                "gradient-plumber":
                    "linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%)",
                "gradient-technician":
                    "linear-gradient(135deg, #4ade80 0%, #22c55e 100%)",
            },
            boxShadow: {
                light: "0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 10px 20px -2px rgba(0, 0, 0, 0.04)",
                "light-lg":
                    "0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)",
            },
        },
    },

    plugins: [forms],
};
