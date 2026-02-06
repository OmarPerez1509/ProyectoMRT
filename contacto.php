<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto | Dra. Leticia Mota</title>
    
    <!-- Fuentes Premium -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Iconos FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="css/bootstrap.min.css">
        <link rel="stylesheet" href="css/contacto.css">
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand-block">
            <span class="brand-logo">DRA. LETICIA</span>
        </div>
        <nav class="nav-menu">
            <a href="lety.php" class="nav-link"><span class="nav-num">01</span> Inicio</a>
            <a href="trayectoria.php" class="nav-link"><span class="nav-num">02</span> Trayectoria</a>
            <a href="logros.php" class="nav-link"><span class="nav-num">03</span> Logros</a>
            <a href="biografia.php" class="nav-link"><span class="nav-num">04</span> Biografía</a>
            <a href="temas.php" class="nav-link"><span class="nav-num">05</span> Temas</a>
            <a href="galeria.php" class="nav-link"><span class="nav-num">06</span> Galería</a>
            <a href="contacto.php" class="nav-link active"><span class="nav-num">07</span> Contacto</a>
        </nav>
    </aside>

    <!-- CONTENIDO -->
    <main class="main-content">
        
        <a href="index.php" class="home-btn" title="Volver al Inicio"><i class="fas fa-home"></i></a>

        <div class="contact-grid">
            
            <!-- Columna Izquierda: Información y Botones -->
            <div class="contact-info">
                <span class="contact-subtitle">Agenda Abierta</span>
                <h1 class="contact-title">Transformemos tu <span style="color:white;">Organización</span></h1>
                <p class="contact-text">
                    Estoy lista para colaborar contigo y llevar a tu equipo al siguiente nivel. 
                    Elige tu medio de contacto preferido para una respuesta prioritaria.
                </p>

                <div class="contact-options">
                    <!-- Botón WhatsApp (Mensaje Pre-escrito) -->
                    <a href="https://wa.me/525543818496?text=Hola%20Dra.%20Lety,%20me%20interesa%20más%20información%20sobre%20sus%20consultorías." target="_blank" class="option-card">
                        <div class="option-icon"><i class="fab fa-whatsapp"></i></div>
                        <div class="option-content">
                            <h5>WhatsApp Directo</h5>
                            <p>Respuesta inmediata para consultorías.</p>
                        </div>
                    </a>

                    <!-- Botón Email -->
                    <a href="mailto:Letymota2003@yahoo.com.mx" class="option-card">
                        <div class="option-icon"><i class="fas fa-envelope-open-text"></i></div>
                        <div class="option-content">
                            <h5>Correo Electrónico</h5>
                            <p>Letymota2003@yahoo.com.mx</p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Columna Derecha: Elemento "Lindo y Destacable" (Simulación de Chat) -->
            <div class="visual-element">
                <div class="chat-card">
                    <div class="chat-header">
                        <div class="avatar">
                            <div class="status-dot"></div>
                        </div>
                        <div class="chat-info">
                            <h4>Dra. Leticia Mota</h4>
                            <span>En línea ahora</span>
                        </div>
                    </div>
                    
                    <div class="chat-body">
                        <!-- Indicador escribiendo -->
                        <div class="typing-indicator">
                            Escribiendo <div class="dot"></div><div class="dot"></div><div class="dot"></div>
                        </div>

                        <!-- Mensaje Automático -->
                        <div class="message msg-1">
                            ¡Hola! Gracias por tu interés. ¿En qué puedo ayudarte hoy para potenciar tu liderazgo?
                        </div>
                        
                        <!-- Simulación de respuesta del usuario (Visual) -->
                        <div class="message msg-2">
                            Hola Dra., quiero agendar una cita.
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

</body>
</html>