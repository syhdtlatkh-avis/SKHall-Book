const hamburger = document.querySelector('.hamburger');
const navLinks = document.querySelector('.nav-links');
const dropdowns = document.querySelectorAll('.dropdown');

hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    navLinks.classList.toggle('active');
});

dropdowns.forEach(dropdown => {
    const btn = dropdown.querySelector('.nav-btn');
    btn.addEventListener('click', (e) => {
        if (window.innerWidth <= 881) {
            e.preventDefault();
            e.stopPropagation();
            
            // Close other dropdowns
            dropdowns.forEach(other => {
                if (other !== dropdown) other.classList.remove('active');
            });

            dropdown.classList.toggle('active');
        }
    });
});

document.addEventListener('click', (e) => {
    if (window.innerWidth <= 881) {
        const isClickInsideMenu = navLinks.contains(e.target);
        const isClickOnHamburger = hamburger.contains(e.target);

        // If clicking outside the menu and hamburger, close everything
        if (!isClickInsideMenu && !isClickOnHamburger) {
            hamburger.classList.remove('active');
            navLinks.classList.remove('active');
            navLinks.style.maxHeight = null;
            dropdowns.forEach(d => d.classList.remove('active'));
        } 
        // If clicking inside menu but not on a dropdown, close active dropdowns
        else if (isClickInsideMenu && !e.target.closest('.dropdown')) {
            dropdowns.forEach(d => d.classList.remove('active'));
            if (navLinks.classList.contains('active')) {
                navLinks.style.maxHeight = (navLinks.scrollHeight + 20) + "px";
            }
        }
    }
});