        AOS.init({ duration: 1000, once: true });

        window.addEventListener('load', () => {
            const preloader = document.getElementById('preloader');
            preloader.style.opacity = '0';
            setTimeout(() => preloader.style.display = 'none', 1000);
        });

        // Navbar Logic
        window.addEventListener("scroll", () => {
            const nav = document.getElementById("mainNav");
            const menuIcon = document.getElementById("menuIcon");
            
            if (window.scrollY > 50) {
                nav.classList.add("scrolled");
            } else {
                nav.classList.remove("scrolled");
            }
        });

        // Tilt Settings
        VanillaTilt.init(document.querySelectorAll(".justice-card"), {
            max: 10,
            speed: 400,
            glare: true,
            "max-glare": 0.2,
            scale: 1.02
        });