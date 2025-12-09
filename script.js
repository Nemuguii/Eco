// Sticky Header & Scroll Spy
// Sticky Header & Scroll Spy
window.addEventListener("scroll", function () {
    const header = document.querySelector("header");
    const sections = document.querySelectorAll("section");
    const navLinks = document.querySelectorAll(".nav-links li a");
    
    // Toggle Sticky Class - Now only controls padding change/animation
    header.classList.toggle("sticky", window.scrollY > 0); 
    
    // ... rest of the scroll spy code remains the same ...
    // ...
});

// Mobile Menu Toggle
const menuToggle = document.getElementById('mobile-menu');
const navLinksContainer = document.querySelector('.nav-links');

menuToggle.addEventListener('click', () => {
    navLinksContainer.classList.toggle('active');
    // Toggle between hamburger and close icon
    const icon = menuToggle.querySelector('i');
    if(navLinksContainer.classList.contains('active')){
        icon.classList.remove('fa-bars');
        icon.classList.add('fa-times');
    } else {
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
    }
});

// Close mobile menu when a link is clicked
document.querySelectorAll('.nav-links li a').forEach(link => {
    link.addEventListener('click', () => {
        navLinksContainer.classList.remove('active');
        // Reset icon to bars
        menuToggle.querySelector('i').classList.remove('fa-times');
        menuToggle.querySelector('i').classList.add('fa-bars');
    });
});


