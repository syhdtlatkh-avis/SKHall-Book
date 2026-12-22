document.addEventListener('DOMContentLoaded', () => {
    // --- Element Caching ---
    // Caches frequently accessed DOM elements related to the confirmation popup.
    const addHallForm = document.getElementById('addHallForm');
    const confOverlay = document.getElementById('confirmationOverlay');
    const confTitle = document.getElementById('confirmationTitle');
    const confLogContainer = document.getElementById('changeLogContainer');
    const closeConfBtn = document.getElementById('closeConfirmationBtn');
    const confBackBtn = document.getElementById('confirmationBackBtn');
    const confConfirmBtn = document.getElementById('confirmationConfirmBtn');

    /**
     * Helper to show validation message on an input element.
     */
    function showError(input, message) {
        input.setCustomValidity(message);
        input.reportValidity();
        // Clear error immediately when user starts typing/correcting
        input.addEventListener('input', () => input.setCustomValidity(''), { once: true });
    }

    // --- Step Validation ---
    /**
     * Validates the current step before allowing the user to proceed to the next.
     * @param {number} nextStep - The step the user is trying to navigate to.
     * @returns {boolean} - True if validation passes, false otherwise.
     */
    window.validateStep = function(nextStep) {
        // Validation for moving from Step 1 to Step 2
        if (nextStep === 2) {
            const typeRadio = document.querySelector('input[name="vendor_type"]:checked');
            
            if (!typeRadio) { 
                // Show error on the first radio button
                const firstRadio = document.getElementById('vendor_existing_radio');
                showError(firstRadio, "Please select a vendor source.");
                return false; 
            }

            const type = typeRadio.value;
            
            if (type === 'existing') {
                const vendorSelect = document.getElementById('existing_vendor');
                if (!vendorSelect.value) { 
                    showError(vendorSelect, "Please select a vendor."); 
                    return false; 
                }
            } else if (type === 'new') {
                const compName = document.getElementById('company_name');
                const phone = document.getElementById('phone_number');
                
                if (!compName.value.trim()) { showError(compName, "Company Name is required."); return false; }
                if (!phone.value.trim()) { showError(phone, "Phone Number is required."); return false; }
            }
        }
        // Validation for moving from Step 2 to Step 3
        if (nextStep === 3) {
            const hallName = document.getElementById('hall_name');
            const price = document.getElementById('price_per_day');
            const address = document.getElementById('address');

            if (!hallName.value.trim()) { 
                showError(hallName, "Hall Name is required."); 
                return false; 
            }
            if (!price.value) { 
                showError(price, "Price Per Day is required."); 
                return false; 
            }
            if (!address.value.trim()) { 
                showError(address, "Address is required."); 
                return false; 
            }
        }
        return true; // Validation passed
    };

    // --- Confirmation Logic ---
    // Manages the confirmation overlay that shows a summary of changes.

    /**
     * Closes the confirmation overlay.
     */
    function closeConfirmation() {
        if (!confOverlay) return;
        confOverlay.classList.remove('show');
        setTimeout(() => { confOverlay.style.display = 'none'; }, 300);
    }

    // Add event listeners to the close and back buttons.
    if (closeConfBtn) closeConfBtn.addEventListener('click', closeConfirmation);
    if (confBackBtn) confBackBtn.addEventListener('click', closeConfirmation);

    // Add event listener to the final confirm button.
    if (confConfirmBtn) {
        confConfirmBtn.addEventListener('click', () => {
            // Add the trigger button name for PHP isset check
            const hiddenBtn = document.createElement('input');
            hiddenBtn.type = 'hidden';
            hiddenBtn.name = 'save_hall_btn';
            hiddenBtn.value = 'true';
            addHallForm.appendChild(hiddenBtn);
            
            // Submit the form to admin-hall-man.php
            addHallForm.submit();
        });
    }

    /**
     * Creates the HTML for a single item in the change log.
     * @param {string} field - The name of the field that changed (e.g., "Hall Name").
     * @param {string} newValue - The new value of the field.
     * @returns {string} - The HTML string for the change item.
     */
    function createChangeItem(field, newValue) {
        return `<div class="change-item">
                    <div class="change-item-header">${field}</div>
                    <div class="change-item-body">
                        <div class="change-value change-new-value">${newValue || '(Not set)'}</div>
                    </div>
                </div>`;
    }

    /**
     * Compares new and old data, generates a change log, and displays the confirmation overlay.
     * @param {object} newData - The current data from the form.
     * @param {object|null} oldData - The original data from when the form was opened (null for new halls).
     */
    function displayConfirmation(newData, oldData) {
        if (!confOverlay || !confTitle || !confLogContainer) return;

        const isEdit = oldData !== null;
        confTitle.textContent = isEdit ? "Confirm Hall Edit" : "Confirm New Hall";
        confLogContainer.innerHTML = '';
        let changesHTML = '';

        // --- Vendor Comparison ---
        let newVendorName = '';
        if (newData.vendor_type === 'existing') {
            const vendorSelect = document.getElementById('existing_vendor');
            newVendorName = (vendorSelect && vendorSelect.value) ? vendorSelect.options[vendorSelect.selectedIndex].text : '(Not Selected)';
        } else {
            newVendorName = newData.company_name || '(Not Set)';
        }
        // Show if it's a new hall, or if the vendor name has changed during an edit.
        if (!isEdit || (isEdit && newVendorName.trim() !== (oldData.company_name || '').trim())) {
            changesHTML += createChangeItem('Vendor', newVendorName);
        }

        // --- Text Fields Comparison ---
        const fieldMap = { hall_name: 'Hall Name', price_per_day: 'Price Per Day', description: 'Description', address: 'Address', latitude: 'Latitude', longitude: 'Longitude' };
        for (const key in fieldMap) {
            const newV = newData[key] || '';
            // Show if it's a new hall, or if the field value has changed during an edit.
            if (!isEdit || (isEdit && String(newV).trim() !== (oldData[key] || '').trim())) {
                changesHTML += createChangeItem(fieldMap[key], newV || '(Not Set)');
            }
        }

        // --- Image Comparison ---
        const newImages = newData.images || [];
        const oldImages = isEdit ? (oldData.images || []) : [];

        if (isEdit) {
            // Find images that are in the new list but not the old one.
            const addedImages = newImages.filter(img => !oldImages.includes(img));
            // Find images that were in the old list but not the new one.
            const removedImages = oldImages.filter(img => !newImages.includes(img));

            if (addedImages.length > 0) {
                const addedImgHTML = addedImages.map(src => `<img src="${src}" referrerpolicy="no-referrer" class="preview-thumb" onclick="openImageViewer('${src}')" title="Click to enlarge">`).join('');
                changesHTML += `<div class="change-item">
                    <div class="change-item-header">Added Images</div>
                    <div class="change-item-body"><div class="change-value change-new-value"><div class="image-preview">${addedImgHTML}</div></div></div>
                </div>`;
            }
            if (removedImages.length > 0) {
                const removedImgHTML = removedImages.map(src => `<img src="${src}" referrerpolicy="no-referrer" class="preview-thumb" onclick="openImageViewer('${src}')" title="Click to enlarge">`).join('');
                changesHTML += `<div class="change-item">
                    <div class="change-item-header">Removed Images</div>
                    <div class="change-item-body"><div class="change-value change-old-value"><div class="image-preview">${removedImgHTML}</div></div></div>
                </div>`;
            }
        } else if (newImages.length > 0) { // For new halls, just show all added images.
            const newImgHTML = newImages.map(src => `<img src="${src}" referrerpolicy="no-referrer" class="preview-thumb" onclick="openImageViewer('${src}')" title="Click to enlarge">`).join('');
            changesHTML += `<div class="change-item">
                <div class="change-item-header">Images</div>
                <div class="change-item-body"><div class="change-value change-new-value"><div class="image-preview">${newImgHTML}</div></div></div>
            </div>`;
        }

        // Display the generated HTML or a "No changes" message.
        confLogContainer.innerHTML = changesHTML || '<p>No changes detected.</p>';
        
        // Show the confirmation overlay.
        confOverlay.style.display = 'flex';
        void confOverlay.offsetWidth;
        confOverlay.classList.add('show');
    }

    // --- Form Submission ---
    // This is the initial submission that triggers the confirmation process.
    if (addHallForm) {
        addHallForm.addEventListener('submit', (e) => {
            e.preventDefault(); // Prevent the form from actually submitting to the server yet.
            const formData = new FormData(addHallForm);
            const dataObject = Object.fromEntries(formData.entries());

            // Get image URLs from the preview container, as they are not part of the form data.
            const imagePreviewContainer = document.getElementById('image_preview');
            const imageNodes = imagePreviewContainer.querySelectorAll('.preview-thumb');
            dataObject.images = Array.from(imageNodes).map(img => img.src);

            // Store the form data for the final submission.
            pendingHallData = { formData: formData };

            // Display the confirmation screen.
            displayConfirmation(dataObject, originalEditData);
        });
    }
});