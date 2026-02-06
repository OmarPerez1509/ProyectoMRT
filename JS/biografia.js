// Inicializar AOS con una configuración suave para la lectura
AOS.init({
    duration: 1000, // Duración de la animación en ms
    once: true,     // La animación solo ocurre una vez al bajar
    offset: 50,     // Comienza la animación un poco antes de que el elemento entre del todo
    easing: 'ease-out-cubic' // Tipo de transición suave
});