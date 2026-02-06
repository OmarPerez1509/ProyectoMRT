<?php
// lety.php - VERSIÓN FINAL: 100% FULL SCREEN & SEPARATED ASSETS

$data = [
    'nombre' => 'Dra. Leticia Mota Carrillo',
    'tagline' => 'Líder en Desarrollo Humano y Consultoría Organizacional',
    'stats' => [
        ['num' => 35, 'label' => 'AÑOS DE EXPERIENCIA', 'prefix' => '+'],
        ['num' => 66, 'label' => 'TEMAS DOMINADOS', 'prefix' => '+'],
        ['num' => 3, 'label' => 'EMPRESAS FUNDADAS', 'prefix' => '']
    ]
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dra. Leticia Mota Carrillo - Perfil Profesional</title>
    
    <!-- Fuentes Premium -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <!-- Iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Librería de Animaciones -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- TU CSS PERSONALIZADO -->
    <link rel="stylesheet" href="Css/lety.css">
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="brand-name">Dra. Leticia</div>
        </div>
        <nav class="nav-links">
            <a href="#" class="nav-item active">
                <span>01</span> Inicio
            </a>
            <a href="trayectoria.php" class="nav-item">
                <span>02</span> Trayectoria
            </a>
            <a href="logros.php" class="nav-item">
                <span>03</span> Logros
            </a>
            <a href="biografia.php" class="nav-item">
                <span>04</span> Biografía
            </a>
            <a href="temas.php" class="nav-item">
                <span>05</span> Temas
            </a>
            <a href="galeria.php" class="nav-item">
                <span>06</span> Galería
            </a>
            <a href="contacto.php" class="nav-item">
                <span>07</span> Contacto
            </a>
        </nav>
    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main-wrapper">
        
        <!-- Botón Volver -->
        <a href="index.php" class="back-home">
            <div class="icon-circle">
                <i class="fas fa-home"></i>
            </div>
            <span class="back-text">Volver al Inicio</span>
        </a>

        <div class="hero-section">
            
            <!-- Columna de Texto -->
            <div class="content-col">
                <div class="badge-premio animate-in">
                    <i class="fas fa-trophy"></i> Premio Nacional 2023
                </div>

                <h1 class="animate-in delay-1">
                    <span class="gradient-text">Dra. Leticia</span><br>
                    <span class="gradient-text">Mota Carrillo</span>
                </h1>

                <p class="subtitle animate-in delay-2">
                    <?= $data['tagline'] ?>
                </p>

                <p class="details animate-in delay-2">
                    Fundadora de Mentefacturing • Reingeniería Femenina • Tu Voz Es Mi Voz
                </p>

                <div class="btn-group animate-in delay-3">
                    <a href="contacto.php" class="btn btn-gold">Contactar Ahora</a>
                    <a href="reingenieria.php" class="btn btn-outline">Ver Reingeniería</a>
                </div>

                <div class="stats animate-in delay-4">
                    <?php foreach($data['stats'] as $stat): ?>
                    <div class="stat-box">
                        <h3><?= $stat['num'] . $stat['prefix'] ?></h3>
                        <p><?= $stat['label'] ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Columna de Imagen -->
            <div class="image-container animate-in delay-2">
                <img src="img/letygood.jpg" alt="Dra. Leticia Mota" class="profile-pic">
            </div>

        </div>

        <footer>
            &copy; 2026 Derechos Reservados
        </footer>

    </main>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="Js/lety.js"></script>

</body>
</html>