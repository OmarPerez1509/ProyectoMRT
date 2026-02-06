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
                if(menuIcon) { menuIcon.classList.remove("text-white"); menuIcon.classList.add("text-dark"); }
            } else {
                nav.classList.remove("scrolled");
                if(menuIcon) { menuIcon.classList.add("text-white"); menuIcon.classList.remove("text-dark"); }
            }
        });

        // Tilt Settings
        VanillaTilt.init(document.querySelectorAll(".js-tilt"), {
            max: 15,
            speed: 1000,
            glare: true,
            "max-glare": 0.1,
            scale: 1.02
        });