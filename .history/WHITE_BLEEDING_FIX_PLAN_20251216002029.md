# White Bleeding Fix Plan

## Problem Analysis

The white bleeding issue in dark/light mode occurs when:

1. Hardcoded white backgrounds in layout files
2. Missing dark mode variants for certain elements
3. Loading states and transitions showing white
4. CSS specificity issues preventing dark mode styles from applying

## Identified Issues

### 1. Layout Files

-   `app.blade.php`: Has gradient background with white colors
-   `admin_app.blade.php`: Has hardcoded light background
-   Missing comprehensive dark mode coverage

### 2. Theme Toggle Issues

-   Some elements don't respond to theme changes
-   Missing dark mode classes on critical containers
-   JavaScript theme handling not covering all scenarios

### 3. Potential White Bleeding Sources

-   Default body backgrounds
-   Container backgrounds
-   Modal/overlay backgrounds
-   Loading states
-   Form elements
-   Navigation elements

## Fix Strategy

### Phase 1: Critical Background Fixes

1. Update layout files with proper dark mode classes
2. Add comprehensive background coverage
3. Fix theme toggle JavaScript coverage

### Phase 2: Element-Level Fixes

1. Ensure all major containers have dark variants
2. Fix navigation and sidebar backgrounds
3. Update modal and dropdown styles

### Phase 3: Testing & Validation

1. Test theme switching across all pages
2. Verify no white bleeding during transitions
3. Check loading states and edge cases

## Implementation Steps

1. Update `app.blade.php` with comprehensive dark mode
2. Update `admin_app.blade.php` with proper theming
3. Fix theme toggle JavaScript coverage
4. Add missing dark mode classes to critical elements
5. Test the implementation

## Expected Outcome

-   No white bleeding during theme switches
-   Smooth transitions between light/dark modes
-   Consistent theming across all pages
-   Proper coverage for all UI elements
