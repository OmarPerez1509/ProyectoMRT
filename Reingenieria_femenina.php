<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reingeniería Femenina - Empoderamiento y Desarrollo Profesional</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --pink: #e91e63;
            --light-pink: #f8bbd9;
            --purple: #9c27b0;
            --dark-purple: #7b1fa2;
            --light-purple: #e1bee7;
            --white: #FFFFFF;
            --light-bg: #faf5ff;
            --text: #4a4a4a;
            --gradient: linear-gradient(135deg, var(--pink) 0%, var(--purple) 100%);
            --gradient-light: linear-gradient(135deg, var(--light-pink) 0%, var(--light-purple) 100%);
            --orange: #ff9800;
            --light-orange: #ffcc80;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            color: var(--text);
            line-height: 1.7;
            background-color: var(--white);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            color: var(--purple);
        }

        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            padding: 1.2rem 0;
            transition: all 0.4s ease;
        }

        .navbar.scrolled {
            padding: 0.8rem 0;
            background-color: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--purple) !important;
            display: flex;
            align-items: center;
        }

        .nav-link {
            color: var(--text) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: var(--pink) !important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background: var(--gradient);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .btn-primary-custom {
            background: var(--gradient);
            color: var(--white);
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(156, 39, 176, 0.3);
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(156, 39, 176, 0.4);
            color: var(--white);
        }

        .btn-secondary-custom {
            background: var(--white);
            color: var(--purple);
            border: 2px solid var(--purple);
            padding: 0.8rem 2rem;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-secondary-custom:hover {
            background: var(--purple);
            color: var(--white);
            transform: translateY(-3px);
        }

        .btn-orange {
            background: var(--orange);
            color: var(--white);
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(255, 152, 0, 0.3);
        }

        .btn-orange:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 152, 0, 0.4);
            color: var(--white);
            background: #f57c00;
        }

        .section {
            padding: 5rem 0;
        }

        .section-title {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            width: 80px;
            height: 3px;
            background: var(--gradient);
            bottom: -10px;
            left: 0;
            border-radius: 2px;
        }

        .text-center .section-title::after {
            left: 50%;
            transform: translateX(-50%);
        }

        .section-subtitle {
            font-size: 1.2rem;
            color: var(--text);
            max-width: 700px;
            margin-bottom: 3rem;
        }

        /* Hero Section */
        .hero {
            min-height: 90vh;
            background: var(--gradient);
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding: 6rem 0 4rem;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1497366811353-6870744d04b2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1769&q=80') center/cover no-repeat;
            opacity: 0.15;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 1.5rem;
            line-height: 1.1;
        }

        .hero .lead {
            font-size: 1.4rem;
            color: var(--light-pink);
            margin-bottom: 2rem;
            font-weight: 300;
        }

        .badge-premio {
            background: rgba(255, 255, 255, 0.9);
            color: var(--purple);
            padding: 0.5rem 1.5rem;
            border-radius: 30px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 2rem;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
        }

        .floating-element {
            position: absolute;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .floating-1 {
            width: 100px;
            height: 100px;
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .floating-2 {
            width: 150px;
            height: 150px;
            bottom: 10%;
            right: 5%;
            animation-delay: 2s;
        }

        .floating-3 {
            width: 80px;
            height: 80px;
            top: 50%;
            left: 10%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(0, -20px) rotate(10deg); }
        }

        /* About Section */
        .about-section {
            background: var(--white);
        }

        .about-img {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(156, 39, 176, 0.15);
            transform: perspective(1000px) rotateY(-5deg);
            transition: transform 0.5s ease;
        }

        .about-img:hover {
            transform: perspective(1000px) rotateY(0deg);
        }

        .about-img img {
            width: 100%;
            height: auto;
            transition: transform 0.5s ease;
        }

        .about-img:hover img {
            transform: scale(1.05);
        }

        /* Programs */
        .programs-section {
            background: var(--light-bg);
        }

        .program-card {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(156, 39, 176, 0.1);
            transition: all 0.3s ease;
            height: 100%;
            margin-bottom: 2rem;
            border-top: 5px solid;
            border-image: var(--gradient) 1;
            transform: translateY(0);
        }

        .program-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(156, 39, 176, 0.2);
        }

        .program-img {
            height: 200px;
            overflow: hidden;
        }

        .program-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .program-card:hover .program-img img {
            transform: scale(1.1);
        }

        .program-body {
            padding: 1.5rem;
        }

        .program-icon {
            font-size: 2.5rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }

        .program-title {
            font-size: 1.4rem;
            margin-bottom: 1rem;
            color: var(--purple);
        }

        .program-text {
            color: var(--text);
            margin-bottom: 1.5rem;
        }

        /* Impact */
        .impact-section {
            background: var(--gradient);
            color: var(--white);
            position: relative;
            overflow: hidden;
        }

        .impact-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1521791055366-0d553872125f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1769&q=80') center/cover no-repeat;
            opacity: 0.1;
        }

        .impact-section .section-title {
            color: var(--white);
        }

        .impact-section .section-title::after {
            background: var(--light-pink);
        }

        .impact-section .section-subtitle {
            color: var(--light-pink);
        }

        .impact-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 2rem;
            height: 100%;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
            text-align: center;
        }

        .impact-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.2);
        }

        .impact-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            color: var(--light-pink);
        }

        .impact-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--white);
        }

        /* Testimonials */
        .testimonials-section {
            background: var(--white);
        }

        .testimonial-card {
            background: var(--light-bg);
            border-radius: 15px;
            padding: 2rem;
            height: 100%;
            box-shadow: 0 10px 25px rgba(156, 39, 176, 0.1);
            transition: all 0.3s ease;
            border-left: 5px solid;
            border-image: var(--gradient) 1;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(156, 39, 176, 0.15);
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 1.5rem;
            color: var(--text);
            position: relative;
        }

        .testimonial-text:before {
            content: """;
            font-size: 4rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            opacity: 0.5;
            position: absolute;
            top: -1.5rem;
            left: -0.5rem;
            font-family: Georgia, serif;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--gradient);
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .author-info h4 {
            color: var(--purple);
            margin-bottom: 5px;
            font-size: 1.1rem;
        }

        .author-info p {
            color: var(--pink);
            font-size: 0.9rem;
        }

        /* Events */
        .events-section {
            background: var(--light-bg);
        }

        .event-card {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(156, 39, 176, 0.1);
            transition: all 0.3s ease;
            height: 100%;
            transform: translateY(0);
        }

        .event-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(156, 39, 176, 0.15);
        }

        .event-img {
            height: 200px;
            overflow: hidden;
        }

        .event-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .event-card:hover .event-img img {
            transform: scale(1.1);
        }

        .event-content {
            padding: 1.5rem;
        }

        .event-date {
            font-size: 0.9rem;
            color: var(--pink);
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .event-title {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: var(--purple);
        }

        .event-excerpt {
            color: var(--text);
            margin-bottom: 1.5rem;
        }

        .event-details {
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .event-details i {
            color: var(--pink);
            margin-right: 5px;
            width: 16px;
        }

        .orange-badge {
            background-color: var(--orange);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 0.5rem;
        }

        /* Blog */
        .blog-section {
            background: var(--white);
        }

        .blog-card {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(156, 39, 176, 0.1);
            transition: all 0.3s ease;
            height: 100%;
        }

        .blog-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(156, 39, 176, 0.15);
        }

        .blog-img {
            height: 200px;
            overflow: hidden;
        }

        .blog-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .blog-card:hover .blog-img img {
            transform: scale(1.1);
        }

        .blog-content {
            padding: 1.5rem;
        }

        .blog-date {
            font-size: 0.9rem;
            color: var(--pink);
            margin-bottom: 0.5rem;
        }

        .blog-title {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: var(--purple);
        }

        .blog-excerpt {
            color: var(--text);
            margin-bottom: 1.5rem;
        }

        /* Contact */
        .contact-section {
            background: var(--light-bg);
        }

        .contact-info {
            background: var(--white);
            border-radius: 15px;
            padding: 2rem;
            height: 100%;
            box-shadow: 0 10px 25px rgba(156, 39, 176, 0.1);
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }

        .contact-icon {
            font-size: 1.5rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-right: 1rem;
            min-width: 30px;
        }

        .contact-form .form-control {
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            padding: 0.8rem 1rem;
            transition: all 0.3s ease;
        }

        .contact-form .form-control:focus {
            border-color: var(--pink);
            box-shadow: 0 0 0 0.2rem rgba(233, 30, 99, 0.25);
        }

        .map-container {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(156, 39, 176, 0.1);
            height: 400px;
            margin-bottom: 2rem;
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* Footer */
        footer {
            background: var(--gradient);
            color: var(--white);
            padding: 4rem 0 2rem;
        }

        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--white);
            margin-bottom: 1.5rem;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            color: var(--white);
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--white);
            color: var(--purple);
            transform: translateY(-3px);
        }

        .footer-links h5 {
            color: var(--white);
            margin-bottom: 1.5rem;
            font-size: 1.2rem;
        }

        .footer-links ul {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: var(--light-pink);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--white);
            padding-left: 5px;
        }

        .copyright {
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            padding-top: 2rem;
            margin-top: 3rem;
            text-align: center;
            color: var(--light-pink);
        }

        /* Animaciones adicionales */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .bounce-in {
            animation: bounceIn 1s;
        }

        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); opacity: 0.8; }
            100% { transform: scale(1); opacity: 1; }
        }

        /* Responsive */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 2.8rem;
            }
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.2rem;
            }
            
            .hero .lead {
                font-size: 1.1rem;
            }
            
            .section {
                padding: 3rem 0;
            }
            
            .section-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav id="mainNav" class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#inicio">
                <span>Reingeniería Femenina</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="#inicio">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Nosotras</a></li>
                    <li class="nav-item"><a class="nav-link" href="#programas">Programas</a></li>
                    <li class="nav-item"><a class="nav-link" href="#impacto">Impacto</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimonios">Testimonios</a></li>
                    <li class="nav-item"><a class="nav-link" href="#eventos">Eventos</a></li>
                    <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-primary-custom btn-sm" href="https://wa.me/525543818496" target="_blank">
                            <i class="fab fa-whatsapp me-2"></i>Únete
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header id="inicio" class="hero">
        <div class="floating-elements">
            <div class="floating-element floating-1"></div>
            <div class="floating-element floating-2"></div>
            <div class="floating-element floating-3"></div>
        </div>
        
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-8 text-white">
                    <div class="badge-premio">
                        <i class="fas fa-award me-2"></i>Premio Nacional 2023
                    </div>
                    <h1>Reingeniería Femenina: Empoderamiento y Desarrollo Profesional</h1>
                    <p class="lead">
                        Transformamos la vida de mujeres a través de programas de desarrollo personal, liderazgo y crecimiento profesional. Únete a nuestra comunidad de mujeres empoderadas.
                    </p>
                    
                    <div class="d-flex gap-3 mb-4 flex-wrap">
                        <a class="btn btn-primary-custom" href="#programas">
                            <i class="fas fa-rocket me-2"></i>Conoce Nuestros Programas
                        </a>
                        <a class="btn btn-secondary-custom" href="#eventos">
                            <i class="fas fa-calendar me-2"></i>Próximos Eventos
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 text-center mt-5 mt-lg-0">
                    <div class="about-img">
                        <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=776&q=80" alt="Mujer empoderada">
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- About Section -->
    <section id="about" class="section about-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">Sobre Reingeniería Femenina</h2>
                    <p class="section-subtitle">
                        Un movimiento transformador liderado por la Dra. Leticia Mota Carrillo para el empoderamiento integral de la mujer
                    </p>
                </div>
            </div>

            <div class="row align-items-center mt-5">
                <div class="col-lg-6">
                    <div class="about-img">
                        <img src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" alt="Dra. Leticia Mota Carrillo">
                    </div>
                </div>
                <div class="col-lg-6">
                    <h3 class="mb-4">Transformando Vidas, Empoderando Mujeres</h3>
                    <p class="mb-4">
                        Reingeniería Femenina es un programa innovador creado por la <strong>Dra. Leticia Mota Carrillo</strong> que busca transformar la vida de las mujeres a través del desarrollo personal, profesional y emocional. Con más de 35 años de experiencia en consultoría y desarrollo humano, la Dra. Mota ha diseñado este programa premiado a nivel nacional.
                    </p>
                    <p class="mb-4">
                        Nuestro enfoque integral combina herramientas de coaching, desarrollo de competencias, inteligencia emocional y estrategias de liderazgo para ayudar a las mujeres a alcanzar su máximo potencial en todos los ámbitos de su vida.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a class="btn btn-primary-custom" href="#programas">
                            <i class="fas fa-list me-2"></i>Nuestros Programas
                        </a>
                        <a class="btn btn-secondary-custom" href="#contacto">
                            <i class="fas fa-handshake me-2"></i>Únete a Nosotras
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs -->
    <section id="programas" class="section programs-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">Nuestros Programas</h2>
                    <p class="section-subtitle">
                        Programas diseñados específicamente para el desarrollo integral de la mujer moderna
                    </p>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-md-6 col-lg-4">
                    <div class="program-card">
                        <div class="program-img">
                            <img src="https://images.unsplash.com/photo-1497366811353-6870744d04b2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" alt="Liderazgo Femenino">
                        </div>
                        <div class="program-body">
                            <div class="program-icon">
                                <i class="fas fa-crown"></i>
                            </div>
                            <h3 class="program-title">Liderazgo Femenino Transformacional</h3>
                            <p class="program-text">Desarrolla habilidades de liderazgo auténtico, comunicación asertiva y toma de decisiones estratégicas para destacar en tu ámbito profesional.</p>
                            <a href="#contacto" class="btn btn-primary-custom btn-sm">Más Información</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="program-card">
                        <div class="program-img">
                            <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" alt="Empoderamiento Personal">
                        </div>
                        <div class="program-body">
                            <div class="program-icon">
                                <i class="fas fa-heart"></i>
                            </div>
                            <h3 class="program-title">Empoderamiento Personal</h3>
                            <p class="program-text">Fortalece tu autoestima, identifica tus talentos y desarrolla una mentalidad de crecimiento para alcanzar tus metas personales y profesionales.</p>
                            <a href="#contacto" class="btn btn-primary-custom btn-sm">Más Información</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="program-card">
                        <div class="program-img">
                            <img src="https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" alt="Balance Vida-Trabajo">
                        </div>
                        <div class="program-body">
                            <div class="program-icon">
                                <i class="fas fa-balance-scale"></i>
                            </div>
                            <h3 class="program-title">Balance Vida-Trabajo</h3>
                            <p class="program-text">Aprende estrategias efectivas para equilibrar tus responsabilidades profesionales, personales y familiares sin sacrificar tu bienestar.</p>
                            <a href="#contacto" class="btn btn-primary-custom btn-sm">Más Información</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="program-card">
                        <div class="program-img">
                            <img src="https://images.unsplash.com/photo-1551836026-d5c88acceaac?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" alt="Inteligencia Emocional">
                        </div>
                        <div class="program-body">
                            <div class="program-icon">
                                <i class="fas fa-brain"></i>
                            </div>
                            <h3 class="program-title">Inteligencia Emocional Aplicada</h3>
                            <p class="program-text">Desarrolla tu autoconocimiento, autocontrol y habilidades sociales para mejorar tus relaciones personales y profesionales.</p>
                            <a href="#contacto" class="btn btn-primary-custom btn-sm">Más Información</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="program-card">
                        <div class="program-img">
                            <img src="https://images.unsplash.com/photo-1553877522-43269d4ea984?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" alt="Comunicación Asertiva">
                        </div>
                        <div class="program-body">
                            <div class="program-icon">
                                <i class="fas fa-comments"></i>
                            </div>
                            <h3 class="program-title">Comunicación Asertiva y PNL</h3>
                            <p class="program-text">Domina técnicas de Programación Neurolingüística y comunicación efectiva para expresar tus ideas con claridad y confianza.</p>
                            <a href="#contacto" class="btn btn-primary-custom btn-sm">Más Información</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="program-card">
                        <div class="program-img">
                            <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" alt="Plan de Vida y Carrera">
                        </div>
                        <div class="program-body">
                            <div class="program-icon">
                                <i class="fas fa-road"></i>
                            </div>
                            <h3 class="program-title">Plan de Vida y Carrera</h3>
                            <p class="program-text">Diseña un plan estratégico para tu desarrollo profesional y personal, definiendo metas claras y acciones concretas para alcanzarlas.</p>
                            <a href="#contacto" class="btn btn-primary-custom btn-sm">Más Información</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Impact -->
    <section id="impacto" class="section impact-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">Nuestro Impacto</h2>
                    <p class="section-subtitle">
                        Transformando la vida de mujeres a través de nuestros programas y actividades
                    </p>
                </div>
            </div>

            <div class="row mt-5 g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="impact-card">
                        <div class="impact-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="impact-number">2,500+</div>
                        <h4>Mujeres Empoderadas</h4>
                        <p>Más de 2,500 mujeres han transformado sus vidas a través de nuestros programas</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="impact-card">
                        <div class="impact-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="impact-number">150+</div>
                        <h4>Talleres Impartidos</h4>
                        <p>Hemos realizado más de 150 talleres y conferencias en todo el país</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="impact-card">
                        <div class="impact-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div class="impact-number">1</div>
                        <h4>Premio Nacional</h4>
                        <p>Reconocimiento nacional 2023 por nuestro impacto en el empoderamiento femenino</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="impact-card">
                        <div class="impact-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="impact-number">50+</div>
                        <h4>Alianzas Estratégicas</h4>
                        <p>Colaboramos con más de 50 organizaciones comprometidas con la equidad de género</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonios" class="section testimonials-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">Testimonios</h2>
                    <p class="section-subtitle">
                        Lo que dicen las mujeres que han transformado sus vidas con Reingeniería Femenina
                    </p>
                </div>
            </div>

            <div class="row mt-5 g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <p class="testimonial-text">Reingeniería Femenina cambió mi vida por completo. Gracias a los programas de la Dra. Mota, logré ascender a un puesto directivo en mi empresa después de años de estancamiento. Ahora tengo la confianza y herramientas para liderar con seguridad.</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">AM</div>
                            <div class="author-info">
                                <h4>Ana Martínez</h4>
                                <p>Directora de Marketing</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <p class="testimonial-text">Como emprendedora, siempre enfrenté desafíos para hacer crecer mi negocio. Los talleres de empoderamiento y liderazgo me dieron las estrategias y la mentalidad necesarias para expandir mi empresa y triplicar mis ingresos en un año.</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">CR</div>
                            <div class="author-info">
                                <h4>Carolina Rodríguez</h4>
                                <p>Fundadora de EcoModa</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <p class="testimonial-text">Después de participar en Reingeniería Femenina, no solo mejoré mi situación profesional, también transformé mis relaciones personales. Aprendí a establecer límites saludables y a comunicarme de manera asertiva. ¡Gracias por esta transformación!</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">MG</div>
                            <div class="author-info">
                                <h4>María González</h4>
                                <p>Ingeniera de Software</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Events -->
    <section id="eventos" class="section events-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">Próximos Eventos</h2>
                    <p class="section-subtitle">
                        Participa en nuestros eventos y talleres diseñados para tu crecimiento personal y profesional
                    </p>
                </div>
            </div>

            <div class="row mt-5 g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="event-card">
                        <div class="event-img">
                            <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" alt="Mujer como Líder de Negocios">
                        </div>
                        <div class="event-content">
                            <div class="orange-badge">Día Naranja</div>
                            <div class="event-date">26 Noviembre, 2025 | 10:00 AM</div>
                            <h3 class="event-title">Mujer como Líder de Negocios</h3>
                            <p class="event-excerpt">Vive el día Naranja! Únete y forma parte del cambio hacia una sociedad libre de violencia y con más oportunidades para las mujeres.</p>
                            <div class="event-details">
                                <div><i class="fas fa-user"></i> <strong>Dra. Leticia Mota Carrillo</strong></div>
                                <div><i class="fas fa-map-marker-alt"></i> Centro Cultural Ing. Juan Manuel Pérez Balbuena</div>
                                <div><i class="fas fa-location-arrow"></i> Av. 16 de Septiembre & Bartolomé Flores, Coacalco</div>
                            </div>
                            <a href="#contacto" class="btn btn-primary-custom btn-sm">Más Información</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="event-card">
                        <div class="event-img">
                            <img src="https://images.unsplash.com/photo-1517457373958-b7bdd4587205?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" alt="Gala de Renacimiento y Gratitud">
                        </div>
                        <div class="event-content">
                            <div class="event-date">30 Noviembre, 2025 | 13:30 hrs</div>
                            <h3 class="event-title">Gala de Renacimiento y Gratitud</h3>
                            <p class="event-excerpt">Una experiencia transformadora para cerrar ciclos con gratitud y comenzar una nueva etapa de crecimiento personal y profesional.</p>
                            <div class="event-details">
                                <div><i class="fas fa-map-marker-alt"></i> Calle Oaxaca #38, República Mexicana, San Francisco Coacalco</div>
                                <div><i class="fas fa-tag"></i> Costo de recuperación: $800</div>
                                <div><i class="fas fa-check-circle"></i> Incluye: Reconocimiento | Taller conferencia | Comida | Música en vivo</div>
                            </div>
                            <a href="#contacto" class="btn btn-primary-custom btn-sm">Inscribirse</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="event-card">
                        <div class="event-img">
                            <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" alt="Taller de Fin de Año">
                        </div>
                        <div class="event-content">
                            <div class="event-date">8 Diciembre, 2025 | 18:00 hrs</div>
                            <h3 class="event-title">Taller de Fin de Año: Cerrando ciclos</h3>
                            <p class="event-excerpt">Reingeniería Femenina "Cerrando ciclos: agradece, aprende y crece". Un espacio para reflexionar y prepararte para el próximo año.</p>
                            <div class="event-details">
                                <div><i class="fas fa-user"></i> <strong>Dra. Leticia Mota Carrillo</strong></div>
                                <div><i class="fas fa-laptop"></i> <strong>Modalidad Virtual</strong></div>
                                <div><i class="fas fa-tag"></i> Donativo: $99.00 (Incluye constancia de participación)</div>
                                <div><i class="fas fa-credit-card"></i> Depósito: TD Santander No. 5579 1004 2450 1243</div>
                            </div>
                            <a href="https://wa.me/525543818496" class="btn btn-orange btn-sm" target="_blank">
                                <i class="fab fa-whatsapp me-2"></i>Enviar comprobante
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a class="btn btn-primary-custom" href="#contacto">
                    <i class="fas fa-calendar-alt me-2"></i>Ver Todos los Eventos
                </a>
            </div>
        </div>
    </section>

    <!-- Blog -->
    <section id="blog" class="section blog-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">Blog & Recursos</h2>
                    <p class="section-subtitle">
                        Artículos, consejos y recursos para tu crecimiento personal y profesional
                    </p>
                </div>
            </div>

            <div class="row mt-5 g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="blog-card">
                        <div class="blog-img">
                            <img src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" alt="Autoestima y Empoderamiento">
                        </div>
                        <div class="blog-content">
                            <div class="blog-date">5 Noviembre, 2023</div>
                            <h3 class="blog-title">5 Estrategias para Fortalecer tu Autoestima</h3>
                            <p class="blog-excerpt">Descubre técnicas prácticas para construir una autoestima sólida que te permita enfrentar desafíos con confianza.</p>
                            <a href="#" class="btn btn-primary-custom btn-sm">Leer Más</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="blog-card">
                        <div class="blog-img">
                            <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" alt="Liderazgo Femenino">
                        </div>
                        <div class="blog-content">
                            <div class="blog-date">28 Octubre, 2023</div>
                            <h3 class="blog-title">Liderazgo Femenino: Rompiendo Techos de Cristal</h3>
                            <p class="blog-excerpt">Analizamos las barreras invisibles que enfrentan las mujeres y estrategias para superarlas en el ámbito laboral.</p>
                            <a href="#" class="btn btn-primary-custom btn-sm">Leer Más</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="blog-card">
                        <div class="blog-img">
                            <img src="https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" alt="Balance Vida-Trabajo">
                        </div>
                        <div class="blog-content">
                            <div class="blog-date">15 Octubre, 2023</div>
                            <h3 class="blog-title">Cómo Lograr un Verdadero Balance entre Vida y Trabajo</h3>
                            <p class="blog-excerpt">Estrategias prácticas para equilibrar tus responsabilidades profesionales y personales sin sacrificar tu bienestar.</p>
                            <a href="#" class="btn btn-primary-custom btn-sm">Leer Más</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a class="btn btn-primary-custom" href="#">
                    <i class="fas fa-newspaper me-2"></i>Ver Todos los Artículos
                </a>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contacto" class="section contact-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">Contacto</h2>
                    <p class="section-subtitle">
                        Únete a nuestra comunidad o solicita información sobre nuestros programas y eventos
                    </p>
                </div>
            </div>

            <div class="row mt-5 g-5">
                <div class="col-lg-4">
                    <div class="contact-info">
                        <h3 class="mb-4">Información de Contacto</h3>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h5>Ubicación</h5>
                                <p>Ciudad de México, México</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h5>Teléfono</h5>
                                <p>+52 55 4381 8496</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h5>Email</h5>
                                <p>Letymota2003@yahoo.com.mx</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div>
                                <h5>WhatsApp</h5>
                                <p>
                                    <a href="https://wa.me/525543818496" class="btn btn-primary-custom btn-sm" target="_blank">
                                        <i class="fab fa-whatsapp me-2"></i>Enviar Mensaje
                                    </a>
                                </p>
                            </div>
                        </div>

                        <div class="social-links mt-4">
                            <a href="https://www.facebook.com/lety.motacarrillo" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.instagram.com/lety.motacarrillo/" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="#" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="map-container">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3762.888753765138!2d-99.1272329242946!3d19.42702014111113!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1ff35f5bd1563%3A0x6c366f0e2de02ff7!2sEl%20%C3%81ngel%20de%20la%20Independencia!5e0!3m2!1ses!2smx!4v1689878901234!5m2!1ses!2smx" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    
                    <form class="contact-form">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input class="form-control" name="name" placeholder="Nombre completo" required>
                            </div>
                            <div class="col-md-6">
                                <input class="form-control" name="email" type="email" placeholder="Correo electrónico" required>
                            </div>
                            <div class="col-12">
                                <input class="form-control" name="subject" placeholder="Asunto" required>
                            </div>
                            <div class="col-12">
                                <textarea class="form-control" name="message" rows="5" placeholder="Mensaje" required></textarea>
                            </div>
                            <div class="col-12 text-end">
                                <button type="button" class="btn btn-primary-custom" onclick="sendToWhatsApp()">
                                    <i class="fab fa-whatsapp me-2"></i>Enviar por WhatsApp
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="footer-logo">Reingeniería Femenina</div>
                    <p>Transformando la vida de mujeres a través del empoderamiento, desarrollo personal y profesional.</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/lety.motacarrillo" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/lety.motacarrillo/" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                    <div class="footer-links">
                        <h5>Enlaces</h5>
                        <ul>
                            <li><a href="#inicio">Inicio</a></li>
                            <li><a href="#about">Nosotras</a></li>
                            <li><a href="#programas">Programas</a></li>
                            <li><a href="#eventos">Eventos</a></li>
                            <li><a href="#blog">Blog</a></li>
                            <li><a href="#contacto">Contacto</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <div class="footer-links">
                        <h5>Programas</h5>
                        <ul>
                            <li><a href="#programas">Liderazgo Femenino</a></li>
                            <li><a href="#programas">Empoderamiento Personal</a></li>
                            <li><a href="#programas">Balance Vida-Trabajo</a></li>
                            <li><a href="#programas">Inteligencia Emocional</a></li>
                            <li><a href="#programas">Comunicación Asertiva</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="footer-links">
                        <h5>Contacto</h5>
                        <ul>
                            <li><i class="fas fa-map-marker-alt me-2"></i> Ciudad de México</li>
                            <li><i class="fas fa-phone me-2"></i> +52 55 4381 8496</li>
                            <li><i class="fas fa-envelope me-2"></i> Letymota2003@yahoo.com.mx</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; 2023 Reingeniería Femenina - Premio Nacional 2023. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener("scroll", () => {
            const nav = document.getElementById("mainNav");
            if (window.scrollY > 50) {
                nav.classList.add("scrolled");
            } else {
                nav.classList.remove("scrolled");
            }
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // WhatsApp Integration
        function sendToWhatsApp() {
            const name = document.querySelector('#contacto input[name="name"]').value;
            const email = document.querySelector('#contacto input[name="email"]').value;
            const subject = document.querySelector('#contacto input[name="subject"]').value;
            const message = document.querySelector('#contacto textarea[name="message"]').value;
            
            if (!name || !email || !subject || !message) {
                alert('Por favor, completa todos los campos del formulario.');
                return;
            }
            
            const whatsappMessage = `Hola, me interesa Reingeniería Femenina.%0A%0A
*Nombre:* ${name}%0A
*Email:* ${email}%0A
*Asunto:* ${subject}%0A
*Mensaje:*%0A${message}%0A%0A
Me gustaría recibir más información.`;
            
            const whatsappURL = `https://wa.me/525543818496?text=${whatsappMessage}`;
            
            window.open(whatsappURL, '_blank');
            
            // Limpiar formulario después de enviar
            document.querySelector('#contacto form').reset();
        }

        // Fade in animation on scroll
        const fadeElements = document.querySelectorAll('.fade-in');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });
        
        fadeElements.forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>