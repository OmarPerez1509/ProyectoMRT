
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cómo educar a tu hija sin prejuicios de género | Reingeniería Femenina</title>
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

        .blog-header {
            background: var(--gradient);
            color: var(--white);
            padding: 8rem 0 4rem;
            position: relative;
            overflow: hidden;
        }

        .blog-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80') center/cover no-repeat;
            opacity: 0.15;
        }

        .blog-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--white);
        }

        .blog-meta {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .blog-meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--light-pink);
        }

        .blog-meta-item i {
            font-size: 1.2rem;
        }

        .blog-content {
            padding: 4rem 0;
        }

        .blog-article {
            max-width: 800px;
            margin: 0 auto;
        }

        .blog-article h2 {
            font-size: 2rem;
            margin: 2.5rem 0 1.5rem;
            color: var(--purple);
            position: relative;
            padding-left: 1rem;
        }

        .blog-article h2::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0.5rem;
            bottom: 0.5rem;
            width: 4px;
            background: var(--gradient);
            border-radius: 2px;
        }

        .blog-article p {
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .blog-article blockquote {
            background: var(--light-bg);
            border-left: 4px solid var(--pink);
            padding: 2rem;
            margin: 2rem 0;
            font-style: italic;
            position: relative;
        }

        .blog-article blockquote::before {
            content: """;
            font-size: 4rem;
            color: var(--pink);
            opacity: 0.3;
            position: absolute;
            top: -1rem;
            left: 1rem;
            font-family: Georgia, serif;
        }

        .highlight-box {
            background: var(--gradient);
            color: var(--white);
            padding: 2rem;
            border-radius: 15px;
            margin: 2.5rem 0;
            box-shadow: 0 10px 25px rgba(156, 39, 176, 0.2);
        }

        .highlight-box h3 {
            color: var(--white);
            margin-bottom: 1rem;
        }

        .tips-list {
            list-style: none;
            padding: 0;
            margin: 2rem 0;
        }

        .tips-list li {
            padding: 1rem 0 1rem 3rem;
            position: relative;
            border-bottom: 1px solid #f0f0f0;
        }

        .tips-list li:last-child {
            border-bottom: none;
        }

        .tips-list li::before {
            content: '\f058';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            left: 0;
            top: 1rem;
            color: var(--pink);
            font-size: 1.5rem;
        }

        .author-card {
            background: var(--light-bg);
            border-radius: 15px;
            padding: 2rem;
            margin: 3rem 0;
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .author-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.5rem;
            flex-shrink: 0;
        }

        .author-info h3 {
            margin-bottom: 0.5rem;
            color: var(--purple);
        }

        .author-info p {
            color: var(--text);
            margin-bottom: 1rem;
        }

        .social-links {
            display: flex;
            gap: 1rem;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: var(--white);
            border-radius: 50%;
            color: var(--purple);
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(156, 39, 176, 0.1);
        }

        .social-links a:hover {
            background: var(--gradient);
            color: var(--white);
            transform: translateY(-3px);
        }

        .related-posts {
            background: var(--light-bg);
            padding: 4rem 0;
        }

        .section-title {
            font-size: 2.5rem;
            margin-bottom: 3rem;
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

        .blog-card-content {
            padding: 1.5rem;
        }

        .blog-date {
            font-size: 0.9rem;
            color: var(--pink);
            margin-bottom: 0.5rem;
        }

        .blog-card-title {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: var(--purple);
        }

        .blog-excerpt {
            color: var(--text);
            margin-bottom: 1.5rem;
        }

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

        @media (max-width: 768px) {
            .blog-title {
                font-size: 2.5rem;
            }
            
            .blog-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .author-card {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav id="mainNav" class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                <span>Reingeniería Femenina</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="index.html#inicio">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#about">Nosotras</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#programas">Programas</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#eventos">Eventos</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#blog">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#contacto">Contacto</a></li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-primary-custom btn-sm" href="https://wa.me/525543818496" target="_blank">
                            <i class="fab fa-whatsapp me-2"></i>Únete
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Blog Header -->
    <header class="blog-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 mx-auto text-center">
                    <h1 class="blog-title">Cómo educar a tu hija sin prejuicios de género</h1>
                    <div class="blog-meta justify-content-center">
                        <div class="blog-meta-item">
                            <i class="fas fa-user"></i>
                            <span>Por Dra. Leticia Mota Carrillo</span>
                        </div>
                        <div class="blog-meta-item">
                            <i class="fas fa-calendar"></i>
                            <span>5 Noviembre, 2023</span>
                        </div>
                        <div class="blog-meta-item">
                            <i class="fas fa-clock"></i>
                            <span>8 min de lectura</span>
                        </div>
                        <div class="blog-meta-item">
                            <i class="fas fa-tags"></i>
                            <span>Educación, Género, Familia</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Blog Content -->
    <section class="blog-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <article class="blog-article">
                        <p>En un mundo donde los estereotipos de género aún persisten, educar a nuestras hijas sin prejuicios se ha convertido en un acto revolucionario. Como padres, tenemos la responsabilidad y el privilegio de criar niñas seguras de sí mismas, capaces de perseguir sus sueños sin limitaciones impuestas por su género.</p>
                        
                        <div class="highlight-box">
                            <h3>Reflexión del día</h3>
                            <p>"La igualdad de género no es solo un asunto de mujeres, es un asunto de humanidad que beneficia a todos. Cuando liberamos a nuestras hijas de los estereotipos, les damos la libertad de ser exactamente quienes están destinadas a ser."</p>
                        </div>
                        
                        <h2>¿Por qué es importante la educación sin prejuicios de género?</h2>
                        <p>Los primeros años de vida son fundamentales para el desarrollo de la identidad y la autoestima. Durante esta etapa, las niñas internalizan mensajes sobre lo que significa ser mujer en nuestra sociedad. Si estos mensajes están cargados de limitaciones y estereotipos, pueden afectar negativamente su desarrollo y limitar sus aspiraciones.</p>
                        
                        <p>La educación libre de prejuicios de género no solo beneficia a las niñas individualmente, sino que contribuye a construir una sociedad más justa e igualitaria donde todas las personas puedan desarrollarse plenamente, independientemente de su género.</p>
                        
                        <h2>Estrategias prácticas para una educación igualitaria</h2>
                        
                        <ul class="tips-list">
                            <li>
                                <strong>Ofrece una variedad de juguetes y actividades</strong>
                                <p>Permite que tu hija explore diferentes tipos de juguetes, sin clasificarlos como "para niñas" o "para niños". Los bloques de construcción, los kits de ciencia y los instrumentos musicales pueden ser tan enriquecedores como las muñecas y los juegos de roles.</p>
                            </li>
                            <li>
                                <strong>Cuida tu lenguaje</strong>
                                <p>Evita frases como "las niñas no hacen eso" o "eso no es propio de una señorita". En su lugar, utiliza un lenguaje neutral que fomente la exploración y el desarrollo de intereses diversos.</p>
                            </li>
                            <li>
                                <strong>Presenta modelos a seguir diversos</strong>
                                <p>Expón a tu hija a historias de mujeres en diferentes campos: científicas, ingenieras, artistas, deportistas, líderes políticas. Esto ampliará su visión de lo que puede lograr en la vida.</p>
                            </li>
                            <li>
                                <strong>Fomenta la expresión emocional completa</strong>
                                <p>Permite que tu hija exprese toda la gama de emociones, incluyendo el enojo y la frustración. Evita frases como "las princesas no se enojan" que limitan la expresión emocional saludable.</p>
                            </li>
                            <li>
                                <strong>Enseña habilidades prácticas sin distinción de género</strong>
                                <p>Involucra a tu hija en todas las tareas del hogar, desde cocinar hasta reparaciones básicas. Estas habilidades son valiosas para cualquier persona, independientemente de su género.</p>
                            </li>
                        </ul>
                        
                        <h2>El papel de los medios y la cultura popular</h2>
                        <p>Los medios de comunicación y la cultura popular tienen una influencia significativa en la formación de la identidad de género. Es importante ser conscientes de los mensajes que consumen nuestras hijas y equilibrarlos con contenidos que presenten roles de género diversos y no estereotipados.</p>
                        
                        <blockquote>
                            "Cuando una niña ve limitadas sus opciones desde pequeña, internaliza que ciertos caminos no son para ella. Nuestra labor como padres es asegurarnos de que sepa que no existen carreras, pasatiempos o sueños exclusivos para un género."
                        </blockquote>
                        
                        <p>Habla abiertamente con tu hija sobre los estereotipos que ve en la televisión, el cine o la publicidad. Enséñale a cuestionar estos mensajes y a desarrollar un pensamiento crítico sobre cómo se representan a las mujeres y los hombres en los medios.</p>
                        
                        <h2>Creando un entorno de apoyo en el hogar</h2>
                        <p>El hogar debe ser un espacio seguro donde tu hija se sienta valorada por quien es, no por cómo se ajusta a las expectativas de género. Celebra sus logros académicos, deportivos, artísticos y personales por igual.</p>
                        
                        <p>Fomenta la colaboración entre hermanos sin asignar tareas basadas en el género. Si tienes hijos e hijas, asegúrate de que todos participen en las mismas actividades y tareas domésticas.</p>
                        
                        <div class="highlight-box">
                            <h3>Consejo práctico</h3>
                            <p>Crea una "biblioteca diversa" en casa con libros que presenten personajes femeninos fuertes y diversos, que desafíen los estereotipos de género y muestren a mujeres en roles no tradicionales.</p>
                        </div>
                        
                        <h2>El impacto a largo plazo</h2>
                        <p>Las niñas criadas en entornos libres de prejuicios de género tienden a desarrollar una autoestima más sólida, mayor confianza en sus capacidades y menos probabilidades de limitarse a sí mismas en su desarrollo profesional y personal.</p>
                        
                        <p>Estas niñas se convierten en mujeres que desafían techos de cristal, que negocian salarios equitativos y que contribuyen a crear espacios más inclusivos en sus comunidades y lugares de trabajo.</p>
                        
                        <p>Educar a una hija sin prejuicios de género es un regalo que trasciende generaciones, creando un legado de igualdad y empoderamiento que beneficiará a todas las personas con las que se cruce en su camino.</p>
                    </article>
                    
                    <!-- Author Info -->
                    <div class="author-card">
                        <div class="author-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="author-info">
                            <h3>Dra. Leticia Mota Carrillo</h3>
                            <p>Fundadora de Reingeniería Femenina, especialista en desarrollo personal y empoderamiento femenino con más de 35 años de experiencia. Conferencista internacional y autora de varios libros sobre liderazgo y crecimiento personal.</p>
                            <div class="social-links">
                                <a href="https://www.facebook.com/lety.motacarrillo" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                <a href="https://www.instagram.com/lety.motacarrillo/" target="_blank"><i class="fab fa-instagram"></i></a>
                                <a href="#" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Call to Action -->
                    <div class="text-center mt-5">
                        <h3 class="mb-4">¿Te gustaría aprender más sobre crianza consciente y empoderamiento femenino?</h3>
                        <p class="mb-4">Únete a nuestra comunidad y participa en nuestros talleres y programas diseñados especialmente para mujeres que buscan transformar sus vidas.</p>
                        <a href="index.html#contacto" class="btn btn-primary-custom me-3">
                            <i class="fas fa-calendar me-2"></i>Próximos Eventos
                        </a>
                        <a href="index.html#programas" class="btn btn-secondary-custom">
                            <i class="fas fa-list me-2"></i>Nuestros Programas
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Posts -->
    <section class="related-posts">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">Artículos Relacionados</h2>
                </div>
            </div>
            
            <div class="row mt-4 g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="blog-card">
                        <div class="blog-img">
                            <img src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" alt="Autoestima y Empoderamiento">
                        </div>
                        <div class="blog-card-content">
                            <div class="blog-date">28 Octubre, 2023</div>
                            <h3 class="blog-card-title">5 Estrategias para Fortalecer tu Autoestima</h3>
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
                        <div class="blog-card-content">
                            <div class="blog-date">15 Octubre, 2023</div>
                            <h3 class="blog-card-title">Liderazgo Femenino: Rompiendo Techos de Cristal</h3>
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
                        <div class="blog-card-content">
                            <div class="blog-date">2 Octubre, 2023</div>
                            <h3 class="blog-card-title">Cómo Lograr un Verdadero Balance entre Vida y Trabajo</h3>
                            <p class="blog-excerpt">Estrategias prácticas para equilibrar tus responsabilidades profesionales y personales sin sacrificar tu bienestar.</p>
                            <a href="#" class="btn btn-primary-custom btn-sm">Leer Más</a>
                        </div>
                    </div>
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
                            <li><a href="index.html#inicio">Inicio</a></li>
                            <li><a href="index.html#about">Nosotras</a></li>
                            <li><a href="index.html#programas">Programas</a></li>
                            <li><a href="index.html#eventos">Eventos</a></li>
                            <li><a href="index.html#blog">Blog</a></li>
                            <li><a href="index.html#contacto">Contacto</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <div class="footer-links">
                        <h5>Programas</h5>
                        <ul>
                            <li><a href="index.html#programas">Liderazgo Femenino</a></li>
                            <li><a href="index.html#programas">Empoderamiento Personal</a></li>
                            <li><a href="index.html#programas">Balance Vida-Trabajo</a></li>
                            <li><a href="index.html#programas">Inteligencia Emocional</a></li>
                            <li><a href="index.html#programas">Comunicación Asertiva</a></li>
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
    </script>
</body>
</html>