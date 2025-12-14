@extends('layouts.admin_app')




@section('content')
<div class="p-4 pt-4 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 min-h-screen">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-2xl">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">

                    <h2 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Service Reports</h2>
                    <div class="flex space-x-4">
                        <a href="{{ route('admin.appointments.index') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-sm">
                            View All Appointments
                        </a>
                    </div>
                </div>

                @if($reports->count() > 0)
                    <div class="space-y-4">
                        @foreach($reports as $report)
                        <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-6">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>

                                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Appointment Details</h3>
                                    <dl class="space-y-2">
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Service</dt>

                                            <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $report->appointment->serviceType->name }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Customer</dt>

                                            <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $report->appointment->contact_name }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Date</dt>

                                            <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $report->appointment->preferred_datetime->format('M j, Y g:i A') }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                                            <dd>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                    {{ $report->appointment->status }}
                                                </span>
                                            </dd>
                                        </div>
                                    </dl>
                                </div>

                                <div>

                                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Technician</h3>
                                    <dl class="space-y-2">
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Name</dt>

                                            <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $report->technician->name }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</dt>

                                            <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $report->technician->email }}</dd>
                                        </div>
                                    </dl>
                                </div>

                                <div>

                                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Report Details</h3>
                                    <dl class="space-y-2">
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Cost</dt>

                                            <dd class="text-sm text-gray-900 dark:text-gray-100">${{ number_format($report->cost, 2) }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Created</dt>

                                            <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $report->created_at->format('M j, Y g:i A') }}</dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>

                            @if($report->summary || $report->materials)
                            <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    @if($report->summary)
                                    <div>

                                        <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-2">Work Summary</h4>

                                        <p class="text-sm text-gray-700 dark:text-gray-300">{{ $report->summary }}</p>
                                    </div>
                                    @endif
                                    
                                    @if($report->materials)
                                    <div>

                                        <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-2">Materials Used</h4>

                                        <p class="text-sm text-gray-700 dark:text-gray-300">{{ $report->materials }}</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endif

                            <div class="mt-4 flex justify-end">
                                <a href="{{ route('admin.appointments.show', $report->appointment_id) }}" class="text-sm text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
                                    View Full Appointment Details →
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        {{ $reports->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>

                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No service reports</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Service reports will appear here once technicians complete their jobs.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
