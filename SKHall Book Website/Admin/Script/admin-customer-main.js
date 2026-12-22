document.addEventListener('DOMContentLoaded', () => {
    // --- Bubble Management ---
    // Handles the visibility of the sort options bubble and closes bubbles when clicking outside.
    const sortBubble = document.getElementById('sortBubble');
    const sortToggleBtn = document.querySelector('.sort-toggle-btn');
    const picBubble = document.getElementById('picBubble');

    if(sortToggleBtn) {
        sortToggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            sortBubble.classList.toggle('show');
        });
    }

    window.addEventListener('click', function(e) {
        // Close Sort Bubble
        if (sortBubble && sortBubble.classList.contains('show') && !sortBubble.contains(e.target) && !sortToggleBtn.contains(e.target)) {
            sortBubble.classList.remove('show');
        }

        // Close any open Picture Bubbles
        if (picBubble && picBubble.classList.contains('show') && !picBubble.contains(e.target) && !e.target.classList.contains('view-pic-btn')) {
            picBubble.classList.remove('show');
            picBubbleOpener = null;
        }
    });

    // --- Search Bar Clear Button Logic ---
    // Manages the visibility and functionality of the 'X' button to clear the search input.
    const searchInput = document.querySelector('.search-bar');
    const clearBtn = document.querySelector('.clear-search-btn');

    if (searchInput && clearBtn) {
        if (searchInput.value.trim() !== '') clearBtn.style.display = 'flex';
        searchInput.addEventListener('input', () => {
            clearBtn.style.display = searchInput.value.trim() !== '' ? 'flex' : 'none';
        });
        clearBtn.addEventListener('click', () => {
            searchInput.value = '';
            searchInput.closest('form').submit();
        });
    }

    // --- Profile Picture Bubble Logic ---
    // Manages the profile picture popup, including file selection, preview updates, and positioning.
    let picBubbleOpener = null;
    const picForm = document.getElementById('picForm');
    const picUserIdInput = document.getElementById('pic_user_id_input');
    const fileInput = document.getElementById('profile_pic_upload');
    const changeBtn = picBubble ? picBubble.querySelector('.change-pic-btn') : null;

    if(changeBtn && fileInput) {
        changeBtn.addEventListener('click', (e) => {
            e.preventDefault();
            fileInput.click();
        });
    }

    if(fileInput && picForm) {
        fileInput.addEventListener('change', () => {
            if (fileInput.files.length > 0) {
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'update_profile_pic_btn';
                hidden.value = 'true';
                picForm.appendChild(hidden);
                picForm.submit();
            }
        });
    }

    document.querySelectorAll('.view-pic-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            if (picBubble.classList.contains('show') && picBubbleOpener === this) {
                picBubble.classList.remove('show');
                picBubbleOpener = null;
            } else {
                if(sortBubble) sortBubble.classList.remove('show');

                const picUrl = this.dataset.profileImage;
                const userId = this.dataset.userId;
                
                const avatar = picBubble.querySelector('.pic-bubble-avatar');
                if(avatar) avatar.src = picUrl;
                
                if(picUserIdInput) picUserIdInput.value = userId;

                const mainContent = document.querySelector('.main-content');
                const contentRect = mainContent.getBoundingClientRect();
                const btnRect = this.getBoundingClientRect();

                const top = (btnRect.bottom - contentRect.top) + mainContent.scrollTop + 5;
                const left = (btnRect.left - contentRect.left) + (btnRect.width / 2);

                picBubble.style.top = top + 'px';
                picBubble.style.left = left + 'px';
                
                picBubble.classList.add('show');
                picBubbleOpener = this;
            }
        });
    });

    // --- Edit & Delete Logic ---
    // Handles click events on the customer table to trigger Edit or Delete actions using event delegation.
    const tableBodyEl = document.querySelector('.customer-table tbody');
    if(tableBodyEl) {
        tableBodyEl.addEventListener('click', function(e) {
            const target = e.target;
            const row = target.closest('tr');
            if (!row) return;

            if (target.classList.contains('edit-btn')) {
                // Populates the edit form with data from the selected row and opens the edit popup.
                const userId = row.cells[0].textContent;
                const usernameCell = row.cells[1];
                const emailCell = row.cells[3];
                const phoneCell = row.cells[4];
                
                const editIdInput = document.getElementById('edit-popup-userid');
                const editUser = document.getElementById('edit-popup-username');
                const editEmail = document.getElementById('edit-popup-email');
                const editPhone = document.getElementById('edit-popup-phone');
                const editPass = document.getElementById('edit-popup-password');
                const editVerify = document.getElementById('edit-popup-verify');

                if(editIdInput) editIdInput.value = userId;
                if(editUser) editUser.value = usernameCell.textContent;
                if(editEmail) editEmail.value = emailCell.textContent;
                if(editPhone) editPhone.value = phoneCell.textContent.replace(/[^0-9]/g, '');
                if(editPass) editPass.value = '';
                if(editVerify) editVerify.value = '';

                if(window.showEditPopup) window.showEditPopup();

            } else if (target.classList.contains('delete-btn')) {
                // Initiates the delete confirmation process, including admin username verification, and submits the delete request.
                const userId = row.cells[0].textContent;
                const username = row.cells[1].textContent;

                if (confirm(`Are you sure to delete this user (${userId}. ${username})?`)) {
                    if (confirm("Are you sure you want to delete this customer information? This action is permanent and cannot be undone. Unauthorized or malicious deletion of data is a violation of company policy and will result in severe disciplinary action.")) {
                        const adminName = prompt("Type in the LOGGED IN ADMIN'S USERNAME to confirm deletion:\n(Warning: This action is irreversible)");
                        if (adminName === loggedInAdminName) {
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = 'admin-customer-man.php';
                            
                            const inputId = document.createElement('input');
                            inputId.type = 'hidden';
                            inputId.name = 'user_id_delete';
                            inputId.value = userId;
                            
                            const inputBtn = document.createElement('input');
                            inputBtn.type = 'hidden';
                            inputBtn.name = 'delete_customer_btn';
                            inputBtn.value = 'true';
                            
                            form.appendChild(inputId);
                            form.appendChild(inputBtn);
                            document.body.appendChild(form);
                            form.submit();
                        } else if (adminName !== null) {
                            alert("Admin username does not match. Deletion cancelled.");
                        }
                    }
                }
            }
        });
    }
});