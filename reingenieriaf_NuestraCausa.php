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
    <title>Nuestra Causa | <?php echo $siteName; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Cinzel:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/StyleRF_Causa.css">

</head>
<body>

    <div class="ambient-aura">
        <div class="aura-orb orb-1"></div>
        <div class="aura-orb orb-2"></div>
        <div class="aura-orb orb-3"></div>
    </div>

    <div id="preloader">
        <i class="fas fa-heart loader-logo"></i>
        <div class="loader-line"></div>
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
                    <li class="nav-item"><a class="nav-link active" href="reingenieriaf_NuestraCausa.php">Nuestra Causa</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_ApoyoJuridico.php">Jurídico</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_ApoyoPsicologico.php">Psicológico</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_Talleres.php">Talleres</a></li>
                     <li class="nav-item"><a class="nav-link" href="reingenieriaf_Galeria.php">Galeria</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_Contacto.php">Contacto</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="cause-hero">
        <div class="hero-overlay-cinema"></div>
        <div class="hero-content" data-aos="fade-up" data-aos-duration="1200">
            <span class="hero-subtitle">Sobre Nosotros</span>
            <h1 class="display-hero brand-font">El Corazón de la <br>Reingeniería</h1>
            <p class="hero-desc">
                Más que una asociación, somos un movimiento vivo que transforma la vulnerabilidad en potencia estratégica. Construimos un legado de liderazgo consciente y autonomía plena.
            </p>
        </div>
    </header>

    <section class="impact-section">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="0">
                    <div class="impact-card-premium">
                        <i class="fas fa-hourglass-half impact-icon"></i>
                        <span class="impact-number">5+</span>
                        <span class="impact-label">Años de Lucha</span>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="100">
                    <div class="impact-card-premium">
                        <i class="fas fa-female impact-icon"></i>
                        <span class="impact-number">800+</span>
                        <span class="impact-label">Mujeres Ayudadas</span>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="200">
                    <div class="impact-card-premium">
                        <i class="fas fa-chalkboard-teacher impact-icon"></i>
                        <span class="impact-number">50+</span>
                        <span class="impact-label">Talleres Impartidos</span>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="300">
                    <div class="impact-card-premium">
                        <i class="fas fa-map-marker-alt impact-icon"></i>
                        <span class="impact-number">1</span>
                        <span class="impact-label">Sede Activa</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-mvv">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="ultra-card">
                        <i class="fas fa-bullseye mvv-icon-ultra"></i>
                        <h3 class="brand-font mvv-title">Misión</h3>
                        <p class="mvv-text">
                            Ser el catalizador principal que impulse a las mujeres hacia un "Liderazgo Consciente". Proveemos las herramientas jurídicas, psicológicas y de Mentefactura para transitar de la dependencia a la libertad total.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="150">
                    <div class="ultra-card">
                        <i class="fas fa-eye mvv-icon-ultra"></i>
                        <h3 class="brand-font mvv-title">Visión</h3>
                        <p class="mvv-text">
                            Consolidarnos como el referente nacional en Desarrollo Organizacional Humano con perspectiva de género, redefiniendo los estándares éticos de intervención social y empoderamiento real.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="ultra-card">
                        <i class="fas fa-gem mvv-icon-ultra"></i>
                        <h3 class="brand-font mvv-title">Valores</h3>
                        <p class="mvv-text">
                            <span class="d-block mb-2"><strong class="text-warning">Excelencia:</strong> Calidad total en cada servicio.</span>
                            <span class="d-block mb-2"><strong class="text-warning">Sororidad:</strong> Tejemos redes de apoyo inquebrantables.</span>
                            <span class="d-block"><strong class="text-warning">Justicia:</strong> Defensa estratégica de derechos.</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="manifesto-section">
        <div class="manifesto-overlay"></div>
        <div class="container">
            <p class="manifesto-text" data-aos="fade-up">
                "No creemos en empoderar a la mujer, creemos que la mujer ya tiene el poder; nuestra tarea es quitar los obstáculos para que pueda ejercerlo."
            </p>
        </div>
    </section>

    <section class="timeline-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-down">
                <h2 class="display-5 brand-font text-white">Nuestra Trayectoria</h2>
                <div style="width: 80px; height: 3px; background: var(--gold-gradient); margin: 20px auto;"></div>
            </div>
            
            <div class="timeline-line"></div>

            <div class="timeline-item" data-aos="fade-right">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <span class="timeline-year">2019</span>
                    <h4 class="brand-font">El Inicio</h4>
                    <p class="text-white-50">Nace la idea de Reingeniería Femenina ante la necesidad urgente de apoyo integral para mujeres en Coacalco.</p>
                </div>
            </div>

            <div class="timeline-item" data-aos="fade-left">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <span class="timeline-year">2021</span>
                    <h4 class="brand-font">Consolidación Legal</h4>
                    <p class="text-white-50">Nos constituimos formalmente como Asociación Civil, ampliando nuestra capacidad de ayuda jurídica y psicológica.</p>
                </div>
            </div>

            <div class="timeline-item" data-aos="fade-right">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <span class="timeline-year">2023</span>
                    <h4 class="brand-font">Premio Nacional</h4>
                    <p class="text-white-50">Nuestra fundadora recibe el reconocimiento nacional por el impacto social generado a través del modelo de Mentefactura.</p>
                </div>
            </div>
            </div>
    </section>

    <section class="team-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-down">
                <span class="text-uppercase fw-bold text-white-50" style="letter-spacing: 4px; font-size: 0.8rem;">Nuestro Consejo</span>
                <h2 class="display-4 brand-font text-white mt-2">Liderazgo de Excelencia</h2>
                <div style="width: 80px; height: 3px; background: var(--gold-gradient); margin: 25px auto;"></div>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-md-6 col-lg-3" data-aos="fade-up">
                    <div class="exec-card">
                        <img src="img2/DRA.CREDENCIAL.jpeg" class="exec-img" alt="Dra. Leticia">
                        <div class="exec-gradient"></div>
                        <div class="exec-frame"></div>
                        <div class="exec-info">
                            <span class="exec-role">Fundadora y Presidenta</span>
                            <h3 class="exec-name">Dra. Leticia Mota</h3>
                            <div class="exec-bio">
                                Premio Nacional 2023. Coach de Vida Certificada, Directora de Mentefacturing y líder visionaria en transformación organizacional.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="exec-card">
                        <img src="img2/CONSEJERO.ALEJANDRO.jpeg" class="exec-img" alt="Lic. Alejandro">
                        <div class="exec-gradient"></div>
                        <div class="exec-frame"></div>
                        <div class="exec-info">
                            <span class="exec-role">Consejero</span>
                            <h3 class="exec-name">Lic. Alejandro</h3>
                            <div class="exec-bio">
                                Especialista en Salud Emocional e intervención en crisis. Estratega en bienestar integral y resiliencia.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="exec-card">
                        <img src="img2/TESORERO.RICARDO.jpeg" class="exec-img" alt="Lic. Ricardo">
                        <div class="exec-gradient"></div>
                        <div class="exec-frame"></div>
                        <div class="exec-info">
                            <span class="exec-role">Tesorero</span>
                            <h3 class="exec-name">Lic. Ricardo</h3>
                            <div class="exec-bio">
                                Gestión financiera de alto nivel, desarrollo de capital inteligente y planeación estratégica de recursos.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="exec-card">
                        <img src="img2/SECRETARIA.LETICIA.jpeg" class="exec-img" alt="Lic. Leticia">
                        <div class="exec-gradient"></div>
                        <div class="exec-frame"></div>
                        <div class="exec-info">
                            <span class="exec-role">Secretaria</span>
                            <h3 class="exec-name">Lic. Leticia</h3>
                            <div class="exec-bio">
                                Coordinación operativa y enlace institucional vital para el fortalecimiento de redes de apoyo.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 text-center" style="background: linear-gradient(to top, #000, rgba(46,0,87,0.2));">
        <div class="container" data-aos="zoom-in">
            <h3 class="brand-font text-white mb-4 display-6">¿Quieres ser parte del cambio?</h3>
            <a href="reingenieriaf_Contacto.php" class="btn-gold-premium">
                <i class="fas fa-hand-holding-heart me-2"></i> ÚNETE AHORA
            </a>
        </div>
    </section>

    <footer class="text-white py-5">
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
    <script src="js/ScriptRF_Causa.js"></script>
</body>
</html>