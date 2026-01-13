document.addEventListener('DOMContentLoaded', () => {
    // Lazy loading or Animation for the map
    const mapContainer = document.querySelector('.map-container');
    const iframe = document.getElementById('google-map');

    if (mapContainer && iframe) {
        // Initial state
        iframe.style.opacity = '0';
        iframe.style.transition = 'opacity 1s ease';

        // Animate map appearance when visible
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    iframe.style.opacity = '1';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        observer.observe(mapContainer);
    }
});
