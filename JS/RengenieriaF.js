// Inicializar AOS
AOS.init({
    duration: 1200, 
    once: true,
    offset: 100,
    easing: 'ease-out-quart'
});

// Efecto Parallax suave al mover el mouse
document.addEventListener('mousemove', (e) => {
    const mist1 = document.querySelector('.rose-mist.top-right');
    const mist2 = document.querySelector('.rose-mist.bottom-left');
    const portal = document.querySelector('.interactive-portal');
    
    // Mueve la niebla
    if(mist1 && mist2) {
        const x = e.clientX / window.innerWidth;
        const y = e.clientY / window.innerHeight;
        mist1.style.transform = `translate(-${x * 30}px, ${y * 30}px) scale(1.1)`;
        mist2.style.transform = `translate(${x * 30}px, -${y * 30}px) scale(1.1)`;
    }
    
    // Mueve el portal sutilmente
    if(portal) {
        const x = e.clientX / window.innerWidth - 0.5;
        const y = e.clientY / window.innerHeight - 0.5;
        // Solo desplazamiento, sin rotación forzada
        portal.style.transform = `translate(-50%, -50%) translate3d(${x * 15}px, ${y * 15}px, 0)`;
    }
});