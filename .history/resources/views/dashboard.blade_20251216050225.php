

@extends('layouts.app')

@section('header')
    <div class="relative overflow-hidden bg-gradient-primary pt-4">
        <div class="absolute inset-0 bg-gradient-to-br from-white/10 to-transparent"></div>
        <div class="relative max-w-7xl mx-auto px-4 py-16 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl font-bold tracking-tight text-white sm:text-6xl">
                    Find Your Perfect 
                    <span class="bg-gradient-to-r from-accent-300 to-accent-500 bg-clip-text text-transparent">
                        Service Professional
                    </span>
                </h1>
                <p class="mx-auto mt-6 max-w-2xl text-lg leading-8 text-white/90">
                    Connect with verified professionals for all your home service needs. Quick, reliable, and affordable solutions at your doorstep.
                </p>
                <div class="mt-10 flex items-center justify-center gap-x-6">
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center space-x-2 text-white">
                            <svg class="h-6 w-6 text-success-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-sm font-medium">Verified Professionals</span>
                        </div>
                        <div class="flex items-center space-x-2 text-white">
                            <svg class="h-6 w-6 text-success-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-sm font-medium">24/7 Support</span>
                        </div>
                        <div class="flex items-center space-x-2 text-white">
                            <svg class="h-6 w-6 text-success-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-sm font-medium">Quality Guaranteed</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-white dark:from-gray-900"></div>
    </div>
@endsection


@section('content')
    <!-- Services Section -->
    <section class="pb-10 py-16 bg-gradient-to-b from-gray-50 via-white to-gray-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-4xl">
                    Choose Your Service
                </h2>
                <p class="mt-4 text-lg text-gray-600 dark:text-gray-300">
                    Professional services delivered right to your doorstep
                </p>
                <div class="mt-8 flex justify-center">
                    <div class="flex space-x-2">
                        <div class="h-2 w-8 bg-primary-500 rounded-full animate-pulse"></div>
                        <div class="h-2 w-6 bg-secondary-500 rounded-full animate-pulse" style="animation-delay: 0.2s;"></div>
                        <div class="h-2 w-8 bg-accent-500 rounded-full animate-pulse" style="animation-delay: 0.4s;"></div>
                    </div>
                </div>
            </div>
            

            <!-- Services Grid -->
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                <!-- Electrician Service -->
                <div class="group relative overflow-hidden rounded-2xl bg-white dark:bg-gray-800 shadow-light-lg transition-all duration-300 hover:shadow-light-lg hover:-translate-y-2 border border-gray-100 dark:border-gray-700">
                    <div class="absolute inset-0 bg-gradient-electrician opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                    
                    <div class="relative p-8">
                        <!-- Service Icon -->
                        <div class="flex items-center justify-center w-16 h-16 mb-6 bg-gradient-electrician rounded-2xl group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        
                        <!-- Service Content -->
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-electrician-dark transition-colors">
                            Electrician Services
                        </h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-6 leading-relaxed">
                            Professional electrical repairs, installations, and maintenance. Licensed electricians ready to handle any electrical issue safely and efficiently.
                        </p>
                        
                        <!-- Features List -->
                        <ul class="space-y-2 mb-8">
                            <li class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                <svg class="w-4 h-4 text-success-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Electrical repairs & installations
                            </li>
                            <li class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                <svg class="w-4 h-4 text-success-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Safety inspections & testing
                            </li>
                            <li class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                <svg class="w-4 h-4 text-success-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                24/7 emergency services
                            </li>
                        </ul>
                        
                        <!-- Price & Action -->
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-3xl font-bold text-gray-900 dark:text-white">$19</span>
                                <span class="text-sm text-gray-500 dark:text-gray-400">starting from</span>
                            </div>
                            <form action="{{ route('dashboard.appointment') }}" method="POST">
                                @csrf
                                <input type="hidden" name="service" value="Electrician">
                                <button class="px-6 py-3 bg-gradient-electrician text-white font-semibold rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-200 shadow-md hover:shadow-xl">
                                    Book Now
                                </button>
                            </form>
                        </div>
                    </div>
                </div>


                <!-- Plumber Service -->
                <div class="group relative overflow-hidden rounded-2xl bg-white dark:bg-gray-800 shadow-light-lg transition-all duration-300 hover:shadow-light-lg hover:-translate-y-2 border border-gray-100 dark:border-gray-700">
                    <div class="absolute inset-0 bg-gradient-plumber opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                    
                    <div class="relative p-8">
                        <!-- Service Icon -->
                        <div class="flex items-center justify-center w-16 h-16 mb-6 bg-gradient-plumber rounded-2xl group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                            </svg>
                        </div>
                        
                        <!-- Service Content -->
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-plumber-dark transition-colors">
                            Plumbing Services
                        </h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-6 leading-relaxed">
                            Expert plumbing solutions for leaks, clogs, installations, and repairs. Licensed plumbers available for residential and commercial needs.
                        </p>
                        
                        <!-- Features List -->
                        <ul class="space-y-2 mb-8">
                            <li class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                <svg class="w-4 h-4 text-success-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Leak detection & repair
                            </li>
                            <li class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                <svg class="w-4 h-4 text-success-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Drain cleaning & unclogging
                            </li>
                            <li class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                <svg class="w-4 h-4 text-success-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Fixture installations
                            </li>
                        </ul>
                        
                        <!-- Price & Action -->
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-3xl font-bold text-gray-900 dark:text-white">$19</span>
                                <span class="text-sm text-gray-500 dark:text-gray-400">starting from</span>
                            </div>
                            <form action="{{ route('dashboard.appointment') }}" method="POST">
                                @csrf
                                <input type="hidden" name="service" value="Plumber">
                                <button class="px-6 py-3 bg-gradient-plumber text-white font-semibold rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-200 shadow-md hover:shadow-xl">
                                    Book Now
                                </button>
                            </form>
                        </div>
                    </div>
                </div>


                <!-- Technician Service -->
                <div class="group relative overflow-hidden rounded-2xl bg-white dark:bg-gray-800 shadow-light-lg transition-all duration-300 hover:shadow-light-lg hover:-translate-y-2 border border-gray-100 dark:border-gray-700 md:col-span-2 lg:col-span-1">
                    <div class="absolute inset-0 bg-gradient-technician opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                    
                    <div class="relative p-8">
                        <!-- Service Icon -->
                        <div class="flex items-center justify-center w-16 h-16 mb-6 bg-gradient-technician rounded-2xl group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        
                        <!-- Service Content -->
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-technician-dark transition-colors">
                            General Technician
                        </h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-6 leading-relaxed">
                            Skilled technicians for appliance repair, HVAC maintenance, and general home repairs. Versatile professionals ready to handle various technical issues.
                        </p>
                        
                        <!-- Features List -->
                        <ul class="space-y-2 mb-8">
                            <li class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                <svg class="w-4 h-4 text-success-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Appliance repair & maintenance
                            </li>
                            <li class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                <svg class="w-4 h-4 text-success-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                HVAC systems & maintenance
                            </li>
                            <li class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                <svg class="w-4 h-4 text-success-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                General home repairs
                            </li>
                        </ul>
                        
                        <!-- Price & Action -->
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-3xl font-bold text-gray-900 dark:text-white">$19</span>
                                <span class="text-sm text-gray-500 dark:text-gray-400">starting from</span>
                            </div>
                            <form action="{{ route('dashboard.appointment') }}" method="POST">
                                @csrf
                                <input type="hidden" name="service" value="Technician">
                                <button class="px-6 py-3 bg-gradient-technician text-white font-semibold rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-200 shadow-md hover:shadow-xl">
                                    Book Now
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <footer class="p-4 bg-gradient-to-b from-gray-50 to-white dark:from-gray-900 dark:to-gray-800 border-t border-gray-200 dark:border-gray-700">
        <div class="mx-auto max-w-screen-xl text-center">
            <a href="#" class="flex justify-center items-center text-2xl font-semibold text-gray-900 dark:text-white mb-4">
                <div class="w-10 h-10 bg-gradient-primary rounded-xl flex items-center justify-center mr-3">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                    </svg>
                </div>
                HandyHelper    
            </a>
            <p class="my-6 text-gray-600 dark:text-gray-300">Best website to hire contractors with professional service providers.</p>
            <ul class="flex flex-wrap justify-center items-center mb-6 text-gray-700 dark:text-gray-200">
                <li>
                    <a href="#" class="mr-4 hover:underline md:mr-6 text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300">About</a>
                </li>
                <li>
                    <a href="#" class="mr-4 hover:underline md:mr-6 text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300">Premium</a>
                </li>
                <li>
                    <a href="#" class="mr-4 hover:underline md:mr-6 text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300">Campaigns</a>
                </li>
                <li>
                    <a href="#" class="mr-4 hover:underline md:mr-6 text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300">Blog</a>
                </li>
                <li>
                    <a href="#" class="mr-4 hover:underline md:mr-6 text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300">Affiliate Program</a>
                </li>
                <li>
                    <a href="#" class="mr-4 hover:underline md:mr-6 text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300">FAQs</a>
                </li>
                <li>
                    <a href="#" class="mr-4 hover:underline md:mr-6 text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300">Contact</a>
                </li>
            </ul>
        
            <span class="text-sm text-gray-500 dark:text-gray-400 sm:text-center">© 2025 <a href="#" class="hover:underline text-primary-600 dark:text-primary-400">HandyHelper™</a>. All Rights Reserved.</span>
        </div>
    </footer>
@endsection
