document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
        
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            input.addEventListener('input', function() {
                if (this.classList.contains('input-error')) {
                    validateField(this);
                }
            });
        });
        
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            inputs.forEach(input => {
                if (!validateField(input)) {
                    isValid = false;
                }
            });
            
            if (!isValid) {
                e.preventDefault();
            }
        });
    });
    
    function validateField(field) {
        const value = field.value.trim();
        const fieldName = field.name;
        let errorMessage = '';
        
        if (field.hasAttribute('required') && !value) {
            errorMessage = `${capitalizeFirst(fieldName.replace('_', ' '))} is required`;
        } else if (fieldName === 'email' && value && !isValidEmail(value)) {
            errorMessage = 'Please enter a valid email address';
        } else if (fieldName === 'password' && value && value.length < 6) {
            errorMessage = 'Password must be at least 6 characters';
        } else if (fieldName === 'confirm_password') {
            const password = document.getElementById('password');
            if (password && value !== password.value) {
                errorMessage = 'Passwords do not match';
            }
        }
        
        removeError(field);
        
        if (errorMessage) {
            showError(field, errorMessage);
            return false;
        }
        
        return true;
    }
    
    function showError(field, message) {
        field.classList.add('input-error');
        
        const existingError = field.parentElement.querySelector('.error-message');
        if (existingError) {
            existingError.textContent = message;
        } else {
            const errorElement = document.createElement('span');
            errorElement.className = 'error-message';
            errorElement.textContent = message;
            field.parentElement.appendChild(errorElement);
        }
    }
    
    function removeError(field) {
        field.classList.remove('input-error');
        const errorElement = field.parentElement.querySelector('.error-message');
        if (errorElement) {
            errorElement.remove();
        }
    }
    
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    function capitalizeFirst(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }
    
    const toasts = document.querySelectorAll('.toast');
    toasts.forEach(toast => {
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity 0.3s';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 300);
        }, 5000);
    });
});
