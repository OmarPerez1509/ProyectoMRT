document.addEventListener("DOMContentLoaded", function () {
    
    // AOS Init
    AOS.init({ duration: 800, once: true });

    // Preloader
    const preloader = document.getElementById("preloader");
    if (preloader) {
        window.addEventListener("load", () => {
            setTimeout(() => {
                preloader.style.opacity = "0";
                setTimeout(() => { preloader.style.display = "none"; }, 500);
            }, 500);
        });
    }

    // --- FILTRADO MASONRY ---
    const filterBtns = document.querySelectorAll('.filter-btn');
    const items = document.querySelectorAll('.masonry-item');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Activar botón
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filterValue = btn.getAttribute('data-filter');

            items.forEach(item => {
                if (filterValue === 'all' || item.classList.contains(filterValue)) {
                    item.style.display = 'block';
                    // Pequeña animación de entrada
                    setTimeout(() => item.style.opacity = '1', 50);
                } else {
                    item.style.opacity = '0';
                    setTimeout(() => item.style.display = 'none', 400);
                }
            });
        });
    });
});

// --- LIGHTBOX FUNCTIONS (Global scope) ---
function openLightbox(url, title, desc) {
    const modal = document.getElementById('lightbox');
    const img = document.getElementById('lightbox-img');
    const t = document.getElementById('lightbox-title');
    const d = document.getElementById('lightbox-desc');

    img.src = url;
    t.innerText = title;
    d.innerText = desc;
    
    modal.style.display = "flex";
}

function closeLightbox() {
    document.getElementById('lightbox').style.display = "none";
}

// Cerrar con tecla ESC
document.addEventListener('keydown', function(event){
	if(event.key === "Escape"){
		closeLightbox();
	}
});

// Cerrar al dar click fuera de la imagen
document.getElementById('lightbox').addEventListener('click', function(e){
    if(e.target === this){
        closeLightbox();
    }
});