<footer style="background: #020202; padding: 5rem 0; border-top: 1px solid rgba(212,175,55,0.1); margin-top: 5rem;">
        <div class="container text-center">
            <div class="cinzel h3 mb-4"><?php echo $brand['name']; ?><span style="color:var(--gold)">.</span></div>
            
            <div class="d-flex justify-content-center gap-4 mb-5">
                <a href="<?php echo $brand['social']['fb']; ?>" target="_blank" class="text-white" style="font-size:1.2rem; transition:0.3s;"><i class="fab fa-facebook-f"></i></a>
                <a href="<?php echo $brand['social']['ig']; ?>" target="_blank" class="text-white" style="font-size:1.2rem; transition:0.3s;"><i class="fab fa-instagram"></i></a>
                <a href="https://wa.me/<?php echo $brand['wa_link']; ?>" target="_blank" class="text-white" style="font-size:1.2rem; transition:0.3s;"><i class="fab fa-whatsapp"></i></a>
            </div>

            <p class="small text-muted text-uppercase" style="letter-spacing: 2px;">
                &copy; <?php echo date('Y'); ?> Mentefacturing S.C. | Arquitectura Intelectual.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Lógica Global del Cursor y Animaciones
        const dot = document.querySelector('.cursor-dot');
        const outline = document.querySelector('.cursor-outline');

        window.addEventListener('mousemove', (e) => {
            gsap.to(dot, {x: e.clientX, y: e.clientY, duration: 0.1});
            gsap.to(outline, {x: e.clientX, y: e.clientY, duration: 0.35});
        });

        window.addEventListener('load', () => {
            gsap.to("#preloader", {y: "-100%", duration: 1.5, ease: "power4.inOut"});
            gsap.to(".reveal", {opacity: 1, y: 0, duration: 1.5, stagger: 0.2, delay: 0.5, ease: "power3.out"});
        });

        gsap.registerPlugin(ScrollTrigger);
        gsap.utils.toArray('.reveal').forEach(elem => {
            gsap.to(elem, {
                scrollTrigger: {trigger: elem, start: "top 85%"},
                opacity: 1, y: 0, duration: 1.2, ease: "power3.out"
            });
        });
    </script>
</body>
</html>