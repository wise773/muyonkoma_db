<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Muyonkoma Development Project | Empowering Communities</title>
    <!-- Font Awesome 6 (free icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        :root {
            --primary: #2b6acb;
            --primary-dark: #1f4bab;
            --secondary: #ff7a37;
            --accent: #f4d35e;
            --accent-hover: #e59e2f;
            --text: #172b4d;
            --text-light: #4b647f;
            --bg: #f5f8ff;
            --bg-alt: #eef4ff;
            --white: #ffffff;
            --border: #d6e3ff;
            --shadow: 0 10px 32px rgba(36, 54, 126, 0.12);
            --shadow-hover: 0 12px 48px rgba(36, 54, 126, 0.18);
            --radius: 16px;
            --radius-sm: 12px;
            --transition: 0.28s ease;
            --font: 'Inter', system-ui, -apple-system, sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 75px;
        }

        body {
            font-family: var(--font);
            color: var(--text);
            background: radial-gradient(circle at 20% 15%, rgba(255, 179, 77, 0.16), transparent 24%),
                        radial-gradient(circle at 80% 10%, rgba(43, 106, 203, 0.12), transparent 18%),
                        radial-gradient(circle at 80% 90%, rgba(244, 211, 94, 0.10), transparent 24%),
                        var(--bg);
            line-height: 1.65;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ─── HEADER & NAV ─────────────────────── */
        header {
            background: var(--white);
            box-shadow: 0 2px 16px rgba(0, 0, 0, 0.07);
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(8px);
            background: rgba(255, 255, 255, 0.95);
        }

        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            height: 70px;
        }

        .logo {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--primary);
            letter-spacing: -0.5px;
            cursor: pointer;
        }
        .logo span {
            color: var(--accent);
            font-weight: 800;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
            align-items: center;
        }
        .nav-links a {
            text-decoration: none;
            color: var(--text);
            font-weight: 500;
            font-size: 0.95rem;
            position: relative;
            padding: 6px 0;
            transition: color var(--transition);
        }
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2.5px;
            background: var(--accent);
            border-radius: 4px;
            transition: width var(--transition);
        }
        .nav-links a:hover {
            color: var(--primary);
        }
        .nav-links a:hover::after {
            width: 100%;
        }

        /* Hamburger */
        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
            gap: 6px;
            z-index: 1001;
            padding: 6px;
        }
        .hamburger span {
            display: block;
            width: 28px;
            height: 3px;
            background: var(--text);
            border-radius: 3px;
            transition: var(--transition);
        }
        .hamburger.active span:nth-child(1) {
            transform: rotate(45deg) translate(6px, 6px);
        }
        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }
        .hamburger.active span:nth-child(3) {
            transform: rotate(-45deg) translate(6px, -6px);
        }

        /* ─── HERO SLIDER ─────────────────────── */
        .hero-slider-section {
            position: relative;
            overflow: hidden;
            max-height: 600px;
        }
        .slider-container {
            position: relative;
            width: 100%;
            height: 500px;
            overflow: hidden;
        }
        .hero-slides {
            display: flex;
            transition: transform 0.6s ease-in-out;
            height: 100%;
        }
        .hero-slide {
            min-width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .hero-overlay {
            text-align: center;
            color: #fff;
            animation: fadeUp 0.8s ease forwards;
            padding: 20px;
        }
        .hero-overlay h1 {
            font-size: 3rem;
            font-weight: 800;
            text-shadow: 0 3px 18px rgba(0, 0, 0, 0.5);
            margin-bottom: 0.4rem;
            letter-spacing: -1px;
        }
        .hero-overlay p {
            font-size: 1.25rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
            opacity: 0.9;
        }
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(28px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .slider-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.85);
            border: none;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.3rem;
            color: var(--text);
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
            transition: var(--transition);
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .slider-btn:hover {
            background: #fff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
            transform: translateY(-50%) scale(1.06);
        }
        .prev-slide {
            left: 20px;
        }
        .next-slide {
            right: 20px;
        }
        .slide-dots {
            position: absolute;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 10;
        }
        .slide-dots span {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: var(--transition);
        }
        .slide-dots span.active {
            background: #fff;
            transform: scale(1.3);
            box-shadow: 0 0 12px rgba(255, 255, 255, 0.7);
        }

        /* ─── SECTION COMMON ──────────────────── */
        .section {
            padding: 70px 0;
        }
        .section h2 {
            text-align: center;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 1.5rem;
            position: relative;
            display: inline-block;
            left: 50%;
            transform: translateX(-50%);
        }
        .section h2::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: var(--accent);
            margin: 10px auto 0;
            border-radius: 4px;
        }

        /* ─── NOTICE BOARD ────────────────────── */
        .notice-board {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 28px 30px;
            margin-top: 36px;
            box-shadow: var(--shadow);
            border-left: 5px solid var(--accent);
        }
        .notice-board h3 {
            font-size: 1.35rem;
            color: var(--primary);
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .notice-board h3 i {
            color: var(--accent);
            font-size: 1.4rem;
        }
        .notice-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .notice-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 0.98rem;
            padding: 10px 14px;
            background: var(--bg-alt);
            border-radius: var(--radius-sm);
            transition: var(--transition);
            flex-wrap: wrap;
        }
        .notice-list li:hover {
            background: #eaf5eb;
            transform: translateX(4px);
        }
        .notice-list li i {
            color: var(--primary);
            margin-top: 2px;
            font-size: 1rem;
            min-width: 18px;
            text-align: center;
        }
        .notice-date {
            margin-left: auto;
            font-size: 0.82rem;
            background: var(--primary-light);
            color: var(--primary-dark);
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
            white-space: nowrap;
        }

        /* ─── SERVICES SLIDER ─────────────────── */
        .services-slider-wrapper {
            position: relative;
            margin-top: 30px;
        }
        .services-controls {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-bottom: 20px;
        }
        .services-controls button {
            background: var(--white);
            border: 2px solid var(--primary);
            color: var(--primary);
            width: 42px;
            height: 42px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.1rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .services-controls button:hover {
            background: var(--primary);
            color: #fff;
            transform: scale(1.08);
        }
        .services-slider {
            overflow: hidden;
            border-radius: var(--radius);
        }
        .services-track {
            display: flex;
            gap: 24px;
            transition: transform 0.5s ease;
        }
        .service-card {
            min-width: calc(33.333% - 16px);
            background: var(--white);
            border-radius: var(--radius);
            padding: 28px 22px;
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            align-items: center;
            border: 1px solid transparent;
        }
        .service-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-hover);
            border-color: #dcefdc;
        }
        .service-card h3 {
            font-size: 1.2rem;
            margin-bottom: 12px;
            color: var(--primary-dark);
        }
        .service-card p {
            color: var(--text-light);
            margin-bottom: 18px;
            font-size: 0.93rem;
            line-height: 1.5;
        }

        /* Card-internal image slider */
        .card-slider {
            position: relative;
            width: 100%;
            overflow: hidden;
            border-radius: var(--radius-sm);
            margin-top: 8px;
        }
        .card-slides {
            display: flex;
            transition: transform 0.5s ease;
        }
        .card-slides img {
            min-width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: var(--radius-sm);
        }
        .card-prev,
        .card-next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.8);
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 0.9rem;
            color: var(--text);
            z-index: 5;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-prev {
            left: 8px;
        }
        .card-next {
            right: 8px;
        }
        .card-prev:hover,
        .card-next:hover {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        .card-dots {
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 6px;
            z-index: 5;
        }
        .card-dots span {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            cursor: pointer;
            transition: var(--transition);
        }
        .card-dots span.active {
            background: #fff;
            transform: scale(1.3);
            box-shadow: 0 0 6px rgba(0, 0, 0, 0.3);
        }

        /* ─── LOGIN / SIGNUP SECTION ──────────── */
        #auth-section {
            background: var(--bg-alt);
        }
        .auth-wrapper {
            max-width: 460px;
            margin: 0 auto;
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        .auth-tabs {
            display: flex;
            border-bottom: 2px solid #eee;
        }
        .auth-tab {
            flex: 1;
            text-align: center;
            padding: 16px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            color: var(--text-light);
            transition: var(--transition);
            background: #fafafa;
            border: none;
            letter-spacing: 0.3px;
        }
        .auth-tab.active {
            color: var(--primary);
            background: #fff;
            border-bottom: 3px solid var(--accent);
            margin-bottom: -2px;
        }
        .auth-tab:hover {
            color: var(--primary-dark);
            background: #fdfdfd;
        }
        .auth-form-container {
            padding: 32px 28px;
        }
        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .auth-form.hidden {
            display: none;
        }
        .auth-form label {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--text);
            margin-bottom: -10px;
        }
        .auth-form input {
            width: 100%;
            padding: 13px 16px;
            border: 2px solid #e0e0e0;
            border-radius: var(--radius-sm);
            font-size: 0.95rem;
            transition: var(--transition);
            font-family: var(--font);
        }
        .auth-form input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(26, 107, 60, 0.08);
        }
        .auth-form button[type="submit"] {
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 14px;
            font-size: 1rem;
            font-weight: 600;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: var(--transition);
            letter-spacing: 0.4px;
            margin-top: 6px;
        }
        .auth-form button[type="submit"]:hover {
            background: var(--primary-dark);
            box-shadow: 0 6px 20px rgba(26, 107, 60, 0.3);
            transform: translateY(-2px);
        }
        .auth-message {
            text-align: center;
            font-size: 0.9rem;
            margin-top: 6px;
            min-height: 22px;
            font-weight: 500;
        }
        .auth-message.success {
            color: #1a6b3c;
        }
        .auth-message.error {
            color: #c0392b;
        }
        .forgot-link {
            text-align: right;
            font-size: 0.85rem;
            margin-top: -8px;
        }
        .forgot-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }
        .forgot-link a:hover {
            text-decoration: underline;
        }

        /* ─── FOOTER ──────────────────────────── */
        footer {
            background: #1a1f1c;
            color: #ccc;
            padding: 50px 0 20px;
        }
        .footer-content {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .footer-col {
            flex: 1;
            min-width: 200px;
        }
        .footer-col h4 {
            color: #fff;
            margin-bottom: 14px;
            font-size: 1.05rem;
            letter-spacing: 0.3px;
        }
        .footer-col p {
            font-size: 0.9rem;
            line-height: 1.6;
            color: #b0b0b0;
        }
        .social-links {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }
        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            color: #ddd;
            font-size: 1rem;
            transition: var(--transition);
            text-decoration: none;
        }
        .social-links a:hover {
            background: var(--accent);
            color: #1a1f1c;
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(240, 165, 0, 0.35);
        }
        .footer-col i {
            margin-right: 8px;
            color: var(--accent);
        }
        .copyright {
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
            font-size: 0.85rem;
            color: #999;
        }

        /* ─── RESPONSIVE ──────────────────────── */
        @media (max-width: 900px) {
            .service-card {
                min-width: calc(50% - 12px);
            }
            .hero-slider-section .slider-container {
                height: 380px;
            }
            .hero-overlay h1 {
                font-size: 2rem;
            }
            .hero-overlay p {
                font-size: 1rem;
            }
        }

        @media (max-width: 640px) {
            .hamburger {
                display: flex;
            }
            .nav-links {
                position: fixed;
                top: 0;
                right: -100%;
                width: 270px;
                height: 100vh;
                background: #fff;
                flex-direction: column;
                padding: 90px 30px 40px;
                gap: 1.8rem;
                box-shadow: -4px 0 24px rgba(0, 0, 0, 0.12);
                transition: right 0.35s ease;
                z-index: 999;
            }
            .nav-links.open {
                right: 0;
            }
            .service-card {
                min-width: 85%;
            }
            .services-track {
                gap: 14px;
            }
            .hero-slider-section .slider-container {
                height: 300px;
            }
            .hero-overlay h1 {
                font-size: 1.5rem;
            }
            .slider-btn {
                width: 34px;
                height: 34px;
                font-size: 1rem;
            }
            .prev-slide {
                left: 8px;
            }
            .next-slide {
                right: 8px;
            }
            .footer-content {
                flex-direction: column;
                gap: 28px;
            }
            .notice-list li {
                flex-direction: column;
                gap: 6px;
            }
            .notice-date {
                margin-left: 0;
                align-self: flex-start;
            }
        }
    </style>
</head>
<body>

    <header>
        <nav>
            <div class="logo">Muyonkoma<span>Dev</span></div>
            <div class="hamburger" id="hamburgerIcon">
                <span></span><span></span><span></span>
            </div>
            <ul class="nav-links" id="navMenu">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#auth-section">Login / Signup</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Slider Section -->
    <section class="hero-slider-section" id="home">
        <div class="slider-container">
            <div class="hero-slides" id="heroSlides">
                <div class="hero-slide" style="background-image: linear-gradient(0deg, rgba(0,0,0,0.5), rgba(0,0,0,0.4)), url('https://picsum.photos/id/20/1600/600');">
                    <div class="hero-overlay">
                        <h1>Building Brighter Futures</h1>
                        <p>Education, safety, health — united for community growth.</p>
                    </div>
                </div>
                <div class="hero-slide" style="background-image: linear-gradient(0deg, rgba(0,0,0,0.5), rgba(0,0,0,0.4)), url('https://picsum.photos/id/42/1600/600');">
                    <div class="hero-overlay">
                        <h1>Protect Every Child</h1>
                        <p>Report abuse, create safe spaces, nurture young minds.</p>
                    </div>
                </div>
                <div class="hero-slide" style="background-image: linear-gradient(0deg, rgba(0,0,0,0.5), rgba(0,0,0,0.4)), url('https://picsum.photos/id/164/1600/600');">
                    <div class="hero-overlay">
                        <h1>Community Health First</h1>
                        <p>Wellness campaigns & accessible healthcare awareness.</p>
                    </div>
                </div>
            </div>
            <button class="slider-btn prev-slide" id="heroPrev">&#10094;</button>
            <button class="slider-btn next-slide" id="heroNext">&#10095;</button>
            <div class="slide-dots" id="heroDots"></div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section">
        <div class="container">
            <h2>About Us</h2>
            <p style="text-align:center; max-width:800px; margin:1rem auto;">
                We are a non-profit initiative focused on improving living standards in our community.
                Our mission is to build schools, protect children, and create a safe, thriving environment for all.
            </p>

            <!-- NOTICE BOARD -->
            <div class="notice-board">
                <h3><i class="fas fa-bullhorn"></i> Notice Board</h3>
                <ul class="notice-list">
                    <li>
                        <i class="far fa-calendar-alt"></i>
                        <strong>School Volunteer Drive:</strong> Join us to help construct new classrooms.
                        <span class="notice-date">May 20-25</span>
                    </li>
                    <li>
                        <i class="fas fa-shield-alt"></i>
                        <strong>Child Safety Workshop:</strong> Community training on reporting abuse.
                        <span class="notice-date">June 5, 2025</span>
                    </li>
                    <li>
                        <i class="fas fa-heartbeat"></i>
                        <strong>Free Health Camp:</strong> Basic checkups & hygiene awareness.
                        <span class="notice-date">Every last Saturday</span>
                    </li>
                    <li>
                        <i class="fas fa-hand-holding-heart"></i>
                        <strong>Fundraiser for Educational Materials:</strong> Support underprivileged children.
                        <span class="notice-date">Ongoing</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- SERVICES SECTION -->
    <section id="services" class="section">
        <div class="container">
            <h2>Our Services</h2>
            <div class="services-slider-wrapper">
                <div class="services-controls">
                    <button class="services-prev" aria-label="Previous services">&#10094;</button>
                    <button class="services-next" aria-label="Next services">&#10095;</button>
                </div>
                <div class="services-slider" id="servicesSlider">
                    <div class="services-track" id="servicesTrack">
                        <!-- Service card 1 -->
                        <div class="service-card">
                            <h3>🏫 Build Schools &amp; Child Support</h3>
                            <p>We help construct schools to ensure every child has access to quality education and a supportive learning environment.</p>
                            <div class="card-slider" data-autoplay="true">
                                <div class="card-slides">
                                    <img src="https://picsum.photos/id/104/400/200" alt="New school building">
                                    <img src="https://picsum.photos/id/159/400/200" alt="Classroom support">
                                </div>
                                <button class="card-prev">&#10094;</button>
                                <button class="card-next">&#10095;</button>
                                <div class="card-dots"></div>
                            </div>
                        </div>
                        <!-- Service card 2 -->
                        <div class="service-card">
                            <h3>🧒 Child Protection &amp; Safety</h3>
                            <p>We work to prevent child abuse and create safe spaces where every child can grow, learn, and thrive without fear.</p>
                            <div class="card-slider" data-autoplay="true">
                                <div class="card-slides">
                                    <img src="https://picsum.photos/id/132/400/200" alt="Child safety initiative">
                                    <img src="https://picsum.photos/id/276/400/200" alt="Child support program">
                                </div>
                                <button class="card-prev">&#10094;</button>
                                <button class="card-next">&#10095;</button>
                                <div class="card-dots"></div>
                            </div>
                        </div>
                        <!-- Service card 3 -->
                        <div class="service-card">
                            <h3>❤️ Community Health</h3>
                            <p>We provide basic healthcare awareness and support to improve community well-being and promote healthy living.</p>
                            <div class="card-slider" data-autoplay="true">
                                <div class="card-slides">
                                    <img src="https://picsum.photos/id/116/400/200" alt="Health checkup camp">
                                    <img src="https://picsum.photos/id/438/400/200" alt="Hospital bed concept">
                                </div>
                                <button class="card-prev">&#10094;</button>
                                <button class="card-next">&#10095;</button>
                                <div class="card-dots"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- LOGIN / SIGNUP SECTION (PHP integrated) -->
    <section id="auth-section" class="section">
        <div class="container">
            <h2>Login / Signup</h2>
            <p style="text-align:center; max-width:500px; margin:0 auto 2rem; color: var(--text-light);">
                Join our community to stay updated, volunteer, or support our initiatives.
            </p>
            <div class="auth-wrapper">
                <div class="auth-tabs">
                    <button class="auth-tab active" id="loginTabBtn">Login</button>
                    <button class="auth-tab" id="signupTabBtn">Signup</button>
                </div>
                <div class="auth-form-container">
                    <!-- Login Form -->
                    <form class="auth-form" id="loginForm" method="POST" action="login.php">
                        <label for="loginEmail">Email Address</label>
                        <input type="email" id="loginEmail" name="loginEmail" placeholder="you@example.com" required>
                        <label for="loginPassword">Password</label>
                        <input type="password" id="loginPassword" name="loginPassword" placeholder="Enter your password" required minlength="6">
                        <div class="forgot-link">
                            <a href="#" id="forgotPasswordLink">Forgot password?</a>
                        </div>
                        <button type="submit">Login</button>
                        <p class="auth-message <?php echo isset($_SESSION['success']) ? 'success' : (isset($_SESSION['error']) ? 'error' : ''); ?>" id="loginMessage" aria-live="polite">
                            <?php
                                $msg = '';
                                $cls = '';
                                if (isset($_SESSION['success'])) {
                                    $msg = $_SESSION['success'];
                                    $cls = 'success';
                                    unset($_SESSION['success']);
                                } elseif (isset($_SESSION['error'])) {
                                    $msg = $_SESSION['error'];
                                    $cls = 'error';
                                    unset($_SESSION['error']);
                                }
                                echo htmlspecialchars($msg);
                            ?>
                        </p>
                    </form>

                    <!-- Signup Form -->
                    <form class="auth-form hidden" id="signupForm" method="POST" action="signup.php">
                        <label for="signupName">Full Name</label>
                        <input type="text" id="signupName" name="signupName" placeholder="Your full name" required>
                        <label for="signupEmail">Email Address</label>
                        <input type="email" id="signupEmail" name="signupEmail" placeholder="you@example.com" required>
                        <label for="signupPassword">Password</label>
                        <input type="password" id="signupPassword" name="signupPassword" placeholder="Create a password (min 6 chars)" required minlength="6">
                        <label for="signupConfirm">Confirm Password</label>
                        <input type="password" id="signupConfirm" name="signupConfirm" placeholder="Re-enter your password" required minlength="6">
                        <button type="submit">Create Account</button>
                        <p class="auth-message <?php echo isset($_SESSION['success']) ? 'success' : (isset($_SESSION['error']) ? 'error' : ''); ?>" id="signupMessage" aria-live="polite">
                            <?php
                                $msg = '';
                                $cls = '';
                                if (isset($_SESSION['success'])) {
                                    $msg = $_SESSION['success'];
                                    $cls = 'success';
                                    unset($_SESSION['success']);
                                } elseif (isset($_SESSION['error'])) {
                                    $msg = $_SESSION['error'];
                                    $cls = 'error';
                                    unset($_SESSION['error']);
                                }
                                echo htmlspecialchars($msg);
                            ?>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-col">
                    <h4>Muyonkoma Dev Project</h4>
                    <p>Empowering communities through education, protection, and wellness.</p>
                </div>
                <div class="footer-col">
                    <h4>Connect with Us</h4>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" aria-label="Youtube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Location</h4>
                    <p><i class="fas fa-map-marker-alt"></i> lusaka province, Zambia</p>
                    <p><i class="fas fa-envelope"></i> hello@mukoyomadev.org</p>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2026 Muyonkoma Development Project | All Rights Reserved</p>
            </div>
        </div>
    </footer>

    <script>
        (function() {
            // ─── HAMBURGER MENU ──────────────────
            const hamburger = document.getElementById('hamburgerIcon');
            const navMenu = document.getElementById('navMenu');
            if (hamburger && navMenu) {
                hamburger.addEventListener('click', () => {
                    hamburger.classList.toggle('active');
                    navMenu.classList.toggle('open');
                });
                navMenu.querySelectorAll('a').forEach(link => {
                    link.addEventListener('click', () => {
                        hamburger.classList.remove('active');
                        navMenu.classList.remove('open');
                    });
                });
            }

            // ─── HERO SLIDER ────────────────────
            const heroSlides = document.getElementById('heroSlides');
            const heroPrev = document.getElementById('heroPrev');
            const heroNext = document.getElementById('heroNext');
            const heroDotsContainer = document.getElementById('heroDots');
            if (heroSlides && heroPrev && heroNext && heroDotsContainer) {
                const slides = heroSlides.querySelectorAll('.hero-slide');
                const totalHeroSlides = slides.length;
                let heroIndex = 0;
                let heroInterval;
                heroDotsContainer.innerHTML = '';
                for (let i = 0; i < totalHeroSlides; i++) {
                    const dot = document.createElement('span');
                    dot.dataset.index = i;
                    if (i === 0) dot.classList.add('active');
                    dot.addEventListener('click', () => goToHeroSlide(i));
                    heroDotsContainer.appendChild(dot);
                }
                const heroDots = heroDotsContainer.querySelectorAll('span');
                function updateHeroSlide() {
                    heroSlides.style.transform = `translateX(-${heroIndex * 100}%)`;
                    heroDots.forEach(d => d.classList.remove('active'));
                    if (heroDots[heroIndex]) heroDots[heroIndex].classList.add('active');
                }
                function goToHeroSlide(index) {
                    heroIndex = index;
                    updateHeroSlide();
                    resetHeroAuto();
                }
                function nextHeroSlide() {
                    heroIndex = (heroIndex + 1) % totalHeroSlides;
                    updateHeroSlide();
                }
                function prevHeroSlide() {
                    heroIndex = (heroIndex - 1 + totalHeroSlides) % totalHeroSlides;
                    updateHeroSlide();
                }
                function startHeroAuto() {
                    heroInterval = setInterval(nextHeroSlide, 4500);
                }
                function resetHeroAuto() {
                    clearInterval(heroInterval);
                    startHeroAuto();
                }
                heroNext.addEventListener('click', () => {
                    nextHeroSlide();
                    resetHeroAuto();
                });
                heroPrev.addEventListener('click', () => {
                    prevHeroSlide();
                    resetHeroAuto();
                });
                startHeroAuto();
            }

            // ─── SERVICES OUTER SLIDER ──────────
            const servicesTrack = document.getElementById('servicesTrack');
            const servicesPrev = document.querySelector('.services-prev');
            const servicesNext = document.querySelector('.services-next');
            if (servicesTrack && servicesPrev && servicesNext) {
                const serviceCards = servicesTrack.querySelectorAll('.service-card');
                let serviceIndex = 0;
                const totalServiceCards = serviceCards.length;
                function getCardsPerView() {
                    const w = window.innerWidth;
                    if (w <= 640) return 1;
                    if (w <= 900) return 2;
                    return 3;
                }
                function updateServiceSlider() {
                    const cardsPerView = getCardsPerView();
                    const cardWidth = servicesTrack.children[0]?.offsetWidth || 320;
                    const gap = 24;
                    const offset = serviceIndex * (cardWidth + gap);
                    servicesTrack.style.transform = `translateX(-${offset}px)`;
                    const maxIndex = Math.max(0, totalServiceCards - cardsPerView);
                    servicesPrev.style.opacity = serviceIndex === 0 ? '0.4' : '1';
                    servicesPrev.style.pointerEvents = serviceIndex === 0 ? 'none' : 'auto';
                    servicesNext.style.opacity = serviceIndex >= maxIndex ? '0.4' : '1';
                    servicesNext.style.pointerEvents = serviceIndex >= maxIndex ? 'none' : 'auto';
                }
                servicesNext.addEventListener('click', () => {
                    const cardsPerView = getCardsPerView();
                    const maxIndex = Math.max(0, totalServiceCards - cardsPerView);
                    if (serviceIndex < maxIndex) {
                        serviceIndex++;
                        updateServiceSlider();
                    }
                });
                servicesPrev.addEventListener('click', () => {
                    if (serviceIndex > 0) {
                        serviceIndex--;
                        updateServiceSlider();
                    }
                });
                window.addEventListener('resize', updateServiceSlider);
                updateServiceSlider();
            }

            // ─── CARD-INNER SLIDERS ──────────────
            document.querySelectorAll('.card-slider').forEach(cardSlider => {
                const slidesContainer = cardSlider.querySelector('.card-slides');
                const prevBtn = cardSlider.querySelector('.card-prev');
                const nextBtn = cardSlider.querySelector('.card-next');
                const dotsContainer = cardSlider.querySelector('.card-dots');
                if (!slidesContainer || !prevBtn || !nextBtn || !dotsContainer) return;
                const imgs = slidesContainer.querySelectorAll('img');
                const total = imgs.length;
                let idx = 0;
                let autoInterval;
                const autoplayEnabled = cardSlider.dataset.autoplay === 'true';
                dotsContainer.innerHTML = '';
                for (let i = 0; i < total; i++) {
                    const dot = document.createElement('span');
                    dot.dataset.index = i;
                    if (i === 0) dot.classList.add('active');
                    dot.addEventListener('click', () => goToCardSlide(i));
                    dotsContainer.appendChild(dot);
                }
                const dots = dotsContainer.querySelectorAll('span');
                function updateCardSlide() {
                    slidesContainer.style.transform = `translateX(-${idx * 100}%)`;
                    dots.forEach(d => d.classList.remove('active'));
                    if (dots[idx]) dots[idx].classList.add('active');
                }
                function goToCardSlide(i) {
                    idx = i;
                    updateCardSlide();
                    resetCardAuto();
                }
                function nextCardSlide() {
                    idx = (idx + 1) % total;
                    updateCardSlide();
                }
                function prevCardSlide() {
                    idx = (idx - 1 + total) % total;
                    updateCardSlide();
                }
                function startCardAuto() {
                    if (autoplayEnabled && total > 1) {
                        autoInterval = setInterval(nextCardSlide, 3500);
                    }
                }
                function resetCardAuto() {
                    clearInterval(autoInterval);
                    startCardAuto();
                }
                nextBtn.addEventListener('click', () => {
                    nextCardSlide();
                    resetCardAuto();
                });
                prevBtn.addEventListener('click', () => {
                    prevCardSlide();
                    resetCardAuto();
                });
                startCardAuto();
            });

            // ─── LOGIN / SIGNUP TAB SWITCHING ────
            const loginTabBtn = document.getElementById('loginTabBtn');
            const signupTabBtn = document.getElementById('signupTabBtn');
            const loginForm = document.getElementById('loginForm');
            const signupForm = document.getElementById('signupForm');
            if (loginTabBtn && signupTabBtn && loginForm && signupForm) {
                loginTabBtn.addEventListener('click', () => {
                    loginTabBtn.classList.add('active');
                    signupTabBtn.classList.remove('active');
                    loginForm.classList.remove('hidden');
                    signupForm.classList.add('hidden');
                    // Clear any messages when switching
                    const loginMsg = document.getElementById('loginMessage');
                    const signupMsg = document.getElementById('signupMessage');
                    if (loginMsg) loginMsg.textContent = '';
                    if (signupMsg) signupMsg.textContent = '';
                });
                signupTabBtn.addEventListener('click', () => {
                    signupTabBtn.classList.add('active');
                    loginTabBtn.classList.remove('active');
                    signupForm.classList.remove('hidden');
                    loginForm.classList.add('hidden');
                    const loginMsg = document.getElementById('loginMessage');
                    const signupMsg = document.getElementById('signupMessage');
                    if (loginMsg) loginMsg.textContent = '';
                    if (signupMsg) signupMsg.textContent = '';
                });
            }

            // Forgot password link (demo)
            const forgotLink = document.getElementById('forgotPasswordLink');
            const loginMessage = document.getElementById('loginMessage');
            if (forgotLink && loginMessage) {
                forgotLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    loginMessage.textContent = '📧 Password reset link sent to your email (demo).';
                    loginMessage.className = 'auth-message success';
                });
            }
        })();
    </script>
</body>
</html>