<?php
// expertise.php
// Página de Detalle: Misión, Visión y Cursos
// Estilo: Sepia/Beige Luxury
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formación & Expertise | Mentefacturing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,400&family=Montserrat:wght@200;300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-dark: #0f0c0b;
            --gold-primary: #d4af37;
            --text-bone: #e3dcd2;
            --text-sepia: #c4b5a5;
        }
        body { background-color: var(--bg-dark); color: var(--text-bone); font-family: 'Montserrat', sans-serif; font-weight: 300; }
        .serif { font-family: 'Cormorant Garamond', serif; }
        .cinzel { font-family: 'Cinzel', serif; }
        
        .noise-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: url('https://grainy-gradients.vercel.app/noise.svg');
            opacity: 0.05; pointer-events: none; z-index: -1;
        }

        .header-simple { padding: 3rem 0; border-bottom: 1px solid rgba(212, 175, 55, 0.2); }
        .back-link { color: var(--text-sepia); text-decoration: none; text-transform: uppercase; letter-spacing: 2px; font-size: 0.8rem; transition: 0.3s; }
        .back-link:hover { color: var(--gold-primary); letter-spacing: 3px; }
        
        .mv-card {
            padding: 3rem; background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);
            transition: 0.4s; height: 100%; position: relative; overflow: hidden;
        }
        .mv-card:hover { border-color: var(--gold-primary); transform: translateY(-5px); }
        .mv-card::before {
            content: ''; position: absolute; top: 0; left: 0; width: 2px; height: 100%;
            background: var(--gold-primary); transform: scaleY(0); transition: 0.4s;
        }
        .mv-card:hover::before { transform: scaleY(1); }
        
        .training-item {
            padding: 2rem; border-left: 1px solid rgba(255,255,255,0.1); margin-bottom: 2rem; transition: 0.3s;
        }
        .training-item:hover { border-left: 3px solid var(--gold-primary); background: linear-gradient(90deg, rgba(212, 175, 55, 0.05), transparent); }
        
    </style>
</head>
<body>
    <div class="noise-overlay"></div>
    
    <div class="container header-simple">
        <div class="row align-items-center">
            <div class="col-6">
                <a href="mentefacturing.php" class="back-link"><i class="fas fa-arrow-left me-2"></i> Volver</a>
            </div>
            <div class="col-6 text-end">
                <span class="cinzel" style="color: var(--gold-primary); font-size: 1.2rem;">MENTEFACTURING.</span>
            </div>
        </div>
    </div>

    <section class="py-5">
        <div class="container py-5">
            <div class="row mb-5 text-center">
                <div class="col-lg-8 mx-auto">
                    <span class="text-uppercase" style="letter-spacing: 4px; color: var(--gold-primary); font-size: 0.8rem;">ADN Corporativo</span>
                    <h1 class="display-3 serif mt-3 mb-5">Nuestra Esencia</h1>
                </div>
            </div>

            <div class="row g-5 mb-5">
                <div class="col-md-6">
                    <div class="mv-card">
                        <i class="fas fa-star fa-2x mb-4" style="color: var(--gold-primary);"></i>
                        <h2 class="serif mb-3">Misión</h2>
                        <p class="text-sepia lead" style="font-size: 1.1rem; color: var(--text-sepia);">
                            Producir capital inteligente a través de una consultoría integral. Nos dedicamos a transformar la gestión contable, fiscal y administrativa en herramientas de crecimiento, garantizando seguridad jurídica bajo la dirección experta de la Dra. Leticia Mota.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mv-card">
                        <i class="fas fa-eye fa-2x mb-4" style="color: var(--gold-primary);"></i>
                        <h2 class="serif mb-3">Visión</h2>
                        <p class="text-sepia lead" style="font-size: 1.1rem; color: var(--text-sepia);">
                            Ser la firma consultora de referencia nacional por nuestra capacidad de integrar soluciones legales y fiscales con el desarrollo del capital humano, estableciendo el estándar de excelencia en la alta dirección.
                        </p>
                    </div>
                </div>
            </div>

            <div class="row mt-5 pt-5">
                <div class="col-12 mb-4 border-bottom border-secondary pb-3">
                    <h2 class="display-4 serif">Catálogo de Formación</h2>
                </div>
                <div class="col-lg-8">
                    <div class="training-item">
                        <h3 class="serif" style="color: var(--text-bone);">Talleres Empresariales</h3>
                        <p style="color: var(--text-sepia);">Capacitación práctica in-company para equipos administrativos y contables.</p>
                    </div>
                    <div class="training-item">
                        <h3 class="serif" style="color: var(--text-bone);">Conferencias Magistrales</h3>
                        <p style="color: var(--text-sepia);">Ponencias de alto impacto sobre liderazgo femenino, reformas fiscales y reingeniería.</p>
                    </div>
                    <div class="training-item">
                        <h3 class="serif" style="color: var(--text-bone);">Cursos de Actualización</h3>
                        <p style="color: var(--text-sepia);">Seminarios constantes para mantenerse al día con las regulaciones vigentes.</p>
                    </div>
                </div>
                <div class="col-lg-4 d-flex align-items-center justify-content-center border border-secondary p-4">
                    <div class="text-center">
                        <p class="serif fs-4 fst-italic" style="color: var(--gold-primary);">"El conocimiento es el activo más valioso."</p>
                        <a href="mentefacturing.php#contacto" class="btn btn-outline-light mt-3 rounded-0 px-4 text-uppercase" style="font-size: 0.8rem;">Cotizar Curso</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>