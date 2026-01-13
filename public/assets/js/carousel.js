/**
 * Simple Vanilla JS Carousel
 * Usage: Add class .carousel-container to wrapper, and .carousel-slide to items.
 */
document.addEventListener('DOMContentLoaded', () => {
    const carousels = document.querySelectorAll('.carousel-container');

    carousels.forEach(carousel => {
        const track = carousel.querySelector('.carousel-track');
        if (!track) return;
        
        const slides = Array.from(track.children);
        if (slides.length === 0) return;

        const nextBtn = carousel.querySelector('.carousel-next');
        const prevBtn = carousel.querySelector('.carousel-prev');
        
        // Auto scroll setup
        let autoScrollInterval;
        const autoScrollDelay = 5000;

        let currentIndex = 0;

        const updateCarousel = () => {
            const slideWidth = slides[0].getBoundingClientRect().width;
            track.style.transform = `translateX(-${currentIndex * slideWidth}px)`;
        };

        const nextSlide = () => {
            currentIndex++;
            if (currentIndex >= slides.length) {
                currentIndex = 0;
            }
            updateCarousel();
        };

        const prevSlide = () => {
            currentIndex--;
            if (currentIndex < 0) {
                currentIndex = slides.length - 1;
            }
            updateCarousel();
        };

        if (nextBtn) nextBtn.addEventListener('click', () => {
            nextSlide();
            resetAutoScroll();
        });

        if (prevBtn) prevBtn.addEventListener('click', () => {
            prevSlide();
            resetAutoScroll();
        });

        // Initialize Auto Scroll
        const startAutoScroll = () => {
            autoScrollInterval = setInterval(nextSlide, autoScrollDelay);
        };

        const resetAutoScroll = () => {
            clearInterval(autoScrollInterval);
            startAutoScroll();
        };

        // Resize handler
        window.addEventListener('resize', updateCarousel);
        
        // Start
        startAutoScroll();
    });
});
