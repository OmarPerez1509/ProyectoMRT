<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trayectoria | Dra. Leticia Mota</title>
    
    <!-- Fuentes Premium -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Iconos FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
     <link rel="stylesheet" href="css/bootstrap.min.css">
     <link rel="stylesheet" href="CSS/Trayectoria.css">
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand-block">
            <span class="brand-logo">DRA. LETICIA</span>
        </div>
        
 <nav class="nav-menu">
    <!-- 01 INICIO -->
    <a href="lety.php" class="nav-link">
        <span class="nav-num">01</span> Inicio
    </a>

    <!-- 02 TRAYECTORIA (Activo aquí) -->
    <a href="trayectoria.php" class="nav-link active">
        <span class="nav-num">02</span> Trayectoria
    </a>

    <!-- 03 LOGROS (Aquí estaba el error, ya está corregido a logros.php) -->
    <a href="logros.php" class="nav-link">
        <span class="nav-num">03</span> Logros
    </a>

    <!-- 04 BIOGRAFÍA -->
    <a href="biografia.php" class="nav-link">
        <span class="nav-num">04</span> Biografía
    </a>

    <!-- 05 TEMAS -->
    <a href="temas.php" class="nav-link">
        <span class="nav-num">05</span> Temas
    </a>

    <!-- 06 GALERÍA -->
    <a href="galeria.php" class="nav-link">
        <span class="nav-num">06</span> Galería
    </a>

    <!-- 07 CONTACTO -->
    <a href="contacto.php" class="nav-link">
        <span class="nav-num">07</span> Contacto
    </a>
</nav>
    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main-content">
        
        <!-- Botón Home -->
        <a href="index.php" class="home-btn" title="Volver al Inicio">
            <i class="fas fa-home"></i>
        </a>

        <!-- Título -->
        <h1 class="section-title">Mi Camino Profesional</h1>

        <!-- Línea de Tiempo -->
        <div class="timeline-container">
            <div class="timeline-line"></div>

            <!-- Item 1989 -->
            <div class="timeline-item d-1">
                <div class="timeline-dot"></div>
                <div class="timeline-year">1989</div>
                <div class="timeline-content">
                    <h3 class="timeline-title">Inicios en la Consultoría</h3>
                    <p class="timeline-desc">
                        Comienzo de mi carrera profesional ofreciendo servicios de consultoría en desarrollo humano y liderazgo, sentando las bases para mi metodología única y visión empresarial.
                    </p>
                </div>
            </div>

            <!-- Item 2005 -->
            <div class="timeline-item d-2">
                <div class="timeline-dot"></div>
                <div class="timeline-year">2005</div>
                <div class="timeline-content">
                    <h3 class="timeline-title">Expansión Académica</h3>
                    <p class="timeline-desc">
                        Diseño e implementación de programas de formación directiva para mandos medios y altos, consolidando mi presencia en el sector educativo y empresarial a nivel regional.
                    </p>
                </div>
            </div>

            <!-- Item 2015 -->
            <div class="timeline-item d-3">
                <div class="timeline-dot"></div>
                <div class="timeline-year">2015</div>
                <div class="timeline-content">
                    <h3 class="timeline-title">Fundación de Empresas</h3>
                    <p class="timeline-desc">
                        Nace <strong>Mentefacturing</strong> y <strong>Reingeniería Femenina</strong>, enfocando esfuerzos en la certificación de competencias laborales y el apoyo para la mujer.
                    </p>
                </div>
            </div>

            <!-- Item 2023 -->
            <div class="timeline-item d-4">
                <div class="timeline-dot"></div>
                <div class="timeline-year">2023</div>
                <div class="timeline-content">
                    <h3 class="timeline-title">Premio Nacional</h3>
                    <p class="timeline-desc">
                        Reconocimiento a nivel nacional por el impacto social y empresarial de mis programas, consolidando más de 35 años de experiencia transformando organizaciones.
                    </p>
                </div>
            </div>

        </div>
    </main>

</body>
</html>