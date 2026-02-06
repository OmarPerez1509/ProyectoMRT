    // ANIMACIÓN DE ENTRADA (PRELOADER GALERÍA)
        window.addEventListener('load', () => {
            const tl = gsap.timeline();
            tl.to(".loader-text", { opacity: 1, y: 0, duration: 1.2, ease: "power3.out" })
              .to(".loader-line", { width: "100%", duration: 0.8, ease: "power2.inOut" })
              .to("#preloader", { y: "-100%", duration: 1.5, ease: "power4.inOut", delay: 0.5 })
              .from(".reveal", { y: 50, opacity: 0, duration: 1, stagger: 0.1, ease: "power3.out" }, "-=0.5");
        });

        // SCROLL TRIGGER
        gsap.registerPlugin(ScrollTrigger);
        gsap.utils.toArray('.reveal').forEach(element => {
            gsap.fromTo(element, 
                { opacity: 0, y: 50 },
                {
                    opacity: 1, y: 0, duration: 1, ease: 'power3.out',
                    scrollTrigger: {
                        trigger: element,
                        start: "top 90%",
                        toggleActions: "play none none reverse"
                    }
                }
            );
        });

        // LIGHTBOX LOGIC
        const modal = document.getElementById('lightboxModal');
        const modalImg = document.getElementById('lightboxImage');
        const captionTitle = document.getElementById('captionTitle');
        const captionDesc = document.getElementById('captionDesc');

        function openLightbox(src, title, desc) {
            modalImg.src = src;
            captionTitle.innerText = title;
            captionDesc.innerText = desc;
            modal.classList.add('active');
        }

        function closeLightbox() {
            modal.classList.remove('active');
            setTimeout(() => { modalImg.src = ''; }, 300);
        }

        // Cerrar con tecla ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape") closeLightbox();
        });