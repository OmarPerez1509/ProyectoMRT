<?php
// --- LÓGICA PHP ---
$siteName = "Reingeniería Femenina A.C.";
$currentYear = date("Y");

$socialLinks = [
    'facebook' => "https://www.facebook.com/lety.motacarrillo",
    'instagram' => "https://www.instagram.com/lety.motacarrillo/",
    'whatsapp' => "https://wa.me/525543818496"
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Inicio | <?php echo $siteName; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Cinzel:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/StyleRF_Inicio.css">
    
</head>
<body>

    <div id="preloader"><i class="fas fa-crown loader-logo"></i></div>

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
                    <li class="nav-item"><a class="nav-link active" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_NuestraCausa.php">Nuestra Causa</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_ApoyoJuridico.php">Jurídico</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_ApoyoPsicologico.php">Psicológico</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_Talleres.php">Talleres</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_Galeria.php">Galeria</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_Contacto.php">Contacto</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="home-hero">
        <div class="hero-overlay"></div>
        
        <div class="container h-100 d-flex align-items-center justify-content-center">
            <div class="hero-content" data-aos="fade-up" data-aos-duration="1500">
                
                <h1 class="display-hero brand-font">
                    Rompamos el círculo <br>
                    <span class="highlight-gold">Mujer Estratégica</span>
                </h1>
                
                <p class="hero-lead">
                    No solo buscamos sanar, buscamos transformar. <br>
                    Del dolor al poder.
                </p>
                
                <div class="d-flex justify-content-center flex-wrap gap-3">
                    <a href="reingenieriaf_Contacto.php" class="btn-hero">Necesito Ayuda</a>
                    <a href="reingenieriaf_NuestraCausa.php" class="btn-outline">Conocer Servicios</a>
                </div>
            </div>
        </div>
    </header>

    <section class="services-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-down">
                <h2 class="brand-font text-white display-5">NUESTROS PILARES</h2>
                <div style="width: 80px; height: 3px; background: var(--gold-gradient); margin: 20px auto; border-radius: 2px;"></div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="pillar-card text-center">
                        <i class="fas fa-balance-scale pillar-icon"></i>
                        <h3 class="brand-font text-white h4 mb-3">Defensa Jurídica</h3>
                        <p class="text-white-50 mb-4">Asesoría legal estratégica y gratuita para que tus derechos sean inquebrantables.</p>
                        <a href="reingenieriaf_ApoyoJuridico.php" class="text-warning text-decoration-none small fw-bold text-uppercase stretched-link">Ver Detalles <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="150">
                    <div class="pillar-card text-center">
                        <i class="fas fa-hand-holding-heart pillar-icon"></i>
                        <h3 class="brand-font text-white h4 mb-3">Apoyo Psicológico</h3>
                        <p class="text-white-50 mb-4">Procesos terapéuticos profundos para sanar el trauma y reconstruir la fortaleza interior.</p>
                        <a href="reingenieriaf_ApoyoPsicologico.php" class="text-warning text-decoration-none small fw-bold text-uppercase stretched-link">Ver Detalles <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="pillar-card text-center">
                        <i class="fas fa-chalkboard-teacher pillar-icon"></i>
                        <h3 class="brand-font text-white h4 mb-3">Talleres</h3>
                        <p class="text-white-50 mb-4">Formación de alto nivel para desarrollar inteligencia estratégica y autonomía económica.</p>
                        <a href="reingenieriaf_Talleres.php" class="text-warning text-decoration-none small fw-bold text-uppercase stretched-link">Ver Detalles <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="leader-section">
        <div class="container">
            <div class="leader-card-luxury" data-aos="zoom-in">
                <div class="row g-0 align-items-center">
                    
                    <div class="col-lg-5">
                        <div class="leader-img-frame">
                            <img src="img/letygood.jpg" alt="Dra. Leticia Mota" class="leader-img">
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="leader-content-box">
                            <span class="text-warning small text-uppercase fw-bold mb-2 ls-2 d-block">Fundadora & Presidenta</span>
                            <h2 class="brand-font text-white leader-title">Dra. Leticia Mota Carrillo</h2>
                            <div class="border-start border-3 border-warning ps-4 mb-4">
                                <p class="fst-italic text-white-50 mb-0" style="font-size: 1.1rem;">
                                    "El verdadero liderazgo femenino no pide permiso, construye realidades. Transformamos la manufactura en Mentefactura."
                                </p>
                            </div>
                            <p class="text-white-50 mb-5">
                                Líder en Consultoría Organizacional, Coach de Vida Certificada y activista incansable. Su visión ha impactado a miles de mujeres a través de Reingeniería Femenina A.C.
                            </p>
                            <div>
                                <a href="reingenieriaf_Talleres.php" class="btn btn-outline-light rounded-pill px-5">Ver Trayectoria Completa</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <section class="cta-wow-section">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>

        <div class="container">
            <div class="cta-card-wow" data-aos="fade-up">
                <i class="fas fa-infinity mb-4 fa-3x" style="color: white; filter: drop-shadow(0 0 10px #ff007f);"></i>
                <h2 class="brand-font text-white display-5 mb-2">NO ESTÁS SOLA</h2>
                <h4 class="text-uppercase mb-4" style="color: #ff007f; letter-spacing: 2px; font-weight: 800; font-size: 1.2rem;">Tu Red de Poder</h4>
                
                <p class="lead text-white mb-5" style="font-weight: 300; font-size: clamp(1rem, 2vw, 1.2rem);">
                    Hay una comunidad de mujeres líderes, abogadas y psicólogas listas para sostenerte.<br>
                    <strong>La transformación comienza con un mensaje.</strong>
                </p>
                
                <a href="reingenieriaf_Contacto.php" class="btn-glow">
                    <i class="fas fa-heart me-2"></i> Contáctanos Ahora
                </a>
            </div>
        </div>
    </section>

    <footer class="mt-auto text-white py-5">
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
    <script src="js/ScriptRF_Inicio.js"></script>


</body>
</html>