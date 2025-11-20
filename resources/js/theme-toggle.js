/**
 * Theme Toggle for Light/Dark Mode
 * Note: Theme is applied BEFORE page render via inline script in <head>
 * This file handles toggle interactions and icon updates only
 */

document.addEventListener('DOMContentLoaded', function() {
    updateThemeIcons(); // Set correct icons on page load
    setupThemeToggle(); // Attach click listeners
});

/**
 * Setup theme toggle button listeners
 */
function setupThemeToggle() {
    const toggleButtons = document.querySelectorAll('[data-theme-toggle]');
    
    toggleButtons.forEach(button => {
        button.addEventListener('click', toggleTheme);
    });
}

/**
 * Toggle between light and dark theme
 */
function toggleTheme() {
    const isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
    updateThemeIcons();
}

/**
 * Update theme toggle icons with strict visibility rules
 * RULE: Dark mode = Sun icon, Light mode = Moon icon
 */
function updateThemeIcons() {
    const isDark = document.documentElement.classList.contains('dark');
    const toggleButtons = document.querySelectorAll('[data-theme-toggle]');
    
    toggleButtons.forEach(button => {
        const sunIcon = button.querySelector('[data-theme-icon="sun"]');
        const moonIcon = button.querySelector('[data-theme-icon="moon"]');
        
        // Update ARIA attributes for accessibility
        button.setAttribute('aria-pressed', isDark);
        button.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
        
        if (sunIcon && moonIcon) {
            // Remove all classes first to prevent conflicts
            sunIcon.classList.remove('hidden', 'fade-in', 'fade-out');
            moonIcon.classList.remove('hidden', 'fade-out', 'fade-in');
            
            // Apply strict rule: dark mode → sun visible, light mode → moon visible
            if (isDark) {
                sunIcon.classList.add('fade-in');
                moonIcon.classList.add('hidden', 'fade-out');
                sunIcon.setAttribute('aria-hidden', 'false');
                moonIcon.setAttribute('aria-hidden', 'true');
            } else {
                moonIcon.classList.add('fade-in');
                sunIcon.classList.add('hidden', 'fade-out');
                moonIcon.setAttribute('aria-hidden', 'false');
                sunIcon.setAttribute('aria-hidden', 'true');
            }
        }
    });
}

// Listen for system theme changes (only if user hasn't set preference)
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
    if (!localStorage.getItem('theme')) {
        if (e.matches) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
        updateThemeIcons();
    }
});
