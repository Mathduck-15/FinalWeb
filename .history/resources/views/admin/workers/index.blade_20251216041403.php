
@extends('layouts.admin_app')

@section('styles')
<style>
.search-container {
    position: relative;
}
.search-results {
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










<div class="p-4 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800">



    <div class="max-w-5xl ml-auto">
        

        @if(session('status'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
        @endif

        <!-- Search and Filter Section -->
        <div class="mb-6 bg-white dark:bg-gray-800 rounded-lg shadow p-4 mt-6">
            <form method="GET" class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1">
                    <div class="search-container relative">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search Workers</label>
                        <input type="text" 
                               name="search" 
                               value="{{ $query ?? '' }}" 
                               placeholder="Search by name, email, or occupation..." 
                               class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white search-input"
                               id="workerSearch"
                               autocomplete="off">
                        <div class="search-results" id="workerSearchResults"></div>
                    </div>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md whitespace-nowrap">
                        Search
                    </button>
                    @if($query ?? false)
                        <a href="{{ route('admin.workers.index') }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-md whitespace-nowrap">
                            Clear
                        </a>
                    @endif
                </div>
            </form>
        </div>
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Workerss</h1>
            <a href="{{ route('admin.workers.create') }}" class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-md">Add Worker</a>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Occupation</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($workers as $w)
                        <tr>
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100">{{ $w->id }}</td>
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100">{{ $w->name }}</td>
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100">{{ $w->email }}</td>
                            <td class="px-4 py-3">
                                @if($w->workerProfile && $w->workerProfile->serviceType)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                        {{ $w->workerProfile->serviceType->name }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                                        No Occupation
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($w->workerProfile)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $w->workerProfile->status === 'active' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' }}">
                                        {{ ucfirst($w->workerProfile->status) }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                                        No Profile
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end space-x-2 mt-28">
                                    @if($w->workerProfile)
                                        <a href="{{ route('admin.workers.edit', $w->id) }}" class="px-3 py-1.5 rounded bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium whitespace-nowrap">Edit</a>
                                    @endif
                                    <form class="inline-flex" method="POST" action="{{ route('admin.workers.destroy', $w->id) }}" onsubmit="return confirm('Delete this worker?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-3 py-1.5 rounded bg-red-600 hover:bg-red-700 text-white text-sm font-medium whitespace-nowrap">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">No workers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $workers->links() }}</div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('workerSearch');
    const searchResults = document.getElementById('workerSearchResults');
    let searchTimeout;

    function highlightSearchTerm(text, searchTerm) {
        if (!searchTerm) return text;
        const regex = new RegExp(`(${searchTerm})`, 'gi');
        return text.replace(regex, '<span class="search-highlight">$1</span>');
    }

    function showSearchResults(results) {
        if (results.length === 0) {
            searchResults.innerHTML = '<div class="search-result-item text-gray-500">No workers found</div>';
        } else {
            searchResults.innerHTML = results.map(result => `
                <div class="search-result-item" onclick="window.location.href='${result.url}'">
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

    function performSearch(query) {
        if (query.length < 2) {
            searchResults.style.display = 'none';
            return;
        }

        fetch('{{ route("search.admin") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                q: query,
                type: 'workers',
                search_type: 'workers'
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
