@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-md mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h1 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Worker Login</h1>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">Don't have an account? <a href="{{ route('worker.register') }}" class="text-primary-600 hover:underline">Register as a worker</a>.</p>
            @include('auth.login')
        </div>
    </div>
</div>
@endsection
