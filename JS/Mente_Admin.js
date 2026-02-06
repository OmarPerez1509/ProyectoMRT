// JS: Mente_Admin.js
// Controla animaciones GSAP para la sección administrativa

window.addEventListener('load', () => {
    
    // Registrar Plugin ScrollTrigger
    gsap.registerPlugin(ScrollTrigger);

    // 1. Animación de Entrada del HERO
    const tl = gsap.timeline();
    tl.to(".hero-subtitle", { opacity: 1, y: 0, duration: 1, ease: "power3.out", delay: 0.2 })
      .to(".hero-title", { opacity: 1, y: 0, duration: 1.2, ease: "power3.out" }, "-=0.7")
      .to(".hero-bg", { scale: 1, duration: 2, ease: "power2.out" }, "-=1.2")
      .to(".hero-text", { opacity: 0.8, y: 0, duration: 1 }, "-=0.5");

    // 2. Animación al hacer Scroll (Reveal genérico)
    gsap.utils.toArray('.reveal').forEach(elem => {
        gsap.fromTo(elem, 
            { opacity: 0, y: 50 }, 
            {
                scrollTrigger: {
                    trigger: elem,
                    start: "top 85%" 
                },
                opacity: 1,
                y: 0,
                duration: 1,
                ease: "power2.out"
            }
        );
    });
    
    // 3. Stagger para los síntomas (tarjetas de diagnóstico)
    if(document.querySelector('.symptom-card')) {
        gsap.from(".symptom-card", {
            scrollTrigger: { trigger: ".bio-section", start: "top 75%" },
            x: 30, opacity: 0, duration: 0.8, stagger: 0.2, ease: "power2.out"
        });
    }

    // 4. Stagger para las tarjetas de servicios
    if(document.querySelector('.detail-card')) {
        gsap.from(".detail-card", {
            scrollTrigger: { trigger: ".services-section", start: "top 75%" },
            y: 50, opacity: 0, duration: 0.8, stagger: 0.1, ease: "power3.out"
        });
    }
});