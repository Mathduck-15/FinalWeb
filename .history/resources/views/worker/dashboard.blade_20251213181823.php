@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Worker Dashboard</h1>
            @if($profile)
                <div class="space-y-2 text-gray-700 dark:text-gray-300">
                    <div><span class="font-medium">Name:</span> {{ $user->name }}</div>
                    <div><span class="font-medium">Email:</span> {{ $user->email }}</div>
                    <div><span class="font-medium">Service Type:</span> {{ $profile->serviceType->name }}</div>
                    <div><span class="font-medium">Status:</span> {{ $profile->status }}</div>
                    <div><span class="font-medium">Bio:</span> {{ $profile->bio ?: '—' }}</div>
                </div>
                <p class="mt-4 text-sm text-gray-500">Your registration is currently "{{ $profile->status }}". Once approved by admin, you will receive job assignments.</p>
            @else
                <p>No worker profile found. Please register again.</p>
            @endif
        </div>
    </div>
</div>
@endsection
