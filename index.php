<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ExamPro — Online Examination System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    <link rel="stylesheet" href="project.css">

    <style>
        /* ── Reset & base ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Poppins', sans-serif; color: #1a1a2e; overflow-x: hidden; }

        /* ── CSS Variables matching existing purple/violet theme ── */
        :root {
            --purple:      #6a0dad;
            --purple-dark: #4a007d;
            --violet:      #ee82ee;
            --violet-light:#f3e5ff;
            --white:       #ffffff;
            --gray-light:  #f8f4ff;
            --gray:        #6b6b8a;
            --dark:        #1a1a2e;
            --shadow:      0 4px 24px rgba(106,13,173,0.12);
            --shadow-lg:   0 12px 48px rgba(106,13,173,0.2);
            --radius:      12px;
            --transition:  all 0.3s ease;
        }

        /* ── Navbar ── */
        .navbar-wrapper {
            position: fixed; top: 0; left: 0; width: 100%; z-index: 1000;
            background: rgba(106,13,173,0.97);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.2);
            transition: var(--transition);
        }
        .navbar-inner {
            max-width: 1200px; margin: 0 auto;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 24px; height: 68px;
        }
        .logo-wrap { display: flex; align-items: center; gap: 10px; }
        .logo-icon {
            width: 40px; height: 40px; background: var(--violet);
            border-radius: 10px; display: flex; align-items: center; justify-content: center;
            font-size: 20px; font-weight: 900; color: var(--purple-dark);
        }
        .logo-text { color: white; font-size: 1.4rem; font-weight: 800; letter-spacing: -0.5px; }
        .logo-text span { color: var(--violet); }

        .nav-menu { display: flex; align-items: center; gap: 8px; }
        .nav-menu a {
            color: rgba(255,255,255,0.85); font-size: 14px; font-weight: 500;
            padding: 8px 16px; border-radius: 8px; transition: var(--transition);
            text-decoration: none;
        }
        .nav-menu a:hover { color: white; background: rgba(255,255,255,0.1); }
        .nav-menu .btn-login {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            color: white; padding: 8px 20px;
            border-radius: 8px; font-weight: 600; font-size: 14px;
            cursor: pointer; transition: var(--transition); text-decoration: none;
        }
        .nav-menu .btn-login:hover { background: white; color: var(--purple); }
        .nav-menu .btn-signup {
            background: var(--violet); color: var(--purple-dark);
            padding: 8px 22px; border-radius: 8px;
            font-weight: 700; font-size: 14px; border: none;
            cursor: pointer; transition: var(--transition); text-decoration: none;
        }
        .nav-menu .btn-signup:hover { background: white; transform: translateY(-1px); box-shadow: 0 4px 16px rgba(0,0,0,0.2); }

        /* Hamburger */
        .hamburger { display: none; flex-direction: column; gap: 5px; cursor: pointer; padding: 4px; }
        .hamburger span { display: block; width: 24px; height: 2px; background: white; border-radius: 2px; transition: var(--transition); }
        .hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
        .hamburger.open span:nth-child(2) { opacity: 0; }
        .hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

        /* Mobile menu */
        .mobile-menu {
            display: none; flex-direction: column; gap: 4px;
            padding: 12px 24px 20px;
            background: rgba(106,13,173,0.98);
        }
        .mobile-menu.open { display: flex; }
        .mobile-menu a, .mobile-menu button {
            color: white; font-size: 15px; font-weight: 500;
            padding: 12px 16px; border-radius: 8px;
            background: none; border: none; cursor: pointer;
            text-align: left; font-family: 'Poppins', sans-serif;
            text-decoration: none; transition: var(--transition);
        }
        .mobile-menu a:hover { background: rgba(255,255,255,0.1); }
        .mobile-menu .m-signup { background: var(--violet); color: var(--purple-dark); font-weight: 700; text-align: center; }

        /* ── Hero Section ── */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, #3d006e 0%, #6a0dad 45%, #8b00d4 70%, #c060f0 100%);
            display: flex; align-items: center;
            padding-top: 68px; position: relative; overflow: hidden;
        }
        /* Decorative circles */
        .hero::before {
            content: ''; position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(238,130,238,0.15) 0%, transparent 70%);
            top: -100px; right: -100px; border-radius: 50%;
            animation: float 8s ease-in-out infinite;
        }
        .hero::after {
            content: ''; position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
            bottom: -80px; left: -80px; border-radius: 50%;
            animation: float 10s ease-in-out infinite reverse;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px) scale(1); }
            50%       { transform: translateY(-30px) scale(1.05); }
        }

        .hero-inner {
            max-width: 1200px; margin: 0 auto;
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 60px; align-items: center;
            padding: 60px 24px; position: relative; z-index: 1;
        }
        .hero-text { animation: slideInLeft 0.8s ease both; }
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-40px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.25);
            color: white; font-size: 13px; font-weight: 600;
            padding: 6px 16px; border-radius: 30px; margin-bottom: 24px;
            backdrop-filter: blur(8px);
        }
        .hero-badge i { color: var(--violet); font-size: 16px; }
        .hero-title {
            font-size: clamp(2.2rem, 5vw, 3.8rem);
            font-weight: 900; color: white; line-height: 1.1;
            margin-bottom: 20px; letter-spacing: -1px;
        }
        .hero-title span {
            color: var(--violet);
            text-shadow: 0 0 40px rgba(238,130,238,0.5);
        }
        .hero-subtitle {
            font-size: 1.05rem; color: rgba(255,255,255,0.8);
            line-height: 1.7; margin-bottom: 36px; max-width: 480px;
        }
        .hero-buttons { display: flex; gap: 14px; flex-wrap: wrap; }
        .btn-hero-primary {
            background: white; color: var(--purple);
            padding: 14px 32px; border-radius: 10px;
            font-size: 15px; font-weight: 700; border: none;
            cursor: pointer; transition: var(--transition);
            text-decoration: none; display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-hero-primary:hover { background: var(--violet); color: var(--purple-dark); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.2); }
        .btn-hero-secondary {
            background: transparent; color: white;
            padding: 14px 32px; border-radius: 10px;
            font-size: 15px; font-weight: 600;
            border: 2px solid rgba(255,255,255,0.4);
            cursor: pointer; transition: var(--transition);
            text-decoration: none; display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-hero-secondary:hover { background: rgba(255,255,255,0.12); border-color: white; transform: translateY(-2px); }

        /* Hero stats */
        .hero-stats {
            display: flex; gap: 28px; margin-top: 44px; flex-wrap: wrap;
        }
        .stat-item { text-align: left; }
        .stat-num { font-size: 1.8rem; font-weight: 800; color: white; line-height: 1; }
        .stat-label { font-size: 12px; color: rgba(255,255,255,0.65); font-weight: 500; margin-top: 2px; }
        .stat-sep { width: 1px; background: rgba(255,255,255,0.2); align-self: stretch; }

        /* Hero image side */
        .hero-visual { display: flex; justify-content: center; align-items: center; animation: slideInRight 0.8s ease 0.2s both; }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(40px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        .hero-card-wrap { position: relative; }
        .hero-main-card {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 24px; padding: 36px;
            backdrop-filter: blur(16px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 360px; width: 100%;
        }
        .exam-icon-big { font-size: 64px; margin-bottom: 16px; display: block; text-align: center; }
        .hero-card-title { color: white; font-size: 1.3rem; font-weight: 700; text-align: center; margin-bottom: 8px; }
        .hero-card-sub { color: rgba(255,255,255,0.7); font-size: 13px; text-align: center; margin-bottom: 24px; }
        .progress-demo { margin-bottom: 16px; }
        .progress-label { display: flex; justify-content: space-between; color: rgba(255,255,255,0.8); font-size: 12.5px; margin-bottom: 6px; font-weight: 500; }
        .progress-bar { height: 8px; background: rgba(255,255,255,0.15); border-radius: 10px; overflow: hidden; }
        .progress-fill { height: 100%; border-radius: 10px; background: linear-gradient(90deg, var(--violet), #ff99ff); transition: width 1.5s ease; }
        .floating-badge {
            position: absolute; padding: 10px 16px;
            background: white; border-radius: 12px;
            box-shadow: var(--shadow-lg); font-size: 13px; font-weight: 600;
            color: var(--dark); display: flex; align-items: center; gap: 8px;
            animation: floatBadge 4s ease-in-out infinite;
        }
        @keyframes floatBadge {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-8px); }
        }
        .badge-1 { top: -16px; right: -20px; animation-delay: 0s; }
        .badge-2 { bottom: -16px; left: -20px; animation-delay: 1.5s; }
        .badge-dot { width: 10px; height: 10px; border-radius: 50%; }
        .dot-green  { background: #22c55e; }
        .dot-purple { background: var(--violet); }

        /* ── Section base ── */
        .section { padding: 90px 24px; }
        .section-inner { max-width: 1200px; margin: 0 auto; }
        .section-tag {
            display: inline-block; background: var(--violet-light); color: var(--purple);
            font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px;
            padding: 6px 16px; border-radius: 30px; margin-bottom: 14px;
        }
        .section-title { font-size: clamp(1.8rem, 4vw, 2.8rem); font-weight: 800; color: var(--dark); line-height: 1.2; margin-bottom: 14px; }
        .section-title span { color: var(--purple); }
        .section-sub { font-size: 1rem; color: var(--gray); max-width: 540px; line-height: 1.7; }
        .text-center { text-align: center; }
        .text-center .section-sub { margin: 0 auto; }

        /* ── Features ── */
        .features-bg { background: var(--gray-light); }
        .features-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px; margin-top: 52px;
        }
        .feature-card {
            background: white; border-radius: var(--radius);
            padding: 32px 28px; border: 1px solid rgba(106,13,173,0.08);
            box-shadow: var(--shadow); transition: var(--transition);
            position: relative; overflow: hidden;
        }
        .feature-card::before {
            content: ''; position: absolute; top: 0; left: 0;
            width: 4px; height: 0; background: var(--purple);
            border-radius: 0 0 4px 4px; transition: height 0.3s ease;
        }
        .feature-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); }
        .feature-card:hover::before { height: 100%; }
        .feature-icon {
            width: 56px; height: 56px; background: var(--violet-light);
            border-radius: 14px; display: flex; align-items: center; justify-content: center;
            font-size: 26px; margin-bottom: 20px; transition: var(--transition);
        }
        .feature-card:hover .feature-icon { background: var(--purple); }
        .feature-card:hover .feature-icon i { color: white !important; }
        .feature-icon i { color: var(--purple); font-size: 26px; }
        .feature-title { font-size: 1.05rem; font-weight: 700; color: var(--dark); margin-bottom: 10px; }
        .feature-desc { font-size: 14px; color: var(--gray); line-height: 1.65; }

        /* ── How it works ── */
        .steps-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 32px; margin-top: 52px; position: relative;
        }
        .step-card { text-align: center; padding: 0 12px; }
        .step-number {
            width: 60px; height: 60px; background: var(--purple);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; font-weight: 800; color: white;
            margin: 0 auto 20px; position: relative; z-index: 1;
            box-shadow: 0 4px 20px rgba(106,13,173,0.4);
        }
        .step-connector {
            position: absolute; top: 30px; left: calc(50% + 48px);
            width: calc(100% - 96px); height: 2px;
            background: linear-gradient(90deg, var(--violet), var(--violet-light));
            display: none;
        }
        .step-title { font-size: 1rem; font-weight: 700; color: var(--dark); margin-bottom: 8px; }
        .step-desc { font-size: 13.5px; color: var(--gray); line-height: 1.6; }

        /* ── Portals Section ── */
        .portals-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px; margin-top: 52px;
        }
        .portal-card {
            border-radius: 20px; padding: 40px 32px; text-align: center;
            position: relative; overflow: hidden; transition: var(--transition);
            cursor: pointer;
        }
        .portal-card:hover { transform: translateY(-8px); box-shadow: var(--shadow-lg); }
        .portal-card.admin-card {
            background: linear-gradient(135deg, #4a007d, #6a0dad);
            border: 1px solid rgba(255,255,255,0.1);
        }
        .portal-card.student-card {
            background: linear-gradient(135deg, #7b0fc4, #a040e0);
            border: 1px solid rgba(255,255,255,0.1);
        }
        .portal-card.guest-card {
            background: white;
            border: 2px solid rgba(106,13,173,0.15);
        }
        .portal-card::after {
            content: ''; position: absolute; width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
            top: -60px; right: -60px; border-radius: 50%;
        }
        .portal-emoji { font-size: 56px; margin-bottom: 20px; display: block; }
        .portal-title { font-size: 1.4rem; font-weight: 800; margin-bottom: 10px; }
        .portal-title.light { color: white; }
        .portal-title.dark  { color: var(--dark); }
        .portal-desc { font-size: 14px; line-height: 1.6; margin-bottom: 28px; }
        .portal-desc.light { color: rgba(255,255,255,0.75); }
        .portal-desc.dark  { color: var(--gray); }
        .portal-features { margin-bottom: 28px; text-align: left; }
        .portal-features li {
            font-size: 13.5px; padding: 5px 0;
            display: flex; align-items: center; gap: 8px;
        }
        .portal-features li.light { color: rgba(255,255,255,0.85); }
        .portal-features li.dark  { color: var(--gray); }
        .portal-features li i { color: var(--violet); font-size: 16px; flex-shrink: 0; }
        .portal-features li.dark i { color: var(--purple); }
        .btn-portal {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%; padding: 13px 24px; border-radius: 10px;
            font-size: 14.5px; font-weight: 700; border: none;
            cursor: pointer; transition: var(--transition); text-decoration: none;
        }
        .btn-portal.light { background: white; color: var(--purple); }
        .btn-portal.light:hover { background: var(--violet); }
        .btn-portal.dark  { background: var(--purple); color: white; }
        .btn-portal.dark:hover  { background: var(--purple-dark); transform: translateY(-1px); }

        /* ── Stats Banner ── */
        .stats-banner {
            background: linear-gradient(135deg, #4a007d 0%, #8b00d4 100%);
            padding: 60px 24px;
        }
        .stats-banner-inner {
            max-width: 1100px; margin: 0 auto;
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }
        .banner-stat { text-align: center; }
        .banner-num { font-size: clamp(2rem, 4vw, 3rem); font-weight: 900; color: white; line-height: 1; }
        .banner-num span { color: var(--violet); }
        .banner-label { font-size: 13px; color: rgba(255,255,255,0.7); margin-top: 6px; font-weight: 500; }

        /* ── Testimonials ── */
        .testimonials-bg { background: var(--gray-light); }
        .testimonials-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px; margin-top: 52px;
        }
        .testimonial-card {
            background: white; border-radius: var(--radius); padding: 28px;
            border: 1px solid rgba(106,13,173,0.08);
            box-shadow: var(--shadow); transition: var(--transition);
        }
        .testimonial-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); }
        .testimonial-stars { color: #f59e0b; font-size: 16px; margin-bottom: 14px; letter-spacing: 2px; }
        .testimonial-text { font-size: 14px; color: var(--gray); line-height: 1.7; margin-bottom: 20px; font-style: italic; }
        .testimonial-author { display: flex; align-items: center; gap: 12px; }
        .author-avatar {
            width: 44px; height: 44px; border-radius: 50%;
            background: linear-gradient(135deg, var(--purple), var(--violet));
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 16px; flex-shrink: 0;
        }
        .author-name { font-weight: 700; font-size: 14px; color: var(--dark); }
        .author-role { font-size: 12px; color: var(--gray); }

        /* ── Footer ── */
        footer {
            background: #1a0030; color: white; padding: 60px 24px 0;
        }
        .footer-inner {
            max-width: 1200px; margin: 0 auto;
            display: grid; grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
        }
        .footer-brand .logo-text { font-size: 1.5rem; }
        .footer-brand p { color: rgba(255,255,255,0.55); font-size: 14px; line-height: 1.7; margin: 14px 0 20px; max-width: 260px; }
        .footer-social { display: flex; gap: 10px; }
        .social-btn {
            width: 38px; height: 38px; border-radius: 10px;
            background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; justify-content: center;
            color: rgba(255,255,255,0.7); font-size: 18px;
            transition: var(--transition); text-decoration: none;
        }
        .social-btn:hover { background: var(--purple); color: white; border-color: var(--purple); }
        .footer-col h4 { font-size: 14px; font-weight: 700; color: white; margin-bottom: 18px; text-transform: uppercase; letter-spacing: 1px; }
        .footer-col ul li { margin-bottom: 10px; }
        .footer-col ul li a { color: rgba(255,255,255,0.55); font-size: 14px; text-decoration: none; transition: var(--transition); display: flex; align-items: center; gap: 6px; }
        .footer-col ul li a:hover { color: var(--violet); }
        .footer-col ul li a i { font-size: 14px; }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.08);
            padding: 20px 0; margin-top: 50px; text-align: center;
            color: rgba(255,255,255,0.4); font-size: 13px;
        }

        /* ── Scroll to top ── */
        .scroll-top {
            position: fixed; bottom: 28px; right: 28px; z-index: 999;
            width: 46px; height: 46px; background: var(--purple); color: white;
            border: none; border-radius: 12px; font-size: 20px;
            cursor: pointer; box-shadow: var(--shadow-lg);
            display: none; align-items: center; justify-content: center;
            transition: var(--transition);
        }
        .scroll-top:hover { background: var(--purple-dark); transform: translateY(-2px); }
        .scroll-top.visible { display: flex; }

        /* ── Reveal animation ── */
        .reveal { opacity: 0; transform: translateY(30px); transition: opacity 0.6s ease, transform 0.6s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }
        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.2s; }
        .reveal-delay-3 { transition-delay: 0.3s; }
        .reveal-delay-4 { transition-delay: 0.4s; }

        /* ── Responsive ── */
        @media (max-width: 900px) {
            .hero-inner { grid-template-columns: 1fr; gap: 40px; text-align: center; }
            .hero-subtitle { margin: 0 auto 36px; }
            .hero-buttons { justify-content: center; }
            .hero-stats { justify-content: center; }
            .hero-visual { display: none; }
            .footer-inner { grid-template-columns: 1fr 1fr; gap: 32px; }
            .stats-banner-inner { grid-template-columns: 1fr 1fr; }
            .step-connector { display: none; }
        }
        @media (max-width: 640px) {
            .section { padding: 60px 20px; }
            .navbar-inner { height: 60px; }
            .nav-menu { display: none; }
            .hamburger { display: flex; }
            .footer-inner { grid-template-columns: 1fr; }
            .stats-banner-inner { grid-template-columns: 1fr 1fr; gap: 24px; }
            .hero-buttons { flex-direction: column; align-items: center; }
            .btn-hero-primary, .btn-hero-secondary { width: 100%; max-width: 280px; justify-content: center; }
        }
    </style>
</head>
<body>

<!-- ── Navbar ── -->
<div class="navbar-wrapper" id="navbar">
    <div class="navbar-inner">
        <div class="logo-wrap">
            <div class="logo-icon">E</div>
            <span class="logo-text">Exam<span>Pro</span></span>
        </div>
        <nav class="nav-menu">
            <a href="#features">Features</a>
            <a href="#how-it-works">How it works</a>
            <a href="#portals">Portals</a>
            <a href="login.php" class="btn-login">Log In</a>
            <a href="signup.php" class="btn-signup">Get Started</a>
        </nav>
        <div class="hamburger" id="hamburger" onclick="toggleMenu()">
            <span></span><span></span><span></span>
        </div>
    </div>
    <div class="mobile-menu" id="mobileMenu">
        <a href="#features" onclick="closeMenu()">Features</a>
        <a href="#how-it-works" onclick="closeMenu()">How it works</a>
        <a href="#portals" onclick="closeMenu()">Portals</a>
        <a href="login.php">Log In</a>
        <a href="signup.php" class="m-signup">Get Started Free</a>
    </div>
</div>

<!-- ── Hero ── -->
<section class="hero" id="home">
    <div class="hero-inner">
        <div class="hero-text">
            <div class="hero-badge">
                <i class='bx bx-shield-quarter'></i>
                Secure &amp; Reliable Examination Platform
            </div>
            <h1 class="hero-title">
                The Smarter Way<br>to Run <span>Online Exams</span>
            </h1>
            <p class="hero-subtitle">
                A complete online examination system for students and administrators.
                Create exams, manage questions, monitor results — all in one place.
            </p>
            <div class="hero-buttons">
                <a href="signup.php" class="btn-hero-primary">
                    <i class='bx bx-rocket'></i> Start for Free
                </a>
                <a href="login.php" class="btn-hero-secondary">
                    <i class='bx bx-log-in'></i> Sign In
                </a>
            </div>
            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-num">500+</div>
                    <div class="stat-label">Students</div>
                </div>
                <div class="stat-sep"></div>
                <div class="stat-item">
                    <div class="stat-num">120+</div>
                    <div class="stat-label">Exams Created</div>
                </div>
                <div class="stat-sep"></div>
                <div class="stat-item">
                    <div class="stat-num">98%</div>
                    <div class="stat-label">Uptime</div>
                </div>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-card-wrap">
                <div class="floating-badge badge-1">
                    <div class="badge-dot dot-green"></div>
                    Exam in progress
                </div>
                <div class="hero-main-card">
                    <span class="exam-icon-big">📝</span>
                    <div class="hero-card-title">Mathematics Final Exam</div>
                    <div class="hero-card-sub">32 questions · 90 minutes</div>
                    <div class="progress-demo">
                        <div class="progress-label"><span>Question 18 of 32</span><span>56%</span></div>
                        <div class="progress-bar"><div class="progress-fill" style="width:56%"></div></div>
                    </div>
                    <div class="progress-demo">
                        <div class="progress-label"><span>Time remaining</span><span>42:00</span></div>
                        <div class="progress-bar"><div class="progress-fill" style="width:47%;background:linear-gradient(90deg,#22c55e,#86efac)"></div></div>
                    </div>
                </div>
                <div class="floating-badge badge-2">
                    <div class="badge-dot dot-purple"></div>
                    Result: 87% &nbsp;✅
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Features ── -->
<section class="section features-bg" id="features">
    <div class="section-inner">
        <div class="text-center reveal">
            <span class="section-tag">Why ExamPro</span>
            <h2 class="section-title">Everything you need for <span>online examinations</span></h2>
            <p class="section-sub">A powerful platform designed to make examination management easy, secure, and reliable for everyone.</p>
        </div>
        <div class="features-grid">
            <div class="feature-card reveal reveal-delay-1">
                <div class="feature-icon"><i class='bx bx-shield-check'></i></div>
                <div class="feature-title">Secure Exam Environment</div>
                <div class="feature-desc">Anti-cheating measures, time limits, and session monitoring keep every examination fair and trustworthy.</div>
            </div>
            <div class="feature-card reveal reveal-delay-2">
                <div class="feature-icon"><i class='bx bx-time-five'></i></div>
                <div class="feature-title">Timed Examinations</div>
                <div class="feature-desc">Set custom time limits for each exam. Students see a live countdown and are auto-submitted when time runs out.</div>
            </div>
            <div class="feature-card reveal reveal-delay-3">
                <div class="feature-icon"><i class='bx bx-bar-chart-alt-2'></i></div>
                <div class="feature-title">Instant Results & Analytics</div>
                <div class="feature-desc">Automatic grading delivers results immediately after submission. Admins get detailed performance reports.</div>
            </div>
            <div class="feature-card reveal reveal-delay-1">
                <div class="feature-icon"><i class='bx bx-question-mark'></i></div>
                <div class="feature-title">Question Bank</div>
                <div class="feature-desc">Build and organise a rich library of questions. Reuse questions across multiple exams and courses.</div>
            </div>
            <div class="feature-card reveal reveal-delay-2">
                <div class="feature-icon"><i class='bx bx-user-check'></i></div>
                <div class="feature-title">Student Management</div>
                <div class="feature-desc">Register students, assign them to courses, and track their progress across all examinations.</div>
            </div>
            <div class="feature-card reveal reveal-delay-3">
                <div class="feature-icon"><i class='bx bx-mobile'></i></div>
                <div class="feature-title">Works on Any Device</div>
                <div class="feature-desc">Fully responsive design ensures students can take exams on desktop, tablet, or smartphone.</div>
            </div>
        </div>
    </div>
</section>

<!-- ── How it works ── -->
<section class="section" id="how-it-works">
    <div class="section-inner">
        <div class="text-center reveal">
            <span class="section-tag">The Process</span>
            <h2 class="section-title">Up and running in <span>4 simple steps</span></h2>
            <p class="section-sub">From registration to results — the whole process is straightforward for both admins and students.</p>
        </div>
        <div class="steps-grid">
            <div class="step-card reveal reveal-delay-1">
                <div class="step-number">1</div>
                <div class="step-title">Register Your Account</div>
                <div class="step-desc">Sign up as a student or admin in seconds. Fill in your basic details and choose your role.</div>
            </div>
            <div class="step-card reveal reveal-delay-2">
                <div class="step-number">2</div>
                <div class="step-title">Set Up Courses & Exams</div>
                <div class="step-desc">Admins create courses, upload questions, and schedule examinations for enrolled students.</div>
            </div>
            <div class="step-card reveal reveal-delay-3">
                <div class="step-number">3</div>
                <div class="step-title">Take the Examination</div>
                <div class="step-desc">Students log in, access their assigned exams, and complete them within the set time limit.</div>
            </div>
            <div class="step-card reveal reveal-delay-4">
                <div class="step-number">4</div>
                <div class="step-title">View Results Instantly</div>
                <div class="step-desc">Scores are calculated automatically and results are available to students and admins right away.</div>
            </div>
        </div>
    </div>
</section>

<!-- ── Stats Banner ── -->
<div class="stats-banner">
    <div class="stats-banner-inner">
        <div class="banner-stat reveal">
            <div class="banner-num">500<span>+</span></div>
            <div class="banner-label">Registered Students</div>
        </div>
        <div class="banner-stat reveal reveal-delay-1">
            <div class="banner-num">120<span>+</span></div>
            <div class="banner-label">Exams Conducted</div>
        </div>
        <div class="banner-stat reveal reveal-delay-2">
            <div class="banner-num">98<span>%</span></div>
            <div class="banner-label">Platform Uptime</div>
        </div>
        <div class="banner-stat reveal reveal-delay-3">
            <div class="banner-num">10<span>+</span></div>
            <div class="banner-label">Courses Available</div>
        </div>
    </div>
</div>

<!-- ── Portals ── -->
<section class="section" id="portals">
    <div class="section-inner">
        <div class="text-center reveal">
            <span class="section-tag">Access Portals</span>
            <h2 class="section-title">Choose your <span>portal</span></h2>
            <p class="section-sub">Different entry points for students and administrators, each with a tailored experience.</p>
        </div>
        <div class="portals-grid">

            <!-- Admin Portal -->
            <div class="portal-card admin-card reveal reveal-delay-1" onclick="window.location='admin/index.php'">
                <span class="portal-emoji">👑</span>
                <div class="portal-title light">Admin Portal</div>
                <div class="portal-desc light">Full control over the examination system. Manage users, questions, courses and review all results.</div>
                <ul class="portal-features">
                    <li class="light"><i class='bx bx-check-circle'></i> Manage students &amp; users</li>
                    <li class="light"><i class='bx bx-check-circle'></i> Create &amp; schedule exams</li>
                    <li class="light"><i class='bx bx-check-circle'></i> Question bank management</li>
                    <li class="light"><i class='bx bx-check-circle'></i> Monitor results &amp; reports</li>
                </ul>
                <a href="admin/index.php" class="btn-portal light" onclick="event.stopPropagation()">
                    Admin Login <i class='bx bx-right-arrow-alt'></i>
                </a>
            </div>

            <!-- Student Portal -->
            <div class="portal-card student-card reveal reveal-delay-2" onclick="window.location='student/index.php'">
                <span class="portal-emoji">👨‍🎓</span>
                <div class="portal-title light">Student Portal</div>
                <div class="portal-desc light">Access your assigned exams, view your results, and track your academic performance.</div>
                <ul class="portal-features">
                    <li class="light"><i class='bx bx-check-circle'></i> Take assigned exams</li>
                    <li class="light"><i class='bx bx-check-circle'></i> View instant results</li>
                    <li class="light"><i class='bx bx-check-circle'></i> Track exam history</li>
                    <li class="light"><i class='bx bx-check-circle'></i> Review your answers</li>
                </ul>
                <a href="student/index.php" class="btn-portal light" onclick="event.stopPropagation()">
                    Student Login <i class='bx bx-right-arrow-alt'></i>
                </a>
            </div>

            <!-- New Student -->
            <div class="portal-card guest-card reveal reveal-delay-3" onclick="window.location='signup.php'">
                <span class="portal-emoji">✨</span>
                <div class="portal-title dark">New Here?</div>
                <div class="portal-desc dark">Create your student account in under a minute and get access to all your assigned examinations.</div>
                <ul class="portal-features">
                    <li class="dark"><i class='bx bx-check-circle'></i> Free registration</li>
                    <li class="dark"><i class='bx bx-check-circle'></i> Instant account access</li>
                    <li class="dark"><i class='bx bx-check-circle'></i> Secure &amp; private</li>
                    <li class="dark"><i class='bx bx-check-circle'></i> Works on all devices</li>
                </ul>
                <a href="signup.php" class="btn-portal dark" onclick="event.stopPropagation()">
                    Register Now <i class='bx bx-right-arrow-alt'></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ── Testimonials ── -->
<section class="section testimonials-bg">
    <div class="section-inner">
        <div class="text-center reveal">
            <span class="section-tag">Testimonials</span>
            <h2 class="section-title">What users are <span>saying</span></h2>
        </div>
        <div class="testimonials-grid">
            <div class="testimonial-card reveal reveal-delay-1">
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"The platform is so easy to use. I registered, logged in, and my exam was right there waiting for me. Results came back instantly — no stress!"</p>
                <div class="testimonial-author">
                    <div class="author-avatar">M</div>
                    <div>
                        <div class="author-name">Marie N.</div>
                        <div class="author-role">3rd Year Student</div>
                    </div>
                </div>
            </div>
            <div class="testimonial-card reveal reveal-delay-2">
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"As an admin, managing exams used to take hours. Now I can create a full question bank and schedule an exam in minutes. The dashboard is excellent."</p>
                <div class="testimonial-author">
                    <div class="author-avatar">J</div>
                    <div>
                        <div class="author-name">Jean-Paul K.</div>
                        <div class="author-role">System Administrator</div>
                    </div>
                </div>
            </div>
            <div class="testimonial-card reveal reveal-delay-3">
                <div class="testimonial-stars">★★★★☆</div>
                <p class="testimonial-text">"I was nervous about online exams but the timer and progress bar made everything clear. I always knew exactly where I was and how much time I had left."</p>
                <div class="testimonial-author">
                    <div class="author-avatar">A</div>
                    <div>
                        <div class="author-name">Aline T.</div>
                        <div class="author-role">Final Year Student</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── CTA ── -->
<section class="section" style="background:linear-gradient(135deg,#4a007d,#8b00d4);text-align:center;">
    <div class="section-inner reveal">
        <span class="section-tag" style="background:rgba(255,255,255,0.15);color:white;">Get Started Today</span>
        <h2 class="section-title" style="color:white;margin-top:8px;">Ready to take your<br><span style="color:var(--violet)">first online exam?</span></h2>
        <p class="section-sub" style="color:rgba(255,255,255,0.75);margin:0 auto 36px;">Join hundreds of students already using ExamPro. Registration takes less than a minute.</p>
        <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
            <a href="signup.php" class="btn-hero-primary"><i class='bx bx-user-plus'></i> Create Account</a>
            <a href="login.php"  class="btn-hero-secondary"><i class='bx bx-log-in'></i> Sign In</a>
        </div>
    </div>
</section>

<!-- ── Footer ── -->
<footer>
    <div class="footer-inner">
        <div class="footer-brand">
            <div class="logo-wrap" style="margin-bottom:0">
                <div class="logo-icon">E</div>
                <span class="logo-text">Exam<span>Pro</span></span>
            </div>
            <p>A complete online examination system built for students and administrators. Secure, simple, and reliable.</p>
            <div class="footer-social">
                <a href="#" class="social-btn"><i class='bx bxl-facebook'></i></a>
                <a href="#" class="social-btn"><i class='bx bxl-twitter'></i></a>
                <a href="#" class="social-btn"><i class='bx bxl-instagram'></i></a>
            </div>
        </div>
        <div class="footer-col">
            <h4>Platform</h4>
            <ul>
                <li><a href="#features"><i class='bx bx-chevron-right'></i> Features</a></li>
                <li><a href="#how-it-works"><i class='bx bx-chevron-right'></i> How it Works</a></li>
                <li><a href="#portals"><i class='bx bx-chevron-right'></i> Portals</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Portals</h4>
            <ul>
                <li><a href="admin/index.php"><i class='bx bx-chevron-right'></i> Admin Login</a></li>
                <li><a href="student/index.php"><i class='bx bx-chevron-right'></i> Student Login</a></li>
                <li><a href="login.php"><i class='bx bx-chevron-right'></i> General Login</a></li>
                <li><a href="signup.php"><i class='bx bx-chevron-right'></i> Register</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Contact</h4>
            <ul>
                <li><a href="#"><i class='bx bx-envelope'></i> info@exampro.cm</a></li>
                <li><a href="#"><i class='bx bx-phone'></i> +237 600 000 000</a></li>
                <li><a href="#"><i class='bx bx-map'></i> Yaoundé, Cameroon</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> ExamPro — Online Examination System. All rights reserved.</p>
    </div>
</footer>

<!-- Scroll to top -->
<button class="scroll-top" id="scrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})">
    <i class='bx bx-chevron-up'></i>
</button>

<script>
    // ── Navbar scroll effect
    window.addEventListener('scroll', () => {
        const nb = document.getElementById('navbar');
        if (window.scrollY > 50) nb.style.boxShadow = '0 4px 30px rgba(0,0,0,0.3)';
        else nb.style.boxShadow = '0 2px 20px rgba(0,0,0,0.2)';

        // Scroll top button
        const btn = document.getElementById('scrollTop');
        btn.classList.toggle('visible', window.scrollY > 400);
    });

    // ── Mobile menu
    function toggleMenu() {
        const h = document.getElementById('hamburger');
        const m = document.getElementById('mobileMenu');
        h.classList.toggle('open');
        m.classList.toggle('open');
    }
    function closeMenu() {
        document.getElementById('hamburger').classList.remove('open');
        document.getElementById('mobileMenu').classList.remove('open');
    }

    // ── Smooth anchor scrolling with offset for fixed navbar
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            const target = document.querySelector(a.getAttribute('href'));
            if (target) {
                e.preventDefault();
                const top = target.getBoundingClientRect().top + window.scrollY - 80;
                window.scrollTo({ top, behavior: 'smooth' });
                closeMenu();
            }
        });
    });

    // ── Scroll reveal
    const reveals = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    reveals.forEach(el => observer.observe(el));

    // ── Animate progress bars when card is visible
    const cardObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.querySelectorAll('.progress-fill').forEach(bar => {
                    bar.style.width = bar.style.width; // trigger reflow
                });
            }
        });
    });
    document.querySelectorAll('.hero-main-card').forEach(c => cardObserver.observe(c));
</script>
</body>
</html>
