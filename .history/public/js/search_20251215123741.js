/**
 * Enhanced Search Functionality for Admin, Worker, and Client Interfaces
 * Provides real-time search with autocomplete and highlighting
 */

class SearchManager {
    constructor(options) {
        this.options = {
            searchInput: null,
            resultsContainer: null,
            searchEndpoint: "",
            context: "global",
            minLength: 2,
            delay: 300,
            autoSubmit: false,
            highlightClass: "search-highlight",
            resultItemClass: "search-result-item",
            noResultsText: "No results found",
            ...options,
        };

        this.searchTimeout = null;
        this.isSearching = false;

        this.init();
    }

    init() {
        if (!this.options.searchInput || !this.options.resultsContainer) {
            console.warn("SearchManager: Missing required elements");
            return;
        }

        this.bindEvents();
    }

    bindEvents() {
        const { searchInput } = this.options;

        // Input event with debouncing
        searchInput.addEventListener("input", (e) => {
            const query = e.target.value.trim();
            clearTimeout(this.searchTimeout);

            if (query.length >= this.options.minLength) {
                this.searchTimeout = setTimeout(() => {
                    this.performSearch(query);
                }, this.options.delay);
            } else {
                this.hideResults();
            }
        });

        // Handle focus
        searchInput.addEventListener("focus", (e) => {
            const query = e.target.value.trim();
            if (query.length >= this.options.minLength) {
                this.performSearch(query);
            }
        });

        // Handle blur (delay to allow clicks)
        searchInput.addEventListener("blur", () => {
            setTimeout(() => this.hideResults(), 200);
        });

        // Handle keyboard navigation
        searchInput.addEventListener("keydown", (e) => {
            if (e.key === "Enter") {
                e.preventDefault();
                if (this.options.autoSubmit && searchInput.form) {
                    searchInput.form.submit();
                } else {
                    this.handleEnterKey(e);
                }
            } else if (e.key === "Escape") {
                this.hideResults();
                searchInput.blur();
            }
        });
    }

    async performSearch(query) {
        if (this.isSearching || query.length < this.options.minLength) return;

        this.isSearching = true;
        this.showLoading();

        try {
            const response = await fetch(this.options.searchEndpoint, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content"),
                },
                body: JSON.stringify({
                    q: query,
                    context: this.options.context,
                }),
            });

            const data = await response.json();
            this.showResults(data.results || []);
        } catch (error) {
            console.error("Search error:", error);
            this.showError();
        } finally {
            this.isSearching = false;
        }
    }

    showLoading() {
        const { resultsContainer } = this.options;
        resultsContainer.innerHTML = `
            <div class="search-loading p-3 text-gray-500 text-center">
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-gray-500 inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Searching...
            </div>
        `;
        resultsContainer.style.display = "block";
    }

    showResults(results) {
        const { resultsContainer, searchInput, highlightClass } = this.options;

        if (results.length === 0) {
            resultsContainer.innerHTML = `
                <div class="${this.options.resultItemClass} text-gray-500 text-center p-3">
                    ${this.options.noResultsText}
                </div>
            `;
        } else {
            const resultsHTML = results
                .map((result) =>
                    this.createResultHTML(
                        result,
                        searchInput.value,
                        highlightClass
                    )
                )
                .join("");
            resultsContainer.innerHTML = resultsHTML;

            // Bind click events to result items
            resultsContainer
                .querySelectorAll(".search-result-item")
                .forEach((item) => {
                    item.addEventListener("click", (e) => {
                        const url = e.currentTarget.dataset.url;
                        if (url) {
                            window.location.href = url;
                        }
                    });
                });
        }

        resultsContainer.style.display = "block";
    }

    createResultHTML(result, searchTerm, highlightClass) {
        const highlightedTitle = this.highlightText(
            result.title,
            searchTerm,
            highlightClass
        );
        const highlightedSubtitle = this.highlightText(
            result.subtitle,
            searchTerm,
            highlightClass
        );
        const highlightedDescription = this.highlightText(
            result.description,
            searchTerm,
            highlightClass
        );

        return `
            <div class="${
                this.options.resultItemClass
            } p-3 border-b border-gray-200 last:border-b-0 cursor-pointer hover:bg-gray-50" 
                 data-url="${result.url || "#"}">
                <div class="font-medium text-gray-900">${highlightedTitle}</div>
                <div class="text-sm text-gray-600">${highlightedSubtitle}</div>
                <div class="text-xs text-gray-500">${highlightedDescription}</div>
                ${
                    result.status
                        ? `<span class="inline-block mt-1 px-2 py-1 text-xs rounded-full ${this.getStatusClass(
                              result.status
                          )}">${result.status}</span>`
                        : ""
                }
            </div>
        `;
    }

    highlightText(text, searchTerm, highlightClass) {
        if (!searchTerm || !text) return text;
        const regex = new RegExp(`(${this.escapeRegExp(searchTerm)})`, "gi");
        return text.replace(regex, `<span class="${highlightClass}">$1</span>`);
    }

    escapeRegExp(string) {
        return string.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
    }

    getStatusClass(status) {
        const statusClasses = {
            active: "bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200",
            inactive:
                "bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200",
            pending:
                "bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200",
            assigned:
                "bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200",
            completed:
                "bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200",
            "in progress":
                "bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200",
        };

        const lowerStatus = status.toLowerCase();
        return (
            statusClasses[lowerStatus] ||
            "bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200"
        );
    }

    showError() {
        const { resultsContainer } = this.options;
        resultsContainer.innerHTML = `
            <div class="${this.options.resultItemClass} text-red-500 text-center p-3">
                <svg class="w-5 h-5 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                Search error. Please try again.
            </div>
        `;
        resultsContainer.style.display = "block";
    }

    hideResults() {
        const { resultsContainer } = this.options;
        resultsContainer.style.display = "none";
    }

    handleEnterKey(e) {
        const { searchInput } = this.options;
        const firstResult = this.options.resultsContainer.querySelector(
            ".search-result-item"
        );

        if (firstResult && firstResult.dataset.url) {
            window.location.href = firstResult.dataset.url;
        }
    }

    // Public methods
    setSearchTerm(term) {
        this.options.searchInput.value = term;
        if (term.length >= this.options.minLength) {
            this.performSearch(term);
        }
    }

    clear() {
        this.options.searchInput.value = "";
        this.hideResults();
    }

    destroy() {
        const { searchInput } = this.options;
        searchInput.removeEventListener("input", this.boundInputHandler);
        searchInput.removeEventListener("blur", this.boundBlurHandler);
        searchInput.removeEventListener("focus", this.boundFocusHandler);
        searchInput.removeEventListener("keydown", this.boundKeydownHandler);
    }
}

// Auto-initialize search managers when DOM is ready
document.addEventListener("DOMContentLoaded", function () {
    // Admin Workers Search
    const workerSearchInput = document.getElementById("workerSearch");
    if (workerSearchInput) {
        new SearchManager({
            searchInput: workerSearchInput,
            resultsContainer: document.getElementById("workerSearchResults"),
            searchEndpoint: "/search/admin",
            context: "admin-workers",
            autoSubmit: true,
        });
    }

    // Admin Appointments Search
    const appointmentSearchInput = document.getElementById("appointmentSearch");
    if (appointmentSearchInput) {
        new SearchManager({
            searchInput: appointmentSearchInput,
            resultsContainer: document.getElementById(
                "appointmentSearchResults"
            ),
            searchEndpoint: "/search/admin",
            context: "admin-appointments",
            autoSubmit: true,
        });
    }

    // Worker Jobs Search
    const workerJobSearchInput = document.getElementById("workerJobSearch");
    if (workerJobSearchInput) {
        new SearchManager({
            searchInput: workerJobSearchInput,
            resultsContainer: document.getElementById("workerJobSearchResults"),
            searchEndpoint: "/search/worker",
            context: "worker-jobs",
        });
    }

    // Client Tracking Search
    const trackingSearchInput = document.getElementById("trackingSearch");
    if (trackingSearchInput) {
        new SearchManager({
            searchInput: trackingSearchInput,
            resultsContainer: document.getElementById("trackingSearchResults"),
            searchEndpoint: "/search/client",
            context: "client-tracking",
            minLength: 1,
        });
    }
});

// Export for manual initialization
window.SearchManager = SearchManager;
