
@extends('layouts.app')

@section('content')
<!-- Enhanced Breadcrumb Navigation -->
<div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-900 dark:to-gray-800 py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center space-x-2 text-sm" aria-label="Breadcrumb">
            <a href="{{ route('dashboard') }}" class="flex items-center text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400 transition-colors duration-200">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                Home
            </a>
            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="text-gray-900 dark:text-white font-medium">Appointment</span>
        </nav>
    </div>
</div>

<!-- Main Content with Enhanced Layout -->
<div class="bg-gradient-to-br from-gray-50 to-blue-50 dark:from-gray-900 dark:to-gray-800 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Service Hero Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl overflow-hidden mb-8">
            <div class="lg:grid lg:grid-cols-2 lg:gap-0">
                <!-- Enhanced Image Section -->
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-indigo-700 opacity-10"></div>
                    @if (isset($service) && $service === 'Electrician')
                    <div class="relative w-full h-64 lg:h-full">
                        <img class="w-full h-64 lg:h-full object-cover relative z-10" 
                            src="{{ asset('WorkImg/electrician.jpg') }}" 
                            alt="{{ $service }} illustration" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent z-20"></div>
                    </div>
                    @elseif (isset($service) && $service === 'Plumber')
                    <div class="relative w-full h-64 lg:h-full">
                        <img class="w-full h-64 lg:h-full object-cover relative z-10" 
                            src="{{ asset('WorkImg/plumbing.jpg') }}" 
                            alt="{{ $service }} illustration" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent z-20"></div>
                    </div>
                    @elseif (isset($service) && $service === 'Technician')
                    <div class="relative w-full h-64 lg:h-full">
                        <img class="w-full h-64 lg:h-full object-cover relative z-10" 
                            src="{{ asset('WorkImg/technician.jpg') }}" 
                            alt="{{ $service }} illustration" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent z-20"></div>
                    </div>
                    @endif
                    <!-- Floating Badge -->
                    <div class="absolute top-4 left-4 z-30">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Professional Service
                        </span>
                    </div>
                </div>

                <!-- Enhanced Content Section -->
                <div class="p-8 lg:p-12">
                    <div class="mb-6">
                        <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                            @if(isset($service))
                                <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                                    {{ $service }}
                                </span>
                            @else
                                <span class="text-gray-500">No service selected</span>
                            @endif
                        </h1>
                        
                        <!-- Enhanced Price Display -->
                        <div class="flex items-baseline space-x-3 mb-6">
                            <span class="text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white">
                                $19.00
                            </span>
                            <span class="text-lg text-gray-500 dark:text-gray-400">
                                / service
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                Fixed Price
                            </span>
                        </div>

                        <!-- Enhanced Rating Section -->
                        <div class="flex items-center space-x-4 mb-6">
                            <div class="flex items-center space-x-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="text-sm font-medium text-gray-900 dark:text-white">5.0</span>
                                <span class="text-sm text-gray-500 dark:text-gray-400">(345 reviews)</span>
                            </div>
                        </div>
                    </div>

                    <!-- Enhanced CTA Button   route('booking.create')  -->
                    <div class="mb-8">
                        
                        <form action="{{ route('booking.create') }}" method="POST" 
                           class="inline-flex items-center justify-center w-full lg:w-auto px-8 py-4 text-base font-medium text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-800">
                           @csrf
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <input type="hidden" name="service" value="{{ $service }}">
                            <button>Book Appointment</button>
                            
                        </form>
                    </div>

                    <!-- Enhanced Service Features -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex items-center space-x-3 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">Licensed & Insured</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Certified professionals</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-3 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">24/7 Available</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Round the clock service</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-3 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">Fair Pricing</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Transparent rates</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-3 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">Satisfaction Guaranteed</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">100% quality assurance</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enhanced Description Section -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Service Description
            </h2>
            
            <div class="prose dark:prose-invert max-w-none">
                <p class="text-gray-600 dark:text-gray-300 text-lg leading-relaxed mb-6">
                    @if ($service === 'Electrician')
                        Skilled electrician offering professional electrical services for homes and small businesses. With strong technical knowledge and hands-on experience, I provide safe, efficient, and dependable solutions for all your electrical needs.
                    @elseif ($service === 'Plumber')
                        Professional plumbing services for homes and small businesses, providing quick and effective solutions to keep your water systems running smoothly. Whether it's a simple repair or a more complex job, you can count on quality work and dependable service.
                    @elseif ($service === 'Technician')
                        Experienced technician offering professional services to keep your devices, equipment, and systems running efficiently. I provide practical solutions with attention to detail and a focus on quality and reliability.
                    @else
                        Explore our wide range of services to find the perfect solution for your requirements.
                    @endif
                </p>
                
                <p class="text-gray-600 dark:text-gray-300 text-lg leading-relaxed">
                    @if ($service === 'Electrician')
                        Our electricians are certified and equipped with the latest tools to handle any electrical issue efficiently.
                    @elseif ($service === 'Plumber')
                        Our plumbers are experienced in handling everything from minor leaks to major plumbing installations.
                    @elseif ($service === 'Technician')
                        If you need a dependable technician for repairs, installations, or maintenance, I'm ready to help. Reach out today to schedule your service.
                    @else
                        Explore our wide range of services to find the perfect solution for your requirements.
                    @endif
                </p>
            </div>
        </div>

        <!-- Trust Indicators Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition-shadow duration-300">
                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Quality Guaranteed</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">All our services come with a satisfaction guarantee and warranty coverage.</p>
            </div>
            
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition-shadow duration-300">
                <div class="w-12 h-12 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Fast Response</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">Quick response times and efficient service delivery to meet your needs promptly.</p>
            </div>
            
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition-shadow duration-300">
                <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Expert Team</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">Our certified professionals have years of experience and ongoing training.</p>
            </div>
        </div>
    </div>
</div>

<!-- Custom Styles for Enhanced Animations -->
<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fade-in-up {
        animation: fadeInUp 0.6s ease-out;
    }
    
    .hover-lift {
        transition: transform 0.2s ease-in-out;
    }
    
    .hover-lift:hover {
        transform: translateY(-2px);
    }
</style>
@endsection
