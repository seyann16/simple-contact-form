document.addEventListener('DOMContentLoaded', function() {
    // Form validation enhancement
    const contactForm = document.querySelector('.contact-form')
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const subject = document.getElementById('subject').value.trim();
            const message = document.getElementById('message').value.trim();

            let errors = [];

            if (!name) errors.push('Name is required');
            if (!email) errors.push('Email is required');
            else if (!isValidEmail(email)) errors.push('Please enter a valid email');
            if (!subject) errors.push('Subject is required');
            if (!message) errors.push('Message is required');

            if (errors.length > 0) {
                e.preventDefault();
                alert('Please fix the following errors:\n' + errors.join('\n'));
            }
        });
    }

    // Real-time form validation
    const inputs = document.querySelectorAll('input, textarea');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
    });

    function validateField(field) {
        const value = field.value.trim();
        field.classList.remove('error');

        if (field.type === 'email' && value && !isValidEmail(value)) {
            field.classList.add('error');
            showFieldError(field, 'Please enter a valid email address');
        } else if (field.required && !value) {
            field.classList.add('error');
            showFieldError(field, 'This field is required');
        } else {
            hideFieldError(field);
        }
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function showFieldError(field, message) {
        hideFieldError(field);
        const errorDiv = document.createElement('div');
        errorDiv.className = 'field-error';
        errorDiv.style.color = '#dc3545';
        errorDiv.style.fontSize = '0.8rem';
        errorDiv.style.marginTop = '0.25rem';
        errorDiv.textContent = message;
        field.parentNode.appendChild(errorDiv);
    }

    function hideFieldError(field) {
        const existingError = field.parentNode.querySelector('.field-error');
        if (existingError) {
            existingError.remove();
        }
    }

    // Character counter for message field
    const messageField = document.getElementById('message');
    if (messageField) {
        const counter = document.createElement('div');
        counter.style.textAlign = 'right';
        counter.style.fontSize = '0.8rem';
        counter.style.color = '#666';
        counter.textContent = '0/1000 characters';
        messageField.parentNode.appendChild(counter);

        messageField.addEventListener('input', function() {
            const length = this.value.length;
            counter.textContent = `${length}/1000 characters`;
            if (length > 1000) {
                counter.style.color = '#dc3545';
            } else {
                counter.style.color = '#666';
            }
        });
    }
});