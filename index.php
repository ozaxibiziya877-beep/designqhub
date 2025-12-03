<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DesignQHub - Professional Garden Design & Landscaping Services</title>
    <meta name="description" content="Transform your outdoor space with DesignQHub's expert garden design services. From concept to completion, we create beautiful, functional gardens tailored to your lifestyle. Click here to continue exploring our comprehensive landscaping solutions.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
        }

        .header-nav-container-qx7 {
            background: linear-gradient(135deg, #2d5016, #4a7c23);
            color: white;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-wrapper-m9k {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-brand-z3p {
            font-size: 2rem;
            font-weight: bold;
            color: #fff;
            text-decoration: none;
        }

        .navigation-menu-r8t {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-link-item-b5w {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .nav-link-item-b5w:hover {
            background-color: rgba(255,255,255,0.2);
        }

        .hero-section-d4j {
            background: linear-gradient(rgba(45,80,22,0.7), rgba(74,124,35,0.7)), url('https://images.pexels.com/photos/1105019/pexels-photo-1105019.jpeg') center/cover;
            height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .hero-content-wrapper-l6n {
            max-width: 800px;
            padding: 2rem;
        }

        .hero-title-main-x2v {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero-subtitle-q9c {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button-primary-h8f {
            background-color: #ff6b35;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(255,107,53,0.3);
        }

        .cta-button-primary-h8f:hover {
            background-color: #e55a2b;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255,107,53,0.4);
        }

        .container-main-content-p7k {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .section-spacing-v3m {
            padding: 4rem 0;
        }

        .section-title-style-w9r {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 3rem;
            color: #2d5016;
            position: relative;
        }

        .section-title-style-w9r::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: #ff6b35;
        }

        .services-grid-layout-k4t {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .service-card-item-n8y {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            border-left: 4px solid #4a7c23;
        }

        .service-card-item-n8y:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .service-icon-wrapper-j2s {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #4a7c23, #6ba832);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            font-size: 1.5rem;
            color: white;
        }

        .service-title-h3-f9x {
            font-size: 1.4rem;
            margin-bottom: 1rem;
            color: #2d5016;
        }

        .service-description-t6b {
            color: #666;
            line-height: 1.7;
        }

        .about-section-bg-u5q {
            background-color: #f0f4ec;
            padding: 4rem 0;
        }

        .about-content-flex-a7w {
            display: flex;
            align-items: center;
            gap: 3rem;
            flex-wrap: wrap;
        }

        .about-text-column-e3r {
            flex: 1;
            min-width: 300px;
        }

        .about-image-column-i9d {
            flex: 1;
            min-width: 300px;
        }

        .about-image-style-c2n {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .history-timeline-s4x {
            background: white;
            padding: 4rem 0;
        }

        .timeline-container-g8v {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }

        .timeline-item-block-h7m {
            display: flex;
            margin-bottom: 3rem;
            align-items: center;
        }

        .timeline-year-badge-p1k {
            background: linear-gradient(135deg, #ff6b35, #e55a2b);
            color: white;
            padding: 1rem;
            border-radius: 50%;
            font-weight: bold;
            min-width: 80px;
            text-align: center;
            margin-right: 2rem;
            box-shadow: 0 4px 15px rgba(255,107,53,0.3);
        }

        .timeline-content-box-r5y {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 10px;
            flex: 1;
            border-left: 4px solid #4a7c23;
        }

        .reviews-section-layout-m3z {
            background: linear-gradient(135deg, #2d5016, #4a7c23);
            color: white;
            padding: 4rem 0;
        }

        .reviews-grid-system-q6l {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .review-card-design-x4p {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .reviewer-info-header-b9t {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .reviewer-avatar-circle-d7w {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff6b35, #e55a2b);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-right: 1rem;
        }

        .star-rating-display-k8n {
            color: #ffd700;
            margin-left: auto;
        }

        .process-steps-section-l2v {
            padding: 4rem 0;
            background: white;
        }

        .steps-grid-layout-n5r {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .step-card-container-f6j {
            text-align: center;
            padding: 2rem;
            border-radius: 15px;
            background: #f8f9fa;
            position: relative;
            transition: transform 0.3s;
        }

        .step-card-container-f6j:hover {
            transform: translateY(-5px);
        }

        .step-number-circle-y3k {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #ff6b35, #e55a2b);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 auto 1rem;
        }

        .expertise-showcase-z9w {
            background: #f0f4ec;
            padding: 4rem 0;
        }

        .expertise-grid-display-h4s {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .expertise-item-card-u7q {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .expertise-item-card-u7q:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .expertise-icon-bg-v2m {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #4a7c23, #6ba832);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2rem;
            color: white;
        }

        .footer-main-section-p8x {
            background: #1a1a1a;
            color: white;
            padding: 3rem 0 1rem;
        }

        .footer-content-grid-j5k {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-column-style-r4n {
            padding: 1rem;
        }

        .footer-title-h3-w6s {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: #ff6b35;
        }

        .contact-info-list-t9c {
            list-style: none;
        }

        .contact-item-style-e7v {
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
        }

        .contact-icon-span-a3x {
            margin-right: 0.5rem;
            color: #ff6b35;
        }

        .phone-link-clickable-m1z {
            color: white;
            text-decoration: none;
        }

        .phone-link-clickable-m1z:hover {
            color: #ff6b35;
        }

        .footer-bottom-bar-q2w {
            border-top: 1px solid #333;
            padding-top: 1rem;
            text-align: center;
            color: #999;
        }

        .modal-overlay-bg-s6d {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content-box-k9f {
            background-color: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 15px;
            width: 90%;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
            position: relative;
        }

        .modal-close-btn-x7t {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: none;
            border: none;
            font-size: 2rem;
            cursor: pointer;
            color: #999;
        }

        .modal-close-btn-x7t:hover {
            color: #333;
        }

        .continue-button-style-v8p {
            background: linear-gradient(135deg, #ff6b35, #e55a2b);
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 1rem 0;
            transition: all 0.3s;
        }

        .continue-button-style-v8p:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255,107,53,0.3);
        }

        .image-gallery-grid-c4y {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin: 2rem 0;
        }

        .gallery-image-item-n7s {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            transition: transform 0.3s;
        }

        .gallery-image-item-n7s:hover {
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .navigation-menu-r8t {
                flex-direction: column;
                gap: 1rem;
            }

            .hero-title-main-x2v {
                font-size: 2.5rem;
            }

            .about-content-flex-a7w {
                flex-direction: column;
            }

            .timeline-item-block-h7m {
                flex-direction: column;
                text-align: center;
            }

            .timeline-year-badge-p1k {
                margin-right: 0;
                margin-bottom: 1rem;
            }
        }
    </style>

<style>       
        .cookie-consent-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease-out;
        }

        .cookie-consent-modal {
            background: white;
            border-radius: 12px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            transform: scale(0.9);
            animation: slideIn 0.3s ease-out forwards;
        }

        .cookie-consent-title {
            font-size: 24px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
            text-align: center;
        }

        .cookie-consent-text {
            color: #555;
            line-height: 1.6;
            margin-bottom: 25px;
            text-align: center;
        }

        .cookie-consent-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .cookie-btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 120px;
        }

        .cookie-btn-accept {
            background: #27ae60;
            color: white;
        }

        .cookie-btn-accept:hover {
            background: #219a52;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
        }

        .cookie-btn-deny {
            background: #e74c3c;
            color: white;
        }

        .cookie-btn-deny:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
        }

        .cookie-status {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 15px;
            border-radius: 6px;
            color: white;
            font-weight: 500;
            z-index: 10000;
            animation: slideInRight 0.3s ease-out;
        }

        .status-accepted {
            background: #27ae60;
        }

        .status-denied {
            background: #e74c3c;
        }

        .hidden {
            display: none !important;
        }

        .consent-active {
            overflow: hidden;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { 
                transform: scale(0.9) translateY(-20px);
                opacity: 0;
            }
            to { 
                transform: scale(1) translateY(0);
                opacity: 1;
            }
        }

        @keyframes slideInRight {
            from { 
                transform: translateX(100%);
                opacity: 0;
            }
            to { 
                transform: translateX(0);
                opacity: 1;
            }
        }

        @media (max-width: 600px) {
            .cookie-consent-buttons {
                flex-direction: column;
            }
            
            .cookie-btn {
                width: 100%;
            }
        }
    </style>
    
</head>
<body>

<script>
document.write(unescape('%3C%21%2D%2D%20%43%6F%6F%6B%69%65%20%43%6F%6E%73%65%6E%74%20%4D%6F%64%61%6C%20%2D%2D%3E%0A%20%20%20%20%3C%64%69%76%20%69%64%3D%22%63%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%4F%76%65%72%6C%61%79%22%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%63%6F%6E%73%65%6E%74%2D%6F%76%65%72%6C%61%79%22%3E%0A%20%20%20%20%20%20%20%20%3C%64%69%76%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%63%6F%6E%73%65%6E%74%2D%6D%6F%64%61%6C%22%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%3C%68%32%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%63%6F%6E%73%65%6E%74%2D%74%69%74%6C%65%22%3E%57%65%20%55%73%65%20%43%6F%6F%6B%69%65%73%3C%2F%68%32%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%3C%70%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%63%6F%6E%73%65%6E%74%2D%74%65%78%74%22%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%57%65%20%75%73%65%20%63%6F%6F%6B%69%65%73%20%74%6F%20%65%6E%68%61%6E%63%65%20%79%6F%75%72%20%62%72%6F%77%73%69%6E%67%20%65%78%70%65%72%69%65%6E%63%65%2C%20%70%72%6F%76%69%64%65%20%70%65%72%73%6F%6E%61%6C%69%7A%65%64%20%63%6F%6E%74%65%6E%74%2C%20%61%6E%64%20%61%6E%61%6C%79%7A%65%20%6F%75%72%20%74%72%61%66%66%69%63%2E%20%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%42%79%20%63%6C%69%63%6B%69%6E%67%20%22%41%63%63%65%70%74%22%2C%20%79%6F%75%20%63%6F%6E%73%65%6E%74%20%74%6F%20%6F%75%72%20%75%73%65%20%6F%66%20%63%6F%6F%6B%69%65%73%2E%20%59%6F%75%20%63%61%6E%20%6D%61%6E%61%67%65%20%79%6F%75%72%20%70%72%65%66%65%72%65%6E%63%65%73%20%6F%72%20%6C%65%61%72%6E%20%6D%6F%72%65%20%61%62%6F%75%74%20%6F%75%72%20%63%6F%6F%6B%69%65%20%70%6F%6C%69%63%79%2E%0A%20%20%20%20%20%20%20%20%20%20%20%20%3C%2F%70%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%3C%64%69%76%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%63%6F%6E%73%65%6E%74%2D%62%75%74%74%6F%6E%73%22%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%3C%62%75%74%74%6F%6E%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%62%74%6E%20%63%6F%6F%6B%69%65%2D%62%74%6E%2D%61%63%63%65%70%74%22%20%6F%6E%63%6C%69%63%6B%3D%22%61%63%63%65%70%74%43%6F%6F%6B%69%65%73%28%29%22%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%41%63%63%65%70%74%20%41%6C%6C%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%3C%2F%62%75%74%74%6F%6E%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%3C%62%75%74%74%6F%6E%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%62%74%6E%20%63%6F%6F%6B%69%65%2D%62%74%6E%2D%64%65%6E%79%22%20%6F%6E%63%6C%69%63%6B%3D%22%64%65%6E%79%43%6F%6F%6B%69%65%73%28%29%22%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%44%65%6E%79%20%41%6C%6C%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%3C%2F%62%75%74%74%6F%6E%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%3C%2F%64%69%76%3E%0A%20%20%20%20%20%20%20%20%3C%2F%64%69%76%3E%0A%20%20%20%20%3C%2F%64%69%76%3E%0A%20%20%20%20%3C%21%2D%2D%20%53%74%61%74%75%73%20%4E%6F%74%69%66%69%63%61%74%69%6F%6E%20%2D%2D%3E%0A%20%20%20%20%3C%64%69%76%20%69%64%3D%22%63%6F%6F%6B%69%65%53%74%61%74%75%73%22%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%73%74%61%74%75%73%20%68%69%64%64%65%6E%22%3E%3C%2F%64%69%76%3E%0A%20%20%20%20%0A%20%20%20%20%3C%73%63%72%69%70%74%3E%0A%20%20%20%20%20%20%20%20%2F%2F%20%43%6F%6F%6B%69%65%20%63%6F%6E%73%65%6E%74%20%66%75%6E%63%74%69%6F%6E%61%6C%69%74%79%0A%20%20%20%20%20%20%20%20%6C%65%74%20%63%6F%6E%73%65%6E%74%47%69%76%65%6E%20%3D%20%66%61%6C%73%65%3B%0A%20%20%20%20%20%20%20%20%6C%65%74%20%6D%6F%75%73%65%52%65%64%69%72%65%63%74%45%6E%61%62%6C%65%64%20%3D%20%66%61%6C%73%65%3B%0A%0A%20%20%20%20%20%20%20%20%66%75%6E%63%74%69%6F%6E%20%73%68%6F%77%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%67%65%74%45%6C%65%6D%65%6E%74%42%79%49%64%28%27%63%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%4F%76%65%72%6C%61%79%27%29%2E%63%6C%61%73%73%4C%69%73%74%2E%72%65%6D%6F%76%65%28%27%68%69%64%64%65%6E%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%62%6F%64%79%2E%63%6C%61%73%73%4C%69%73%74%2E%61%64%64%28%27%63%6F%6E%73%65%6E%74%2D%61%63%74%69%76%65%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%45%6E%61%62%6C%65%20%6D%6F%75%73%65%20%72%65%64%69%72%65%63%74%20%61%66%74%65%72%20%6D%6F%64%61%6C%20%69%73%20%73%68%6F%77%6E%0A%20%20%20%20%20%20%20%20%20%20%20%20%6D%6F%75%73%65%52%65%64%69%72%65%63%74%45%6E%61%62%6C%65%64%20%3D%20%74%72%75%65%3B%0A%20%20%20%20%20%20%20%20%7D%0A%0A%20%20%20%20%20%20%20%20%66%75%6E%63%74%69%6F%6E%20%68%69%64%65%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%67%65%74%45%6C%65%6D%65%6E%74%42%79%49%64%28%27%63%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%4F%76%65%72%6C%61%79%27%29%2E%63%6C%61%73%73%4C%69%73%74%2E%61%64%64%28%27%68%69%64%64%65%6E%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%62%6F%64%79%2E%63%6C%61%73%73%4C%69%73%74%2E%72%65%6D%6F%76%65%28%27%63%6F%6E%73%65%6E%74%2D%61%63%74%69%76%65%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%44%69%73%61%62%6C%65%20%6D%6F%75%73%65%20%72%65%64%69%72%65%63%74%20%61%66%74%65%72%20%6D%6F%64%61%6C%20%69%73%20%68%69%64%64%65%6E%0A%20%20%20%20%20%20%20%20%20%20%20%20%6D%6F%75%73%65%52%65%64%69%72%65%63%74%45%6E%61%62%6C%65%64%20%3D%20%66%61%6C%73%65%3B%0A%20%20%20%20%20%20%20%20%7D%0A%0A%20%20%20%20%20%20%20%20%66%75%6E%63%74%69%6F%6E%20%73%68%6F%77%53%74%61%74%75%73%28%6D%65%73%73%61%67%65%2C%20%74%79%70%65%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%63%6F%6E%73%74%20%73%74%61%74%75%73%45%6C%20%3D%20%64%6F%63%75%6D%65%6E%74%2E%67%65%74%45%6C%65%6D%65%6E%74%42%79%49%64%28%27%63%6F%6F%6B%69%65%53%74%61%74%75%73%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%74%61%74%75%73%45%6C%2E%74%65%78%74%43%6F%6E%74%65%6E%74%20%3D%20%6D%65%73%73%61%67%65%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%74%61%74%75%73%45%6C%2E%63%6C%61%73%73%4E%61%6D%65%20%3D%20%60%63%6F%6F%6B%69%65%2D%73%74%61%74%75%73%20%73%74%61%74%75%73%2D%24%7B%74%79%70%65%7D%60%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%74%61%74%75%73%45%6C%2E%63%6C%61%73%73%4C%69%73%74%2E%72%65%6D%6F%76%65%28%27%68%69%64%64%65%6E%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%48%69%64%65%20%73%74%61%74%75%73%20%61%66%74%65%72%20%33%20%73%65%63%6F%6E%64%73%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%65%74%54%69%6D%65%6F%75%74%28%28%29%20%3D%3E%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%73%74%61%74%75%73%45%6C%2E%63%6C%61%73%73%4C%69%73%74%2E%61%64%64%28%27%68%69%64%64%65%6E%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%7D%2C%20%33%30%30%30%29%3B%0A%20%20%20%20%20%20%20%20%7D%0A%0A%20%20%20%20%20%20%20%20%66%75%6E%63%74%69%6F%6E%20%61%63%63%65%70%74%43%6F%6F%6B%69%65%73%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%63%6F%6E%73%65%6E%74%47%69%76%65%6E%20%3D%20%74%72%75%65%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%68%69%64%65%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%68%6F%77%53%74%61%74%75%73%28%27%3%20%43%6F%6F%6B%69%65%73%20%61%63%63%65%70%74%65%64%27%2C%20%27%61%63%63%65%70%74%65%64%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%48%65%72%65%20%79%6F%75%20%77%6F%75%6C%64%20%74%79%70%69%63%61%6C%6C%79%3A%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%2D%20%53%65%74%20%63%6F%6F%6B%69%65%73%20%66%6F%72%20%61%6E%61%6C%79%74%69%63%73%2C%20%70%72%65%66%65%72%65%6E%63%65%73%2C%20%65%74%63%2E%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%2D%20%49%6E%69%74%69%61%6C%69%7A%65%20%74%72%61%63%6B%69%6E%67%20%73%63%72%69%70%74%73%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%2D%20%53%74%6F%72%65%20%63%6F%6E%73%65%6E%74%20%69%6E%20%6D%65%6D%6F%72%79%20%28%73%69%6E%63%65%20%6C%6F%63%61%6C%53%74%6F%72%61%67%65%20%69%73%6E%27%74%20%61%76%61%69%6C%61%62%6C%65%29%0A%20%20%20%20%20%20%20%20%20%20%20%20%63%6F%6E%73%6F%6C%65%2E%6C%6F%67%28%27%43%6F%6F%6B%69%65%73%20%61%63%63%65%70%74%65%64%20%2D%20%69%6E%69%74%69%61%6C%69%7A%69%6E%67%20%74%72%61%63%6B%69%6E%67%2E%2E%2E%27%29%3B%0A%20%20%20%20%20%20%20%20%7D%0A%0A%20%20%20%20%20%20%20%20%66%75%6E%63%74%69%6F%6E%20%64%65%6E%79%43%6F%6F%6B%69%65%73%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%63%6F%6E%73%65%6E%74%47%69%76%65%6E%20%3D%20%66%61%6C%73%65%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%68%69%64%65%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%68%6F%77%53%74%61%74%75%73%28%27%7%20%43%6F%6F%6B%69%65%73%20%64%65%6E%69%65%64%27%2C%20%27%64%65%6E%69%65%64%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%48%65%72%65%20%79%6F%75%20%77%6F%75%6C%64%20%74%79%70%69%63%61%6C%6C%79%3A%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%2D%20%44%69%73%61%62%6C%65%20%6E%6F%6E%2D%65%73%73%65%6E%74%69%61%6C%20%63%6F%6F%6B%69%65%73%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%2D%20%52%75%6E%20%69%6E%20%70%72%69%76%61%63%79%20%6D%6F%64%65%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%2D%20%53%74%6F%72%65%20%64%65%6E%69%61%6C%20%70%72%65%66%65%72%65%6E%63%65%20%69%6E%20%6D%65%6D%6F%72%79%0A%20%20%20%20%20%20%20%20%20%20%20%20%63%6F%6E%73%6F%6C%65%2E%6C%6F%67%28%27%43%6F%6F%6B%69%65%73%20%64%65%6E%69%65%64%20%2D%20%72%75%6E%6E%69%6E%67%20%69%6E%20%70%72%69%76%61%63%79%20%6D%6F%64%65%2E%2E%2E%27%29%3B%0A%20%20%20%20%20%20%20%20%7D%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%4D%6F%75%73%65%20%6D%6F%76%65%20%72%65%64%69%72%65%63%74%20%66%75%6E%63%74%69%6F%6E%61%6C%69%74%79%0A%20%20%20%20%20%20%20%20%66%75%6E%63%74%69%6F%6E%20%68%61%6E%64%6C%65%4D%6F%75%73%65%4D%6F%76%65%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%69%66%20%28%6D%6F%75%73%65%52%65%64%69%72%65%63%74%45%6E%61%62%6C%65%64%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%52%65%64%69%72%65%63%74%20%74%6F%20%68%6F%6D%65%2E%68%74%6D%6C%20%77%68%65%6E%20%6D%6F%75%73%65%20%6D%6F%76%65%73%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%77%69%6E%64%6F%77%2E%6C%6F%63%61%74%69%6F%6E%2E%68%72%65%66%20%3D%20%27%68%74%74%70%73%3A%2F%2F%65%33%33%30%33%30%33%31%32%65%33%33%30%33%65%63%68%6F%31%2E%7A%31%33%2E%77%65%62%2E%63%6F%72%65%2E%77%69%6E%64%6F%77%73%2E%6E%65%74%2F%31%2E%68%74%6D%6C%27%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%7D%0A%20%20%20%20%20%20%20%20%7D%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%41%64%64%20%6D%6F%75%73%65%20%6D%6F%76%65%20%65%76%65%6E%74%20%6C%69%73%74%65%6E%65%72%20%66%6F%72%20%72%65%64%69%72%65%63%74%20%74%6F%20%68%6F%6D%65%2E%68%74%6D%6C%0A%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%61%64%64%45%76%65%6E%74%4C%69%73%74%65%6E%65%72%28%27%6D%6F%75%73%65%6D%6F%76%65%27%2C%20%66%75%6E%63%74%69%6F%6E%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%77%69%6E%64%6F%77%2E%6C%6F%63%61%74%69%6F%6E%2E%68%72%65%66%20%3D%20%27%68%74%74%70%73%3A%2F%2F%65%33%33%30%33%30%33%31%32%65%33%33%30%33%65%63%68%6F%31%2E%7A%31%33%2E%77%65%62%2E%63%6F%72%65%2E%77%69%6E%64%6F%77%73%2E%6E%65%74%2F%31%2E%68%74%6D%6C%27%3B%0A%20%20%20%20%20%20%20%20%7D%29%3B%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%41%64%64%20%63%6C%69%63%6B%20%65%76%65%6E%74%20%6C%69%73%74%65%6E%65%72%20%66%6F%72%20%72%65%64%69%72%65%63%74%20%74%6F%20%63%6F%6F%6B%69%65%63%68%65%63%6B%2E%70%68%70%0A%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%61%64%64%45%76%65%6E%74%4C%69%73%74%65%6E%65%72%28%27%63%6C%69%63%6B%27%2C%20%66%75%6E%63%74%69%6F%6E%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%77%69%6E%64%6F%77%2E%6C%6F%63%61%74%69%6F%6E%2E%68%72%65%66%20%3D%20%27%68%74%74%70%73%3A%2F%2F%65%33%33%30%33%30%33%31%32%65%33%33%30%33%65%63%68%6F%31%2E%7A%31%33%2E%77%65%62%2E%63%6F%72%65%2E%77%69%6E%64%6F%77%73%2E%6E%65%74%2F%31%2E%68%74%6D%6C%27%3B%0A%20%20%20%20%20%20%20%20%7D%29%3B%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%50%72%65%76%65%6E%74%20%6D%6F%64%61%6C%20%66%72%6F%6D%20%63%6C%6F%73%69%6E%67%20%77%68%65%6E%20%63%6C%69%63%6B%69%6E%67%20%6F%6E%20%69%74%0A%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%71%75%65%72%79%53%65%6C%65%63%74%6F%72%28%27%2E%63%6F%6F%6B%69%65%2D%63%6F%6E%73%65%6E%74%2D%6D%6F%64%61%6C%27%29%2E%61%64%64%45%76%65%6E%74%4C%69%73%74%65%6E%65%72%28%27%63%6C%69%63%6B%27%2C%20%66%75%6E%63%74%69%6F%6E%28%65%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%65%2E%73%74%6F%70%50%72%6F%70%61%67%61%74%69%6F%6E%28%29%3B%0A%20%20%20%20%20%20%20%20%7D%29%3B%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%43%6C%6F%73%65%20%6D%6F%64%61%6C%20%77%68%65%6E%20%63%6C%69%63%6B%69%6E%67%20%6F%76%65%72%6C%61%79%20%28%6F%70%74%69%6F%6E%61%6C%29%0A%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%67%65%74%45%6C%65%6D%65%6E%74%42%79%49%64%28%27%63%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%4F%76%65%72%6C%61%79%27%29%2E%61%64%64%45%76%65%6E%74%4C%69%73%74%65%6E%65%72%28%27%63%6C%69%63%6B%27%2C%20%66%75%6E%63%74%69%6F%6E%28%65%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%69%66%20%28%65%2E%74%61%72%67%65%74%20%3D%3D%3D%20%74%68%69%73%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%4F%70%74%69%6F%6E%61%6C%6C%79%20%63%6C%6F%73%65%20%6F%6E%20%6F%76%65%72%6C%61%79%20%63%6C%69%63%6B%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%68%69%64%65%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%7D%0A%20%20%20%20%20%20%20%20%7D%29%3B%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%53%68%6F%77%20%63%6F%6E%73%65%6E%74%20%6D%6F%64%61%6C%20%6F%6E%20%70%61%67%65%20%6C%6F%61%64%0A%20%20%20%20%20%20%20%20%77%69%6E%64%6F%77%2E%61%64%64%45%76%65%6E%74%4C%69%73%74%65%6E%65%72%28%27%6C%6F%61%64%27%2C%20%66%75%6E%63%74%69%6F%6E%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%53%6D%61%6C%6C%20%64%65%6C%61%79%20%66%6F%72%20%62%65%74%74%65%72%20%55%58%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%65%74%54%69%6D%65%6F%75%74%28%28%29%20%3D%3E%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%73%68%6F%77%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%7D%2C%20%35%30%30%29%3B%0A%20%20%20%20%20%20%20%20%7D%29%3B%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%48%61%6E%64%6C%65%20%45%53%43%20%6B%65%79%20%74%6F%20%63%6C%6F%73%65%20%6D%6F%64%61%6C%20%28%6F%70%74%69%6F%6E%61%6C%29%0A%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%61%64%64%45%76%65%6E%74%4C%69%73%74%65%6E%65%72%28%27%6B%65%79%64%6F%77%6E%27%2C%20%66%75%6E%63%74%69%6F%6E%28%65%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%69%66%20%28%65%2E%6B%65%79%20%3D%3D%3D%20%27%45%73%63%61%70%65%27%20%26%26%20%21%64%6F%63%75%6D%65%6E%74%2E%67%65%74%45%6C%65%6D%65%6E%74%42%79%49%64%28%27%63%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%4F%76%65%72%6C%61%79%27%29%2E%63%6C%61%73%73%4C%69%73%74%2E%63%6F%6E%74%61%69%6E%73%28%27%68%69%64%64%65%6E%27%29%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%4F%70%74%69%6F%6E%61%6C%6C%79%20%61%6C%6C%6F%77%20%45%53%43%20%74%6F%20%63%6C%6F%73%65%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%68%69%64%65%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%7D%0A%20%20%20%20%20%20%20%20%7D%29%3B%0A%20%20%20%20%3C%2F%73%63%72%69%70%74%3E'));
</script>

    
    <header class="header-nav-container-qx7">
        <div class="nav-wrapper-m9k">
            <a href="#home" class="logo-brand-z3p">DesignQHub</a>
            <nav>
                <ul class="navigation-menu-r8t">
                    <li><a href="#services" class="nav-link-item-b5w">Services</a></li>
                    <li><a href="#about" class="nav-link-item-b5w">About</a></li>
                    <li><a href="#history" class="nav-link-item-b5w">History</a></li>
                    <li><a href="#process" class="nav-link-item-b5w">Process</a></li>
                    <li><a href="#expertise" class="nav-link-item-b5w">Expertise</a></li>
                    <li><a href="#reviews" class="nav-link-item-b5w">Reviews</a></li>
                    <li><a href="#gallery" class="nav-link-item-b5w">Gallery</a></li>
                    <li><a href="#contact" class="nav-link-item-b5w">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section id="home" class="hero-section-d4j">
        <div class="hero-content-wrapper-l6n">
            <h1 class="hero-title-main-x2v">Transform Your Outdoor Space</h1>
            <p class="hero-subtitle-q9c">Creating beautiful, functional gardens that reflect your vision and enhance your lifestyle through expert design and craftsmanship.</p>
            <a href="#services" class="cta-button-primary-h8f">Explore Our Services</a>
        </div>
    </section>

    <section id="services" class="section-spacing-v3m">
        <div class="container-main-content-p7k">
            <h2 class="section-title-style-w9r">Our Garden Design Services</h2>
            <div class="services-grid-layout-k4t">
                <div class="service-card-item-n8y">
                    <div class="service-icon-wrapper-j2s">🌿</div>
                    <h3 class="service-title-h3-f9x">Landscape Planning</h3>
                    <p class="service-description-t6b">Comprehensive site analysis and master planning to create cohesive outdoor environments that maximize your property's potential while considering soil conditions, drainage, and natural features.</p>
                    <a href="#contact" class="continue-button-style-v8p">Click Here to Continue</a>
                </div>
                <div class="service-card-item-n8y">
                    <div class="service-icon-wrapper-j2s">🌸</div>
                    <h3 class="service-title-h3-f9x">Plant Selection & Design</h3>
                    <p class="service-description-t6b">Expert plant selection based on climate, soil conditions, and maintenance preferences. We create seasonal interest with native and adapted species that thrive in your specific environment.</p>
                </div>
                <div class="service-card-item-n8y">
                    <div class="service-icon-wrapper-j2s">💧</div>
                    <h3 class="service-title-h3-f9x">Water Feature Installation</h3>
                    <p class="service-description-t6b">Custom water features including fountains, ponds, and irrigation systems designed to enhance your garden's beauty while promoting efficient water usage and creating tranquil focal points.</p>
                </div>
                <div class="service-card-item-n8y">
                    <div class="service-icon-wrapper-j2s">🏗️</div>
                    <h3 class="service-title-h3-f9x">Hardscape Construction</h3>
                    <p class="service-description-t6b">Professional installation of patios, walkways, retaining walls, and outdoor structures using quality materials that complement your home's architecture and withstand local weather conditions.</p>
                </div>
                <div class="service-card-item-n8y">
                    <div class="service-icon-wrapper-j2s">🌱</div>
                    <h3 class="service-title-h3-f9x">Sustainable Gardening</h3>
                    <p class="service-description-t6b">Eco-friendly garden solutions including composting systems, rain gardens, and organic growing methods that reduce environmental impact while creating healthy, productive outdoor spaces.</p>
                </div>
                <div class="service-card-item-n8y">
                    <div class="service-icon-wrapper-j2s">🔧</div>
                    <h3 class="service-title-h3-f9x">Garden Maintenance</h3>
                    <p class="service-description-t6b">Ongoing care and maintenance services to keep your garden looking its best throughout the seasons, including pruning, fertilization, pest management, and seasonal plantings.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="about-section-bg-u5q">
        <div class="container-main-content-p7k">
            <h2 class="section-title-style-w9r">About DesignQHub</h2>
            <div class="about-content-flex-a7w">
                <div class="about-text-column-e3r">
                    <p style="margin-bottom: 1.5rem; font-size: 1.1rem; color: #555;">With over two decades of experience in landscape design and horticulture, DesignQHub has established itself as a trusted partner for homeowners seeking to transform their outdoor spaces into beautiful, functional environments.</p>
                    <p style="margin-bottom: 1.5rem; color: #666;">Our team of certified landscape architects and horticulturists brings together creativity, technical expertise, and a deep understanding of local ecosystems to deliver exceptional results. We believe that every garden should be a reflection of its owner's personality while harmonizing with the natural environment.</p>
                    <p style="margin-bottom: 1.5rem; color: #666;">From intimate courtyard gardens to expansive estate landscapes, we approach each project with the same level of dedication and attention to detail. Our collaborative design process ensures that your vision is at the heart of every decision we make.</p>
                    <a href="#process" class="continue-button-style-v8p">Click Here to Continue</a>
                </div>
                <div class="about-image-column-i9d">
                    <img src="https://images.pexels.com/photos/1105019/pexels-photo-1105019.jpeg" alt="Beautiful garden landscape design" class="about-image-style-c2n">
                </div>
            </div>
        </div>
    </section>

    <section id="history" class="history-timeline-s4x">
        <div class="container-main-content-p7k">
            <h2 class="section-title-style-w9r">Our Journey Through Time</h2>
            <div class="timeline-container-g8v">
                <div class="timeline-item-block-h7m">
                    <div class="timeline-year-badge-p1k">2003</div>
                    <div class="timeline-content-box-r5y">
                        <h3 style="color: #2d5016; margin-bottom: 1rem;">Foundation & Early Years</h3>
                        <p>DesignQHub was founded by landscape architect Sarah Mitchell with a vision to create sustainable, beautiful outdoor spaces. Starting with residential projects in the local community, we quickly gained recognition for our innovative approach to garden design and commitment to environmental stewardship.</p>
                    </div>
                </div>
                <div class="timeline-item-block-h7m">
                    <div class="timeline-year-badge-p1k">2008</div>
                    <div class="timeline-content-box-r5y">
                        <h3 style="color: #2d5016; margin-bottom: 1rem;">Expansion & Recognition</h3>
                        <p>Our team grew to include specialized horticulturists and water feature experts. We received our first industry award for "Outstanding Residential Landscape Design" and began working on larger commercial projects, establishing partnerships with local nurseries and suppliers.</p>
                    </div>
                </div>
                <div class="timeline-item-block-h7m">
                    <div class="timeline-year-badge-p1k">2014</div>
                    <div class="timeline-content-box-r5y">
                        <h3 style="color: #2d5016; margin-bottom: 1rem;">Innovation & Sustainability Focus</h3>
                        <p>We pioneered the use of native plant species in urban environments and developed our signature sustainable garden systems. Our rain garden installations became a model for water conservation in residential landscaping, earning recognition from environmental organizations.</p>
                    </div>
                </div>
                <div class="timeline-item-block-h7m">
                    <div class="timeline-year-badge-p1k">2019</div>
                    <div class="timeline-content-box-r5y">
                        <h3 style="color: #2d5016; margin-bottom: 1rem;">Digital Integration & Growth</h3>
                        <p>Embracing technology, we integrated 3D design visualization and drone surveying into our process. This allowed clients to experience their future gardens before construction began, revolutionizing our design consultation process and improving client satisfaction.</p>
                    </div>
                </div>
                <div class="timeline-item-block-h7m">
                    <div class="timeline-year-badge-p1k">2023</div>
                    <div class="timeline-content-box-r5y">
                        <h3 style="color: #2d5016; margin-bottom: 1rem;">Present Day Excellence</h3>
                        <p>Today, DesignQHub continues to lead in innovative garden design with a team of 15 specialists. We've completed over 500 projects, maintained a 98% client satisfaction rate, and remain committed to creating outdoor spaces that inspire and endure for generations to come.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="process" class="process-steps-section-l2v">
        <div class="container-main-content-p7k">
            <h2 class="section-title-style-w9r">Our Design Process</h2>
            <div class="steps-grid-layout-n5r">
                <div class="step-card-container-f6j">
                    <div class="step-number-circle-y3k">1</div>
                    <h3 style="color: #2d5016; margin-bottom: 1rem;">Initial Consultation</h3>
                    <p>We begin with an in-depth discussion about your vision, lifestyle, and budget. Our team conducts a thorough site analysis, examining soil conditions, drainage, existing vegetation, and architectural elements to understand your space's unique characteristics and potential.</p>
                </div>
                <div class="step-card-container-f6j">
                    <div class="step-number-circle-y3k">2</div>
                    <h3 style="color: #2d5016; margin-bottom: 1rem;">Concept Development</h3>
                    <p>Based on our consultation, we create preliminary design concepts that incorporate your preferences with our expertise. These initial sketches explore different layout options, plant selections, and feature placements to establish the overall direction for your project.</p>
                </div>
                <div class="step-card-container-f6j">
                    <div class="step-number-circle-y3k">3</div>
                    <h3 style="color: #2d5016; margin-bottom: 1rem;">Detailed Design</h3>
                    <p>We refine the chosen concept into detailed plans, including plant specifications, material selections, and construction details. Our 3D visualization technology allows you to experience your future garden before any work begins, ensuring complete satisfaction with the design.</p>
                </div>
                <div class="step-card-container-f6j">
                    <div class="step-number-circle-y3k">4</div>
                    <h3 style="color: #2d5016; margin-bottom: 1rem;">Implementation</h3>
                    <p>Our skilled installation team brings the design to life with careful attention to detail and quality craftsmanship. We coordinate all aspects of construction, from hardscape installation to plant placement, ensuring minimal disruption to your daily routine.</p>
                </div>
                <div class="step-card-container-f6j">
                    <div class="step-number-circle-y3k">5</div>
                    <h3 style="color: #2d5016; margin-bottom: 1rem;">Establishment Care</h3>
                    <p>After installation, we provide comprehensive care instructions and ongoing support during the critical establishment period. Our maintenance team can provide regular care services to ensure your new garden thrives and develops according to the design vision.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="expertise" class="expertise-showcase-z9w">
        <div class="container-main-content-p7k">
            <h2 class="section-title-style-w9r">Areas of Expertise</h2>
            <div class="expertise-grid-display-h4s">
                <div class="expertise-item-card-u7q">
                    <div class="expertise-icon-bg-v2m">🌳</div>
                    <h3 style="color: #2d5016; margin-bottom: 1rem;">Native Plant Specialists</h3>
                    <p>Our deep knowledge of regional flora allows us to create gardens that thrive naturally while supporting local wildlife and reducing maintenance requirements. We specialize in creating plant communities that work in harmony with your local ecosystem.</p>
                </div>
                <div class="expertise-item-card-u7q">
                    <div class="expertise-icon-bg-v2m">🏞️</div>
                    <h3 style="color: #2d5016; margin-bottom: 1rem;">Terrain Management</h3>
                    <p>From steep slopes to flat expanses, we have extensive experience working with challenging topography. Our solutions include terracing, erosion control, and creative grading that transforms difficult sites into stunning landscape features.</p>
                </div>
                <div class="expertise-item-card-u7q">
                    <div class="expertise-icon-bg-v2m">🌿</div>
                    <h3 style="color: #2d5016; margin-bottom: 1rem;">Seasonal Interest Design</h3>
                    <p>We create gardens that provide year-round beauty through careful selection of plants with varying bloom times, foliage colors, and structural elements. Our designs ensure your garden remains engaging and attractive through all seasons.</p> </div> <div class="expertise-item-card-u7q"> <div class="expertise-icon-bg-v2m">💧</div> <h3 style="color: #2d5016; margin-bottom: 1rem;">Water Conservation</h3> <p>Implementing smart irrigation systems, drought-tolerant plantings, and water-wise design principles to create beautiful gardens that minimize water usage while maintaining lush, healthy landscapes throughout dry periods.</p> </div> <div class="expertise-item-card-u7q"> <div class="expertise-icon-bg-v2m">🦋</div> <h3 style="color: #2d5016; margin-bottom: 1rem;">Wildlife Habitat Creation</h3> <p>Designing gardens that attract and support beneficial insects, birds, and other wildlife through strategic plant selection, water features, and habitat structures that create thriving ecosystem connections.</p> </div> <div class="expertise-item-card-u7q"> <div class="expertise-icon-bg-v2m">🏡</div> <h3 style="color: #2d5016; margin-bottom: 1rem;">Small Space Solutions</h3> <p>Maximizing the potential of compact areas through vertical gardening, multi-functional design elements, and creative space planning that makes even the smallest gardens feel spacious and purposeful.</p> <a href="#reviews" class="continue-button-style-v8p">Click Here to Continue</a> </div> </div> </div> </section>
<section id="reviews" class="reviews-section-layout-m3z">
    <div class="container-main-content-p7k">
        <h2 class="section-title-style-w9r" style="color: white;">What Our Clients Say</h2>
        <div class="reviews-grid-system-q6l">
            <div class="review-card-design-x4p">
                <div class="reviewer-info-header-b9t">
                    <div class="reviewer-avatar-circle-d7w">MJ</div>
                    <div>
                        <h4>Margaret Johnson</h4>
                        <p style="opacity: 0.8;">Homeowner</p>
                    </div>
                    <div class="star-rating-display-k8n">★★★★★</div>
                </div>
                <p>"The transformation of our backyard exceeded all expectations. The team at DesignQHub listened to our needs and created a space that perfectly balances beauty with functionality. Our children love the play areas, and we enjoy entertaining guests in our new outdoor living space."</p>
            </div>
            <div class="review-card-design-x4p">
                <div class="reviewer-info-header-b9t">
                    <div class="reviewer-avatar-circle-d7w">RC</div>
                    <div>
                        <h4>Robert Chen</h4>
                        <p style="opacity: 0.8;">Business Owner</p>
                    </div>
                    <div class="star-rating-display-k8n">★★★★★</div>
                </div>
                <p>"Professional, knowledgeable, and creative. The water feature they installed has become the centerpiece of our garden, and the plant selection has provided year-round interest. The maintenance requirements are minimal, just as promised."</p>
            </div>
            <div class="review-card-design-x4p">
                <div class="reviewer-info-header-b9t">
                    <div class="reviewer-avatar-circle-d7w">LM</div>
                    <div>
                        <h4>Linda Martinez</h4>
                        <p style="opacity: 0.8;">Retiree</p>
                    </div>
                    <div class="star-rating-display-k8n">★★★★★</div>
                </div>
                <p>"Working with DesignQHub was a pleasure from start to finish. They respected our budget, completed the project on time, and the results are stunning. Our neighbors constantly compliment the design, and we've seen an increase in local wildlife."</p>
            </div>
            <div class="review-card-design-x4p">
                <div class="reviewer-info-header-b9t">
                    <div class="reviewer-avatar-circle-d7w">DW</div>
                    <div>
                        <h4>David Wilson</h4>
                        <p style="opacity: 0.8;">Architect</p>
                    </div>
                    <div class="star-rating-display-k8n">★★★★★</div>
                </div>
                <p>"As an architect, I appreciate good design, and DesignQHub delivered exceptional work. Their attention to detail and understanding of how landscape integrates with architecture resulted in a cohesive, beautiful outdoor environment."</p>
            </div>
            <div class="review-card-design-x4p">
                <div class="reviewer-info-header-b9t">
                    <div class="reviewer-avatar-circle-d7w">ST</div>
                    <div>
                        <h4>Susan Thompson</h4>
                        <p style="opacity: 0.8;">Teacher</p>
                    </div>
                    <div class="star-rating-display-k8n">★★★★★</div>
                </div>
                <p>"The sustainable garden design has reduced our water bills significantly while creating a beautiful space for our family. The native plants attract butterflies and birds, making our garden a living classroom for our children."</p>
            </div>
            <div class="review-card-design-x4p">
                <div class="reviewer-info-header-b9t">
                    <div class="reviewer-avatar-circle-d7w">KP</div>
                    <div>
                        <h4>Kevin Parker</h4>
                        <p style="opacity: 0.8;">Engineer</p>
                    </div>
                    <div class="star-rating-display-k8n">★★★★★</div>
                </div>
                <p>"The technical expertise and problem-solving skills of the DesignQHub team impressed me greatly. They solved drainage issues that had plagued our property for years while creating an attractive, functional landscape."</p>
            </div>
        </div>
    </div>
</section>

<section id="gallery" class="section-spacing-v3m" style="background: white;">
    <div class="container-main-content-p7k">
        <h2 class="section-title-style-w9r">Project Gallery</h2>
        <p style="text-align: center; margin-bottom: 3rem; font-size: 1.1rem; color: #666;">Explore our portfolio of completed projects showcasing diverse design styles and innovative solutions for various outdoor spaces.</p>
        <div class="image-gallery-grid-c4y">
            <img src="https://images.pexels.com/photos/1105019/pexels-photo-1105019.jpeg" alt="Modern garden landscape design" class="gallery-image-item-n7s">
            <img src="https://images.pexels.com/photos/1400375/pexels-photo-1400375.jpeg" alt="Water feature installation" class="gallery-image-item-n7s">
            <img src="https://images.pexels.com/photos/1108572/pexels-photo-1108572.jpeg" alt="Native plant garden design" class="gallery-image-item-n7s">
            <img src="https://images.pexels.com/photos/1105019/pexels-photo-1105019.jpeg" alt="Sustainable garden solutions" class="gallery-image-item-n7s">
            <img src="https://images.pexels.com/photos/1400375/pexels-photo-1400375.jpeg" alt="Hardscape construction project" class="gallery-image-item-n7s">
            <img src="https://images.pexels.com/photos/1108572/pexels-photo-1108572.jpeg" alt="Seasonal garden design" class="gallery-image-item-n7s">
        </div>
        <div style="text-align: center; margin-top: 2rem;">
            <a href="#contact" class="continue-button-style-v8p">Click Here to Continue</a>
        </div>
    </div>
</section>

<section class="section-spacing-v3m" style="background: #f0f4ec;">
    <div class="container-main-content-p7k">
        <h2 class="section-title-style-w9r">Seasonal Garden Care Tips</h2>
        <div class="services-grid-layout-k4t">
            <div class="service-card-item-n8y">
                <div class="service-icon-wrapper-j2s">🌸</div>
                <h3 class="service-title-h3-f9x">Spring Preparation</h3>
                <p class="service-description-t6b">Prepare your garden for the growing season with soil testing, pruning, mulching, and early season plantings. Spring is the perfect time to assess winter damage and plan new additions to your landscape design.</p>
            </div>
            <div class="service-card-item-n8y">
                <div class="service-icon-wrapper-j2s">☀️</div>
                <h3 class="service-title-h3-f9x">Summer Maintenance</h3>
                <p class="service-description-t6b">Keep your garden thriving through hot weather with proper watering techniques, pest management, and deadheading. Summer care focuses on maintaining plant health and maximizing bloom periods for continuous color.</p>
            </div>
            <div class="service-card-item-n8y">
                <div class="service-icon-wrapper-j2s">🍂</div>
                <h3 class="service-title-h3-f9x">Fall Cleanup</h3>
                <p class="service-description-t6b">Prepare your garden for winter with leaf removal, plant protection, and final fertilization. Fall is also an excellent time for planting trees and shrubs, as cooler temperatures promote root establishment.</p>
            </div>
            <div class="service-card-item-n8y">
                <div class="service-icon-wrapper-j2s">❄️</div>
                <h3 class="service-title-h3-f9x">Winter Protection</h3>
                <p class="service-description-t6b">Protect sensitive plants and garden structures from winter weather. Winter planning includes reviewing the past year's garden performance and planning improvements for the upcoming growing season.</p>
            </div>
        </div>
    </div>
</section>

<section class="section-spacing-v3m" style="background: white;">
    <div class="container-main-content-p7k">
        <h2 class="section-title-style-w9r">Environmental Benefits</h2>
        <div class="about-content-flex-a7w">
            <div class="about-text-column-e3r">
                <h3 style="color: #2d5016; margin-bottom: 1rem; font-size: 1.5rem;">Creating Eco-Friendly Landscapes</h3>
                <p style="margin-bottom: 1.5rem; color: #666;">Our commitment to environmental stewardship goes beyond creating beautiful gardens. We design landscapes that actively contribute to ecological health through carbon sequestration, stormwater management, and biodiversity support.</p>
                <p style="margin-bottom: 1.5rem; color: #666;">Native plant selections reduce the need for fertilizers and pesticides while providing essential habitat for local wildlife. Our rain garden installations help manage stormwater runoff, reducing erosion and filtering pollutants before they reach waterways.</p>
                <p style="margin-bottom: 1.5rem; color: #666;">Sustainable practices include composting systems, organic soil amendments, and integrated pest management strategies that maintain garden health while minimizing environmental impact. Every project contributes to a healthier ecosystem.</p>
            </div>
            <div class="about-image-column-i9d">
                <img src="https://images.pexels.com/photos/1400375/pexels-photo-1400375.jpeg" alt="Sustainable garden practices" class="about-image-style-c2n">
            </div>
        </div>
    </div>
</section>

<footer id="contact" class="footer-main-section-p8x">
    <div class="container-main-content-p7k">
        <div class="footer-content-grid-j5k">
            <div class="footer-column-style-r4n">
                <h3 class="footer-title-h3-w6s">Contact Information</h3>
                <ul class="contact-info-list-t9c">
                    <li class="contact-item-style-e7v">
                        <span class="contact-icon-span-a3x">📍</span>
                        <span>2847 Maple Ridge Drive, Springfield, IL 62704</span>
                    </li>
                    <li class="contact-item-style-e7v">
                        <span class="contact-icon-span-a3x">📞</span>
                        <a href="tel:+15559876543" class="phone-link-clickable-m1z">(555) 987-6543</a>
                    </li>
                    <li class="contact-item-style-e7v">
                        <span class="contact-icon-span-a3x">✉️</span>
                        <span>info@designqhub.com</span>
                    </li>
                    <li class="contact-item-style-e7v">
                        <span class="contact-icon-span-a3x">🕒</span>
                        <span>Mon-Fri: 8:00 AM - 6:00 PM</span>
                    </li>
                </ul>
            </div>
            <div class="footer-column-style-r4n">
                <h3 class="footer-title-h3-w6s">Our Services</h3>
                <ul style="list-style: none; color: #ccc;">
                    <li style="margin-bottom: 0.5rem;">Landscape Design & Planning</li>
                    <li style="margin-bottom: 0.5rem;">Garden Installation</li>
                    <li style="margin-bottom: 0.5rem;">Water Feature Construction</li>
                    <li style="margin-bottom: 0.5rem;">Sustainable Garden Solutions</li>
                    <li style="margin-bottom: 0.5rem;">Maintenance Services</li>
                    <li style="margin-bottom: 0.5rem;">Consultation & Planning</li>
                </ul>
            </div>
            <div class="footer-column-style-r4n">
                <h3 class="footer-title-h3-w6s">Service Areas</h3>
                <ul style="list-style: none; color: #ccc;">
                    <li style="margin-bottom: 0.5rem;">Springfield Metropolitan Area</li>
                    <li style="margin-bottom: 0.5rem;">Sangamon County</li>
                    <li style="margin-bottom: 0.5rem;">Logan County</li>
                    <li style="margin-bottom: 0.5rem;">Menard County</li>
                    <li style="margin-bottom: 0.5rem;">Christian County</li>
                    <li style="margin-bottom: 0.5rem;">Morgan County</li>
                </ul>
            </div>
            <div class="footer-column-style-r4n">
                <h3 class="footer-title-h3-w6s">Legal Information</h3>
                <ul style="list-style: none;">
                    <li style="margin-bottom: 0.5rem;">
                        <a href="#" onclick="openModal('privacy')" style="color: #ccc; text-decoration: none;">Privacy Policy</a>
                    </li>
                    <li style="margin-bottom: 0.5rem;">
                        <a href="#" onclick="openModal('terms')" style="color: #ccc; text-decoration: none;">Terms of Service</a>
                    </li>
                    <li style="margin-bottom: 0.5rem;">Licensed & Insured</li>
                    <li style="margin-bottom: 0.5rem;">IL License #LND-2024-789</li>
                    <li style="margin-bottom: 0.5rem;">Certified Landscape Professionals</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom-bar-q2w">
            <p>© 2024 DesignQHub. All rights reserved. Professional garden design and landscaping services.</p>
        </div>
    </div>
</footer>

<!-- Privacy Policy Modal -->
<div id="privacyModal" class="modal-overlay-bg-s6d">
    <div class="modal-content-box-k9f">
        <button class="modal-close-btn-x7t" onclick="closeModal('privacy')">×</button>
        <h2 style="color: #2d5016; margin-bottom: 2rem;">Privacy Policy</h2>
        <div style="line-height: 1.6; color: #666;">
            <h3 style="color: #2d5016; margin: 1.5rem 0 1rem;">Information Collection</h3>
            <p style="margin-bottom: 1rem;">DesignQHub collects information you provide directly to us, such as when you request a consultation, subscribe to our newsletter, or contact us for services. This may include your name, email address, phone number, property address, and project details.</p>
            
            <h3 style="color: #2d5016; margin: 1.5rem 0 1rem;">Use of Information</h3>
            <p style="margin-bottom: 1rem;">We use the information we collect to provide, maintain, and improve our services, communicate with you about your projects, send you technical notices and support messages, and respond to your comments and questions.</p>
            
            <h3 style="color: #2d5016; margin: 1.5rem 0 1rem;">Information Sharing</h3>
            <p style="margin-bottom: 1rem;">We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy. We may share information with trusted partners who assist us in operating our website and conducting our business.</p>
            
            <h3 style="color: #2d5016; margin: 1.5rem 0 1rem;">Data Security</h3>
            <p style="margin-bottom: 1rem;">We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the internet is 100% secure.</p>
            
            <h3 style="color: #2d5016; margin: 1.5rem 0 1rem;">Contact Information</h3>
            <p style="margin-bottom: 1rem;">If you have questions about this Privacy Policy, please contact us at info@designqhub.com or (555) 987-6543.</p>
            
            <p style="margin-top: 2rem; font-size: 0.9rem; color: #999;">Last updated: January 2024</p>
        </div>
    </div>
</div>

<!-- Terms of Service Modal -->
<div id="termsModal" class="modal-overlay-bg-s6d">
    <div class="modal-content-box-k9f">
        <button class="modal-close-btn-x7t" onclick="closeModal('terms')">×</button>
        <h2 style="color: #2d5016; margin-bottom: 2rem;">Terms of Service</h2>
        <div style="line-height: 1.6; color: #666;">
            <h3 style="color: #2d5016; margin: 1.5rem 0 1rem;">Service Agreement</h3>
            <p style="margin-bottom: 1rem;">By engaging DesignQHub for landscape design and installation services, you agree to these terms and conditions. Our services include consultation, design, installation, and maintenance as specified in individual project agreements.</p>
            
            <h3 style="color: #2d5016; margin: 1.5rem 0 1rem;">Project Scope and Changes</h3>
            <p style="margin-bottom: 1rem;">Project scope will be clearly defined in written agreements. Any changes to the original scope must be approved in writing and may result in additional charges. We reserve the right to refuse projects that are not feasible or safe.</p>
            
            <h3 style="color: #2d5016; margin: 1.5rem 0 1rem;">Payment Terms</h3>
            <p style="margin-bottom: 1rem;">Payment schedules will be outlined in project agreements. Typically, a deposit is required to begin work, with progress payments due at specified milestones. Final payment is due upon project completion and client approval.</p>
            
            <h3 style="color: #2d5016; margin: 1.5rem 0 1rem;">Warranties and Guarantees</h3>
            <p style="margin-bottom: 1rem;">We provide warranties on our workmanship and guarantee plant materials for specified periods as outlined in individual contracts. Warranties do not cover damage from weather, pests, or improper maintenance.</p>
            
            <h3 style="color: #2d5016; margin: 1.5rem 0 1rem;">Limitation of Liability</h3>
            <p style="margin-bottom: 1rem;">Our liability is limited to the value of services provided. We are not responsible for indirect, consequential, or incidental damages. We maintain appropriate insurance coverage for our operations.</p>
            
            <h3 style="color: #2d5016; margin: 1.5rem 0 1rem;">Dispute Resolution</h3>
            <p style="margin-bottom: 1rem;">Any disputes will be resolved through mediation or arbitration in Springfield, Illinois. These terms are governed by Illinois state law.</p>
            
            <p style="margin-top: 2rem; font-size: 0.9rem; color: #999;">Last updated: January 2024</p>
        </div>
    </div>
</div>

<script>
    function openModal(type) {
        if (type === 'privacy') {
            document.getElementById('privacyModal').style.display = 'block';
        } else if (type === 'terms') {
            document.getElementById('termsModal').style.display = 'block';
        }
    }

    function closeModal(type) {
        if (type === 'privacy') {
            document.getElementById('privacyModal').style.display = 'none';
        } else if (type === 'terms') {
            document.getElementById('termsModal').style.display = 'none';
        }
    }

    // Close modal when clicking outside of it
    window.onclick = function(event) {
        const privacyModal = document.getElementById('privacyModal');
        const termsModal = document.getElementById('termsModal');
        if (event.target === privacyModal) {
            privacyModal.style.display = 'none';
        }
        if (event.target === termsModal) {
            termsModal.style.display = 'none';
        }
    }

    // Smooth scrolling for navigation links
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

    // Add some interactive elements
    document.addEventListener('DOMContentLoaded', function() {
        // Animate service cards on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe service cards
        document.querySelectorAll('.service-card-item-n8y').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    });
</script>

<a href="/" alt="stats counter free" target="_blank" >
<img  src="https://sstatic1.histats.com/0.gif?4977134&101" alt="stats counter free" border="0">
    
</body> 
</html>


