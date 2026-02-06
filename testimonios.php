<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimonios | Dra. Leticia Mota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root { --bg-dark: #0f1016; --gold: #d4af37; --glass-bg: rgba(20, 20, 30, 0.7); --text-light: #f1f1f1; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-dark) !important; color: var(--text-light); margin: 0; overflow-x: hidden; }
        .title-font { font-family: 'Playfair Display', serif; }
        .text-gold { color: var(--gold) !important; }
        .background-orbs { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1; background: radial-gradient(circle at 10% 20%, #161825 0%, #0a0a0e 90%); }
        
        /* Sidebar */
        .sidebar-glass { height: 100vh; position: fixed; top: 0; left: 0; z-index: 100; background: var(--glass-bg); backdrop-filter: blur(25px); border-right: 1px solid rgba(255,255,255,0.08); }
        .glass-nav .nav-link { color: rgba(255,255,255,0.6); padding: 12px 20px; border-radius: 12px; transition: 0.3s; display: flex; align-items: center; gap: 12px; }
        .glass-nav .nav-link:hover, .glass-nav .nav-link.active { color: white; background: rgba(255,255,255,0.05); border-left: 3px solid var(--gold); }
        .glass-nav .nav-link i { width: 25px; text-align: center; }
        .main-content { margin-left: 16.66667%; min-height: 100vh; padding: 4rem 2rem; }

        /* ESTILO BLOG/REVISTA */
        .blog-card {
            background: rgba(255,255,255,0.03);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.05);
            transition: 0.3s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .blog-card:hover {
            transform: translateY(-10px);
            background: rgba(255,255,255,0.06);
            border-color: var(--gold);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .card-header-custom {
            padding: 30px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .avatar-circle {
            width: 50px; height: 50px;
            background: linear-gradient(45deg, var(--gold), #b8860b);
            border-radius: 50%;
            display: flex; justify-content: center; align-items: center;
            font-weight: bold; color: black; font-size: 1.2rem;
        }
        .stars { color: var(--gold); font-size: 0.9rem; margin-bottom: 10px; }
        .card-body-custom { padding: 30px; flex-grow: 1; }
        .quote-mark { font-size: 4rem; color: rgba(212,175,55,0.1); font-family: serif; line-height: 0.5; display: block; margin-bottom: 20px; }

        @media (max-width: 991px) { .sidebar-glass { display: none; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>
    <div class="background-orbs"></div>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <div class="col-lg-2 d-none d-lg-block sidebar-glass">
                <div class="d-flex flex-column h-100 p-4">
                    <div class="mb-5" style="font-size: 1.4rem; color:white;"><i class="fas fa-crown text-gold me-2"></i> Dra. Leticia</div>
                    <nav class="nav flex-column gap-3 glass-nav">
                        <a class="nav-link" href="lety.php"><i class="fas fa-home"></i> Inicio</a>
                        <a class="nav-link" href="trayectoria.php"><i class="fas fa-history"></i> Trayectoria</a>
                        <a class="nav-link" href="logros.php"><i class="fas fa-award"></i> Logros</a>
                        <a class="nav-link" href="galeria.php"><i class="fas fa-images"></i> Galería</a>
                        <a class="nav-link active" href="testimonios.php"><i class="fas fa-comments"></i> Testimonios</a>
                        <a class="nav-link" href="contacto.php"><i class="fas fa-envelope"></i> Contacto</a>
                    </nav>
                    <div class="mt-auto text-center text-white-50 small">&copy; 2025 Derechos Reservados</div>
                </div>
            </div>

            <div class="col-lg-10 col-md-12 main-content">
                <div class="container">
                    <div class="text-center mb-5" data-aos="fade-down">
                        <span class="badge-glass text-gold border border-warning rounded-pill px-3 py-1 mb-3 d-inline-block">Historias de Éxito</span>
                        <h1 class="title-font display-4">Voces que Inspiran</h1>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6 col-lg-4" data-aos="fade-up">
                            <div class="blog-card">
                                <div class="card-header-custom">
                                    <div class="avatar-circle">AG</div>
                                    <div>
                                        <h5 class="m-0 fw-bold text-white">Ana García</h5>
                                        <small class="text-white-50">CEO TechSolutions</small>
                                    </div>
                                </div>
                                <div class="card-body-custom">
                                    <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                                    <span class="quote-mark">“</span>
                                    <p class="text-light" style="line-height: 1.8;">La intervención de la Dra. Mota fue un punto de inflexión para nuestra empresa. Su programa de Reingeniería Femenina no solo empoderó a nuestras líderes, sino que reestructuró nuestra cultura organizacional hacia una más inclusiva y eficiente.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                            <div class="blog-card">
                                <div class="card-header-custom">
                                    <div class="avatar-circle">CL</div>
                                    <div>
                                        <h5 class="m-0 fw-bold text-white">Carlos López</h5>
                                        <small class="text-white-50">Director RRHH</small>
                                    </div>
                                </div>
                                <div class="card-body-custom">
                                    <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                                    <span class="quote-mark">“</span>
                                    <p class="text-light" style="line-height: 1.8;">Profesionalismo puro. Nos ayudó a certificar nuestros procesos con estándares internacionales. Su acompañamiento fue clave para entender las nuevas dinámicas del mercado y aplicar liderazgo consciente.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                            <div class="blog-card">
                                <div class="card-header-custom">
                                    <div class="avatar-circle">MR</div>
                                    <div>
                                        <h5 class="m-0 fw-bold text-white">Martha Ruiz</h5>
                                        <small class="text-white-50">Emprendedora</small>
                                    </div>
                                </div>
                                <div class="card-body-custom">
                                    <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div>
                                    <span class="quote-mark">“</span>
                                    <p class="text-light" style="line-height: 1.8;">Gracias a sus mentorías pude estructurar mi negocio desde cero con bases sólidas. La Dra. Lety tiene una visión estratégica impresionante que comparte con generosidad y claridad.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script> AOS.init({ duration: 800, once: true }); </script>
</body>
</html>