@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h1 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Booking Submitted</h1>
            <p class="text-gray-700 dark:text-gray-300 mb-2">Thank you. Your appointment request has been submitted.</p>
            <p class="text-gray-700 dark:text-gray-300 mb-2">Tracking Code: <span class="font-mono font-semibold">{{ $appointment->tracking_code }}</span></p>
            <p class="text-gray-700 dark:text-gray-300 mb-6">Use this code to track your appointment status.</p>

            <a href="{{ route('booking.track', ['tracking_code' => $appointment->tracking_code]) }}" class="text-primary-600 hover:underline">Track now</a>
        </div>
    </div>
</div>
@endsection
