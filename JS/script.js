const datos = [
  {
    place: 'Mentefacturing',
    title: 'MENTEFACTURING',
    title2: '',
    description: 'Produciendo Capital Inteligente, S.C.',
    image: 'img/Mentefacturing.png',
    url: 'mentefacturing.php'                
  },
  {
    place: 'Programa Radifónico',
    title: 'Tu Voz',
    title2: 'Es Mi Voz',
    description: 'UNIBEAT RADIO 105.5 FM',
    image: 'img/locutores3.png',
    url: 'locutores.php'                   
  },
  {
    place: 'Asociación Civil',
    title: 'REINGENIERÍA',
    title2: 'FEMENINA',
    description: 'Apoyo integral para la mujer enfocado en la recuperacion y epoderamiento. Servicios gratuitos',
    image: 'img/ReingenieriaF.png',
    url: 'reingenieriafinicio.php'                 
  }
];

const _ = (id) => document.getElementById(id);

/* Genera markup para tarjetas */
const tarjetasHTML = datos.map((i, index) => `<div class="tarjeta" id="tarjeta${index}" style="background-image:url(${i.image})"  ></div>`).join('');
const contenidosHTML = datos.map((i, index) => `<div class="contenido-tarjeta" id="tarjeta-contenido-${index}">
  <div class="inicio-contenido"></div>
  <div class="contenido-lugar">${i.place}</div>
  <div class="contenido-titulo-1">${i.title}</div>
  <div class="contenido-titulo-2">${i.title2}</div>
</div>`).join('');
const numerosHTML = datos.map((_, index) => `<div class="item" id="numero-tarjeta-${index}" >${index+1}</div>`).join('');

_('contenedor').innerHTML = tarjetasHTML + contenidosHTML;
_('numeros-deslizante').innerHTML = numerosHTML;

const setGSAP = gsap.set;
function obtenerTarjeta(index) { return `#tarjeta${index}`; }
function obtenerContenidoTarjeta(index) { return `#tarjeta-contenido-${index}`; }
function obtenerNumeroTarjeta(index) { return `#numero-tarjeta-${index}`; }
function animar(target, duracion, props) {
  return new Promise((resolve) => {
    gsap.to(target, { ...props, duration: duracion, onComplete: resolve });
  });
}

let orden = [0,1,2]; 
let detallesPar = true;
let offsetTop = 200;
let offsetRightOffset = 350;
let anchoTarjeta = 200;
let altoTarjeta = 300;
let gap = 20;
let tamanoNumero = 50;
const ease = "sine.inOut";

let isAnimating = false; 
let autoAvanceMs = 10000; 
let temporizadorAuto = null;

function init() {
  const [activo, ...rest] = orden;
  const detallesActivo = detallesPar ? "#detalles-par" : "#detalles-impar";
  const detallesInactivo = detallesPar ? "#detalles-impar" : "#detalles-par";
  const { innerHeight: altoVentana, innerWidth: anchoVentana } = window;

  offsetTop = Math.max(140, altoVentana - 420);
  const posicionDerecha = Math.max(180, anchoVentana - offsetRightOffset);

  setGSAP("#paginador", { opacity: 0, y: 40, zIndex: 80 });
  setGSAP("nav", { y: -200, opacity: 0 });

  setGSAP(obtenerTarjeta(activo), { x: 0, y: 0, width: window.innerWidth, height: window.innerHeight });
  setGSAP(obtenerContenidoTarjeta(activo), { x: 0, y: 0, opacity: 0 });

  setGSAP(detallesActivo, { opacity: 0, zIndex: 22, x: -200 });
  setGSAP(detallesInactivo, { opacity: 0, zIndex: 12 });
  setGSAP(`${detallesInactivo} .texto`, { y: 100 });
  setGSAP(`${detallesInactivo} .titulo-1`, { y: 100 });
  setGSAP(`${detallesInactivo} .titulo-2`, { y: 100 });
  setGSAP(`${detallesInactivo} .descripcion`, { y: 50 });
  setGSAP(`${detallesInactivo} .accion`, { y: 60 });

  setGSAP(".progreso-sub-delante", { width: (100 / orden.length) * (activo + 1) + '%' });

  rest.forEach((i, index) => {
    const xStart = posicionDerecha + 120 + index * (anchoTarjeta + gap);
    setGSAP(obtenerTarjeta(i), { x: xStart, y: offsetTop, width: anchoTarjeta, height: altoTarjeta, zIndex: 30, borderRadius: 10 });
    setGSAP(obtenerContenidoTarjeta(i), { x: xStart, zIndex: 40, y: offsetTop + altoTarjeta - 100 });
    setGSAP(obtenerNumeroTarjeta(i), { x: (index + 1) * tamanoNumero });
  });

  setGSAP(".indicador", { x: -window.innerWidth });

  const width = window.innerWidth;
  gsap.to(".cobertura", {
    x: width + 400,
    delay: 0.5,
    ease,
    onComplete: () => {
      iniciarAutoAvance();
      setTimeout(() => {
        rest.forEach((i, index) => {
          const xTarget = posicionDerecha + index * (anchoTarjeta + gap);
  
          gsap.to(obtenerTarjeta(i), { x: xTarget, zIndex: 30, delay: 0.6 + 0.05 * index, ease });
          gsap.to(obtenerContenidoTarjeta(i), { x: xTarget, zIndex: 40, delay: 0.6 + 0.05 * index, ease });
        });
        gsap.to("#paginador", { y: 0, opacity: 1, ease, delay: 0.6 });
        gsap.to("nav", { y: 0, opacity: 1, ease, delay: 0.6 });
        gsap.to(detallesActivo, { opacity: 1, x: 0, ease, delay: 0.6 });
      }, 200);
    },
  });

 
  document.querySelector(`${detallesActivo} .caja-lugar .texto`).textContent = datos[orden[0]].place;
  document.querySelector(`${detallesActivo} .titulo-1`).textContent = datos[orden[0]].title;
  document.querySelector(`${detallesActivo} .titulo-2`).textContent = datos[orden[0]].title2;
  document.querySelector(`${detallesActivo} .descripcion`).textContent = datos[orden[0]].description;
}

async function paso(direccion = 'next') {
  if (isAnimating) return;
  isAnimating = true;

  let nuevaOrden;
  if (direccion === 'next') {
    nuevaOrden = [...orden.slice(1), orden[0]];
  } else {
    nuevaOrden = [orden[orden.length - 1], ...orden.slice(0, orden.length - 1)];
  }

  const activo = nuevaOrden[0];
  const rest = nuevaOrden.slice(1);
  const anterior = rest[rest.length - 1];

  detallesPar = !detallesPar;
  const detallesActivosSelector = detallesPar ? "#detalles-par" : "#detalles-impar";
  const detallesInactivosSelector = detallesPar ? "#detalles-impar" : "#detalles-par";

  // mantengo la asignación (el CSS oculta la visualización), por compatibilidad
  document.querySelector(`${detallesActivosSelector} .caja-lugar .texto`).textContent = datos[activo].place;
  document.querySelector(`${detallesActivosSelector} .titulo-1`).textContent = datos[activo].title;
  document.querySelector(`${detallesActivosSelector} .titulo-2`).textContent = datos[activo].title2;
  document.querySelector(`${detallesActivosSelector} .descripcion`).textContent = datos[activo].description;

  gsap.set(detallesActivosSelector, { zIndex: 22 });
  gsap.to(detallesActivosSelector, { opacity: 1, delay: 0.35, ease });
  gsap.to(`${detallesActivosSelector} .texto`, { y: 0, delay: 0.05, duration: 0.6, ease });
  gsap.to(`${detallesActivosSelector} .titulo-1`, { y: 0, delay: 0.08, duration: 0.6, ease });
  gsap.to(`${detallesActivosSelector} .titulo-2`, { y: 0, delay: 0.08, duration: 0.6, ease });
  gsap.to(`${detallesActivosSelector} .descripcion`, { y: 0, delay: 0.18, duration: 0.4, ease });

  gsap.set(detallesInactivosSelector, { zIndex: 12 });

  gsap.set(obtenerTarjeta(anterior), { zIndex: 10 });
  gsap.set(obtenerTarjeta(activo), { zIndex: 20 });
  gsap.to(obtenerTarjeta(anterior), { scale: 1.5, ease });

  gsap.to(obtenerContenidoTarjeta(activo), { y: offsetTop + altoTarjeta - 10, opacity: 0, duration: 0.28, ease });
  gsap.to(obtenerNumeroTarjeta(activo), { x: 0, ease });
  gsap.to(obtenerNumeroTarjeta(anterior), { x: -tamanoNumero, ease });

  gsap.to(".progreso-sub-delante", {
    width: (100 / nuevaOrden.length) * (activo + 1) + '%',
    ease
  });

  gsap.to(obtenerTarjeta(activo), {
    x: 0,
    y: 0,
    ease,
    width: window.innerWidth,
    height: window.innerHeight,
    borderRadius: 0,
    onComplete: () => {
      const xNew = (window.innerWidth - offsetRightOffset) + (rest.length - 1) * (anchoTarjeta + gap);
      gsap.set(obtenerTarjeta(anterior), {
        x: xNew,
        y: offsetTop,
        width: anchoTarjeta,
        height: altoTarjeta,
        zIndex: 30,
        borderRadius: 10,
        scale: 1,
      });

      gsap.set(obtenerContenidoTarjeta(anterior), {
        x: xNew,
        y: offsetTop + altoTarjeta - 100,
        opacity: 1,
        zIndex: 40,
      });
      gsap.set(obtenerNumeroTarjeta(anterior), { x: rest.length * tamanoNumero });

      gsap.set(detallesInactivosSelector, { opacity: 0 });
      gsap.set(`${detallesInactivosSelector} .texto`, { y: 100 });
      gsap.set(`${detallesInactivosSelector} .titulo-1`, { y: 100 });
      gsap.set(`${detallesInactivosSelector} .titulo-2`, { y: 100 });
      gsap.set(`${detallesInactivosSelector} .descripcion`, { y: 50 });

      orden = nuevaOrden.slice();

      isAnimating = false;
    },
  });

  rest.forEach((i, index) => {
    if (i !== anterior) {
      const xNew = (window.innerWidth - offsetRightOffset) + index * (anchoTarjeta + gap);
      gsap.set(obtenerTarjeta(i), { zIndex: 30 });
      gsap.to(obtenerTarjeta(i), {
        x: xNew,
        y: offsetTop,
        width: anchoTarjeta,
        height: altoTarjeta,
        ease,
        delay: 0.1 * (index + 1),
      });

      gsap.to(obtenerContenidoTarjeta(i), {
        x: xNew,
        y: offsetTop + altoTarjeta - 100,
        opacity: 1,
        zIndex: 40,
        ease,
        delay: 0.1 * (index + 1),
      });
      gsap.to(obtenerNumeroTarjeta(i), { x: (index + 1) * tamanoNumero, ease });
    }
  });
}

function iniciarAutoAvance() {
  detenerAutoAvance();
  temporizadorAuto = setInterval(async () => {
    await paso('next');
  }, autoAvanceMs);
}
function reiniciarAutoAvance() {
  iniciarAutoAvance();
}
function detenerAutoAvance() {
  if (temporizadorAuto) {
    clearInterval(temporizadorAuto);
    temporizadorAuto = null;
  }
}

const botonSiguiente = _('BtnSiguiente');
const botonAnterior = _('BtnAnterior');

if (botonSiguiente) {
  botonSiguiente.addEventListener('click', async () => {
    if (isAnimating) return;
    detenerAutoAvance();
    await paso('next');
    reiniciarAutoAvance();
  });
}
if (botonAnterior) {
  botonAnterior.addEventListener('click', async () => {
    if (isAnimating) return;
    detenerAutoAvance();
    await paso('prev');
    reiniciarAutoAvance();
  });
}

async function cargarImagen(src) {
  return new Promise((resolve, reject) => {
    let img = new Image();
    img.onload = () => resolve(img);
    img.onerror = reject;
    img.src = src;
  });
}
async function cargarImagenes() {
  const promesas = datos.map(({ image }) => cargarImagen(image));
  return Promise.all(promesas);
}

let debounceResizeTimer = null;
window.addEventListener('resize', () => {
  if (debounceResizeTimer) clearTimeout(debounceResizeTimer);
  debounceResizeTimer = setTimeout(() => {
    init();
  }, 220);
});

/* -------------------------
   Lógica para "Ver más" (ahora "Entrar")
   -------------------------
   Cuando el usuario haga click en cualquiera de los botones
   .ver-mas, se redirige al archivo definido en datos[orden[0]].url
*/
function setupVerMasButtons() {
  const botones = document.querySelectorAll('.ver-mas');
  botones.forEach(btn => {
    // prevenir múltiples handlers en reinicializaciones
    btn.removeEventListener('click', btn._verMasHandler);

    // forzamos el texto a "Entrar" por si viene de otro lugar
    btn.textContent = 'Entrar';

    const handler = (e) => {
      // si está en animación no hacemos nada
      if (isAnimating) return;
      const activoIndex = orden[0];
      const destino = datos[activoIndex] && datos[activoIndex].url ? datos[activoIndex].url : null;
      if (!destino) return;
      // si el usuario quiere abrir en nueva pestaña (Ctrl/Cmd), respetarlo
      if (e.ctrlKey || e.metaKey) {
        window.open(destino, '_blank');
      } else {
        window.location.href = destino;
      }
    };
    // guardamos referencia para poder eliminar si se vuelve a inicializar
    btn._verMasHandler = handler;
    btn.addEventListener('click', handler);
  });
}

async function arrancar() {
  try {
    await cargarImagenes();
  } catch (err) {
    console.warn('Alguna imagen no cargó, continuando de todos modos.', err);
  }
  init();
  setupVerMasButtons(); // <-- se configura una vez iniciado el layout
}

arrancar();
