@extends('layouts.admin_app')

@section('content')
<div class="py-8">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">Appointment Details</h2>
                    <a href="{{ route('admin.appointments.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
                        ← Back to Appointments
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Service Information</h3>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Service Type</dt>
                                <dd class="text-sm text-gray-900 dark:text-white">{{ $appointment->serviceType->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                                <dd>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($appointment->status === 'Pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                        @elseif($appointment->status === 'Assigned') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                        @elseif($appointment->status === 'In Progress') bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200
                                        @elseif($appointment->status === 'Completed') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                        @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 @endif">
                                        {{ $appointment->status }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Preferred Date & Time</dt>
                                <dd class="text-sm text-gray-900 dark:text-white">{{ $appointment->preferred_datetime->format('l, F j, Y \a\t g:i A') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tracking Code</dt>
                                <dd class="text-sm text-gray-900 dark:text-white font-mono">{{ $appointment->tracking_code }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Customer Information</h3>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Contact Name</dt>
                                <dd class="text-sm text-gray-900 dark:text-white">{{ $appointment->contact_name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Phone</dt>
                                <dd class="text-sm text-gray-900 dark:text-white">{{ $appointment->contact_phone }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Address</dt>
                                <dd class="text-sm text-gray-900 dark:text-white">
                                    {{ $appointment->address_line }}<br>
                                    {{ $appointment->city }}, {{ $appointment->country }}
                                </dd>
                            </div>
                            @if($appointment->customer)
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Customer Account</dt>
                                <dd class="text-sm text-gray-900 dark:text-white">{{ $appointment->customer->name }} ({{ $appointment->customer->email }})</dd>
                            </div>
                            @endif
                        </dl>
                    </div>
                </div>

                @if($appointment->notes)
                <div class="mt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Notes</h3>
                    <p class="text-sm text-gray-700 dark:text-gray-300">{{ $appointment->notes }}</p>
                </div>
                @endif

                <div class="mt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Assigned Technician</h3>
                    @if($appointment->technician)
                        <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $appointment->technician->name }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $appointment->technician->email }}</p>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                    Assigned
                                </span>
                            </div>
                        </div>
                    @else
                        <div class="bg-yellow-50 dark:bg-yellow-900 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4">
                            <p class="text-sm text-yellow-800 dark:text-yellow-200">No technician assigned yet.</p>
                        </div>
                    @endif
                </div>

                <div class="mt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Status History</h3>
                    <div class="space-y-3">
                        @foreach($appointment->statusHistories as $history)
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0 w-2 h-2 bg-indigo-600 rounded-full"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-gray-900 dark:text-white">
                                    <span class="font-medium">{{ $history->status }}</span>
                                    @if($history->changedBy)
                                        by {{ $history->changedBy->name }}
                                    @endif
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $history->created_at->format('M j, Y g:i A') }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-8 border-t pt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Actions</h3>
                    <div class="space-y-4">
                        @if(!$appointment->technician)
                        <div>
                            <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-2">Assign Technician</h4>
                            <form action="{{ route('admin.appointments.assign', $appointment->id) }}" method="POST" class="flex space-x-4">
                                @csrf
                                <select name="technician_id" class="flex-1 rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                    <option value="">Select a technician</option>
                                    @foreach($technicians as $technician)
                                        <option value="{{ $technician->id }}">{{ $technician->name }} ({{ $technician->email }})</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">
                                    Assign
                                </button>
                            </form>
                        </div>
                        @endif

                        <div>
                            <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-2">Update Status</h4>
                            <form action="{{ route('admin.appointments.status', $appointment->id) }}" method="POST" class="flex space-x-4">
                                @csrf
                                <select name="status" class="rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                    <option value="Pending" {{ $appointment->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Assigned" {{ $appointment->status === 'Assigned' ? 'selected' : '' }}>Assigned</option>
                                    <option value="In Progress" {{ $appointment->status === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="Completed" {{ $appointment->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="Cancelled" {{ $appointment->status === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md">
                                    Update Status
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
