<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logros | Dra. Leticia Mota</title>
    
    <!-- Fuentes Premium -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Iconos FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
     <link rel="stylesheet" href="css/bootstrap.min.css">
     <link rel="stylesheet" href="CSS/Logros.css">

</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand-block">
            <span class="brand-logo">DRA. LETICIA</span>
        </div>
        
        <nav class="nav-menu">
            <a href="lety.php" class="nav-link">
                <span class="nav-num">01</span> Inicio
            </a>
            <a href="trayectoria.php" class="nav-link">
                <span class="nav-num">02</span> Trayectoria
            </a>
            <!-- ACTIVO: Logros -->
            <a href="logros.php" class="nav-link active">
                <span class="nav-num">03</span> Logros
            </a>
            <a href="biografia.php" class="nav-link">
                <span class="nav-num">04</span> Biografía
            </a>
            <a href="temas.php" class="nav-link">
                <span class="nav-num">05</span> Temas
            </a>
            <a href="#" class="nav-link">
                <span class="nav-num">06</span> Galería
            </a>
            <a href="#" class="nav-link">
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
        <h1 class="section-title">Logros y Certificaciones</h1>

        <!-- Grid de Tarjetas -->
        <div class="achievements-grid">
            
            <!-- Tarjeta 1 -->
            <div class="achievement-card d-1">
                <div class="card-icon">
                    <i class="fas fa-medal"></i>
                </div>
                <h3 class="card-title">Premio Nacional</h3>
                <p class="card-desc">
                    Galardón otorgado en 2023 por la excelencia en consultoría y desarrollo organizacional, reconociendo el impacto positivo en empresas a nivel país.
                </p>
            </div>

            <!-- Tarjeta 2 -->
            <div class="achievement-card d-2">
                <div class="card-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <h3 class="card-title">Certificación CONOCER</h3>
                <p class="card-desc">
                    Evaluadora experta acreditada en competencias laborales, garantizando estándares de calidad y profesionalismo en cada proceso de formación.
                </p>
            </div>

            <!-- Tarjeta 3 -->
            <div class="achievement-card d-3">
                <div class="card-icon">
                    <i class="fas fa-microphone-alt"></i>
                </div>
                <h3 class="card-title">Speaker Internacional</h3>
                <p class="card-desc">
                    Conferencista destacada en foros de empoderamiento y liderazgo femenino en Latinoamérica, inspirando a nuevas generaciones de líderes.
                </p>
            </div>

            <!-- Puedes agregar más tarjetas aquí copiando el bloque div class="achievement-card" -->

        </div>
    </main>

</body>
</html>