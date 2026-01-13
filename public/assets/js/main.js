// Initialize GSAP ScrollTrigger
gsap.registerPlugin(ScrollTrigger);

document.addEventListener('DOMContentLoaded', () => {
    
    // Global Fade In Up Animation
    const fadeElements = document.querySelectorAll('.fade-in-up');
    fadeElements.forEach(el => {
        gsap.to(el, {
            scrollTrigger: {
                trigger: el,
                start: "top 80%",
                toggleActions: "play none none reverse"
            },
            y: 0,
            opacity: 1,
            duration: 1,
            ease: "power3.out"
        });
    });

    // Landing Hero Animation (3D Parallax Effect)
    const visuals = document.querySelectorAll('.hero-visual, .interactive-visual');
    if (visuals.length > 0) {
        
        // Initial Float for all shapes in all visuals
        visuals.forEach(visual => {
            const shapes = visual.querySelectorAll('.shape');
            shapes.forEach((shape, index) => {
                gsap.to(shape, {
                    y: (index + 1) * -15,
                    duration: 3 + index, // varied duration
                    repeat: -1,
                    yoyo: true,
                    ease: "sine.inOut"
                });
            });
        });

        // Mouse Parallax
        document.addEventListener('mousemove', (e) => {
            const x = (e.clientX / window.innerWidth - 0.5) * 2; // -1 to 1
            const y = (e.clientY / window.innerHeight - 0.5) * 2; // -1 to 1

            visuals.forEach(visual => {
                const shapes = visual.querySelectorAll('.shape');
                shapes.forEach((shape, index) => {
                    const depth = (index + 1) * 15; // varied depth
                    gsap.to(shape, {
                        x: x * depth,
                        y: y * depth,
                        rotation: x * 5,
                        duration: 1,
                        ease: "power2.out"
                    });
                });
            });
        });
    }

    // Modal Logic for Services (if on services page)
    const modal = document.querySelector('.service-modal');
    if (modal) {
        const modalContent = modal.querySelector('.modal-content');
        const closeModal = modal.querySelector('.close-modal');
        const serviceCards = document.querySelectorAll('.service-card');
        const bookBtn = document.getElementById('modal-book-btn');

        serviceCards.forEach(card => {
            card.addEventListener('click', () => {
                const serviceId = card.dataset.id;
                const title = card.querySelector('h3').innerText;
                const desc = card.dataset.desc;
                const img = card.dataset.img;

                // Populate Modal
                document.getElementById('modal-title').innerText = title;
                document.getElementById('modal-desc').innerText = desc;
                document.getElementById('modal-img').src = img || 'https://placehold.co/600x400';
                
                // Update booking link with pre-selected service
                if(bookBtn) bookBtn.href = `reservations.php?service=${encodeURIComponent(title)}`;

                // Show Modal
                modal.classList.add('active');
                gsap.fromTo(modalContent, {scale: 0.8, opacity: 0}, {scale: 1, opacity: 1, duration: 0.3});
            });
        });

        const closeIt = () => {
            gsap.to(modalContent, {scale: 0.8, opacity: 0, duration: 0.2, onComplete: () => {
                modal.classList.remove('active');
            }});
        };

        closeModal.addEventListener('click', closeIt);
        
        // Close on click outside
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeIt();
        });
    }
});
