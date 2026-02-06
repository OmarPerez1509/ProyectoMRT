<?php
// header.php
// Configuración Global y Navbar
$company = [
    'name' => 'MENTEFACTURING',
    'slogan' => 'Produciendo Capital Inteligente',
    'phone' => '55 4381 8496',
    'whatsapp_clean' => '525543818496',
    'email' => 'letymota2003@yahoo.com.mx',
    'facebook' => 'https://www.facebook.com/MentefacturingCentroDeEvaluacion',
    'instagram' => 'https://www.instagram.com/lety.motacarrillo/'
];

// Detectar página activa para marcarla en el menú
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mentefacturing | High-End Consultancy</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,400&family=Montserrat:wght@200;300;400;500;600&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>

    <style>
        :root {
            --void-black: #050505;
            --deep-burgundy: #1a0508; /* Un poco más oscuro para elegancia */
            --champagne-gold: #d4af37;
            --ivory: #fcfbf9;
            --text-grey: #a0a0a0;
        }

        /* RESET & BASE */
        * { cursor: none; } /* Ocultamos cursor nativo para usar el de lujo */
        
        body {
            background-color: var(--void-black);
            color: var(--ivory);
            font-family: 'Montserrat', sans-serif;
            font-weight: 300;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, .serif { font-family: 'Cormorant Garamond', serif; }
        .text-gold { color: var(--champagne-gold) !important; }
        .letter-spacing-2 { letter-spacing: 2px; }

        /* NAVBAR HIGH END */
        .navbar {
            padding: 1.5rem 5%;
            transition: all 0.5s ease;
            background: rgba(5, 5, 5, 0.8); /* Fondo semitransparente siempre */
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.1);
        }
        
        .navbar-brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: #fff !important;
            letter-spacing: 2px;
        }

        .nav-link {
            color: rgba(255,255,255,0.7) !important;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-left: 1.5rem;
            position: relative;
            transition: 0.3s;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--champagne-gold) !important;
        }

        .nav-link::after {
            content: ''; position: absolute; bottom: -5px; left: 0;
            width: 0%; height: 1px; background: var(--champagne-gold);
            transition: width 0.4s ease;
        }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }

        /* CURSOR DE LUJO */
        .cursor-dot, .cursor-outline {
            position: fixed; top: 0; left: 0;
            transform: translate(-50%, -50%); border-radius: 50%;
            z-index: 9999; pointer-events: none;
        }
        .cursor-dot { width: 8px; height: 8px; background-color: var(--champagne-gold); }
        .cursor-outline { width: 40px; height: 40px; border: 1px solid rgba(212, 175, 55, 0.5); transition: 0.15s; }

        /* PRELOADER */
        #preloader {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: var(--void-black); z-index: 10000;
            display: flex; justify-content: center; align-items: center;
        }
        .loader-text {
            font-family: 'Cormorant Garamond', serif; font-size: 3rem;
            color: var(--champagne-gold); letter-spacing: 5px;
            clip-path: inset(0 100% 0 0);
            animation: textReveal 1.5s ease-out forwards;
        }
        @keyframes textReveal { to { clip-path: inset(0 0 0 0); } }

        /* CLASES DE UTILIDAD PARA GSAP */
        .reveal { opacity: 0; transform: translateY(30px); }
    </style>
</head>
<body>
    <div class="cursor-dot"></div>
    <div class="cursor-outline"></div>

    <div id="preloader"><div class="loader-text">MENTEFACTURING</div></div>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="mentefacturing.php">
                M | F <span style="color:var(--champagne-gold)">.</span>
            </a>
            
            <button class="navbar-toggler bg-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'mentefacturing.php') ? 'active' : ''; ?>" href="mentefacturing.php">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'filosofia.php') ? 'active' : ''; ?>" href="filosofia.php">Filosofía</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'expertise.php') ? 'active' : ''; ?>" href="expertise.php">Expertise</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'academia.php') ? 'active' : ''; ?>" href="academia.php">Academia</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'contacto.php') ? 'active' : ''; ?>" href="contacto.php">Contacto</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>