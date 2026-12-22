document.addEventListener('DOMContentLoaded', () => {
    // --- Sort Bubble Logic ---
    // This section handles the visibility of the filter popup bubble.
    const sortBubble = document.getElementById('sortBubble');
    const sortToggleBtn = document.querySelector('.sort-toggle-btn');

    if (sortToggleBtn && sortBubble) {
        // Toggle the filter bubble when the 'Filter' button is clicked.
        sortToggleBtn.addEventListener('click', (e) => {
            e.stopPropagation(); // Prevent the window click listener from closing it immediately.
            sortBubble.classList.toggle('show');
        });

        // Close the filter bubble if a click occurs outside of it.
        window.addEventListener('click', function(e) {
            if (sortBubble.classList.contains('show') && !sortBubble.contains(e.target) && !sortToggleBtn.contains(e.target)) {
                sortBubble.classList.remove('show');
            }
        });
    }

    // --- Search Bar Clear Button Logic ---
    const searchInput = document.querySelector('.search-input-wrapper .search-bar');
    const clearBtn = document.querySelector('.clear-search-btn');

    if (searchInput && clearBtn) {
        // Initial check
        if (searchInput.value.trim() !== '') clearBtn.style.display = 'flex';

        // Toggle on type
        searchInput.addEventListener('input', () => {
            clearBtn.style.display = searchInput.value.trim() !== '' ? 'flex' : 'none';
        });

        // Clear and Refresh
        clearBtn.addEventListener('click', () => {
            searchInput.value = '';
            searchInput.closest('form').submit();
        });
    }

    // --- Hall Overlay & Carousel Logic ---
    // This section manages the hall details overlay, including the image carousel and "Read More" functionality.
    const hallCards = document.querySelectorAll('.hall-card');
    const overlays = document.querySelectorAll('.overlay');

    /**
     * Sets up the "Read More" functionality for a text element.
     * If the text overflows, it adds a "Read More" button that shows the full text in a bubble.
     * @param {HTMLElement} element - The container element for the text.
     * @param {number} maxLines - The number of lines to show before truncating.
     */
    function setupReadMore(element, maxLines) {
        if (!element) return;
        const fullText = element.getAttribute('data-full-text') || element.textContent.trim();
        if (!element.getAttribute('data-full-text')) element.setAttribute('data-full-text', fullText);

        element.innerHTML = '';
        element.classList.add('desc-container');
        const textSpan = document.createElement('span');
        textSpan.classList.add('clamped-text');
        textSpan.style.webkitLineClamp = maxLines;
        textSpan.textContent = fullText;
        element.appendChild(textSpan);

        // Check if the text is overflowing
        if (textSpan.scrollHeight > textSpan.clientHeight) {
            const btn = document.createElement('button');
            btn.className = 'read-more-btn';
            btn.textContent = '... Read More';
            const bubble = document.createElement('div');
            bubble.className = 'desc-bubble';
            bubble.textContent = fullText;

            // Show the bubble on click
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isShown = bubble.classList.contains('show');
                // Close any other open bubbles
                document.querySelectorAll('.desc-bubble.show').forEach(b => b.classList.remove('show'));
                if (!isShown) bubble.classList.add('show');
            });
            element.appendChild(btn);
            element.appendChild(bubble);
        }
    }

    /**
     * Opens a specific hall detail overlay.
     * @param {HTMLElement} overlay - The overlay element to show.
     */
    function openOverlay(overlay) {
        overlay.style.display = 'flex';
        void overlay.offsetWidth; // Trigger reflow for transition
        overlay.classList.add('show');
        document.body.style.overflowY = 'hidden'; // Prevent background scrolling
        // Initialize "Read More" for description and address inside the overlay
        setupReadMore(overlay.querySelector('.hall-desc-full'), 2);
        setupReadMore(overlay.querySelector('.overlay-address'), 2);
    }

    /**
     * Closes a specific overlay.
     * @param {HTMLElement} overlay - The overlay element to hide.
     */
    function closeOverlay(overlay) {
        if (!overlay) return;
        overlay.classList.remove('show');
        // Wait for fade-out transition to finish before setting display to none
        setTimeout(() => {
            overlay.style.display = 'none';
            // Restore body scroll if no other overlays are open
            if (!document.querySelector('.overlay.show')) document.body.style.overflowY = '';
        }, 300);
    }

    // Add click listeners to all hall cards to open their respective overlays.
    hallCards.forEach(card => {
        card.addEventListener('click', () => {
            const targetId = card.getAttribute('data-target');
            const overlay = document.getElementById(targetId);
            if (overlay) openOverlay(overlay);
        });
        // Setup "Read More" for the description on the card itself.
        const descEl = card.querySelector('.hall-desc');
        if (descEl) setupReadMore(descEl, 2);
    });

    // Add click listeners to close buttons on hall detail overlays.
    document.querySelectorAll('.close-btn').forEach(btn => {
        // Exclude close buttons from the form/confirmation/viewer overlays, as they have their own logic.
        if (!btn.closest('#addHallOverlay') && !btn.closest('#confirmationOverlay') && !btn.closest('#imageViewerOverlay')) {
            btn.addEventListener('click', (e) => closeOverlay(e.target.closest('.overlay')));
        }
    });

    // Add click listeners to close overlays when the background is clicked.
    overlays.forEach(overlay => {
        // Exclude the form/confirmation/viewer overlays.
        if (overlay.id !== 'addHallOverlay' && overlay.id !== 'confirmationOverlay' && overlay.id !== 'imageViewerOverlay') {
            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) closeOverlay(overlay);
            });
        }
    });

    // Add a global click listener to close any open "Read More" bubbles.
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.read-more-btn') && !e.target.closest('.desc-bubble')) {
            document.querySelectorAll('.desc-bubble.show').forEach(b => b.classList.remove('show'));
        }
    });

    // --- Carousel Logic ---
    /**
     * Updates the carousel to show the image and indicator for the new index.
     * @param {HTMLElement} carousel - The main carousel container.
     * @param {number} newIndex - The index of the slide to show.
     */
    function updateCarousel(carousel, newIndex) {
        const images = carousel.querySelectorAll('.carousel-img');
        const indicators = carousel.querySelectorAll('.indicator');
        images.forEach((img, index) => img.classList.toggle('active', index === newIndex));
        indicators.forEach((ind, index) => ind.classList.toggle('active', index === newIndex));
    }

    /**
     * Changes the active slide in the carousel.
     * @param {HTMLElement} btn - The next or previous button that was clicked.
     * @param {number} direction - 1 for next, -1 for previous.
     */
    function changeSlide(btn, direction) {
        const carousel = btn.closest('.overlay-carousel');
        const images = carousel.querySelectorAll('.carousel-img');
        const currentImg = carousel.querySelector('.carousel-img.active');
        const activeIndex = Array.from(images).indexOf(currentImg);
        let newIndex = (activeIndex + direction + images.length) % images.length; // Loop around
        updateCarousel(carousel, newIndex);
    }

    // Add event listeners for carousel controls.
    document.querySelectorAll('.next-btn').forEach(btn => btn.addEventListener('click', () => changeSlide(btn, 1)));
    document.querySelectorAll('.prev-btn').forEach(btn => btn.addEventListener('click', () => changeSlide(btn, -1)));
    document.querySelectorAll('.indicator').forEach(ind => {
        ind.addEventListener('click', (e) => {
            const carousel = e.target.closest('.overlay-carousel');
            const index = parseInt(e.target.getAttribute('data-slide'));
            updateCarousel(carousel, index);
        });
    });

    // --- Delete Hall Logic ---
    /**
     * Handles the multi-step confirmation process for deleting a hall.
     * @param {object} hallData - The data object for the hall to be deleted.
     */
    window.deleteHall = function(hallData) {
        const hallId = hallData.hall_id;
        const hallName = hallData.hall_name;

        // Use a series of confirmations to prevent accidental deletion.
        if (confirm(`Are you sure you want to delete this hall (${hallName})?`) &&
            confirm("Are you sure you want to delete this hall's information? This action is permanent and cannot be undone. Unauthorized or malicious deletion of data is a violation of company policy and will result in severe disciplinary action.")) {
            // Final confirmation requires typing the admin's username.
            const adminNameInput = prompt("Type in the LOGGED IN ADMIN'S USERNAME to confirm deletion:\n(Warning: This action is irreversible)");

            if (adminNameInput === loggedInAdminName) {
                // Create a form dynamically to submit the delete request
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'admin-hall-man.php';
                
                const inputId = document.createElement('input');
                inputId.type = 'hidden';
                inputId.name = 'hall_id_delete';
                inputId.value = hallId;
                
                const inputBtn = document.createElement('input');
                inputBtn.type = 'hidden';
                inputBtn.name = 'delete_hall_btn';
                inputBtn.value = 'true';
                
                form.appendChild(inputId);
                form.appendChild(inputBtn);
                document.body.appendChild(form);
                form.submit();
            } else if (adminNameInput !== null) { // User typed something, but it was incorrect.
                alert("Admin username does not match. Deletion cancelled.");
            }
        }
    };
});