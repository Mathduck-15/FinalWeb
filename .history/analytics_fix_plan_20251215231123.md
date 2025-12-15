# Analytics Fix Plan

## Issues Found:

1. **workers_new.blade.php** - Syntax errors and malformed HTML
2. **dashboard.blade.php** - Uses ApexCharts instead of Chart.js
3. **workers_fixed_final.blade.php** - Duplicate script includes
4. **Inconsistent data structures** across files
5. **Redundant files** that need cleanup

## Plan:

### Step 1: Fix workers_new.blade.php

-   Fix syntax errors on line 89 and 227
-   Ensure proper HTML structure
-   Maintain Chart.js functionality

### Step 2: Standardize dashboard.blade.php

-   Replace ApexCharts with Chart.js
-   Update JavaScript to use Chart.js syntax
-   Add revenue and appointment percentage tracking
-   Ensure consistent data structure

### Step 3: Clean up workers_fixed_final.blade.php

-   Remove duplicate script includes
-   Fix structural issues
-   Ensure proper Chart.js implementation

### Step 4: Add percentage tracking

-   Add revenue percentage calculations
-   Add appointment completion percentages
-   Ensure consistent metrics across all files

### Step 5: Remove redundant files

-   Keep only essential files
-   Maintain functionality

## Target Files to Fix:

1. resources/views/admin/analytics/test.blade.php (already good)
2. resources/views/admin/analytics/workers.blade.php (already good)
3. resources/views/admin/analytics/workers_new.blade.php (fix syntax errors)
4. resources/views/admin/analytics/workers_fixed_final.blade.php (clean up)
5. resources/views/admin/analytics/dashboard.blade.php (convert to Chart.js)

## Files to Remove (if redundant):

-   Remove one of the worker analytics files if they serve the same purpose
