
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
.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.875rem;
    font-weight: 500;
}
.status-pending {
    background-color: #fef3c7;
    color: #92400e;
}
.status-assigned {
    background-color: #dbeafe;
    color: #1e40af;
}
.status-in-progress {
    background-color: #fed7aa;
    color: #ea580c;
}
.status-completed {
    background-color: #d1fae5;
    color: #065f46;
}
.status-cancelled {
    background-color: #fee2e2;
    color: #991b1b;
}
</style>
@endsection

@section('content')
<div class="py-8">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h1 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Track Appointment</h1>
            
            <!-- Search Tabs -->
            <div class="mb-6">
                <nav class="flex space-x-8" aria-label="Tabs">
                    <button id="trackingCodeTab" class="search-tab active py-2 px-1 border-b-2 font-medium text-sm border-blue-500 text-blue-600" onclick="switchSearchTab('tracking')">
                        By Tracking Code
                    </button>
                    <button id="customerInfoTab" class="search-tab py-2 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700" onclick="switchSearchTab('customer')">
                        By Customer Info
                    </button>
                </nav>
            </div>

            <!-- Tracking Code Search -->
            <div id="trackingSearch" class="search-section">
                <form method="GET" class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tracking Code</label>
                    <div class="mt-1 flex gap-2">
                        <input type="text" 
                               name="code" 
                               value="{{ $code }}" 
                               placeholder="Enter your tracking code..."
                               class="flex-1 rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                        <button class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-md">Check</button>
                    </div>
                </form>
            </div>

            <!-- Customer Info Search -->
            <div id="customerSearch" class="search-section" style="display: none;">
                <form method="GET" class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Search by Customer Information</label>
                    <div class="space-y-4">
                        <div class="search-container relative">
                            <input type="text" 
                                   id="customerSearchInput"
                                   placeholder="Enter name, phone number, or email..."
                                   class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                   autocomplete="off">
                            <div class="search-results" id="customerSearchResults"></div>
                        </div>
                        <div class="text-sm text-gray-500">
                            Search by customer's name, phone number, or email address to find appointments.
                        </div>
                    </div>
                </form>
            </div>

            @if($appointment)
                <div class="mt-6 border-t pt-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Appointment Details</h2>
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Tracking Code:</span>
                            <span class="font-mono font-medium text-gray-900 dark:text-white">{{ $appointment->tracking_code }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Service:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $appointment->serviceType->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Status:</span>
                            <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $appointment->status)) }}">
                                {{ $appointment->status }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Preferred Date:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $appointment->preferred_datetime->format('F j, Y \a\t g:i A') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Customer:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $appointment->contact_name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Phone:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $appointment->contact_phone }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Location:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $appointment->city }}, {{ $appointment->country }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Technician:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ optional($appointment->technician)->name ?? 'Not assigned yet' }}</span>
                        </div>
                    </div>
                    
                    @if($appointment->status !== 'Completed' && $appointment->status !== 'Cancelled')
                        <div class="mt-4 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                            <p class="text-sm text-blue-800 dark:text-blue-200">
                                <strong>Note appointment is:</strong> Your currently <strong>{{ strtolower($appointment->status) }}</strong>. 
                                You'll receive updates as your service progresses.
                            </p>
                        </div>
                    @endif
                </div>
            @elseif($code)
                <div class="mt-6 border-t pt-6">
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No appointment found</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            We couldn't find any appointment with this tracking code.
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@section('scripts')
<script>
function switchSearchTab(tab) {
    const trackingTab = document.getElementById('trackingCodeTab');
    const customerTab = document.getElementById('customerInfoTab');
    const trackingSection = document.getElementById('trackingSearch');
    const customerSection = document.getElementById('customerSearch');
    
    if (tab === 'tracking') {
        trackingTab.classList.add('active', 'border-blue-500', 'text-blue-600');
        trackingTab.classList.remove('border-transparent', 'text-gray-500');
        customerTab.classList.remove('active', 'border-blue-500', 'text-blue-600');
        customerTab.classList.add('border-transparent', 'text-gray-500');
        trackingSection.style.display = 'block';
        customerSection.style.display = 'none';
    } else {
        customerTab.classList.add('active', 'border-blue-500', 'text-blue-600');
        customerTab.classList.remove('border-transparent', 'text-gray-500');
        trackingTab.classList.remove('active', 'border-blue-500', 'text-blue-600');
        trackingTab.classList.add('border-transparent', 'text-gray-500');
        customerSection.style.display = 'block';
        trackingSection.style.display = 'none';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const customerSearchInput = document.getElementById('customerSearchInput');
    const customerSearchResults = document.getElementById('customerSearchResults');
    let searchTimeout;

    function highlightSearchTerm(text, searchTerm) {
        if (!searchTerm) return text;
        const regex = new RegExp(`(${searchTerm})`, 'gi');
        return text.replace(regex, '<span class="search-highlight">$1</span>');
    }

    function showSearchResults(results) {
        if (results.length === 0) {
            customerSearchResults.innerHTML = '<div class="search-result-item text-gray-500">No appointments found</div>';
        } else {
            customerSearchResults.innerHTML = results.map(result => `
                <div class="search-result-item" onclick="window.location.href='${result.url}'">
                    <div class="font-medium text-gray-900">${highlightSearchTerm(result.title, customerSearchInput.value)}</div>
                    <div class="text-sm text-gray-600">${highlightSearchTerm(result.subtitle, customerSearchInput.value)}</div>
                    <div class="text-xs text-gray-500">${highlightSearchTerm(result.description, customerSearchInput.value)}</div>
                </div>
            `).join('');
        }
        customerSearchResults.style.display = 'block';
    }

    function hideSearchResults() {
        setTimeout(() => {
            customerSearchResults.style.display = 'none';
        }, 200);
    }

    function performSearch(query) {
        if (query.length < 2) {
            customerSearchResults.style.display = 'none';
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

    if (customerSearchInput) {
        customerSearchInput.addEventListener('input', function() {
            const query = this.value.trim();
            
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                performSearch(query);
            }, 300);
        });

        customerSearchInput.addEventListener('blur', hideSearchResults);
        customerSearchInput.addEventListener('focus', function() {
            if (this.value.trim().length >= 2) {
                performSearch(this.value.trim());
            }
        });
    }
});
</script>
@endsection
