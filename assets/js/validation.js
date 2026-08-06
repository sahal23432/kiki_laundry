class FormValidator {
    constructor(formId, rules) {
        this.form = document.getElementById(formId);
        this.rules = rules;
        this.errors = {};
        
        if (this.form) {
            this.form.setAttribute('novalidate', true);
        }
    }

    validate() {
        if (!this.form) return false;
        
        this.clearErrors();
        let isValid = true;

        for (const [fieldName, fieldRules] of Object.entries(this.rules)) {
            const field = this.form.elements[fieldName];
            if (!field) continue;

            const value = field.value.trim();

            if (fieldRules.required && !value) {
                this.addError(fieldName, 'Field ini wajib diisi.');
                isValid = false;
                continue;
            }

            if (value) {
                if (fieldRules.email && !this.isValidEmail(value)) {
                    this.addError(fieldName, 'Format email tidak valid.');
                    isValid = false;
                }

                if (fieldRules.minLength && value.length < fieldRules.minLength) {
                    this.addError(fieldName, `Minimal ${fieldRules.minLength} karakter.`);
                    isValid = false;
                }

                if (fieldRules.maxLength && value.length > fieldRules.maxLength) {
                    this.addError(fieldName, `Maksimal ${fieldRules.maxLength} karakter.`);
                    isValid = false;
                }

                if (fieldRules.match) {
                    const matchField = this.form.elements[fieldRules.match];
                    if (matchField && value !== matchField.value) {
                        this.addError(fieldName, 'Nilai tidak cocok.');
                        isValid = false;
                    }
                }

                if (fieldRules.phone && !this.isValidPhone(value)) {
                    this.addError(fieldName, 'Format nomor telepon tidak valid.');
                    isValid = false;
                }
            }
        }

        if (!isValid) {
            this.renderErrors();
        }

        return isValid;
    }

    addError(fieldName, message) {
        if (!this.errors[fieldName]) {
            this.errors[fieldName] = message;
        }
    }

    renderErrors() {
        for (const [fieldName, message] of Object.entries(this.errors)) {
            const field = this.form.elements[fieldName];
            if (!field) continue;

            const errorElement = field.parentElement.querySelector('.form-error');
            if (errorElement) {
                errorElement.textContent = message;
                errorElement.style.display = 'block';
            } else {
                const newError = document.createElement('div');
                newError.className = 'form-error';
                newError.textContent = message;
                newError.style.display = 'block';
                field.parentElement.appendChild(newError);
            }
            
            field.style.borderColor = 'var(--primary)';
        }
    }

    clearErrors() {
        this.errors = {};
        const errorElements = this.form.querySelectorAll('.form-error');
        errorElements.forEach(el => {
            el.textContent = '';
            el.style.display = 'none';
        });

        const inputs = this.form.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.style.borderColor = '';
        });
    }

    isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    isValidPhone(phone) {
        const re = /^[0-9+\-\s()]{9,15}$/;
        return re.test(phone);
    }
}

// Export to window if modules are not used
window.FormValidator = FormValidator;
