
@extends('layouts.admin_app')

@section('content')
<div class="p-4 md:ml-64 pt-4 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 min-h-screen">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Admin Dashboard</h1>
                <p class="text-gray-600 dark:text-gray-400">Welcome back! Here's what's happening with your business.</p>
            </div>
            <div class="text-sm text-gray-500 dark:text-gray-400">
                <i class="fas fa-clock mr-1"></i>Last updated: {{ now()->format('M d, Y H:i') }}
            </div>
        </div>

        <!-- Quick stats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-blue-500">
                <div class="text-sm text-gray-500 dark:text-gray-400">Total Users</div>
                <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($stats['total_users']) }}</div>
                <div class="mt-1 text-xs text-green-600">
                    <i class="fas fa-arrow-up mr-1"></i>12% from last month
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-green-500">
                <div class="text-sm text-gray-500 dark:text-gray-400">Total Appointments</div>
                <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($stats['total_appointments']) }}</div>
                <div class="mt-1 text-xs text-green-600">
                    <i class="fas fa-arrow-up mr-1"></i>8% from last month
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-yellow-500">
                <div class="text-sm text-gray-500 dark:text-gray-400">Pending Appointments</div>
                <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($stats['pending_appointments']) }}</div>
                <div class="mt-1 text-xs text-yellow-600">
                    <i class="fas fa-clock mr-1"></i>Needs attention
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-purple-500">
                <div class="text-sm text-gray-500 dark:text-gray-400">Total Revenue</div>
                <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">${{ number_format($stats['total_revenue'], 2) }}</div>
                <div class="mt-1 text-xs text-green-600">
                    <i class="fas fa-arrow-up mr-1"></i>23% from last month
                </div>
            </div>
        </div>

        <!-- Recent activity / tables -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-white">Recent Appointments</h2>
                    <a href="{{ route('admin.appointments.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        View All <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($recentAppointments as $appointment)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-4 py-2 text-sm font-medium text-gray-900 dark:text-gray-200">#{{ $appointment->id }}</td>
                                <td class="px-4 py-2 text-sm text-gray-900 dark:text-gray-200">{{ $appointment->contact_name }}</td>
                                <td class="px-4 py-2 text-sm text-gray-500 dark:text-gray-400">{{ $appointment->serviceType->name ?? 'N/A' }}</td>
                                <td class="px-4 py-2 text-sm">
                                    <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium
                                        @if($appointment->status == 'Pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                        @elseif($appointment->status == 'Assigned') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                        @elseif($appointment->status == 'In Progress') bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200
                                        @elseif($appointment->status == 'Completed') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                        @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 @endif">
                                        {{ $appointment->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-sm text-gray-500 dark:text-gray-400">{{ $appointment->preferred_datetime->format('M d, Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500 dark:text-gray-400">No recent appointments</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-white">Quick Actions</h2>
                </div>
                <div class="p-4 space-y-3">
                    <a href="{{ route('admin.appointments.create') }}" class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md transition-colors">
                        <i class="fas fa-plus mr-2"></i>Create Appointment
                    </a>
                    <a href="{{ route('admin.appointments.index') }}" class="w-full inline-flex items-center justify-center px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white rounded-md transition-colors">
                        <i class="fas fa-calendar mr-2"></i>Manage Appointments
                    </a>
                    <a href="{{ route('admin.analytics.dashboard') }}" class="w-full inline-flex items-center justify-center px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white rounded-md transition-colors">
                        <i class="fas fa-chart-line mr-2"></i>View Analytics
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="w-full inline-flex items-center justify-center px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white rounded-md transition-colors">
                        <i class="fas fa-file-alt mr-2"></i>View Reports
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
