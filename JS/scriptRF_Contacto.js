/* --- js/scriptRF_Contacto.js --- */

// Inicializar AOS
AOS.init({ duration: 1000, once: true });

// Preloader Logic
window.addEventListener('load', () => {
    const preloader = document.getElementById('preloader');
    if(preloader) {
        preloader.style.opacity = '0';
        setTimeout(() => preloader.style.display = 'none', 1000);
    }
});

// Navbar Scroll Logic
window.addEventListener("scroll", () => {
    const nav = document.getElementById("mainNav");
    const menuIcon = document.getElementById("menuIcon");
    
    if (window.scrollY > 50) {
        if(nav) nav.classList.add("scrolled");
        if(menuIcon) { menuIcon.classList.remove("text-white"); menuIcon.classList.add("text-dark"); }
    } else {
        if(nav) nav.classList.remove("scrolled");
        if(menuIcon) { menuIcon.classList.add("text-white"); menuIcon.classList.remove("text-dark"); }
    }
});

// LÓGICA DE ENVÍO A WHATSAPP
function sendToWhatsapp(e) {
    e.preventDefault();
    
    // 1. Obtener valores del formulario
    const name = document.getElementById('name').value;
    const topic = document.getElementById('topic').value;
    const message = document.getElementById('message').value;

    // 2. Obtener número desde la variable global definida en el HTML
    // Si no está definida, se usa un fallback (opcional)
    const phoneNumber = window.waPhoneNumber || "525500000000"; 

    // 3. Formatear mensaje
    const text = `*Hola Reingeniería Femenina A.C.*%0A%0A` +
                 `Mi nombre es: ${name}%0A` +
                 `Asunto: ${topic}%0A` +
                 `Mensaje: ${message}`;

    // 4. Redirigir
    const url = `https://wa.me/${phoneNumber}?text=${text}`;
    window.open(url, '_blank');
}