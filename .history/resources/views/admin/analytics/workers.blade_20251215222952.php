@extends('layouts.admin_app')

@section('title', 'Worker Progress Analytics')

@section('styles')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .worker-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 1rem;
            padding: 1.5rem;
            color: white;
            transition: transform 0.2s;
        }
        .worker-card:hover {
            transform: translateY(-2px);
        }
        .worker-card.excellent {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        .worker-card.good {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        .worker-card.average {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }
        .worker-card.poor {
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
        }
        .progress-bar {
            background-color: #e5e7eb;
            border-radius: 9999px;
            height: 8px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            transition: width 0.3s ease;
            border-radius: 9999px;
        }
        .progress-fill.excellent {
            background-color: #10b981;
        }
        .progress-fill.good {
            background-color: #3b82f6;
        }
        .progress-fill.average {
            background-color: #f59e0b;
        }
        .progress-fill.poor {
            background-color: #ef4444;
        }
        .chart-container {
            position: relative;
            height: 400px;
            margin: 1rem 0;
        }
    </style>
@endsection


@section('content')
<div class="p-4 pt-4 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 min-h-screen">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Worker Progress Analytics</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-1">Individual worker performance and progress tracking</p>
            </div>
            
            <!-- Date Filter -->
            <div class="flex items-center space-x-4">
                <form method="GET" class="flex items-center space-x-2">
                    <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" 
                           class="px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <span class="text-gray-500 dark:text-gray-400">to</span>
                    <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" 
                           class="px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        Filter
                    </button>
                </form>
            </div>
        </div>

        <!-- Summary Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border border-gray-200 dark:border-gray-700">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Workers</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ $workers->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border border-gray-200 dark:border-gray-700">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">High Performers</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ $workers->where('completion_rate', '>=', 90)->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border border-gray-200 dark:border-gray-700">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Avg Completion Rate</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ number_format($workers->avg('completion_rate'), 1) }}%</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border border-gray-200 dark:border-gray-700">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Revenue</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-gray-100">${{ number_format($workers->sum('total_revenue'), 0) }}</p>
                    </div>
                </div>
            </div>
        </div>


        <!-- Performance Overview Chart -->
        <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Worker Completion Rates</h3>
                <div class="chart-container">
                    <canvas id="completionChart"></canvas>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Revenue by Worker</h3>
                <div class="chart-container">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <!-- New Lead Generation Chart -->
            <div class="max-w-sm w-full bg-neutral-primary-soft border border-default rounded-base shadow-xs p-4 md:p-6 bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700">
                <div class="flex justify-between pb-4 mb-4 border-b border-light dark:border-gray-700">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-neutral-primary-medium border border-default-medium flex items-center justify-center rounded-full me-3 bg-blue-500 border-blue-600">
                            <svg class="w-7 h-7 text-body text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M4.5 17H4a1 1 0 0 1-1-1 3 3 0 0 1 3-3h1m0-3.05A2.5 2.5 0 1 1 9 5.5M19.5 17h.5a1 1 0 0 0 1-1 3 3 0 0 0-3-3h-1m0-3.05a2.5 2.5 0 1 0-2-4.45m.5 13.5h-7a1 1 0 0 1-1-1 3 3 0 0 1 3-3h3a3 3 0 0 1 3 3 1 1 0 0 1-1 1Zm-1-9.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z"/></svg>
                        </div>
                        <div>
                            <h5 class="text-2xl font-semibold text-heading text-gray-900 dark:text-gray-100">3.4k</h5>
                            <p class="text-sm text-body text-gray-600 dark:text-gray-400">Leads generated per week</p>
                        </div>
                    </div>
                    <div>
                        <span class="inline-flex items-center bg-success-soft border border-success-subtle text-fg-success-strong text-xs font-medium px-1.5 py-0.5 rounded bg-green-100 border-green-200 text-green-800">
                            <svg class="w-4 h-4 me-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v13m0-13 4 4m-4-4-4 4"/></svg>
                            42.5%
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-2">
                    <dl class="flex items-center">
                        <dt class="text-body text-sm font-normal me-1 text-gray-600 dark:text-gray-400">Money spent:</dt>
                        <dd class="text-heading text-sm font-semibold text-gray-900 dark:text-gray-100">$3,232</dd>
                    </dl>
                    <dl class="flex items-center justify-end">
                        <dt class="text-body text-sm font-normal me-1 text-gray-600 dark:text-gray-400">Conversion:</dt>
                        <dd class="text-heading text-sm font-semibold text-gray-900 dark:text-gray-100">1.2%</dd>
                    </dl>
                </div>
                <div class="chart-container">
                    <canvas id="leadChart"></canvas>
                </div>
                <div class="grid grid-cols-1 items-center border-light border-t justify-between dark:border-gray-700">
                    <div class="flex justify-between items-center pt-4 md:pt-6">
                        <!-- Button -->
                        <button id="dropdownLastDaysButton" data-dropdown-toggle="LastDaysdropdown" data-dropdown-placement="bottom" class="text-sm font-medium text-body hover:text-heading text-center inline-flex items-center text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100" type="button">
                            Last 7 days
                            <svg class="w-4 h-4 ms-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"/></svg>
                        </button>
                        <!-- Dropdown menu -->
                        <div id="LastDaysdropdown" class="z-10 hidden bg-neutral-primary-medium border border-default-medium rounded-base shadow-lg w-44 bg-white dark:bg-gray-700 border-gray-200 dark:border-gray-600">
                            <ul class="p-2 text-sm text-body font-medium" aria-labelledby="dropdownLastDaysButton">
                                <li>
                                    <a href="#" class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded text-gray-700 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white">Yesterday</a>
                                </li>
                                <li>
                                    <a href="#" class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded text-gray-700 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white">Today</a>
                                </li>
                                <li>
                                    <a href="#" class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded text-gray-700 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white">Last 7 days</a>
                                </li>
                                <li>
                                    <a href="#" class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded text-gray-700 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white">Last 30 days</a>
                                </li>
                                <li>
                                    <a href="#" class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded text-gray-700 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white">Last 90 days</a>
                                </li>
                            </ul>
                        </div>
                        <a href="#" class="inline-flex items-center text-fg-brand bg-transparent box-border border border-transparent hover:bg-neutral-secondary-medium focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-base text-sm px-3 py-2 focus:outline-none text-blue-600 hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-900/20">
                            Leads Report
                            <svg class="w-4 h-4 ms-1.5 -me-0.5 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Individual Worker Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($workers as $index => $workerData)
            @php
                $performance = '';
                if ($workerData['completion_rate'] >= 90) {
                    $performance = 'excellent';
                } elseif ($workerData['completion_rate'] >= 75) {
                    $performance = 'good';
                } elseif ($workerData['completion_rate'] >= 60) {
                    $performance = 'average';
                } else {
                    $performance = 'poor';
                }
            @endphp
            
            <div class="worker-card {{ $performance }} rounded-lg shadow-lg overflow-hidden">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                            <span class="text-xl font-bold">{{ substr($workerData['worker']->name, 0, 1) }}</span>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg">{{ $workerData['worker']->name }}</h3>
                            <p class="text-sm opacity-80">{{ $workerData['worker']->email }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-2xl font-bold">#{{ $index + 1 }}</div>
                        <div class="text-sm opacity-80">Rank</div>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="mb-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-medium">Completion Rate</span>
                        <span class="text-sm font-bold">{{ $workerData['completion_rate'] }}%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill {{ $performance }}" style="width: {{ $workerData['completion_rate'] }}%"></div>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div class="bg-white bg-opacity-20 rounded-lg p-3">
                        <div class="font-bold text-lg">{{ $workerData['completed_jobs'] }}</div>
                        <div class="opacity-80">Jobs Completed</div>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-3">
                        <div class="font-bold text-lg">{{ $workerData['total_jobs'] }}</div>
                        <div class="opacity-80">Total Jobs</div>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-3">
                        <div class="font-bold text-lg">${{ number_format($workerData['total_revenue'], 0) }}</div>
                        <div class="opacity-80">Revenue</div>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-3">
                        <div class="font-bold text-lg">{{ number_format($workerData['average_rating'], 1) }}</div>
                        <div class="opacity-80">Avg Rating</div>
                    </div>
                </div>

                <!-- Performance Badge -->
                <div class="mt-4 text-center">
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-30 text-white">
                        @if($performance == 'excellent') 🏆 Excellent Performance
                        @elseif($performance == 'good') ⭐ Good Performance
                        @elseif($performance == 'average') 📈 Average Performance
                        @else ⚠️ Needs Improvement
                        @endif
                    </span>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <div class="w-24 h-24 mx-auto mb-4 bg-gray-200 dark:bg-gray-700 rounded-full flex items-center justify-center">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">No Workers Found</h3>
                <p class="text-gray-500 dark:text-gray-400">No technician workers have been registered yet.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
(function() {
    'use strict';
    
    // Prepare data from server
    var workerNames = {!! json_encode($workers->pluck('worker.name')) !!};
    var completionRates = {!! json_encode($workers->pluck('completion_rate')) !!};
    var totalRevenues = {!! json_encode($workers->pluck('total_revenue')) !!};
    
    // Generate colors based on completion rates
    var colors = [];
    var borderColors = [];
    for (var i = 0; i < completionRates.length; i++) {
        var rate = completionRates[i];
        if (rate >= 90) {
            colors.push('#10b981');
            borderColors.push('#059669');
        } else if (rate >= 75) {
            colors.push('#3b82f6');
            borderColors.push('#2563eb');
        } else if (rate >= 60) {
            colors.push('#f59e0b');
            borderColors.push('#d97706');
        } else {
            colors.push('#ef4444');
            borderColors.push('#dc2626');
        }
    }
    
    // Initialize charts when DOM is ready
    function initCharts() {
        // Completion Chart
        var completionCtx = document.getElementById('completionChart');
        if (completionCtx && typeof Chart !== 'undefined') {
            new Chart(completionCtx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: workerNames,
                    datasets: [{
                        label: 'Completion Rate (%)',
                        data: completionRates,
                        backgroundColor: colors,
                        borderColor: borderColors,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                callback: function(value) {
                                    return value + '%';
                                }
                            }
                        }
                    }
                }
            });
        }

        // Revenue Chart
        var revenueCtx = document.getElementById('revenueChart');
        if (revenueCtx && typeof Chart !== 'undefined') {
            new Chart(revenueCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: workerNames,
                    datasets: [{
                        data: totalRevenues,
                        backgroundColor: [
                            '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4', 
                            '#84cc16', '#f97316', '#ec4899', '#14b8a6', '#6366f1', '#8b5cf6'
                        ]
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
    }
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initCharts);
    } else {
        initCharts();
    }
})();
</script>
@endsection
