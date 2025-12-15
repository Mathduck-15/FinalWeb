/**
 * Worker Analytics Chart Initialization
 * This script handles the initialization and rendering of charts for worker analytics
 */

(function () {
    "use strict";

    // Initialize charts when DOM is ready
    function initCharts() {
        // Check if required elements exist
        var completionCtx = document.getElementById("completionChart");
        var revenueCtx = document.getElementById("revenueChart");

        if (!completionCtx || !revenueCtx) {
            console.warn("Chart containers not found");
            return;
        }

        // Check if Chart.js is loaded
        if (typeof Chart === "undefined") {
            console.error("Chart.js library not loaded");
            return;
        }

        // Get data from global variables (set by PHP)
        var workerNames = window.workerAnalyticsData || {
            workerNames: [],
            completionRates: [],
            totalRevenues: [],
        };

        // Generate colors based on completion rates
        var colors = [];
        var borderColors = [];
        var completionRates = workerNames.completionRates || [];

        for (var i = 0; i < completionRates.length; i++) {
            var rate = completionRates[i];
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

        // Completion Rate Chart
        if (completionCtx) {
            new Chart(completionCtx.getContext("2d"), {
                type: "bar",
                data: {
                    labels: workerNames.workerNames || [],
                    datasets: [
                        {
                            label: "Completion Rate (%)",
                            data: completionRates,
                            backgroundColor: colors,
                            borderColor: borderColors,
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
                                        context.parsed.y +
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
            new Chart(revenueCtx.getContext("2d"), {
                type: "doughnut",
                data: {
                    labels: workerNames.workerNames || [],
                    datasets: [
                        {
                            data: workerNames.totalRevenues || [],
                            backgroundColor: [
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
                                "#8b5cf6",
                            ],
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
                                    var value = context.parsed;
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
    }

    // Initialize when DOM is ready
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initCharts);
    } else {
        initCharts();
    }

    // Also initialize on window load as fallback
    window.addEventListener("load", initCharts);
})();
