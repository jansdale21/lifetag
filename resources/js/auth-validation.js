/**
 * Real-time Authentication Form Validation
 * Provides asynchronous validation for login and registration forms
 */

document.addEventListener('DOMContentLoaded', function() {
    // Registration Form Validation
    const registerForm = document.getElementById('register-form');
    if (registerForm) {
        initializeRegisterValidation();
    }

    // Login Form Validation
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        initializeLoginValidation();
    }
});

/**
 * Initialize registration form validation
 */
function initializeRegisterValidation() {
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const passwordConfirmInput = document.getElementById('password_confirmation');
    const phoneInput = document.getElementById('contact_number');
    
    let emailCheckTimeout;

    // Email validation with debounce
    if (emailInput) {
        emailInput.addEventListener('input', function() {
            clearTimeout(emailCheckTimeout);
            const email = this.value.trim();
            
            // Clear previous validation
            clearValidationMessage(this);
            
            if (email.length === 0) return;
            
            // Basic email format check
            if (!isValidEmail(email)) {
                showValidationError(this, 'Please enter a valid email address');
                return;
            }
            
            // Check email availability after 500ms delay
            emailCheckTimeout = setTimeout(() => {
                checkEmailAvailability(email, this);
            }, 500);
        });
    }

    // Password strength validation
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            clearValidationMessage(this);
            const password = this.value;
            
            if (password.length === 0) return;
            
            const strength = checkPasswordStrength(password);
            showPasswordStrength(this, strength);
            
            // Validate password confirmation if it has a value
            if (passwordConfirmInput && passwordConfirmInput.value) {
                validatePasswordConfirmation(passwordConfirmInput, passwordInput.value);
            }
        });
    }

    // Password confirmation validation
    if (passwordConfirmInput) {
        passwordConfirmInput.addEventListener('input', function() {
            clearValidationMessage(this);
            if (this.value.length > 0 && passwordInput) {
                validatePasswordConfirmation(this, passwordInput.value);
            }
        });
    }

    // Phone number validation
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            clearValidationMessage(this);
            const phone = this.value.trim();
            
            if (phone.length === 0) return;
            
            if (!isValidPhoneNumber(phone)) {
                showValidationError(this, 'Please enter a valid phone number');
            } else {
                showValidationSuccess(this, 'Valid phone number');
            }
        });
    }
}

/**
 * Initialize login form validation
 */
function initializeLoginValidation() {
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');

    // Email format validation
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            clearValidationMessage(this);
            const email = this.value.trim();
            
            if (email.length > 0 && !isValidEmail(email)) {
                showValidationError(this, 'Please enter a valid email address');
            }
        });
    }

    // Password length check
    if (passwordInput) {
        passwordInput.addEventListener('blur', function() {
            clearValidationMessage(this);
            const password = this.value;
            
            if (password.length > 0 && password.length < 8) {
                showValidationError(this, 'Password must be at least 8 characters');
            }
        });
    }
}

/**
 * Check if email is already registered
 */
async function checkEmailAvailability(email, inputElement) {
    try {
        showValidationLoading(inputElement, 'Checking email availability...');
        
        const response = await fetch('/api/check-email', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ email })
        });

        const data = await response.json();

        if (data.available) {
            showValidationSuccess(inputElement, 'Email is available');
        } else {
            showValidationError(inputElement, 'This email is already registered');
        }
    } catch (error) {
        // Silently fail - server-side validation will catch it
        clearValidationMessage(inputElement);
    }
}

/**
 * Validate password confirmation matches
 */
function validatePasswordConfirmation(confirmInput, password) {
    if (confirmInput.value !== password) {
        showValidationError(confirmInput, 'Passwords do not match');
    } else {
        showValidationSuccess(confirmInput, 'Passwords match');
    }
}

/**
 * Check password strength
 */
function checkPasswordStrength(password) {
    const strength = {
        score: 0,
        messages: [],
        label: 'Weak'
    };

    // Length check
    if (password.length >= 8) {
        strength.score += 25;
    } else {
        strength.messages.push('At least 8 characters');
    }

    // Uppercase check
    if (/[A-Z]/.test(password)) {
        strength.score += 25;
    } else {
        strength.messages.push('One uppercase letter');
    }

    // Lowercase check
    if (/[a-z]/.test(password)) {
        strength.score += 25;
    } else {
        strength.messages.push('One lowercase letter');
    }

    // Number check
    if (/[0-9]/.test(password)) {
        strength.score += 25;
    } else {
        strength.messages.push('One number');
    }

    // Symbol check (bonus)
    if (/[^A-Za-z0-9]/.test(password)) {
        strength.score += 10;
        strength.messages = []; // Clear messages if all requirements met
    } else {
        strength.messages.push('One symbol (recommended)');
    }

    // Determine label
    if (strength.score >= 100) {
        strength.label = 'Strong';
    } else if (strength.score >= 75) {
        strength.label = 'Good';
    } else if (strength.score >= 50) {
        strength.label = 'Fair';
    } else {
        strength.label = 'Weak';
    }

    return strength;
}

/**
 * Show password strength indicator
 */
function showPasswordStrength(inputElement, strength) {
    clearValidationMessage(inputElement);
    
    const messageDiv = document.createElement('div');
    messageDiv.className = 'validation-message';
    
    let colorClass = 'text-red-600';
    if (strength.score >= 100) colorClass = 'text-green-600';
    else if (strength.score >= 75) colorClass = 'text-blue-600';
    else if (strength.score >= 50) colorClass = 'text-yellow-600';
    
    let html = `<p class="${colorClass} text-sm mt-1 font-medium">Password strength: ${strength.label}</p>`;
    
    if (strength.messages.length > 0) {
        html += `<p class="text-gray-600 dark:text-gray-400 text-xs mt-1">Required: ${strength.messages.join(', ')}</p>`;
    }
    
    messageDiv.innerHTML = html;
    
    // Find the container to append to (skip the relative wrapper if it exists)
    const container = inputElement.closest('.relative')?.parentElement || inputElement.parentElement;
    container.appendChild(messageDiv);
}

/**
 * Email format validation
 */
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Phone number validation
 */
function isValidPhoneNumber(phone) {
    const phoneRegex = /^[\+]?[(]?[0-9]{1,4}[)]?[-\s\.]?[(]?[0-9]{1,4}[)]?[-\s\.]?[0-9]{1,9}$/;
    return phoneRegex.test(phone);
}

/**
 * Show validation error message
 */
function showValidationError(inputElement, message) {
    clearValidationMessage(inputElement);
    
    const messageDiv = document.createElement('div');
    messageDiv.className = 'validation-message';
    messageDiv.innerHTML = `
        <p class="text-red-600 dark:text-red-400 text-sm mt-1 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            ${message}
        </p>
    `;
    
    // Find the container to append to (skip the relative wrapper if it exists)
    const container = inputElement.closest('.relative')?.parentElement || inputElement.parentElement;
    container.appendChild(messageDiv);
    inputElement.classList.add('border-red-500');
    inputElement.classList.remove('border-green-500');
}

/**
 * Show validation success message
 */
function showValidationSuccess(inputElement, message) {
    clearValidationMessage(inputElement);
    
    const messageDiv = document.createElement('div');
    messageDiv.className = 'validation-message';
    messageDiv.innerHTML = `
        <p class="text-green-600 dark:text-green-400 text-sm mt-1 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            ${message}
        </p>
    `;
    
    // Find the container to append to (skip the relative wrapper if it exists)
    const container = inputElement.closest('.relative')?.parentElement || inputElement.parentElement;
    container.appendChild(messageDiv);
    inputElement.classList.add('border-green-500');
    inputElement.classList.remove('border-red-500');
}

/**
 * Show loading indicator
 */
function showValidationLoading(inputElement, message) {
    clearValidationMessage(inputElement);
    
    const messageDiv = document.createElement('div');
    messageDiv.className = 'validation-message';
    messageDiv.innerHTML = `
        <p class="text-gray-600 dark:text-gray-400 text-sm mt-1 flex items-center">
            <svg class="animate-spin h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            ${message}
        </p>
    `;
    
    // Find the container to append to (skip the relative wrapper if it exists)
    const container = inputElement.closest('.relative')?.parentElement || inputElement.parentElement;
    container.appendChild(messageDiv);
}

/**
 * Clear validation messages
 */
function clearValidationMessage(inputElement) {
    // Find the container (skip the relative wrapper if it exists)
    const container = inputElement.closest('.relative')?.parentElement || inputElement.parentElement;
    const existingMessage = container.querySelector('.validation-message');
    if (existingMessage) {
        existingMessage.remove();
    }
    inputElement.classList.remove('border-red-500', 'border-green-500');
}
