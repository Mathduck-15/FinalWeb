document.addEventListener("DOMContentLoaded", function () {
    // Revenue Trend Chart
    var revenueCtx = document.getElementById("revenueChart");
    if (revenueCtx) {
        new Chart(revenueCtx, {
            type: "line",
            data: {
                labels: [],
                datasets: [
                    {
                        label: "Revenue ($)",
                        data: [],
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
                                    context.parsed.y.toLocaleString()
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
    var serviceTypeCtx = document.getElementById("serviceTypeChart");
    if (serviceTypeCtx) {
        new Chart(serviceTypeCtx, {
            type: "doughnut",
            data: {
                labels: [],
                datasets: [
                    {
                        data: [],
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
    var monthlyCtx = document.getElementById("monthlyAppointmentsChart");
    if (monthlyCtx) {
        new Chart(monthlyCtx, {
            type: "bar",
            data: {
                labels: [],
                datasets: [
                    {
                        label: "Appointments",
                        data: [],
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
    var statusCtx = document.getElementById("statusChart");
    if (statusCtx) {
        new Chart(statusCtx, {
            type: "pie",
            data: {
                labels: [],
                datasets: [
                    {
                        data: [],
                        backgroundColor: [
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
                                    context.parsed +
                                    " appointments"
                                );
                            },
                        },
                    },
                },
            },
        });
    }

    // Add entrance animations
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
});
