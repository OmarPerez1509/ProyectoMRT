<?php
// mentefacturing_contacto.php
// Sección: Contacto / Concierge Corporativo
// Nivel: Titan Edition / Aura Form (INTEGRADO)

error_reporting(E_ALL);
ini_set('display_errors', 1);

$company = [
    'name' => 'MENTEFACTURING',
    'whatsapp_clean' => '525543818496', // NÚMERO CLAVE
    'email' => 'letymota2003@yahoo.com.mx',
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
    <title>Mentefacturing | Iniciar Alianza</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,400&family=Montserrat:wght@200;300;400;500;600&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>

    <style>
        :root {
            --void: #020202;
            --gold: #d4af37;
            --glass: rgba(255, 255, 255, 0.03);
            --border: rgba(212, 175, 55, 0.3);
        }
        body { background-color: var(--void); color: #fff; font-family: 'Montserrat', sans-serif; overflow-x: hidden; }
        .serif { font-family: 'Cormorant Garamond', serif; }

        /* --- PRELOADER "CONTACTO" --- */
        #preloader { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: #000; z-index: 99999; display: flex; justify-content: center; align-items: center; }
        .loader-text { font-family: 'Cormorant Garamond', serif; font-size: 3.5rem; color: var(--gold); letter-spacing: 8px; opacity: 0; transform: translateY(20px); font-weight: 700; }
        .loader-line { width: 0%; height: 2px; background: var(--gold); margin-top: 15px; }

        /* FONDOS */
        .noise-overlay { position: fixed; inset: 0; background: url('https://grainy-gradients.vercel.app/noise.svg'); opacity: 0.05; pointer-events: none; z-index: 10; }
        .hero-bg-image { position: fixed; inset: 0; background: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&q=80'); opacity: 0.15; filter: grayscale(100%); z-index: -1; }

        /* --- NAVBAR ORIGINAL (ESTILOS COMPATIBLES) --- */
        .navbar { background: rgba(2,2,2,0.9); backdrop-filter: blur(10px); padding: 1rem 0; border-bottom: 1px solid var(--border); }
        .navbar-brand { font-family: 'Cormorant Garamond', serif; font-size: 1.8rem; color: #fff !important; font-weight: 700; letter-spacing: 2px; }
        .nav-link { color: rgba(255,255,255,0.6) !important; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; transition: 0.3s; margin: 0 0.5rem; }
        .nav-link:hover, .nav-link.active-contact { color: var(--gold) !important; }
        
        .home-icon-btn {
            width: 40px; height: 40px; border: 1px solid rgba(255,255,255,0.2);
            display: flex; justify-content: center; align-items: center; border-radius: 50%; color: #fff; transition: 0.4s; text-decoration: none;
        }
        .home-icon-btn:hover { background: var(--gold); color: #000; border-color: var(--gold); }
        
        .btn-nav-contact { border: 1px solid var(--gold); padding: 10px 25px; color: var(--gold); text-transform: uppercase; font-size: 0.75rem; text-decoration: none; transition: 0.3s; display: inline-block; }
        .btn-nav-contact:hover, .btn-nav-contact.active-contact { background: var(--gold); color: #000; }
        .special-link { color: var(--gold) !important; }

        /* LAYOUT */
        .contact-hero { min-height: 100vh; display: flex; align-items: center; padding: 120px 0 50px; position: relative; }
        .massive-title { font-size: clamp(3rem, 5vw, 5rem); line-height: 0.9; color: #fff; margin-bottom: 2rem; }
        .text-gold { color: var(--gold) !important; }
        .hero-desc { color: #aaa; font-size: 1.1rem; max-width: 500px; margin-bottom: 3rem; font-weight: 300; }

        /* INFO BEACONS */
        .info-beacon { margin-bottom: 2rem; padding-left: 20px; border-left: 1px solid var(--border); transition: 0.3s; }
        .info-beacon:hover { border-left: 3px solid var(--gold); padding-left: 25px; }
        .beacon-label { display: block; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 2px; color: var(--gold); margin-bottom: 5px; }
        .beacon-value { font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; color: #fff; text-decoration: none; display: block; }

        /* AURA FORM */
        .aura-form-wrapper {
            background: rgba(10, 10, 10, 0.6); backdrop-filter: blur(20px); border: 1px solid var(--border);
            padding: 3rem; position: relative; box-shadow: 0 0 50px rgba(0,0,0,0.5);
        }
        .aura-form-wrapper::before { content: ''; position: absolute; top: -1px; left: -1px; width: 30px; height: 30px; border-top: 1px solid var(--gold); border-left: 1px solid var(--gold); }
        .aura-form-wrapper::after { content: ''; position: absolute; bottom: -1px; right: -1px; width: 30px; height: 30px; border-bottom: 1px solid var(--gold); border-right: 1px solid var(--gold); }
        .form-title { font-family: 'Cormorant Garamond', serif; font-size: 2rem; color: #fff; margin-bottom: 2rem; text-align: center; }

        /* INPUTS FLOTANTES */
        .floating-group { position: relative; margin-bottom: 1.5rem; }
        .aura-input {
            width: 100%; padding: 15px 0; background: transparent; border: none;
            border-bottom: 1px solid rgba(255,255,255,0.2); color: #fff;
            font-family: 'Montserrat', sans-serif; font-size: 1rem; transition: 0.3s;
        }
        .aura-input:focus { outline: none; border-bottom-color: var(--gold); }
        .floating-label {
            position: absolute; top: 15px; left: 0; color: #666; font-size: 0.9rem;
            pointer-events: none; transition: 0.3s ease all; text-transform: uppercase; letter-spacing: 1px;
        }
        .aura-input:focus ~ .floating-label,
        .aura-input:not(:placeholder-shown) ~ .floating-label {
            top: -10px; font-size: 0.7rem; color: var(--gold);
        }

        /* BOTÓN REACTOR */
        .btn-reactor {
            width: 100%; padding: 18px; background: transparent; border: 1px solid var(--border);
            color: var(--gold); text-transform: uppercase; letter-spacing: 3px; font-size: 0.8rem;
            margin-top: 1rem; transition: 0.4s; cursor: pointer; position: relative; overflow: hidden;
        }
        .btn-reactor:hover { background: var(--gold); color: #000; box-shadow: 0 0 30px rgba(212, 175, 55, 0.4); }

        /* Footer */
        footer { padding: 3rem 0; border-top: 1px solid var(--border); background: #000; margin-top: auto; }
        .social-link { color: #fff; margin: 0 15px; font-size: 1.2rem; transition: 0.3s; }
        .social-link:hover { color: var(--gold); transform: scale(1.2); }
    </style>
</head>
<body id="top">
    
    <div id="preloader">
        <div class="loader-content">
            <div class="loader-text">CONTACTO</div>
            <div class="loader-line"></div>
        </div>
    </div>

    <div class="noise-overlay"></div>
    <div class="hero-bg-image"></div>
    <div class="aura-bg"></div>
    <div class="aura-light"></div>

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
                        <a class="nav-link special-link" href="<?php echo $company['link_galeria']; ?>">
                            <i class="fas fa-camera-retro me-1 small-icon"></i> Galería
                        </a>
                    </li>
                    <li class="nav-item ms-xl-4 mt-3 mt-xl-0">
                        <a class="btn-nav-contact active-contact" href="<?php echo $company['link_contacto']; ?>">Contacto</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="contact-hero">
        <div class="container">
            <div class="row align-items-center">
                
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <span class="text-gold text-uppercase letter-spacing-2 fw-bold mb-3 d-block reveal">Concierge Corporativo</span>
                    <h1 class="massive-title serif reveal">HABLEMOS <br>DE PODER.</h1>
                    <p class="hero-desc reveal">
                        El siguiente nivel de su organización comienza con una conversación estratégica. No gestionamos dudas, ejecutamos soluciones.
                    </p>

                    <div class="mt-5">
                        <div class="info-beacon reveal">
                            <span class="beacon-label"><i class="fas fa-map-marker-alt me-2"></i> Sede Central</span>
                            <div class="beacon-value">Parque Residencial Coacalco,<br>Estado de México.</div>
                        </div>

                        <div class="info-beacon reveal">
                            <span class="beacon-label"><i class="fab fa-whatsapp me-2"></i> Línea Directa</span>
                            <a href="https://wa.me/<?php echo $company['whatsapp_clean']; ?>" target="_blank" class="beacon-value">
                                +52 55 4381 8496
                            </a>
                        </div>

                        <div class="info-beacon reveal">
                            <span class="beacon-label"><i class="fas fa-envelope me-2"></i> Correo Electrónico</span>
                            <a href="mailto:<?php echo $company['email']; ?>" class="beacon-value" style="font-size: 1.3rem;">
                                <?php echo $company['email']; ?>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 offset-lg-1 reveal">
                    <div class="aura-form-wrapper">
                        <div class="form-title">Solicitud de Alianza</div>
                        <form onsubmit="sendContactWhatsapp(event)">
                            
                            <div class="floating-group">
                                <input type="text" class="aura-input" id="contactName" required placeholder=" ">
                                <label class="floating-label">Nombre y Apellido</label>
                            </div>

                            <div class="floating-group">
                                <input type="text" class="aura-input" id="contactOrg" required placeholder=" ">
                                <label class="floating-label">Organización / Empresa</label>
                            </div>

                            <div class="floating-group">
                                <input type="email" class="aura-input" id="contactEmail" required placeholder=" ">
                                <label class="floating-label">Correo Corporativo</label>
                            </div>

                            <div class="floating-group">
                                <input type="text" class="aura-input" id="contactSubject" required placeholder=" ">
                                <label class="floating-label">Asunto Estratégico</label>
                            </div>

                            <button type="submit" class="btn-reactor">
                                INICIAR PROTOCOLO <i class="fas fa-arrow-right ms-2"></i>
                            </button>

                        </form>
                        <p class="text-white-50 small text-center mt-4 mb-0" style="font-size: 0.65rem; text-transform:uppercase; letter-spacing:1px;">
                            Confidencialidad garantizada.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer>
        <div class="container text-center">
            <div style="font-size: 1.5rem; font-family: 'Cormorant Garamond', serif; color: #fff;">
                MENTEFACTURING<span style="color:var(--champagne-gold)">.</span>
            </div>
            
            <div class="d-flex justify-content-center gap-4 mb-4 mt-4">
                <a href="<?php echo $company['facebook']; ?>" target="_blank" class="social-link"><i class="fab fa-facebook-f fa-lg"></i></a>
                <a href="<?php echo $company['instagram']; ?>" target="_blank" class="social-link"><i class="fab fa-instagram fa-lg"></i></a>
            </div>

            <p class="text-white-50 small text-uppercase letter-spacing-2 mb-0">
                &copy; 2026 Mentefacturing S.C.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // 1. ANIMACIÓN DE ENTRADA (PRELOADER CONTACTO)
        window.addEventListener('load', () => {
            const tl = gsap.timeline();
            tl.to(".loader-text", { opacity: 1, y: 0, duration: 1.2, ease: "power3.out" })
              .to(".loader-line", { width: "100%", duration: 0.8, ease: "power2.inOut" })
              .to("#preloader", { y: "-100%", duration: 1.5, ease: "power4.inOut", delay: 0.5 })
              .from(".reveal", { y: 50, opacity: 0, duration: 1, stagger: 0.2, ease: "power3.out" }, "-=0.5");
        });

        // 2. LÓGICA WHATSAPP
        const adminPhone = "<?php echo $company['whatsapp_clean']; ?>";

        function sendContactWhatsapp(event) {
            event.preventDefault(); // Detiene el 404

            const name = document.getElementById('contactName').value;
            const org = document.getElementById('contactOrg').value;
            const email = document.getElementById('contactEmail').value;
            const subject = document.getElementById('contactSubject').value;

            let msg = `*SOLICITUD DE ALIANZA (WEB)*%0A%0A`;
            msg += `👤 *Nombre:* ${name}%0A`;
            msg += `🏢 *Organización:* ${org}%0A`;
            msg += `📧 *Email:* ${email}%0A`;
            msg += `🎯 *Asunto:* ${subject}%0A%0A`;
            msg += `Solicito contacto inmediato.`;

            window.open(`https://wa.me/${adminPhone}?text=${msg}`, '_blank');
        }
    </script>
</body>
</html>