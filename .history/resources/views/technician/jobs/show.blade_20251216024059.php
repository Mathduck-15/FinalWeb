@extends('layouts.app')

@section('content')
<div class="py-8 ml-5">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">Job Details</h2>
                    <a href="{{ route('technician.jobs.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
                        ← Back to Jobs
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Service Information</h3>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Service Type</dt>
                                <dd class="text-sm text-gray-900 dark:text-white">{{ $job->serviceType->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                                <dd>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($job->status === 'Assigned') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                        @elseif($job->status === 'In Progress') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                        @elseif($job->status === 'Completed') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                        @else bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200 @endif">
                                        {{ $job->status }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Preferred Date & Time</dt>
                                <dd class="text-sm text-gray-900 dark:text-white">{{ $job->preferred_datetime->format('l, F j, Y \a\t g:i A') }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Customer Information</h3>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Contact Name</dt>
                                <dd class="text-sm text-gray-900 dark:text-white">{{ $job->contact_name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Phone</dt>
                                <dd class="text-sm text-gray-900 dark:text-white">{{ $job->contact_phone }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Address</dt>
                                <dd class="text-sm text-gray-900 dark:text-white">
                                    {{ $job->address_line }}<br>
                                    {{ $job->city }}, {{ $job->country }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                @if($job->notes)
                <div class="mt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Notes</h3>
                    <p class="text-sm text-gray-700 dark:text-gray-300">{{ $job->notes }}</p>
                </div>
                @endif

                <div class="mt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Status History</h3>
                    <div class="space-y-3">
                        @foreach($job->statusHistories as $history)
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

                @if($job->status !== 'Completed')
                <div class="mt-8 border-t pt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Submit Service Report</h3>
                    <form action="{{ route('technician.jobs.storeReport', $job->id) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Work Summary</label>
                            <textarea name="summary" rows="3" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white" placeholder="Describe the work performed...">{{ old('summary') }}</textarea>
                            @error('summary')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Materials Used</label>
                            <textarea name="materials" rows="2" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white" placeholder="List any materials used...">{{ old('materials') }}</textarea>
                            @error('materials')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Total Cost</label>
                            <input type="number" name="cost" step="0.01" min="0" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white" placeholder="0.00" value="{{ old('cost') }}" />
                            @error('cost')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                        </div>


                        <div class="flex space-x-4">
                            <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md">
                                Submit Report & Mark Complete
                            </button>
                            @if($job->status === 'Assigned')
                            <form action="{{ route('technician.jobs.status', $job->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <input type="hidden" name="status" value="In Progress">
                                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md" onclick="return confirm('Are you sure you want to mark this job as In Progress?')">
                                    Mark In Progress
                                </button>
                            </form>
                            @endif
                        </div>
                    </form>
                </div>
                @else
                <div class="mt-8 border-t pt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Service Report</h3>
                    @if($job->reports->count() > 0)
                        @foreach($job->reports as $report)
                        <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4">
                            <div class="space-y-2">
                                <div>
                                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Work Summary:</span>
                                    <p class="text-sm text-gray-900 dark:text-white">{{ $report->summary }}</p>
                                </div>
                                @if($report->materials)
                                <div>
                                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Materials:</span>
                                    <p class="text-sm text-gray-900 dark:text-white">{{ $report->materials }}</p>
                                </div>
                                @endif
                                @if($report->cost)
                                <div>
                                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Cost:</span>
                                    <p class="text-sm text-gray-900 dark:text-white">${{ number_format($report->cost, 2) }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    @else
                        <p class="text-sm text-gray-500 dark:text-gray-400">No service report submitted yet.</p>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function updateStatus(status) {
    if (confirm('Are you sure you want to update the status to ' + status + '?')) {
        // This would require a separate endpoint for status updates
        alert('Status update functionality would be implemented here');
    }
}
</script>
@endsection
