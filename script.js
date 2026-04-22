// Bank Management System - JavaScript Validation

// Form Validation Functions
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function validatePhone(phone) {
    const phoneRegex = /^[0-9]{10}$/;
    return phoneRegex.test(phone.replace(/[-\s]/g, ''));
}

function validatePassword(password) {
    return password.length >= 6;
}

function validateName(name) {
    return name.trim().length >= 3;
}

function validateAmount(amount) {
    return !isNaN(amount) && parseFloat(amount) > 0;
}

// Registration Form Validation
function validateRegistration() {
    const form = document.getElementById('registrationForm');
    if (!form) return true;

    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;

    // Clear previous errors
    clearErrors();

    let isValid = true;

    // Validate Name
    if (!validateName(name)) {
        showError('name', 'Name must be at least 3 characters long');
        isValid = false;
    }

    // Validate Email
    if (!validateEmail(email)) {
        showError('email', 'Please enter a valid email address');
        isValid = false;
    }

    // Validate Phone
    if (!validatePhone(phone)) {
        showError('phone', 'Phone number must be 10 digits');
        isValid = false;
    }

    // Validate Password
    if (!validatePassword(password)) {
        showError('password', 'Password must be at least 6 characters long');
        isValid = false;
    }

    // Validate Password Confirmation
    if (password !== confirmPassword) {
        showError('confirmPassword', 'Passwords do not match');
        isValid = false;
    }

    return isValid;
}

// Login Form Validation
function validateLogin() {
    const form = document.getElementById('loginForm');
    if (!form) return true;

    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;

    clearErrors();

    let isValid = true;

    if (!validateEmail(email)) {
        showError('email', 'Please enter a valid email address');
        isValid = false;
    }

    if (password.length === 0) {
        showError('password', 'Password is required');
        isValid = false;
    }

    return isValid;
}

// Deposit Form Validation
function validateDeposit() {
    const form = document.getElementById('depositForm');
    if (!form) return true;

    const amount = document.getElementById('amount').value.trim();

    clearErrors();

    let isValid = true;

    if (!validateAmount(amount)) {
        showError('amount', 'Please enter a valid amount');
        isValid = false;
    }

    if (parseFloat(amount) > 1000000) {
        showError('amount', 'Deposit amount cannot exceed 10,00,000');
        isValid = false;
    }

    return isValid;
}

// Withdraw Form Validation
function validateWithdraw() {
    const form = document.getElementById('withdrawForm');
    if (!form) return true;

    const amount = document.getElementById('amount').value.trim();

    clearErrors();

    let isValid = true;

    if (!validateAmount(amount)) {
        showError('amount', 'Please enter a valid amount');
        isValid = false;
    }

    if (parseFloat(amount) > 1000000) {
        showError('amount', 'Withdrawal amount cannot exceed 10,00,000');
        isValid = false;
    }

    return isValid;
}

// Create Account Form Validation
function validateCreateAccount() {
    const form = document.getElementById('createAccountForm');
    if (!form) return true;

    const accountType = document.getElementById('accountType').value;
    const initialBalance = document.getElementById('initialBalance').value.trim();

    clearErrors();

    let isValid = true;

    if (!accountType) {
        showError('accountType', 'Please select an account type');
        isValid = false;
    }

    if (initialBalance && !validateAmount(initialBalance)) {
        showError('initialBalance', 'Please enter a valid amount');
        isValid = false;
    }

    return isValid;
}

// Show Error Message
function showError(fieldId, message) {
    const field = document.getElementById(fieldId);
    if (!field) return;

    field.classList.add('is-invalid');
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.textContent = message;
    field.parentNode.appendChild(errorDiv);
}

// Clear Error Messages
function clearErrors() {
    const errorMessages = document.querySelectorAll('.error-message');
    errorMessages.forEach(msg => msg.remove());

    const invalidFields = document.querySelectorAll('.is-invalid');
    invalidFields.forEach(field => field.classList.remove('is-invalid'));
}

// Format Currency Display
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR'
    }).format(amount);
}

// Auto-hide alerts
function autoHideAlerts() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.animation = 'fadeOut 0.5s ease-out';
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 5000);
    });
}

// Fade out animation
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeOut {
        from {
            opacity: 1;
        }
        to {
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    autoHideAlerts();

    // Add form submission listeners
    const registrationForm = document.getElementById('registrationForm');
    if (registrationForm) {
        registrationForm.addEventListener('submit', function(e) {
            if (!validateRegistration()) {
                e.preventDefault();
            }
        });
    }

    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            if (!validateLogin()) {
                e.preventDefault();
            }
        });
    }

    const depositForm = document.getElementById('depositForm');
    if (depositForm) {
        depositForm.addEventListener('submit', function(e) {
            if (!validateDeposit()) {
                e.preventDefault();
            }
        });
    }

    const withdrawForm = document.getElementById('withdrawForm');
    if (withdrawForm) {
        withdrawForm.addEventListener('submit', function(e) {
            if (!validateWithdraw()) {
                e.preventDefault();
            }
        });
    }

    const createAccountForm = document.getElementById('createAccountForm');
    if (createAccountForm) {
        createAccountForm.addEventListener('submit', function(e) {
            if (!validateCreateAccount()) {
                e.preventDefault();
            }
        });
    }
});

// Real-time input validation
document.addEventListener('DOMContentLoaded', function() {
    // Email validation
    const emailInputs = document.querySelectorAll('input[type="email"]');
    emailInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value && !validateEmail(this.value)) {
                this.classList.add('is-invalid');
                if (!this.parentNode.querySelector('.error-message')) {
                    const error = document.createElement('div');
                    error.className = 'error-message';
                    error.textContent = 'Please enter a valid email address';
                    this.parentNode.appendChild(error);
                }
            } else {
                this.classList.remove('is-invalid');
                const error = this.parentNode.querySelector('.error-message');
                if (error) error.remove();
            }
        });
    });

    // Phone validation
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    phoneInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value && !validatePhone(this.value)) {
                this.classList.add('is-invalid');
                if (!this.parentNode.querySelector('.error-message')) {
                    const error = document.createElement('div');
                    error.className = 'error-message';
                    error.textContent = 'Phone number must be 10 digits';
                    this.parentNode.appendChild(error);
                }
            } else {
                this.classList.remove('is-invalid');
                const error = this.parentNode.querySelector('.error-message');
                if (error) error.remove();
            }
        });
    });

    // Amount validation
    const amountInputs = document.querySelectorAll('input[type="number"]');
    amountInputs.forEach(input => {
        if (input.id === 'amount' || input.id === 'initialBalance') {
            input.addEventListener('blur', function() {
                if (this.value && !validateAmount(this.value)) {
                    this.classList.add('is-invalid');
                    if (!this.parentNode.querySelector('.error-message')) {
                        const error = document.createElement('div');
                        error.className = 'error-message';
                        error.textContent = 'Please enter a valid amount';
                        this.parentNode.appendChild(error);
                    }
                } else {
                    this.classList.remove('is-invalid');
                    const error = this.parentNode.querySelector('.error-message');
                    if (error) error.remove();
                }
            });
        }
    });
});
