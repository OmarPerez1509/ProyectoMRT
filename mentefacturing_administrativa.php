<?php
// mentefacturing_administrativa.php
// Sección: Ingeniería Administrativa
// Nivel: Titan Edition / Corporate Structure
// Actualización: Texto Completo Integrado sin borrar cabeceras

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

$whatsapp_link = "https://wa.me/" . $company['whatsapp_clean'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mentefacturing | Ingeniería Organizacional</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,400&family=Montserrat:wght@200;300;400;500;600&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    
    <link rel="stylesheet" href="css/Mente_Admin.css">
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
                    
                    <li class="nav-item"><a class="nav-link active" href="<?php echo $company['link_admin']; ?>">Asesoría Administrativa</a></li>
                    
                    <li class="nav-item"><a class="nav-link" href="<?php echo $company['link_fiscal']; ?>">Asesoría Fiscal y Legal</a></li>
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
                    <span class="text-gold letter-spacing-2 text-uppercase d-block mb-3 reveal hero-subtitle">Orden & Estructura</span>
                    <h1 class="hero-title text-white reveal">
                        Asesoría <br>
                        <span class="serif text-gold text-glow">Administrativa</span>
                    </h1>
                    <p class="text-white mt-4 lead reveal hero-text" style="opacity: 0.8; max-width: 600px; font-size: 1.2rem;">
                        Convertimos el caos operativo en sistemas eficientes. Diseñamos la estructura que su empresa necesita para escalar sin romperse.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="bio-section" style="padding: 6rem 0;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 mb-lg-0 sticky-top" style="top: 120px; z-index: 1;">
                    <span class="text-uppercase letter-spacing-2 text-gold">Diagnóstico</span>
                    <h2 class="display-4 text-white serif mb-4 reveal">¿Su empresa crece o solo se infla?</h2>
                    <p class="text-white mb-4 reveal" style="font-size: 1.1rem;">
                        El crecimiento sin orden es el preludio del colapso. Muchas organizaciones aumentan sus ventas, pero disminuyen sus utilidades debido a ineficiencias operativas invisibles.
                    </p>
                    <div class="reveal" style="border-left: 3px solid var(--champagne-gold); padding-left: 20px; font-style: italic; color: #ddd;">
                        "No se puede mejorar lo que no se mide, ni controlar lo que no se documenta."
                    </div>
                </div>
                
                <div class="col-lg-6 offset-lg-1">
                    <div class="symptom-card reveal">
                        <div class="symptom-number">01</div>
                        <div>
                            <h5 class="text-white serif">Duplicidad de Funciones</h5>
                            <p class="text-white mb-0">Personal realizando las mismas tareas o "zonas grises" sin responsable claro.</p>
                        </div>
                    </div>
                    <div class="symptom-card reveal">
                        <div class="symptom-number">02</div>
                        <div>
                            <h5 class="text-white serif">Procesos Artesanales</h5>
                            <p class="text-white mb-0">Dependencia total de personas clave en lugar de sistemas. "Si fulano falta, todo se detiene".</p>
                        </div>
                    </div>
                    <div class="symptom-card reveal">
                        <div class="symptom-number">03</div>
                        <div>
                            <h5 class="text-white serif">Fugas de Recursos</h5>
                            <p class="text-white mb-0">Mermas, compras innecesarias, tiempos muertos y retrabajos que drenan la utilidad neta.</p>
                        </div>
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
                    <h2 class="display-5 text-white serif mb-3 reveal">Desarrollo Humano y Comportamiento Organizacional</h2>
                    <p class="text-white reveal">Intervención estratégica para la optimización de recursos.</p>
                </div>
            </div>

            <div class="row g-4">    
                <div class="col-lg-4 reveal">
                    <div class="detail-card">
                        <div class="icon-box"><i class="fas fa-chess-queen"></i></div>
                        <h3 class="text-white serif mb-4">Análisis y Estrategia</h3>
                        <ul class="service-list">
                            <li>
                                <strong>Análisis de la situación actual</strong>
                                Analizar la situación actual de la empresa, identificar problemas y oportunidades de mejora.
                            </li>
                            <li>
                                <strong>Definición de objetivos</strong>
                                Ayudar a la empresa a definir sus objetivos y metas a corto y largo plazo.
                            </li>
                            <li>
                                <strong>Desarrollo de estrategias</strong>
                                Desarrollar estrategias para alcanzar los objetivos y metas de la empresa.
                            </li>
                            <li>
                                <strong>Análisis de mercado</strong>
                                Analizar el mercado y la competencia para identificar oportunidades y amenazas.
                            </li>
                            <li>
                                <strong>Desarrollo de planes de negocio</strong>
                                Desarrollar planes de negocio y presupuestos para alcanzar los objetivos de la empresa.
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4 reveal">
                    <div class="detail-card">
                        <div class="icon-box"><i class="fas fa-cogs"></i></div>
                        <h3 class="text-white serif mb-4">Mejora de Procesos</h3>
                        <ul class="service-list">
                            <li>
                                <strong>Mejora de procesos</strong>
                                Identificar y mejorar procesos ineficientes o innecesarios para aumentar la productividad y reducir costos.
                            </li>
                            <li>
                                <strong>Gestión de proyectos</strong>
                                Gestionar proyectos específicos para la empresa, como la implementación de un nuevo sistema o la expansión a un nuevo mercado.
                            </li>
                            <li>
                                <strong>Asesoramiento y apoyo</strong>
                                Proporcionar asesoramiento y apoyo continuo a la empresa para ayudarla a alcanzar sus objetivos.
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4 reveal">
                    <div class="detail-card">
                        <div class="icon-box"><i class="fas fa-users-cog"></i></div>
                        <h3 class="text-white serif mb-4">Capital Humano</h3>
                        <ul class="service-list">
                            <li>
                                <strong>Gestión del cambio</strong>
                                Ayudar a la empresa a implementar cambios y gestionar la transición de manera efectiva.
                            </li>
                            <li>
                                <strong>Capacitación y desarrollo</strong>
                                Capacitar a los empleados y directivos en habilidades y conocimientos necesarios para alcanzar los objetivos de la empresa.
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>
    
    <section class="py-5" style="background: url('https://www.transparenttextures.com/patterns/carbon-fibre.png'), #1a0508; border-top: 1px solid rgba(212,175,55,0.2);">
        <div class="container py-5">
            <div class="row mb-5 text-center reveal">
                <div class="col-12">
                    <span class="text-gold text-uppercase letter-spacing-2">Servicios Adicionales</span>
                    <h2 class="text-white serif display-6 mt-2">Auditoría y Gestión</h2>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6 reveal">
                    <div class="p-4" style="background: rgba(0,0,0,0.6); border-left: 3px solid var(--champagne-gold);">
                        <h4 class="text-gold serif h5 mb-2"><i class="fas fa-search me-2"></i> Auditoría y control</h4>
                        <p class="text-white-50 mb-0 small">Realizar auditorías y controles para asegurarse de que la empresa esté cumpliendo con las normas y regulaciones.</p>
                    </div>
                </div>
                <div class="col-md-6 reveal">
                    <div class="p-4" style="background: rgba(0,0,0,0.6); border-left: 3px solid var(--champagne-gold);">
                        <h4 class="text-gold serif h5 mb-2"><i class="fas fa-shield-alt me-2"></i> Gestión de riesgos</h4>
                        <p class="text-white-50 mb-0 small">Identificar y gestionar riesgos potenciales para la empresa.</p>
                    </div>
                </div>
                <div class="col-md-6 reveal">
                    <div class="p-4" style="background: rgba(0,0,0,0.6); border-left: 3px solid var(--champagne-gold);">
                        <h4 class="text-gold serif h5 mb-2"><i class="fas fa-book me-2"></i> Desarrollo de políticas y procedimientos</h4>
                        <p class="text-white-50 mb-0 small">Desarrollar políticas y procedimientos para la empresa.</p>
                    </div>
                </div>
                <div class="col-md-6 reveal">
                    <div class="p-4" style="background: rgba(0,0,0,0.6); border-left: 3px solid var(--champagne-gold);">
                        <h4 class="text-gold serif h5 mb-2"><i class="fas fa-medal me-2"></i> Gestión de la calidad</h4>
                        <p class="text-white-50 mb-0 small">Implementar sistemas de gestión de la calidad para mejorar la eficiencia y la satisfacción del cliente.</p>
                    </div>
                </div>
            </div>

            <div class="row mt-5 text-center reveal">
                <div class="col-12">
                    <a href="<?php echo $whatsapp_link; ?>" class="btn-luxury">SOLICITAR DIAGNÓSTICO</a>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-logo mb-4" style="font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; color: #fff;">
                MENTEFACTURING<span class="text-gold">.</span>
            </div>
            
            <div class="d-flex justify-content-center gap-4 mb-5">
                <a href="<?php echo $company['facebook']; ?>" target="_blank" class="social-link">
                    <i class="fab fa-facebook-f fa-lg"></i>
                </a>
                <a href="<?php echo $company['instagram']; ?>" target="_blank" class="social-link">
                    <i class="fab fa-instagram fa-lg"></i>
                </a>
                <a href="<?php echo $whatsapp_link; ?>" target="_blank" class="social-link">
                    <i class="fab fa-whatsapp fa-lg"></i>
                </a>
            </div>

            <p class="text-muted small text-uppercase letter-spacing-2">
                &copy; 2026 Mentefacturing S.C. Todos los derechos reservados.<br>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="JS/Mente_Admin.js"></script>
</body>
</html>