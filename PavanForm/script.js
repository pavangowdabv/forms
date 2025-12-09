// Wait for DOM to be fully loaded
$(document).ready(function() {
    
    // Get form element
    const form = $('#applicationForm');
    
    // Validation rules object
    const validationRules = {
        full_name: {
            required: true,
            message: 'Full name is required'
        },
        email: {
            required: true,
            pattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
            message: 'Please enter a valid email address'
        },
        phone: {
            required: true,
            pattern: /^\d{10}$/,
            message: 'Phone number must be exactly 10 digits'
        },
        dob: {
            required: true,
            message: 'Date of birth is required'
        },
        gender: {
            required: true,
            message: 'Please select a gender'
        },
        address1: {
            required: true,
            message: 'Address Line 1 is required'
        },
        city: {
            required: true,
            message: 'City is required'
        },
        state: {
            required: true,
            message: 'State is required'
        },
        pincode: {
            required: true,
            pattern: /^\d{6}$/,
            message: 'Pincode must be exactly 6 digits'
        },
        country: {
            required: true,
            message: 'Please select a country'
        },
        course: {
            required: true,
            message: 'Please select a course'
        },
        mode: {
            required: true,
            message: 'Please select a mode of study'
        },
        bio: {
            required: true,
            minLength: 20,
            message: 'Short bio must be at least 20 characters'
        }
    };
    
    /**
     * Show error message for a field using jQuery
     * @param {string} fieldName - Name/ID of the field
     * @param {string} message - Error message to display
     */
    function showError(fieldName, message) {
        const field = $('#' + fieldName);
        const errorSpan = field.siblings('.error-message');
        
        // Add error class to field
        field.addClass('error');
        
        // Show error message with fadeIn animation
        errorSpan.text(message).fadeIn(300);
    }
    
    /**
     * Remove error message for a field using jQuery
     * @param {string} fieldName - Name/ID of the field
     */
    function removeError(fieldName) {
        const field = $('#' + fieldName);
        const errorSpan = field.siblings('.error-message');
        
        // Remove error class from field
        field.removeClass('error');
        
        // Hide error message with fadeOut animation
        errorSpan.fadeOut(300, function() {
            $(this).text('');
        });
    }
    
    /**
     * Validate a single field using plain JavaScript
     * @param {string} fieldName - Name/ID of the field
     * @returns {boolean} - True if valid, false otherwise
     */
    function validateField(fieldName) {
        const rule = validationRules[fieldName];
        if (!rule) return true; // No validation rule, consider valid
        
        let isValid = true;
        let errorMessage = '';
        
        // Check for radio buttons (gender, mode)
        if (fieldName === 'gender' || fieldName === 'mode') {
            const checked = $('input[name="' + fieldName + '"]:checked').length > 0;
            if (rule.required && !checked) {
                isValid = false;
                errorMessage = rule.message;
            }
        }
        // Check for checkboxes (skills)
        else if (fieldName === 'skills') {
            const checked = $('input[name="skills[]"]:checked').length > 0;
            if (!checked) {
                isValid = false;
                errorMessage = 'Please select at least one skill';
            }
        }
        // Check for select dropdowns
        else if ($('#' + fieldName).is('select')) {
            const value = $('#' + fieldName).val();
            if (rule.required && (!value || value === '')) {
                isValid = false;
                errorMessage = rule.message;
            }
        }
        // Check for text inputs, email, tel, date, textarea
        else {
            const field = document.getElementById(fieldName);
            const value = field ? field.value.trim() : '';
            
            // Check required
            if (rule.required && value === '') {
                isValid = false;
                errorMessage = rule.message;
            }
            // Check pattern (email, phone, pincode)
            else if (rule.pattern && value !== '' && !rule.pattern.test(value)) {
                isValid = false;
                errorMessage = rule.message;
            }
            // Check minLength (bio)
            else if (rule.minLength && value.length < rule.minLength) {
                isValid = false;
                errorMessage = rule.message;
            }
        }
        
        // Show or remove error
        if (isValid) {
            removeError(fieldName);
        } else {
            showError(fieldName, errorMessage);
        }
        
        return isValid;
    }
    
    /**
     * Validate all form fields
     * @returns {boolean} - True if all fields are valid
     */
    function validateForm() {
        let isFormValid = true;
        
        // Validate each field
        for (const fieldName in validationRules) {
            if (!validateField(fieldName)) {
                isFormValid = false;
            }
        }
        
        // Validate skills separately
        const skillsChecked = $('input[name="skills[]"]:checked').length > 0;
        const skillsErrorSpan = $('input[name="skills[]"]').first().closest('.form-group').find('.error-message');
        if (!skillsChecked) {
            skillsErrorSpan.text('Please select at least one skill').fadeIn(300);
            $('input[name="skills[]"]').first().closest('.form-group').addClass('error-group');
            isFormValid = false;
        } else {
            skillsErrorSpan.fadeOut(300, function() {
                $(this).text('');
            });
            $('input[name="skills[]"]').first().closest('.form-group').removeClass('error-group');
        }
        
        return isFormValid;
    }
    
    // Add focus event listeners using jQuery
    // When user focuses on a field, remove its error
    $('input, select, textarea').on('focus', function() {
        const fieldId = $(this).attr('id');
        if (fieldId) {
            removeError(fieldId);
        }
    });
    
    // Add focus event for radio buttons
    $('input[type="radio"]').on('change', function() {
        const fieldName = $(this).attr('name');
        if (fieldName === 'gender' || fieldName === 'mode') {
            // Remove error from the form group
            $(this).closest('.form-group').find('.error-message').fadeOut(300);
            $(this).closest('.form-group').find('input').removeClass('error');
        }
    });
    
    // Add change event for checkboxes (skills)
    $('input[name="skills[]"]').on('change', function() {
        const checked = $('input[name="skills[]"]:checked').length > 0;
        if (checked) {
            const skillsErrorSpan = $(this).closest('.form-group').find('.error-message');
            skillsErrorSpan.fadeOut(300, function() {
                $(this).text('');
            });
            $(this).closest('.form-group').removeClass('error-group');
        }
    });
    
    // Add blur event listeners for real-time validation
    $('input[type="text"], input[type="email"], input[type="tel"], input[type="date"], select, textarea').on('blur', function() {
        const fieldId = $(this).attr('id');
        if (fieldId && validationRules[fieldId]) {
            validateField(fieldId);
        }
    });
    
    // Handle form submission using jQuery
    form.on('submit', function(e) {
        e.preventDefault(); // Prevent default form submission
        
        // Validate all fields
        if (!validateForm()) {
            // Scroll to first error
            $('html, body').animate({
                scrollTop: $('.error').first().offset().top - 100
            }, 500);
            return false;
        }
        
        // Show confirmation dialog using plain JavaScript
        const confirmed = confirm('Are you sure you want to submit the application?');
        
        if (confirmed) {
            // If confirmed, submit the form
            // Remove preventDefault by submitting programmatically
            this.submit();
        } else {
            // User cancelled, do nothing
            return false;
        }
    });
    
    // Handle reset button
    $('#resetBtn').on('click', function() {
        // Clear all error messages using jQuery
        $('.error-message').fadeOut(300, function() {
            $(this).text('');
        });
        
        // Remove error classes
        $('.error').removeClass('error');
        
        // Reset form (default behavior)
        form[0].reset();
    });
    
    // Add highlight effect on focus using jQuery
    $('input, select, textarea').on('focus', function() {
        $(this).css('border-color', '#667eea');
    });
    
    // Remove highlight on blur (if no error)
    $('input, select, textarea').on('blur', function() {
        if (!$(this).hasClass('error')) {
            $(this).css('border-color', '#ddd');
        }
    });
    
});

