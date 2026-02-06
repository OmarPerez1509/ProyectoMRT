<?php
// mentefacturing_contable.php
// Sección: Asesoría Contable
// Nivel: Titan Edition / Corporate Luxury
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
    <title>Mentefacturing</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,400&family=Montserrat:wght@200;300;400;500;600&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <link rel="stylesheet" href="css/Mente_Contable.css">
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
                    
                    <li class="nav-item"><a class="nav-link active" href="<?php echo $company['link_contable']; ?>">Asesoría Contable</a></li>
                    
                    <li class="nav-item"><a class="nav-link" href="<?php echo $company['link_admin']; ?>">Asesoría Administrativa</a></li>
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
                    <span class="text-gold letter-spacing-2 text-uppercase d-block mb-3 reveal">División Financiera</span>
                    <h1 class="hero-title text-white reveal">
                        Asesoría <br>
                        <span class="serif text-gold text-glow">Contable</span>
                    </h1>
                    <p class="text-white mt-4 lead reveal" style="opacity: 0.8; max-width: 600px; font-size: 1.2rem;">
                        Transformamos datos crudos en decisiones de poder. Sistemas contables de grado corporativo diseñados para brindar claridad total y seguridad a la alta dirección.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="bio-section">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-9">
                    <div class="gold-line reveal"></div>
                    <h2 class="display-5 text-white serif mb-4 reveal">El Lenguaje de los Negocios</h2>
                    <p class="bio-text reveal" style="font-size: 1.3rem; color: #ccc;">
                        Una contabilidad impecable no es solo un requisito legal; es la base de la inteligencia corporativa. En Mentefacturing, elevamos la contabilidad tradicional a una herramienta de dominio, proporcionando estados financieros analíticos que permiten una visión clara del presente y una proyección sólida del futuro.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="services-section" style="background: #0b0b0b; padding: 5rem 0;">
        <div class="container">
            <div class="row g-4">
                
                <div class="col-md-6 reveal">
                    <div class="detail-card">
                        <div class="icon-box"><i class="fas fa-balance-scale"></i></div>
                        <h3 class="text-white serif mb-3">Contabilidad General & Electrónica</h3>
                        <p class="text-white">Registro sistemático y cronológico de todas las operaciones. Cumplimiento estricto con las NIF y envío puntual de contabilidad electrónica al SAT.</p>
                        <ul class="list-unstyled text-muted mt-4 small">
                            <li class="text-white"><i class="fas fa-check text-gold me-2"></i> Pólizas de Diario, Ingreso y Egreso</li>
                            <li class="text-white"><i class="fas fa-check text-gold me-2"></i> Conciliaciones Bancarias</li>
                            <li class="text-white"><i class="fas fa-check text-gold me-2"></i> Balanza de Comprobación</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-6 reveal">
                    <div class="detail-card">
                        <div class="icon-box"><i class="fas fa-chart-pie"></i></div>
                        <h3 class="text-white serif mb-3">Estados Financieros Analíticos</h3>
                        <p class="text-white">Más allá del balance general. Elaboramos reportes financieros detallados con ratios de liquidez, rentabilidad y solvencia para la toma de decisiones.</p>
                        <ul class="list-unstyled text-muted mt-4 small">
                            <li class="text-white"><i class="fas fa-check text-gold me-2"></i> Estado de Resultados Integral</li>
                            <li class="text-white"><i class="fas fa-check text-gold me-2"></i> Flujo de Efectivo</li>
                            <li class="text-white"><i class="fas fa-check text-gold me-2"></i> Análisis de Variaciones</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-6 reveal">
                    <div class="detail-card">
                        <div class="icon-box"><i class="fas fa-file-invoice-dollar"></i></div>
                        <h3 class="text-white serif mb-3">Nómina Ejecutiva</h3>
                        <p class="text-white">Cálculo preciso y confidencial. Manejo de incidencias, cálculo de impuestos (ISR, IMSS, INFONAVIT) y timbrado de recibos, garantizando el bienestar de su capital humano.</p>
                    </div>
                </div>

                <div class="col-md-6 reveal">
                    <div class="detail-card">
                        <div class="icon-box"><i class="fas fa-search-dollar"></i></div>
                        <h3 class="text-white serif mb-3">Auditoría Interna & Saneamiento</h3>
                        <p class="text-white">Revisión exhaustiva de registros previos para detectar inconsistencias, riesgos o áreas de oportunidad. Saneamiento de cuentas para una salud financiera transparente.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="bio-section" style="background: #080808; padding: 6rem 0;">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 mb-5 mb-lg-0 sticky-top" style="top: 120px; height: fit-content; z-index: 1;">
                    <span class="text-uppercase letter-spacing-2 text-gold">Metodología</span>
                    <h2 class="display-4 text-white serif mb-4">Protocolo de Precisión.</h2>
                    <p class="text-white mb-5">
                        Nuestro enfoque garantiza que cada cifra cuente una historia veraz sobre su empresa.
                    </p>
                    <a href="<?php echo $company['link_contacto']; ?>" class="btn-luxury">Iniciar Auditoría <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
                
                <div class="col-lg-6 offset-lg-1">
                    <div class="process-step reveal">
                        <h4 class="text-white serif">01. Diagnóstico Inicial</h4>
                        <p class="text-white">Evaluamos la situación actual de sus registros, sistema ERP y cumplimiento fiscal previo para identificar brechas.</p>
                    </div>
                    <div class="process-step reveal">
                        <h4 class="text-white serif">02. Estructuración</h4>
                        <p class="text-white">Diseñamos el catálogo de cuentas a la medida de su operación y establecemos los flujos de información documental.</p>
                    </div>
                    <div class="process-step reveal">
                        <h4 class="text-white serif">03. Procesamiento & Análisis</h4>
                        <p class="text-white">Registro diario y supervisión. Generación mensual de estados financieros con interpretación ejecutiva.</p>
                    </div>
                    <div class="process-step reveal">
                        <h4 class="text-white serif">04. Estrategia Continua</h4>
                        <p class="text-white">Reuniones trimestrales para evaluar resultados y ajustar la estrategia financiera hacia los objetivos anuales.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="py-5" style="background: url('https://www.transparenttextures.com/patterns/carbon-fibre.png'), #1a0508;">
        <div class="container py-5 text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8 reveal">
                    <h2 class="display-4 text-white serif mb-4">La claridad financiera comienza aquí.</h2>
                    <p class="lead text-white mb-5">Deje los números en manos expertas y enfóquese en hacer crecer su negocio.</p>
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
    
    <script src="js/Mente_Contable.js"></script>
</body>
</html>