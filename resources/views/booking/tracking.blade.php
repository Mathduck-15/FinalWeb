@extends('layouts.app')

@section('title', 'Track Your Appointment')

@section('styles')
    <style>
        .status-timeline {
            position: relative;
            padding-left: 2rem;
        }
        
        .status-timeline::before {
            content: '';
            position: absolute;
            left: 0.75rem;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e5e7eb;
        }
        
        .status-item {
            position: relative;
            margin-bottom: 2rem;
        }
        
        .status-item::before {
            content: '';
            position: absolute;
            left: -2rem;
            top: 0.5rem;
            width: 1rem;
            height: 1rem;
            border-radius: 50%;
            background: #e5e7eb;
            border: 3px solid white;
        }
        
        .status-item.completed::before {
            background: #10b981;
        }
        
        .status-item.current::before {
            background: #3b82f6;
            animation: pulse 2s infinite;
        }
        
        .status-item.pending::before {
            background: #f59e0b;
        }
        
        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.7);
            }
            50% {
                box-shadow: 0 0 0 10px rgba(59, 130, 246, 0);
            }
        }
        
        .progress-bar {
            height: 8px;
            background: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #3b82f6, #10b981);
            transition: width 0.5s ease;
        }
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        
        .status-assigned {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .status-in-progress {
            background: #fed7aa;
            color: #9a3412;
        }
        
        .status-completed {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
@endsection

@section('content')
<div class="py-8">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="text-center">
                <h1 class="text-4xl font-bold gradient-text mb-4 text-white">
                    <i class="fas fa-search-location mr-3 text-white pt-6"></i>Track Your Appointments
                </h1>
                <p class="text-gray-600 dark:text-gray-400 text-lg">Enter your tracking code to see real-time updates on your service appointment</p>
            </div>
        </div>

        <!-- Search Form -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-2xl mb-8">
            <div class="p-6">
                <form method="GET" class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1">
                        <label for="tracking_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-barcode mr-2"></i>Tracking Code
                        </label>
                        <input 
                            type="text" 
                            name="tracking_code" 
                            id="tracking_code" 
                            value="{{ $trackingCode ?? '' }}"
                            placeholder="Enter your appointment tracking code (e.g., APP-2024-001)"
                            class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                            required
                        />
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl hover:from-blue-700 hover:to-purple-700 transition-all transform hover:scale-105 font-medium shadow-lg">
                            <i class="fas fa-search mr-2"></i>Track Appointment
                        </button>
                    </div>
                </form>
                
                @if(session('error'))
                    <div class="mt-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 mr-2"></i>
                            <span class="text-red-800 dark:text-red-200">{{ session('error') }}</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        @if($appointment)
            <!-- Appointment Found -->
            <div class="space-y-6">
                <!-- Progress Overview -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-2xl">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                                <i class="fas fa-clipboard-list text-blue-600 mr-3"></i>
                                Appointment Details
                            </h2>
                            <div class="status-badge status-{{ strtolower(str_replace(' ', '-', $appointment->status)) }}">
                                {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                            </div>
                        </div>
                        
                        <!-- Progress Bar -->
                        <div class="mb-6">
                            <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400 mb-2">
                                <span>Progress</span>
                                <span>{{ $progressPercentage ?? 0 }}% Complete</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $progressPercentage ?? 0 }}%"></div>
                            </div>
                        </div>

                        <!-- Appointment Info Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                                    <span class="text-gray-600 dark:text-gray-400">Tracking Code</span>
                                    <span class="font-mono text-lg font-bold text-gray-900 dark:text-white">{{ $appointment->tracking_code }}</span>
                                </div>
                                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                                    <span class="text-gray-600 dark:text-gray-400">Service Type</span>
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ $appointment->serviceType->name ?? 'N/A' }}</span>
                                </div>
                                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                                    <span class="text-gray-600 dark:text-gray-400">Preferred Date & Time</span>
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ $appointment->preferred_datetime->format('M j, Y g:i A') }}</span>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                                    <span class="text-gray-600 dark:text-gray-400">Customer Name</span>
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ $appointment->contact_name }}</span>
                                </div>
                                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                                    <span class="text-gray-600 dark:text-gray-400">Phone</span>
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ $appointment->contact_phone }}</span>
                                </div>
                                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                                    <span class="text-gray-600 dark:text-gray-400">Technician</span>
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ optional($appointment->technician)->name ?? 'Not assigned yet' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Service Address -->
                @if($appointment->address || $appointment->city)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-2xl card-hover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                            <i class="fas fa-map-marker-alt text-green-600 mr-3"></i>
                            Service Location
                        </h3>
                        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl p-4">
                            <p class="text-green-800 dark:text-green-200">
                                <i class="fas fa-home mr-2"></i>
                                {{ $appointment->address_line ?? 'Address not provided' }}
                                @if($appointment->city)
                                    , {{ $appointment->city }}
                                @endif
                                @if($appointment->country)
                                    , {{ $appointment->country }}
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Technician Information -->
                @if($appointment->technician)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-2xl card-hover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                            <i class="fas fa-user-tie text-blue-600 mr-3"></i>
                            Assigned Technician
                        </h3>
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-2xl text-blue-600 dark:text-blue-400"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $appointment->technician->name }}</h4>
                                <p class="text-gray-600 dark:text-gray-400">{{ $appointment->technician->email }}</p>
                                @if($appointment->technician->phone)
                                    <p class="text-gray-600 dark:text-gray-400">{{ $appointment->technician->phone }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Status Timeline -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-2xl">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                            <i class="fas fa-history text-purple-600 mr-3"></i>
                            Appointment Timeline
                        </h3>
                        <div class="status-timeline">
                            @foreach($statusHistory as $index => $status)
                            <div class="status-item {{ $status['class'] }}">
                                <div class="flex items-center space-x-4">
                                    <div class="flex-1">
                                        <h4 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $status['title'] }}</h4>
                                        <p class="text-gray-600 dark:text-gray-400">{{ $status['description'] }}</p>
                                        @if(isset($status['timestamp']))
                                            <p class="text-sm text-gray-500 dark:text-gray-500 mt-1">
                                                <i class="fas fa-clock mr-1"></i>
                                                {{ $status['timestamp']->format('M j, Y g:i A') }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Special Instructions -->
                @if($appointment->special_instructions)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-2xl card-hover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                            <i class="fas fa-sticky-note text-yellow-600 mr-3"></i>
                            Special Instructions
                        </h3>
                        <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-xl p-4">
                            <p class="text-yellow-800 dark:text-yellow-200">{{ $appointment->special_instructions }}</p>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('booking.create') }}" class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white text-center rounded-xl hover:from-blue-700 hover:to-purple-700 transition-all font-medium shadow-lg">
                        <i class="fas fa-plus mr-2"></i>Book Another Appointment
                    </a>
                    <button onclick="window.print()" class="flex-1 px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white rounded-xl transition-all font-medium">
                        <i class="fas fa-print mr-2"></i>Print Details
                    </button>
                </div>
            </div>
        @elseif($trackingCode)
            <!-- No Appointment Found -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-2xl">
                <div class="p-12 text-center">
                    <div class="w-24 h-24 bg-red-100 dark:bg-red-900/20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-exclamation-triangle text-3xl text-red-600 dark:text-red-400"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Appointment Not Found</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-6">We couldn't find any appointment with the tracking code "{{ $trackingCode }}".</p>
                    <div class="space-y-2 text-sm text-gray-500 dark:text-gray-400">
                        <p><i class="fas fa-info-circle mr-2"></i>Please double-check your tracking code</p>
                        <p><i class="fas fa-info-circle mr-2"></i>Tracking codes are case-sensitive</p>
                        <p><i class="fas fa-info-circle mr-2"></i>Make sure you enter the complete code</p>
                    </div>
                    <a href="{{ route('booking.create') }}" class="inline-block mt-6 px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl hover:from-blue-700 hover:to-purple-700 transition-all font-medium shadow-lg">
                        <i class="fas fa-plus mr-2"></i>Book a New Appointment
                    </a>
                </div>
            </div>
        @else
            <!-- Initial State -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-2xl">
                <div class="p-12 text-center">
                    <div class="w-24 h-24 bg-blue-100 dark:bg-blue-900/20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-search text-3xl text-blue-600 dark:text-blue-400"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Track Your Appointment</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-6">Enter your appointment tracking code above to see real-time updates on your service.</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                        <div class="text-center">
                            <div class="w-12 h-12 bg-green-100 dark:bg-green-900/20 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-check-circle text-green-600 dark:text-green-400"></i>
                            </div>
                            <h4 class="font-semibold text-gray-900 dark:text-white">Real-time Updates</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Get live status updates</p>
                        </div>
                        <div class="text-center">
                            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/20 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-user-tie text-blue-600 dark:text-blue-400"></i>
                            </div>
                            <h4 class="font-semibold text-gray-900 dark:text-white">Technician Info</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">See assigned technician details</p>
                        </div>
                        <div class="text-center">
                            <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/20 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-history text-purple-600 dark:text-purple-400"></i>
                            </div>
                            <h4 class="font-semibold text-gray-900 dark:text-white">Timeline View</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Track progress timeline</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
