document.addEventListener('DOMContentLoaded', () => {
    const addCustomerForm = document.getElementById('addCustomerForm');
    const editCustomerForm = document.getElementById('editCustomerForm');

    // Add Form Validation
    if(addCustomerForm) {
        const popupPassword = addCustomerForm.querySelector("#popup-password");
        const popupVerifyPassword = addCustomerForm.querySelector("#popup-verify");

        /**
         * Validates that the password and verify password fields match.
         */
        function validatePopupPassword(){
            if(popupPassword.value !== popupVerifyPassword.value) {
                popupVerifyPassword.setCustomValidity("Passwords do not match");
            } else {
                popupVerifyPassword.setCustomValidity('');
            }
        }

        if(popupPassword) popupPassword.onchange = validatePopupPassword;
        if(popupVerifyPassword) popupVerifyPassword.oninput = validatePopupPassword;

        // Handles submission of the Add Customer form, ensuring validity and user confirmation.
        addCustomerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            validatePopupPassword();
            if (!this.checkValidity()) {
                const firstInvalid = this.querySelector(':invalid');
                if (firstInvalid) firstInvalid.reportValidity();
                return;
            }

            if (confirm("Are you sure you want to add this new customer?")) {
                this.submit();
            }
        });
    }

    // Edit Form Validation
    if(editCustomerForm) {
        const editPopupPassword = editCustomerForm.querySelector("#edit-popup-password");
        const editPopupVerifyPassword = editCustomerForm.querySelector("#edit-popup-verify");

        /**
         * Validates that the password and verify password fields match for the edit form.
         */
        function validateEditPopupPassword(){
            if(editPopupPassword.value !== editPopupVerifyPassword.value) {
                editPopupVerifyPassword.setCustomValidity("Passwords do not match");
            } else {
                editPopupVerifyPassword.setCustomValidity('');
            }
        }
        if(editPopupPassword) editPopupPassword.onchange = validateEditPopupPassword;
        if(editPopupVerifyPassword) editPopupVerifyPassword.oninput = validateEditPopupPassword;

        // Handles submission of the Edit Customer form, ensuring validity and user confirmation.
        editCustomerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            validateEditPopupPassword();
            if (!this.checkValidity()) {
                const firstInvalid = this.querySelector(':invalid');
                if (firstInvalid) firstInvalid.reportValidity();
                return;
            }

            if (confirm("Save changes for this customer?")) {
                this.submit();
            }
        });
    }
});