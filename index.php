<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Fundaciones</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Oswald:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="CSS/Style.css"> 
  </head>
  <body>
    
    <div class="indicador"></div>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top px-4">
      <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#">
          <div class="svg-container"></div>
          <span class="ms-1">Fundaciones</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
            <img src="img/LetyGood.jpg" alt="Logo" class="logo-nav" style="border-radius: 50%; width: 40px; height: 40px; object-fit: cover;">
            <li class="nav-item"><a class="nav-link" href="Lety.php">Dra. Leticia Mota Carrillo.</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <div id="contenedor"></div>

    <div class="detalles" id="detalles-par">
      <div class="caja-lugar"><div class="texto">Empresa</div></div>
      <div class="caja-titulo-1"><div class="titulo-1">TÍTULO</div></div>
      <div class="caja-titulo-2"><div class="titulo-2">SUBTÍTULO</div></div>
      <div class="descripcion">Descripción corta de la empresa. Aquí va un texto breve y profesional que presente el servicio.</div>
      
    </div>

    <div class="detalles" id="detalles-impar">
      <div class="caja-lugar"><div class="texto">Empresa</div></div>
      <div class="caja-titulo-1"><div class="titulo-1">TÍTULO</div></div>
      <div class="caja-titulo-2"><div class="titulo-2">SUBTÍTULO</div></div>
      <div class="descripcion">Descripción corta de la empresa. Aquí va un texto breve y profesional que presente el servicio.</div>
      <div class="accion"></div>
    </div>

    <div class="paginador" id="paginador">
      
      <button class="ver-mas" id="BtnEntrar" title="Entrar">Entrar</button>

      <div class="flechita flecha-izquierda" id="BtnAnterior" title="Anterior">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
      </div>

      <div class="flechita flecha-derecha" id="BtnSiguiente" title="Siguiente">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
      </div>

      <div class="progreso-sub-contenedor">
        <div class="progreso-sub-fondo">
          <div class="progreso-sub-delante"></div>
        </div>
      </div>

      <div class="numeros-deslizante" id="numeros-deslizante"></div>
    </div>

    <div class="cobertura"></div>

    <!-- Scripts -->
    <script src="https://unpkg.com/gsap@3/dist/gsap.min.js"></script>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="JS/script.js"></script>
  </body>
</html>
