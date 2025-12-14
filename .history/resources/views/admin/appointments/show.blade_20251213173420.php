@extends('layouts.admin_app')

@section('content')
<div class="p-4 md:ml-64 pt-4">
    <div class="max-w-5xl mx-auto space-y-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Appointment #{{ $appointment->id }}</h1>
                <div class="text-sm text-gray-500">Tracking: <span class="font-mono">{{ $appointment->tracking_code }}</span></div>
            </div>
            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-gray-700 dark:text-gray-300">
                <div>
                    <div><span class="font-medium">Service:</span> {{ $appointment->serviceType->name }}</div>
                    <div><span class="font-medium">Customer:</span> {{ $appointment->contact_name }} ({{ $appointment->contact_phone }})</div>
                    <div><span class="font-medium">Address:</span> {{ $appointment->address_line }}, {{ $appointment->city }}, {{ $appointment->country }}</div>
                </div>
                <div>
                    <div><span class="font-medium">Preferred:</span> {{ $appointment->preferred_datetime->format('Y-m-d H:i') }}</div>
                    <div><span class="font-medium">Status:</span> {{ $appointment->status }}</div>
                    <div><span class="font-medium">Technician:</span> {{ optional($appointment->technician)->name ?? '—' }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Assign Technician</h2>
            <form method="POST" action="{{ route('admin.appointments.assign', $appointment->id) }}" class="flex gap-2">
                @csrf
                <select name="technician_id" class="flex-1 rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    @foreach($technicians as $t)
                        <option value="{{ $t->id }}" @selected($appointment->assigned_technician_id === $t->id)>{{ $t->name }}</option>
                    @endforeach
                </select>
                <button class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-md">Assign</button>
            </form>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Update Status</h2>
            <form method="POST" action="{{ route('admin.appointments.status', $appointment->id) }}" class="flex gap-2">
                @csrf
                <select name="status" class="flex-1 rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    @foreach(['Pending','Assigned','In Progress','Completed','Cancelled'] as $s)
                        <option value="{{ $s }}" @selected($appointment->status===$s)>{{ $s }}</option>
                    @endforeach
                </select>
                <button class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white rounded-md">Update</button>
            </form>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Status History</h2>
            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($appointment->statusHistories as $h)
                    <div class="py-2 text-gray-700 dark:text-gray-300 text-sm flex justify-between">
                        <div>{{ $h->created_at->format('Y-m-d H:i') }} — {{ $h->status }}</div>
                        <div>By: {{ optional($h->changed_by)->name ?? 'system' }}</div>
                    </div>
                @empty
                    <div class="py-2 text-gray-500">No history.</div>
                @endforelse
            </div>
        </div>

        <div>
            <a href="{{ route('admin.appointments.index') }}" class="text-primary-600 hover:underline">Back to list</a>
        </div>
    </div>
</div>
@endsection
