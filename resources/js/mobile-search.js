/**
 * Mobile Search Modal Toggle
 */

document.addEventListener('DOMContentLoaded', function() {
    initializeMobileSearch();
});

/**
 * Setup mobile search modal functionality
 */
function initializeMobileSearch() {
    const searchButton = document.getElementById('mobile-search-button');
    const searchModal = document.getElementById('mobile-search-modal');
    const closeSearchButton = document.getElementById('close-mobile-search');
    const cancelSearchButton = document.getElementById('cancel-mobile-search');
    const searchOverlay = document.getElementById('mobile-search-overlay');
    const searchInput = document.getElementById('mobile-search-input');
    
    if (!searchButton || !searchModal) return;

    // Open search modal
    searchButton.addEventListener('click', function() {
        searchModal.classList.remove('hidden');
        searchModal.classList.add('flex');
        if (searchOverlay) {
            searchOverlay.classList.remove('hidden');
        }
        document.body.style.overflow = 'hidden';
        
        // Focus on search input
        setTimeout(() => {
            if (searchInput) searchInput.focus();
        }, 100);
    });

    // Close search modal
    function closeMobileSearch() {
        searchModal.classList.add('hidden');
        searchModal.classList.remove('flex');
        if (searchOverlay) {
            searchOverlay.classList.add('hidden');
        }
        document.body.style.overflow = '';
    }

    if (closeSearchButton) {
        closeSearchButton.addEventListener('click', closeMobileSearch);
    }

    if (cancelSearchButton) {
        cancelSearchButton.addEventListener('click', closeMobileSearch);
    }

    if (searchOverlay) {
        searchOverlay.addEventListener('click', closeMobileSearch);
    }

    // Close on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !searchModal.classList.contains('hidden')) {
            closeMobileSearch();
        }
    });
}
