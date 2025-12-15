@extends('layouts.app')

@section('styles')
<style>
.search-container {
    position: relative;
}
.search-results {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #e5e7eb;
    border-top: none;
    border-radius: 0 0 0.375rem 0.375rem;
    max-height: 300px;
    overflow-y: auto;
    z-index: 50;
    display: none;
}
.search-result-item {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid #f3f4f6;
    cursor: pointer;
    transition: background-color 0.2s;
}
.search-result-item:hover {
    background-color: #f9fafb;
}
.search-result-item:last-child {
    border-bottom: none;
}
.search-highlight {
    background-color: #fef3c7;
    font-weight: 600;
}
</style>
@endsection

@section('content')
<div class="py-8">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white mb-6">Track Your Appointment</h1>
            
            <!-- Enhanced Search Form -->
            <div class="mb-8">
                <form method="GET" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Search by Tracking Code</label>
                            <div class="relative">
                                <input type="text" 
                                       name="code" 
                                       value="{{ $code ?? '' }}" 
                                       placeholder="Enter tracking code..." 
                                       class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                       id="trackingSearch"
                                       autocomplete="off">
                                <div class="search-results absolute top-full left-0 right-0 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-md mt-1 max-h-60 overflow-y-auto z-50" 
                                     id="trackingSearchResults" style="display: none;"></div>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Search by Phone Number</label>
                            <input type="text" 
                                   name="phone" 
                                   value="{{ request('phone') ?? '' }}" 
                                   placeholder="Enter your phone number..." 
                                   class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Search by Email</label>
                            <input type="email" 
                                   name="email" 
                                   value="{{ request('email') ?? '' }}" 
                                   placeholder="Enter your email..." 
                                   class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        </div>
                        
                        <div class="flex items-end">
                            <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md mr-2">
                                Search
                            </button>
                            <a href="{{ route('booking.track') }}" class="px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-md">
                                Clear
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Search Results -->
            @if($appointment)
                <div class="bg-green-50 dark:bg-green-900 border border-green-200 dark:border-green-700 rounded-lg p-6">
                    <h2 class="text-lg font-semibold text-green-800 dark:text-green-200 mb-4">Appointment Found!</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-3">
                            <div>
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Service:</span>
                                <span class="ml-2 text-gray-900 dark:text-gray-100 font-medium">{{ $appointment->serviceType->name }}</span>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Status:</span>
                                <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($appointment->status === 'Pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                    @elseif($appointment->status === 'Assigned') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                    @elseif($appointment->status === 'In Progress') bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200
                                    @elseif($appointment->status === 'Completed') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                    @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 @endif">
                                    {{ $appointment->status }}
                                </span>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Scheduled Date:</span>
                                <span class="ml-2 text-gray-900 dark:text-gray-100">{{ $appointment->preferred_datetime->format('M j, Y g:i A') }}</span>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Customer:</span>
                                <span class="ml-2 text-gray-900 dark:text-gray-100">{{ $appointment->contact_name }}</span>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Phone:</span>
                                <span class="ml-2 text-gray-900 dark:text-gray-100">{{ $appointment->contact_phone }}</span>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Technician:</span>
                                <span class="ml-2 text-gray-900 dark:text-gray-100">{{ optional($appointment->technician)->name ?? 'Not assigned yet' }}</span>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Location:</span>
                                <span class="ml-2 text-gray-900 dark:text-gray-100">{{ $appointment->address_line }}, {{ $appointment->city }}, {{ $appointment->country }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-green-200 dark:border-green-700">
                        <div class="flex items-center">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Tracking Code:</span>
                            <span class="ml-2 font-mono text-sm bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded text-gray-900 dark:text-gray-100">{{ $appointment->tracking_code }}</span>
                        </div>
                    </div>
                </div>
            @elseif(request('code') || request('phone') || request('email'))
                <div class="bg-red-50 dark:bg-red-900 border border-red-200 dark:border-red-700 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-red-800 dark:text-red-200 mb-2">No Appointment Found</h3>
                    <p class="text-red-700 dark:text-red-300">
                        We couldn't find any appointment matching your search criteria. Please check your information and try again.
                    </p>
                </div>
            @else
                <div class="text-center py-8">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Search for your appointment</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Enter your tracking code, phone number, or email to find your appointment details.
                    </p>
                </div>
            @endif

            <!-- Quick Actions -->
            <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('booking.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                        Book New Appointment
                    </a>
                    <a href="/" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-md hover:bg-gray-700">
                        Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('trackingSearch');
    const searchResults = document.getElementById('trackingSearchResults');
    let searchTimeout;

    function highlightSearchTerm(text, searchTerm) {
        if (!searchTerm) return text;
        const regex = new RegExp(`(${searchTerm})`, 'gi');
        return text.replace(regex, '<span class="search-highlight">$1</span>');
    }

    function showSearchResults(results) {
        if (results.length === 0) {
            searchResults.innerHTML = '<div class="search-result-item text-gray-500">No appointments found</div>';
        } else {
            searchResults.innerHTML = results.map(result => `
                <div class="search-result-item p-3 border-b border-gray-200 last:border-b-0" onclick="selectTrackingCode('${result.subtitle.replace('Tracking: ', '')}')">
                    <div class="font-medium text-gray-900">${highlightSearchTerm(result.title, searchInput.value)}</div>
                    <div class="text-sm text-gray-600">${highlightSearchTerm(result.subtitle, searchInput.value)}</div>
                    <div class="text-xs text-gray-500">${highlightSearchTerm(result.description, searchInput.value)}</div>
                </div>
            `).join('');
        }
        searchResults.style.display = 'block';
    }

    function hideSearchResults() {
        setTimeout(() => {
            searchResults.style.display = 'none';
        }, 200);
    }

    function selectTrackingCode(code) {
        searchInput.value = code;
        searchResults.style.display = 'none';
        // Optionally auto-submit the form
        // searchInput.form.submit();
    }

    function performSearch(query) {
        if (query.length < 2) {
            searchResults.style.display = 'none';
            return;
        }

        fetch('{{ route("search.client") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                q: query
            })
        })
        .then(response => response.json())
        .then(data => {
            showSearchResults(data.results);
        })
        .catch(error => {
            console.error('Search error:', error);
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.trim();
            
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                performSearch(query);
            }, 300);
        });

        searchInput.addEventListener('blur', hideSearchResults);
        searchInput.addEventListener('focus', function() {
            if (this.value.trim().length >= 2) {
                performSearch(this.value.trim());
            }
        });

        // Handle Enter key
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.form.submit();
            }
        });
    }
});
</script>
@endsection
