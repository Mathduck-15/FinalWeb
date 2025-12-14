@extends('layouts.admin_app')

@section('content')
<div class="p-4 md:ml-64 pt-4">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Appointments</h1>
        </div>

        <form method="GET" class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-4 grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm text-gray-600 dark:text-gray-300">Status</label>
                <select name="status" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="">All</option>
                    @foreach(['Pending','Assigned','In Progress','Completed','Cancelled'] as $s)
                        <option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm text-gray-600 dark:text-gray-300">Service</label>
                <select name="service_type_id" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="">All</option>
                    @foreach($services as $svc)
                        <option value="{{ $svc->id }}" @selected((string)request('service_type_id')===(string)$svc->id)>{{ $svc->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 flex items-end">
                <button class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-md">Filter</button>
            </div>
        </form>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Technician</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Preferred</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-2"></th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($appointments as $a)
                    <tr>
                        <td class="px-4 py-2">{{ $a->id }}</td>
                        <td class="px-4 py-2">{{ $a->serviceType->name }}</td>
                        <td class="px-4 py-2">{{ $a->contact_name }}</td>
                        <td class="px-4 py-2">{{ optional($a->technician)->name ?? '—' }}</td>
                        <td class="px-4 py-2">{{ $a->preferred_datetime->format('Y-m-d H:i') }}</td>
                        <td class="px-4 py-2">{{ $a->status }}</td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.appointments.show', $a->id) }}" class="text-primary-600 hover:underline">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No appointments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $appointments->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
