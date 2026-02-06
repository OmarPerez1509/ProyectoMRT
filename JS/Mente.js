// js/Mente.js
// Lógica de UI + Conexión WhatsApp
// Nivel: Titan Edition

// --- CUSTOM CURSOR ---
const cursorDot = document.querySelector('.cursor-dot');
const cursorOutline = document.querySelector('.cursor-outline');

if (cursorDot && cursorOutline) {
    window.addEventListener('mousemove', (e) => {
        const posX = e.clientX;
        const posY = e.clientY;

        cursorDot.style.left = `${posX}px`;
        cursorDot.style.top = `${posY}px`;

        cursorOutline.animate({
            left: `${posX}px`,
            top: `${posY}px`
        }, { duration: 500, fill: "forwards" });
    });
}

// --- PRELOADER ---
window.addEventListener('load', () => {
    const preloader = document.getElementById("preloader");
    if (preloader) {
        gsap.to("#preloader", {
            y: "-100%",
            duration: 1.5,
            delay: 1,
            ease: "power4.inOut"
        });
        gsap.from(".hero-title", {
            y: 100, opacity: 0, duration: 1.5, delay: 1.8, ease: "power4.out"
        });
        gsap.from(".hero-bg", {
            scale: 1.3, duration: 3, delay: 1, ease: "power2.out"
        });
    }
});

// --- SCROLL ANIMATIONS ---
gsap.registerPlugin(ScrollTrigger);

gsap.utils.toArray(".reveal").forEach(elem => {
    gsap.from(elem, {
        scrollTrigger: {
            trigger: elem,
            start: "top 80%"
        },
        y: 50,
        opacity: 0,
        duration: 1,
        ease: "power2.out"
    });
});

// --- NAVBAR EFFECT ---
window.addEventListener('scroll', () => {
    const nav = document.querySelector('.navbar');
    const backToTop = document.getElementById('backToTop');
    
    if (nav) {
        if (window.scrollY > 50) {
            nav.style.background = "rgba(5, 5, 5, 0.9)";
            nav.style.backdropFilter = "blur(20px)";
            nav.style.padding = "1rem 3%";
            if(backToTop) backToTop.classList.add('show');
        } else {
            nav.style.background = "transparent";
            nav.style.backdropFilter = "none";
            nav.style.padding = "1.5rem 3%";
            if(backToTop) backToTop.classList.remove('show');
        }
    }
});

// --- WHATSAPP FUNCTION (CORREGIDA) ---
function sendWhatsapp() {
    let name = document.getElementById('name').value;
    let company = document.getElementById('company').value;
    let subject = document.getElementById('subject').value;
    
    // CORRECCIÓN: Obtenemos el teléfono desde el atributo HTML del botón
    // porque PHP no funciona dentro de archivos .js
    let btn = document.getElementById('btnWhatsapp');
    let phone = btn ? btn.getAttribute('data-phone') : "525543818496"; // Fallback por seguridad
    
    if(!name) name = "Un Cliente";
    if(!company) company = "una empresa";
    if(!subject) subject = "Información general";
    
    // Mensaje formateado profesionalmente
    let msg = `*SOLICITUD DE CONTACTO DESDE WEB*%0A%0A`;
    msg += `Hola Dra. Lety, soy *${name}* de la organización *${company}*.%0A%0A`;
    msg += `Me interesa platicar sobre: *${subject}*.%0A%0A`;
    msg += `Quedo atento a su respuesta.`;
    
    window.open(`https://wa.me/${phone}?text=${msg}`, '_blank');
}

// --- STATS COUNTER ---
const stats = document.querySelectorAll('.stat-number');
if (stats.length > 0) {
    stats.forEach(stat => {
        let target = +stat.getAttribute('data-target');
        gsap.to(stat, {
            innerText: target,
            duration: 2,
            snap: { innerText: 1 },
            scrollTrigger: { trigger: ".stats-section", start: "top 80%" },
            ease: "power1.inOut",
            onUpdate: function() {
                stat.innerHTML = Math.ceil(this.targets()[0].innerText) + (target === 100 ? '%' : '+');
            }
        });
    });
}

// --- STAGGER SERVICES ---
if (document.querySelector(".service-item")) {
    gsap.from(".service-item", {
        scrollTrigger: { trigger: "#servicios", start: "top 75%" },
        x: -50, opacity: 0, duration: 0.8, stagger: 0.2, ease: "power3.out"
    });
}