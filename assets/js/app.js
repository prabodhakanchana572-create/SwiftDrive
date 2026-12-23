/**
 * SwiftDrive Rentals - Vanilla JavaScript (ES6)
 * Negombo, Sri Lanka
 */

document.addEventListener('DOMContentLoaded', () => {
    initSearchFormValidation();
    initBranchPicker();
    initDateValidationAndCalculation();
    initCategoryFilters();
    initDemoLoginButtons();
});

/**
 * Search Bar Date Validation (Blocks submission if return_date < pickup_date)
 * Displays a dismissible Bootstrap alert with clear feedback.
 */
function initSearchFormValidation() {
    const searchForm = document.getElementById('fleet_search_form');
    if (!searchForm) return;

    const pickupInput = document.getElementById('search_pickup_date');
    const returnInput = document.getElementById('search_return_date');
    const alertContainer = document.getElementById('search_alert_container');

    function showError(message) {
        if (!alertContainer) {
            alert(message);
            return;
        }
        alertContainer.innerHTML = `
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center shadow-sm rounded-3 mt-3 mb-0" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2 text-danger flex-shrink-0"></i>
                <div class="small fw-semibold flex-grow-1">${message}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        alertContainer.classList.remove('d-none');
        alertContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function clearError() {
        if (alertContainer) {
            alertContainer.innerHTML = '';
            alertContainer.classList.add('d-none');
        }
    }

    if (pickupInput && returnInput) {
        pickupInput.addEventListener('change', () => {
            if (returnInput.value && returnInput.value < pickupInput.value) {
                // Adjust return date to matching or day after
                returnInput.min = pickupInput.value;
            }
            clearError();
        });

        returnInput.addEventListener('change', clearError);
    }

    searchForm.addEventListener('submit', (e) => {
        if (!pickupInput || !returnInput) return;

        const pVal = pickupInput.value;
        const rVal = returnInput.value;

        if (!pVal || !rVal) {
            e.preventDefault();
            showError('Please select both a pick-up date and return date for your trip.');
            return false;
        }

        if (rVal < pVal) {
            e.preventDefault();
            showError('Invalid rental duration: Return date cannot be earlier than pick-up date. Please choose a valid date range.');
            return false;
        }

        clearError();
        return true;
    });
}

/**
 * Pickup & Return Branch Selector Radio Cards
 */
function initBranchPicker() {
    const branchBoxes = document.querySelectorAll('.branch-radio-box');
    const branchHiddenInput = document.getElementById('selected_branch_input');

    if (!branchBoxes.length) return;

    branchBoxes.forEach(box => {
        box.addEventListener('click', () => {
            branchBoxes.forEach(b => b.classList.remove('selected'));
            box.classList.add('selected');
            const branchValue = box.getAttribute('data-branch');
            if (branchHiddenInput) {
                branchHiddenInput.value = branchValue;
            }
        });
    });
}

/**
 * Booking Dates & Conflict Warning Calculation
 * Matches Figma mockup behavior where Toyota Corolla Axio triggers conflict for Jan 8-17 2027
 */
function initDateValidationAndCalculation() {
    const pickupInput = document.getElementById('pickup_date');
    const returnInput = document.getElementById('return_date');
    const vehicleIdInput = document.getElementById('vehicle_id');
    const conflictAlert = document.getElementById('conflict_alert');
    const conflictVehicleName = document.getElementById('conflict_vehicle_name');
    const totalDaysDisplay = document.getElementById('total_days_display');
    const totalCostDisplay = document.getElementById('total_cost_display');
    const submitBtn = document.getElementById('btn_submit_booking');

    if (!pickupInput || !returnInput) return;

    function checkDates() {
        const pickupVal = pickupInput.value;
        const returnVal = returnInput.value;
        const vehicleId = vehicleIdInput ? vehicleIdInput.value : '';

        if (!pickupVal || !returnVal) {
            if (conflictAlert) conflictAlert.classList.add('d-none');
            return;
        }

        const pDate = new Date(pickupVal);
        const rDate = new Date(returnVal);

        if (rDate <= pDate) {
            if (conflictAlert) {
                conflictAlert.classList.remove('d-none');
                if (conflictVehicleName) {
                    conflictVehicleName.innerText = 'Return date must be at least 1 day after pickup date.';
                }
            }
            if (submitBtn) submitBtn.disabled = true;
            return;
        }

        const diffTime = Math.abs(rDate - pDate);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

        if (totalDaysDisplay) {
            totalDaysDisplay.innerText = `${diffDays} Day${diffDays > 1 ? 's' : ''}`;
        }

        // Daily rate calculation
        const dailyRateEl = document.getElementById('vehicle_daily_rate');
        if (dailyRateEl && totalCostDisplay) {
            const dailyRate = parseFloat(dailyRateEl.value) || 0;
            const weeklyRate = parseFloat(document.getElementById('vehicle_weekly_rate')?.value || (dailyRate * 6));
            
            let total = 0;
            if (diffDays >= 7) {
                const weeks = Math.floor(diffDays / 7);
                const extraDays = diffDays % 7;
                total = (weeks * weeklyRate) + (extraDays * dailyRate);
            } else {
                total = diffDays * dailyRate;
            }
            totalCostDisplay.innerText = 'LKR ' + total.toLocaleString('en-US');
        }

        // Check simulated or live database collision:
        // Figma sample reserved date: 2027-01-08 to 2027-01-17 for Toyota Corolla Axio (id 2)
        // Also check if dates fall inside known busy reserved window
        const isToyotaAxio = (vehicleId === '2' || vehicleId === 'toyota-axio');
        const isConflict = isToyotaAxio && (
            (pDate <= new Date('2027-01-17') && rDate >= new Date('2027-01-08')) ||
            (pDate <= new Date('2026-12-30') && rDate >= new Date('2026-12-25'))
        );

        if (isConflict) {
            if (conflictAlert) {
                conflictAlert.classList.remove('d-none');
                const vName = document.getElementById('selected_vehicle_title')?.innerText || 'The Toyota Corolla Axio';
                const conflictMsg = conflictAlert.querySelector('.alert-text');
                if (conflictMsg) {
                    conflictMsg.innerText = `${vName} is already reserved for part of your trip. Choose different dates to continue.`;
                }
            }
            if (submitBtn) submitBtn.disabled = true;
        } else {
            if (conflictAlert) conflictAlert.classList.add('d-none');
            if (submitBtn) submitBtn.disabled = false;
        }
    }

    pickupInput.addEventListener('change', checkDates);
    returnInput.addEventListener('change', checkDates);
    
    // Run initial check
    checkDates();
}

/**
 * Filter fleet cars client-side for instant reactive tabs
 */
function initCategoryFilters() {
    const filterPills = document.querySelectorAll('.js-filter-pill');
    const vehicleCards = document.querySelectorAll('.js-vehicle-item');
    const countDisplay = document.getElementById('fleet_count_display');

    if (!filterPills.length || !vehicleCards.length) return;

    filterPills.forEach(pill => {
        pill.addEventListener('click', (e) => {
            e.preventDefault();
            filterPills.forEach(p => p.classList.remove('active'));
            pill.classList.add('active');

            const selectedCategory = pill.getAttribute('data-category');
            let visibleCount = 0;

            vehicleCards.forEach(card => {
                const cardCat = card.getAttribute('data-category');
                if (selectedCategory === 'all' || cardCat === selectedCategory) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (countDisplay) {
                countDisplay.innerText = `Showing ${visibleCount} vehicle${visibleCount !== 1 ? 's' : ''}`;
            }
        });
    });
}

/**
 * 1-Click Demo Login Autofill Helpers
 */
function initDemoLoginButtons() {
    const emailField = document.getElementById('login_email');
    const passField = document.getElementById('login_password');

    document.querySelectorAll('.js-demo-autofill').forEach(btn => {
        btn.addEventListener('click', () => {
            const email = btn.getAttribute('data-email');
            const pass = btn.getAttribute('data-pass');
            if (emailField && passField) {
                emailField.value = email;
                passField.value = pass;
            }
        });
    });
}
