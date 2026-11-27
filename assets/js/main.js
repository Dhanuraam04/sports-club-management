/**
 * Apex Sports Club Management System - Interactive Frontend Scripts
 */
document.addEventListener('DOMContentLoaded', () => {
    initPasswordToggles();
    initFormValidation();
    initAutoDismissAlerts();
    initDeleteConfirmations();
    initCatalogFilters();
    initTableSearch();
    initCharCounters();
    initSmoothScroll();
    initRegistrationPreview();
    initAdminEditModals();
});

/**
 * 1. Password Visibility Toggle
 */
function initPasswordToggles() {
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            const icon = btn.querySelector('i');
            if (icon) {
                icon.classList.toggle('bi-eye', !isPassword);
                icon.classList.toggle('bi-eye-slash', isPassword);
            }
            btn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        });
    });
}

/**
 * 2. Client-side Bootstrap Form Validation + Password Match Check
 */
function initFormValidation() {
    const forms = document.querySelectorAll('.needs-validation');

    forms.forEach((form) => {
        const passwordInput = form.querySelector('#regPassword');
        const confirmInput = form.querySelector('#regConfirmPassword');

        const validatePasswordMatch = () => {
            if (!passwordInput || !confirmInput) return;
            if (confirmInput.value !== '' && passwordInput.value !== confirmInput.value) {
                confirmInput.setCustomValidity('Passwords do not match.');
            } else {
                confirmInput.setCustomValidity('');
            }
        };

        if (passwordInput && confirmInput) {
            passwordInput.addEventListener('input', validatePasswordMatch);
            confirmInput.addEventListener('input', validatePasswordMatch);
        }

        form.addEventListener('submit', (event) => {
            validatePasswordMatch();
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                showToast('Please check the highlighted fields before submitting.', 'danger');
            }
            form.classList.add('was-validated');
        });
    });
}

/**
 * 3. Auto-dismiss Flash Notifications after 5.5s
 */
function initAutoDismissAlerts() {
    document.querySelectorAll('.auto-dismiss-alert').forEach((alertEl) => {
        setTimeout(() => {
            if (window.bootstrap && bootstrap.Alert) {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alertEl);
                bsAlert.close();
            }
        }, 5500);
    });
}

/**
 * 4. Delete Confirmation (Uses Bootstrap Modal on Admin or Confirm Dialog)
 */
function initDeleteConfirmations() {
    const modalEl = document.getElementById('confirmDeleteModal');
    const modalMsgEl = document.getElementById('confirmDeleteMessage');
    const proceedBtn = document.getElementById('confirmDeleteProceed');
    let pendingForm = null;

    const modal = (modalEl && window.bootstrap) ? new bootstrap.Modal(modalEl) : null;

    if (proceedBtn) {
        proceedBtn.addEventListener('click', () => {
            if (pendingForm) {
                const formToSubmit = pendingForm;
                pendingForm = null;
                formToSubmit.submit();
            }
        });
    }

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const msg = form.getAttribute('data-confirm') || 'Are you sure you want to proceed?';
            if (modal && modalMsgEl) {
                event.preventDefault();
                pendingForm = form;
                modalMsgEl.textContent = msg;
                modal.show();
            } else if (!window.confirm(msg)) {
                event.preventDefault();
            }
        });
    });
}

/**
 * 5. Live Search & Category Filtering for Sports and Events Cards
 */
function initCatalogFilters() {
    const searchInput = document.getElementById('catalogSearch');
    const filterButtons = document.querySelectorAll('[data-filter-category]');
    const items = document.querySelectorAll('.filterable-item');
    const emptyState = document.getElementById('catalogEmptyState');

    if (!items.length) return;

    let activeCategory = 'all';

    const applyFilters = () => {
        const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
        let visibleCount = 0;

        items.forEach((item) => {
            const haystack = (item.getAttribute('data-search') || '').toLowerCase();
            const category = (item.getAttribute('data-category') || '').toLowerCase();

            const matchesQuery = query === '' || haystack.includes(query);
            const matchesCategory = activeCategory === 'all' || category === activeCategory;

            if (matchesQuery && matchesCategory) {
                item.classList.remove('d-none');
                visibleCount++;
            } else {
                item.classList.add('d-none');
            }
        });

        if (emptyState) {
            emptyState.classList.toggle('d-none', visibleCount > 0);
        }
    };

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            filterButtons.forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            activeCategory = (btn.getAttribute('data-filter-category') || 'all').toLowerCase();
            applyFilters();
        });
    });
}

/**
 * 6. Live Table Search for Admin & Dashboard Tables
 */
function initTableSearch() {
    document.querySelectorAll('[data-table-search]').forEach((input) => {
        const tableSelector = input.getAttribute('data-table-search');
        const table = document.querySelector(tableSelector);
        if (!table) return;

        const rows = table.querySelectorAll('tbody tr');
        input.addEventListener('input', () => {
            const term = input.value.trim().toLowerCase();
            rows.forEach((row) => {
                const text = row.textContent.toLowerCase();
                row.classList.toggle('d-none', term !== '' && !text.includes(term));
            });
        });
    });
}

/**
 * 7. Dynamic Character Counter for Textareas
 */
function initCharCounters() {
    document.querySelectorAll('[data-char-target]').forEach((textarea) => {
        const targetEl = document.getElementById(textarea.getAttribute('data-char-target'));
        if (!targetEl) return;

        const maxLen = textarea.getAttribute('maxlength') || '1000';
        const update = () => {
            targetEl.textContent = `${textarea.value.length} / ${maxLen} characters`;
        };
        textarea.addEventListener('input', update);
        update();
    });
}

/**
 * 8. Smooth Scroll to Top / Section Links
 */
function initSmoothScroll() {
    document.querySelectorAll('a.smooth-scroll').forEach((anchor) => {
        anchor.addEventListener('click', (event) => {
            const href = anchor.getAttribute('href');
            if (href === '#top') {
                event.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
    });
}

/**
 * 9. Dynamic Membership Plan Summary Preview on Registration Page
 */
function initRegistrationPreview() {
    const sportSelect = document.getElementById('sportSelect');
    const planSelect = document.getElementById('membershipTypeSelect');
    const summaryBox = document.getElementById('membershipSummaryPreview');

    if (!sportSelect || !planSelect || !summaryBox) return;

    const feeMap = {
        Monthly: '₹1,200 / month',
        Quarterly: '₹3,200 / quarter',
        Annual: '₹10,500 / year',
        Student: '₹6,000 / year (College ID)'
    };

    const updatePreview = () => {
        const sportOption = sportSelect.options[sportSelect.selectedIndex];
        const sportLabel = sportOption && sportOption.value ? sportOption.text : 'Select a sport';
        const plan = planSelect.value || 'Annual';
        const fee = feeMap[plan] || '';
        summaryBox.innerHTML = `
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">Selected Program</div>
                    <div class="fw-bold text-navy">${escapeHtml(sportLabel)} &bull; ${escapeHtml(plan)}</div>
                </div>
                <span class="badge bg-navy text-electric px-3 py-2">${escapeHtml(fee)}</span>
            </div>
        `;
    };

    sportSelect.addEventListener('change', updatePreview);
    planSelect.addEventListener('change', updatePreview);
    updatePreview();
}

/**
 * 10. Populate Admin Edit Modals Dynamically from Data Attributes
 */
function initAdminEditModals() {
    // Edit Sport Modal
    const editSportModal = document.getElementById('editSportModal');
    if (editSportModal) {
        editSportModal.addEventListener('show.bs.modal', (event) => {
            const btn = event.relatedTarget;
            if (!btn) return;
            document.getElementById('editSportId').value = btn.getAttribute('data-sport-id') || '';
            document.getElementById('editSportName').value = btn.getAttribute('data-sport-name') || '';
            document.getElementById('editSportDesc').value = btn.getAttribute('data-sport-desc') || '';
            document.getElementById('editSportFacilities').value = btn.getAttribute('data-sport-facilities') || '';
            document.getElementById('editSportCoach').value = btn.getAttribute('data-sport-coach') || '';
            document.getElementById('editSportSchedule').value = btn.getAttribute('data-sport-schedule') || '';
            document.getElementById('editSportImage').value = btn.getAttribute('data-sport-image') || '';
        });
    }

    // Edit Event Modal
    const editEventModal = document.getElementById('editEventModal');
    if (editEventModal) {
        editEventModal.addEventListener('show.bs.modal', (event) => {
            const btn = event.relatedTarget;
            if (!btn) return;
            document.getElementById('editEventId').value = btn.getAttribute('data-event-id') || '';
            document.getElementById('editEventName').value = btn.getAttribute('data-event-name') || '';
            document.getElementById('editEventSportId').value = btn.getAttribute('data-event-sport-id') || '';
            document.getElementById('editEventDate').value = btn.getAttribute('data-event-date') || '';
            document.getElementById('editEventVenue').value = btn.getAttribute('data-event-venue') || '';
            document.getElementById('editEventDesc').value = btn.getAttribute('data-event-desc') || '';
        });
    }

    // Edit Member Modal
    const editMemberModal = document.getElementById('editMemberModal');
    if (editMemberModal) {
        editMemberModal.addEventListener('show.bs.modal', (event) => {
            const btn = event.relatedTarget;
            if (!btn) return;
            document.getElementById('editMemberId').value = btn.getAttribute('data-user-id') || '';
            document.getElementById('editMemberName').value = btn.getAttribute('data-user-name') || '';
            document.getElementById('editMemberEmail').value = btn.getAttribute('data-user-email') || '';
            document.getElementById('editMemberPhone').value = btn.getAttribute('data-user-phone') || '';
            document.getElementById('editMemberDob').value = btn.getAttribute('data-user-dob') || '';
            document.getElementById('editMemberGender').value = btn.getAttribute('data-user-gender') || '';
            document.getElementById('editMemberAddress').value = btn.getAttribute('data-user-address') || '';
        });
    }
}

/**
 * Floating Toast Notification Helper
 */
function showToast(message, type = 'info') {
    let container = document.getElementById('dynamicToastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'dynamicToastContainer';
        container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        container.style.zIndex = '1090';
        document.body.appendChild(container);
    }

    const bgClass = type === 'danger' ? 'text-bg-danger' : (type === 'success' ? 'text-bg-success' : 'text-bg-dark');
    const toastEl = document.createElement('div');
    toastEl.className = `toast align-items-center ${bgClass} border-0`;
    toastEl.setAttribute('role', 'alert');
    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${escapeHtml(message)}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    `;
    container.appendChild(toastEl);

    if (window.bootstrap && bootstrap.Toast) {
        const toast = new bootstrap.Toast(toastEl, { delay: 3500 });
        toast.show();
        toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
    }
}

function escapeHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}
