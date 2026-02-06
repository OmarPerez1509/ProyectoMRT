<?php
// reingenieriaf_Galeria.php
// Galería Masonry Premium con Fondo Elegante

$siteName = "Reingeniería Femenina A.C.";
$currentYear = date("Y");

// Redes Sociales
$socialLinks = [
    'facebook' => "https://www.facebook.com/lety.motacarrillo",
    'instagram' => "https://www.instagram.com/lety.motacarrillo/",
    'whatsapp' => "https://wa.me/525543818496"
];

// IMÁGENES DE TRAYECTORIA (Simuladas - REEMPLAZA LAS URL CON TUS FOTOS)
$galleryImages = [
    [
        'url' => './img/imgRF1.jpeg', 
        'title' => 'Gala De Renacimiento y Gratitud', 
        'desc' => 'Conferencias Magistrales',
        'category' => 'eventos'
    ],
    [
        'url' => 'img/imgRF.jpeg', 
        'title' => 'Taller de Fin de Año', 
        'desc' => 'Taller  online',
        'category' => 'eventos'
    ],
     [
        'url' => './img/RF1.jpg', 
        'title' => '500 MUJERES QUE INSPIRAN', 
        'desc' => 'Representando a la mujer',
        'category' => 'trayectoria'
    ],
    [
        'url' => './img/RF2.jpg', 
        'title' => '500 MUJERES QUE INSPIRAN', 
        'desc' => 'Representando a la mujer',
        'category' => 'trayectoria'
    ],
     [
        'url' => './img/RF3.jpeg', 
        'title' => 'Conversatorio', 
        'desc' => 'El papel de las mujeres en la literatura',
        'category' => 'eventos'
    ],
     [
        'url' => './img/RF4.jpeg', 
        'title' => 'Encuentro De Mujeres', 
        'desc' => 'Voces que transforman',
        'category' => 'eventos'
    ],
    [
        'url' => 'img/RF5.jpeg', 
        'title' => 'fraternidad CEAPRAJ', 
        'desc' => 'Mujeres de Poder',
        'category' => 'comunidad'
    ],
     [
        'url' => 'img/FLYER-RF.jpeg', 
        'title' => 'La Mujer Como Lider De Negocios', 
        'desc' => 'Vive el Día Naranja',
        'category' => 'comunidad'
    ],
     [
        'url' => 'img/LETYBG.png', 
        'title' => 'DRA.LETICIA MOTA CARRILLO', 
        'desc' => 'Impulsando el empoderamiento femenino',
        'category' => 'comunidad'
    ],
      [
        'url' => 'img/LETYBG2.png', 
        'title' => 'Trayectoria Dra.Leticia Mota', 
        'desc' => 'MI TRAYECTORIA',
        'category' => 'trayectoria'
    ],
      [
        'url' => 'img/LETYBG3.png', 
        'title' => 'Experirencia y Docencia', 
        'desc' => 'Más de 35 años de Trayectoria como: ',
        'category' => 'trayectoria'
    ],
      [
        'url' => 'img/LETYBG4.png', 
        'title' => 'Liderazgo Actual', 
        'desc' => 'Presidenta de Reingeniería Femenina A.C.',
        'category' => 'trayectoria'
    ],
      [
        'url' => 'img/LETYBG5.png', 
        'title' => 'COACHGING Y ASESORÍA', 
        'desc' => 'Cert6ificada como:',
        'category' => 'trayectoria'
    ],
      [
        'url' => 'img/LETYBG6.png', 
        'title' => 'DRA.LETICIA MOTA CARRILLO', 
        'desc' => 'Comunicación y medios',
        'category' => 'trayectoria'
    ],
     [
        'url' => 'img/LETYBG7.png',
        'title' => 'DRA.LETICIA MOTA CARRILLO', 
        'desc' => 'Misión y Visión',
        'category' => 'comunidad'
    ],
     [
        'url' => 'img/lety4.jpeg', 
        'title' => 'Departamento De Promoción De la Inversión y El Emprendimiento', 
        'desc' => 'Direccion De Desarrollo Económico',
        'category' => 'trayectoria'
    ],
     [
        'url' => 'img/lety9.jpeg', 
        'title' => 'Dra. Leticia Mota Carrillo', 
        'desc' => 'Constancia de participación',
        'category' => 'trayectoria'
    ],
     [
        'url' => 'img/lety10.jpeg', 
        'title' => 'Segundo Congreso Iberoamericano De Literatura', 
        'desc' => 'Constancia de participación',
        'category' => 'trayectoria'
    ],
     [
        'url' => 'img/RF-9.jpeg', 
        'title' => 'World Leaders Organization,OMLID,S.C', 
        'desc' => 'Constancia de participación',
        'category' => 'trayectoria'
    ],
     [
        'url' => 'img/Dra.CREDENCIAL.jpeg', 
        'title' => 'Credencial Oficial', 
        'desc' => 'Credencial Oficial de Reingeniería Femenina A.C.',
        'category' => 'comunidad'
    ]
    
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>GALERIA DE EVENTOS | <?php echo $siteName; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Cinzel:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/StyleRF_Galeria.css">
</head>
<body>

    <div id="preloader">
        <i class="fas fa-camera-retro pulse-icon"></i>
        <h4 class="text-white mt-3 brand-font">LEGADO</h4>
    </div>

    <nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
        <div class="nav-capsule">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="fas fa-crown me-2 text-warning"></i>
                <div class="d-flex flex-column" style="line-height: 1;">
                    <span class="brand-font text-brand-light">REINGENIERÍA</span>
                    <span style="font-size: 0.65rem; color: #ff99c8; letter-spacing: 2px; font-weight: 700;">FEMENINA A.C.</span>
                </div>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <i class="fas fa-bars text-white" id="menuIcon"></i>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navMenu">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item"><a class="nav-link" href="reingenieriafinicio.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_NuestraCausa.php">Nuestra Causa</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_ApoyoJuridico.php">Jurídico</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_ApoyoPsicologico.php">Psicológico</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_Talleres.php">Talleres</a></li>
                    <li class="nav-item"><a class="nav-link active" href="reingenieriaf_Galeria.php">Galería</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_Contacto.php">Contacto</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="gallery-hero-compact">
        <div class="hero-overlay-dark"></div>
        <div class="container position-relative z-2 text-center" data-aos="fade-down">
            <span class="zen-badge mb-3 d-inline-block">MEMORIA VIVA</span>
            <h1 class="brand-font text-white display-4">Trayectoria de Impacto</h1>
            <p class="text-white-50 lead">Momentos que han transformado vidas bajo la guía de la Dra. Leticia Mota.</p>
        </div>
    </header>

    <section class="gallery-section">
        <div class="container">
            <div class="row mb-5 justify-content-center" data-aos="fade-up">
                <div class="col-12 text-center">
                    <div class="filter-container">
                        <button class="filter-btn active" data-filter="all">Todo</button>
                        <button class="filter-btn" data-filter="trayectoria">Trayectoria</button>
                        <button class="filter-btn" data-filter="eventos">Eventos</button>
                        <button class="filter-btn" data-filter="comunidad">Comunidad</button>
                    </div>
                </div>
            </div>

            <div class="masonry-grid" id="galleryGrid">
                <?php foreach ($galleryImages as $index => $img): ?>
                <div class="masonry-item <?php echo $img['category']; ?>" data-aos="fade-up" data-aos-delay="100">
                    <div class="gallery-card-premium" onclick="openLightbox('<?php echo $img['url']; ?>', '<?php echo $img['title']; ?>', '<?php echo $img['desc']; ?>')">
                        <img src="<?php echo $img['url']; ?>" alt="<?php echo $img['title']; ?>" loading="lazy">
                        <div class="premium-overlay">
                            <div class="overlay-text">
                                <span class="cat-label"><?php echo ucfirst($img['category']); ?></span>
                                <h3><?php echo $img['title']; ?></h3>
                                <p><?php echo $img['desc']; ?></p>
                                <div class="expand-icon"><i class="fas fa-expand-alt"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <div id="lightbox" class="lightbox-modal">
        <span class="close-btn" onclick="closeLightbox()">&times;</span>
        <div class="lightbox-content">
            <img id="lightbox-img" src="" alt="Full View">
            <div class="lightbox-caption">
                <h3 id="lightbox-title"></h3>
                <p id="lightbox-desc"></p>
            </div>
        </div>
    </div>

    <footer class="py-5 mt-auto text-white bg-black border-top border-secondary">
        <div class="container text-center">
            <h4 class="brand-font mb-4 text-warning">Reingeniería Femenina A.C.</h4>
            <div class="d-flex justify-content-center gap-3 flex-wrap mb-4">
                <a href="<?php echo $socialLinks['facebook']; ?>" target="_blank" class="social-btn-branded fb-brand"><i class="fab fa-facebook-f"></i></a>
                <a href="<?php echo $socialLinks['instagram']; ?>" target="_blank" class="social-btn-branded ig-brand"><i class="fab fa-instagram"></i></a>
                <a href="<?php echo $socialLinks['whatsapp']; ?>" target="_blank" class="social-btn-branded wa-brand"><i class="fab fa-whatsapp"></i></a>
            </div>
            <p class="small text-white-50 mb-0">&copy; <?php echo $currentYear; ?> Todos los derechos reservados.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="JS/scriptRF_Galeria.js"></script>
</body>
</html>