        AOS.init({ duration: 1000, once: true });

        // Preloader
        window.addEventListener('load', () => {
            const preloader = document.getElementById('preloader');
            preloader.style.opacity = '0';
            setTimeout(() => preloader.style.display = 'none', 1000);
        });

        // Navbar Scroll
        window.addEventListener("scroll", () => {
            const nav = document.getElementById("mainNav");
            const menuIcon = document.getElementById("menuIcon");
            if (window.scrollY > 50) {
                nav.classList.add("scrolled");
                if(menuIcon) { menuIcon.classList.remove("text-white"); menuIcon.classList.add("text-dark"); }
            } else {
                nav.classList.remove("scrolled");
                if(menuIcon) { menuIcon.classList.add("text-white"); menuIcon.classList.remove("text-dark"); }
            }
        });

        // --- LÓGICA DEL MODAL ---
        const eventModal = new bootstrap.Modal(document.getElementById('eventModal'));

        function openEventModal(index) {
            const evento = eventosData[index];
            
            document.getElementById('modalTitle').textContent = evento.titulo;
            document.getElementById('modalTag').textContent = evento.tag;
            document.getElementById('modalImg').src = evento.img_thumb;
            
            // Inyectar HTML
            document.getElementById('modalContent').innerHTML = evento.detalles_html;

            // Configurar botón WhatsApp
            const waBase = "https://wa.me/525543818496?text=";
            document.getElementById('modalWaBtn').href = waBase + encodeURIComponent(evento.wa_msg);

            eventModal.show();
        }