document.addEventListener('DOMContentLoaded', () => {
    const addCustomerOverlay = document.getElementById('addCustomerOverlay');
    const addCustomerForm = document.getElementById('addCustomerForm');
    const closePopupBtn = document.getElementById('closePopupBtn');
    const cancelPopupBtn = document.getElementById('cancelPopupBtn');
    const addCustomerBtn = document.querySelector('.add-customer-btn');

    const editCustomerOverlay = document.getElementById('editCustomerOverlay');
    const closeEditPopupBtn = document.getElementById('closeEditPopupBtn');
    const cancelEditPopupBtn = document.getElementById('cancelEditPopupBtn');

    // --- Add Customer Popup ---
    /**
     * Displays the "Add Customer" overlay with a fade-in animation.
     */
    window.showAddPopup = function() {
        if(addCustomerOverlay) {
            addCustomerOverlay.style.display = 'flex';
            void addCustomerOverlay.offsetWidth;
            addCustomerOverlay.classList.add('show');
        }
    };

    /**
     * Hides the "Add Customer" overlay and resets the form fields after a delay.
     */
    window.hideAddPopup = function() {
        if(addCustomerOverlay) {
            addCustomerOverlay.classList.remove('show');
            setTimeout(() => {
                addCustomerOverlay.style.display = 'none';
                if(addCustomerForm) addCustomerForm.reset();
            }, 300);
        }
    };

    if(addCustomerBtn) addCustomerBtn.addEventListener('click', window.showAddPopup);
    if(closePopupBtn) closePopupBtn.addEventListener('click', window.hideAddPopup);
    if(cancelPopupBtn) cancelPopupBtn.addEventListener('click', window.hideAddPopup);
    if(addCustomerOverlay) {
        addCustomerOverlay.addEventListener('click', function(e) {
            if (e.target === this) window.hideAddPopup();
        });
    }

    // --- Edit Customer Popup ---
    /**
     * Displays the "Edit Customer" overlay with a fade-in animation.
     */
    window.showEditPopup = function() {
        if(editCustomerOverlay) {
            editCustomerOverlay.style.display = 'flex';
            void editCustomerOverlay.offsetWidth;
            editCustomerOverlay.classList.add('show');
        }
    };

    /**
     * Hides the "Edit Customer" overlay.
     */
    window.hideEditPopup = function() {
        if(editCustomerOverlay) {
            editCustomerOverlay.classList.remove('show');
            setTimeout(() => { 
                editCustomerOverlay.style.display = 'none'; 
            }, 300);
        }
    };

    if(closeEditPopupBtn) closeEditPopupBtn.addEventListener('click', window.hideEditPopup);
    if(cancelEditPopupBtn) cancelEditPopupBtn.addEventListener('click', window.hideEditPopup);
    if(editCustomerOverlay) {
        editCustomerOverlay.addEventListener('click', function(e) {
            if (e.target === this) window.hideEditPopup();
        });
    }
});