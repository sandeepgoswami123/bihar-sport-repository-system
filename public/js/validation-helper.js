/**
 * Real-time Validation Helper for BSR Registration
 */

class ValidationHelper {
    constructor() {
        this.debounceTimers = {};
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    debounce(func, delay, key) {
        clearTimeout(this.debounceTimers[key]);
        this.debounceTimers[key] = setTimeout(func, delay);
    }

    validateAadhaar(aadhaarNumber, callback) {
        if (!aadhaarNumber || aadhaarNumber.length !== 12) {
            callback({ valid: false, message: this.escapeHtml('Aadhaar number must be exactly 12 digits.') });
            return;
        }

        this.debounce(() => {
            fetch('/validate/aadhaar', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ aadhaar_number: aadhaarNumber })
            })
            .then(response => response.json())
            .then(data => callback(data))
            .catch(() => {
                callback({ valid: false, message: this.escapeHtml('Unable to validate Aadhaar number. Please try again.') });
            });
        }, 500, 'aadhaar');
    }

    showValidationMessage(inputElement, message, isValid) {
        const existingMessage = inputElement.parentNode.querySelector('.validation-message');
        if (existingMessage) {
            existingMessage.remove();
        }

        const messageElement = document.createElement('div');
        messageElement.className = `validation-message ${isValid ? 'text-success' : 'text-danger'}`;
        const iconClass = isValid ? 'fa-check-circle' : 'fa-exclamation-circle';
        const icon = document.createElement('i');
        icon.className = `fas ${iconClass}`;
        const small = document.createElement('small');
        small.appendChild(icon);
        small.appendChild(document.createTextNode(' ' + message));
        messageElement.appendChild(small);
        
        inputElement.parentNode.insertBefore(messageElement, inputElement.nextSibling);
        inputElement.classList.remove('is-valid', 'is-invalid');
        inputElement.classList.add(isValid ? 'is-valid' : 'is-invalid');
    }

    setupAutoValidation() {
        const aadhaarInputs = document.querySelectorAll('input[name="aadhaar_number"]');
        aadhaarInputs.forEach(input => {
            input.addEventListener('input', (e) => {
                const value = e.target.value.replace(/\D/g, '');
                e.target.value = value;
                
                if (value.length === 12) {
                    this.validateAadhaar(value, (result) => {
                        this.showValidationMessage(e.target, result.message, result.valid);
                    });
                } else if (value.length > 0) {
                    this.showValidationMessage(e.target, 'Aadhaar number must be exactly 12 digits.', false);
                } else {
                    const existingMessage = e.target.parentNode.querySelector('.validation-message');
                    if (existingMessage) {
                        existingMessage.remove();
                    }
                    e.target.classList.remove('is-valid', 'is-invalid');
                }
            });
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    window.validationHelper = new ValidationHelper();
    window.validationHelper.setupAutoValidation();
});

if (typeof $ !== 'undefined') {
    $(document).ready(() => {
        if (!window.validationHelper) {
            window.validationHelper = new ValidationHelper();
            window.validationHelper.setupAutoValidation();
        }
    });
}