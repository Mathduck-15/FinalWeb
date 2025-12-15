@extends('layouts.admin_app')




@section('content')
<div class="p-4 pt-4 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 min-h-screen">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-4">

            <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Workers</h1>
            <a href="{{ route('admin.workers.create') }}" class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-md">Add Worker</a>
        </div>

        @if(session('status'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
        @endif

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">

                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Occupation</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-2"></th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($workers as $w)
                        <tr>
                            <td class="px-4 py-2">{{ $w->id }}</td>
                            <td class="px-4 py-2">{{ $w->name }}</td>
                            <td class="px-4 py-2">{{ $w->email }}</td>
                            <td class="px-4 py-2 text-right">
                                <form method="POST" action="{{ route('admin.workers.destroy', $w->id) }}" onsubmit="return confirm('Delete this worker?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1 rounded bg-red-600 hover:bg-red-700 text-white">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-500">No workers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $workers->links() }}</div>
    </div>
</div>
@endsection
