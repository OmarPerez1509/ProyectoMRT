<?php
// mentefacturing_Galeria.php
// Sección: Galería Visual / Trayectoria
// Nivel: Titan Edition / Aura Background (INTEGRADO)

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Configuración
$company = [
    'name' => 'MENTEFACTURING',
    'whatsapp_clean' => '525543818496',
    'email' => 'letymota2003@yahoo.com.mx',
    'facebook' => 'https://www.facebook.com/MentefacturingCentroDeEvaluacion',
    'instagram' => 'https://www.instagram.com/lety.motacarrillo/',
    
    // Navegación
    'link_inicio' => 'mentefacturing.php',
    'link_contable' => 'mentefacturing_contable.php',
    'link_admin' => 'mentefacturing_administrativa.php',
    'link_fiscal' => 'mentefacturing_fiscal_legal.php',
    'link_galeria' => 'mentefacturing_Galeria.php',
    'link_contacto' => 'mentefacturing_contacto.php'
];

// Array de imágenes
$galleryItems = [
    ['src' => 'img/Mente2.jpeg', 'title' => 'Tarjeta De Contacto', 'desc' => 'Solicita tu Asesoría Virtual o presencial.', 'type' => 'wide'],
    ['src' => 'img/Mente3.jpeg', 'title' => 'Constancia', 'desc' => 'Constancia Nasser International.', 'type' => 'normal'],
    ['src' => 'img/FLYER-RF.jpeg', 'title' => 'La mujer Como lider', 'desc' => 'Vive el Día Naranja.', 'type' => 'normal'],
    ['src' => 'img/Mente4.jpeg', 'title' => 'Nombramiento', 'desc' => 'Nombramiento por ANDL.', 'type' => 'normal'],
    ['src' => 'img/Mente5.jpeg', 'title' => 'Premio a la Excelencia', 'desc' => 'Reconocimiento nacional.', 'type' => 'tall'],
    ['src' => 'img/Mente6.jpeg', 'title' => 'Capacitación Continua', 'desc' => 'Desarrollo de competencias.', 'type' => 'normal'],
    ['src' => 'img/Mente7.jpeg', 'title' => 'Conferencia', 'desc' => 'Foro De Seguridad.', 'type' => 'normal'],
    ['src' => 'img/Mente8.jpeg', 'title' => 'Lider Nacional 2025', 'desc' => 'UAEM TEXCOCO.', 'type' => 'extra wide'],
    ['src' => 'img/Mente9.jpeg', 'title' => 'Titulo', 'desc' => 'Recibo de Titulo De Licenciada En Derecho', 'type' => 'tall'],
    ['src' => 'img/Mente10.jpeg', 'title' => '3er Aniversario', 'desc' => 'Premio Internacional.', 'type' => 'normal'],
    ['src' => 'img/Mente2.jpeg', 'title' => 'Tarjeta De Contacto', 'desc' => 'Solicita tu Asesoría Virtual o presencial.', 'type' => 'wide'],
    ['src' => 'img/Mente3.jpeg', 'title' => 'Constancia', 'desc' => 'Constancia Nasser International.', 'type' => 'normal'],
      ['src' => 'img/Mente2.jpeg', 'title' => 'Tarjeta De Contacto', 'desc' => 'Solicita tu Asesoría Virtual o presencial.', 'type' => 'wide'],
    ['src' => 'img/Mente11.jpeg', 'title' => 'Consejo Consultivo Empresarial Nacional Del AIFA', 'desc' => 'Consejo del AIFA.', 'type' => 'normal'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mentefacturing | Trayectoria Visual</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,400&family=Montserrat:wght@200;300;400;500;600&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    
    <style>
        :root {
            --void-black: #050505;
            --champagne-gold: #d4af37;
            --text-white: #fcfbf9;
        }

        /* --- PRELOADER "GALERÍA" --- */
        #preloader { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: #000; z-index: 99999; display: flex; justify-content: center; align-items: center; }
        .loader-text { font-family: 'Cormorant Garamond', serif; font-size: 3.5rem; color: var(--champagne-gold); letter-spacing: 8px; font-weight: 700; opacity: 0; transform: translateY(20px); text-shadow: 0 0 30px rgba(212, 175, 55, 0.5); }
        .loader-line { width: 0%; height: 3px; background: var(--champagne-gold); margin-top: 15px; box-shadow: 0 0 15px var(--champagne-gold); }

        /* --- BACKGROUND PROFESIONAL --- */
        body { background-color: var(--void-black); color: var(--text-white); font-family: 'Montserrat', sans-serif; overflow-x: hidden; }
        
        /* Imagen de fondo Fija (AURA) */
        .fixed-bg {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -2;
            background: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=2070&auto=format&fit=crop') center/cover no-repeat;
            opacity: 0.15; /* Sutil para que no moleste */
            filter: grayscale(100%) contrast(1.2);
        }
        .noise-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: -1; opacity: 0.04; background: url('https://grainy-gradients.vercel.app/noise.svg'); }
        
        /* --- NAVBAR --- */
        .navbar { background: rgba(0,0,0,0.9); backdrop-filter: blur(10px); padding: 1rem 0; border-bottom: 1px solid rgba(212, 175, 55, 0.3); }
        .navbar-brand { font-family: 'Cormorant Garamond', serif; font-size: 1.8rem; color: #fff !important; font-weight: 700; letter-spacing: 2px; }
        .nav-link { color: rgba(255,255,255,0.7) !important; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; transition: 0.3s; margin: 0 0.5rem; }
        .nav-link:hover, .nav-link.active { color: var(--champagne-gold) !important; }
        .home-icon-btn { width: 40px; height: 40px; border: 1px solid rgba(255,255,255,0.2); display: flex; justify-content: center; align-items: center; border-radius: 50%; color: #fff; transition: 0.4s; text-decoration: none; margin-right: 15px; }
        .home-icon-btn:hover { background: var(--champagne-gold); border-color: var(--champagne-gold); color: #000; }
        .btn-nav-contact { border: 1px solid var(--champagne-gold); padding: 8px 25px; color: var(--champagne-gold); text-transform: uppercase; font-size: 0.75rem; text-decoration: none; transition: 0.4s; display: inline-block; }
        .btn-nav-contact:hover { background: var(--champagne-gold); color: #000; }

        /* --- HERO --- */
        .hero { padding: 160px 0 60px; text-align: left; position: relative; }
        .hero-title { font-size: clamp(3rem, 5vw, 5rem); line-height: 1; margin-bottom: 1.5rem; font-family: 'Cormorant Garamond', serif; }
        .text-glow { text-shadow: 0 0 30px rgba(212, 175, 55, 0.4); }
        .letter-spacing-2 { letter-spacing: 2px; }
        .reveal { opacity: 0; transform: translateY(30px); }

        /* --- GRID GALERÍA (MASONRY STYLE) --- */
        .gallery-container { padding: 2rem 5%; }
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            grid-auto-rows: 250px;
            gap: 20px;
            grid-auto-flow: dense; /* Magia para encajar piezas */
        }

        /* Tamaños especiales */
        @media (min-width: 768px) {
            .g-wide { grid-column: span 2; }
            .g-tall { grid-row: span 2; }
        }

        .gallery-item {
            position: relative; overflow: hidden; border: 1px solid rgba(255,255,255,0.1);
            transition: 0.4s ease; cursor: pointer; background: #000;
        }
        .gallery-item:hover { transform: translateY(-5px); border-color: var(--champagne-gold); box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        
        .gallery-img { width: 100%; height: 100%; object-fit: cover; transition: 0.7s ease; opacity: 0.8; }
        .gallery-item:hover .gallery-img { transform: scale(1.05); opacity: 1; filter: contrast(1.1); }

        .gallery-overlay {
            position: absolute; bottom: 0; left: 0; width: 100%;
            background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
            padding: 20px; transform: translateY(100%); transition: 0.4s ease;
        }
        .gallery-item:hover .gallery-overlay { transform: translateY(0); }
        .g-title { font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #fff; margin-bottom: 5px; }
        .g-desc { font-size: 0.8rem; color: var(--champagne-gold); text-transform: uppercase; letter-spacing: 1px; }

        /* --- LIGHTBOX MODAL --- */
        #lightboxModal {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.95); z-index: 10000;
            display: flex; justify-content: center; align-items: center;
            opacity: 0; pointer-events: none; transition: 0.3s;
            backdrop-filter: blur(10px);
        }
        #lightboxModal.active { opacity: 1; pointer-events: all; }
        .lightbox-wrapper { position: relative; max-width: 90vw; max-height: 90vh; text-align: center; }
        #lightboxImage { max-width: 100%; max-height: 80vh; border: 1px solid var(--champagne-gold); box-shadow: 0 0 50px rgba(0,0,0,0.8); }
        .lightbox-caption { margin-top: 15px; color: #fff; }
        #captionTitle { display: block; font-family: 'Cormorant Garamond', serif; font-size: 2rem; color: var(--champagne-gold); }
        #closeLightbox {
            position: absolute; top: 30px; right: 30px; background: none; border: none;
            color: #fff; font-size: 2rem; cursor: pointer; transition: 0.3s;
        }
        #closeLightbox:hover { color: var(--champagne-gold); transform: rotate(90deg); }

        /* Footer */
        footer { background: #020202; padding: 5rem 0 2rem; border-top: 1px solid rgba(212, 175, 55, 0.1); text-align: center; }
        .social-link { color: rgba(255,255,255,0.6); transition: 0.3s; border: 1px solid rgba(255,255,255,0.1); width: 50px; height: 50px; display: inline-flex; justify-content: center; align-items: center; border-radius: 50%; margin: 0 8px; text-decoration: none; }
        .social-link:hover { color: var(--void-black); background: var(--champagne-gold); border-color: var(--champagne-gold); }
        .btn-luxury { display: inline-block; padding: 15px 40px; border: 1px solid rgba(255,255,255,0.2); color: white; text-decoration: none; text-transform: uppercase; letter-spacing: 2px; font-size: 0.8rem; transition: 0.4s; }
        .btn-luxury:hover { background: var(--champagne-gold); color: #000; }
    </style>
</head>
<body id="top">
    
    <div id="preloader">
        <div class="loader-content">
            <div class="loader-text">GALERÍA</div>
            <div class="loader-line"></div>
        </div>
    </div>

    <div class="fixed-bg"></div>
    <div class="noise-overlay"></div>

    <nav class="navbar navbar-expand-xl fixed-top">
        <div class="container-fluid px-4 px-lg-5">
            <a href="<?php echo $company['link_inicio']; ?>" class="home-icon-btn me-3" title="Ir al Inicio">
                <i class="fas fa-home"></i>
            </a>

            <a class="navbar-brand" href="<?php echo $company['link_inicio']; ?>">
                MENTEFACTURING<span style="color:var(--champagne-gold)">.</span>
            </a>
            
            <button class="navbar-toggler filter-invert" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" style="border: 1px solid var(--champagne-gold);">
                <i class="fas fa-bars text-white"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="<?php echo $company['link_inicio']; ?>">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $company['link_contable']; ?>">Asesoría Contable</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $company['link_admin']; ?>">Asesoría Administrativa</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $company['link_fiscal']; ?>">Asesoría Fiscal y Legal</a></li>
                    <li class="nav-item">
                        <a class="nav-link active" href="<?php echo $company['link_galeria']; ?>" style="color:var(--champagne-gold)!important;">
                            <i class="fas fa-camera-retro me-1 small-icon"></i> Galería
                        </a>
                    </li>
                    <li class="nav-item ms-xl-4 mt-3 mt-xl-0">
                        <a class="btn-nav-contact" href="<?php echo $company['link_contacto']; ?>">Contacto</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container-fluid px-5">
            <div class="row">
                <div class="col-lg-9">
                    <span class="text-white letter-spacing-2 text-uppercase d-block mb-3 reveal" style="opacity:0.7">Legado Visual</span>
                    <h1 class="hero-title text-white reveal">
                        Nuestra <br>
                        <span class="text-glow" style="color:var(--champagne-gold)">Trayectoria.</span>
                    </h1>
                    <p class="text-white mt-4 lead reveal" style="opacity: 0.9; max-width: 650px; font-size: 1.2rem;">
                        Más que servicios, construimos historias de éxito. Un recorrido visual por los momentos clave, alianzas y resultados que definen la excelencia de Mentefacturing.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="gallery-container">
        <div class="gallery-grid">
            <?php foreach ($galleryItems as $index => $item): 
                $gridClass = '';
                if ($item['type'] === 'wide') $gridClass = 'g-wide';
                if ($item['type'] === 'tall') $gridClass = 'g-tall';
                if ($item['type'] === 'extra wide') $gridClass = 'g-wide'; // Ajuste simple
            ?>
                <div class="gallery-item reveal <?php echo $gridClass; ?>" 
                     onclick="openLightbox('<?php echo $item['src']; ?>', '<?php echo addslashes($item['title']); ?>', '<?php echo addslashes($item['desc']); ?>')">
                    
                    <img src="<?php echo $item['src']; ?>" alt="<?php echo $item['title']; ?>" class="gallery-img" loading="lazy">
                    
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <div class="g-title"><?php echo $item['title']; ?></div>
                            <div class="g-desc"><?php echo $item['desc']; ?></div>
                        </div>
                        <i class="fas fa-expand-arrows-alt text-white position-absolute top-0 end-0 m-4 opacity-75" style="font-size: 1.2rem;"></i>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section style="padding: 5rem 0; border-top: 1px solid rgba(255,255,255,0.05);">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8 reveal">
                    <h2 class="display-6 text-white serif mb-4">Sea parte de nuestra próxima historia de éxito.</h2>
                    <a href="<?php echo $company['link_contacto']; ?>" class="btn-luxury mt-3">Iniciar Proyecto</a>
                </div>
            </div>
        </div>
    </section>

    <div id="lightboxModal">
        <button id="closeLightbox" onclick="closeLightbox()"><i class="fas fa-times"></i></button>
        <div class="lightbox-wrapper" onclick="event.stopPropagation()">
            <img id="lightboxImage" src="" alt="Galería Full">
            <div class="lightbox-caption">
                <span id="captionTitle"></span>
                <span id="captionDesc" class="d-block small text-gold mt-2"></span>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="footer-logo" style="font-family:'Cormorant Garamond',serif; font-size:2rem; color:#fff; margin-bottom:1rem;">
                MENTEFACTURING<span style="color:var(--champagne-gold)">.</span>
            </div>
            
            <div class="d-flex justify-content-center gap-4 mb-5">
                <a href="<?php echo $company['facebook']; ?>" target="_blank" class="social-link"><i class="fab fa-facebook-f fa-lg"></i></a>
                <a href="<?php echo $company['instagram']; ?>" target="_blank" class="social-link"><i class="fab fa-instagram fa-lg"></i></a>
                <a href="https://wa.me/<?php echo $company['whatsapp_clean']; ?>" target="_blank" class="social-link"><i class="fab fa-whatsapp fa-lg"></i></a>
            </div>

            <p class="text-muted small text-uppercase letter-spacing-2">
                &copy; 2026 Mentefacturing S.C. Todos los derechos reservados.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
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
    </script>
</body>
</html>