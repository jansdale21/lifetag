// Dropdown functionality for notifications and profile menus
document.addEventListener('DOMContentLoaded', function() {
    // Close dropdowns when clicking outside
    document.addEventListener('click', function(event) {
        const notificationDropdown = document.getElementById('notification-dropdown');
        const notificationButton = document.getElementById('notification-button');
        const profileDropdown = document.getElementById('profile-dropdown');
        const profileButton = document.getElementById('profile-button');

        // Close notification dropdown if clicking outside
        if (notificationDropdown && !notificationButton?.contains(event.target) && !notificationDropdown.contains(event.target)) {
            notificationDropdown.classList.add('hidden');
        }

        // Close profile dropdown if clicking outside
        if (profileDropdown && !profileButton?.contains(event.target) && !profileDropdown.contains(event.target)) {
            profileDropdown.classList.add('hidden');
        }
    });

    // Toggle notification dropdown
    const notificationButton = document.getElementById('notification-button');
    if (notificationButton) {
        notificationButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const dropdown = document.getElementById('notification-dropdown');
            dropdown?.classList.toggle('hidden');
            // Close profile dropdown if open
            document.getElementById('profile-dropdown')?.classList.add('hidden');
        });
    }

    // Toggle profile dropdown
    const profileButton = document.getElementById('profile-button');
    if (profileButton) {
        profileButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const dropdown = document.getElementById('profile-dropdown');
            dropdown?.classList.toggle('hidden');
            // Close notification dropdown if open
            document.getElementById('notification-dropdown')?.classList.add('hidden');
        });
    }

    // Handle notification item clicks
    document.addEventListener('click', function(event) {
        const notificationItem = event.target.closest('[data-notification-id]');
        if (notificationItem) {
            event.preventDefault();
            event.stopPropagation();
            const notificationId = notificationItem.dataset.notificationId;
            const title = notificationItem.dataset.title;
            const message = notificationItem.dataset.message;
            const time = notificationItem.dataset.time;
            const type = notificationItem.dataset.type;
            const isRead = notificationItem.dataset.read === 'true';
            
            // Close the dropdown
            document.getElementById('notification-dropdown')?.classList.add('hidden');
            
            showNotificationModal(notificationId, title, message, time, type, isRead);
        }
    });
});

function showNotificationModal(id, title, message, time, type, isRead) {
    const iconColor = getNotificationIconBgColor(type);
    const iconColorText = getNotificationIconTextColor(type);
    
    // Create modal content
    const modalContent = `
        <div class="fixed inset-0 z-[100] overflow-y-auto" id="notification-modal" style="z-index: 9999;">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity bg-gray-900/50 backdrop-blur-sm"></div>
                
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
                
                <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white dark:bg-gray-800 rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full relative z-10">
                    <div class="px-4 pt-5 pb-4 bg-white dark:bg-gray-800 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 mx-auto rounded-full ${iconColor} sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="w-6 h-6 ${iconColorText}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    ${getNotificationIconPath(type)}
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left flex-1">
                                <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-white">
                                    ${title}
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        ${message}
                                    </p>
                                    <p class="mt-2 text-xs text-gray-400 dark:text-gray-500">
                                        ${time}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 sm:px-6 sm:flex sm:flex-row-reverse gap-2">
                        ${
                            isRead 
                            ? `<button type="button" id="mark-unread-btn" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-gray-600 border border-transparent rounded-md shadow-sm hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 sm:ml-3 sm:w-auto sm:text-sm">
                                Mark as Unread
                            </button>`
                            : `<button type="button" id="mark-read-btn" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-blue-600 border border-transparent rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                                Mark as Read
                            </button>`
                        }
                        <button type="button" id="close-modal-btn" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-600 border border-gray-300 dark:border-gray-500 rounded-md shadow-sm hover:bg-gray-50 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:w-auto sm:text-sm">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalContent);
    
    // Add event listeners after modal is inserted
    const markReadBtn = document.getElementById('mark-read-btn');
    const markUnreadBtn = document.getElementById('mark-unread-btn');
    const closeBtn = document.getElementById('close-modal-btn');
    const backdrop = document.querySelector('#notification-modal .bg-gray-900\\/50');
    
    if (markReadBtn) {
        markReadBtn.addEventListener('click', () => markAsReadAndClose(id));
    }
    
    if (markUnreadBtn) {
        markUnreadBtn.addEventListener('click', () => markAsUnreadAndClose(id));
    }
    
    if (closeBtn) {
        closeBtn.addEventListener('click', closeNotificationModal);
    }
    
    if (backdrop) {
        backdrop.addEventListener('click', closeNotificationModal);
    }
}

function getNotificationIconPath(type) {
    const paths = {
        'appointment': '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>',
        'reminder': '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>',
        'system': '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
        'default': '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>'
    };
    return paths[type] || paths['default'];
}

function getNotificationIconBgColor(type) {
    const colors = {
        'appointment': 'bg-blue-100 dark:bg-blue-900',
        'reminder': 'bg-yellow-100 dark:bg-yellow-900',
        'system': 'bg-green-100 dark:bg-green-900',
        'default': 'bg-gray-100 dark:bg-gray-700'
    };
    return colors[type] || colors['default'];
}

function getNotificationIconTextColor(type) {
    const colors = {
        'appointment': 'text-blue-600 dark:text-blue-400',
        'reminder': 'text-yellow-600 dark:text-yellow-400',
        'system': 'text-green-600 dark:text-green-400',
        'default': 'text-gray-600 dark:text-gray-400'
    };
    return colors[type] || colors['default'];
}

function closeNotificationModal() {
    const modal = document.getElementById('notification-modal');
    if (modal) {
        modal.remove();
    }
}

function markAsReadAndClose(notificationId) {
    // Determine the correct route based on current URL
    const isAdmin = window.location.pathname.startsWith('/admin');
    const route = isAdmin 
        ? `/admin/notifications/${notificationId}/mark-read`
        : `/parent/notifications/${notificationId}/mark-read`;
    
    // Send AJAX request to mark as read
    fetch(route, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    }).then(() => {
        closeNotificationModal();
        // Reload to update the notification indicator
        window.location.reload();
    });
}

function markAsUnreadAndClose(notificationId) {
    // Determine the correct route based on current URL
    const isAdmin = window.location.pathname.startsWith('/admin');
    const route = isAdmin 
        ? `/admin/notifications/${notificationId}/mark-unread`
        : `/parent/notifications/${notificationId}/mark-unread`;
    
    // Send AJAX request to mark as unread
    fetch(route, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    }).then(() => {
        closeNotificationModal();
        // Reload to update the notification indicator
        window.location.reload();
    });
}
