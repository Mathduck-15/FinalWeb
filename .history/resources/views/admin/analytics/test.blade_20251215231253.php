<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .chart-container {
            position: relative;
            height: 350px;
            margin: 1rem 0;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 1.5rem;
            padding: 2rem;
            color: white;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        
        .stat-card:hover::before {
            opacity: 1;
        }
        
        .stat-card.green {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        
        .stat-card.blue {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .stat-card.purple {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .stat-card.orange {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }
        
        .stat-card.red {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
        }
        
        .chart-card {
            background: white;
            border-radius: 1.5rem;
            padding: 2rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid #f1f5f9;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .chart-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6, #06b6d4);
        }
        
        .chart-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }
        
        .stat-icon {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 1rem;
            padding: 1rem;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover .stat-icon {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(5deg) scale(1.1);
        }
        
        .trend-indicator {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .trend-up {
            background: rgba(16, 185, 129, 0.1);
            color: #059669;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="p-4 pt-4 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-8 animate-fade-in">
                <div class="mb-4 lg:mb-0">
                    <h1 class="text-4xl font-bold text-blue-600 mb-2">
                        <i class="fas fa-chart-line mr-3"></i>Analytics Dashboard
                    </h1>
                    <p class="text-gray-600 text-lg">Real-time insights and performance metrics</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8 animate-fade-in">
                <div class="stat-card">
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <p class="text-blue-100 text-sm font-medium mb-1">Total Users</p>
                            <p class="text-3xl font-bold mb-2" id="totalUsers">{{ $stats['total_users'] ?? 0 }}</p>
                            <div class="trend-indicator trend-up">
                                <i class="fas fa-arrow-up mr-1"></i>12% increase
                            </div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-users text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card green">
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <p class="text-green-100 text-sm font-medium mb-1">Total Appointments</p>
                            <p class="text-3xl font-bold mb-2" id="totalAppointments">{{ $stats['total_appointments'] ?? 0 }}</p>
                            <div class="trend-indicator trend-up">
                                <i class="fas fa-arrow-up mr-1"></i>8% increase
                            </div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-calendar-check text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card purple">
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <p class="text-purple-100 text-sm font-medium mb-1">Completed Jobs</p>
                            <p class="text-3xl font-bold mb-2" id="completedJobs">{{ $stats['completed_appointments'] ?? 0 }}</p>
                            <div class="trend-indicator trend-up">
                                <i class="fas fa-arrow-up mr-1"></i>15% increase
                            </div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-tasks text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card orange">
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <p class="text-orange-100 text-sm font-medium mb-1">Total Revenue</p>
                            <p class="text-3xl font-bold mb-2" id="totalRevenue">${{ number_format($stats['total_revenue'] ?? 0, 2) }}</p>
                            <div class="trend-indicator trend-up">
                                <i class="fas fa-arrow-up mr-1"></i>23% increase
                            </div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-dollar-sign text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card red">
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <p class="text-red-100 text-sm font-medium mb-1">Average Rating</p>
                            <p class="text-3xl font-bold mb-2" id="avgRating">{{ number_format($stats['average_rating'] ?? 0, 1) }}/5</p>
                            <div class="trend-indicator trend-up">
                                <i class="fas fa-star mr-1"></i>Excellent
                            </div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-star text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row 1 -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8 animate-fade-in">
                <!-- Revenue Trend -->
                <div class="chart-card">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-900 flex items-center">
                            <i class="fas fa-chart-line text-blue-600 mr-2"></i>Revenue Trend (12 Months)
                        </h3>
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-blue-600 rounded-full"></div>
                            <span class="text-sm text-gray-600">Monthly Revenue</span>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>

                <!-- Service Type Distribution -->
                <div class="chart-card">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-900 flex items-center">
                            <i class="fas fa-chart-pie text-green-600 mr-2"></i>Service Distribution
                        </h3>
                        <div class="text-sm text-gray-500" id="serviceCount">0 services</div>
                    </div>
                    <div class="chart-container">
                        <canvas id="serviceTypeChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Charts Row 2 -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8 animate-fade-in">
                <!-- Monthly Appointments -->
                <div class="chart-card">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-900 flex items-center">
                            <i class="fas fa-chart-bar text-purple-600 mr-2"></i>Monthly Appointments
                        </h3>
                        <div class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium" id="appointmentTotal">0 total</div>
                    </div>
                    <div class="chart-container">
                        <canvas id="monthlyAppointmentsChart"></canvas>
                    </div>
                </div>

                <!-- Appointment Status -->
                <div class="chart-card">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-900 flex items-center">
                            <i class="fas fa-chart-donut text-orange-600 mr-2"></i>Status Breakdown
                        </h3>
                        <div class="text-sm text-gray-500">Current Status</div>
                    </div>
                    <div class="chart-container">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        // Data from Laravel passed to JavaScript
        const revenueChartData = {
            labels: <?php echo json_encode($revenueChart['labels'] ?? []); ?>,
            data: <?php echo json_encode($revenueChart['data'] ?? []); ?>
        };
        
        const serviceTypeChartData = {
            labels: <?php echo json_encode($serviceTypeChart['labels'] ?? []); ?>,
            data: <?php echo json_encode($serviceTypeChart['data'] ?? []); ?>
        };
        
        const monthlyAppointmentsData = {
            labels: <?php echo json_encode($monthlyAppointments['labels'] ?? []); ?>,
            data: <?php echo json_encode($monthlyAppointments['data'] ?? []); ?>
        };
        
        const statusData = {
            labels: <?php echo json_encode(isset($statusData) ? collect($statusData)->pluck('status') : []); ?>,
            data: <?php echo json_encode(isset($statusData) ? collect($statusData)->pluck('count') : []); ?>,
            colors: <?php echo json_encode(isset($statusData) ? collect($statusData)->pluck('color') : []); ?>
        };

        document.addEventListener('DOMContentLoaded', function() {
            // Revenue Trend Chart
            const revenueCtx = document.getElementById('revenueChart');
            if (revenueCtx && Chart) {
                new Chart(revenueCtx, {
                    type: 'line',
                    data: {
                        labels: revenueChartData.labels,
                        datasets: [{
                            label: 'Revenue ($)',
                            data: revenueChartData.data,
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }

            // Service Type Chart
            const serviceTypeCtx = document.getElementById('serviceTypeChart');
            if (serviceTypeCtx && Chart) {
                new Chart(serviceTypeCtx, {
                    type: 'doughnut',
                    data: {
                        labels: serviceTypeChartData.labels,
                        datasets: [{
                            data: serviceTypeChartData.data,
                            backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4']
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
                
                // Update service count
                const totalServices = serviceTypeChartData.data.reduce(function(a, b) { return a + b; }, 0);
                document.getElementById('serviceCount').textContent = totalServices + ' services';
            }

            // Monthly Appointments Chart
            const monthlyCtx = document.getElementById('monthlyAppointmentsChart');
            if (monthlyCtx && Chart) {
                new Chart(monthlyCtx, {
                    type: 'bar',
                    data: {
                        labels: monthlyAppointmentsData.labels,
                        datasets: [{
                            label: 'Appointments',
                            data: monthlyAppointmentsData.data,
                            backgroundColor: '#10b981'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
                
                // Update appointment total
                const totalAppointments = monthlyAppointmentsData.data.reduce(function(a, b) { return a + b; }, 0);
                document.getElementById('appointmentTotal').textContent = totalAppointments + ' total';
            }

            // Status Chart
            const statusCtx = document.getElementById('statusChart');
            if (statusCtx && Chart) {
                new Chart(statusCtx, {
                    type: 'pie',
                    data: {
                        labels: statusData.labels,
                        datasets: [{
                            data: statusData.data,
                            backgroundColor: statusData.colors
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>
