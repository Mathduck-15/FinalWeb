/**
 * Dashboard Analytics Chart Initialization
 * This script handles the initialization and rendering of all charts for the analytics dashboard
 */

(function () {
    "use strict";

    // Debug logging function
    function debug(message, type) {
        var timestamp = new Date().toLocaleTimeString();
        var logMessage = "[" + timestamp + "] Analytics: " + message;

        if (type === "error") {
            console.error(logMessage);
        } else if (type === "warn") {
            console.warn(logMessage);
        } else {
            console.log(logMessage);
        }
    }

    // Initialize all charts when DOM is ready
    function initDashboardCharts() {
        debug("Starting chart initialization...");

        // Check if required elements exist
        var revenueChartEl = document.getElementById("revenueChart");
        var serviceTypeChartEl = document.getElementById("serviceTypeChart");
        var monthlyAppointmentsChartEl = document.getElementById(
            "monthlyAppointmentsChart"
        );
        var statusChartEl = document.getElementById("statusChart");

        debug(
            "Chart elements found - Revenue: " +
                !!revenueChartEl +
                ", Service: " +
                !!serviceTypeChartEl +
                ", Monthly: " +
                !!monthlyAppointmentsChartEl +
                ", Status: " +
                !!statusChartEl
        );

        // Check if Chart.js is loaded
        if (typeof Chart === "undefined") {
            debug("Chart.js library not loaded", "error");
            if (revenueChartEl) {
                revenueChartEl.parentElement.innerHTML =
                    '<div class="text-red-500 text-center p-4">Chart.js library not loaded. Please check your internet connection.</div>';
            }
            return;
        }

        debug("Chart.js library loaded successfully", "success");

        // Get data from global variables (set by PHP) with proper error handling
        var dashboardData = window.dashboardAnalyticsData || {};

        // Validate data structure and provide fallback messages
        if (
            !dashboardData.revenueChart &&
            !dashboardData.serviceTypeChart &&
            !dashboardData.monthlyAppointments &&
            !dashboardData.statusData
        ) {
            console.warn("No chart data available");
            if (revenueChartEl) {
                revenueChartEl.parentElement.innerHTML =
                    '<div class="text-gray-500 text-center p-4">No data available for charts</div>';
            }
            return;
        }

        // Revenue Trend Chart
        if (revenueChartEl && dashboardData.revenueChart) {
            new Chart(revenueChartEl.getContext("2d"), {
                type: "line",
                data: {
                    labels: dashboardData.revenueChart.labels || [],
                    datasets: [
                        {
                            label: "Monthly Revenue",
                            data: dashboardData.revenueChart.data || [],
                            borderColor: "#3b82f6",
                            backgroundColor: "rgba(59, 130, 246, 0.1)",
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: "#3b82f6",
                            pointBorderColor: "#ffffff",
                            pointBorderWidth: 2,
                            pointRadius: 6,
                            pointHoverRadius: 8,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 2000,
                        easing: "easeInOutQuart",
                    },

                    plugins: {
                        legend: {
                            display: true,
                            position: "top",
                        },
                        tooltip: {
                            backgroundColor: "rgba(0, 0, 0, 0.8)",
                            titleColor: "#ffffff",
                            bodyColor: "#ffffff",
                            borderColor: "#3b82f6",
                            borderWidth: 1,
                            cornerRadius: 8,
                            displayColors: false,
                            callbacks: {
                                label: function (context) {
                                    return (
                                        "Revenue: $" +
                                        (context.parsed.y || 0).toLocaleString()
                                    );
                                },
                            },
                        },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: "rgba(0, 0, 0, 0.1)",
                            },
                            ticks: {
                                callback: function (value) {
                                    return "$" + value.toLocaleString();
                                },
                            },
                        },
                        x: {
                            grid: {
                                display: false,
                            },
                        },
                    },
                },
            });
        }

        // Service Type Distribution Chart
        if (serviceTypeChartEl && dashboardData.serviceTypeChart) {
            new Chart(serviceTypeChartEl.getContext("2d"), {
                type: "doughnut",
                data: {
                    labels: dashboardData.serviceTypeChart.labels || [],
                    datasets: [
                        {
                            data: dashboardData.serviceTypeChart.data || [],
                            backgroundColor: [
                                "#3b82f6",
                                "#10b981",
                                "#f59e0b",
                                "#ef4444",
                                "#8b5cf6",
                                "#06b6d4",
                                "#84cc16",
                                "#f97316",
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
                    animation: {
                        animateRotate: true,
                        animateScale: true,
                        duration: 2000,
                    },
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
                                    var total = context.dataset.data.reduce(
                                        function (a, b) {
                                            return a + b;
                                        },
                                        0
                                    );
                                    var percentage = (
                                        (context.parsed / total) *
                                        100
                                    ).toFixed(1);
                                    return (
                                        context.label +
                                        ": " +
                                        context.parsed +
                                        " (" +
                                        percentage +
                                        "%)"
                                    );
                                },
                            },
                        },
                    },
                },
            });
        }

        // Monthly Appointments Chart
        if (monthlyAppointmentsChartEl && dashboardData.monthlyAppointments) {
            new Chart(monthlyAppointmentsChartEl.getContext("2d"), {
                type: "bar",
                data: {
                    labels: dashboardData.monthlyAppointments.labels || [],
                    datasets: [
                        {
                            label: "Appointments",
                            data: dashboardData.monthlyAppointments.data || [],
                            backgroundColor: "#10b981",
                            borderColor: "#059669",
                            borderWidth: 2,
                            borderRadius: 8,
                            borderSkipped: false,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 2000,
                        easing: "easeInOutQuart",
                    },
                    plugins: {
                        legend: {
                            display: false,
                        },
                        tooltip: {
                            backgroundColor: "rgba(0, 0, 0, 0.8)",
                            titleColor: "#ffffff",
                            bodyColor: "#ffffff",
                            borderColor: "#10b981",
                            borderWidth: 1,
                            cornerRadius: 8,
                            displayColors: false,
                        },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: "rgba(0, 0, 0, 0.1)",
                            },
                        },
                        x: {
                            grid: {
                                display: false,
                            },
                        },
                    },
                },
            });
        }

        // Status Chart
        if (statusChartEl && dashboardData.statusData) {
            new Chart(statusChartEl.getContext("2d"), {
                type: "pie",
                data: {
                    labels: dashboardData.statusData.labels || [],
                    datasets: [
                        {
                            data: dashboardData.statusData.count || [],
                            backgroundColor: dashboardData.statusData
                                .colors || [
                                "#10b981",
                                "#f59e0b",
                                "#3b82f6",
                                "#ef4444",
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
                    animation: {
                        animateRotate: true,
                        duration: 2000,
                    },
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
                            displayColors: true,
                            callbacks: {
                                label: function (context) {
                                    return (
                                        context.label +
                                        ": " +
                                        (context.parsed || 0) +
                                        " appointments"
                                    );
                                },
                            },
                        },
                    },
                },
            });
        }
    }

    // Add entrance animations for cards
    function addAnimations() {
        var statCards = document.querySelectorAll(".stat-card");
        var chartCards = document.querySelectorAll(".chart-card");

        // Animate stat cards
        for (var i = 0; i < statCards.length; i++) {
            (function (index) {
                setTimeout(function () {
                    var card = statCards[index];
                    card.style.opacity = "0";
                    card.style.transform = "translateY(30px)";
                    card.style.transition = "all 0.6s ease";

                    setTimeout(function () {
                        card.style.opacity = "1";
                        card.style.transform = "translateY(0)";
                    }, 100);
                }, index * 100);
            })(i);
        }

        // Animate chart cards
        for (var j = 0; j < chartCards.length; j++) {
            (function (index) {
                setTimeout(function () {
                    var card = chartCards[index];
                    card.style.opacity = "0";
                    card.style.transform = "translateY(30px)";
                    card.style.transition = "all 0.6s ease";

                    setTimeout(function () {
                        card.style.opacity = "1";
                        card.style.transform = "translateY(0)";
                    }, 100);
                }, statCards.length * 100 + index * 150);
            })(j);
        }
    }

    // Initialize when DOM is ready
    function init() {
        initDashboardCharts();
        addAnimations();
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        init();
    }

    // Also initialize on window load as fallback
    window.addEventListener("load", init);
})();
