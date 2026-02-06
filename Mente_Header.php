<?php require_once('Mente_Config.php'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $brand['name']; ?> | Capital Inteligente</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,400&family=Montserrat:wght@200;300;400;500&family=Cinzel:wght@400;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>

    <style>
        :root {
            /* PALETA CORPORATE HIGH-END */
            --void: #050505;           /* Negro Profundo */
            --sepia-dark: #1f1b16;     /* Sepia Oscuro */
            --gold: #d4af37;           /* Oro Champagne */
            --beige: #e6e1d3;          /* Beige Institucional */
            --beige-dim: #b0aa99;      /* Beige Apagado */
            --glass: rgba(230, 225, 211, 0.03);
            --transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        * { cursor: none !important; margin: 0; padding: 0; box-sizing: border-box; }
        body { background-color: var(--void); color: var(--beige); font-family: 'Montserrat', sans-serif; overflow-x: hidden; }
        h1, h2, h3, .serif { font-family: 'Cormorant Garamond', serif; }
        .cinzel { font-family: 'Cinzel', serif; letter-spacing: 3px; }

        /* CURSOR DE LUJO */
        .cursor-dot { position: fixed; top: 0; left: 0; width: 8px; height: 8px; background: var(--gold); border-radius: 50%; z-index: 9999; pointer-events: none; }
        .cursor-outline { position: fixed; top: 0; left: 0; width: 45px; height: 45px; border: 1px solid rgba(212,175,55,0.4); border-radius: 50%; z-index: 9998; pointer-events: none; transition: 0.15s ease-out; }

        /* NAV BAR */
        .navbar { padding: 2rem 5%; transition: var(--transition); border-bottom: 1px solid rgba(212,175,55,0.05); background: rgba(5,5,5,0.8); backdrop-filter: blur(10px); }
        .navbar-brand { font-family: 'Cinzel'; font-size: 1.6rem; color: var(--beige) !important; font-weight: 700; }
        .nav-link { color: var(--beige-dim) !important; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 2px; margin-left: 2rem; position: relative; transition: 0.3s; }
        .nav-link::after { content: ''; position: absolute; bottom: -5px; left: 0; width: 0; height: 1px; background: var(--gold); transition: 0.3s; }
        .nav-link:hover { color: var(--gold) !important; }
        .nav-link:hover::after { width: 100%; }
        .nav-active { color: var(--gold) !important; }

        /* CLASES UTILITARIAS */
        .page-header { padding-top: 180px; padding-bottom: 80px; text-align: center; }
        .section-padding { padding: 8rem 0; }
        .btn-gold { border: 1px solid var(--gold); color: var(--gold); padding: 18px 50px; text-decoration: none; text-transform: uppercase; letter-spacing: 3px; font-size: 0.8rem; transition: 0.4s; display: inline-block; position: relative; overflow: hidden; background: transparent; }
        .btn-gold:hover { background: var(--gold); color: var(--void); box-shadow: 0 0 40px rgba(212,175,55,0.3); }
        .reveal { opacity: 0; transform: translateY(40px); }
        
        /* PRELOADER */
        #preloader { position: fixed; inset: 0; background: var(--void); z-index: 10000; display: flex; align-items: center; justify-content: center; }
        .loader-text { font-family: 'Cinzel'; color: var(--gold); letter-spacing: 12px; font-size: 1.5rem; clip-path: inset(0 100% 0 0); animation: loadText 1.5s forwards; }
        @keyframes loadText { to { clip-path: inset(0 0 0 0); } }
    </style>
</head>
<body>
    <div class="cursor-dot"></div>
    <div class="cursor-outline"></div>
    <div id="preloader"><div class="loader-text">MENTEFACTURING</div></div>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid px-lg-5">
            <a class="navbar-brand" href="index.php">MENTEFACTURING<span style="color:var(--gold)">.</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><i class="fas fa-bars text-white"></i></button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <?php 
                    $activePage = basename($_SERVER['PHP_SELF']);
                    foreach($navItems as $name => $url): 
                        $class = ($activePage == $url) ? 'nav-active' : '';
                    ?>
                        <li class="nav-item"><a class="nav-link <?php echo $class; ?>" href="<?php echo $url; ?>"><?php echo $name; ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </nav>