@extends('layouts.admin_app')

@section('title', 'Analytics Dashboard')



@section('styles')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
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
        
        .dark .chart-card {
            background: #1f2937;
            border-color: #374151;
        }
        
        .glass-effect {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .dark .glass-effect {
            background: rgba(31, 41, 55, 0.9);
            border-color: rgba(75, 85, 99, 0.3);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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
        
        .worker-rank {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.875rem;
            box-shadow: 0 4px 8px rgba(251, 191, 36, 0.3);
        }
        
        .worker-rank.rank-1 {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        }
        
        .worker-rank.rank-2 {
            background: linear-gradient(135deg, #9ca3af 0%, #6b7280 100%);
        }
        
        .worker-rank.rank-3 {
            background: linear-gradient(135deg, #cd7f32 0%, #8b4513 100%);
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
    </style>
@endsection








@section('content')
<div class="p-4 pt-4 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800">
    <div class="max-w-7xl mx-auto">
        <!-- Enhanced Header -->
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-6 animate-fade-in">
            <div class="mb-4 lg:mb-0">
                <h1 class="text-4xl font-bold gradient-text mb-2">
                    <i class="fas fa-chart-line mr-3"></i>Analytics Dashboard
                </h1>
                <p class="text-gray-600 dark:text-gray-400 text-lg">Real-time insights and performance metrics</p>
                <div class="flex items-center mt-2 space-x-4">
                    <span class="text-sm text-gray-500 dark:text-gray-400">
                        <i class="fas fa-calendar mr-1"></i>Last updated: {{ now()->format('M d, Y H:i') }}
                    </span>
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></div>
                        <span class="text-sm text-green-600 dark:text-green-400 font-medium">Live Data</span>
                    </div>
                </div>
            </div>
            
            <!-- Enhanced Date Filter -->
            <div class="glass-effect rounded-2xl p-6">
                <form method="GET" class="flex flex-col sm:flex-row items-center space-y-2 sm:space-y-0 sm:space-x-4">
                    <div class="flex items-center space-x-2">
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">From:</label>
                        <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" 
                               class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white transition-all">
                    </div>
                    <div class="flex items-center space-x-2">
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">To:</label>
                        <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" 
                               class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white transition-all">
                    </div>
                    <button type="submit" class="px-6 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all transform hover:scale-105 font-medium shadow-lg">
                        <i class="fas fa-filter mr-2"></i>Apply Filter
                    </button>
                </form>
            </div>
        </div>


        <!-- Enhanced Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-6 animate-fade-in">
            <div class="stat-card">
                <div class="flex items-center justify-between relative z-10">
                    <div>
                        <p class="text-blue-100 text-sm font-medium mb-1">Total Users</p>
                        <p class="text-3xl font-bold mb-2 text-white">{{ number_format($stats['total_users']) }}</p>
                        <div class="trend-indicator trend-up">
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
                        <p class="text-3xl font-bold mb-2 text-white">{{ number_format($stats['total_appointments']) }}</p>
                        <div class="trend-indicator trend-up">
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
                        <p class="text-3xl font-bold mb-2 text-white">{{ number_format($stats['completed_appointments']) }}</p>
                        <div class="trend-indicator trend-up">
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
                        <p class="text-3xl font-bold mb-2 text-white">${{ number_format($stats['total_revenue'], 2) }}</p>
                        <div class="trend-indicator trend-up">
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
                        <p class="text-3xl font-bold mb-2 text-white">{{ number_format($stats['average_rating'], 1) }}/5</p>
                        <div class="trend-indicator trend-up">
                        </div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-star text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>


        <!-- Enhanced Charts Row 1 -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6 animate-fade-in">
            <!-- Revenue Trend -->
            <div class="chart-card">
                <div class="flex items-center justify-between mb-6">


                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 flex items-center">
                        <i class="fas fa-chart-line text-blue-600 mr-2"></i>Revenue Trend (12 Months)
                    </h3>
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-blue-600 rounded-full"></div>
                        <span class="text-sm text-gray-600 dark:text-gray-400">Monthly Revenue</span>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <!-- Service Type Distribution -->
            <div class="chart-card">
                <div class="flex items-center justify-between mb-6">


                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 flex items-center">
                        <i class="fas fa-chart-pie text-green-600 mr-2"></i>Service Distribution
                    </h3>
                    <div class="text-sm text-gray-500 dark:text-gray-400">
                        {{ isset($serviceTypeChart['data']) ? collect($serviceTypeChart['data'])->sum() : 0 }} services
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="serviceTypeChart"></canvas>
                </div>
            </div>
        </div>


        <!-- Enhanced Charts Row 2 -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6 animate-fade-in">
            <!-- Monthly Appointments -->
            <div class="chart-card">
                <div class="flex items-center justify-between mb-6">


                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 flex items-center">
                        <i class="fas fa-chart-bar text-purple-600 mr-2"></i>Monthly Appointments
                    </h3>
                    <div class="max-w-sm w-full bg-neutral-primary-soft border border-default rounded-base shadow-xs p-4 md:p-6">
                     <div class="flex justify-between pb-4 mb-4 border-b border-light">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-neutral-primary-medium border border-default-medium flex items-center justify-center rounded-full me-3">
                        <svg class="w-7 h-7 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M4.5 17H4a1 1 0 0 1-1-1 3 3 0 0 1 3-3h1m0-3.05A2.5 2.5 0 1 1 9 5.5M19.5 17h.5a1 1 0 0 0 1-1 3 3 0 0 0-3-3h-1m0-3.05a2.5 2.5 0 1 0-2-4.45m.5 13.5h-7a1 1 0 0 1-1-1 3 3 0 0 1 3-3h3a3 3 0 0 1 3 3 1 1 0 0 1-1 1Zm-1-9.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z"/></svg>
                        </div>
                        <div>
                    <h5 class="text-2xl font-semibold text-heading">3.4k</h5>
                    <p class="text-sm text-body">Leads generated per week</p>
      </div>
    </div>
            </div>

            <!-- Appointment Status -->
            <div class="chart-card">
                <div class="flex items-center justify-between mb-6">


                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 flex items-center">
                        <i class="fas fa-chart-donut text-orange-600 mr-2"></i>Status Breakdown
                    </h3>
                    <div class="text-sm text-gray-500 dark:text-gray-400">Current Status</div>
                </div>
                <div class="chart-container">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>


        <!-- Enhanced Bottom Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 animate-fade-in">
            <!-- Recent Appointments -->
            <div class="lg:col-span-2 chart-card">
                <div class="flex justify-between items-center mb-6">

                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 flex items-center">
                        <i class="fas fa-clock text-indigo-600 mr-2"></i>Recent Activity
                    </h3>
                    <a href="{{ route('admin.appointments.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center transition-colors">
                        View All <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-600">

                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider dark:text-gray-300">ID</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider dark:text-gray-300">Customer</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider dark:text-gray-300">Service</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider dark:text-gray-300">Technician</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider dark:text-gray-300">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider dark:text-gray-300">Date</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($recentAppointments as $appointment)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">

                                <td class="px-6 py-4 text-sm font-bold text-gray-900 dark:text-gray-100">#{{ $appointment->id }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-blue-600 dark:text-blue-400 font-bold text-sm">{{ substr($appointment->customer->name, 0, 1) }}</span>
                                        </div>

                                        <span class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $appointment->customer->name }}</span>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ $appointment->serviceType->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4">

                                    <span class="text-sm text-gray-900 dark:text-gray-100">{{ $appointment->technician->name ?? 'Unassigned' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="status-badge 
                                        @if($appointment->status == 'completed') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                        @elseif($appointment->status == 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                        @elseif($appointment->status == 'in_progress') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                        @elseif($appointment->status == 'cancelled') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                        @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ $appointment->created_at->format('M d, Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-inbox text-4xl text-gray-400 mb-4"></i>
                                        <p class="text-gray-500 dark:text-gray-400 text-lg">No recent appointments</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Top Workers -->
            <div class="chart-card">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white flex items-center">
                        <i class="fas fa-trophy text-yellow-600 mr-2"></i>Top Performers
                    </h3>
                    <a href="{{ route('admin.analytics.workers') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center transition-colors">
                        View All <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <div class="space-y-4">
                    @forelse($workerPerformance as $index => $worker)
                    <div class="flex items-center justify-between p-4 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-600 rounded-xl hover:shadow-md transition-all">
                        <div class="flex items-center space-x-4">
                            <div class="worker-rank rank-{{ $index + 1 }}">
                                {{ $index + 1 }}
                            </div>
                            <div>

                                <p class="font-bold text-gray-900 dark:text-gray-100">{{ $worker['name'] }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $worker['completed_jobs'] }} jobs completed</p>
                            </div>
                        </div>
                        <div class="text-right">

                            <p class="font-bold text-lg text-gray-900 dark:text-gray-100">{{ $worker['completion_rate'] }}%</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">success rate</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <i class="fas fa-users text-3xl text-gray-400 mb-2"></i>
                        <p class="text-gray-500 dark:text-gray-400">No worker data available</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@endsection












@section('scripts')
<script>
   // Get the CSS variable --color-brand and convert it to hex for ApexCharts
   const getBrandColor = () => {
    // Get the computed style of the document's root element
    const computedStyle = getComputedStyle(document.documentElement);
    
    // Get the value of the --color-brand CSS variable
    return computedStyle.getPropertyValue('--color-fg-brand').trim() || "#1447E6";
  };

  const getBrandSecondaryColor = () => {
    const computedStyle = getComputedStyle(document.documentElement);
    return computedStyle.getPropertyValue('--color-fg-brand-subtle').trim() || "#1447E6";
  };

  const brandColor = getBrandColor();
  const brandSecondaryColor = getBrandSecondaryColor();

  const options = {
    colors: [brandColor, brandSecondaryColor],
    series: [
      {
        name: "Organic",
        color: brandColor,
        data: [
          { x: "Mon", y: 231 },
          { x: "Tue", y: 122 },
          { x: "Wed", y: 63 },
          { x: "Thu", y: 421 },
          { x: "Fri", y: 122 },
          { x: "Sat", y: 323 },
          { x: "Sun", y: 111 },
        ],
      },
      {
        name: "Social media",
        color: brandSecondaryColor,
        data: [
          { x: "Mon", y: 232 },
          { x: "Tue", y: 113 },
          { x: "Wed", y: 341 },
          { x: "Thu", y: 224 },
          { x: "Fri", y: 522 },
          { x: "Sat", y: 411 },
          { x: "Sun", y: 243 },
        ],
      },
    ],
    chart: {
      type: "bar",
      height: "320px",
      fontFamily: "Inter, sans-serif",
      toolbar: {
        show: false,
      },
    },
    plotOptions: {
      bar: {
        horizontal: false,
        columnWidth: "70%",
        borderRadiusApplication: "end",
        borderRadius: 8,
      },
    },
    tooltip: {
      shared: true,
      intersect: false,
      style: {
        fontFamily: "Inter, sans-serif",
      },
    },
    states: {
      hover: {
        filter: {
          type: "darken",
          value: 1,
        },
      },
    },
    stroke: {
      show: true,
      width: 0,
      colors: ["transparent"],
    },
    grid: {
      show: false,
      strokeDashArray: 4,
      padding: {
        left: 2,
        right: 2,
        top: -14
      },
    },
    dataLabels: {
      enabled: false,
    },
    legend: {
      show: false,
    },
    xaxis: {
      floating: false,
      labels: {
        show: true,
        style: {
          fontFamily: "Inter, sans-serif",
          cssClass: 'text-xs font-normal fill-body'
        }
      },
      axisBorder: {
        show: false,
      },
      axisTicks: {
        show: false,
      },
    },
    yaxis: {
      show: false,
    },
    fill: {
      opacity: 1,
    },
  }

  if(document.getElementById("column-chart") && typeof ApexCharts !== 'undefined') {
    const chart = new ApexCharts(document.getElementById("column-chart"), options);
    chart.render();
  }
</script>

<script src="{{ asset('js/dashboard-analytics-fixed.js') }}"></script>
@endsection
