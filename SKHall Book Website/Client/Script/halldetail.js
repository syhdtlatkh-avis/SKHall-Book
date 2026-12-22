document.addEventListener('DOMContentLoaded', () => {
    const hallCards = document.querySelectorAll('.hall-card');
    const overlays = document.querySelectorAll('.overlay');
    
    // Confirmation & Success Elements
    const confOverlay = document.getElementById('confirmation-overlay');
    const confHallName = document.getElementById('conf-hall-name');
    const confPrice = document.getElementById('conf-price');
    const confDates = document.getElementById('conf-dates');
    const confTotal = document.getElementById('conf-total');
    const confAddress = document.getElementById('conf-address');
    const confOwner = document.getElementById('conf-owner');
    const confPhone = document.getElementById('conf-phone');
    const confCancelBtn = document.getElementById('conf-cancel-btn');
    const confProceedBtn = document.getElementById('conf-proceed-btn');
    const clashCloseBtnMain = document.getElementById('clash-close-btn');
    const successCloseBtn = document.getElementById('success-close');

    // Payment Elements
    const paymentOverlay = document.getElementById('payment-overlay');
    const payAmount = document.getElementById('pay-amount');
    const payCancelBtn = document.getElementById('pay-cancel-btn');
    const payBtn = document.getElementById('pay-btn');
    const paymentOptions = document.querySelectorAll('.payment-option');
    
    // Final Confirm Elements
    const payConfirmOverlay = document.getElementById('pay-confirm-overlay');
    const finalAmount = document.getElementById('final-amount');
    const finalMethod = document.getElementById('final-method');
    const finalCancelBtn = document.getElementById('final-cancel-btn');
    
    // Hidden Form Inputs
    const formHallId = document.getElementById('form-hall-id');
    const formStartDate = document.getElementById('form-start-date');
    const formEndDate = document.getElementById('form-end-date');
    const formPaymentMethod = document.getElementById('form-payment-method');

    let selectedPaymentMethod = null;

    // Helper function for Read More logic
    function setupReadMore(element, maxLines) {
        if (!element) return;
        const fullText = element.getAttribute('data-full-text') || element.textContent.trim();
        if (!element.getAttribute('data-full-text')) {
            element.setAttribute('data-full-text', fullText);
        }

        // Clean up previous observer if exists
        if (element.resizeObserver) {
            element.resizeObserver.disconnect();
        }

        element.innerHTML = '';
        element.classList.add('desc-container');

        const textSpan = document.createElement('span');
        textSpan.classList.add('clamped-text');
        textSpan.style.webkitLineClamp = maxLines;
        textSpan.textContent = fullText;
        element.appendChild(textSpan);

        const checkOverflow = () => {
            const existingBtn = element.querySelector('.read-more-btn');
            const existingBubble = element.querySelector('.desc-bubble');
            if (existingBtn) existingBtn.remove();
            if (existingBubble) existingBubble.remove();

            if (textSpan.scrollHeight > textSpan.clientHeight) {
                const btn = document.createElement('button');
                btn.className = 'read-more-btn';
                btn.textContent = '... Read More';
                
                const bubble = document.createElement('div');
                bubble.className = 'desc-bubble';
                bubble.textContent = fullText;

                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isShown = bubble.classList.contains('show');
                    document.querySelectorAll('.desc-bubble.show').forEach(b => b.classList.remove('show'));
                    if (!isShown) bubble.classList.add('show');
                });

                element.appendChild(btn);
                element.appendChild(bubble);
            }
        };

        const observer = new ResizeObserver(checkOverflow);
        observer.observe(textSpan);
        element.resizeObserver = observer;
    }

    function openOverlay(overlay) {
        overlay.style.display = 'flex';
        void overlay.offsetWidth; // Trigger reflow
        overlay.classList.add('show');
        document.body.style.overflowY = 'hidden';

        // Setup Read More for this specific overlay
        setupReadMore(overlay.querySelector('.hall-desc-full'), 2);
        setupReadMore(overlay.querySelector('.overlay-address'), 2);
    }

    function closeOverlay(overlay) {
        overlay.classList.remove('show');
        setTimeout(() => {
            overlay.style.display = 'none';
            if (!document.querySelector('.overlay.show')) {
                document.body.style.overflowY = '';
            }
        }, 300);
    }

    // Carousel Logic
    function updateCarousel(carousel, newIndex) {
        const images = carousel.querySelectorAll('.carousel-img');
        const indicators = carousel.querySelectorAll('.indicator');
        
        // Update Images
        images.forEach((img, index) => {
            img.classList.toggle('active', index === newIndex);
        });

        // Update Indicators
        indicators.forEach((ind, index) => {
            ind.classList.toggle('active', index === newIndex);
        });
    }

    function changeSlide(btn, direction) {
        const carousel = btn.closest('.overlay-carousel');
        const images = carousel.querySelectorAll('.carousel-img');
        
        // Find current active index
        const currentImg = carousel.querySelector('.carousel-img.active');
        const activeIndex = Array.from(images).indexOf(currentImg);

        let newIndex = (activeIndex + direction + images.length) % images.length;
        updateCarousel(carousel, newIndex);
    }

    hallCards.forEach(card => {
        card.addEventListener('click', () => {
            const targetId = card.getAttribute('data-target');
            const overlay = document.getElementById(targetId);
            if (overlay) openOverlay(overlay);
        });

        // Setup read more for hall cards (2 lines)
        const descEl = card.querySelector('.hall-desc');
        if (descEl) setupReadMore(descEl, 2);
    });

    // Setup Close Buttons
    document.querySelectorAll('.close-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const overlay = e.target.closest('.overlay');
            closeOverlay(overlay);
        });
    });

    // Setup Overlay Click to Close
    overlays.forEach(overlay => {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) closeOverlay(overlay);
        });
    });

    // Close bubbles when clicking outside
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.read-more-btn') && !e.target.closest('.desc-bubble')) {
            document.querySelectorAll('.desc-bubble.show').forEach(b => b.classList.remove('show'));
        }
    });

    // Setup Carousel Buttons
    document.querySelectorAll('.next-btn').forEach(btn => {
        btn.addEventListener('click', () => changeSlide(btn, 1));
    });

    document.querySelectorAll('.prev-btn').forEach(btn => {
        btn.addEventListener('click', () => changeSlide(btn, -1));
    });

    // Setup Indicators
    document.querySelectorAll('.indicator').forEach(ind => {
        ind.addEventListener('click', (e) => {
            const carousel = e.target.closest('.overlay-carousel');
            const index = parseInt(e.target.getAttribute('data-slide'));
            updateCarousel(carousel, index);
        });
    });

    // Date Input Logic (Scoped to each overlay)
    document.querySelectorAll('.single-day-check').forEach(checkbox => {
        checkbox.addEventListener('change', (e) => {
            const container = e.target.closest('.date-section');
            const endDateInput = container.querySelector('.end-date');
            endDateInput.disabled = e.target.checked;
            if (e.target.checked) {
                endDateInput.value = '';
            }
        });
    });

    document.querySelectorAll('.date-input').forEach(input => {
        input.addEventListener('click', (e) => e.target.showPicker());
    });

    // Book Now Logic
    document.querySelectorAll('.book-now-btn').forEach(btn => {
        // Skip buttons inside confirmation/success overlays
        if (btn.closest('#confirmation-overlay')) return;

        btn.addEventListener('click', (e) => {
            if (!isLoggedIn) {
                alert("Please login first.");
                window.location.href = "login.php";
                return;
            }

            const overlay = btn.closest('.overlay');
            const startDate = overlay.querySelector('.start-date').value;
            let endDate = overlay.querySelector('.end-date').value;
            const isSingleDay = overlay.querySelector('.single-day-check').checked;

            if (isSingleDay) {
                endDate = startDate;
            }

            if (!startDate || !endDate) {
                alert(isSingleDay ? "Please select a date." : "Please select both start and end dates.");
                return;
            }

            // Gather Data
            const hallId = overlay.getAttribute('data-hall-id');
            const hallName = overlay.getAttribute('data-hall-name');
            const pricePerDay = parseFloat(overlay.getAttribute('data-price'));
            const owner = overlay.getAttribute('data-owner');
            const phone = overlay.getAttribute('data-phone');
            const address = overlay.getAttribute('data-address');

            // Calculate Total
            const start = new Date(startDate);
            const end = new Date(endDate);
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1; 
            const totalPrice = (diffDays * pricePerDay).toFixed(2);

            if (diffDays <= 0) {
                alert("Invalid date range.");
                return;
            }

            // Populate Confirmation Overlay
            confHallName.textContent = hallName;
            confPrice.textContent = pricePerDay.toFixed(2);
            confDates.textContent = `${startDate} to ${endDate} (${diffDays} days)`;
            confTotal.textContent = totalPrice;
            confAddress.textContent = address;
            confOwner.textContent = owner;
            confPhone.textContent = phone;

            // Populate Hidden Form Inputs
            formHallId.value = hallId;
            formStartDate.value = startDate;
            formEndDate.value = endDate;

            openOverlay(confOverlay);
        });
    });

    // Confirmation Buttons
    confCancelBtn.addEventListener('click', () => closeOverlay(confOverlay));
    document.getElementById('confirm-close').addEventListener('click', () => closeOverlay(confOverlay));

    // Proceed to Payment
    if (confProceedBtn) {
        confProceedBtn.addEventListener('click', () => {
            // Check for clashes before opening payment
            const formData = new FormData();
            formData.append('hall_id', formHallId.value);
            formData.append('start_date', formStartDate.value);
            formData.append('end_date', formEndDate.value);

            fetch('../Global (Bridge)/check_availability.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                closeOverlay(confOverlay);
                if (data.status === 'available') {
                    payAmount.textContent = confTotal.textContent;
                    openOverlay(paymentOverlay);
                } else {
                    openOverlay(document.getElementById('clash-overlay'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert("An error occurred while checking availability.");
            });
        });
    }

    // Payment Overlay Logic
    document.getElementById('payment-close').addEventListener('click', () => closeOverlay(paymentOverlay));
    payCancelBtn.addEventListener('click', () => closeOverlay(paymentOverlay));

    paymentOptions.forEach(opt => {
        opt.addEventListener('click', () => {
            paymentOptions.forEach(o => o.classList.remove('selected'));
            opt.classList.add('selected');
            selectedPaymentMethod = opt.getAttribute('data-method');
        });
    });

    payBtn.addEventListener('click', () => {
        if (!selectedPaymentMethod) {
            alert("Please select a payment method.");
            return;
        }
        closeOverlay(paymentOverlay);
        
        // Setup Final Confirmation
        finalAmount.textContent = payAmount.textContent;
        finalMethod.textContent = selectedPaymentMethod;
        formPaymentMethod.value = selectedPaymentMethod;

        openOverlay(payConfirmOverlay);
    });

    // Final Confirmation Logic
    finalCancelBtn.addEventListener('click', () => closeOverlay(payConfirmOverlay));

    // Clash Overlay Button
    if (clashCloseBtnMain) {
        clashCloseBtnMain.addEventListener('click', () => closeOverlay(document.getElementById('clash-overlay')));
    }

    // Success Overlay Button
    if (successCloseBtn) {
        successCloseBtn.addEventListener('click', () => {
            closeOverlay(document.getElementById('success-overlay'));
            window.location.href = 'browse.php'; // Clear URL params
        });
    }
});