/**
 * Reusable Modal Utilities
 * DRY & KISS principles - Don't Repeat Yourself, Keep It Simple Stupid
 */

// Confirmation Modal Manager
class ConfirmModal {
    constructor() {
        this.modal = document.getElementById('confirm-modal');
        this.icon = document.getElementById('confirm-icon');
        this.title = document.getElementById('confirm-title');
        this.message = document.getElementById('confirm-message');
        this.okBtn = document.getElementById('confirm-ok-btn');
        this.cancelBtn = document.getElementById('confirm-cancel-btn');
        this.currentForm = null;
        this.currentCallback = null;

        this.init();
    }

    init() {
        // Cancel button handler
        this.cancelBtn?.addEventListener('click', () => this.hide());

        // Background click handler
        this.modal?.addEventListener('click', (e) => {
            if (e.target === e.currentTarget) {
                this.hide();
            }
        });

        // OK button handler
        this.okBtn?.addEventListener('click', () => {
            if (this.currentCallback) {
                this.currentCallback();
            } else if (this.currentForm) {
                this.currentForm.submit();
            }
            this.hide();
        });
    }

    show(formId, title, message, color = 'yellow', callback = null) {
        this.currentForm = callback ? null : document.getElementById(formId);
        this.currentCallback = callback;
        this.title.textContent = title;
        this.message.textContent = message;

        // Color schemes
        const colors = {
            yellow: {
                icon: 'bg-yellow-100 dark:bg-yellow-900/20',
                iconColor: 'text-yellow-600 dark:text-yellow-400',
                button: 'bg-yellow-600 hover:bg-yellow-700 dark:bg-yellow-500 dark:hover:bg-yellow-600'
            },
            orange: {
                icon: 'bg-orange-100 dark:bg-orange-900/20',
                iconColor: 'text-orange-600 dark:text-orange-400',
                button: 'bg-orange-600 hover:bg-orange-700 dark:bg-orange-500 dark:hover:bg-orange-600'
            },
            red: {
                icon: 'bg-red-100 dark:bg-red-900/20',
                iconColor: 'text-red-600 dark:text-red-400',
                button: 'bg-red-600 hover:bg-red-700 dark:bg-red-500 dark:hover:bg-red-600'
            },
            blue: {
                icon: 'bg-blue-100 dark:bg-blue-900/20',
                iconColor: 'text-blue-600 dark:text-blue-400',
                button: 'bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600'
            }
        };

        const colorScheme = colors[color] || colors.yellow;

        // Map colors to actual hex values for inline styles (Tailwind fallback)
        const colorMap = {
            yellow: { 
                bg: '#ca8a04', 
                hover: '#a16207',
                iconColor: '#ca8a04'
            },
            orange: { 
                bg: '#ea580c', 
                hover: '#c2410c',
                iconColor: '#ea580c'
            },
            red: { 
                bg: '#dc2626', 
                hover: '#b91c1c',
                iconColor: '#dc2626'
            },
            blue: { 
                bg: '#2563eb', 
                hover: '#1d4ed8',
                iconColor: '#2563eb'
            }
        };

        const btnColor = colorMap[color] || colorMap.yellow;

        // Update colors with inline styles for reliability
        // Remove background, keep icon container structure only
        this.icon.className = 'mx-auto mb-4 flex size-16 items-center justify-center';
        this.icon.style.backgroundColor = 'transparent';
        
        const svg = this.icon.querySelector('svg');
        svg.setAttribute('class', 'size-8');
        svg.style.color = btnColor.iconColor;
        
        this.okBtn.className = 'flex-1 rounded-lg px-6 py-3 text-base font-semibold text-white transition';
        this.okBtn.style.backgroundColor = btnColor.bg;
        this.okBtn.onmouseenter = () => this.okBtn.style.backgroundColor = btnColor.hover;
        this.okBtn.onmouseleave = () => this.okBtn.style.backgroundColor = btnColor.bg;

        // Show modal
        this.modal.classList.remove('hidden');
        this.modal.classList.add('flex');
    }

    hide() {
        this.modal.classList.add('hidden');
        this.modal.classList.remove('flex');
        this.currentForm = null;
    }
}

// Success Modal Manager
class SuccessModal {
    constructor() {
        this.modal = document.getElementById('success-modal');
        this.title = document.getElementById('success-title');
        this.message = document.getElementById('success-message');
        this.okBtn = document.getElementById('success-ok-btn');

        this.init();
    }

    init() {
        // OK button handler
        this.okBtn?.addEventListener('click', () => this.hide());

        // Background click handler
        this.modal?.addEventListener('click', (e) => {
            if (e.target === e.currentTarget) {
                this.hide();
            }
        });
    }

    show(title, message) {
        this.title.textContent = title;
        this.message.textContent = message;

        // Show modal
        this.modal.classList.remove('hidden');
        this.modal.classList.add('flex');
    }

    hide() {
        this.modal.classList.add('hidden');
        this.modal.classList.remove('flex');
    }
}

// Initialize modals when DOM is ready
let confirmModal, successModal;

document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('confirm-modal')) {
        confirmModal = new ConfirmModal();
    }
    if (document.getElementById('success-modal')) {
        successModal = new SuccessModal();
    }
});

// Global helper functions for easy access
function showConfirmModal(formId, title, message, color = 'yellow', callback = null) {
    if (confirmModal) {
        confirmModal.show(formId, title, message, color, callback);
    }
}

function showSuccessModal(title, message) {
    if (successModal) {
        successModal.show(title, message);
    }
}
