
        // Registrar Plugin GSAP
        gsap.registerPlugin(ScrollTrigger);

        // 1. Animación de Entrada
        gsap.utils.toArray('.reveal').forEach(elem => {
            let delay = elem.getAttribute('data-delay') || 0;
            gsap.fromTo(elem, 
                { opacity: 0, y: 50 }, 
                {
                    scrollTrigger: {
                        trigger: elem,
                        start: "top 95%" 
                    },
                    opacity: 1,
                    y: 0,
                    duration: 1,
                    delay: delay,
                    ease: "power3.out"
                }
            );
        });

        // 2. Función WhatsApp
        function sendWhatsappContact() {
            let name = document.getElementById('contactName').value;
            let org = document.getElementById('contactOrg').value;
            let email = document.getElementById('contactEmail').value;
            let subject = document.getElementById('contactSubject').value;
            let phone = "<?php echo $company['whatsapp_clean']; ?>";
            
            let msg = `*SOLICITUD DE ALIANZA DESDE WEB*%0A%0A`;
            msg += `*Nombre:* ${name}%0A`;
            msg += `*Organización:* ${org}%0A`;
            msg += `*Correo:* ${email}%0A`;
            msg += `*Asunto:* ${subject}%0A%0A`;
            msg += `--- Fin del mensaje ---`;

            window.open(`https://wa.me/${phone}?text=${msg}`, '_blank');
        }