/**
 * Worker Analytics Chart Initialization
 * This script handles the initialization and rendering of charts for worker analytics
 */

(function () {
    "use strict";

    // Get data from global variables with proper error handling and fallbacks
    function getWorkerData() {
        var data = window.workerAnalyticsData || {};
        console.log("Getting worker data:", data);
        return {
            workerNames: Array.isArray(data.workerNames)
                ? data.workerNames
                : [],
            completionRates: Array.isArray(data.completionRates)
                ? data.completionRates
                : [],
            totalRevenues: Array.isArray(data.totalRevenues)
                ? data.totalRevenues
                : [],
        };
    }

    // Get appointment data for the third chart
    function getAppointmentData() {
        var data = window.appointmentAnalyticsData || {};
        console.log("Getting appointment data:", data);
        return {
            labels: Array.isArray(data.labels) ? data.labels : [],
            data: Array.isArray(data.data) ? data.data : [],
        };
    }

    // Generate colors based on completion rates with error handling
    function generateColors(completionRates) {
        var colors = [];
        var borderColors = [];

        if (!Array.isArray(completionRates) || completionRates.length === 0) {
            return { colors: ["#6b7280"], borderColors: ["#4b5563"] };
        }

        for (var i = 0; i < completionRates.length; i++) {
            var rate = completionRates[i] || 0;
            if (rate >= 90) {
                colors.push("#10b981");
                borderColors.push("#059669");
            } else if (rate >= 75) {
                colors.push("#3b82f6");
                borderColors.push("#2563eb");
            } else if (rate >= 60) {
                colors.push("#f59e0b");
                borderColors.push("#d97706");
            } else {
                colors.push("#ef4444");
                borderColors.push("#dc2626");
            }
        }

        return { colors: colors, borderColors: borderColors };
    }

    // Show loading state for charts
    function showLoadingState(elementId) {
        var element = document.getElementById(elementId);
        if (element) {
            element.style.display = "flex";
            element.style.alignItems = "center";
            element.style.justifyContent = "center";
            element.style.backgroundColor = "#f9fafb";
            element.style.borderRadius = "0.5rem";
            element.innerHTML =
                '<div class="text-gray-500">Loading chart data...</div>';
        }
    }

    // Initialize charts when DOM is ready
    function initCharts() {
        // Check if required elements exist
        var completionCtx = document.getElementById("completionChart");
        var revenueCtx = document.getElementById("revenueChart");
        var appointmentCtx = document.getElementById("appointmentChart");

        // Check if Chart.js is loaded
        if (typeof Chart === "undefined") {
            console.error("Chart.js library not loaded");
            return;
        }

        // Get worker data with fallbacks
        var workerData = getWorkerData();
        var appointmentData = getAppointmentData();

        // Validate data and show appropriate messages
        if (workerData.workerNames.length === 0) {
            console.warn("No worker data available");
            if (completionCtx) {
                completionCtx.parentElement.innerHTML =
                    '<div class="text-center text-gray-500 py-8">No worker completion data available</div>';
            }
            if (revenueCtx) {
                revenueCtx.parentElement.innerHTML =
                    '<div class="text-center text-gray-500 py-8">No worker revenue data available</div>';
            }
            if (appointmentCtx) {
                appointmentCtx.parentElement.innerHTML =
                    '<div class="text-center text-gray-500 py-8">No appointment data available</div>';
            }
            return;
        }

        // Generate colors based on completion rates
        var colorScheme = generateColors(workerData.completionRates);

        // Completion Rate Chart
        if (completionCtx) {
            new Chart(completionCtx.getContext("2d"), {
                type: "bar",
                data: {
                    labels: workerData.workerNames,
                    datasets: [
                        {
                            label: "Completion Rate (%)",
                            data: workerData.completionRates,
                            backgroundColor: colorScheme.colors,
                            borderColor: colorScheme.borderColors,
                            borderWidth: 2,
                            borderRadius: 4,
                            borderSkipped: false,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false,
                        },
                        tooltip: {
                            backgroundColor: "rgba(0, 0, 0, 0.8)",
                            titleColor: "#ffffff",
                            bodyColor: "#ffffff",
                            borderColor: "#3b82f6",
                            borderWidth: 1,
                            cornerRadius: 8,
                            callbacks: {
                                label: function (context) {
                                    return (
                                        "Completion Rate: " +
                                        (context.parsed.y || 0) +
                                        "%"
                                    );
                                },
                            },
                        },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            grid: {
                                color: "rgba(0, 0, 0, 0.1)",
                            },
                            ticks: {
                                callback: function (value) {
                                    return value + "%";
                                },
                            },
                        },
                        x: {
                            grid: {
                                display: false,
                            },
                        },
                    },
                    animation: {
                        duration: 2000,
                        easing: "easeInOutQuart",
                    },
                },
            });
        }

        // Revenue Chart
        if (revenueCtx) {
            // Generate a color palette for revenue chart
            var revenueColors = [
                "#3b82f6",
                "#10b981",
                "#f59e0b",
                "#ef4444",
                "#8b5cf6",
                "#06b6d4",
                "#84cc16",
                "#f97316",
                "#ec4899",
                "#14b8a6",
                "#6366f1",
                "#f472b6",
            ];

            new Chart(revenueCtx.getContext("2d"), {
                type: "doughnut",
                data: {
                    labels: workerData.workerNames,
                    datasets: [
                        {
                            data: workerData.totalRevenues,
                            backgroundColor: revenueColors.slice(
                                0,
                                workerData.workerNames.length
                            ),
                            borderWidth: 0,
                            hoverBorderWidth: 3,
                            hoverBorderColor: "#ffffff",
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: "bottom",
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                font: {
                                    size: 12,
                                },
                            },
                        },
                        tooltip: {
                            backgroundColor: "rgba(0, 0, 0, 0.8)",
                            titleColor: "#ffffff",
                            bodyColor: "#ffffff",
                            borderColor: "#3b82f6",
                            borderWidth: 1,
                            cornerRadius: 8,
                            callbacks: {
                                label: function (context) {
                                    var value = context.parsed || 0;
                                    return (
                                        context.label +
                                        ": $" +
                                        value.toLocaleString()
                                    );
                                },
                            },
                        },
                    },
                    animation: {
                        animateRotate: true,
                        animateScale: true,
                        duration: 2000,
                    },
                },
            });
        }

        // Appointment Chart (Completed vs Pending)
        if (appointmentCtx && appointmentData.labels.length > 0) {
            new Chart(appointmentCtx.getContext("2d"), {
                type: "doughnut",
                data: {
                    labels: appointmentData.labels,
                    datasets: [
                        {
                            data: appointmentData.data,
                            backgroundColor: ["#10b981", "#f59e0b"],
                            borderWidth: 0,
                            hoverBorderWidth: 3,
                            hoverBorderColor: "#ffffff",
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: "bottom",
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                font: {
                                    size: 12,
                                },
                            },
                        },
                        tooltip: {
                            backgroundColor: "rgba(0, 0, 0, 0.8)",
                            titleColor: "#ffffff",
                            bodyColor: "#ffffff",
                            borderColor: "#3b82f6",
                            borderWidth: 1,
                            cornerRadius: 8,
                            callbacks: {
                                label: function (context) {
                                    return (
                                        context.label + ": " + context.parsed
                                    );
                                },
                            },
                        },
                    },
                    animation: {
                        animateRotate: true,
                        animateScale: true,
                        duration: 2000,
                    },
                },
            });
        }
    }

    // Initialize when DOM is ready
    function init() {
        initCharts();
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        init();
    }

    // Also initialize on window load as fallback
    window.addEventListener("load", init);
})();
