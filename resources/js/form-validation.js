/**
 * Form Validation Library
 * Provides real-time client-side validation with user-friendly feedback
 */

class FormValidator {
    constructor(formSelector, rules = {}, options = {}) {
        this.form = document.querySelector(formSelector);
        if (!this.form) return;

        this.rules = rules;
        this.options = {
            errorClass: 'border-red-500 focus:border-red-500 focus:ring-red-500',
            successClass: 'border-green-500 focus:border-green-500 focus:ring-green-500',
            errorMessageClass: 'mt-1 text-sm text-red-600',
            validateOnBlur: true,
            validateOnInput: true,
            showSuccessState: true,
            ...options
        };

        this.errors = {};
        this.init();
    }

    init() {
        // Add novalidate to use custom validation
        this.form.setAttribute('novalidate', 'true');

        // Bind events
        this.form.addEventListener('submit', (e) => this.handleSubmit(e));

        // Real-time validation
        Object.keys(this.rules).forEach(fieldName => {
            const field = this.form.querySelector(`[name="${fieldName}"]`);
            if (!field) return;

            if (this.options.validateOnBlur) {
                field.addEventListener('blur', () => this.validateField(fieldName));
            }

            if (this.options.validateOnInput) {
                field.addEventListener('input', () => this.validateField(fieldName));
                field.addEventListener('change', () => this.validateField(fieldName));
            }
        });
    }

    handleSubmit(e) {
        const isValid = this.validateAll();
        
        if (!isValid) {
            e.preventDefault();
            this.scrollToFirstError();
            this.showFormError();
        }

        return isValid;
    }

    validateAll() {
        let isValid = true;
        
        Object.keys(this.rules).forEach(fieldName => {
            if (!this.validateField(fieldName)) {
                isValid = false;
            }
        });

        return isValid;
    }

    validateField(fieldName) {
        const field = this.form.querySelector(`[name="${fieldName}"]`);
        if (!field) return true;

        const rules = this.rules[fieldName];
        const value = this.getFieldValue(field);
        let error = null;

        // Process each rule
        for (const rule of rules) {
            error = this.checkRule(rule, value, field);
            if (error) break;
        }

        // Update UI
        this.updateFieldUI(field, fieldName, error);

        return !error;
    }

    getFieldValue(field) {
        if (field.type === 'checkbox') {
            return field.checked;
        }
        if (field.type === 'file') {
            return field.files;
        }
        return field.value.trim();
    }

    checkRule(rule, value, field) {
        const { type, message, ...params } = rule;

        switch (type) {
            case 'required':
                if (!value || (typeof value === 'string' && value === '')) {
                    return message || 'This field is required.';
                }
                break;

            case 'email':
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (value && !emailRegex.test(value)) {
                    return message || 'Please enter a valid email address.';
                }
                break;

            case 'minLength':
                if (value && value.length < params.min) {
                    return message || `Must be at least ${params.min} characters.`;
                }
                break;

            case 'maxLength':
                if (value && value.length > params.max) {
                    return message || `Must not exceed ${params.max} characters.`;
                }
                break;

            case 'min':
                if (value && parseFloat(value) < params.value) {
                    return message || `Must be at least ${params.value}.`;
                }
                break;

            case 'max':
                if (value && parseFloat(value) > params.value) {
                    return message || `Must not exceed ${params.value}.`;
                }
                break;

            case 'numeric':
                if (value && isNaN(parseFloat(value))) {
                    return message || 'Please enter a valid number.';
                }
                break;

            case 'integer':
                if (value && !Number.isInteger(parseFloat(value))) {
                    return message || 'Please enter a whole number.';
                }
                break;

            case 'pattern':
                if (value && !params.regex.test(value)) {
                    return message || 'Invalid format.';
                }
                break;

            case 'match':
                const matchField = this.form.querySelector(`[name="${params.field}"]`);
                if (matchField && value !== matchField.value) {
                    return message || `Must match ${params.field}.`;
                }
                break;

            case 'date':
                if (value && isNaN(Date.parse(value))) {
                    return message || 'Please enter a valid date.';
                }
                break;

            case 'futureDate':
                if (value) {
                    const inputDate = new Date(value);
                    const now = new Date();
                    if (inputDate < now) {
                        return message || 'Date must be in the future.';
                    }
                }
                break;

            case 'custom':
                if (params.validate && !params.validate(value, field)) {
                    return message || 'Invalid value.';
                }
                break;
        }

        return null;
    }

    updateFieldUI(field, fieldName, error) {
        // Remove existing error message
        const existingError = field.parentElement.querySelector('.js-validation-error');
        if (existingError) {
            existingError.remove();
        }

        // Remove existing classes
        field.classList.remove(...this.options.errorClass.split(' '));
        field.classList.remove(...this.options.successClass.split(' '));

        if (error) {
            // Add error state
            field.classList.add(...this.options.errorClass.split(' '));
            
            // Add error message
            const errorElement = document.createElement('p');
            errorElement.className = `js-validation-error ${this.options.errorMessageClass}`;
            errorElement.textContent = error;
            errorElement.setAttribute('role', 'alert');
            field.parentElement.appendChild(errorElement);

            this.errors[fieldName] = error;
        } else if (this.options.showSuccessState && this.getFieldValue(field)) {
            // Add success state
            field.classList.add(...this.options.successClass.split(' '));
            delete this.errors[fieldName];
        } else {
            delete this.errors[fieldName];
        }
    }

    scrollToFirstError() {
        const firstError = this.form.querySelector(`.${this.options.errorClass.split(' ')[0]}`);
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstError.focus();
        }
    }

    showFormError() {
        // Remove existing form-level error
        const existingFormError = this.form.querySelector('.js-form-error');
        if (existingFormError) {
            existingFormError.remove();
        }

        // Add form-level error message
        const errorCount = Object.keys(this.errors).length;
        if (errorCount > 0) {
            const formError = document.createElement('div');
            formError.className = 'js-form-error bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4';
            formError.setAttribute('role', 'alert');
            formError.innerHTML = `
                <strong class="font-bold">Please fix the following errors:</strong>
                <ul class="list-disc list-inside mt-2">
                    ${Object.values(this.errors).map(err => `<li>${err}</li>`).join('')}
                </ul>
            `;
            this.form.insertBefore(formError, this.form.firstChild);
        }
    }

    // Add a single field rule dynamically
    addRule(fieldName, rule) {
        if (!this.rules[fieldName]) {
            this.rules[fieldName] = [];
        }
        this.rules[fieldName].push(rule);
    }

    // Clear all errors
    clearErrors() {
        this.errors = {};
        this.form.querySelectorAll('.js-validation-error, .js-form-error').forEach(el => el.remove());
        this.form.querySelectorAll('input, select, textarea').forEach(field => {
            field.classList.remove(...this.options.errorClass.split(' '));
            field.classList.remove(...this.options.successClass.split(' '));
        });
    }

    // Reset form
    reset() {
        this.clearErrors();
        this.form.reset();
    }
}

// Export for module systems
if (typeof module !== 'undefined' && module.exports) {
    module.exports = FormValidator;
}

// Make available globally
window.FormValidator = FormValidator;

