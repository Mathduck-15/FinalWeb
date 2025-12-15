/**
 * Global Search Functionality for Admin, Worker, and Client interfaces
 * Provides real-time search with autocomplete and highlighting
 */

class GlobalSearch {
    constructor() {
        this.searchTimeout = null;
        this.currentResults = [];
        this.searchContext = this.detectSearchContext();
        this.init();
    }

    /**
     * Detect the current search context based on page location
     */
    detectSearchContext() {
        const path = window.location.pathname;

        if (path.includes("/admin/workers")) {
            return "admin-workers";
        } else if (path.includes("/admin/appointments")) {
            return "admin-appointments";
        } else if (path.includes("/worker") || path.includes("/technician")) {
            return "worker-jobs";
        } else if (path.includes("/booking/track")) {
            return "client-tracking";
        }

        return "global";
    }

    /**
     * Initialize search functionality
     */
    init() {
        this.bindSearchInputs();
        this.bindSearchSuggestions();
        this.setupKeyboardNavigation();
    }

    /**
     * Bind search input fields
     */
    bindSearchInputs() {
        const searchInputs = document.querySelectorAll(
            'input[id*="Search"], input[name="search"]'
        );

        searchInputs.forEach((input) => {
            if (input.id === "workerSearch") {
                this.setupWorkerSearch(input);
            } else if (input.id === "appointmentSearch") {
                this.setupAppointmentSearch(input);
            } else if (input.id === "workerJobSearch") {
                this.setupWorkerJobSearch(input);
            } else {
                this.setupGenericSearch(input);
            }
        });
    }

    /**
     * Setup worker search (admin interface)
     */
    setupWorkerSearch(input) {
        const resultsContainer = document.getElementById("workerSearchResults");
        if (!resultsContainer) return;

        input.addEventListener("input", (e) => {
            const query = e.target.value.trim();
            clearTimeout(this.searchTimeout);

            this.searchTimeout = setTimeout(() => {
                if (query.length >= 2) {
                    this.performSearch(query, "workers", resultsContainer);
                } else {
                    this.hideResults(resultsContainer);
                }
            }, 300);
        });

        input.addEventListener("focus", (e) => {
            const query = e.target.value.trim();
            if (query.length >= 2) {
                this.performSearch(query, "workers", resultsContainer);
            }
        });

        input.addEventListener("blur", () => {
            setTimeout(() => this.hideResults(resultsContainer), 200);
        });

        input.addEventListener("keypress", (e) => {
            if (e.key === "Enter") {
                e.preventDefault();
                const form = input.closest("form");
                if (form) form.submit();
            }
        });
    }

    /**
     * Setup appointment search (admin interface)
     */
    setupAppointmentSearch(input) {
        const resultsContainer = document.getElementById(
            "appointmentSearchResults"
        );
        if (!resultsContainer) return;

        input.addEventListener("input", (e) => {
            const query = e.target.value.trim();
            clearTimeout(this.searchTimeout);

            this.searchTimeout = setTimeout(() => {
                if (query.length >= 2) {
                    this.performSearch(query, "appointments", resultsContainer);
                } else {
                    this.hideResults(resultsContainer);
                }
            }, 300);
        });

        input.addEventListener("focus", (e) => {
            const query = e.target.value.trim();
            if (query.length >= 2) {
                this.performSearch(query, "appointments", resultsContainer);
            }
        });

        input.addEventListener("blur", () => {
            setTimeout(() => this.hideResults(resultsContainer), 200);
        });

        input.addEventListener("keypress", (e) => {
            if (e.key === "Enter") {
                e.preventDefault();
                const form = input.closest("form");
                if (form) form.submit();
            }
        });
    }

    /**
     * Setup worker job search (worker interface)
     */
    setupWorkerJobSearch(input) {
        const resultsContainer = document.getElementById(
            "workerJobSearchResults"
        );
        if (!resultsContainer) return;

        input.addEventListener("input", (e) => {
            const query = e.target.value.trim();
            clearTimeout(this.searchTimeout);

            this.searchTimeout = setTimeout(() => {
                if (query.length >= 2) {
                    this.performWorkerSearch(query, resultsContainer);
                } else {
                    this.hideResults(resultsContainer);
                }
            }, 300);
        });

        input.addEventListener("blur", () => {
            setTimeout(() => this.hideResults(resultsContainer), 200);
        });

        input.addEventListener("keypress", (e) => {
            if (e.key === "Enter") {
                e.preventDefault();
                const query = input.value.trim();
                if (query.length >= 2) {
                    const jobsUrl =
                        "/technician/jobs?search=" + encodeURIComponent(query);
                    window.location.href = jobsUrl;
                }
            }
        });
    }

    /**
     * Setup generic search for other interfaces
     */
    setupGenericSearch(input) {
        const query = input.value.trim();
        if (query.length >= 2) {
            this.getSuggestions(query, input.id.replace("Search", ""));
        }
    }

    /**
     * Bind search suggestions (autocomplete)
     */
    bindSearchSuggestions() {
        const suggestionInputs = document.querySelectorAll(
            'input[data-suggestions="true"]'
        );

        suggestionInputs.forEach((input) => {
            const context = input.dataset.context || this.searchContext;

            input.addEventListener("input", (e) => {
                const query = e.target.value.trim();
                if (query.length >= 2) {
                    this.getSuggestions(query, context, input);
                }
            });
        });
    }

    /**
     * Setup keyboard navigation for search results
     */
    setupKeyboardNavigation() {
        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape") {
                this.hideAllResults();
            }
        });
    }

    /**
     * Perform search via API
     */
    async performSearch(query, type, resultsContainer) {
        try {
            const response = await fetch("/search/admin", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        ?.getAttribute("content"),
                },
                body: JSON.stringify({
                    q: query,
                    type: type,
                    search_type: type,
                }),
            });

            const data = await response.json();
            this.displayResults(data.results, resultsContainer, query);
        } catch (error) {
            console.error("Search error:", error);
            this.displayError(resultsContainer);
        }
    }

    /**
     * Perform worker-specific search
     */
    async performWorkerSearch(query, resultsContainer) {
        try {
            const response = await fetch("/search/worker", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        ?.getAttribute("content"),
                },
                body: JSON.stringify({
                    q: query,
                }),
            });

            const data = await response.json();
            this.displayResults(data.results, resultsContainer, query);
        } catch (error) {
            console.error("Worker search error:", error);
            this.displayError(resultsContainer);
        }
    }

    /**
     * Get search suggestions for autocomplete
     */
    async getSuggestions(query, context, inputElement) {
        try {
            const response = await fetch(
                `/search/suggestions?q=${encodeURIComponent(
                    query
                )}&context=${context}`
            );
            const data = await response.json();

            if (inputElement && data.suggestions.length > 0) {
                this.showSuggestions(inputElement, data.suggestions);
            }
        } catch (error) {
            console.error("Suggestions error:", error);
        }
    }

    /**
     * Display search results
     */
    displayResults(results, container, searchQuery) {
        this.currentResults = results;

        if (results.length === 0) {
            container.innerHTML =
                '<div class="search-result-item text-gray-500">No results found</div>';
        } else {
            container.innerHTML = results
                .map((result) => this.createResultHTML(result, searchQuery))
                .join("");
        }

        container.style.display = "block";
    }

    /**
     * Create HTML for individual search result
     */
    createResultHTML(result, searchQuery) {
        const highlightedTitle = this.highlightText(result.title, searchQuery);
        const highlightedSubtitle = this.highlightText(
            result.subtitle,
            searchQuery
        );
        const highlightedDescription = this.highlightText(
            result.description,
            searchQuery
        );

        return `
            <div class="search-result-item" onclick="window.location.href='${result.url}'">
                <div class="font-medium text-gray-900">${highlightedTitle}</div>
                <div class="text-sm text-gray-600">${highlightedSubtitle}</div>
                <div class="text-xs text-gray-500">${highlightedDescription}</div>
            </div>
        `;
    }

    /**
     * Highlight search terms in text
     */
    highlightText(text, searchTerm) {
        if (!searchTerm || !text) return text;
        const regex = new RegExp(`(${searchTerm})`, "gi");
        return text.replace(regex, '<span class="search-highlight">$1</span>');
    }

    /**
     * Show suggestions dropdown
     */
    showSuggestions(input, suggestions) {
        // Implementation for suggestion dropdown
        // This can be enhanced based on specific requirements
        console.log("Suggestions for", input.value, ":", suggestions);
    }

    /**
     * Hide results container
     */
    hideResults(container) {
        container.style.display = "none";
    }

    /**
     * Hide all search results
     */
    hideAllResults() {
        const containers = document.querySelectorAll(".search-results");
        containers.forEach((container) => {
            container.style.display = "none";
        });
    }

    /**
     * Display error message
     */
    displayError(container) {
        container.innerHTML =
            '<div class="search-result-item text-red-500">Search error occurred</div>';
        container.style.display = "block";
    }
}

/**
 * Initialize search when DOM is ready
 */
document.addEventListener("DOMContentLoaded", function () {
    new GlobalSearch();
});

/**
 * Export for use in other scripts
 */
if (typeof module !== "undefined" && module.exports) {
    module.exports = GlobalSearch;
}
