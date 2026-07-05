// Function to handle the "Fade-In" effect on scroll
const observerOptions = {
    threshold: 0.1 // Triggers when 10% of the section is visible
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
        }
    });
}, observerOptions);

// Select all sections you want to animate
document.addEventListener('DOMContentLoaded', () => {
    const sections = document.querySelectorAll('section, .product-card, .about-row');
    sections.forEach(section => {
        section.classList.add('fade-in-section');
        observer.observe(section);
    });
});