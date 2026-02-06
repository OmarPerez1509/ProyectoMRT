<?php
// mentefacturing_fiscal_legal.php
// Sección: Asesoría Fiscal y Legal
// Nivel: Titan Edition / Corporate Defense
// Actualización: CSS/JS Integrado + Efectos GSAP

error_reporting(E_ALL);
ini_set('display_errors', 1);

$company = [
    'name' => 'MENTEFACTURING',
    'whatsapp_clean' => '525543818496',
    'email' => 'letymota2003@yahoo.com.mx',
    // Redes Sociales
    'facebook' => 'https://www.facebook.com/MentefacturingCentroDeEvaluacion',
    'instagram' => 'https://www.instagram.com/lety.motacarrillo/',
    
    // Navegación
    'link_inicio' => 'mentefacturing.php',
    'link_contable' => 'mentefacturing_contable.php',
    'link_admin' => 'mentefacturing_administrativa.php',
    'link_fiscal' => 'mentefacturing_fiscal_legal.php',
    'link_galeria' => 'mentefacturing_galeria.php',
    'link_contacto' => 'mentefacturing_contacto.php'
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mentefacturing | Blindaje Fiscal y Legal</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,400&family=Montserrat:wght@200;300;400;500;600&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <link rel="stylesheet" href="css/Mente_Legal.css">
</head>
<body id="top">
    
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
                    
                    <li class="nav-item"><a class="nav-link active" href="<?php echo $company['link_fiscal']; ?>">Asesoría Fiscal y Legal</a></li>
                    
                    <li class="nav-item">
                        <a class="nav-link special-link" href="<?php echo $company['link_galeria']; ?>">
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
        <div class="hero-bg"></div>
        <div class="hero-overlay"></div>
        <div class="container-fluid hero-content">
            <div class="row">
                <div class="col-lg-9">
                    <span class="text-gold letter-spacing-2 text-uppercase d-block mb-3 reveal">Blindaje Corporativo</span>
                    <h1 class="hero-title text-white reveal">
                        Asesoría  <br>
                        <span class="serif text-gold text-glow">Fiscal y Legal</span>
                    </h1>
                    <p class="text-white mt-4 lead reveal" style="opacity: 0.8; max-width: 650px; font-size: 1.2rem;">
                        Protegemos su patrimonio ante un entorno fiscal cambiante. Estrategias de alto nivel para el cumplimiento normativo y la defensa de sus intereses ante autoridades.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="bio-section" style="padding: 6rem 0;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0 sticky-top" style="top: 120px; z-index: 1;">
                    <span class="text-uppercase letter-spacing-2 text-gold">Enfoque</span>
                    <h2 class="display-4 text-white serif mb-4 reveal">El arte de la defensa estratégica.</h2>
                    <p class="text-white mb-4 reveal" style="font-size: 1.1rem;">
                        En el mundo empresarial actual, el riesgo legal y fiscal es una constante. No basta con reaccionar; es necesario anticipar. En Mentefacturing, construimos muros de contención jurídica que permiten a su empresa operar con libertad.
                    </p>
                    <ul class="list-unstyled text-muted reveal">
                        <li class="text-white"><i class="fas fa-check text-gold me-2"></i> Actualización Fiscal.</li>
                        <li class="text-white"><i class="fas fa-check text-gold me-2"></i> Enfoque Preventivo.</li>
                        <li class="text-white"><i class="fas fa-check text-gold me-2"></i> Defensa ante diferentes instituciones públicas como el SAT e IMSS.</li>
                    </ul>
                </div>
                
                <div class="col-lg-5 offset-lg-1 reveal">
                    <div style="border: 1px solid rgba(212,175,55,0.2); padding: 40px; background: rgba(43,10,16,0.15);">
                        <i class="fas fa-quote-left fa-2x text-gold mb-3 opacity-50"></i>
                        <p class="text-white fst-italic fs-5">
                            "La mejor defensa no es el litigio, es la prevención estratégica y el cumplimiento impecable de la normativa vigente."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="services-section" style="background: #0b0b0b; padding: 6rem 0;">
        <div class="container">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-9">
                    <div class="gold-line mx-auto reveal"></div>
                    <h2 class="display-5 text-white serif mb-3 reveal">Soluciones Jurídicas</h2>
                    <p class="text-white reveal">Blindaje integral para la tranquilidad del empresario.</p>
                </div>
            </div>

            <div class="row g-4">
                
                <div class="col-md-6 col-lg-4 reveal">
                    <div class="detail-card">
                        <div class="icon-box"><i class="fas fa-chess-king"></i></div>
                        <h3 class="text-white serif mb-3">Planeación Fiscal</h3>
                        <p class="text-white small">Diseño de estrategias apegadas a la ley para optimizar la carga tributaria. Maximizamos sus utilidades dentro del marco legal vigente.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 reveal">
                    <div class="detail-card">
                        <div class="icon-box"><i class="fas fa-gavel"></i></div>
                        <h3 class="text-white serif mb-3">Defensa Legal</h3>
                        <p class="text-white small">Representación jurídica ante actos de autoridad. Interposición de recursos de revocación, juicios de nulidad y amparos.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 reveal">
                    <div class="detail-card">
                        <div class="icon-box"><i class="fas fa-building"></i></div>
                        <h3 class="text-white serif mb-3">Derecho Corporativo</h3>
                        <p class="text-white small">Constitución de sociedades, elaboración de actas de asamblea (ordinarias/extraordinarias), poderes y contratos mercantiles.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 reveal">
                    <div class="detail-card">
                        <div class="icon-box"><i class="fas fa-clipboard-check"></i></div>
                        <h3 class="text-white serif mb-3">Compliance</h3>
                        <p class="text-white small">Auditoría legal preventiva (Due Diligence). Revisamos que su empresa cumpla con todas las normativas laborales y fiscales.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 reveal">
                    <div class="detail-card">
                        <div class="icon-box"><i class="fas fa-handshake"></i></div>
                        <h3 class="text-white serif mb-3"> Fusiones, Escisiones y Adquisiciones</h3>
                        <p class="text-white small">Asesoría en la compra, venta o fusión de empresas. Valoración de riesgos legales y estructuración de acuerdos.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 reveal">
                    <div class="detail-card">
                        <div class="icon-box"><i class="fas fa-shield-alt"></i></div>
                        <h3 class="text-white serif mb-3">Protección Patrimonial</h3>
                        <p class="text-white small">Estrategias para separar y proteger el patrimonio personal de los socios del riesgo operativo de la empresa.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="bio-section" style="background: linear-gradient(to bottom, #080808, #1a0508); padding: 6rem 0;">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 mb-5 reveal">
                    <h2 class="display-4 text-white serif mb-4">Metodología de Blindaje</h2>
                    <p class="text-white mb-4" style="font-size: 1.1rem;">
                        No dejamos cabos sueltos. Nuestro proceso asegura cobertura total desde la prevención hasta la resolución.
                    </p>
                    <a href="<?php echo $company['link_contacto']; ?>" class="btn-luxury mt-4">Asesoría Jurídica</a>
                </div>
                
                <div class="col-lg-6 offset-lg-1">
                    <div class="defense-step reveal">
                        <div class="defense-icon"><i class="fas fa-search"></i></div>
                        <div>
                            <h5 class="text-white serif">1. Detección de Riesgos</h5>
                            <p class="text-white small mb-0">Analizamos su situación actual para encontrar vulnerabilidades ante el SAT, IMSS o terceros.</p>
                        </div>
                    </div>
                    <div class="defense-step reveal">
                        <div class="defense-icon"><i class="fas fa-file-contract"></i></div>
                        <div>
                            <h5 class="text-white serif">2. Regularización Documental</h5>
                            <p class="text-white small mb-0">Ponemos en orden sus actas, contratos y obligaciones fiscales para tener "la casa en orden".</p>
                        </div>
                    </div>
                    <div class="defense-step reveal">
                        <div class="defense-icon"><i class="fas fa-shield-alt"></i></div>
                        <div>
                            <h5 class="text-white serif">3. Implementación de Blindaje</h5>
                            <p class="text-white small mb-0">Aplicamos estrategias legales y fiscales que protegen los activos y el flujo de efectivo.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="py-5" style="background: url('https://www.transparenttextures.com/patterns/carbon-fibre.png'), #1a0508;">
        <div class="container py-5 text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8 reveal">
                    <h2 class="display-4 text-white serif mb-4">No espere una contingencia.</h2>
                    <p class="lead text-white mb-5">El costo de la prevención es una fracción del costo de la corrección.</p>
                    <a href="<?php echo $company['link_contacto']; ?>" class="btn-luxury">Blindar mi Empresa</a>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-logo">MENTEFACTURING<span class="text-gold">.</span></div>
            
            <div class="d-flex justify-content-center gap-4 mb-5">
                <a href="<?php echo $company['facebook']; ?>" target="_blank" class="social-link">
                    <i class="fab fa-facebook-f fa-lg"></i>
                </a>
                <a href="<?php echo $company['instagram']; ?>" target="_blank" class="social-link">
                    <i class="fab fa-instagram fa-lg"></i>
                </a>
                <a href="https://wa.me/<?php echo $company['whatsapp_clean']; ?>" target="_blank" class="social-link">
                    <i class="fab fa-whatsapp fa-lg"></i>
                </a>
            </div>

            <p class="text-muted small text-uppercase letter-spacing-2">
                &copy; 2026 Mentefacturing S.C. Todos los derechos reservados.<br>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="JS/Mente_Legal.js"></script>
</body>
</html>