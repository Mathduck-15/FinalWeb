@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h1 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Track Appointment</h1>
            <form method="GET" class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tracking Code</label>
                <div class="mt-1 flex gap-2">
                    <input type="text" name="code" value="{{ $code }}" class="flex-1 rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                    <button class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-md">Check</button>
                </div>
            </form>

            @if($appointment)
                <div class="space-y-2">
                    <div class="text-gray-700 dark:text-gray-300">Service: <span class="font-medium">{{ $appointment->serviceType->name }}</span></div>
                    <div class="text-gray-700 dark:text-gray-300">Status: <span class="font-medium">{{ $appointment->status }}</span></div>
                    <div class="text-gray-700 dark:text-gray-300">Preferred: <span class="font-medium">{{ $appointment->preferred_datetime->format('Y-m-d H:i') }}</span></div>
                    <div class="text-gray-700 dark:text-gray-300">Technician: <span class="font-medium">{{ optional($appointment->technician)->name ?? 'Not assigned' }}</span></div>
                </div>
            @elseif($code)
                <div class="text-red-600">No appointment found for this tracking code.</div>
            @endif
        </div>
    </div>
</div>
@endsection
