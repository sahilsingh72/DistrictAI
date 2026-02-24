<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Training Initiative - District Digital Transformation</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary-blue: #0066FF;
            --deep-blue: #0A1F44;
            --sky-blue: #00B4D8;
            --ice-blue: #E8F4F8;
            --white: #FFFFFF;
            --light-gray: #F5F7FA;
            --text-dark: #1a1a2e;
            --accent-orange: #FF6B35;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
            overflow-x: hidden;
            background: var(--white);
        }

        /* Navigation */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid rgba(0, 102, 255, 0.1);
            z-index: 1000;
            transition: all 0.3s ease;
        }

        nav.scrolled {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.08);
        }

        .nav-container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.3rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--sky-blue) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
            z-index: 1001;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            list-style: none;
        }

        .nav-links a {
            color: var(--deep-blue);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            position: relative;
            padding: 5px 0;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-blue), var(--sky-blue));
            transition: width 0.3s ease;
            border-radius: 2px;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-links a:hover {
            color: var(--primary-blue);
        }

        /* Mobile Menu Toggle */
        .menu-toggle {
            display: none;
            flex-direction: column;
            cursor: pointer;
            z-index: 1001;
        }

        .menu-toggle span {
            width: 25px;
            height: 3px;
            background: var(--primary-blue);
            margin: 3px 0;
            transition: 0.3s;
            border-radius: 3px;
        }

        .menu-toggle.active span:nth-child(1) {
            transform: rotate(-45deg) translate(-5px, 6px);
        }

        .menu-toggle.active span:nth-child(2) {
            opacity: 0;
        }

        .menu-toggle.active span:nth-child(3) {
            transform: rotate(45deg) translate(-5px, -6px);
        }

        /* Hero Section */
        #hero {
            position: relative;
            min-height: 100vh;
            background:
                radial-gradient(circle at 20% 30%, rgba(0, 102, 255, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(0, 180, 216, 0.15) 0%, transparent 50%),
                linear-gradient(135deg, #f8fafc 0%, #e8f4f8 50%, #dbeafe 100%);
            display: flex;
            align-items: center;
            padding: 120px 20px 60px;
            overflow: hidden;
        }

        #hero::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%230066FF' fill-opacity='0.02'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 1;
            z-index: 1;
        }

        .hero-container {
            position: relative;
            z-index: 10;
            max-width: 1300px;
            margin: 0 auto;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .hero-content {
            text-align: left;
            animation: fadeInLeft 1s ease-out;
        }

        .hero-content h1 {
            font-size: clamp(2rem, 5vw, 4rem);
            font-weight: 800;
            margin-bottom: 20px;
            letter-spacing: -2px;
            color: var(--deep-blue);
            line-height: 1.1;
            animation: fadeInUp 1s ease-out 0.3s both;
        }

        .hero-content h1 .highlight {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--sky-blue) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            display: inline-block;
        }

        .hero-content p {
            font-size: clamp(1rem, 2vw, 1.3rem);
            margin-bottom: 30px;
            color: #475569;
            font-weight: 400;
            animation: fadeInUp 1s ease-out 0.5s both;
            line-height: 1.8;
            max-width: 550px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            animation: fadeInUp 1s ease-out 0.7s both;
        }

        .cta-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 35px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--sky-blue) 100%);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 40px rgba(0, 102, 255, 0.3);
            position: relative;
            overflow: hidden;
        }

        .cta-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s;
        }

        .cta-button:hover::before {
            left: 100%;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 50px rgba(0, 102, 255, 0.4);
        }

        .cta-button.secondary {
            background: white;
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
            box-shadow: 0 5px 20px rgba(0, 102, 255, 0.1);
        }

        .cta-button.secondary:hover {
            background: var(--primary-blue);
            color: white;
            box-shadow: 0 10px 40px rgba(0, 102, 255, 0.3);
        }

        /* Floating Image Section */
        .hero-image-container {
            position: relative;
            animation: fadeInRight 1s ease-out 0.5s both;
        }

        .hero-image-wrapper {
            position: relative;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
        }

        .hero-image {
            width: 100%;
            max-width: 550px;
            height: auto;
            border-radius: 30px;
           
        }

        /* Shadow Blobs */
        .shadow-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.6;
            animation: blobFloat 8s ease-in-out infinite;
            z-index: 1;
        }

        .shadow-blob-1 {
            width: 300px;
            height: 300px;
            background: linear-gradient(135deg, rgba(0, 102, 255, 0.4) 0%, rgba(0, 180, 216, 0.4) 100%);
            top: -80px;
            right: -80px;
        }

        .shadow-blob-2 {
            width: 250px;
            height: 250px;
            background: linear-gradient(135deg, rgba(0, 180, 216, 0.3) 0%, rgba(99, 102, 241, 0.3) 100%);
            bottom: -60px;
            left: -60px;
            animation-delay: 2s;
        }

        .shadow-blob-3 {
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(255, 107, 53, 0.3) 0%, transparent 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: 4s;
        }

        @keyframes blobFloat {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            33% {
                transform: translate(30px, -30px) scale(1.1);
            }
            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }
        }

        /* Floating Elements */
        .floating-element {
            position: absolute;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--sky-blue) 100%);
            border-radius: 15px;
            opacity: 0.1;
            animation: floatElement 10s ease-in-out infinite;
        }

        .floating-element-1 {
            top: 10%;
            right: 10%;
        }

        .floating-element-2 {
            bottom: 20%;
            left: 5%;
            animation-delay: 3s;
            width: 80px;
            height: 80px;
        }

        .floating-element-3 {
            top: 60%;
            right: 15%;
            animation-delay: 6s;
            width: 50px;
            height: 50px;
            border-radius: 50%;
        }

        @keyframes floatElement {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-30px) rotate(180deg);
            }
        }

        /* Section Styles */
        .section {
            padding: 80px 20px;
            position: relative;
        }

        .container {
            max-width: 1300px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            font-size: clamp(2rem, 5vw, 3.2rem);
            font-weight: 800;
            color: var(--deep-blue);
            margin-bottom: 15px;
            position: relative;
            letter-spacing: -1px;
        }

        .section-title::before {
            content: attr(data-text);
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            top: 0;
            z-index: -1;
            opacity: 0.05;
            font-size: clamp(3rem, 8vw, 5rem);
            font-weight: 900;
            white-space: nowrap;
        }

        .section-subtitle {
            text-align: center;
            font-size: clamp(1rem, 2vw, 1.2rem);
            color: #64748b;
            margin-bottom: 50px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            padding: 0 15px;
        }

        /* About Section */
        #about {
            background: linear-gradient(180deg, var(--white) 0%, var(--ice-blue) 100%);
            overflow: hidden;
        }

        #about::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(0, 102, 255, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            top: -150px;
            right: -150px;
            pointer-events: none;
        }

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .about-text {
            position: relative;
        }

        .about-text h3 {
            color: var(--primary-blue);
            font-size: clamp(1.5rem, 4vw, 2.2rem);
            margin-bottom: 20px;
            font-weight: 800;
            line-height: 1.2;
        }

        .about-text p {
            margin-bottom: 15px;
            color: #475569;
            font-size: clamp(1rem, 2vw, 1.15rem);
            line-height: 1.8;
        }

        .about-image {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--sky-blue) 100%);
            padding: 40px;
            border-radius: 30px;
            box-shadow:
                0 20px 60px rgba(0, 102, 255, 0.3),
                inset 0 0 0 1px rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .about-image::before {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.2) 0%, transparent 70%);
            border-radius: 50%;
            top: -50px;
            right: -50px;
            animation: pulse 4s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.1);
                opacity: 0.8;
            }
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            position: relative;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 20px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .stat-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.25);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        .stat-number {
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 900;
            color: white;
            margin-bottom: 10px;
            font-family: 'Space Mono', monospace;
        }

        .stat-label {
            color: rgba(255, 255, 255, 0.95);
            font-size: clamp(0.9rem, 2vw, 1rem);
            font-weight: 600;
        }

        /* ====== IMPROVED FEATURES SECTION FOR LARGE SCREENS ====== */
        #features {
            background: var(--white);
            position: relative;
        }

        #features::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(0, 180, 216, 0.06) 0%, transparent 70%);
            border-radius: 50%;
            bottom: -80px;
            left: -80px;
            pointer-events: none;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 35px;
            margin-top: 60px;
            position: relative;
        }

        .feature-card {
            background: white;
            padding: 45px 35px;
            border-radius: 30px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 2px solid rgba(0, 102, 255, 0.08);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 102, 255, 0.03) 0%, rgba(0, 180, 216, 0.03) 100%);
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .feature-card::after {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--sky-blue) 100%);
            border-radius: 30px;
            opacity: 0;
            z-index: -1;
            transition: opacity 0.5s ease;
        }

        .feature-card:hover::before {
            opacity: 1;
        }

        .feature-card:hover::after {
            opacity: 1;
        }

        .feature-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 60px rgba(0, 102, 255, 0.2);
            border-color: transparent;
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, rgba(0, 102, 255, 0.1) 0%, rgba(0, 180, 216, 0.1) 100%);
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--primary-blue);
            margin-bottom: 25px;
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
        }

        .feature-icon svg {
            transition: all 0.5s ease;
            stroke: var(--primary-blue);
        }

        .feature-card:hover .feature-icon {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--sky-blue) 100%);
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 15px 40px rgba(0, 102, 255, 0.3);
        }

        .feature-card:hover .feature-icon svg {
            stroke: white;
            transform: scale(1.05);
        }

        .feature-card h3 {
            color: var(--deep-blue);
            font-size: clamp(1.3rem, 2vw, 1.7rem);
            margin-bottom: 15px;
            font-weight: 700;
            line-height: 1.3;
        }

        .feature-card p {
            color: #64748b;
            line-height: 1.8;
            font-size: clamp(1rem, 1.5vw, 1.1rem);
            flex-grow: 1;
        }

        /* ====== IMPROVED BENEFITS SECTION ====== */
        #benefits {
            background: linear-gradient(180deg, var(--ice-blue) 0%, var(--white) 100%);
            position: relative;
            overflow: hidden;
        }

        #benefits::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(0, 102, 255, 0.06) 0%, transparent 70%);
            border-radius: 50%;
            top: 50%;
            right: -120px;
            transform: translateY(-50%);
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 35px;
            margin-top: 50px;
            position: relative;
        }

        .benefit-item {
            display: flex;
            gap: 25px;
            background: white;
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.05);
            transition: all 0.4s ease;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .benefit-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
            background: linear-gradient(180deg, var(--primary-blue) 0%, var(--sky-blue) 100%);
            transform: scaleY(0);
            transition: transform 0.4s ease;
        }

        .benefit-item:hover::before {
            transform: scaleY(1);
        }

        .benefit-item:hover {
            transform: translateX(10px);
            box-shadow: 0 15px 50px rgba(0, 102, 255, 0.15);
            border-color: rgba(0, 102, 255, 0.1);
        }

        .benefit-icon {
            min-width: 70px;
            height: 70px;
            background: linear-gradient(135deg, rgba(0, 102, 255, 0.1) 0%, rgba(0, 180, 216, 0.1) 100%);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-blue);
            font-size: 1.8rem;
            font-weight: 700;
            transition: all 0.4s ease;
        }

        .benefit-icon svg {
            transition: all 0.4s ease;
        }

        .benefit-item:hover .benefit-icon {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--sky-blue) 100%);
            color: white;
            transform: rotate(360deg) scale(1.1);
        }

        .benefit-item:hover .benefit-icon svg {
            stroke: white;
        }

        .benefit-content h4 {
            color: var(--deep-blue);
            margin-bottom: 10px;
            font-size: clamp(1.2rem, 2.5vw, 1.5rem);
            font-weight: 700;
        }

        .benefit-content p {
            color: #64748b;
            line-height: 1.8;
            font-size: clamp(1rem, 2vw, 1.1rem);
        }

        /* ====== IMPROVED AUDIENCE SECTION ====== */
        #audience {
            background:
                linear-gradient(135deg, rgba(10, 31, 68, 0.95) 0%, rgba(0, 102, 255, 0.95) 100%),
                url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
            color: white;
            position: relative;
            overflow: hidden;
        }

        #audience::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            top: -150px;
            left: 50%;
            transform: translateX(-50%);
            animation: pulse 8s ease-in-out infinite;
        }

        .section-title.white {
            color: white;
        }

        .audience-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 50px;
            position: relative;
        }

        .audience-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            padding: 40px 30px;
            border-radius: 25px;
            text-align: center;
            border: 2px solid rgba(255, 255, 255, 0.15);
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .audience-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.5), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .audience-card:hover::before {
            transform: translateX(100%);
        }

        .audience-card:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .audience-card h3 {
            font-size: clamp(1.2rem, 3vw, 1.5rem);
            margin-bottom: 12px;
            font-weight: 700;
        }

        .audience-card p {
            font-size: clamp(0.95rem, 2vw, 1.05rem);
            opacity: 0.9;
            line-height: 1.7;
        }

        /* Contact Section */
        #contact {
            background: linear-gradient(135deg, var(--ice-blue) 0%, var(--white) 100%);
            position: relative;
        }

        .contact-content {
            max-width: 900px;
            margin: 0 auto;
            text-align: center;
        }

        .contact-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 35px;
            margin-top: 50px;
        }

        .contact-card {
            background: white;
            padding: 40px 30px;
            border-radius: 25px;
            box-shadow:
                0 10px 40px rgba(0, 0, 0, 0.08),
                inset 0 -2px 0 rgba(0, 102, 255, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(0, 102, 255, 0.08);
            position: relative;
            overflow: hidden;
        }

        .contact-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 102, 255, 0.05) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .contact-card:hover::before {
            opacity: 1;
        }

        .contact-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 60px rgba(0, 102, 255, 0.15);
            border-color: var(--primary-blue);
        }

        .contact-card h4 {
            color: var(--primary-blue);
            margin-bottom: 12px;
            font-size: clamp(1.2rem, 3vw, 1.5rem);
            font-weight: 700;
        }

        .contact-card p {
            color: #64748b;
            font-size: clamp(0.95rem, 2vw, 1.1rem);
            line-height: 1.7;
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, var(--deep-blue) 0%, #0d2847 100%);
            color: white;
            text-align: center;
            padding: 35px 20px;
            position: relative;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        }

        footer p {
            margin: 8px 0;
            opacity: 0.9;
            font-size: clamp(0.9rem, 2vw, 1rem);
        }

        /* Scroll Reveal Animation */
        .reveal {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s cubic-bezier(0.175, 0.885, 0.32, 1);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* ========== RESPONSIVE BREAKPOINTS ========== */

        /* Large Desktop (1400px and above) - Optimal spacing */
        @media (min-width: 1400px) {
            .features-grid,
            .benefits-grid,
            .audience-grid {
                gap: 40px;
            }

            .feature-card,
            .benefit-item,
            .audience-card {
                padding: 50px 40px;
            }
        }

        /* Standard Desktop (1200px to 1400px) */
        @media (max-width: 1399px) and (min-width: 1200px) {
            .features-grid {
                gap: 30px;
            }
        }

        /* Large Tablets and Small Desktops (1024px and below) */
        @media (max-width: 1024px) {
            .nav-container {
                padding: 15px 25px;
            }

            .nav-links {
                gap: 25px;
            }

            .hero-container {
                grid-template-columns: 1fr;
                gap: 50px;
                text-align: center;
            }

            .hero-content {
                text-align: center;
            }

            .hero-content p {
                max-width: 100%;
                margin-left: auto;
                margin-right: auto;
            }

            .hero-buttons {
                justify-content: center;
            }

            .about-content {
                gap: 40px;
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .audience-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .contact-info {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* Tablets (968px and below) */
        @media (max-width: 968px) {
            .nav-links {
                position: fixed;
                left: -100%;
                top: 70px;
                flex-direction: column;
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(20px);
                width: 100%;
                text-align: center;
                transition: 0.3s;
                box-shadow: 0 10px 27px rgba(0, 0, 0, 0.05);
                padding: 30px 0;
                gap: 20px;
            }

            .nav-links.active {
                left: 0;
            }

            .menu-toggle {
                display: flex;
            }

            #hero {
                padding: 100px 20px 50px;
            }

            .about-content {
                grid-template-columns: 1fr;
            }

            .about-image {
                order: -1;
            }

            .benefits-grid {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 60px 20px;
            }

            .shadow-blob-1,
            .shadow-blob-2,
            .shadow-blob-3 {
                width: 200px;
                height: 200px;
            }

            .floating-element {
                display: none;
            }
        }

        /* Mobile Landscape and Small Tablets (768px and below) */
        @media (max-width: 768px) {
            .features-grid {
                grid-template-columns: 1fr;
            }

            .audience-grid {
                grid-template-columns: 1fr;
            }

            .contact-info {
                grid-template-columns: 1fr;
            }

            .benefit-item {
                flex-direction: column;
                text-align: center;
            }

            .benefit-icon {
                margin: 0 auto;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* Mobile Devices (640px and below) */
        @media (max-width: 640px) {
            .logo {
                font-size: 1.1rem;
            }

            #hero {
                min-height: auto;
                padding: 90px 15px 40px;
            }

            .cta-button {
                width: 100%;
                justify-content: center;
            }

            .section {
                padding: 50px 15px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .feature-card,
            .benefit-item,
            .audience-card,
            .contact-card {
                padding: 30px 20px;
            }
        }

        /* Extra Small Mobile (480px and below) */
        @media (max-width: 480px) {
            .nav-container {
                padding: 12px 15px;
            }

            .about-image {
                padding: 25px;
            }

            .feature-icon,
            .benefit-icon {
                width: 60px;
                height: 60px;
            }
        }

        /* Extra Small Devices (360px and below) */
        @media (max-width: 360px) {
            .about-image {
                padding: 20px;
            }

            .stat-card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav>
        <div class="nav-container">
            <div class="logo">AI Training Initiative</div>
            <div class="menu-toggle" id="mobile-menu">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <ul class="nav-links" id="nav-links">
                <li><a href="#about">About</a></li>
                <li><a href="https://www.ocac.in/en" target="_blank">OCAC</a></li>
                <li><a href="#features">Features</a></li>
                <li><a href="#benefits">Benefits</a></li>
                <li><a href="#contact">Contact</a></li>
                <li>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}"
                                class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                                class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal">
                                Log in
                            </a>
                        @endauth
                    @endif
                </li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="hero">
        <div class="floating-element floating-element-1"></div>
        <div class="floating-element floating-element-2"></div>
        <div class="floating-element floating-element-3"></div>

        <div class="hero-container">
            <div class="hero-content">
                <h1>Transform Governance with <span class="highlight">AI Training</span></h1>
                <p>Empowering government officers and authorities with cutting-edge artificial intelligence skills for
                    tomorrow's digital administration.</p>
                <div class="hero-buttons">
                    <a href="#contact" class="cta-button">Join the Program</a>
                </div>
            </div>

            <div class="hero-image-container">
                <div class="shadow-blob shadow-blob-1"></div>
                <div class="shadow-blob shadow-blob-2"></div>
                <div class="shadow-blob shadow-blob-3"></div>

                <div class="hero-image-wrapper">
                    <video class="hero-image" autoplay muted loop playsinline>
                        <source src="{{ asset('assets/images/robot.webm') }}" type="video/webm">
                    </video>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section">
        <div class="container">
            <h2 class="section-title reveal" data-text="ABOUT">About the Initiative</h2>
            <p class="section-subtitle reveal">Building tomorrow's governance with AI-powered insights and innovation</p>
            <div class="about-content">
                <div class="about-text reveal">
                    <h3>Transforming Governance Through AI</h3>
                    <p>The District AI Training Initiative is a comprehensive program designed to equip government
                        officers and authorities with essential artificial intelligence knowledge and practical skills.</p>
                    <p>This forward-thinking program aims to enhance decision-making capabilities, improve public
                        service delivery, and prepare our district administration for the digital future.</p>
                    <p>Through structured learning modules, hands-on workshops, and real-world case studies,
                        participants will gain the expertise needed to implement AI solutions in governance, data
                        analysis, and administrative processes.</p>
                </div>
                <div class="about-image reveal">
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-number">500+</div>
                            <div class="stat-label">Officers Trained</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">12</div>
                            <div class="stat-label">Departments</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">40+</div>
                            <div class="stat-label">Training Hours</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">95%</div>
                            <div class="stat-label">Satisfaction Rate</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="section">
        <div class="container">
            <h2 class="section-title reveal" data-text="FEATURES">Program Features</h2>
            <p class="section-subtitle reveal">Comprehensive training designed for maximum impact and practical application</p>
            <div class="features-grid">
                <div class="feature-card reveal">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="40" height="40">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                            <line x1="10" y1="8" x2="16" y2="8"></line>
                            <line x1="10" y1="12" x2="16" y2="12"></line>
                            <line x1="10" y1="16" x2="14" y2="16"></line>
                        </svg>
                    </div>
                    <h3>Comprehensive Curriculum</h3>
                    <p>From AI fundamentals to advanced applications, covering machine learning, data analytics, natural language processing, and practical implementation strategies.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="40" height="40">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <h3>Expert Instructors</h3>
                    <p>Learn from industry professionals and academic experts with extensive experience in AI implementation and government digital transformation.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="40" height="40">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                            <line x1="8" y1="21" x2="16" y2="21"></line>
                            <line x1="12" y1="17" x2="12" y2="21"></line>
                            <polyline points="7 9 12 12 17 9"></polyline>
                        </svg>
                    </div>
                    <h3>Hands-On Practice</h3>
                    <p>Interactive workshops and practical exercises using real government datasets and scenarios to ensure immediate applicability of skills.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="40" height="40">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                        </svg>
                    </div>
                    <h3>Certification</h3>
                    <p>Receive official certification upon completion, recognized across government departments and enhancing professional credentials.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="40" height="40">
                            <path d="M17 18a5 5 0 0 0-10 0"></path>
                            <line x1="12" y1="2" x2="12" y2="9"></line>
                            <circle cx="7" cy="9" r="2"></circle>
                            <circle cx="17" cy="9" r="2"></circle>
                            <circle cx="12" cy="9" r="2"></circle>
                            <path d="M3.5 13.5a5 5 0 0 1 8.5-3.5"></path>
                            <path d="M20.5 13.5a5 5 0 0 0-8.5-3.5"></path>
                        </svg>
                    </div>
                    <h3>Collaborative Learning</h3>
                    <p>Network with peers from different departments, share insights, and build cross-functional relationships for future collaboration.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="40" height="40">
                            <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                            <line x1="12" y1="18" x2="12.01" y2="18"></line>
                        </svg>
                    </div>
                    <h3>Flexible Format</h3>
                    <p>Hybrid learning model combining in-person sessions with online modules to accommodate busy schedules and diverse learning preferences.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section id="benefits" class="section">
        <div class="container">
            <h2 class="section-title reveal" data-text="BENEFITS">Key Benefits</h2>
            <p class="section-subtitle reveal">Transform your department with AI-driven efficiency and innovation</p>
            <div class="benefits-grid">
                <div class="benefit-item reveal">
                    <div class="benefit-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" width="32" height="32">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                        </svg>
                    </div>
                    <div class="benefit-content">
                        <h4>Enhanced Efficiency</h4>
                        <p>Automate routine tasks, streamline workflows, and allocate resources more effectively using AI-powered tools and insights.</p>
                    </div>
                </div>
                <div class="benefit-item reveal">
                    <div class="benefit-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" width="32" height="32">
                            <line x1="18" y1="20" x2="18" y2="10"></line>
                            <line x1="12" y1="20" x2="12" y2="4"></line>
                            <line x1="6" y1="20" x2="6" y2="14"></line>
                        </svg>
                    </div>
                    <div class="benefit-content">
                        <h4>Data-Driven Decisions</h4>
                        <p>Leverage advanced analytics and predictive modeling to make informed decisions backed by comprehensive data analysis.</p>
                    </div>
                </div>
                <div class="benefit-item reveal">
                    <div class="benefit-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" width="32" height="32">
                            <circle cx="12" cy="12" r="10"></circle>
                            <circle cx="12" cy="12" r="6"></circle>
                            <circle cx="12" cy="12" r="2"></circle>
                        </svg>
                    </div>
                    <div class="benefit-content">
                        <h4>Improved Service Delivery</h4>
                        <p>Enhance citizen services through chatbots, intelligent systems, and personalized government interactions.</p>
                    </div>
                </div>
                <div class="benefit-item reveal">
                    <div class="benefit-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" width="32" height="32">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </div>
                    <div class="benefit-content">
                        <h4>Security & Compliance</h4>
                        <p>Understand AI ethics, data privacy regulations, and implement secure AI solutions that protect citizen information.</p>
                    </div>
                </div>
                <div class="benefit-item reveal">
                    <div class="benefit-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" width="32" height="32">
                            <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                            <path d="M2 17l10 5 10-5"></path>
                            <path d="M2 12l10 5 10-5"></path>
                        </svg>
                    </div>
                    <div class="benefit-content">
                        <h4>Innovation Culture</h4>
                        <p>Foster a culture of innovation and continuous improvement across all levels of district administration.</p>
                    </div>
                </div>
                <div class="benefit-item reveal">
                    <div class="benefit-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" width="32" height="32">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="2" y1="12" x2="22" y2="12"></line>
                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                        </svg>
                    </div>
                    <div class="benefit-content">
                        <h4>Digital Transformation</h4>
                        <p>Position the district as a leader in e-governance and digital public administration.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Target Audience Section -->
    <section id="audience" class="section">
        <div class="container">
            <h2 class="section-title white reveal" data-text="AUDIENCE">Who Should Attend</h2>
            <p class="section-subtitle reveal" style="color: rgba(255,255,255,0.9);">This program is designed for leaders and professionals across all government departments</p>
            <div class="audience-grid">
                <div class="audience-card reveal">
                    <div style="width: 70px; height: 70px; margin: 0 auto 20px; background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px); border-radius: 18px; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(255, 255, 255, 0.3);">
                        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="35" height="35">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <h3>District Officers</h3>
                    <p>Collectors, Deputy Collectors, and administrative officers overseeing district operations</p>
                </div>
                <div class="audience-card reveal">
                    <div style="width: 70px; height: 70px; margin: 0 auto 20px; background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px); border-radius: 18px; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(255, 255, 255, 0.3);">
                        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="35" height="35">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                    </div>
                    <h3>Department Heads</h3>
                    <p>Leaders from health, education, revenue, agriculture, and other key departments</p>
                </div>
                <div class="audience-card reveal">
                    <div style="width: 70px; height: 70px; margin: 0 auto 20px; background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px); border-radius: 18px; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(255, 255, 255, 0.3);">
                        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="35" height="35">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                            <line x1="8" y1="21" x2="16" y2="21"></line>
                            <line x1="12" y1="17" x2="12" y2="21"></line>
                        </svg>
                    </div>
                    <h3>IT Personnel</h3>
                    <p>Technical staff responsible for implementing and maintaining digital systems</p>
                </div>
                <div class="audience-card reveal">
                    <div style="width: 70px; height: 70px; margin: 0 auto 20px; background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px); border-radius: 18px; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(255, 255, 255, 0.3);">
                        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="35" height="35">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                    </div>
                    <h3>Policy Makers</h3>
                    <p>Officials involved in strategic planning and policy formulation at district level</p>
                </div>
                <div class="audience-card reveal">
                    <div style="width: 70px; height: 70px; margin: 0 auto 20px; background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px); border-radius: 18px; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(255, 255, 255, 0.3);">
                        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="35" height="35">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                        </svg>
                    </div>
                    <h3>Data Analysts</h3>
                    <p>Staff working with government data, statistics, and reporting systems</p>
                </div>
                <div class="audience-card reveal">
                    <div style="width: 70px; height: 70px; margin: 0 auto 20px; background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px); border-radius: 18px; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(255, 255, 255, 0.3);">
                        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="35" height="35">
                            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                        </svg>
                    </div>
                    <h3>Project Managers</h3>
                    <p>Leaders managing government schemes, programs, and development initiatives</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section">
        <div class="container">
            <h2 class="section-title reveal" data-text="CONTACT">Get Started Today</h2>
            <div class="contact-content">
                <p class="reveal" style="font-size: 1.2rem; color: #64748b; margin-bottom: 40px;">
                    Join the future of governance. Enroll in our AI Training Initiative and be part of the digital
                    transformation.
                </p>
                <div class="contact-info">
                    <div class="contact-card reveal">
                        <div
                            style="width: 60px; height: 60px; margin: 0 auto 20px; background: linear-gradient(135deg, var(--primary-blue), var(--sky-blue)); border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" width="30" height="30">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                                </path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </div>
                        <h4>Email</h4>
                        <p>help@okcl.org</p>
                    </div>
                    <div class="contact-card reveal">
                        <div
                            style="width: 60px; height: 60px; margin: 0 auto 20px; background: linear-gradient(135deg, var(--primary-blue), var(--sky-blue)); border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" width="30" height="30">
                                <path
                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                </path>
                            </svg>
                        </div>
                        <h4>Phone</h4>
                        <p>+91-6743520021</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 District AI Training Initiative. All rights reserved.</p>
        <p>Empowering Governance Through Technology, <strong> <a href="https://www.ocac.in/en" target="_blank"
                    style="color:blue ">OCAC.</a></strong></p>
    </footer>

    <!-- Scripts -->
    <script>
        const mobileMenu = document.getElementById('mobile-menu');
        const navLinks = document.getElementById('nav-links');

        mobileMenu.addEventListener('click', function () {
            mobileMenu.classList.toggle('active');
            navLinks.classList.toggle('active');
        });

        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.remove('active');
                navLinks.classList.remove('active');
            });
        });

        window.addEventListener('scroll', function () {
            const nav = document.querySelector('nav');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        function reveal() {
            const reveals = document.querySelectorAll('.reveal');

            for (let i = 0; i < reveals.length; i++) {
                const windowHeight = window.innerHeight;
                const elementTop = reveals[i].getBoundingClientRect().top;
                const elementVisible = 150;

                if (elementTop < windowHeight - elementVisible) {
                    reveals[i].classList.add('active');
                }
            }
        }

        window.addEventListener('scroll', reveal);
        window.addEventListener('load', reveal);

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>

</html>