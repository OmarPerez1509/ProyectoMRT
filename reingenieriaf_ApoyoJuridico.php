<?php
// --- LÓGICA PHP ---
$siteName = "Reingeniería Femenina A.C.";
$currentYear = date("Y");

// Redes Sociales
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
    <title>Apoyo Jurídico | <?php echo $siteName; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Cinzel:wght@400;600;700;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/StyleRF_Juridico.css">
</head>
<body>

    <div class="aura-container">
        <div class="aura-blob blob-1"></div>
        <div class="aura-blob blob-2"></div>
    </div>

    <div id="preloader">
        <i class="fas fa-balance-scale loader-icon"></i>
        <h4 class="text-white mt-3 brand-font" style="letter-spacing: 3px;">JUSTICIA</h4>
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
                    <li class="nav-item"><a class="nav-link active" href="reingenieriaf_ApoyoJuridico.php">Jurídico</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_ApoyoPsicologico.php">Psicológico</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_Talleres.php">Talleres</a></li>
                     <li class="nav-item"><a class="nav-link" href="reingenieriaf_Galeria.php">Galeria</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_Contacto.php">Contacto</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="juridico-hero">
        <div class="hero-overlay-gradient"></div>
        <div class="hero-content">
            <span class="hero-badge">PROTECCIÓN LEGAL GRATUITA</span>
            <h1 class="hero-title">Tu Escudo, Tu Derecho</h1>
            <p class="hero-text-p">
                No estás sola. Brindamos asesoría jurídica especializada para mujeres, rompiendo barreras y construyendo un camino hacia la justicia y la libertad.
            </p>
            <div>
                <a href="reingenieriaf_Contacto.php" class="btn-hero-premium">
                    <i class="fas fa-calendar-check me-2"></i> AGENDAR CITA JURÍDICA
                </a>
            </div>
        </div>
    </header>

    <section class="shield-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-down">
                <h2 class="display-5 brand-font text-white">Áreas de Defensa</h2>
                <div style="width: 60px; height: 3px; background: var(--neon-pink); margin: 20px auto;"></div>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="0">
                    <div class="justice-card">
                        <div class="jc-icon-box"><i class="fas fa-gavel"></i></div>
                        <h3 class="jc-title">Violencia de Género</h3>
                        <p class="jc-text">Acompañamiento legal inmediato para denuncias y órdenes de protección ante agresores.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
                    <div class="justice-card">
                        <div class="jc-icon-box"><i class="fas fa-heart-broken"></i></div>
                        <h3 class="jc-title">Divorcio y Separación</h3>
                        <p class="jc-text">Asesoría en trámites de divorcio incausado, separación de bienes y disolución del vínculo.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
                    <div class="justice-card">
                        <div class="jc-icon-box"><i class="fas fa-child"></i></div>
                        <h3 class="jc-title">Guarda y Custodia</h3>
                        <p class="jc-text">Defensa de los derechos de tus hijos, pensiones alimenticias y régimen de visitas justo.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
                    <div class="justice-card">
                        <div class="jc-icon-box"><i class="fas fa-file-contract"></i></div>
                        <h3 class="jc-title">Derechos Laborales</h3>
                        <p class="jc-text">Asesoría contra el acoso laboral, despido injustificado por embarazo o discriminación.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" style="background: linear-gradient(to bottom, rgba(0,0,0,0.8), rgba(20,0,20,0.9)); border-top: 1px solid rgba(255,255,255,0.05); border-bottom: 1px solid rgba(255,255,255,0.05);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-4 mb-lg-0 text-center" data-aos="fade-right">
                    <i class="fas fa-balance-scale text-warning" style="font-size: 5rem; opacity: 0.8; text-shadow: 0 0 30px rgba(255, 193, 7, 0.4);"></i>
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    <span class="text-uppercase" style="color: #ff99c8; letter-spacing: 2px; font-weight: 600; font-size: 0.9rem;">Marco Jurídico Fundamental</span>
                    <h2 class="brand-font text-white mt-2 mb-4">Ley General de las Mujeres a una Vida Libre de Violencia</h2>
                    <p class="text-white-50 lead" style="font-weight: 300;">
                        Esta ley tiene por objeto establecer la coordinación entre la Federación, las entidades federativas y los municipios para prevenir, sancionar y erradicar la violencia contra las mujeres.
                    </p>
                    <div class="mt-4 p-4" style="background: rgba(255,255,255,0.05); border-left: 4px solid #d4af37; border-radius: 4px;">
                        <p class="text-white mb-0 fst-italic">
                            "Garantizamos tu derecho a una vida libre de violencia, conforme a los principios de igualdad y no discriminación consagrados en la Constitución Política de los Estados Unidos Mexicanos."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" style="background: rgba(255,255,255,0.02);">
        <div class="container py-5">
            <h2 class="text-center brand-font text-white mb-5">Tu Camino a la Justicia</h2>
            
            <div class="process-row">
                <div class="step-glass" data-aos="fade-up">
                    <span class="step-number">01</span>
                    <h4 class="text-white mb-3">Primer Contacto</h4>
                    <p class="text-white-50 small">Contáctanos vía web o WhatsApp. Un asesor escuchará tu caso con total confidencialidad.</p>
                </div>
                <div class="step-glass" data-aos="fade-up" data-aos-delay="100">
                    <span class="step-number">02</span>
                    <h4 class="text-white mb-3">Diagnóstico Legal</h4>
                    <p class="text-white-50 small">Nuestras abogadas evalúan tu situación y determinan la mejor estrategia jurídica.</p>
                </div>
                <div class="step-glass" data-aos="fade-up" data-aos-delay="200">
                    <span class="step-number">03</span>
                    <h4 class="text-white mb-3">Acción y Defensa</h4>
                    <p class="text-white-50 small">Te acompañamos a fiscalías o juzgados. No estás sola en ninguna audiencia.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="cta-box text-center" data-aos="zoom-in">
                <h2 class="brand-font text-white mb-3">¿Necesitas Ayuda Inmediata?</h2>
                <p class="lead text-white-50 mb-4">Tu seguridad es lo primero. Si estás en peligro, contáctanos ahora mismo.</p>
                <a href="reingenieriaf_Contacto.php" class="btn-panic">
                    <i class="fas fa-shield-alt me-2"></i> SOLICITAR ASESORÍA GRATUITA
                </a>
            </div>
        </div>
    </section>

    <footer class="py-5 mt-auto text-white">
        <div class="container text-center">
            <h4 class="brand-font mb-4 text-warning">Reingeniería Femenina A.C.</h4>
            
            <div class="d-flex justify-content-center gap-3 flex-wrap mb-4">
                <a href="<?php echo $socialLinks['facebook']; ?>" target="_blank" class="social-btn-branded fb-brand" title="Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="<?php echo $socialLinks['instagram']; ?>" target="_blank" class="social-btn-branded ig-brand" title="Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="<?php echo $socialLinks['whatsapp']; ?>" target="_blank" class="social-btn-branded wa-brand" title="WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>
            </div>

            <p class="small text-white-50 mb-0">&copy; <?php echo $currentYear; ?> Todos los derechos reservados.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.0/vanilla-tilt.min.js"></script>

    <script src="JS/scriptRF_Juridico.js"></script>
</body>
</html>