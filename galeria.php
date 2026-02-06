<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería | Dra. Leticia Mota</title>
    
    <!-- Fuentes Premium -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Iconos FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="css/bootstrap.min.css">
        <link rel="stylesheet" href="css/galeria.css">
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand-block">
            <span class="brand-logo">DRA. LETICIA</span>
        </div>
        <nav class="nav-menu">
            <a href="lety.php" class="nav-link"><span class="nav-num">01</span> Inicio</a>
            <a href="trayectoria.php" class="nav-link"><span class="nav-num">02</span> Trayectoria</a>
            <a href="logros.php" class="nav-link"><span class="nav-num">03</span> Logros</a>
            <a href="biografia.php" class="nav-link"><span class="nav-num">04</span> Biografía</a>
            <a href="temas.php" class="nav-link"><span class="nav-num">05</span> Temas</a>
            <a href="galeria.php" class="nav-link active"><span class="nav-num">06</span> Galería</a>
            <a href="contacto.php" class="nav-link"><span class="nav-num">07</span> Contacto</a>
        </nav>
    </aside>

    <!-- CONTENIDO -->
    <main class="main-content">
        
        <a href="index.php" class="home-btn" title="Volver al Inicio"><i class="fas fa-home"></i></a>

        <div class="section-header">
            <h1 class="section-title">Galería de Eventos</h1>
            <p class="section-desc">Momentos clave, conferencias y talleres exclusivos.</p>
        </div>

        <div class="marquee-wrapper">
            
            <!-- FILA 1: Mueve a la IZQUIERDA -->
            <div class="marquee-container">
                <div class="marquee-track scroll-left">
                    <!-- SET 1 DE IMÁGENES -->
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG.PNG" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG2.PNG" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG3.PNG" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG4.PNG" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG5.PNG" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/letygood.jpg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety11.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/Constancialety.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/ConstanciaCona.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/ConstanciaFes.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/DRA.CREDENCIAL.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety1.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety2.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety3.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety4.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety5.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety6.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety7.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety8.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/LETY9.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/LETY10.jpeg" alt="Evento"></div>



                    <!-- DUPLICADO (Para efecto infinito) -->
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG.PNG" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG2.PNG" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG3.PNG" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG4.PNG" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG5.PNG" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/letygood.jpg" alt="Evento"></div>
                      <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety11.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/Constancialety.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/ConstanciaCona.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/ConstanciaFes.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/DRA.CREDENCIAL.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety1.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety2.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety3.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety4.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety5.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety6.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety7.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety8.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/LETY9.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/LETY10.jpeg" alt="Evento"></div>
                </div>
            </div>

            <!-- FILA 2: Mueve a la DERECHA -->
            <div class="marquee-container">
                <div class="marquee-track scroll-right">
                    <!-- SET 1 (Orden inverso o diferente) -->
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG5.PNG" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG4.PNG" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/letygood.jpg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG2.PNG" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG3.PNG" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG.PNG" alt="Evento"></div>
                      <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety11.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/Constancialety.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/ConstanciaCona.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/ConstanciaFes.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/DRA.CREDENCIAL.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety1.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety2.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety3.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety4.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety5.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety6.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety7.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety8.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/LETY9.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/LETY10.jpeg" alt="Evento"></div>

                    <!-- DUPLICADO -->
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG5.PNG" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG4.PNG" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/letygood.jpg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG2.PNG" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG3.PNG" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img2/LETYBG.PNG" alt="Evento"></div>
                      <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety11.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/Constancialety.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/ConstanciaCona.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/ConstanciaFes.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/DRA.CREDENCIAL.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety1.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety2.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety3.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety4.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety5.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety6.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety7.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/lety8.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/LETY9.jpeg" alt="Evento"></div>
                    <div class="gallery-item" onclick="openLightbox(this)"><img src="img/LETY10.jpeg" alt="Evento"></div>
                </div>
            </div>

        </div>

    </main>

    <!-- LIGHTBOX (Visor de imagen grande) -->
    <div class="lightbox" id="lightbox">
        <i class="fas fa-times close-btn" onclick="closeLightbox()"></i>
        <img src="" alt="Zoom" class="lightbox-img" id="lightbox-img">
    </div>

    <script>
        // Lógica simple para abrir/cerrar el visor de imágenes
        const lightbox = document.getElementById('lightbox');
        const lightboxImg = document.getElementById('lightbox-img');

        function openLightbox(element) {
            const imgSrc = element.querySelector('img').src;
            lightboxImg.src = imgSrc;
            lightbox.classList.add('active');
        }

        function closeLightbox() {
            lightbox.classList.remove('active');
        }

        // Cerrar al dar clic fuera de la imagen
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) {
                closeLightbox();
            }
        });
    </script>

</body>
</html>