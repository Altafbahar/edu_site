document.addEventListener('DOMContentLoaded', function() {
    const burger = document.querySelector('.burger');
    const navLinks = document.querySelector('.nav-links');
    
    burger.addEventListener('click', () => {
        // Toggle nav menu visibility
        navLinks.classList.toggle('active');
        
        // Toggle burger animation
        burger.classList.toggle('active');
    });

    // Close menu when a link is clicked (optional)
    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', () => {
            navLinks.classList.remove('active');
            burger.classList.remove('active');
        });
    });
});
