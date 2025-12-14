@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white mb-2">Job #{{ $job->id }}</h1>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-gray-700 dark:text-gray-300">
                <div>
                    <div><span class="font-medium">Service:</span> {{ $job->serviceType->name }}</div>
                    <div><span class="font-medium">Customer:</span> {{ $job->contact_name }} ({{ $job->contact_phone }})</div>
                    <div><span class="font-medium">Address:</span> {{ $job->address_line }}, {{ $job->city }}, {{ $job->country }}</div>
                </div>
                <div>
                    <div><span class="font-medium">Preferred:</span> {{ $job->preferred_datetime->format('Y-m-d H:i') }}</div>
                    <div><span class="font-medium">Status:</span> {{ $job->status }}</div>
                    <div><span class="font-medium">Notes:</span> {{ $job->notes ?: '—' }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Submit Completion Report</h2>
            <form method="POST" action="{{ route('technician.jobs.report', $job->id) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Summary</label>
                    <textarea name="summary" rows="3" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Materials</label>
                    <textarea name="materials" rows="2" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Cost</label>
                    <input type="number" step="0.01" name="cost" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                </div>
                <div>
                    <button class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-md">Submit Report</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
