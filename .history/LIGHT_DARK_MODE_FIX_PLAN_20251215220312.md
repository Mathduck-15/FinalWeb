# Light/Dark Mode Fix Plan

## Issues Identified:

1. **Syntax error in app.js**: `List.remove(` should be `regularToggle.classList.remove(` on line 52
2. **Duplicate theme logic**: Theme handling exists in both navigation.blade.php (inline script) and app.js
3. **Conflicting implementations**: Multiple theme toggle handlers can interfere with each other
4. **Incomplete toggle styling**: Visual states not properly updated across all toggles

## Plan:

### Step 1: Fix app.js Theme Logic

-   Fix the syntax error on line 52
-   Consolidate all theme handling in one place (app.js)
-   Remove duplicate inline JavaScript from navigation.blade.php
-   Ensure proper synchronization between all theme toggles

### Step 2: Update Navigation Templates

-   Remove inline theme script from navigation.blade.php
-   Ensure both regular and admin navigation use consistent theme handling
-   Update CSS classes for proper dark mode support

### Step 3: Test Theme Switching

-   Verify regular theme toggle works
-   Verify admin theme toggle works
-   Ensure both toggles stay in sync
-   Test persistence across page refreshes
-   Test across multiple tabs

## Expected Outcome:

-   Clean, working light/dark mode toggle
-   No syntax errors
-   Consistent behavior across all pages
-   Proper theme persistence
-   Synchronized toggle states
