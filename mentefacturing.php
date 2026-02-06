<?php
// mentefacturing_elite_v3_final.php
// Nivel: TITAN EDITION (RESTORED)
// Estado: Formulario WhatsApp OK + Animación de Entrada OK

error_reporting(E_ALL);
ini_set('display_errors', 1);

// DATOS DE LA EMPRESA
$company = [
    'name' => 'MENTEFACTURING',
    'slogan' => 'Produciendo Capital Inteligente',
    'whatsapp_clean' => '525543818496', // NÚMERO CLAVE
    'email' => 'letymota2003@yahoo.com.mx',
    'address' => 'Parque Residencial Coacalco, Estado de México',
    'facebook' => 'https://www.facebook.com/MentefacturingCentroDeEvaluacion',
    'instagram' => 'https://www.instagram.com/lety.motacarrillo/',
    
    // Rutas
    'link_inicio' => 'index.php',
    'link_contable' => 'mentefacturing_contable.php',
    'link_admin' => 'mentefacturing_administrativa.php',
    'link_fiscal' => 'mentefacturing_fiscal_legal.php',
    'link_galeria' => 'mentefacturing_galeria.php',
    'link_contacto' => 'mentefacturing_contacto.php'
];

$company['whatsapp_link'] = "https://wa.me/" . $company['whatsapp_clean'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mentefacturing | La Excelencia es el Estándar</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,400&family=Montserrat:wght@200;300;400;500;600&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    
    <link rel="stylesheet" href="css/Mente.css">

    <style>
        /* Pantalla Negra de Carga */
        #preloader {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background-color: #020202; /* Negro puro */
            z-index: 99999;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .loader-content {
            text-align: center;
            overflow: hidden;
        }

        .loader-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3.5rem;
            font-weight: 700;
            color: #d4af37; /* Dorado */
            letter-spacing: 8px;
            text-transform: uppercase;
            position: relative;
            opacity: 0; /* Empieza invisible */
            transform: translateY(30px);
        }

        .loader-line {
            width: 0%;
            height: 2px;
            background: #d4af37;
            margin: 15px auto 0;
        }

        /* Ajuste móvil para el preloader */
        @media (max-width: 768px) {
            .loader-text { font-size: 2rem; letter-spacing: 4px; }
        }
    </style>
</head>
<body id="top">

    <div id="preloader">
        <div class="loader-content">
            <div class="loader-text">MENTEFACTURING</div>
            <div class="loader-line"></div>
        </div>
    </div>

    <div class="cursor-dot"></div>
    <div class="cursor-outline"></div>

    <a href="#top" id="backToTop"><i class="fas fa-arrow-up"></i></a>

    <nav class="navbar navbar-expand-xl fixed-top">
        <div class="container-fluid px-4 px-lg-5">
            <a href="<?php echo $company['link_inicio']; ?>" class="home-icon-btn me-3" title="Ir al Inicio">
                <i class="fas fa-home"></i>
            </a>

            <a class="navbar-brand" href="<?php echo $company['link_inicio']; ?>">
                MENTEFACTURING<span style="color:var(--champagne-gold)">.</span>
            </a>
            
            <button class="navbar-toggler filter-invert" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <i class="fas fa-bars text-white"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="<?php echo $company['link_inicio']; ?>">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $company['link_contable']; ?>">Asesoría Contable</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $company['link_admin']; ?>">Asesoría Administrativa</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $company['link_fiscal']; ?>">Asesoría Fiscal y Legal</a></li>
                    <li class="nav-item">
                        <a class="nav-link special-link" href="<?php echo $company['link_galeria']; ?>">
                            <i class="fas fa-camera-retro me-1 small-icon"></i> Galería
                        </a>
                    </li>
                    <li class="nav-item ms-xl-4 mt-3 mt-xl-0">
                        <a class="btn-nav-contact" href="#contacto">Contacto</a>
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
                <div class="col-lg-8">
                    <span class="hero-subtitle">Consultoría Empresarial de Alto Nivel</span>
                    <h1 class="hero-title text-white">
                        Produciendo <br>
                        <span class="serif" style="color:var(--champagne-gold)">Capital Inteligente</span>
                    </h1>
                    <div class="mt-5">
                        <a href="#contacto" class="btn-luxury">Agendar Consulta</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="filosofia" class="bio-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="gold-line"></div>
                    <p class="bio-text reveal">
                        "En <span class="bio-highlight">Mentefacturing</span>, no gestionamos números; orquestamos estrategias. Bajo la dirección de la Dra. Leticia Mota Carrillo, transformamos el cumplimiento fiscal en ventaja competitiva."
                    </p>
                    <div class="mt-5 text-end reveal">
                        <div class="serif display-1" style="color: var(--champagne-gold); line-height: 1;">LMC</div>
                        <p class="text-white mt-2 small text-uppercase letter-spacing-2">Dra. Leticia Mota Carrillo <br> CEO & Fundadora</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mv-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="mv-card reveal">
                        <h3 class="mv-title serif">Misión</h3>
                        <p>Brindar soluciones estratégicas en consultoría fiscal, contable y administrativa de la más alta precisión.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mv-card reveal">
                        <h3 class="mv-title serif">Visión</h3>
                        <p>Ser el estándar de oro en consultoría empresarial a nivel nacional.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="servicios" class="services-section">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12">
                    <h2 class="display-4 text-white serif mb-5">Áreas de Práctica</h2>
                </div>
            </div>
            <div class="service-item" onclick="window.location.href='<?php echo $company['link_contable']; ?>'">
                <div class="row align-items-center">
                    <div class="col-md-2 text-md-center"><span class="service-num">01</span></div>
                    <div class="col-md-4"><h3 class="service-title text-white serif">Asesoría Contable</h3></div>
                    <div class="col-md-6"><div class="service-desc">Gestión integral de la contabilidad electrónica y NIF.</div></div>
                </div>
            </div>
            <div class="service-item" onclick="window.location.href='<?php echo $company['link_admin']; ?>'">
                <div class="row align-items-center">
                    <div class="col-md-2 text-md-center"><span class="service-num">02</span></div>
                    <div class="col-md-4"><h3 class="service-title text-white serif">Asesoría Administrativa</h3></div>
                    <div class="col-md-6"><div class="service-desc">Reingeniería organizacional y optimización de procesos.</div></div>
                </div>
            </div>
            <div class="service-item" onclick="window.location.href='<?php echo $company['link_fiscal']; ?>'">
                <div class="row align-items-center">
                    <div class="col-md-2 text-md-center"><span class="service-num">03</span></div>
                    <div class="col-md-4"><h3 class="service-title text-white serif">Asesoría Fiscal y Legal</h3></div>
                    <div class="col-md-6"><div class="service-desc">Blindaje corporativo y defensa jurídica estratégica.</div></div>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-5 mb-md-0"><div class="stat-number" data-target="35">0</div><div class="stat-label">Años de Excelencia</div></div>
                <div class="col-md-4 mb-5 mb-md-0"><div class="stat-number" data-target="500">0</div><div class="stat-label">Empresas Transformadas</div></div>
                <div class="col-md-4"><div class="stat-number" data-target="100">0</div><div class="stat-label">Porciento de Efectividad</div></div>
            </div>
        </div>
    </section>

    <section id="contacto" class="contact-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 mb-lg-0">
                    <span class="text-uppercase letter-spacing-2" style="color:var(--champagne-gold)">Concierge Corporativo</span>
                    <h2 class="display-3 serif text-white mb-5">Hablemos de <br><i>Negocios</i></h2>
                    
                    <div class="contact-info-block">
                        <h5>Sede Principal</h5>
                        <p>Coacalco,<br>Estado de México</p>
                    </div>
                    
                    <div class="contact-info-block mt-4">
                        <h5>Atención Ejecutiva</h5>
                        <div class="d-flex align-items-center gap-3">
                            <a href="<?php echo $company['whatsapp_link']; ?>" target="_blank" class="action-icon-link">
                                <i class="fab fa-whatsapp fa-2x"></i>
                            </a>
                            <div>
                                <p class="mb-0" style="font-size: 1.2rem;">+52 55 4381 8496</p>
                                <p class="small text-muted text-uppercase letter-spacing-2 mt-0 mb-0">Línea Directa</p>
                            </div>
                        </div>
                    </div>

                    <div class="contact-info-block mt-4">
                        <h5>Correspondencia</h5>
                        <div class="d-flex align-items-center gap-3">
                            <a href="mailto:<?php echo $company['email']; ?>" class="action-icon-link">
                                <i class="fas fa-envelope fa-2x"></i>
                            </a>
                            <div>
                                <p class="mb-0" style="font-size: 1.1rem; word-break: break-all;"><?php echo $company['email']; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 offset-lg-1">
                    <div class="contact-card">
                        
                        <form id="menteForm" onsubmit="sendMentefacturingWhatsapp(event)">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <input type="text" class="luxury-input w-100" id="name" placeholder="Nombre Completo" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="luxury-input w-100" id="company_input" placeholder="Organización" required>
                                </div>
                                <div class="col-12">
                                    <input type="email" class="luxury-input w-100" id="email" placeholder="Correo Electrónico Corporativo" required>
                                </div>
                                <div class="col-12">
                                    <input type="text" class="luxury-input w-100" id="subject" placeholder="Asunto / Interés" required>
                                </div>
                                <div class="col-12 mt-5">
                                    <button type="submit" class="btn-luxury w-100 text-center" style="border-color: var(--champagne-gold);">
                                        <i class="fab fa-whatsapp me-2"></i> Iniciar Conversación
                                    </button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="footer-logo">MENTEFACTURING<span style="color:var(--champagne-gold)">.</span></div>
                    <div class="d-flex justify-content-center gap-4 mb-5">
                        <a href="<?php echo $company['facebook']; ?>" target="_blank" class="social-link"><i class="fab fa-facebook-f fa-lg"></i></a>
                        <a href="<?php echo $company['instagram']; ?>" target="_blank" class="social-link"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="<?php echo $company['whatsapp_link']; ?>" target="_blank" class="social-link"><i class="fab fa-whatsapp fa-lg"></i></a>
                    </div>
                    <p class="text-muted small text-uppercase letter-spacing-2">
                        &copy; 2026 Mentefacturing S.C. Todos los derechos reservados.<br>Diseño de Alta Gama.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/Mente.js"></script>

    <script>
        // 1. ANIMACIÓN DE ENTRADA (PRELOADER)
        window.addEventListener('load', () => {
            const tl = gsap.timeline();
            tl.to(".loader-text", { opacity: 1, y: 0, duration: 1.2, ease: "power3.out" })
              .to(".loader-line", { width: "100%", duration: 0.8, ease: "power2.inOut" })
              .to("#preloader", { y: "-100%", duration: 1.5, ease: "power4.inOut", delay: 0.5 })
              .from(".hero-content", { y: 100, opacity: 0, duration: 1.5, ease: "power4.out" }, "-=1");
        });

        // 2. LÓGICA DE WHATSAPP (SIN 404)
        const adminPhone = "<?php echo $company['whatsapp_clean']; ?>";

        function sendMentefacturingWhatsapp(event) {
            event.preventDefault(); // ¡IMPORTANTE!

            const name = document.getElementById('name').value;
            const company = document.getElementById('company_input').value;
            const email = document.getElementById('email').value;
            const subject = document.getElementById('subject').value;

            let msg = `*HOLA DRA. LETY, CONTACTO WEB:*%0A%0A`;
            msg += `👤 *Nombre:* ${name}%0A`;
            msg += `🏢 *Empresa:* ${company}%0A`;
            msg += `📧 *Email:* ${email}%0A`;
            msg += `📝 *Asunto:* ${subject}%0A%0A`;
            msg += `Solicito información. Quedo atento.`;

            window.open(`https://wa.me/${adminPhone}?text=${msg}`, '_blank');
        }
    </script>
</body>
</html>