@extends('layouts.admin_app')




@section('content')
<div class="p-4 pt-4 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 min-h-screen">
    <div class="max-w-xl mx-auto">

        <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100 mb-6">Add Worker</h1>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <form method="POST" action="{{ route('admin.workers.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                    @error('name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                    @error('email')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                    <input type="password" name="password" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                    @error('password')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                </div>


                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Occupation/Service Type</label>
                    <select name="service_type_id" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        <option value="">Select Occupation</option>
                        @foreach($serviceTypes as $serviceType)
                            <option value="{{ $serviceType->id }}" {{ old('service_type_id') == $serviceType->id ? 'selected' : '' }}>
                                {{ $serviceType->name }} - {{ $serviceType->description }}
                            </option>
                        @endforeach
                    </select>
                    @error('service_type_id')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Bio (Optional)</label>
                    <textarea name="bio" rows="3" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white" placeholder="Brief description about the worker...">{{ old('bio') }}</textarea>
                    @error('bio')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                </div>

                <div class="pt-2">
                    <button class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-md">Create</button>
                    <a href="{{ route('admin.workers.index') }}" class="ml-2 text-gray-700 dark:text-gray-300 hover:underline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
