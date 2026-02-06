// NAV cambia color al hacer scroll (ya tenías)
window.addEventListener("scroll", () => {
    const nav = document.getElementById("mainNav");
    if (window.scrollY > 50) nav.classList.add("scrolled");
    else nav.classList.remove("scrolled");
});

// EFECTO LETRA POR LETRA (mejorado para hero h1)
document.addEventListener("DOMContentLoaded", () => {
    const titulo = document.querySelector(".hero-copy h1");
    if (titulo) {
        const texto = titulo.innerText;
        titulo.innerHTML = "";
        [...texto].forEach((letra, i) => {
            const span = document.createElement("span");
            span.textContent = letra === " " ? "&nbsp;" : letra;  // Maneja espacios
            span.style.opacity = 0;
            span.style.animation = `letra 0.05s forwards ${i * 0.05}s`;
            titulo.appendChild(span);
        });
    }
});

// SCROLL SUAVE A SECCIONES
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});

// VALIDACIÓN SIMPLE FORM
const form = document.getElementById("contactForm");
if (form) {
    form.addEventListener("submit", (e) => {
        if (!form.checkValidity()) {
            e.preventDefault();
            form.classList.add('was-validated');
        }
    });
}

// ANIMACIÓN EN CAROUSEL PRENSA (rebote mejorado)
const press = document.getElementById("pressCarousel");
if (press) {
    press.addEventListener("slide.bs.carousel", () => {
        const activeImg = press.querySelector(".carousel-item.active img");
        if (activeImg) {
            activeImg.style.animation = "none";
            setTimeout(() => activeImg.style.animation = "bounceLogo 2.4s infinite ease-in-out", 10);
        }
    });
}

// ANIMACIÓN FADE-IN AL CARGAR SECCIONES (usando Intersection Observer)
const sections = document.querySelectorAll("section");
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add("fade-in-visible");
        }
    });
}, { threshold: 0.1 });

sections.forEach(section => {
    section.classList.add("fade-in");
    observer.observe(section);
});