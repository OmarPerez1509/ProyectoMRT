<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ANDL - Asociación Nacional de Locutores | Excelencia en Comunicación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-black: #000000;
            --secondary-black: #111111;
            --dark-gray: #1E1E1E;
            --medium-gray: #333333;
            --light-gray: #E0E0E0;
            --accent-gold: #FFD700;
            --dark-gold: #DAA520;
            --light-gold: #FFFACD;
            --white: #FFFFFF;
            --glass-bg: rgba(0, 0, 0, 0.7);
            --glass-border: rgba(255, 215, 0, 0.15);
            --glass-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.8);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            color: var(--light-gray);
            line-height: 1.7;
            background: linear-gradient(135deg, var(--primary-black) 0%, var(--secondary-black) 100%);
            overflow-x: hidden;
            background-attachment: fixed;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            color: var(--accent-gold);
        }

        /* Glassmorphism Effects - Enhanced with gold tint */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px) saturate(1.2);
            -webkit-backdrop-filter: blur(20px) saturate(1.2);
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            box-shadow: var(--glass-shadow);
            transition: all 0.3s ease;
        }

        .glass-card:hover {
            box-shadow: 0 12px 40px rgba(255, 215, 0, 0.15);
            transform: translateY(-5px);
        }

        .glass-nav {
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(25px) saturate(1.2);
            -webkit-backdrop-filter: blur(25px) saturate(1.2);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.4);
            border-bottom: 1px solid var(--glass-border);
        }

        /* Navigation - More premium with gold accents */
        .navbar {
            padding: 1.2rem 0;
            transition: all 0.4s ease;
        }

        .navbar.scrolled {
            padding: 0.8rem 0;
            background: rgba(0, 0, 0, 0.98);
            box-shadow: 0 4px 20px rgba(255, 215, 0, 0.1);
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--accent-gold) !important;
            display: flex;
            align-items: center;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
            filter: drop-shadow(0 2px 4px rgba(255, 215, 0, 0.3));
        }

        .nav-link {
            color: var(--light-gray) !important;
            font-weight: 500;
            margin: 0 1rem;
            position: relative;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }

        .nav-link:hover {
            color: var(--accent-gold) !important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(90deg, var(--dark-gold), var(--accent-gold));
            transition: width 0.3s ease;
            border-radius: 2px;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--accent-gold) 0%, var(--dark-gold) 100%);
            color: var(--primary-black);
            border: none;
            padding: 0.9rem 2.2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 200%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary-custom:hover::before {
            left: 100%;
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px);
            color: var(--primary-black);
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.5);
        }

        .btn-accent-custom {
            border: 2px solid var(--accent-gold);
            color: var(--accent-gold);
            background: transparent;
            padding: 0.9rem 2.2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .btn-accent-custom:hover {
            background: var(--accent-gold);
            color: var(--primary-black);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
        }

        .section {
            padding: 8rem 0;
            position: relative;
        }

        .section-title {
            font-size: 3.2rem;
            margin-bottom: 1.5rem;
            position: relative;
            display: inline-block;
            font-weight: 700;
            letter-spacing: -0.5px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        .section-title::after {
            content: '';
            position: absolute;
            width: 120px;
            height: 4px;
            background: linear-gradient(90deg, var(--dark-gold), var(--accent-gold));
            bottom: -15px;
            left: 0;
            border-radius: 2px;
        }

        .text-center .section-title::after {
            left: 50%;
            transform: translateX(-50%);
        }

        .section-subtitle {
            font-size: 1.4rem;
            color: var(--light-gray);
            max-width: 800px;
            margin-bottom: 3rem;
            font-weight: 400;
            line-height: 1.6;
            letter-spacing: 0.3px;
        }

        /* Hero Section - Enhanced */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.9) 0%, rgba(17, 17, 17, 0.95) 100%), url('https://images.unsplash.com/photo-1590602847861-f357a9332bbc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80') center/cover no-repeat;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding: 6rem 0 4rem;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 4.5rem;
            font-weight: 700;
            color: var(--accent-gold);
            margin-bottom: 1.5rem;
            line-height: 1.1;
            letter-spacing: -1px;
            text-shadow: 0 4px 8px rgba(0,0,0,0.5);
        }

        .hero .lead {
            font-size: 1.6rem;
            color: var(--light-gray);
            margin-bottom: 2.5rem;
            font-weight: 300;
            line-height: 1.6;
            letter-spacing: 0.3px;
        }

        .logo-container {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 20px;
            padding: 2.5rem;
            display: inline-block;
            margin-bottom: 2.5rem;
            box-shadow: var(--glass-shadow);
            border: 1px solid var(--glass-border);
            animation: fadeInUp 1s ease;
            position: relative;
            overflow: hidden;
        }

        .logo-container::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--accent-gold), transparent);
            animation: logoGlow 3s infinite ease-in-out;
        }

        @keyframes logoGlow {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .logo-container h2 {
            color: var(--accent-gold);
            font-weight: 700;
            margin: 0;
            font-size: 2.5rem;
            letter-spacing: -0.5px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }

        .logo-container p {
            color: var(--light-gold);
            margin: 0;
            font-weight: 500;
            font-size: 1.2rem;
            letter-spacing: 0.5px;
        }

        /* Floating elements animation - Gold particles */
        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .floating-element {
            position: absolute;
            background: rgba(255, 215, 0, 0.15);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite, glow 2s alternate infinite;
            box-shadow: 0 0 10px rgba(255, 215, 0, 0.3);
        }

        @keyframes glow {
            from { opacity: 0.5; }
            to { opacity: 1; }
        }

        .floating-1 {
            width: 120px;
            height: 120px;
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .floating-2 {
            width: 180px;
            height: 180px;
            bottom: 10%;
            right: 5%;
            animation-delay: 2s;
        }

        .floating-3 {
            width: 100px;
            height: 100px;
            top: 50%;
            left: 10%;
            animation-delay: 4s;
        }

        /* About Section - Enhanced */
        .about-section {
            background: var(--secondary-black);
        }

        .about-img {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
            transition: transform 0.5s ease, box-shadow 0.5s ease;
            position: relative;
        }

        .about-img::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(180deg, transparent, rgba(255, 215, 0, 0.1));
            opacity: 0;
            transition: opacity 0.5s ease;
            z-index: 1;
        }

        .about-img:hover::before {
            opacity: 1;
        }

        .about-img img {
            width: 100%;
            height: auto;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .about-img:hover img {
            transform: scale(1.05);
        }

        /* Mission Vision - Premium cards */
        .mission-vision {
            background: var(--primary-black);
        }

        .mv-card {
            background: var(--dark-gray);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            height: 100%;
            text-align: center;
            transition: all 0.3s ease;
            border-top: 4px solid var(--accent-gold);
            position: relative;
            overflow: hidden;
        }

        .mv-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 215, 0, 0.1), transparent);
            transition: left 0.5s;
        }

        .mv-card:hover::before {
            left: 100%;
        }

        .mv-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(255, 215, 0, 0.2);
        }

        .mv-icon {
            font-size: 3.5rem;
            color: var(--accent-gold);
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease;
        }

        .mv-card:hover .mv-icon {
            transform: rotate(10deg) scale(1.1);
        }

        /* Services - Enhanced hover effects */
        .services-section {
            background: var(--secondary-black);
        }

        .service-card {
            background: var(--dark-gray);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            border: none;
            height: 100%;
            margin-bottom: 2rem;
            position: relative;
        }

        .service-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--dark-gold), var(--accent-gold));
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .service-card:hover::after {
            transform: scaleX(1);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(255, 215, 0, 0.1);
        }

        .service-img {
            height: 220px;
            overflow: hidden;
            position: relative;
        }

        .service-img::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(180deg, transparent, rgba(0,0,0,0.7));
            opacity: 0.5;
            z-index: 1;
        }

        .service-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .service-card:hover .service-img img {
            transform: scale(1.1);
        }

        .service-body {
            padding: 2rem;
        }

        .service-icon {
            font-size: 2.8rem;
            color: var(--accent-gold);
            margin-bottom: 1.5rem;
            transition: color 0.3s ease;
        }

        .service-card:hover .service-icon {
            color: var(--light-gold);
        }

        .service-title {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--accent-gold);
        }

        .service-text {
            color: var(--light-gray);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        /* Benefits Section - Enhanced */
        .benefits-section {
            background: linear-gradient(135deg, var(--primary-black) 0%, var(--dark-gray) 100%);
            color: var(--light-gray);
            overflow: hidden;
        }

        .benefits-section .section-title {
            color: var(--accent-gold);
        }

        .benefits-section .section-title::after {
            background: linear-gradient(90deg, var(--dark-gold), var(--accent-gold));
        }

        .benefits-section .section-subtitle {
            color: var(--light-gray);
        }

        .benefit-card {
            background: var(--glass-bg);
            backdrop-filter: blur(16px) saturate(1.2);
            -webkit-backdrop-filter: blur(16px) saturate(1.2);
            border-radius: 20px;
            padding: 2.5rem;
            height: 100%;
            transition: all 0.3s ease;
            border: 1px solid var(--glass-border);
            box-shadow: var(--glass-shadow);
            text-align: center;
            position: relative;
        }

        .benefit-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 215, 0, 0.1) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .benefit-card:hover::before {
            opacity: 1;
        }

        .benefit-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(255, 215, 0, 0.15);
        }

        .benefit-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            color: var(--accent-gold);
            transition: transform 0.3s ease;
        }

        .benefit-card:hover .benefit-icon {
            transform: scale(1.1);
        }

        /* Stats Counter - With gold accents */
        .stats-section {
            background: var(--primary-black);
            color: var(--light-gray);
            padding: 5rem 0;
            position: relative;
        }

        .stats-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at center, rgba(255, 215, 0, 0.05), transparent);
        }

        .stat-card {
            text-align: center;
            padding: 2rem;
            position: relative;
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--accent-gold);
            font-family: 'Playfair Display', serif;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }

        .stat-text {
            font-size: 1.2rem;
            color: var(--light-gray);
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Team - Enhanced cards */
        .team-section {
            background: var(--secondary-black);
        }

        .team-card {
            background: var(--dark-gray);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            height: 100%;
            text-align: center;
            position: relative;
        }

        .team-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--dark-gold), var(--accent-gold));
            transform: scaleX(0);
            transition: transform 0.3s ease;
            transform-origin: left;
        }

        .team-card:hover::after {
            transform: scaleX(1);
        }

        .team-card:hover {
            box-shadow: 0 20px 40px rgba(255, 215, 0, 0.1);
        }

        .team-img {
            height: 320px;
            overflow: hidden;
            position: relative;
        }

        .team-img::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 30%;
            background: linear-gradient(to top, var(--dark-gray), transparent);
            z-index: 1;
        }

        .team-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .team-card:hover .team-img img {
            transform: scale(1.05);
        }

        .team-body {
            padding: 2rem;
            position: relative;
            z-index: 2;
        }

        .team-name {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: var(--accent-gold);
        }

        .team-position {
            color: var(--light-gold);
            font-weight: 500;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .team-text {
            color: var(--light-gray);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        /* Events - Premium design */
        .events-section {
            background: var(--primary-black);
        }

        .event-card {
            background: var(--dark-gray);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
        }

        .event-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(180deg, transparent 50%, var(--dark-gray) 100%);
            opacity: 0.8;
            z-index: 1;
            transition: opacity 0.3s ease;
        }

        .event-card:hover::before {
            opacity: 0.6;
        }

        .event-card:hover {
            box-shadow: 0 20px 40px rgba(255, 215, 0, 0.1);
        }

        .event-img {
            height: 220px;
            overflow: hidden;
        }

        .event-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .event-card:hover .event-img img {
            transform: scale(1.1);
        }

        .event-content {
            padding: 2rem;
            position: relative;
            z-index: 2;
        }

        .event-date {
            font-size: 0.9rem;
            color: var(--light-gold);
            margin-bottom: 0.5rem;
            font-weight: 500;
            background: rgba(255, 215, 0, 0.1);
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            display: inline-block;
        }

        .event-title {
            font-size: 1.4rem;
            margin-bottom: 1rem;
            color: var(--accent-gold);
            line-height: 1.4;
        }

        .event-excerpt {
            color: var(--light-gray);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        /* Contact - Luxury form */
        .contact-section {
            background: var(--secondary-black);
        }

        .contact-info {
            background: var(--dark-gray);
            border-radius: 20px;
            padding: 3rem;
            height: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid rgba(255, 215, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .contact-item:hover {
            transform: translateX(5px);
        }

        .contact-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .contact-icon {
            font-size: 1.5rem;
            color: var(--accent-gold);
            margin-right: 1.5rem;
            min-width: 30px;
            transition: color 0.3s ease;
        }

        .contact-item:hover .contact-icon {
            color: var(--light-gold);
        }

        .contact-form-container {
            background: var(--dark-gray);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .contact-form .form-control {
            border-radius: 10px;
            border: 1px solid var(--medium-gray);
            padding: 1rem 1.2rem;
            transition: all 0.3s ease;
            font-size: 1rem;
            background: var(--secondary-black);
            color: var(--light-gray);
        }

        .contact-form .form-control:focus {
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.15);
            background: var(--secondary-black);
            color: var(--light-gray);
        }

        .form-floating>label {
            padding: 1rem 1.2rem;
            color: var(--light-gray);
            transition: color 0.3s ease;
        }

        .form-floating>.form-control:focus~label {
            color: var(--accent-gold);
        }

        .map-container {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            height: 400px;
            margin-bottom: 2rem;
            position: relative;
        }

        .map-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 215, 0, 0.05);
            z-index: 1;
            pointer-events: none;
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* Footer - Premium */
        footer {
            background: var(--primary-black);
            color: var(--light-gray);
            padding: 5rem 0 2rem;
            border-top: 1px solid var(--glass-border);
            position: relative;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--accent-gold), transparent);
        }

        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 2rem;
            color: var(--accent-gold);
            margin-bottom: 1.5rem;
            position: relative;
            display: inline-block;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }

        .footer-logo::after {
            content: '';
            position: absolute;
            width: 6px;
            height: 6px;
            background: var(--accent-gold);
            border-radius: 50%;
            bottom: 5px;
            right: -10px;
            box-shadow: 0 0 10px var(--accent-gold);
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            background: rgba(255, 215, 0, 0.1);
            border-radius: 50%;
            color: var(--light-gray);
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--accent-gold);
            color: var(--primary-black);
            transform: translateY(-3px) rotate(5deg);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
        }

        .footer-links h5 {
            color: var(--accent-gold);
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0,0,0,0.5);
        }

        .footer-links ul {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: var(--light-gray);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            position: relative;
        }

        .footer-links a:hover {
            color: var(--accent-gold);
            padding-left: 5px;
        }

        .footer-links a::before {
            content: '•';
            position: absolute;
            left: -15px;
            color: var(--accent-gold);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .footer-links a:hover::before {
            opacity: 1;
        }

        .copyright {
            border-top: 1px solid rgba(255, 215, 0, 0.1);
            padding-top: 2rem;
            margin-top: 3rem;
            text-align: center;
            font-size: 0.9rem;
            color: var(--medium-gray);
        }

        /* Fade-in animation for elements */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 1s ease, transform 1s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 3rem;
            }

            .hero .lead {
                font-size: 1.3rem;
            }

            .section-title {
                font-size: 2.5rem;
            }

            .mv-card {
                padding: 2rem;
            }

            .service-body {
                padding: 1.5rem;
            }

            .benefit-card {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav id="mainNav" class="navbar navbar-expand-lg navbar-light fixed-top glass-nav">
        <div class="container">
            <a class="navbar-brand" href="#inicio">
                <span>ANDL</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="#inicio">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Nosotros</a></li>
                    <li class="nav-item"><a class="nav-link" href="#servicios">Servicios</a></li>
                    <li class="nav-item"><a class="nav-link" href="#beneficios">Beneficios</a></li>
                    <li class="nav-item"><a class="nav-link" href="#eventos">Eventos</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-accent-custom btn-sm" href="#contacto">
                            <i class="fas fa-microphone me-2"></i>Únete a ANDL
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header id="inicio" class="hero">
        <div class="floating-elements">
            <div class="floating-element floating-1"></div>
            <div class="floating-element floating-2"></div>
            <div class="floating-element floating-3"></div>
        </div>
        
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-6 text-white">
                    <div class="logo-container">
                        <h2>ANDL</h2>
                        <p>Asociación Nacional de Locutores</p>
                    </div>
                    <h1>La Voz Profesional de México</h1>
                    <p class="lead">
                        Más de 50 años representando y fortaleciendo a los profesionales de la locución en México. Únete a la asociación que defiende tus derechos y potencia tu carrera.
                    </p>
                    
                    <div class="d-flex gap-3 mb-4 flex-wrap">
                        <a class="btn btn-accent-custom" href="#servicios">
                            <i class="fas fa-bullhorn me-2"></i>Nuestros Servicios
                        </a>
                        <a class="btn btn-primary-custom" href="#contacto">
                            <i class="fas fa-user-plus me-2"></i>Asociarse
                        </a>
                    </div>
                </div>

                <div class="col-lg-6 text-center mt-5 mt-lg-0">
                    <div class="about-img glass-card">
                        <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Estudio de grabación profesional">
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number" data-count="50">0</div>
                        <div class="stat-text">Años de Experiencia</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number" data-count="2500">0</div>
                        <div class="stat-text">Locutores Asociados</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number" data-count="15">0</div>
                        <div class="stat-text">Estados con Representación</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number" data-count="120">0</div>
                        <div class="stat-text">Eventos Anuales</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section about-section fade-in">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">Sobre ANDL</h2>
                    <p class="section-subtitle">
                        La Asociación Nacional de Locutores es el organismo líder en México que representa, defiende y promueve los intereses de los profesionales de la locución.
                    </p>
                </div>
            </div>

            <div class="row align-items-center mt-5">
                <div class="col-lg-6">
                    <div class="about-img">
                        <img src="https://images.unsplash.com/photo-1590602847861-f357a9332bbc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Estudio de locución profesional">
                    </div>
                </div>
                <div class="col-lg-6">
                    <h3 class="mb-4">Más de Medio Siglo de Excelencia en Locución</h3>
                    <p class="mb-4">
                        Fundada en 1973, la Asociación Nacional de Locutores (ANDL) ha sido el pilar fundamental para el desarrollo y reconocimiento de la profesión de locutor en México. A lo largo de más de 50 años, hemos trabajado incansablemente para dignificar y profesionalizar esta noble carrera.
                    </p>
                    <p class="mb-4">
                        Nuestra misión es representar, defender y promover los intereses legítimos de los locutores, fomentando la calidad, ética y profesionalismo en el ejercicio de esta importante labor comunicativa.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a class="btn btn-primary-custom" href="#contacto">
                            <i class="fas fa-handshake me-2"></i>Conoce Más
                        </a>
                        <a class="btn btn-accent-custom" href="#servicios">
                            <i class="fas fa-list me-2"></i>Nuestros Servicios
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="section mission-vision fade-in">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">Misión & Visión</h2>
                    <p class="section-subtitle">
                        Los principios que guían nuestro trabajo y compromiso con la excelencia en la locución mexicana
                    </p>
                </div>
            </div>

            <div class="row mt-5 g-4">
                <div class="col-md-6">
                    <div class="mv-card">
                        <div class="mv-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3>Misión</h3>
                        <p>
                            Representar, defender y promover los intereses legítimos de los locutores mexicanos, fomentando la calidad, ética y profesionalismo en el ejercicio de la locución, contribuyendo al desarrollo cultural y social de México.
                        </p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mv-card">
                        <div class="mv-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3>Visión</h3>
                        <p>
                            Ser la institución líder en la representación de los locutores mexicanos, reconocida por su contribución al desarrollo profesional, ético y cultural de la locución, siendo referente nacional e internacional de excelencia.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section id="servicios" class="section services-section fade-in">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">Servicios para Locutores</h2>
                    <p class="section-subtitle">
                        Soluciones integrales diseñadas para potenciar tu carrera y proteger tus derechos como profesional de la locución
                    </p>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-img">
                            <img src="https://images.unsplash.com/photo-1589903308904-1010c2294adc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Representación Legal">
                        </div>
                        <div class="service-body">
                            <div class="service-icon">
                                <i class="fas fa-gavel"></i>
                            </div>
                            <h3 class="service-title">Representación Legal</h3>
                            <p class="service-text">Asesoría jurídica especializada, defensa de derechos laborales y propiedad intelectual, y representación en negociaciones contractuales.</p>
                            <a href="#contacto" class="btn btn-primary-custom btn-sm">Más Información</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-img">
                            <img src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Capacitación Continua">
                        </div>
                        <div class="service-body">
                            <div class="service-icon">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <h3 class="service-title">Capacitación Continua</h3>
                            <p class="service-text">Talleres, cursos y diplomados especializados en técnicas de locución, doblaje, narración y nuevas tecnologías de la comunicación.</p>
                            <a href="#contacto" class="btn btn-primary-custom btn-sm">Más Información</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-img">
                            <img src="https://images.unsplash.com/photo-1533750349088-cd871a92f312?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1765&q=80" alt="Bolsa de Trabajo">
                        </div>
                        <div class="service-body">
                            <div class="service-icon">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <h3 class="service-title">Bolsa de Trabajo</h3>
                            <p class="service-text">Acceso exclusivo a oportunidades laborales en medios de comunicación, productoras, agencias publicitarias y plataformas digitales.</p>
                            <a href="#contacto" class="btn btn-primary-custom btn-sm">Más Información</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-img">
                            <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Certificación Profesional">
                        </div>
                        <div class="service-body">
                            <div class="service-icon">
                                <i class="fas fa-award"></i>
                            </div>
                            <h3 class="service-title">Certificación Profesional</h3>
                            <p class="service-text">Reconocimiento oficial de tus habilidades y experiencia mediante certificaciones avaladas por la ANDL y autoridades educativas.</p>
                            <a href="#contacto" class="btn btn-primary-custom btn-sm">Más Información</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-img">
                            <img src="https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Networking y Eventos">
                        </div>
                        <div class="service-body">
                            <div class="service-icon">
                                <i class="fas fa-handshake"></i>
                            </div>
                            <h3 class="service-title">Networking y Eventos</h3>
                            <p class="service-text">Conecta con colegas, productores y directivos de medios en nuestros exclusivos eventos, congresos y encuentros profesionales.</p>
                            <a href="#contacto" class="btn btn-primary-custom btn-sm">Más Información</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-img">
                            <img src="https://images.unsplash.com/photo-1551836022-d5d88acda084?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Asesoría Técnica">
                        </div>
                        <div class="service-body">
                            <div class="service-icon">
                                <i class="fas fa-headphones"></i>
                            </div>
                            <h3 class="service-title">Asesoría Técnica</h3>
                            <p class="service-text">Orientación especializada en equipos de audio, estudios caseros, software de edición y las últimas tecnologías para locutores.</p>
                            <a href="#contacto" class="btn btn-primary-custom btn-sm">Más Información</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section id="beneficios" class="section benefits-section fade-in">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">Beneficios Exclusivos</h2>
                    <p class="section-subtitle">
                        Como miembro de ANDL, accedes a ventajas exclusivas diseñadas para impulsar tu carrera y proteger tus intereses profesionales
                    </p>
                </div>
            </div>

            <div class="row mt-5 g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Protección Legal</h4>
                        <p>Defensa jurídica especializada en casos laborales, contractuales y de propiedad intelectual sin costo adicional.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h4>Capacitación Continua</h4>
                        <p>Acceso preferencial a talleres, cursos y certificaciones con descuentos exclusivos para miembros.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-network-wired"></i>
                        </div>
                        <h4>Networking de Elite</h4>
                        <p>Conexiones con los principales actores de la industria en eventos exclusivos para asociados.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <h4>Bolsa de Trabajo</h4>
                        <p>Acceso prioritario a oportunidades laborales en medios tradicionales y plataformas digitales.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-file-contract"></i>
                        </div>
                        <h4>Asesoría Contractual</h4>
                        <p>Revisión y negociación de contratos con emisoras, productoras y agencias publicitarias.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-medkit"></i>
                        </div>
                        <h4>Descuentos en Salud</h4>
                        <p>Convenios con clínicas y servicios médicos para atención preferencial con tarifas especiales.</p>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a class="btn btn-accent-custom" href="#contacto">
                    <i class="fas fa-user-plus me-2"></i>Únete a ANDL Hoy
                </a>
            </div>
        </div>
    </section>

    <!-- Events -->
    <section id="eventos" class="section events-section fade-in">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">Próximos Eventos</h2>
                    <p class="section-subtitle">
                        Participa en nuestros eventos exclusivos diseñados para la formación, networking y desarrollo profesional de los locutores
                    </p>
                </div>
            </div>

            <div class="row mt-5 g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="event-card">
                        <div class="event-img">
                            <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Congreso Nacional de Locutores">
                        </div>
                        <div class="event-content">
                            <div class="event-date">15-17 Noviembre, 2023</div>
                            <h3 class="event-title">Congreso Nacional de Locutores 2023</h3>
                            <p class="event-excerpt">El evento más importante del año con conferencias magistrales, talleres especializados y networking con los líderes de la industria.</p>
                            <a href="#contacto" class="btn btn-primary-custom btn-sm">Inscribirse</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="event-card">
                        <div class="event-img">
                            <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1769&q=80" alt="Taller de Locución Digital">
                        </div>
                        <div class="event-content">
                            <div class="event-date">25 Noviembre, 2023</div>
                            <h3 class="event-title">Taller de Locución para Plataformas Digitales</h3>
                            <p class="event-excerpt">Aprende las técnicas específicas para podcasts, audiolibros y contenido para redes sociales de la mano de expertos.</p>
                            <a href="#contacto" class="btn btn-primary-custom btn-sm">Inscribirse</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="event-card">
                        <div class="event-img">
                            <img src="https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Encuentro Regional">
                        </div>
                        <div class="event-content">
                            <div class="event-date">5 Diciembre, 2023</div>
                            <h3 class="event-title">Encuentro Regional de Locutores del Centro</h3>
                            <p class="event-excerpt">Reunión exclusiva para asociados de la región centro con actividades de networking y actualización profesional.</p>
                            <a href="#contacto" class="btn btn-primary-custom btn-sm">Inscribirse</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a class="btn btn-primary-custom" href="#contacto">
                    <i class="fas fa-calendar-alt me-2"></i>Ver Todos los Eventos
                </a>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contacto" class="section contact-section fade-in">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">Únete a ANDL</h2>
                    <p class="section-subtitle">
                        Completa el formulario y un representante se pondrá en contacto para informarte sobre el proceso de afiliación
                    </p>
                </div>
            </div>

            <div class="row mt-5 g-5">
                <div class="col-lg-4">
                    <div class="contact-info">
                        <h3 class="mb-4">Información de Contacto</h3>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h5>Oficinas Centrales</h5>
                                <p>Ciudad de México, México</p>
                                <p class="small text-muted">Centro profesional de locutores</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h5>Teléfono</h5>
                                <p>+52 55 1234 5678</p>
                                <p class="small text-muted">Línea directa de asociaciones</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h5>Email</h5>
                                <p>info@andl.org.mx</p>
                                <p class="small text-muted">Respuesta en menos de 24h</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div>
                                <h5>WhatsApp</h5>
                                <p>
                                    <a href="https://wa.me/525512345678" class="btn btn-primary-custom btn-sm" target="_blank">
                                        <i class="fab fa-whatsapp me-2"></i>Contactar Ahora
                                    </a>
                                </p>
                            </div>
                        </div>

                        <div class="social-links mt-4">
                            <a href="https://www.facebook.com/andl.del.valle.de.mexico.2025" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                            <a href="#" target="_blank"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="map-container">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3762.888753765138!2d-99.1272329242946!3d19.42702014111113!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1ff35f5bd1563%3A0x6c366f0e2de02ff7!2sEl%20%C3%81ngel%20de%20la%20Independencia!5e0!3m2!1ses!2smx!4v1689878901234!5m2!1ses!2smx" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    
                    <div class="contact-form-container">
                        <form class="contact-form">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="name" placeholder="Nombre completo" required>
                                        <label for="name"><i class="fas fa-user me-2"></i>Nombre completo</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" id="email" placeholder="Correo electrónico" required>
                                        <label for="email"><i class="fas fa-envelope me-2"></i>Correo electrónico</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control" id="phone" placeholder="Teléfono" required>
                                        <label for="phone"><i class="fas fa-phone me-2"></i>Teléfono</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="experience" placeholder="Años de experiencia">
                                        <label for="experience"><i class="fas fa-microphone me-2"></i>Años de experiencia</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <select class="form-select" id="membership" required>
                                            <option value="" selected disabled>Selecciona una opción</option>
                                            <option value="new">Nuevo Asociado</option>
                                            <option value="renewal">Renovación</option>
                                            <option value="info">Solo información</option>
                                        </select>
                                        <label for="membership"><i class="fas fa-users me-2"></i>Tipo de solicitud</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" id="message" placeholder="Mensaje" style="height: 150px" required></textarea>
                                        <label for="message"><i class="fas fa-comment me-2"></i>Mensaje o consulta</label>
                                    </div>
                                </div>
                                <div class="col-12 text-end">
                                    <button type="button" class="btn btn-accent-custom" onclick="sendForm()">
                                        <i class="fas fa-paper-plane me-2"></i>Enviar Solicitud
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="footer-logo">ANDL</div>
                    <p>Asociación Nacional de Locutores - Más de 50 años representando y fortaleciendo a los profesionales de la locución en México.</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/andl.del.valle.de.mexico.2025" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                    <div class="footer-links">
                        <h5>Enlaces</h5>
                        <ul>
                            <li><a href="#inicio">Inicio</a></li>
                            <li><a href="#about">Nosotros</a></li>
                            <li><a href="#servicios">Servicios</a></li>
                            <li><a href="#beneficios">Beneficios</a></li>
                            <li><a href="#eventos">Eventos</a></li>
                            <li><a href="#contacto">Contacto</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <div class="footer-links">
                        <h5>Servicios</h5>
                        <ul>
                            <li><a href="#servicios">Representación Legal</a></li>
                            <li><a href="#servicios">Capacitación Continua</a></li>
                            <li><a href="#servicios">Bolsa de Trabajo</a></li>
                            <li><a href="#servicios">Certificación</a></li>
                            <li><a href="#servicios">Networking</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="footer-links">
                        <h5>Contacto</h5>
                        <ul>
                            <li><i class="fas fa-map-marker-alt me-2"></i> Ciudad de México</li>
                            <li><i class="fas fa-phone me-2"></i> +52 55 1234 5678</li>
                            <li><i class="fas fa-envelope me-2"></i> info@andl.org.mx</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; 2023 ANDL - Asociación Nacional de Locutores. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener("scroll", () => {
            const nav = document.getElementById("mainNav");
            if (window.scrollY > 50) {
                nav.classList.add("scrolled");
            } else {
                nav.classList.remove("scrolled");
            }
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Form submission
        function sendForm() {
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const experience = document.getElementById('experience').value;
            const membership = document.getElementById('membership').value;
            const message = document.getElementById('message').value;
            
            if (!name || !email || !phone || !membership || !message) {
                alert('Por favor, completa todos los campos obligatorios del formulario.');
                return;
            }
            
            // Simulación de envío exitoso
            alert('¡Gracias por tu interés en ANDL! Un representante se pondrá en contacto contigo en las próximas 24 horas.');
            
            // Limpiar formulario después de enviar
            document.querySelector('#contacto form').reset();
        }

        // Counter animation for stats
        function animateCounter() {
            const counters = document.querySelectorAll('.stat-number');
            const speed = 200;
            
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-count');
                const count = +counter.innerText;
                
                const inc = target / speed;
                
                if (count < target) {
                    counter.innerText = Math.ceil(count + inc);
                    setTimeout(animateCounter, 1);
                } else {
                    counter.innerText = target;
                }
            });
        }
        
        // Intersection Observer for animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    
                    // Trigger counter animation when stats section is visible
                    if (entry.target.classList.contains('stats-section')) {
                        animateCounter();
                    }
                }
            });
        }, { threshold: 0.1 });
        
        // Observe elements with fade-in class
        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });
        
        // Observe stats section
        const statsSection = document.querySelector('.stats-section');
        if (statsSection) {
            observer.observe(statsSection);
        }
    </script>
</body>
</html>