<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Inicio | Reingeniería Femenina A.C.</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Cinzel:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* --- 1. CONFIGURACIÓN GENERAL (PALETA PREMIUM) --- */
        :root {
            --bg-deep: #0f0518;
            --royal-purple: #2e0057;
            --gold-luxury: #d4af37;
            --gold-gradient: linear-gradient(135deg, #bf953f 0%, #fcf6ba 50%, #b38728 100%);
            --purple-gradient: linear-gradient(135deg, #2e0057 0%, #7b2cbf 100%);
            --vibrant-gradient: linear-gradient(135deg, #4a00e0 0%, #8e2de2 100%); /* Nuevo degradado vibrante */
            --text-glow: 0 0 15px rgba(212, 175, 55, 0.4);
            --ios-blur: blur(25px);
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--bg-deep);
            color: white;
            overflow-x: hidden;
            margin: 0;
        }

        h1, h2, h3, h4, .brand-font { font-family: 'Cinzel', serif; font-weight: 700; }

        /* --- 2. PRELOADER --- */
        #preloader {
            position: fixed; top: 0; left: 0; width: 100%; height: 100vh;
            background: var(--bg-deep); z-index: 9999;
            display: flex; justify-content: center; align-items: center; flex-direction: column;
            transition: opacity 1s ease-out;
        }
        .loader-logo {
            font-size: 5rem; 
            background: var(--gold-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            animation: pulseHome 2s infinite ease-in-out;
        }
        @keyframes pulseHome { 0% { transform: scale(1); opacity: 1; } 50% { transform: scale(1.1); opacity: 0.8; } 100% { transform: scale(1); opacity: 1; } }

        /* --- 3. NAVBAR (SIN BOTÓN AYUDA) --- */
        .navbar { padding: 1rem 0; transition: all 0.5s ease; position: fixed; width: 100%; z-index: 1000; }
        
        .nav-capsule {
            background: rgba(46, 0, 87, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 50px;
            padding: 0.5rem 1.5rem;
            max-width: 1200px; width: 96%; margin: 0 auto; /* Ajustado max-width para centrar mejor sin el botón */
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex; justify-content: space-between; align-items: center;
        }

        .navbar.scrolled .nav-capsule {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: var(--ios-blur);
            -webkit-backdrop-filter: var(--ios-blur);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 0.4rem 1.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .navbar-brand span { font-weight: 800; font-size: 1.1rem; letter-spacing: 1px; }
        .text-brand-light { color: white; }

        .nav-link {
            color: white !important; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; 
            letter-spacing: 0.5px; margin: 0 10px; position: relative; transition: 0.3s; white-space: nowrap;
        }
        
        .nav-link::after {
            content: ''; position: absolute; bottom: -5px; left: 50%; width: 0; height: 2px;
            background: var(--gold-luxury); transition: 0.4s ease; transform: translateX(-50%);
        }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }
        .nav-link.active { color: var(--gold-luxury) !important; text-shadow: 0 0 10px var(--gold-luxury); }

        /* --- 4. HERO SECTION --- */
        .home-hero {
            position: relative; height: 100vh;
            display: flex; align-items: center; justify-content: center;
            background-image: url('img2/RF_Principal.jpg'); 
            background-size: cover; background-position: center;
            overflow: hidden;
        }
        
        .hero-overlay-gradient {
            position: absolute; inset: 0;
            background: linear-gradient(to right, rgba(15, 5, 24, 0.9) 0%, rgba(46, 0, 87, 0.6) 60%, rgba(181, 23, 158, 0.2) 100%);
        }

        .hero-content {
            position: relative; z-index: 2; width: 100%; padding: 0 20px; text-align: left;
        }
        
        .hero-badge-pill {
            background: rgba(255,255,255,0.1); border: 1px solid var(--gold-luxury);
            color: var(--gold-luxury); padding: 8px 20px; border-radius: 50px;
            font-size: 0.8rem; letter-spacing: 2px; text-transform: uppercase; font-weight: 700;
            backdrop-filter: blur(5px); display: inline-block; margin-bottom: 25px;
        }

        .display-hero {
            font-size: clamp(3rem, 6vw, 6rem); line-height: 1.1;
            background: linear-gradient(to right, #fff, #f0e6fa); -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            text-shadow: 0 0 30px rgba(46, 0, 87, 0.8); margin-bottom: 20px;
        }
        .highlight-gold {
            background: var(--gold-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            font-style: italic; font-family: 'Cinzel', serif;
        }

        .btn-hero-primary {
            background: var(--gold-gradient); color: #1a0b2e;
            padding: 15px 40px; border-radius: 50px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase;
            text-decoration: none; display: inline-block; transition: 0.3s; margin-right: 15px; border: none;
        }
        .btn-hero-primary:hover { transform: translateY(-5px); box-shadow: 0 0 40px rgba(212, 175, 55, 0.6); color: #000; }

        .btn-hero-secondary {
            background: transparent; color: white; border: 1px solid rgba(255,255,255,0.3);
            padding: 15px 40px; border-radius: 50px; font-weight: 600; letter-spacing: 1px;
            text-decoration: none; display: inline-block; transition: 0.3s;
        }
        .btn-hero-secondary:hover { background: rgba(255,255,255,0.1); border-color: white; color: white; }

        /* --- 5. LIDERAZGO --- */
        .leader-section { padding: 100px 0; background: var(--bg-deep); position: relative; }
        .leader-card-glass {
            background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);
            border-radius: 40px; overflow: hidden; position: relative;
        }
        .award-badge {
            position: absolute; top: 30px; left: 30px; z-index: 3;
            background: var(--gold-luxury); color: #000; padding: 10px 25px;
            border-radius: 30px; font-weight: 800; font-size: 0.8rem; text-transform: uppercase;
            box-shadow: 0 10px 20px rgba(0,0,0,0.5);
        }

        /* --- 6. SERVICIOS --- */
        .services-section { padding: 80px 0; position: relative; }
        .service-card {
            background: linear-gradient(160deg, #1a0b2e 0%, #0f0518 100%);
            border: 1px solid rgba(255,255,255,0.05); border-radius: 25px; padding: 40px 30px;
            transition: 0.4s; height: 100%; position: relative; overflow: hidden;
        }
        .service-card:hover { transform: translateY(-15px); border-color: var(--gold-luxury); box-shadow: 0 20px 50px rgba(0,0,0,0.5); }
        .s-icon { font-size: 3rem; margin-bottom: 25px; background: var(--gold-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        /* --- 7. ESTADÍSTICAS --- */
        .stats-bar {
            background: var(--gold-gradient); padding: 60px 0; color: #1a0b2e;
            position: relative; overflow: hidden;
        }
        .stat-number { font-size: 3.5rem; font-weight: 800; font-family: 'Cinzel', serif; line-height: 1; }
        .stat-label { font-size: 0.9rem; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; margin-top: 10px; opacity: 0.8; }

        /* --- 8. SECCIÓN CONTACTO (NUEVO DISEÑO PREMIUM) --- */
        .contact-cta-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #1a0b2e 0%, #2e0057 100%);
            position: relative;
            overflow: hidden;
        }
        /* Círculos decorativos de fondo */
        .bg-circle {
            position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.4;
        }
        .circle-1 { top: -100px; left: -100px; width: 400px; height: 400px; background: #7b2cbf; }
        .circle-2 { bottom: -100px; right: -100px; width: 300px; height: 300px; background: var(--gold-luxury); }

        .cta-glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 40px;
            padding: 60px 40px;
            text-align: center;
            position: relative;
            z-index: 2;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
            max-width: 900px;
            margin: 0 auto;
        }

        .btn-cta-glow {
            background: white; color: var(--royal-purple);
            padding: 18px 50px; border-radius: 50px; font-weight: 800; 
            letter-spacing: 1px; text-transform: uppercase; text-decoration: none;
            transition: 0.3s; display: inline-block;
            box-shadow: 0 0 20px rgba(255,255,255,0.3);
        }
        .btn-cta-glow:hover {
            transform: scale(1.05);
            background: var(--gold-gradient);
            color: #000;
            box-shadow: 0 0 40px rgba(212, 175, 55, 0.6);
        }

        /* --- 9. FOOTER Y REDES SOCIALES --- */
        footer { 
            background: #050208; 
            border-top: 1px solid rgba(255,255,255,0.05); 
            padding: 50px 0 30px;
        }
        .social-links a {
            display: inline-flex; justify-content: center; align-items: center;
            width: 45px; height: 45px;
            background: rgba(255,255,255,0.05);
            color: white; border-radius: 50%;
            margin: 0 8px; transition: all 0.3s ease;
            font-size: 1.2rem;
            text-decoration: none;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .social-links a:hover {
            background: var(--gold-luxury);
            color: #000;
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
        }

    </style>
</head>
<body>

    <div id="preloader">
        <i class="fas fa-crown loader-logo"></i>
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
                    <li class="nav-item"><a class="nav-link active" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_NuestraCausa.php">Nuestra Causa</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_ApoyoJuridico.php">Jurídico</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_ApoyoPsicologico.php">Psicológico</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_Talleres.php">Talleres</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_Contacto.php">Contacto</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="home-hero">
        <div class="hero-overlay-gradient"></div>
        <div class="container h-100 d-flex align-items-center">
            <div class="row w-100">
                <div class="col-lg-8 hero-content" data-aos="fade-right">
                    
                    <h1 class="display-hero brand-font">
                        Rompamos el círculo <br>
                        de violencia <span class="highlight-gold">juntas.</span>
                    </h1>
                    <p class="lead text-white-50 mb-5" style="max-width: 600px; font-weight: 300;">
                        En <strong>Reingeniería Femenina A.C.</strong> brindamos un espacio seguro para tu reconstrucción. Ofrecemos asesoría jurídica gratuita, contención psicológica y talleres para que recuperes tu poder.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="reingenieriaf_Contacto.php" class="btn-hero-primary">
                            <i class="fas fa-hand-holding-heart me-2"></i> Necesito Ayuda Ahora
                        </a>
                        <a href="reingenieriaf_NuestraCausa.php" class="btn-hero-secondary">
                            Conocer Servicios
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="py-5" style="background: #150822;">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 mb-lg-0" data-aos="fade-up">
                    <img src="img/letygood.jpg" alt="Mentefactura" class="img-fluid rounded-4 shadow-lg border border-secondary border-opacity-25">
                </div>
                <div class="col-lg-7 ps-lg-5" data-aos="fade-left">
                    <h5 class="text-uppercase text-white-50 letter-spacing-2 mb-3">Nuestra Metodología</h5>
                    <h2 class="display-5 brand-font text-white mb-4">El Renacer de la <span style="color: #b5179e;">Mujer Estratégica</span></h2>
                    <p class="text-white opacity-75 mb-4" style="line-height: 1.8;">
                        No solo buscamos sanar, buscamos transformar. Pasamos de la manufactura a la <strong>Mentefactura</strong>. Impulsamos el "Liderazgo Consciente" para que cada mujer se convierta en la arquitecta de su propio destino, desarrollando capital intelectual, emocional y social.
                    </p>
                    <div class="row g-4 mt-2">
                        <div class="col-6">
                            <h4 class="text-white brand-font"><i class="fas fa-brain me-2 text-warning"></i> Mentefactura</h4>
                            <p class="small text-white-50">Desarrollo de inteligencia y estrategia.</p>
                        </div>
                        <div class="col-6">
                            <h4 class="text-white brand-font"><i class="fas fa-heart me-2 text-danger"></i> Consciencia</h4>
                            <p class="small text-white-50">Sanación emocional profunda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="leader-section">
        <div class="container">
            <div class="leader-card-glass">
                <div class="award-badge"><i class="fas fa-trophy me-2"></i> Premio Nacional 2023</div>
                <div class="row g-0 align-items-center">
                    <div class="col-lg-5">
                        <img src="img/letygood.jpg" alt="Dra. Leticia Mota" class="img-fluid w-100 h-100 object-fit-cover" style="min-height: 500px;">
                    </div>
                    <div class="col-lg-7 p-5">
                        <span class="text-uppercase text-warning fw-bold letter-spacing-2">Fundadora & Presidenta</span>
                        <h2 class="display-4 brand-font text-white mt-2 mb-4">Dra. Leticia Mota Carrillo</h2>
                        <p class="lead text-white opacity-75 fst-italic mb-4">
                            "Convertimos la manufactura en Mentefactura. El liderazgo femenino de alto nivel comienza con la transformación personal."
                        </p>
                        <p class="text-white-50 mb-5">
                            Líder en Consultoría Organizacional, Coach de Vida Certificada y activista incansable. Fundadora de Mentefacturing y Reingeniería Femenina A.C., con presencia en Cumbres Mundiales de Conocimiento.
                        </p>
                        <a href="reingenieriaf_Talleres.php" class="btn btn-outline-light rounded-pill px-4">Ver Trayectoria</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="services-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-down">
                <h2 class="brand-font text-white display-5">Nuestros Pilares</h2>
                <div style="width: 60px; height: 3px; background: var(--gold-gradient); margin: 20px auto;"></div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="service-card">
                        <i class="fas fa-balance-scale s-icon"></i>
                        <h3 class="brand-font text-white h4">Defensa Jurídica</h3>
                        <p class="text-white-50">Asesoría y acompañamiento legal gratuito para proteger tus derechos y seguridad.</p>
                        <a href="reingenieriaf_ApoyoJuridico.php" class="text-warning text-decoration-none small fw-bold text-uppercase stretched-link">Leer Más <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-card">
                        <i class="fas fa-hands-helping s-icon"></i>
                        <h3 class="brand-font text-white h4">Apoyo Psicológico</h3>
                        <p class="text-white-50">Terapia y contención emocional para sanar heridas y fortalecer tu autoestima.</p>
                        <a href="reingenieriaf_ApoyoPsicologico.php" class="text-warning text-decoration-none small fw-bold text-uppercase stretched-link">Leer Más <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-card">
                        <i class="fas fa-chalkboard-teacher s-icon"></i>
                        <h3 class="brand-font text-white h4">Talleres & Formación</h3>
                        <p class="text-white-50">Capacitación para el empleo, liderazgo y desarrollo personal integral.</p>
                        <a href="reingenieriaf_Talleres.php" class="text-warning text-decoration-none small fw-bold text-uppercase stretched-link">Leer Más <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="stats-bar">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-4" data-aos="zoom-in">
                    <div class="stat-number">35+</div>
                    <div class="stat-label">Años de Experiencia</div>
                </div>
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                    <div class="stat-number">66+</div>
                    <div class="stat-label">Temas Dominados</div>
                </div>
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                    <div class="stat-number">3</div>
                    <div class="stat-label">Empresas Fundadas</div>
                </div>
            </div>
        </div>
    </div>

    <section class="contact-cta-section">
        <div class="bg-circle circle-1"></div>
        <div class="bg-circle circle-2"></div>
        
        <div class="container">
            <div class="cta-glass-card" data-aos="zoom-in">
                <i class="fas fa-hands-holding-circle text-warning mb-4" style="font-size: 3.5rem;"></i>
                <h2 class="brand-font text-white display-5 mb-3">No Estás Sola</h2>
                <div style="width: 80px; height: 3px; background: white; margin: 0 auto 25px;"></div>
                <p class="lead text-white-50 mb-5">
                    Hay una red de mujeres poderosas, abogadas y psicólogas listas para sostenerte y guiarte. 
                    <br>Da el primer paso hacia tu libertad.
                </p>
                <a href="reingenieriaf_Contacto.php" class="btn-cta-glow">
                    <i class="fas fa-envelope-open-text me-2"></i> Contáctanos Hoy
                </a>
            </div>
        </div>
    </section>

    <footer class="mt-auto text-white">
        <div class="container text-center">
            <div class="row justify-content-center mb-4">
                <div class="col-12">
                    <h4 class="brand-font mb-4">Reingeniería Femenina A.C.</h4>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-top border-white border-opacity-10 pt-4">
                <p class="small text-white-50 mb-0">&copy; 2025 Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init({ duration: 1000, once: true });

        window.addEventListener('load', () => {
            const preloader = document.getElementById('preloader');
            preloader.style.opacity = '0';
            setTimeout(() => preloader.style.display = 'none', 1000);
        });

        // Navbar Logic
        window.addEventListener("scroll", () => {
            const nav = document.getElementById("mainNav");
            const menuIcon = document.getElementById("menuIcon");
            
            if (window.scrollY > 50) {
                nav.classList.add("scrolled");
                if(menuIcon) { menuIcon.classList.remove("text-white"); menuIcon.classList.add("text-dark"); }
            } else {
                nav.classList.remove("scrolled");
                if(menuIcon) { menuIcon.classList.add("text-white"); menuIcon.classList.remove("text-dark"); }
            }
        });
    </script>
</body>
</html>