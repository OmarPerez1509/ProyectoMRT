<?php
// --- LÓGICA PHP ---
$siteName = "Reingeniería Femenina A.C.";
$currentYear = date("Y");

// Datos de Contacto Centralizados
$contactInfo = [
    'phone_display' => "+52 55 4381 8496",
    'phone_wa' => "525543818496", // Número para la API de WhatsApp
    'email' => "contacto@reingenieriafemenina.ac",
    'address' => "Calle Oaxaca #38, República Mexicana, San Francisco Coacalco, Edo. Méx."
];

// Redes Sociales
$socialLinks = [
    'facebook' => "https://www.facebook.com/lety.motacarrillo",
    'instagram' => "https://www.instagram.com/lety.motacarrillo/",
    'whatsapp' => "https://wa.me/" . $contactInfo['phone_wa']
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Contacto | <?php echo $siteName; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Cinzel:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/StyleRF_Contacto.css">
</head>
<body>

    <div id="preloader">
        <i class="fas fa-envelope-open-text loader-icon"></i>
        <h4 class="text-white mt-3 brand-font" style="letter-spacing: 3px;">CONTACTO</h4>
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
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_ApoyoPsicologico.php">Psicológico</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_Talleres.php">Talleres</a></li>
                     <li class="nav-item"><a class="nav-link" href="reingenieriaf_Galeria.php">Galeria</a></li>
                    <li class="nav-item"><a class="nav-link active" href="reingenieriaf_Contacto.php">Contacto</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="contact-hero">
        <div class="contact-overlay"></div>
        <div class="container text-center position-relative z-2" data-aos="fade-down">
            <h1 class="hero-title">Estamos Aquí Para Ti</h1>
            <p class="hero-lead">Tu voz es lo más importante. Escríbenos y comencemos la conversación.</p>
        </div>
    </header>

    <section class="contact-section">
        <div class="container">
            <div class="row g-5">
                
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="glass-card d-flex flex-column justify-content-center">
                        <h3 class="brand-font text-white mb-5">Medios de Contacto</h3>
                        
                        <div class="info-item">
                            <div class="info-icon-box"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <div class="info-label">Ubicación</div>
                                <div class="info-value">
                                    <?php echo $contactInfo['address']; ?>
                                </div>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-icon-box"><i class="fas fa-phone-alt"></i></div>
                            <div>
                                <div class="info-label">Llámanos / WhatsApp</div>
                                <div class="info-value">
                                    <a href="https://wa.me/<?php echo $contactInfo['phone_wa']; ?>" target="_blank" class="info-link"><?php echo $contactInfo['phone_display']; ?></a>
                                </div>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-icon-box"><i class="fas fa-envelope"></i></div>
                            <div>
                                <div class="info-label">Correo Electrónico</div>
                                <div class="info-value">
                                    <a href="mailto:<?php echo $contactInfo['email']; ?>" class="info-link"><?php echo $contactInfo['email']; ?></a>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-top border-light border-opacity-10">
                            <p class="small text-white-50"><i class="far fa-clock me-2 text-warning"></i> Horario de Atención:<br>Lunes a Viernes: 9:00 AM - 6:00 PM</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7" data-aos="fade-left">
                    <div class="glass-card">
                        <h3 class="brand-font text-white mb-2">Envíanos un Mensaje</h3>
                        <p class="text-white-50 mb-5 small">Completa el formulario y te responderemos directamente vía WhatsApp.</p>
                        
                        <form id="contactForm" onsubmit="sendToWhatsapp(event)">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="name" class="form-label">Nombre Completo</label>
                                    <input type="text" class="form-control custom-input" id="name" placeholder="Tu nombre" required>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label for="topic" class="form-label">Asunto</label>
                                    <select class="form-control custom-input form-select" id="topic">
                                        <option value="Información General">Información General</option>
                                        <option value="Apoyo Jurídico">Solicitud de Apoyo Jurídico</option>
                                        <option value="Apoyo Psicológico">Solicitud de Apoyo Psicológico</option>
                                        <option value="Talleres">Inscripción a Talleres</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="message" class="form-label">Tu Mensaje</label>
                                <textarea class="form-control custom-input" id="message" rows="5" placeholder="Cuéntanos cómo podemos ayudarte..." required></textarea>
                            </div>

                            <button type="submit" class="btn-send">
                                <i class="fab fa-whatsapp me-2"></i> Enviar Mensaje Directo
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer class="text-white py-5 mt-auto">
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

    <script>
        // Definimos la variable global con el número de PHP para que el archivo JS externo pueda usarlo
        window.waPhoneNumber = "<?php echo $contactInfo['phone_wa']; ?>";
    </script>
    <script src="js/scriptRF_Contacto.js"></script>
</body>
</html>