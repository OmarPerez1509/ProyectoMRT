// Js/lety.js

// Inicializar AOS (Animate On Scroll)
// Esto asegura que las animaciones data-aos funcionen aunque ya no usemos tanto
// en el diseño actual que usa keyframes, pero es buena práctica mantenerlo si
// quieres añadir más elementos animados al hacer scroll.
document.addEventListener('DOMContentLoaded', () => {
    // Verificar si AOS está disponible antes de iniciarlo
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 1000,
            once: true
        });
    }

    // Código adicional para interactividad futura
    // Ejemplo: Menú móvil toggle (si decides implementarlo con JS más adelante)
});