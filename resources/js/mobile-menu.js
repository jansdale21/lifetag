/**
 * Mobile Menu Toggle for Admin Sidebar and Parent Navigation
 */

document.addEventListener('DOMContentLoaded', function() {
    initializeAdminMobileMenu();
    initializeParentMobileMenu();
});

/**
 * Setup admin mobile menu toggle functionality
 */
function initializeAdminMobileMenu() {
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileSidebar = document.getElementById('mobile-sidebar');
    const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
    const closeMobileMenuButton = document.getElementById('close-mobile-menu');
    
    if (!mobileMenuButton || !mobileSidebar) return;
    
    // Check if this is the admin layout (has overlay)
    if (!mobileMenuOverlay) return;

    // Open mobile menu
    mobileMenuButton.addEventListener('click', function() {
        mobileSidebar.classList.remove('-translate-x-full');
        mobileSidebar.classList.add('translate-x-0');
        mobileMenuOverlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    });

    // Close mobile menu
    function closeMobileMenu() {
        mobileSidebar.classList.remove('translate-x-0');
        mobileSidebar.classList.add('-translate-x-full');
        mobileMenuOverlay.classList.add('hidden');
        document.body.style.overflow = '';
    }

    if (closeMobileMenuButton) {
        closeMobileMenuButton.addEventListener('click', closeMobileMenu);
    }

    mobileMenuOverlay.addEventListener('click', closeMobileMenu);

    // Close menu on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !mobileSidebar.classList.contains('-translate-x-full')) {
            closeMobileMenu();
        }
    });

    // Close menu when clicking a link
    const sidebarLinks = mobileSidebar.querySelectorAll('a');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function() {
            closeMobileMenu();
        });
    });
}

/**
 * Setup parent mobile menu toggle functionality
 */
function initializeParentMobileMenu() {
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileSidebar = document.getElementById('mobile-sidebar');
    
    if (!mobileMenuButton || !mobileSidebar) return;
    
    // Check if this is the parent layout (no overlay)
    const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
    if (mobileMenuOverlay) return; // Skip if admin layout

    // Toggle mobile menu
    mobileMenuButton.addEventListener('click', function() {
        mobileSidebar.classList.toggle('hidden');
    });

    // Close menu when clicking a link
    const sidebarLinks = mobileSidebar.querySelectorAll('a');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function() {
            mobileSidebar.classList.add('hidden');
        });
    });
}
