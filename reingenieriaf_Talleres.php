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

// DATOS DE LOS EVENTOS
$eventos = [
    [
        'id' => 1,
        'tag' => 'Día Naranja',
        'titulo' => 'La Mujer como Líder de Negocios',
        'fecha_corta' => '26 NOV',
        'fecha_larga' => '26 de Noviembre | 10:00 AM',
        'img_thumb' => 'img2/FLYER-RF.jpeg',
        'desc_corta' => 'Estrategias de empoderamiento económico. ¡Vive el día Naranja!',
        'detalles_html' => '
            <p class="lead text-white">Una conferencia transformadora diseñada para despertar tu potencial directivo.</p>
            <p class="text-white-50" style="text-align: justify;">
                En este encuentro, exploraremos las claves fundamentales para que la mujer moderna tome las riendas de su economía y liderazgo. No es solo una charla, es una hoja de ruta para romper techos de cristal y construir negocios con propósito y visión humana. Aprenderás estrategias reales de gestión, negociación y marca personal en un ambiente de sororidad y crecimiento mutuo.
            </p>
            <div class="mt-4 p-3 rounded border border-warning" style="background: rgba(212, 175, 55, 0.05);">
                <small><i class="fas fa-map-marker-alt text-warning"></i> <strong>Sede:</strong> Centro Cultural Ing. Juan Manuel Pérez Balbuena, Coacalco.</small><br>
                <small><i class="fas fa-ticket-alt text-warning"></i> <strong>Acceso:</strong> Entrada Libre (Registro Previo).</small>
            </div>
        ',
        'wa_msg' => 'Hola, me interesa la conferencia "Mujer como Líder de Negocios" del 26 de Nov.'
    ],
    [
        'id' => 2,
        'tag' => 'Conversatorio',
        'titulo' => 'Mujeres en la Literatura',
        'fecha_corta' => '27 NOV',
        'fecha_larga' => '27 de Noviembre | CDMX',
        'img_thumb' => 'img2/RF-3.jpeg',
        'desc_corta' => '2do Congreso Internacional de Escritores Latinoamericanos.',
        'detalles_html' => '
            <p class="lead text-white">La voz femenina como motor de la cultura hispanoamericana.</p>
            <p class="text-white-50" style="text-align: justify;">
                Únete a este diálogo profundo en el marco del 2do Congreso Internacional de Escritores. Analizaremos el papel histórico y contemporáneo de la mujer en las letras, los retos editoriales actuales y el poder de la narrativa para cambiar realidades. Un espacio íntimo para amantes de la lectura y escritoras emergentes que buscan inspiración en las grandes plumas de hoy.
            </p>
            <div class="mt-4 p-3 rounded border border-warning" style="background: rgba(212, 175, 55, 0.05);">
                 <small><i class="fas fa-users text-warning"></i> <strong>Panelistas:</strong> Lic. Claudia Martínez, Mtra. Sandra Carranza.</small><br>
                 <small><i class="fas fa-microphone text-warning"></i> <strong>Modera:</strong> Dra. Gaby Fernández.</small>
            </div>
        ',
        'wa_msg' => 'Hola, solicito info del Conversatorio "Mujeres en la Literatura" del 27 de Nov.'
    ],
    [
        'id' => 3,
        'tag' => 'Gala Exclusiva',
        'titulo' => 'Gala de Renacimiento y Gratitud',
        'fecha_corta' => '30 NOV',
        'fecha_larga' => '30 de Noviembre | 13:30 hrs',
        'img_thumb' => 'img2/RF-1.jpeg',
        'desc_corta' => 'Cierra ciclos con gratitud. Música, comida y premios.',
        'detalles_html' => '
            <p class="lead text-white">La celebración más importante del año para nuestra comunidad.</p>
            <p class="text-white-50" style="text-align: justify;">
                Más que un evento social, es un ritual de paso. Nos reunimos para honrar los logros alcanzados, soltar lo que ya no nos sirve y brindar por el futuro. Disfruta de una tarde mágica con música en vivo, una experiencia gastronómica de tres tiempos y la emotiva entrega de reconocimientos a mujeres destacadas. Es el momento de celebrar tu propia transformación.
            </p>
            <div class="mt-4 alert alert-warning bg-transparent text-warning border-warning text-center">
                <strong><i class="fas fa-tag"></i> Donativo:</strong> $800.00 MXN<br>
                <small>Incluye: Alimentos, taller vivencial y constancia.</small>
            </div>
        ',
        'wa_msg' => 'Hola, deseo asistir a la "Gala de Renacimiento" del 30 de Noviembre.'
    ],
    [
        'id' => 4,
        'tag' => 'Taller Virtual',
        'titulo' => 'Cerrando Ciclos: Agradece y Crece',
        'fecha_corta' => '03 DIC',
        'fecha_larga' => '3 de Diciembre | 18:00 hrs',
        'img_thumb' => 'img/imgRF.jpeg', // Placeholder o imagen referencia
        'desc_corta' => 'Taller introspectivo online para soltar y avanzar.',
        'detalles_html' => '
            <p class="lead text-white">Prepara tu corazón y tu mente para recibir el 2026 con plenitud.</p>
            <p class="text-white-50" style="text-align: justify;">
                No inicies un año nuevo arrastrando cargas del viejo. Este taller virtual te brindará herramientas psicológicas prácticas para cerrar capítulos emocionales pendientes, perdonar, agradecer y establecer intenciones claras y poderosas para tu próximo ciclo. Todo desde la comodidad de tu hogar, pero conectada con una red de apoyo inquebrantable.
            </p>
            <div class="mt-4 text-center p-3 border border-light rounded">
                <span class="text-warning display-6 fw-bold">$99.00 MXN</span><br>
                <small class="text-white">Acceso Vía Zoom + Workbook Digital</small>
            </div>
        ',
        'wa_msg' => 'Hola, inscripción al Taller Virtual "Cerrando Ciclos" del 8 de Dic.'
    ]
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Talleres y Conferencias | <?php echo $siteName; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Cinzel:wght@400;600;700;800&family=Dancing+Script:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/StyleRF_Talleres.css">
</head>
<body>

    <div id="preloader">
        <i class="fas fa-microphone-alt loader-mic"></i>
        <h4 class="text-white mt-3 brand-font" style="letter-spacing: 3px;">CONFERENCIAS</h4>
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
                    <li class="nav-item"><a class="nav-link active" href="reingenieriaf_Talleres.php">Talleres</a></li>
                     <li class="nav-item"><a class="nav-link" href="reingenieriaf_Galeria.php">Galeria</a></li>
                    <li class="nav-item"><a class="nav-link" href="reingenieriaf_Contacto.php">Contacto</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="workshop-hero">
        <div class="hero-overlay-dark"></div>
        <div class="spotlights">
            <div class="spotlight spot-left"></div>
            <div class="spotlight spot-right"></div>
        </div>
        <div class="hero-content" data-aos="zoom-out">
            <span class="gold-badge">Formación de Alto Nivel</span>
            <h1 class="hero-title">Conocimiento que <br>Transforma Vidas</h1>
            <p class="hero-lead">
                Conferencias magistrales, talleres vivenciales y conversatorios diseñados para detonar el liderazgo femenino a través de la inteligencia emocional
            </p>
        </div>
    </header>

    <section class="speaker-section">
        <div class="container">
            <div class="speaker-card" data-aos="fade-up">
                <div class="speaker-img-container">
                    <img src="img/letygood.jpg" onerror="this.src='https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'" alt="Dra. Leticia Mota" class="speaker-img">
                </div>
                <div class="speaker-bio">
                    <h3 class="brand-font">Dra. Leticia Mota Carrillo</h3>
                    
                    <div class="speaker-quote">
                        "La verdadera revolución comienza en la mente. Cuando cambiamos nuestra narrativa interna, cambiamos nuestro destino."
                    </div>

                    <p>
                        Líder en Desarrollo Humano y Consultoría Organizacional Fundadora de Mentefacturing y Reingeniería Femenina A.C.
                    </p>
                    
                    <div class="credentials-grid">
                        <div class="credential-badge">
                            <div class="cb-icon"><i class="fas fa-globe"></i></div>
                            <div class="cb-text">
                                Speaker Internacional
                                <span class="cb-highlight">SEGUNDO CONGRESO IBEROAMERICANO DE LITERATURA</span>
                            </div>
                        </div>
                        <div class="credential-badge">
                            <div class="cb-icon"><i class="fas fa-university"></i></div>
                            <div class="cb-text">
                                Reconocimiento
                                <span class="cb-highlight">World Leaders Organization</span>
                            </div>
                        </div>
                        <div class="credential-badge">
                            <div class="cb-icon"><i class="fas fa-award"></i></div>
                            <div class="cb-text">
                                Dra. Leticia Mota Carrillo
                                <span class="cb-highlight">Coah De Vida y Carrera Profesional</span>
                            </div>
                        </div>
                        <div class="credential-badge">
                            <div class="cb-icon"><i class="fas fa-hand-holding-heart"></i></div>
                            <div class="cb-text">
                                Aliada Estratégica
                                <span class="cb-highlight">Reingenieria Femenina</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <section class="events-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-down">
                <h2 class="display-5 brand-font text-white">Próximos Encuentros</h2>
                <div style="width: 80px; height: 3px; background: var(--gold-gradient); margin: 20px auto;"></div>
            </div>

            <div class="row g-4 justify-content-center">
                <?php foreach($eventos as $index => $evento): ?>
                <div class="col-md-6 col-lg-4 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                    <div class="event-card">
                        <div class="ev-img-wrap">
                            <span class="ev-tag-float"><?php echo $evento['tag']; ?></span>
                            <span class="ev-date-badge"><?php echo $evento['fecha_corta']; ?></span>
                            <img src="<?php echo $evento['img_thumb']; ?>" onerror="this.src='https://images.unsplash.com/photo-1544531585-9847b68c8c86?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'" alt="<?php echo $evento['titulo']; ?>">
                        </div>
                        <div class="ev-body">
                            <div class="ev-meta"><i class="far fa-clock text-warning me-1"></i> <?php echo $evento['fecha_larga']; ?></div>
                            <h4 class="ev-title"><?php echo $evento['titulo']; ?></h4>
                            <p class="ev-desc"><?php echo $evento['desc_corta']; ?></p>
                            
                            <button class="btn-custom-action" onclick="openEventModal(<?php echo $index; ?>)">
                                Ver Detalles Completos <i class="fas fa-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="cta-box" data-aos="zoom-in">
                <h2 class="brand-font text-white mb-3">Lleva una Conferencia a tu Organización</h2>
                <p class="text-white-50 mb-4 mx-auto" style="max-width: 650px; font-size: 1.1rem;">
                    Inspira a tu equipo o comunidad con la experiencia de la Dra. Leticia Mota. Temas de liderazgo, equidad, inteligencia emocional y desarrollo humano.
                </p>
                <a href="reingenieriaf_Contacto.php" class="btn-book">
                    Solicitar Cotización <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>

    <footer class="text-white py-5 mt-auto">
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

    <div class="modal fade modal-premium" id="eventModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title brand-font" id="modalTitle">Título del Evento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="modal-body-custom">
                        <div class="modal-img-col">
                            <img src="" id="modalImg" alt="Flyer Evento">
                            <div style="position:absolute; bottom:0; left:0; width:100%; height:50%; background:linear-gradient(to top, #130720, transparent);"></div>
                        </div>
                        <div class="modal-text-col">
                            <span class="badge bg-warning text-dark mb-3" id="modalTag" style="font-weight: 700; letter-spacing: 1px;">TIPO</span>
                            
                            <div id="modalContent"></div>
                            
                            <div class="mt-auto pt-4">
                                <a href="#" id="modalWaBtn" target="_blank" class="btn-book w-100 text-center">
                                    <i class="fab fa-whatsapp me-2"></i> Reservar Lugar Ahora
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init({ duration: 1000, once: true });

        // Preloader
        window.addEventListener('load', () => {
            const preloader = document.getElementById('preloader');
            preloader.style.opacity = '0';
            setTimeout(() => preloader.style.display = 'none', 1000);
        });

        // Navbar Scroll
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

        // --- LÓGICA DEL MODAL ---
        const eventosData = <?php echo json_encode($eventos); ?>;
        const eventModal = new bootstrap.Modal(document.getElementById('eventModal'));

        function openEventModal(index) {
            const evento = eventosData[index];
            
            document.getElementById('modalTitle').textContent = evento.titulo;
            document.getElementById('modalTag').textContent = evento.tag;
            document.getElementById('modalImg').src = evento.img_thumb;
            
            // Inyectar HTML
            document.getElementById('modalContent').innerHTML = evento.detalles_html;

            // Configurar botón WhatsApp
            const waBase = "https://wa.me/525543818496?text=";
            document.getElementById('modalWaBtn').href = waBase + encodeURIComponent(evento.wa_msg);

            eventModal.show();
        }
    </script>
</body>
</html>