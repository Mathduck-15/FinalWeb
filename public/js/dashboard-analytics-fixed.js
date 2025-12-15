/**
 * Dashboard Analytics Chart Initialization - FIXED VERSION
 * This script handles the initialization and rendering of all charts for the analytics dashboard
 * with comprehensive error handling and debugging
 */

(function () {
    "use strict";

    // Global debug logging function
    function debugLog(message, type = "info") {
        const prefix = "[Analytics Debug]";
        const timestamp = new Date().toISOString().split("T")[1].slice(0, -1);

        switch (type) {
            case "error":
                console.error(`${prefix} [${timestamp}] ERROR:`, message);
                break;
            case "warn":
                console.warn(`${prefix} [${timestamp}] WARN:`, message);
                break;
            case "success":
                console.log(`${prefix} [${timestamp}] SUCCESS:`, message);
                break;
            default:
                console.log(`${prefix} [${timestamp}] INFO:`, message);
        }
    }

    // Initialize all charts when DOM is ready
    function initDashboardCharts() {
        debugLog("Starting dashboard chart initialization...");

        // Check if required elements exist
        var revenueChartEl = document.getElementById("revenueChart");
        var serviceTypeChartEl = document.getElementById("serviceTypeChart");
        var monthlyAppointmentsChartEl = document.getElementById(
            "monthlyAppointmentsChart"
        );
        var statusChartEl = document.getElementById("statusChart");

        debugLog(
            `Canvas elements found - Revenue: ${!!revenueChartEl}, Service: ${!!serviceTypeChartEl}, Monthly: ${!!monthlyAppointmentsChartEl}, Status: ${!!statusChartEl}`
        );

        // Check if Chart.js is loaded
        if (typeof Chart === "undefined") {
            debugLog("Chart.js library not loaded", "error");
            showErrorMessage(revenueChartEl, "Chart.js library not loaded");
            return;
        }

        debugLog("Chart.js library loaded successfully", "success");

        // Get data from global variables (set by PHP) with proper error handling
        var dashboardData = window.dashboardAnalyticsData || {};
        debugLog("Dashboard data received:", "info");
        debugLog(JSON.stringify(dashboardData, null, 2));

        // Validate data structure and provide fallback messages
        if (
            !dashboardData.revenueChart &&
            !dashboardData.serviceTypeChart &&
            !dashboardData.monthlyAppointments &&
            !dashboardData.statusData
        ) {
            debugLog("No chart data available", "warn");
            showErrorMessage(revenueChartEl, "No data available for charts");
            return;
        }

        debugLog("Starting individual chart initialization...");

        // Revenue Trend Chart
        if (revenueChartEl) {
            initRevenueChart(revenueChartEl, dashboardData.revenueChart);
        } else {
            debugLog("Revenue chart canvas element not found", "warn");
        }

        // Service Type Distribution Chart
        if (serviceTypeChartEl) {
            initServiceTypeChart(
                serviceTypeChartEl,
                dashboardData.serviceTypeChart
            );
        } else {
            debugLog("Service type chart canvas element not found", "warn");
        }

        // Monthly Appointments Chart
        if (monthlyAppointmentsChartEl) {
            initMonthlyAppointmentsChart(
                monthlyAppointmentsChartEl,
                dashboardData.monthlyAppointments
            );
        } else {
            debugLog(
                "Monthly appointments chart canvas element not found",
                "warn"
            );
        }

        // Status Chart
        if (statusChartEl) {
            initStatusChart(statusChartEl, dashboardData.statusData);
        } else {
            debugLog("Status chart canvas element not found", "warn");
        }

        debugLog("Chart initialization completed", "success");
    }

    // Show error message in chart container
    function showErrorMessage(chartEl, message) {
        if (chartEl && chartEl.parentElement) {
            chartEl.parentElement.innerHTML = `
                <div class="text-red-500 text-center p-4 bg-red-50 rounded-lg border border-red-200">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    ${message}
                </div>
            `;
        }
    }

    // Show info message in chart container
    function showInfoMessage(chartEl, message) {
        if (chartEl && chartEl.parentElement) {
            chartEl.parentElement.innerHTML = `
                <div class="text-gray-500 text-center p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <i class="fas fa-info-circle mr-2"></i>
                    ${message}
                </div>
            `;
        }
    }

    // Initialize Revenue Chart
    function initRevenueChart(canvasEl, chartData) {
        debugLog("Initializing revenue chart...");

        if (!chartData || !chartData.labels || !chartData.data) {
            debugLog("Invalid revenue chart data", "warn");
            showInfoMessage(canvasEl, "No revenue data available");
            return;
        }

        debugLog(
            `Revenue chart data - Labels: ${chartData.labels.length}, Data: ${chartData.data.length}`
        );

        try {
            new Chart(canvasEl.getContext("2d"), {
                type: "line",
                data: {
                    labels: chartData.labels || [],
                    datasets: [
                        {
                            label: "Revenue ($)",
                            data: chartData.data || [],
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
                            display: false,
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
            debugLog("Revenue chart created successfully", "success");
        } catch (error) {
            debugLog(
                `Revenue chart creation failed: ${error.message}`,
                "error"
            );
            showErrorMessage(canvasEl, "Failed to create revenue chart");
        }
    }

    // Initialize Service Type Chart
    function initServiceTypeChart(canvasEl, chartData) {
        debugLog("Initializing service type chart...");

        if (!chartData || !chartData.labels || !chartData.data) {
            debugLog("Invalid service type chart data", "warn");
            showInfoMessage(canvasEl, "No service type data available");
            return;
        }

        debugLog(
            `Service type chart data - Labels: ${chartData.labels.length}, Data: ${chartData.data.length}`
        );

        try {
            new Chart(canvasEl.getContext("2d"), {
                type: "doughnut",
                data: {
                    labels: chartData.labels || [],
                    datasets: [
                        {
                            data: chartData.data || [],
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
                                    var percentage =
                                        total > 0
                                            ? (
                                                  (context.parsed / total) *
                                                  100
                                              ).toFixed(1)
                                            : 0;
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
            debugLog("Service type chart created successfully", "success");
        } catch (error) {
            debugLog(
                `Service type chart creation failed: ${error.message}`,
                "error"
            );
            showErrorMessage(canvasEl, "Failed to create service type chart");
        }
    }

    // Initialize Monthly Appointments Chart
    function initMonthlyAppointmentsChart(canvasEl, chartData) {
        debugLog("Initializing monthly appointments chart...");

        if (!chartData || !chartData.labels || !chartData.data) {
            debugLog("Invalid monthly appointments chart data", "warn");
            showInfoMessage(canvasEl, "No monthly appointments data available");
            return;
        }

        debugLog(
            `Monthly appointments chart data - Labels: ${chartData.labels.length}, Data: ${chartData.data.length}`
        );

        try {
            new Chart(canvasEl.getContext("2d"), {
                type: "bar",
                data: {
                    labels: chartData.labels || [],
                    datasets: [
                        {
                            label: "Appointments",
                            data: chartData.data || [],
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
            debugLog(
                "Monthly appointments chart created successfully",
                "success"
            );
        } catch (error) {
            debugLog(
                `Monthly appointments chart creation failed: ${error.message}`,
                "error"
            );
            showErrorMessage(
                canvasEl,
                "Failed to create monthly appointments chart"
            );
        }
    }

    // Initialize Status Chart
    function initStatusChart(canvasEl, chartData) {
        debugLog("Initializing status chart...");

        if (!chartData || !chartData.labels || !chartData.count) {
            debugLog("Invalid status chart data", "warn");
            showInfoMessage(canvasEl, "No status data available");
            return;
        }

        debugLog(
            `Status chart data - Labels: ${chartData.labels.length}, Data: ${chartData.count.length}`
        );

        try {
            new Chart(canvasEl.getContext("2d"), {
                type: "pie",
                data: {
                    labels: chartData.labels || [],
                    datasets: [
                        {
                            data: chartData.count || [],
                            backgroundColor: chartData.colors || [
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
            debugLog("Status chart created successfully", "success");
        } catch (error) {
            debugLog(`Status chart creation failed: ${error.message}`, "error");
            showErrorMessage(canvasEl, "Failed to create status chart");
        }
    }

    // Add entrance animations for cards
    function addAnimations() {
        debugLog("Adding entrance animations...");

        var statCards = document.querySelectorAll(".stat-card");
        var chartCards = document.querySelectorAll(".chart-card");

        debugLog(
            `Found ${statCards.length} stat cards and ${chartCards.length} chart cards`
        );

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

        debugLog("Entrance animations added", "success");
    }

    // Initialize when DOM is ready
    function init() {
        debugLog("DOM initialization started...");
        initDashboardCharts();
        addAnimations();
        debugLog("Initialization complete", "success");
    }

    // Multiple initialization strategies for maximum compatibility
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
        debugLog("DOMContentLoaded event listener added");
    } else {
        debugLog("DOM already loaded, executing immediately");
        init();
    }

    // Also initialize on window load as fallback
    window.addEventListener("load", function () {
        debugLog("Window load event fired");
        // Only initialize if not already done
        if (!window.dashboardAnalyticsInitialized) {
            debugLog("Initializing on window load fallback");
            init();
            window.dashboardAnalyticsInitialized = true;
        }
    });

    // Manual initialization function (for debugging)
    window.reinitDashboardAnalytics = function () {
        debugLog("Manual reinitialization triggered", "warn");
        init();
    };

    debugLog("Dashboard analytics script loaded successfully", "success");
})();
