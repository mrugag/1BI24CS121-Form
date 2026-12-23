$(document).ready(function () {
    const $form = $('#registrationForm');
    const $alertBox = $('#form-alert');
    const $alertDetail = $('#form-alert-detail');

    // Set max date on DOB picker to today
    const todayIso = new Date().toISOString().split('T')[0];
    $('#dob').attr('max', todayIso);

    /**
     * Show or clear an error message for a specific field.
     */
    function setFieldError(fieldId, message) {
        const $field = $('#' + fieldId);
        const $errorEl = $('#error-' + fieldId);

        if (message) {
            $field.removeClass('is-valid').addClass('is-invalid');
            $errorEl.text(message);
            return false;
        } else {
            $field.removeClass('is-invalid');
            if ($field.val() && String($field.val()).trim() !== '') {
                $field.addClass('is-valid');
            } else {
                $field.removeClass('is-valid');
            }
            $errorEl.text('');
            return true;
        }
    }

    /**
     * Validate Gender radio button group.
     */
    function validateGender() {
        const $checked = $('input[name="gender"]:checked');
        const $group = $('#gender-group');
        const $errorEl = $('#error-gender');

        if ($checked.length === 0) {
            $group.addClass('is-invalid');
            $errorEl.text('Please select your gender.');
            return false;
        }

        $group.removeClass('is-invalid');
        $errorEl.text('');
        return true;
    }

    /**
     * Validate Date of Birth (valid date, not in future, age 14-100).
     */
    function validateDob() {
        const val = $('#dob').val().trim();
        if (!val) {
            return setFieldError('dob', 'Date of birth is required.');
        }

        const parts = val.split('-');
        if (parts.length !== 3) {
            return setFieldError('dob', 'Please enter a valid date.');
        }

        const year = parseInt(parts[0], 10);
        const month = parseInt(parts[1], 10) - 1;
        const day = parseInt(parts[2], 10);
        const dobDate = new Date(year, month, day);

        if (
            Number.isNaN(dobDate.getTime()) ||
            dobDate.getFullYear() !== year ||
            dobDate.getMonth() !== month ||
            dobDate.getDate() !== day
        ) {
            return setFieldError('dob', 'Please enter a valid calendar date.');
        }

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        if (dobDate > today) {
            return setFieldError('dob', 'Date of birth cannot be in the future.');
        }

        let age = today.getFullYear() - dobDate.getFullYear();
        const monthDiff = today.getMonth() - dobDate.getMonth();
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dobDate.getDate())) {
            age--;
        }

        if (age < 14 || age > 100) {
            return setFieldError('dob', 'Applicant age must be between 14 and 100 years.');
        }

        return setFieldError('dob', '');
    }

    /**
     * Validate Email format.
     */
    function validateEmail() {
        const val = $('#email').val().trim();
        if (!val) {
            return setFieldError('email', 'Email address is required.');
        }
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
        if (!emailRegex.test(val)) {
            return setFieldError('email', 'Please enter a valid email address (e.g., name@example.com).');
        }
        return setFieldError('email', '');
    }

    /**
     * Validate Phone number (10-15 digits, optional leading +).
     */
    function validatePhone() {
        const val = $('#phone').val().trim();
        if (!val) {
            return setFieldError('phone', 'Phone number is required.');
        }
        const cleaned = val.replace(/[\s\-()]+/g, '');
        if (!/^\+?\d{10,15}$/.test(cleaned)) {
            return setFieldError('phone', 'Enter a valid 10 to 15 digit phone number.');
        }
        return setFieldError('phone', '');
    }

    /**
     * Validate PIN code (6 digits).
     */
    function validatePinCode() {
        const val = $('#pin_code').val().trim();
        if (!val) {
            return setFieldError('pin_code', 'PIN code is required.');
        }
        if (!/^\d{6}$/.test(val)) {
            return setFieldError('pin_code', 'PIN code must be exactly 6 digits.');
        }
        return setFieldError('pin_code', '');
    }

    /**
     * Validate generic text/select required field with optional min length.
     */
    function validateTextField(fieldId, label, minLength, maxLength) {
        const val = $('#' + fieldId).val().trim();
        if (!val) {
            return setFieldError(fieldId, label + ' is required.');
        }
        if (minLength && val.length < minLength) {
            return setFieldError(fieldId, label + ' must be at least ' + minLength + ' characters.');
        }
        if (maxLength && val.length > maxLength) {
            return setFieldError(fieldId, label + ' must not exceed ' + maxLength + ' characters.');
        }
        return setFieldError(fieldId, '');
    }

    /**
     * Validate optional text field for max length only.
     */
    function validateOptionalField(fieldId, label, maxLength) {
        const val = $('#' + fieldId).val().trim();
        if (maxLength && val.length > maxLength) {
            return setFieldError(fieldId, label + ' must not exceed ' + maxLength + ' characters.');
        }
        return setFieldError(fieldId, '');
    }

    /**
     * Run full form validation and return boolean.
     */
    function validateAll() {
        const checks = [
            validateTextField('full_name', 'Full Name', 2, 100),
            validateDob(),
            validateGender(),
            validateEmail(),
            validatePhone(),
            validateTextField('address', 'Street Address', 5, 300),
            validateTextField('city', 'City', 2, 100),
            validateTextField('state', 'State', 2, 100),
            validatePinCode(),
            validateTextField('institution', 'Institution / College Name', 2, 150),
            validateTextField('course', 'Course / Programme', 1, 100),
            validateTextField('department', 'Department', 1, 100),
            validateTextField('year_semester', 'Current Year / Semester', 1, 100),
            validateOptionalField('previous_qualification', 'Previous Qualification', 150),
            validateTextField('purpose', 'Purpose of Application', 1, 120),
            validateOptionalField('remarks', 'Remarks', 1000)
        ];

        const invalidCount = checks.filter(function (passed) {
            return !passed;
        }).length;

        if (invalidCount > 0) {
            $alertDetail.text('Found ' + invalidCount + ' field' + (invalidCount > 1 ? 's' : '') + ' requiring attention.');
            $alertBox.removeClass('hidden');
            return false;
        }

        $alertBox.addClass('hidden');
        return true;
    }

    // Real-time field validation on blur / change
    $('#full_name').on('blur input', function () {
        validateTextField('full_name', 'Full Name', 2, 100);
    });
    $('#dob').on('blur change', validateDob);
    $('input[name="gender"]').on('change', validateGender);
    $('#email').on('blur input', validateEmail);
    $('#phone').on('blur input', validatePhone);
    $('#address').on('blur input', function () {
        validateTextField('address', 'Street Address', 5, 300);
    });
    $('#city').on('blur input', function () {
        validateTextField('city', 'City', 2, 100);
    });
    $('#state').on('blur input', function () {
        validateTextField('state', 'State', 2, 100);
    });
    $('#pin_code').on('blur input', validatePinCode);
    $('#institution').on('blur input', function () {
        validateTextField('institution', 'Institution / College Name', 2, 150);
    });
    $('#course').on('blur change', function () {
        validateTextField('course', 'Course / Programme', 1, 100);
    });
    $('#department').on('blur change', function () {
        validateTextField('department', 'Department', 1, 100);
    });
    $('#year_semester').on('blur change', function () {
        validateTextField('year_semester', 'Current Year / Semester', 1, 100);
    });
    $('#previous_qualification').on('blur input', function () {
        validateOptionalField('previous_qualification', 'Previous Qualification', 150);
    });
    $('#purpose').on('blur change', function () {
        validateTextField('purpose', 'Purpose of Application', 1, 120);
    });
    $('#remarks').on('blur input', function () {
        validateOptionalField('remarks', 'Remarks', 1000);
    });

    // Form submission handler
    $form.on('submit', function (e) {
        if (!validateAll()) {
            e.preventDefault();
            const $firstInvalid = $form.find('.is-invalid').first();
            if ($firstInvalid.length) {
                $('html, body').animate(
                    { scrollTop: $firstInvalid.offset().top - 100 },
                    300
                );
                $firstInvalid.focus();
            }
        }
    });

    // Reset handler: clear all validation states and error messages
    $form.on('reset', function () {
        setTimeout(function () {
            $form.find('.is-invalid, .is-valid').removeClass('is-invalid is-valid');
            $form.find('.error-message').text('');
            $alertBox.addClass('hidden');
        }, 0);
    });
});
