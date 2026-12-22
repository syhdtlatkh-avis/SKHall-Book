// --- Global Variables ---
// These variables are shared between form.js and validation.js to manage form state.

let originalEditData = null; // Stores the initial data when editing a hall, to compare for changes.
let pendingHallData = null;  // Stores the form data that is ready for final submission after confirmation.
let currentStep = 1;         // Tracks the current step in the multi-step form.

document.addEventListener('DOMContentLoaded', () => {
    // --- Element Caching ---
    // Caches frequently accessed DOM elements to improve performance.
    const imagePreviewContainer = document.getElementById('image_preview');
    const fileInput = document.getElementById('hall_images');
    const urlInput = document.getElementById('image_url');
    const addUrlBtn = document.getElementById('add_url_btn');
    const imageViewerOverlay = document.getElementById('imageViewerOverlay');
    const fullScreenImage = document.getElementById('fullScreenImage');
    const closeImageViewerBtn = document.getElementById('closeImageViewerBtn');
    const viewerUrlInput = document.getElementById('viewerUrlInput');
    const copyUrlBtn = document.getElementById('copyUrlBtn');
    const viewerContentWrapper = document.querySelector('.viewer-content-wrapper');

    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const mapFrame = document.getElementById('step2MapFrame');

    const addHallBtn = document.querySelector('.add-hall-btn');
    const addHallOverlay = document.getElementById('addHallOverlay');
    const closeAddHallBtn = document.getElementById('closeAddHallBtn');
    const addHallForm = document.getElementById('addHallForm');
    const popupTitle = document.getElementById('popupTitle');
    const editHallIdInput = document.getElementById('edit_hall_id');

    // --- Image Preview & Viewer Logic ---
    // Manages the full-screen image viewer and the image previews in the form.

    /**
     * Opens the full-screen image viewer with a specific image.
     * @param {string} src - The URL of the image to display.
     */
    window.openImageViewer = function(src) {
        if (!imageViewerOverlay || !fullScreenImage || !viewerUrlInput) return;
        fullScreenImage.src = src;
        imageViewerOverlay.style.display = 'flex';
        void imageViewerOverlay.offsetWidth; // Trigger reflow for transition
        imageViewerOverlay.classList.add('show');
        document.body.style.overflowY = 'hidden';
        viewerUrlInput.value = src;
    }

    /**
     * Closes the full-screen image viewer.
     */
    function closeImageViewer() {
        if (!imageViewerOverlay) return;
        imageViewerOverlay.classList.remove('show');
        setTimeout(() => {
            imageViewerOverlay.style.display = 'none';
            if (fullScreenImage) fullScreenImage.src = ''; // Clear image to save memory
            // Restore scroll only if no other overlays are active
            if (!document.querySelector('.overlay.show')) {
                document.body.style.overflowY = '';
            }
        }, 300);
    }

    // Event listeners for closing the image viewer.
    if (closeImageViewerBtn) {
        closeImageViewerBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            closeImageViewer();
        });
    }
    if (imageViewerOverlay) imageViewerOverlay.addEventListener('click', closeImageViewer); // Click outside to close
    if (viewerContentWrapper) viewerContentWrapper.addEventListener('click', (e) => e.stopPropagation()); // Prevent closing when clicking on image/info box
    
    // Event listener for the 'Copy URL' button.
    if (copyUrlBtn) {
        copyUrlBtn.addEventListener('click', () => {
            if (!viewerUrlInput) return;
            viewerUrlInput.select();
            document.execCommand('copy');
            alert('URL copied to clipboard!');
        });
    }

    /**
     * Adds a new image thumbnail to the preview area in the form.
     * @param {string} src - The URL or base64 data of the image.
     * @param {boolean} isExisting - True if the image is from the DB (edit mode).
     */
    function addImageToPreview(src, isExisting = false) {
        if (!imagePreviewContainer) return;
        const wrapper = document.createElement('div');
        wrapper.classList.add('preview-item');

        const img = document.createElement('img');
        img.src = src;
        img.referrerPolicy = 'no-referrer';
        img.classList.add('preview-thumb');
        img.title = 'Click to enlarge';
        img.addEventListener('click', () => openImageViewer(src));

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.classList.add('remove-img-btn');
        removeBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" height="16px" viewBox="0 -960 960 960" width="16px"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg>';
        
        if (isExisting) {
            // If removing an existing image from DB, mark it for deletion
            removeBtn.onclick = () => {
                wrapper.remove();
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'deleted_images[]';
                input.value = src;
                addHallForm.appendChild(input);
            };
        } else if (!src.startsWith('data:')) {
            // If it's a new URL image, add a hidden input so PHP receives it
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'image_urls[]';
            input.value = src;
            wrapper.appendChild(input);
            removeBtn.onclick = () => wrapper.remove();
        } else {
            // Base64 (File input preview) - just remove preview
            removeBtn.onclick = () => wrapper.remove();
        }

        wrapper.appendChild(img);
        wrapper.appendChild(removeBtn);
        imagePreviewContainer.appendChild(wrapper);
    }

    // Event listener for the file input to add images from the user's device.
    if (fileInput) {
        fileInput.addEventListener('change', function(event) {
            const files = event.target.files;
            if (files) {
                Array.from(files).forEach(file => {
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = (e) => addImageToPreview(e.target.result);
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
    }

    // Event listener for adding an image from a URL.
    if (addUrlBtn) {
        addUrlBtn.addEventListener('click', () => {
            if (!urlInput) return;
            const url = urlInput.value.trim();
            if (url) {
                const img = new Image();
                img.referrerPolicy = 'no-referrer';
                img.onload = () => { // Check if the URL is a valid image
                    addImageToPreview(url);
                    urlInput.value = '';
                };
                img.onerror = () => alert('Invalid image URL or URL is not accessible.');
                img.src = url;
            }
        });
    }

    // --- Step 2 Map Logic ---
    /**
     * Updates the Google Maps iframe source based on the latitude and longitude inputs.
     */
    function updateStep2Map() {
        if (!latInput || !lngInput || !mapFrame) return;
        const lat = latInput.value;
        const lng = lngInput.value;
        mapFrame.src = (lat && lng) ? `https://maps.google.com/maps?q=${lat},${lng}&hl=en&z=14&output=embed` : 'about:blank';
    }
    if (latInput) latInput.addEventListener('input', updateStep2Map);
    if (lngInput) lngInput.addEventListener('input', updateStep2Map);

    // --- Add Hall Popup & Multi-step Logic ---
    // Manages the main Add/Edit Hall form overlay and its step-by-step navigation.

    /**
     * Shows the Add/Edit Hall overlay and resets its state for a clean slate.
     */
    function showAddHallPopup() {
        if (!addHallOverlay) return;
        addHallOverlay.style.display = 'flex';
        void addHallOverlay.offsetWidth;
        addHallOverlay.classList.add('show');

        // Reset form fields and previews
        if (addHallForm) {
            addHallForm.reset();
            // Clear dynamic inputs
            addHallForm.querySelectorAll('input[name="deleted_images[]"]').forEach(el => el.remove());
            addHallForm.querySelectorAll('input[name="image_urls[]"]').forEach(el => el.remove());
        }
        if (imagePreviewContainer) imagePreviewContainer.innerHTML = '';
        if (editHallIdInput) editHallIdInput.value = '';

        resetFormSteps();
        document.body.style.overflowY = 'hidden';
    }

    /**
     * Hides the Add/Edit Hall overlay and cleans up its state.
     */
    window.hideAddHallPopup = function() {
        if (!addHallOverlay) return;
        addHallOverlay.classList.remove('show');
        setTimeout(() => {
            addHallOverlay.style.display = 'none';
            if (addHallForm) addHallForm.reset();
            if (imagePreviewContainer) imagePreviewContainer.innerHTML = '';
            if (editHallIdInput) editHallIdInput.value = '';
            resetFormSteps();
            if (!document.querySelector('.overlay.show')) document.body.style.overflowY = '';
        }, 300);
    }

    // Event listener for the main "Add New Hall" button.
    if (addHallBtn) {
        addHallBtn.addEventListener('click', () => {
            originalEditData = null; // Ensure it's treated as a new hall
            showAddHallPopup();
        });
    }
    // Event listener for the form's close button.
    if (closeAddHallBtn) closeAddHallBtn.addEventListener('click', window.hideAddHallPopup);

    /**
     * Opens the form in "Edit" mode and pre-fills it with existing hall data.
     * @param {object} data - The data object for the hall to be edited.
     */
    window.openEditHall = function(data) {
        originalEditData = JSON.parse(JSON.stringify(data)); // Deep copy original data for comparison
        
        // Close the hall details overlay before opening the edit form.
        document.querySelectorAll('.overlay.show').forEach(ov => {
            if (ov.id !== 'addHallOverlay') {
                ov.classList.remove('show');
                setTimeout(() => { ov.style.display = 'none'; }, 300);
            }
        });

        showAddHallPopup();
        if (popupTitle) popupTitle.textContent = "Edit Hall - Step 1: Vendor";
        if (editHallIdInput) editHallIdInput.value = data.hall_id;

        // Pre-fill form fields
        const existingRadio = document.getElementById('vendor_existing_radio');
        if (existingRadio) existingRadio.checked = true;
        toggleVendorFields();
        const vendorSelect = document.getElementById('existing_vendor');
        if (vendorSelect) vendorSelect.value = data.vendor_id;

        document.getElementById('hall_name').value = data.hall_name;
        document.getElementById('price_per_day').value = data.price_per_day;
        document.getElementById('description').value = data.description;
        document.getElementById('address').value = data.address;
        document.getElementById('latitude').value = data.latitude;
        document.getElementById('longitude').value = data.longitude;
        updateStep2Map();

        if (data.images && Array.isArray(data.images)) data.images.forEach(src => addImageToPreview(src, true));
    };

    /**
     * Updates which step of the form is visible and changes the popup title accordingly.
     */
    function updateStepVisibility() {
        document.querySelectorAll('.form-step').forEach(step => step.classList.remove('active'));
        const currentStepEl = document.getElementById('step' + currentStep);
        if (currentStepEl) currentStepEl.classList.add('active');

        if (popupTitle && editHallIdInput) {
            const isEdit = editHallIdInput.value !== '';
            let titleText = isEdit ? "Edit Hall" : "Add New Hall";
            if (currentStep === 1) titleText += " - Step 1: Vendor";
            if (currentStep === 2) titleText += " - Step 2: Details";
            if (currentStep === 3) titleText += " - Step 3: Images";
            popupTitle.textContent = titleText;
        }
    }

    /**
     * Resets the form to Step 1.
     */
    function resetFormSteps() {
        currentStep = 1;
        updateStepVisibility();
        toggleVendorFields();
    }

    /**
     * Moves to the next step in the form after validation.
     * @param {number} step - The step number to move to.
     */
    window.nextStep = function(step) {
        // Call the validation function from admin-hall-validation.js
        if (typeof window.validateStep === 'function' && !window.validateStep(step)) return;
        currentStep = step;
        updateStepVisibility();
    }

    /**
     * Moves to the previous step in the form.
     * @param {number} step - The step number to move to.
     */
    window.prevStep = function(step) {
        currentStep = step;
        updateStepVisibility();
    }

    /**
     * Toggles the visibility of 'Existing Vendor' vs 'New Vendor' fields based on radio button selection.
     */
    window.toggleVendorFields = function() {
        const typeRadio = document.querySelector('input[name="vendor_type"]:checked');
        if (!typeRadio) return;
        const type = typeRadio.value;
        const existingGroup = document.getElementById('existingVendorGroup');
        const newGroup = document.getElementById('newVendorGroup');

        if (existingGroup && newGroup) {
            existingGroup.style.display = (type === 'existing') ? 'flex' : 'none';
            newGroup.style.display = (type === 'new') ? 'block' : 'none';
        }
    }
});