<?php
// --- LÓGICA PHP ---
$siteName = "Reingeniería Femenina A.C.";
$currentYear = date("Y");

// Redes Sociales (NÚMERO 55 4381 8496)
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
    <title>Apoyo Psicológico | <?php echo $siteName; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Cinzel:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/StyleRF_Psicologico.css">
</head>
<body>

    <div id="preloader">
        <i class="fas fa-brain pulse-brain"></i>
        <h4 class="text-white mt-3 brand-font" style="letter-spacing: 3px;">SANACIÓN</h4>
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
                    <li class="nav-item"><a class="nav-link active" href="reingenieriaf_ApoyoPsicologico.php">Psicológico</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_Talleres.php">Talleres</a></li>
                     <li class="nav-item"><a class="nav-link" href="reingenieriaf_Galeria.php">Galeria</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_Contacto.php">Contacto</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="psycho-hero">
        <div class="hero-overlay-zen"></div>
        <div class="particles">
            <span></span><span></span><span></span><span></span>
        </div>
        <div class="hero-content" data-aos="fade-up">
            <span class="zen-badge">BIENESTAR EMOCIONAL</span>
            <h1 class="hero-title mt-3 mb-4">Reconecta con tu Paz</h1>
            <p class="hero-lead">
                Un espacio de contención psicológica profesional para transformar el dolor en crecimiento y recuperar el control de tu historia.
            </p>
        </div>
    </header>

    <section class="symptoms-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="brand-font text-white">¿Te identificas con esto?</h2>
                <p class="text-white-50">No tienes que poder con todo sola. Reconocerlo es el primer paso.</p>
            </div>
            <div class="row g-3 justify-content-center">
                <div class="col-6 col-md-4 col-lg-2" data-aos="zoom-in" data-aos-delay="0">
                    <div class="symptom-item">
                        <i class="fas fa-cloud-rain symptom-icon"></i>
                        <div class="symptom-title">Tristeza Profunda</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2" data-aos="zoom-in" data-aos-delay="100">
                    <div class="symptom-item">
                        <i class="fas fa-bolt symptom-icon"></i>
                        <div class="symptom-title">Ansiedad Constante</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2" data-aos="zoom-in" data-aos-delay="200">
                    <div class="symptom-item">
                        <i class="fas fa-heart-broken symptom-icon"></i>
                        <div class="symptom-title">Duelo o Pérdida</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2" data-aos="zoom-in" data-aos-delay="300">
                    <div class="symptom-item">
                        <i class="fas fa-fist-raised symptom-icon"></i>
                        <div class="symptom-title">Violencia</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2" data-aos="zoom-in" data-aos-delay="400">
                    <div class="symptom-item">
                        <i class="fas fa-battery-quarter symptom-icon"></i>
                        <div class="symptom-title">Agotamiento</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mind-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-down">
                <h2 class="display-5 brand-font text-white">Espacios de Sanación</h2>
                <div style="width: 60px; height: 3px; background: var(--gold-pink-gradient); margin: 20px auto;"></div>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="0">
                    <div class="serenity-card js-tilt">
                        <i class="fas fa-user-astronaut sc-icon"></i>
                        <h3 class="sc-title">Terapia Individual</h3>
                        <p class="sc-text">Proceso confidencial para reconstruir tu autoestima y sanar heridas del pasado.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
                    <div class="serenity-card js-tilt">
                        <i class="fas fa-users sc-icon"></i>
                        <h3 class="sc-title">Círculos de Mujeres</h3>
                        <p class="sc-text">La fuerza de la sororidad. Sanamos juntas compartiendo experiencias en comunidad.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
                    <div class="serenity-card js-tilt">
                        <i class="fas fa-hand-holding-heart sc-icon"></i>
                        <h3 class="sc-title">Contención en Crisis</h3>
                        <p class="sc-text">Apoyo emocional inmediato para momentos de vulnerabilidad extrema.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
                    <div class="serenity-card js-tilt">
                        <i class="fas fa-seedling sc-icon"></i>
                        <h3 class="sc-title">Talleres Emocionales</h3>
                        <p class="sc-text">Herramientas prácticas de mindfulness y resiliencia para tu vida diaria.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" style="background: rgba(255,255,255,0.01);">
        <div class="container py-5">
            <div class="row align-items-start">
                
                <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
                    <h2 class="brand-font text-white mb-5">Tu Viaje de Transformación</h2>
                    
                    <div class="journey-step">
                        <div class="step-icon"><i class="fas fa-search"></i></div>
                        <h4 class="j-title">1. Reconocimiento Profundo</h4>
                        <p class="j-desc">El paso más valiente. Creamos un espacio seguro donde validamos tus emociones, identificamos patrones y le ponemos nombre a lo que realmente sientes sin juicios.</p>
                    </div>

                    <div class="journey-step">
                        <div class="step-icon"><i class="fas fa-wind"></i></div>
                        <h4 class="j-title">2. Desahogo y Liberación</h4>
                        <p class="j-desc">Soltamos la carga acumulada. A través de técnicas terapéuticas especializadas, procesamos el dolor y liberamos el peso emocional que has cargado en silencio durante tanto tiempo.</p>
                    </div>

                    <div class="journey-step">
                        <div class="step-icon"><i class="fas fa-hammer"></i></div>
                        <h4 class="j-title">3. Reconstrucción Cognitiva</h4>
                        <p class="j-desc">Como el arte Kintsugi, reparamos las piezas con oro. Adquieres nuevas herramientas mentales para resignificar tu historia y enfrentar la vida con resiliencia inquebrantable.</p>
                    </div>

                    <div class="journey-step">
                        <div class="step-icon"><i class="fas fa-compass"></i></div>
                        <h4 class="j-title">4. Autonomía y Límites</h4>
                        <p class="j-desc">Recuperas tu voz. Aprendes a establecer límites sanos, a decir "no" sin culpa y a tomar decisiones basadas en tu bienestar y no en las expectativas de otros.</p>
                    </div>

                    <div class="journey-step">
                        <div class="step-icon"><i class="fas fa-crown"></i></div>
                        <h4 class="j-title">5. Integración y Plenitud</h4>
                        <p class="j-desc">Vives tu vida bajo tus propios términos. Ya no sobrevives, ahora floreces con paz mental, amor propio y la certeza absoluta de tu valor como mujer.</p>
                    </div>
                </div>
                
                <div class="col-lg-6 ps-lg-5" data-aos="fade-left">
                    <div class="single-art-image">
                        <img src="https://images.unsplash.com/photo-1515023115689-589c33041d3c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Renacimiento" class="img-main">
                        <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(46, 0, 87, 0.4), transparent);"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container" style="max-width: 900px;">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="brand-font text-white">Preguntas Frecuentes</h2>
            </div>
            
            <div class="accordion" id="faqAccordion" data-aos="fade-up">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                            ¿La terapia es confidencial?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Absolutamente. Todo lo que compartes en sesión está protegido por el secreto profesional y ética psicológica. Tu espacio es seguro.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                            ¿Cuánto dura cada sesión?
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Las sesiones individuales tienen una duración aproximada de 50 a 60 minutos, dependiendo del enfoque y la necesidad del momento.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                            ¿Tienen costo los servicios?
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Nuestra misión es ayudar. Ofrecemos cuotas de recuperación accesibles y estudios socioeconómicos para brindar becas a quienes más lo necesitan.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="cta-zen text-center" data-aos="zoom-in">
                <h2 class="brand-font text-white mb-3">Prioriza tu Salud Mental</h2>
                <p class="lead text-white-50 mb-4" style="font-weight: 300;">Dar el primer paso es el acto de amor propio más valiente. Estamos listas para escucharte.</p>
                <a href="reingenieriaf_Contacto.php" class="btn-heal">
                    <i class="fas fa-comments me-2"></i> AGENDAR CITA DE VALORACIÓN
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
    <script src="JS/scriptRF_Psicologico.js"></script>
</body>
</html>