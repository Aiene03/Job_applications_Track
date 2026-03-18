/**
 * Job Application Tracker - Main JavaScript
 * Handles interactivity and client-side functionality
 */

(function() {
    'use strict';

    // ============================================
    // DOM Ready
    // ============================================
    document.addEventListener('DOMContentLoaded', function() {
        initTheme();
        initTabs();
        initDropdowns();
        initPasswordToggles();
        initFlashMessages();
        initFormValidation();
    });

    // ============================================
    // Dark Mode / Theme Toggle
    // ============================================
    function initTheme() {
        // Check for saved theme preference or system preference
        const savedTheme = localStorage.getItem('theme');
        const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

        if (savedTheme) {
            document.documentElement.setAttribute('data-theme', savedTheme);
        } else if (systemPrefersDark) {
            document.documentElement.setAttribute('data-theme', 'dark');
        }

        // Listen for system theme changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem('theme')) {
                document.documentElement.setAttribute('data-theme', e.matches ? 'dark' : 'light');
            }
        });
    }

    window.toggleTheme = function() {
        const currentTheme = document.documentElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
    };

    // ============================================
    // Tab Navigation
    // ============================================
    function initTabs() {
        const tabTriggers = document.querySelectorAll('.tab-trigger');
        const tabPanels = document.querySelectorAll('.tab-panel');

        tabTriggers.forEach(trigger => {
            trigger.addEventListener('click', function() {
                const tabId = this.dataset.tab;

                // Update active trigger
                tabTriggers.forEach(t => t.classList.remove('active'));
                this.classList.add('active');

                // Update active panel
                tabPanels.forEach(panel => {
                    panel.classList.remove('active');
                    if (panel.id === tabId) {
                        panel.classList.add('active');
                    }
                });
            });
        });
    }

    // ============================================
    // Dropdown Menus
    // ============================================
    function initDropdowns() {
        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            const dropdowns = document.querySelectorAll('.dropdown-menu.show');
            dropdowns.forEach(dropdown => {
                const parent = dropdown.closest('.dropdown');
                if (parent && !parent.contains(e.target)) {
                    dropdown.classList.remove('show');
                }
            });
        });
    }

    // Toggle dropdown visibility
    window.toggleDropdown = function(dropdownId) {
        const dropdown = document.getElementById(dropdownId);
        if (!dropdown) return;

        const menu = dropdown.querySelector('.dropdown-menu');
        if (!menu) return;

        // Close all other dropdowns
        document.querySelectorAll('.dropdown-menu.show').forEach(m => {
            if (m !== menu) {
                m.classList.remove('show');
            }
        });

        // Toggle current dropdown
        menu.classList.toggle('show');
    };

    // ============================================
    // Password Visibility Toggle
    // ============================================
    function initPasswordToggles() {
        // Already handled by inline onclick handlers
    }

    window.togglePassword = function(inputId) {
        const input = document.getElementById(inputId);
        const wrapper = input.closest('.password-input-wrapper');
        const eyeIcon = wrapper.querySelector('.eye-icon');
        const eyeOffIcon = wrapper.querySelector('.eye-off-icon');

        if (input.type === 'password') {
            input.type = 'text';
            eyeIcon.classList.add('hidden');
            eyeOffIcon.classList.remove('hidden');
        } else {
            input.type = 'password';
            eyeIcon.classList.remove('hidden');
            eyeOffIcon.classList.add('hidden');
        }
    };

    // ============================================
    // Password Validation (Registration)
    // ============================================
    window.validatePassword = function() {
        const password = document.getElementById('password');
        if (!password) return;

        const value = password.value;
        const requirements = document.getElementById('passwordRequirements');

        // Show requirements once user starts typing
        if (value.length > 0) {
            requirements.style.display = 'block';
        }

        // Check requirements
        const reqLength = document.getElementById('reqLength');
        const reqLetter = document.getElementById('reqLetter');
        const reqNumber = document.getElementById('reqNumber');

        // Length check
        if (value.length >= 6) {
            reqLength.classList.add('met');
        } else {
            reqLength.classList.remove('met');
        }

        // Letter check
        if (/[a-zA-Z]/.test(value)) {
            reqLetter.classList.add('met');
        } else {
            reqLetter.classList.remove('met');
        }

        // Number check
        if (/\d/.test(value)) {
            reqNumber.classList.add('met');
        } else {
            reqNumber.classList.remove('met');
        }

        // Also validate password match if confirm field has value
        const confirmPassword = document.getElementById('confirm_password');
        if (confirmPassword && confirmPassword.value.length > 0) {
            validatePasswordMatch();
        }

        updateSubmitButton();
    };

    window.validatePasswordMatch = function() {
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');
        const matchIndicator = document.getElementById('passwordMatch');
        const matchText = document.getElementById('passwordMatchText');

        if (!password || !confirmPassword || !matchIndicator) return;

        if (confirmPassword.value.length > 0) {
            matchIndicator.style.display = 'flex';

            if (password.value === confirmPassword.value) {
                matchIndicator.classList.add('met');
                matchText.textContent = 'Passwords match';
            } else {
                matchIndicator.classList.remove('met');
                matchIndicator.style.color = 'var(--destructive)';
                matchText.textContent = 'Passwords do not match';
            }
        } else {
            matchIndicator.style.display = 'none';
        }

        updateSubmitButton();
    };

    function updateSubmitButton() {
        const submitBtn = document.getElementById('submitBtn');
        if (!submitBtn) return;

        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');

        if (!password || !confirmPassword) return;

        const value = password.value;
        const isLengthValid = value.length >= 6;
        const hasLetter = /[a-zA-Z]/.test(value);
        const hasNumber = /\d/.test(value);
        const passwordsMatch = password.value === confirmPassword.value && confirmPassword.value.length > 0;

        const isValid = isLengthValid && hasLetter && hasNumber && passwordsMatch;

        submitBtn.disabled = !isValid;
    }

    // ============================================
    // Flash Messages
    // ============================================
    function initFlashMessages() {
        const flashAlert = document.getElementById('flashAlert');
        if (flashAlert) {
            // Auto-dismiss after 5 seconds
            setTimeout(function() {
                flashAlert.style.opacity = '0';
                flashAlert.style.transition = 'opacity 0.3s ease';
                setTimeout(function() {
                    flashAlert.remove();
                }, 300);
            }, 5000);
        }
    }

    // ============================================
    // Form Validation
    // ============================================
    function initFormValidation() {
        // Application form validation
        const applicationForm = document.querySelector('form[action*="applications/store"], form[action*="applications/update"]');

        if (applicationForm) {
            applicationForm.addEventListener('submit', function(e) {
                const errors = validateApplicationForm(this);

                if (errors.length > 0) {
                    e.preventDefault();
                    showFormErrors(errors);
                    return false;
                }

                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner"></span> Saving...';
                }
            });

            // Real-time validation on blur
            const requiredFields = applicationForm.querySelectorAll('#company, #position');
            requiredFields.forEach(field => {
                field.addEventListener('blur', function() {
                    validateField(this);
                });
                field.addEventListener('input', function() {
                    clearFieldError(this);
                });
            });

            // Email validation
            const emailField = applicationForm.querySelector('#contact_email');
            if (emailField) {
                emailField.addEventListener('blur', function() {
                    if (this.value && !isValidEmail(this.value)) {
                        showFieldError(this, 'Please enter a valid email address');
                    }
                });
                emailField.addEventListener('input', function() {
                    clearFieldError(this);
                });
            }

            // URL validation
            const urlField = applicationForm.querySelector('#job_url');
            if (urlField) {
                urlField.addEventListener('blur', function() {
                    if (this.value && !isValidUrl(this.value)) {
                        showFieldError(this, 'Please enter a valid URL (starting with http:// or https://)');
                    }
                });
                urlField.addEventListener('input', function() {
                    clearFieldError(this);
                });
            }
        }

        // Generic form submit handling
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            if (form !== applicationForm) {
                form.addEventListener('submit', function(e) {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn && !submitBtn.disabled) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<span class="spinner"></span> Processing...';
                    }
                });
            }
        });
    }

    function validateApplicationForm(form) {
        const errors = [];

        const company = form.querySelector('#company');
        const position = form.querySelector('#position');
        const appliedDate = form.querySelector('#applied_date');
        const contactEmail = form.querySelector('#contact_email');
        const jobUrl = form.querySelector('#job_url');

        // Company validation
        if (!company.value.trim()) {
            errors.push('Company name is required.');
            showFieldError(company, 'Company name is required');
        } else if (company.value.trim().length < 2) {
            errors.push('Company name must be at least 2 characters.');
            showFieldError(company, 'Must be at least 2 characters');
        }

        // Position validation
        if (!position.value.trim()) {
            errors.push('Position/Job title is required.');
            showFieldError(position, 'Position is required');
        } else if (position.value.trim().length < 2) {
            errors.push('Position must be at least 2 characters.');
            showFieldError(position, 'Must be at least 2 characters');
        }

        // Applied date validation
        if (appliedDate && !appliedDate.value) {
            errors.push('Applied date is required.');
            showFieldError(appliedDate, 'Applied date is required');
        }

        // Email validation (optional field)
        if (contactEmail && contactEmail.value && !isValidEmail(contactEmail.value)) {
            errors.push('Please enter a valid email address.');
            showFieldError(contactEmail, 'Invalid email address');
        }

        // URL validation (optional field)
        if (jobUrl && jobUrl.value && !isValidUrl(jobUrl.value)) {
            errors.push('Please enter a valid URL.');
            showFieldError(jobUrl, 'Invalid URL format');
        }

        return errors;
    }

    function validateField(field) {
        const value = field.value.trim();

        if (!value) {
            showFieldError(field, 'This field is required');
            return false;
        } else if (value.length < 2) {
            showFieldError(field, 'Must be at least 2 characters');
            return false;
        }

        clearFieldError(field);
        return true;
    }

    function showFieldError(field, message) {
        clearFieldError(field);
        field.classList.add('input-error');

        const errorDiv = document.createElement('div');
        errorDiv.className = 'field-error-message';
        errorDiv.textContent = message;

        field.parentNode.appendChild(errorDiv);
    }

    function clearFieldError(field) {
        field.classList.remove('input-error');
        const existingError = field.parentNode.querySelector('.field-error-message');
        if (existingError) {
            existingError.remove();
        }
    }

    function showFormErrors(errors) {
        // Remove existing error alert
        const existingAlert = document.querySelector('.form-error-alert');
        if (existingAlert) {
            existingAlert.remove();
        }

        // Create error alert
        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-error form-error-alert';
        alertDiv.innerHTML = `
            <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="15" x2="9" y1="9" y2="15"/>
                <line x1="9" x2="15" y1="9" y2="15"/>
            </svg>
            <div>
                <strong>Please fix the following errors:</strong><br>
                ${errors.join('<br>')}
            </div>
        `;

        // Insert at top of form
        const form = document.querySelector('form[action*="applications"]');
        if (form) {
            const cardContent = form.closest('.card-content');
            if (cardContent) {
                cardContent.insertBefore(alertDiv, cardContent.firstChild);
            }
        }

        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function isValidUrl(url) {
        try {
            const parsed = new URL(url);
            return parsed.protocol === 'http:' || parsed.protocol === 'https:';
        } catch {
            return false;
        }
    }

    // ============================================
    // Delete Confirmation Modal
    // ============================================
    window.confirmDelete = function(id, position, company) {
        const modal = document.getElementById('deleteModal');
        const description = document.getElementById('deleteModalDescription');
        const form = document.getElementById('deleteForm');

        if (!modal || !form) return;

        // Close any open dropdowns
        document.querySelectorAll('.dropdown-menu.show').forEach(m => {
            m.classList.remove('show');
        });

        description.textContent = `Are you sure you want to delete the application for ${position} at ${company}? This action cannot be undone.`;
        form.action = window.location.origin + '/job_Application/applications/delete/' + id;

        modal.classList.add('show');
    };

    window.closeDeleteModal = function() {
        const modal = document.getElementById('deleteModal');
        if (modal) {
            modal.classList.remove('show');
        }
    };

    // Close modal when clicking overlay
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal-overlay')) {
            e.target.classList.remove('show');
        }
    });

    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.show').forEach(modal => {
                modal.classList.remove('show');
            });
        }
    });

    // ============================================
    // AJAX Status Update
    // ============================================
    window.updateStatus = function(id, status) {
        fetch(window.location.origin + '/job_Application/applications/update-status/' + id, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': window.csrfToken
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Reload to show updated status
                window.location.reload();
            } else {
                alert(data.message || 'Failed to update status');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating the status');
        });
    };

    // ============================================
    // Search Form Auto-submit
    // ============================================
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        let debounceTimer;
        searchInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function() {
                // Only auto-submit if value changes significantly
                // Otherwise, let user click search button
            }, 500);
        });
    }

})();
