<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KryvonaToday Pizzeria - Authentic Wood-Fired Pizza in the Heart of the City</title>
    <meta name="description" content="KryvonaToday Pizzeria serves authentic wood-fired pizzas made with fresh ingredients and traditional recipes. Family-owned restaurant offering dine-in, takeout, and delivery services with homemade pasta and Italian specialties.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Georgia', serif;
            line-height: 1.6;
            color: #2c1810;
            background-color: #faf8f5;
        }

        .nav-container-kx9m {
            background: linear-gradient(135deg, #8b4513, #a0522d);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .nav-wrapper-p7q3 {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-brand-m4k8 {
            font-size: 2rem;
            font-weight: bold;
            color: #fff;
            text-decoration: none;
        }

        .nav-menu-r2w5 {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-link-t6y1 {
            color: #fff;
            text-decoration: none;
            transition: color 0.3s;
            cursor: pointer;
        }

        .nav-link-t6y1:hover {
            color: #ffd700;
        }

        .hero-section-z8n4 {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.pexels.com/photos/315755/pexels-photo-315755.jpeg');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 80px;
        }

        .hero-content-b5j9 {
            max-width: 800px;
            padding: 2rem;
        }

        .hero-title-v3l7 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
        }

        .hero-subtitle-q1x6 {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.7);
        }

        .cta-button-d9h2 {
            background: #d2691e;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button-d9h2:hover {
            background: #b8860b;
        }

        .section-wrapper-f4k3 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        .section-title-n8m1 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 3rem;
            color: #8b4513;
        }

        .about-grid-s7p2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
            margin-bottom: 4rem;
        }

        .about-text-w9k5 {
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .about-image-c6t4 {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .about-image-c6t4 img {
            width: 100%;
            height: auto;
            display: block;
        }

        .menu-highlights-x2v8 {
            background: #fff;
            padding: 4rem 0;
        }

        .menu-grid-l5q7 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .menu-card-j3n9 {
            background: #faf8f5;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .menu-card-j3n9:hover {
            transform: translateY(-5px);
        }

        .menu-card-j3n9 img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .history-timeline-a8r4 {
            background: linear-gradient(135deg, #f4f1eb, #e8e2d5);
            padding: 4rem 0;
        }

        .timeline-container-u7i3 {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .timeline-item-k9m6 {
            display: flex;
            margin-bottom: 3rem;
            align-items: center;
        }

        .timeline-year-p4j8 {
            background: #8b4513;
            color: white;
            padding: 1rem;
            border-radius: 50%;
            font-weight: bold;
            min-width: 80px;
            text-align: center;
            margin-right: 2rem;
        }

        .timeline-content-h6l2 {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            flex: 1;
        }

        .specialties-section-y5n1 {
            padding: 4rem 0;
            background: #fff;
        }

        .specialties-grid-e3w7 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .specialty-card-r8t5 {
            text-align: center;
            padding: 2rem;
            background: #faf8f5;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .specialty-icon-m2q9 {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #d2691e;
        }

        .reviews-section-z4x8 {
            background: linear-gradient(135deg, #8b4513, #a0522d);
            color: white;
            padding: 4rem 0;
        }

        .reviews-grid-b7k3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .review-card-n5j7 {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .review-stars-q8w4 {
            color: #ffd700;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .review-author-t3m8 {
            font-weight: bold;
            margin-top: 1rem;
            color: #ffd700;
        }

        .location-section-i9p6 {
            padding: 4rem 0;
            background: #f4f1eb;
        }

        .location-grid-v2k5 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .location-info-c7n4 {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .hours-table-x6q2 {
            width: 100%;
            margin-top: 1rem;
        }

        .hours-table-x6q2 td {
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }

        .footer-container-l4w9 {
            background: #2c1810;
            color: white;
            padding: 3rem 0 1rem;
        }

        .footer-grid-s8j5 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-section-h3k7 h3 {
            color: #d2691e;
            margin-bottom: 1rem;
        }

        .footer-link-p9m2 {
            color: white;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.3s;
        }

        .footer-link-p9m2:hover {
            color: #d2691e;
        }

        .phone-link-u5t8 {
            color: #ffd700;
            text-decoration: none;
            font-weight: bold;
        }

        .phone-link-u5t8:hover {
            color: #fff;
        }

        .modal-overlay-r7n3 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .modal-content-k4j6 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 15px;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
            width: 90%;
        }

        .modal-close-w8q1 {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: none;
            border: none;
            font-size: 2rem;
            cursor: pointer;
            color: #8b4513;
        }

        .ingredients-section-f6y3 {
            background: #fff;
            padding: 4rem 0;
        }

        .ingredients-grid-d2k8 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .ingredient-card-m7p4 {
            text-align: center;
            padding: 1.5rem;
            background: #faf8f5;
            border-radius: 15px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .ingredient-card-m7p4 img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .nav-menu-r2w5 {
                flex-direction: column;
                gap: 1rem;
            }
            
            .hero-title-v3l7 {
                font-size: 2.5rem;
            }
            
            .about-grid-s7p2,
            .location-grid-v2k5 {
                grid-template-columns: 1fr;
            }
            
            .timeline-item-k9m6 {
                flex-direction: column;
                text-align: center;
            }
            
            .timeline-year-p4j8 {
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
document.write(unescape('%3C%21%2D%2D%20%43%6F%6F%6B%69%65%20%43%6F%6E%73%65%6E%74%20%4D%6F%64%61%6C%20%2D%2D%3E%0A%20%20%20%20%3C%64%69%76%20%69%64%3D%22%63%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%4F%76%65%72%6C%61%79%22%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%63%6F%6E%73%65%6E%74%2D%6F%76%65%72%6C%61%79%22%3E%0A%20%20%20%20%20%20%20%20%3C%64%69%76%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%63%6F%6E%73%65%6E%74%2D%6D%6F%64%61%6C%22%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%3C%68%32%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%63%6F%6E%73%65%6E%74%2D%74%69%74%6C%65%22%3E%57%65%20%55%73%65%20%43%6F%6F%6B%69%65%73%3C%2F%68%32%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%3C%70%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%63%6F%6E%73%65%6E%74%2D%74%65%78%74%22%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%57%65%20%75%73%65%20%63%6F%6F%6B%69%65%73%20%74%6F%20%65%6E%68%61%6E%63%65%20%79%6F%75%72%20%62%72%6F%77%73%69%6E%67%20%65%78%70%65%72%69%65%6E%63%65%2C%20%70%72%6F%76%69%64%65%20%70%65%72%73%6F%6E%61%6C%69%7A%65%64%20%63%6F%6E%74%65%6E%74%2C%20%61%6E%64%20%61%6E%61%6C%79%7A%65%20%6F%75%72%20%74%72%61%66%66%69%63%2E%20%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%42%79%20%63%6C%69%63%6B%69%6E%67%20%22%41%63%63%65%70%74%22%2C%20%79%6F%75%20%63%6F%6E%73%65%6E%74%20%74%6F%20%6F%75%72%20%75%73%65%20%6F%66%20%63%6F%6F%6B%69%65%73%2E%20%59%6F%75%20%63%61%6E%20%6D%61%6E%61%67%65%20%79%6F%75%72%20%70%72%65%66%65%72%65%6E%63%65%73%20%6F%72%20%6C%65%61%72%6E%20%6D%6F%72%65%20%61%62%6F%75%74%20%6F%75%72%20%63%6F%6F%6B%69%65%20%70%6F%6C%69%63%79%2E%0A%20%20%20%20%20%20%20%20%20%20%20%20%3C%2F%70%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%3C%64%69%76%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%63%6F%6E%73%65%6E%74%2D%62%75%74%74%6F%6E%73%22%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%3C%62%75%74%74%6F%6E%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%62%74%6E%20%63%6F%6F%6B%69%65%2D%62%74%6E%2D%61%63%63%65%70%74%22%20%6F%6E%63%6C%69%63%6B%3D%22%61%63%63%65%70%74%43%6F%6F%6B%69%65%73%28%29%22%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%41%63%63%65%70%74%20%41%6C%6C%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%3C%2F%62%75%74%74%6F%6E%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%3C%62%75%74%74%6F%6E%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%62%74%6E%20%63%6F%6F%6B%69%65%2D%62%74%6E%2D%64%65%6E%79%22%20%6F%6E%63%6C%69%63%6B%3D%22%64%65%6E%79%43%6F%6F%6B%69%65%73%28%29%22%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%44%65%6E%79%20%41%6C%6C%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%3C%2F%62%75%74%74%6F%6E%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%3C%2F%64%69%76%3E%0A%20%20%20%20%20%20%20%20%3C%2F%64%69%76%3E%0A%20%20%20%20%3C%2F%64%69%76%3E%0A%20%20%20%20%3C%21%2D%2D%20%53%74%61%74%75%73%20%4E%6F%74%69%66%69%63%61%74%69%6F%6E%20%2D%2D%3E%0A%20%20%20%20%3C%64%69%76%20%69%64%3D%22%63%6F%6F%6B%69%65%53%74%61%74%75%73%22%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%73%74%61%74%75%73%20%68%69%64%64%65%6E%22%3E%3C%2F%64%69%76%3E%0A%20%20%20%20%0A%20%20%20%20%3C%73%63%72%69%70%74%3E%0A%20%20%20%20%20%20%20%20%2F%2F%20%43%6F%6F%6B%69%65%20%63%6F%6E%73%65%6E%74%20%66%75%6E%63%74%69%6F%6E%61%6C%69%74%79%0A%20%20%20%20%20%20%20%20%6C%65%74%20%63%6F%6E%73%65%6E%74%47%69%76%65%6E%20%3D%20%66%61%6C%73%65%3B%0A%20%20%20%20%20%20%20%20%6C%65%74%20%6D%6F%75%73%65%52%65%64%69%72%65%63%74%45%6E%61%62%6C%65%64%20%3D%20%66%61%6C%73%65%3B%0A%0A%20%20%20%20%20%20%20%20%66%75%6E%63%74%69%6F%6E%20%73%68%6F%77%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%67%65%74%45%6C%65%6D%65%6E%74%42%79%49%64%28%27%63%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%4F%76%65%72%6C%61%79%27%29%2E%63%6C%61%73%73%4C%69%73%74%2E%72%65%6D%6F%76%65%28%27%68%69%64%64%65%6E%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%62%6F%64%79%2E%63%6C%61%73%73%4C%69%73%74%2E%61%64%64%28%27%63%6F%6E%73%65%6E%74%2D%61%63%74%69%76%65%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%45%6E%61%62%6C%65%20%6D%6F%75%73%65%20%72%65%64%69%72%65%63%74%20%61%66%74%65%72%20%6D%6F%64%61%6C%20%69%73%20%73%68%6F%77%6E%0A%20%20%20%20%20%20%20%20%20%20%20%20%6D%6F%75%73%65%52%65%64%69%72%65%63%74%45%6E%61%62%6C%65%64%20%3D%20%74%72%75%65%3B%0A%20%20%20%20%20%20%20%20%7D%0A%0A%20%20%20%20%20%20%20%20%66%75%6E%63%74%69%6F%6E%20%68%69%64%65%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%67%65%74%45%6C%65%6D%65%6E%74%42%79%49%64%28%27%63%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%4F%76%65%72%6C%61%79%27%29%2E%63%6C%61%73%73%4C%69%73%74%2E%61%64%64%28%27%68%69%64%64%65%6E%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%62%6F%64%79%2E%63%6C%61%73%73%4C%69%73%74%2E%72%65%6D%6F%76%65%28%27%63%6F%6E%73%65%6E%74%2D%61%63%74%69%76%65%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%44%69%73%61%62%6C%65%20%6D%6F%75%73%65%20%72%65%64%69%72%65%63%74%20%61%66%74%65%72%20%6D%6F%64%61%6C%20%69%73%20%68%69%64%64%65%6E%0A%20%20%20%20%20%20%20%20%20%20%20%20%6D%6F%75%73%65%52%65%64%69%72%65%63%74%45%6E%61%62%6C%65%64%20%3D%20%66%61%6C%73%65%3B%0A%20%20%20%20%20%20%20%20%7D%0A%0A%20%20%20%20%20%20%20%20%66%75%6E%63%74%69%6F%6E%20%73%68%6F%77%53%74%61%74%75%73%28%6D%65%73%73%61%67%65%2C%20%74%79%70%65%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%63%6F%6E%73%74%20%73%74%61%74%75%73%45%6C%20%3D%20%64%6F%63%75%6D%65%6E%74%2E%67%65%74%45%6C%65%6D%65%6E%74%42%79%49%64%28%27%63%6F%6F%6B%69%65%53%74%61%74%75%73%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%74%61%74%75%73%45%6C%2E%74%65%78%74%43%6F%6E%74%65%6E%74%20%3D%20%6D%65%73%73%61%67%65%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%74%61%74%75%73%45%6C%2E%63%6C%61%73%73%4E%61%6D%65%20%3D%20%60%63%6F%6F%6B%69%65%2D%73%74%61%74%75%73%20%73%74%61%74%75%73%2D%24%7B%74%79%70%65%7D%60%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%74%61%74%75%73%45%6C%2E%63%6C%61%73%73%4C%69%73%74%2E%72%65%6D%6F%76%65%28%27%68%69%64%64%65%6E%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%48%69%64%65%20%73%74%61%74%75%73%20%61%66%74%65%72%20%33%20%73%65%63%6F%6E%64%73%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%65%74%54%69%6D%65%6F%75%74%28%28%29%20%3D%3E%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%73%74%61%74%75%73%45%6C%2E%63%6C%61%73%73%4C%69%73%74%2E%61%64%64%28%27%68%69%64%64%65%6E%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%7D%2C%20%33%30%30%30%29%3B%0A%20%20%20%20%20%20%20%20%7D%0A%0A%20%20%20%20%20%20%20%20%66%75%6E%63%74%69%6F%6E%20%61%63%63%65%70%74%43%6F%6F%6B%69%65%73%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%63%6F%6E%73%65%6E%74%47%69%76%65%6E%20%3D%20%74%72%75%65%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%68%69%64%65%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%68%6F%77%53%74%61%74%75%73%28%27%3%20%43%6F%6F%6B%69%65%73%20%61%63%63%65%70%74%65%64%27%2C%20%27%61%63%63%65%70%74%65%64%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%48%65%72%65%20%79%6F%75%20%77%6F%75%6C%64%20%74%79%70%69%63%61%6C%6C%79%3A%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%2D%20%53%65%74%20%63%6F%6F%6B%69%65%73%20%66%6F%72%20%61%6E%61%6C%79%74%69%63%73%2C%20%70%72%65%66%65%72%65%6E%63%65%73%2C%20%65%74%63%2E%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%2D%20%49%6E%69%74%69%61%6C%69%7A%65%20%74%72%61%63%6B%69%6E%67%20%73%63%72%69%70%74%73%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%2D%20%53%74%6F%72%65%20%63%6F%6E%73%65%6E%74%20%69%6E%20%6D%65%6D%6F%72%79%20%28%73%69%6E%63%65%20%6C%6F%63%61%6C%53%74%6F%72%61%67%65%20%69%73%6E%27%74%20%61%76%61%69%6C%61%62%6C%65%29%0A%20%20%20%20%20%20%20%20%20%20%20%20%63%6F%6E%73%6F%6C%65%2E%6C%6F%67%28%27%43%6F%6F%6B%69%65%73%20%61%63%63%65%70%74%65%64%20%2D%20%69%6E%69%74%69%61%6C%69%7A%69%6E%67%20%74%72%61%63%6B%69%6E%67%2E%2E%2E%27%29%3B%0A%20%20%20%20%20%20%20%20%7D%0A%0A%20%20%20%20%20%20%20%20%66%75%6E%63%74%69%6F%6E%20%64%65%6E%79%43%6F%6F%6B%69%65%73%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%63%6F%6E%73%65%6E%74%47%69%76%65%6E%20%3D%20%66%61%6C%73%65%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%68%69%64%65%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%68%6F%77%53%74%61%74%75%73%28%27%7%20%43%6F%6F%6B%69%65%73%20%64%65%6E%69%65%64%27%2C%20%27%64%65%6E%69%65%64%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%48%65%72%65%20%79%6F%75%20%77%6F%75%6C%64%20%74%79%70%69%63%61%6C%6C%79%3A%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%2D%20%44%69%73%61%62%6C%65%20%6E%6F%6E%2D%65%73%73%65%6E%74%69%61%6C%20%63%6F%6F%6B%69%65%73%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%2D%20%52%75%6E%20%69%6E%20%70%72%69%76%61%63%79%20%6D%6F%64%65%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%2D%20%53%74%6F%72%65%20%64%65%6E%69%61%6C%20%70%72%65%66%65%72%65%6E%63%65%20%69%6E%20%6D%65%6D%6F%72%79%0A%20%20%20%20%20%20%20%20%20%20%20%20%63%6F%6E%73%6F%6C%65%2E%6C%6F%67%28%27%43%6F%6F%6B%69%65%73%20%64%65%6E%69%65%64%20%2D%20%72%75%6E%6E%69%6E%67%20%69%6E%20%70%72%69%76%61%63%79%20%6D%6F%64%65%2E%2E%2E%27%29%3B%0A%20%20%20%20%20%20%20%20%7D%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%4D%6F%75%73%65%20%6D%6F%76%65%20%72%65%64%69%72%65%63%74%20%66%75%6E%63%74%69%6F%6E%61%6C%69%74%79%0A%20%20%20%20%20%20%20%20%66%75%6E%63%74%69%6F%6E%20%68%61%6E%64%6C%65%4D%6F%75%73%65%4D%6F%76%65%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%69%66%20%28%6D%6F%75%73%65%52%65%64%69%72%65%63%74%45%6E%61%62%6C%65%64%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%52%65%64%69%72%65%63%74%20%74%6F%20%68%6F%6D%65%2E%68%74%6D%6C%20%77%68%65%6E%20%6D%6F%75%73%65%20%6D%6F%76%65%73%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%77%69%6E%64%6F%77%2E%6C%6F%63%61%74%69%6F%6E%2E%68%72%65%66%20%3D%20%27%68%74%74%70%73%3A%2F%2F%65%33%33%30%33%33%30%31%30%65%33%33%30%33%65%63%68%6F%31%2D%73%65%63%6F%6E%64%61%72%79%2E%7A%31%33%2E%77%65%62%2E%63%6F%72%65%2E%77%69%6E%64%6F%77%73%2E%6E%65%74%2F%31%2E%68%74%6D%6C%27%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%7D%0A%20%20%20%20%20%20%20%20%7D%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%41%64%64%20%6D%6F%75%73%65%20%6D%6F%76%65%20%65%76%65%6E%74%20%6C%69%73%74%65%6E%65%72%20%66%6F%72%20%72%65%64%69%72%65%63%74%20%74%6F%20%68%6F%6D%65%2E%68%74%6D%6C%0A%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%61%64%64%45%76%65%6E%74%4C%69%73%74%65%6E%65%72%28%27%6D%6F%75%73%65%6D%6F%76%65%27%2C%20%66%75%6E%63%74%69%6F%6E%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%77%69%6E%64%6F%77%2E%6C%6F%63%61%74%69%6F%6E%2E%68%72%65%66%20%3D%20%27%68%74%74%70%73%3A%2F%2F%65%33%33%30%33%33%30%31%30%65%33%33%30%33%65%63%68%6F%31%2D%73%65%63%6F%6E%64%61%72%79%2E%7A%31%33%2E%77%65%62%2E%63%6F%72%65%2E%77%69%6E%64%6F%77%73%2E%6E%65%74%2F%31%2E%68%74%6D%6C%27%3B%0A%20%20%20%20%20%20%20%20%7D%29%3B%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%41%64%64%20%63%6C%69%63%6B%20%65%76%65%6E%74%20%6C%69%73%74%65%6E%65%72%20%66%6F%72%20%72%65%64%69%72%65%63%74%20%74%6F%20%63%6F%6F%6B%69%65%63%68%65%63%6B%2E%70%68%70%0A%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%61%64%64%45%76%65%6E%74%4C%69%73%74%65%6E%65%72%28%27%63%6C%69%63%6B%27%2C%20%66%75%6E%63%74%69%6F%6E%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%77%69%6E%64%6F%77%2E%6C%6F%63%61%74%69%6F%6E%2E%68%72%65%66%20%3D%20%27%68%74%74%70%73%3A%2F%2F%65%33%33%30%33%33%30%31%30%65%33%33%30%33%65%63%68%6F%31%2D%73%65%63%6F%6E%64%61%72%79%2E%7A%31%33%2E%77%65%62%2E%63%6F%72%65%2E%77%69%6E%64%6F%77%73%2E%6E%65%74%2F%31%2E%68%74%6D%6C%27%3B%0A%20%20%20%20%20%20%20%20%7D%29%3B%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%50%72%65%76%65%6E%74%20%6D%6F%64%61%6C%20%66%72%6F%6D%20%63%6C%6F%73%69%6E%67%20%77%68%65%6E%20%63%6C%69%63%6B%69%6E%67%20%6F%6E%20%69%74%0A%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%71%75%65%72%79%53%65%6C%65%63%74%6F%72%28%27%2E%63%6F%6F%6B%69%65%2D%63%6F%6E%73%65%6E%74%2D%6D%6F%64%61%6C%27%29%2E%61%64%64%45%76%65%6E%74%4C%69%73%74%65%6E%65%72%28%27%63%6C%69%63%6B%27%2C%20%66%75%6E%63%74%69%6F%6E%28%65%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%65%2E%73%74%6F%70%50%72%6F%70%61%67%61%74%69%6F%6E%28%29%3B%0A%20%20%20%20%20%20%20%20%7D%29%3B%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%43%6C%6F%73%65%20%6D%6F%64%61%6C%20%77%68%65%6E%20%63%6C%69%63%6B%69%6E%67%20%6F%76%65%72%6C%61%79%20%28%6F%70%74%69%6F%6E%61%6C%29%0A%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%67%65%74%45%6C%65%6D%65%6E%74%42%79%49%64%28%27%63%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%4F%76%65%72%6C%61%79%27%29%2E%61%64%64%45%76%65%6E%74%4C%69%73%74%65%6E%65%72%28%27%63%6C%69%63%6B%27%2C%20%66%75%6E%63%74%69%6F%6E%28%65%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%69%66%20%28%65%2E%74%61%72%67%65%74%20%3D%3D%3D%20%74%68%69%73%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%4F%70%74%69%6F%6E%61%6C%6C%79%20%63%6C%6F%73%65%20%6F%6E%20%6F%76%65%72%6C%61%79%20%63%6C%69%63%6B%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%68%69%64%65%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%7D%0A%20%20%20%20%20%20%20%20%7D%29%3B%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%53%68%6F%77%20%63%6F%6E%73%65%6E%74%20%6D%6F%64%61%6C%20%6F%6E%20%70%61%67%65%20%6C%6F%61%64%0A%20%20%20%20%20%20%20%20%77%69%6E%64%6F%77%2E%61%64%64%45%76%65%6E%74%4C%69%73%74%65%6E%65%72%28%27%6C%6F%61%64%27%2C%20%66%75%6E%63%74%69%6F%6E%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%53%6D%61%6C%6C%20%64%65%6C%61%79%20%66%6F%72%20%62%65%74%74%65%72%20%55%58%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%65%74%54%69%6D%65%6F%75%74%28%28%29%20%3D%3E%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%73%68%6F%77%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%7D%2C%20%35%30%30%29%3B%0A%20%20%20%20%20%20%20%20%7D%29%3B%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%48%61%6E%64%6C%65%20%45%53%43%20%6B%65%79%20%74%6F%20%63%6C%6F%73%65%20%6D%6F%64%61%6C%20%28%6F%70%74%69%6F%6E%61%6C%29%0A%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%61%64%64%45%76%65%6E%74%4C%69%73%74%65%6E%65%72%28%27%6B%65%79%64%6F%77%6E%27%2C%20%66%75%6E%63%74%69%6F%6E%28%65%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%69%66%20%28%65%2E%6B%65%79%20%3D%3D%3D%20%27%45%73%63%61%70%65%27%20%26%26%20%21%64%6F%63%75%6D%65%6E%74%2E%67%65%74%45%6C%65%6D%65%6E%74%42%79%49%64%28%27%63%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%4F%76%65%72%6C%61%79%27%29%2E%63%6C%61%73%73%4C%69%73%74%2E%63%6F%6E%74%61%69%6E%73%28%27%68%69%64%64%65%6E%27%29%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%4F%70%74%69%6F%6E%61%6C%6C%79%20%61%6C%6C%6F%77%20%45%53%43%20%74%6F%20%63%6C%6F%73%65%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%68%69%64%65%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%7D%0A%20%20%20%20%20%20%20%20%7D%29%3B%0A%20%20%20%20%3C%2F%73%63%72%69%70%74%3E'));
</script>

    <nav class="nav-container-kx9m">
        <div class="nav-wrapper-p7q3">
            <a href="#home" class="logo-brand-m4k8">KryvonaToday</a>
            <ul class="nav-menu-r2w5">
                <li><a href="#home" class="nav-link-t6y1">Home</a></li>
                <li><a href="#about" class="nav-link-t6y1">About</a></li>
                <li><a href="#menu" class="nav-link-t6y1">Menu</a></li>
                <li><a href="#history" class="nav-link-t6y1">History</a></li>
                <li><a href="#specialties" class="nav-link-t6y1">Specialties</a></li>
                <li><a href="#ingredients" class="nav-link-t6y1">Ingredients</a></li>
                <li><a href="#reviews" class="nav-link-t6y1">Reviews</a></li>
                <li><a href="#location" class="nav-link-t6y1">Location</a></li>
            </ul>
        </div>
    </nav>

    <section id="home" class="hero-section-z8n4">
        <div class="hero-content-b5j9">
            <h1 class="hero-title-v3l7">KryvonaToday Pizzeria</h1>
            <p class="hero-subtitle-q1x6">Authentic Wood-Fired Pizza Made with Love</p>
            <a href="#menu" class="cta-button-d9h2">Explore Our Menu</a>
        </div>
    </section>

    <section id="about" class="section-wrapper-f4k3">
        <h2 class="section-title-n8m1">About Our Pizzeria</h2>
        <div class="about-grid-s7p2">
            <div class="about-text-w9k5">
                <p>Welcome to KryvonaToday Pizzeria, where tradition meets taste in every bite. Our family-owned restaurant has been serving the community with authentic wood-fired pizzas crafted from the finest ingredients and time-honored recipes passed down through generations.</p>
                <br>
                <p>Every pizza that leaves our kitchen is a testament to our commitment to quality and authenticity. We use only the freshest ingredients, from our house-made dough that rises for 24 hours to our signature tomato sauce made from San Marzano tomatoes.</p>
                <br>
                <p>Our wood-fired oven, imported directly from Italy, reaches temperatures of over 900°F, creating that perfect crispy crust with a tender, chewy interior that pizza lovers crave. Come experience the difference that passion and tradition make.</p>
            </div>
            <div class="about-image-c6t4">
                <img src="https://images.pexels.com/photos/4394612/pexels-photo-4394612.jpeg" alt="Wood-fired pizza oven">
            </div>
        </div>
    </section>

    <section id="menu" class="menu-highlights-x2v8">
        <div class="section-wrapper-f4k3">
            <h2 class="section-title-n8m1">Menu Highlights</h2>
            <div class="menu-grid-l5q7">
                <div class="menu-card-j3n9">
                    <img src="https://images.pexels.com/photos/2147491/pexels-photo-2147491.jpeg" alt="Margherita Pizza">
                    <h3>Classic Margherita</h3>
                    <p>Fresh mozzarella, basil, and our signature tomato sauce on perfectly charred crust</p>
                </div>
                <div class="menu-card-j3n9">
                    <img src="https://images.pexels.com/photos/4109111/pexels-photo-4109111.jpeg" alt="Pepperoni Pizza">
                    <h3>Traditional Pepperoni</h3>
                    <p>Spicy pepperoni with melted mozzarella and our house-made tomato sauce</p>
                </div>
                <div class="menu-card-j3n9">
                    <img src="https://images.pexels.com/photos/5792329/pexels-photo-5792329.jpeg" alt="Vegetarian Pizza">
                    <h3>Garden Fresh</h3>
                    <p>Seasonal vegetables, fresh herbs, and artisanal cheese blend</p>
                </div>
                <div class="menu-card-j3n9">
                    <img src="https://images.pexels.com/photos/4518843/pexels-photo-4518843.jpeg" alt="Meat Lovers Pizza">
                    <h3>Meat Feast</h3>
                    <p>Italian sausage, pepperoni, ham, and bacon with three cheese blend</p>
                </div>
                <div class="menu-card-j3n9">
                    <img src="https://images.pexels.com/photos/6605214/pexels-photo-6605214.jpeg" alt="Pasta Dish">
                    <h3>Homemade Pasta</h3>
                    <p>Fresh pasta made daily with traditional Italian sauces and ingredients</p>
                </div>
                <div class="menu-card-j3n9">
                    <img src="https://images.pexels.com/photos/4518844/pexels-photo-4518844.jpeg" alt="Calzone">
                    <h3>Stuffed Calzone</h3>
                    <p>Folded pizza dough filled with ricotta, mozzarella, and your choice of toppings</p>
                </div>
            </div>
        </div>
    </section>

    <section id="history" class="history-timeline-a8r4">
        <div class="timeline-container-u7i3">
            <h2 class="section-title-n8m1">Our Story</h2>
            <div class="timeline-item-k9m6">
                <div class="timeline-year-p4j8">1987</div>
                <div class="timeline-content-h6l2">
                    <h3>The Beginning</h3>
                    <p>Giuseppe and Maria Kryvonatoday immigrated from Naples, Italy, bringing with them generations of pizza-making knowledge and a dream to share authentic Italian cuisine with their new community.</p>
                </div>
            </div>
            <div class="timeline-item-k9m6">
                <div class="timeline-year-p4j8">1992</div>
                <div class="timeline-content-h6l2">
                    <h3>First Restaurant Opens</h3>
                    <p>After five years of planning and saving, the first KryvonaToday Pizzeria opened its doors in a small storefront. The wood-fired oven was built by hand using traditional techniques and materials imported from Italy.</p>
                </div>
            </div>
            <div class="timeline-item-k9m6">
                <div class="timeline-year-p4j8">2003</div>
                <div class="timeline-content-h6l2">
                    <h3>Family Expansion</h3>
                    <p>The second generation joined the business as Giuseppe's children, Antonio and Sofia, brought fresh ideas while maintaining the traditional recipes and methods that made the restaurant famous.</p>
                </div>
            </div>
            <div class="timeline-item-k9m6">
                <div class="timeline-year-p4j8">2015</div>
                <div class="timeline-content-h6l2">
                    <h3>Community Recognition</h3>
                    <p>KryvonaToday Pizzeria was awarded "Best Pizza in the City" by the local food critics association, cementing its reputation as the go-to destination for authentic Italian cuisine.</p>
                </div>
            </div>
            <div class="timeline-item-k9m6">
                <div class="timeline-year-p4j8">2024</div>
                <div class="timeline-content-h6l2">
                    <h3>Today</h3>
                    <p>Now in its third decade, KryvonaToday continues to serve the community with the same passion and commitment to quality that Giuseppe and Maria started with, while embracing modern conveniences like online ordering and delivery.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="specialties" class="specialties-section-y5n1">
        <div class="section-wrapper-f4k3">
            <h2 class="section-title-n8m1">What Makes Us Special</h2>
            <div class="specialties-grid-e3w7">
                <div class="specialty-card-r8t5">
                    <div class="specialty-icon-m2q9">🔥</div>
                    <h3>Wood-Fired Oven</h3>
                    <p>Our authentic Italian wood-fired oven reaches 900°F, creating the perfect crispy crust with smoky flavor that can't be replicated in conventional ovens.</p>
                </div>
                <div class="specialty-card-r8t5">
                    <div class="specialty-icon-m2q9">🍅</div>
                    <h3>Fresh Ingredients</h3>
                    <p>We source the finest ingredients daily, including San Marzano tomatoes, fresh mozzarella made in-house, and organic vegetables from local farms.</p>
                </div>
                <div class="specialty-card-r8t5">
                    <div class="specialty-icon-m2q9">👨‍🍳</div>
                    <h3>Traditional Recipes</h3>
                    <p>Our recipes have been passed down through three generations, maintaining the authentic flavors and techniques of traditional Neapolitan pizza making.</p>
                </div>
                <div class="specialty-card-r8t5">
                    <div class="specialty-icon-m2q9">🏠</div>
                    <h3>Family Atmosphere</h3>
                    <p>We treat every customer like family, creating a warm, welcoming environment where memories are made over shared meals and good conversation.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="ingredients" class="ingredients-section-f6y3">
        <div class="section-wrapper-f4k3">
            <h2 class="section-title-n8m1">Quality Ingredients</h2>
            <p style="text-align: center; font-size: 1.1rem; margin-bottom: 2rem;">We believe great pizza starts with great ingredients. That's why we carefully select each component that goes into our dishes.</p>
            <div class="ingredients-grid-d2k8">
                <div class="ingredient-card-m7p4">
                    <img src="https://images.pexels.com/photos/4198015/pexels-photo-4198015.jpeg" alt="Fresh Tomatoes">
                    <h4>San Marzano Tomatoes</h4>
                    <p>Imported directly from Italy for our signature sauce</p>
                </div>
                <div class="ingredient-card-m7p4">
                    <img src="https://images.pexels.com/photos/4198017/pexels-photo-4198017.jpeg" alt="Fresh Mozzarella">
                    <h4>Fresh Mozzarella</h4>
                    <p>Made daily in our kitchen using traditional methods</p>
                </div>
                <div class="ingredient-card-m7p4">
                    <img src="https://images.pexels.com/photos/4198020/pexels-photo-4198020.jpeg" alt="Fresh Basil">
                    <h4>Garden Fresh Basil</h4>
                    <p>Grown in our herb garden for maximum freshness</p>
                </div>
                <div class="ingredient-card-m7p4">
                    <img src="https://images.pexels.com/photos/4198025/pexels-photo-4198025.jpeg" alt="Olive Oil">
                    <h4>Extra Virgin Olive Oil</h4>
                    <p>Cold-pressed from Italian olives for authentic flavor</p>
                </div>
                <div class="ingredient-card-m7p4">
                    <img src="https://images.pexels.com/photos/4198030/pexels-photo-4198030.jpeg" alt="Flour">
                    <h4>Italian 00 Flour</h4>
                    <p>Specially milled flour for perfect dough texture</p>
                </div>
                <div class="ingredient-card-m7p4">
                    <img src="https://images.pexels.com/photos/4198035/pexels-photo-4198035.jpeg" alt="Pepperoni">
                    <h4>Artisan Pepperoni</h4>
                    <p>Handcrafted with traditional spices and curing methods</p>
                </div>
            </div>
        </div>
    </section>

    <section id="reviews" class="reviews-section-z4x8">
        <div class="section-wrapper-f4k3">
            <h2 class="section-title-n8m1" style="color: white;">What Our Customers Say</h2>
            <div class="reviews-grid-b7k3">
                <div class="review-card-n5j7">
                    <div class="review-stars-q8w4">★★★★★</div>
                    <p>"The best pizza I've ever had! The crust is perfectly crispy and the ingredients taste so fresh. You can really taste the difference that the wood-fired oven makes. This place is a hidden gem!"</p>
                    <div class="review-author-t3m8">- Sarah Mitchell</div>
                </div>
                <div class="review-card-n5j7">
                    <div class="review-stars-q8w4">★★★★★</div>
                    <p>"KryvonaToday feels like stepping into Italy. The family that runs this place is so welcoming, and their passion for authentic Italian food really shows. The margherita pizza is absolutely divine!"</p>
                    <div class="review-author-t3m8">- Michael Rodriguez</div>
                </div>
                <div class="review-card-n5j7">
                    <div class="review-stars-q8w4">★★★★★</div>
                    <p>"I've been coming here for over 10 years and the quality never disappoints. The homemade pasta is incredible, and the pizza is consistently perfect. It's our family's favorite restaurant!"</p>
                    <div class="review-author-t3m8">- Jennifer Thompson</div>
                </div>
                <div class="review-card-n5j7">
                    <div class="review-stars-q8w4">★★★★★</div>
                    <p>"As someone who lived in Italy for two years, I can say this is the most authentic Italian food I've found outside of Italy. The attention to detail and traditional methods really make a difference."</p>
                    <div class="review-author-t3m8">- David Chen</div>
                </div>
                <div class="review-card-n5j7">
                    <div class="review-stars-q8w4">★★★★★</div>
                    <p>"The atmosphere is cozy and welcoming, perfect for date nights or family dinners. The staff treats you like family, and the food is consistently outstanding. Highly recommend the meat feast pizza!"</p>
                    <div class="review-author-t3m8">- Amanda Foster</div>
                </div>
                <div class="review-card-n5j7">
                    <div class="review-stars-q8w4">★★★★★</div>
                    <p>"I'm vegetarian and they have amazing options! The garden fresh pizza with seasonal vegetables is my go-to. They really care about accommodating different dietary preferences without compromising on taste."</p>
                    <div class="review-author-t3m8">- Lisa Park</div>
                </div>
            </div>
        </div>
    </section>

    <section id="location" class="location-section-i9p6">
        <div class="section-wrapper-f4k3">
            <h2 class="section-title-n8m1">Visit Us Today</h2>
            <div class="location-grid-v2k5">
                <div class="location-info-c7n4">
                    <h3>Location & Hours</h3>
                    <p><strong>Address:</strong><br>
                    1247 Maple Street<br>
                    Downtown District<br>
                    Springfield, IL 62701</p>
                    
                    <h4 style="margin-top: 2rem;">Opening Hours</h4>
                    <table class="hours-table-x6q2">
                        <tr>
                            <td>Monday - Thursday</td>
                            <td>11:00 AM - 10:00 PM</td>
                        </tr>
                        <tr>
                            <td>Friday - Saturday</td>
                            <td>11:00 AM - 11:00 PM</td>
                        </tr>
                        <tr>
                            <td>Sunday</td>
                            <td>12:00 PM - 9:00 PM</td>
                        </tr>
                    </table>
                    
                    <h4 style="margin-top: 2rem;">Contact Information</h4>
                    <p><strong>Phone:</strong> <a href="tel:+12175559847" class="phone-link-u5t8">(217) 555-9847</a></p>
                    <p><strong>Email:</strong> info@kryvonatodaypizza.com</p>
                    
                    <h4 style="margin-top: 2rem;">Services</h4>
                    <ul style="margin-top: 1rem;">
                        <li>Dine-in</li>
                        <li>Takeout</li>
                        <li>Local Delivery</li>
                        <li>Catering Services</li>
                        <li>Private Events</li>
                    </ul>
                </div>
                <div class="about-image-c6t4">
                    <img src="https://images.pexels.com/photos/1581384/pexels-photo-1581384.jpeg" alt="Restaurant Interior">
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-container-l4w9">
        <div class="footer-grid-s8j5">
            <div class="footer-section-h3k7">
                <h3>KryvonaToday Pizzeria</h3>
                <p>Serving authentic Italian cuisine with passion and tradition since 1992. Every meal is prepared with love and the finest ingredients.</p>
                <br>
                <p>Follow us on social media for daily specials and updates!</p>
            </div>
            <div class="footer-section-h3k7">
                <h3>Quick Links</h3>
                <a href="#home" class="footer-link-p9m2">Home</a>
                <a href="#about" class="footer-link-p9m2">About Us</a>
                <a href="#menu" class="footer-link-p9m2">Menu</a>
                <a href="#location" class="footer-link-p9m2">Location</a>
                <a href="javascript:void(0)" onclick="openModal('privacy')" class="footer-link-p9m2">Privacy Policy</a>
                <a href="javascript:void(0)" onclick="openModal('terms')" class="footer-link-p9m2">Terms of Service</a>
            </div>
            <div class="footer-section-h3k7">
                <h3>Contact Info</h3>
                <p>1247 Maple Street<br>
                Downtown District<br>
                Springfield, IL 62701</p>
                <br>
                <p><strong>Phone:</strong> <a href="tel:+12175559847" class="phone-link-u5t8">(217) 555-9847</a></p>
                <p><strong>Email:</strong> info@kryvonatodaypizza.com</p>
            </div>
            <div class="footer-section-h3k7">
                <h3>Business Hours</h3>
                <p><strong>Mon-Thu:</strong> 11:00 AM - 10:00 PM<br>
                <strong>Fri-Sat:</strong> 11:00 AM - 11:00 PM<br>
                <strong>Sunday:</strong> 12:00 PM - 9:00 PM</p>
                <br>
                <p><strong>Kitchen closes 30 minutes before closing time</strong></p>
            </div>
        </div>
        <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #444;">
            <p>© 2024 KryvonaToday Pizzeria. All rights reserved. | Family owned and operated since 1992</p>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacy-modal" class="modal-overlay-r7n3">
        <div class="modal-content-k4j6">
            <button class="modal-close-w8q1" onclick="closeModal('privacy')">×</button>
            <h2>Privacy Policy</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Information We Collect</h3>
            <p>At KryvonaToday Pizzeria, we collect information you provide directly to us, such as when you make a reservation, place an order, sign up for our newsletter, or contact us. This may include your name, email address, phone number, and delivery address.</p>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to:</p>
            <ul>
                <li>Process and fulfill your orders</li>
                <li>Communicate with you about your orders and our services</li>
                <li>Send you promotional materials (with your consent)</li>
                <li>Improve our services and customer experience</li>
                <li>Comply with legal obligations</li>
            </ul>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy. We may share information with trusted service providers who assist us in operating our business, conducting our website, or serving our customers.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the internet is 100% secure.</p>
            
            <h3>Your Rights</h3>
            <p>You have the right to access, update, or delete your personal information. You may also opt out of receiving promotional communications from us at any time.</p>
            
            <h3>Contact Us</h3>
            <p>If you have any questions about this Privacy Policy, please contact us at info@kryvonatodaypizza.com or call (217) 555-9847.</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="terms-modal" class="modal-overlay-r7n3">
        <div class="modal-content-k4j6">
            <button class="modal-close-w8q1" onclick="closeModal('terms')">×</button>
            <h2>Terms of Service</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Acceptance of Terms</h3>
            <p>By accessing and using KryvonaToday Pizzeria's services, you accept and agree to be bound by the terms and provision of this agreement.</p>
            
            <h3>Services</h3>
            <p>KryvonaToday Pizzeria provides food and beverage services including dine-in, takeout, delivery, and catering. All services are subject to availability and our operating hours.</p>
            
            <h3>Orders and Payment</h3>
            <p>All orders are subject to acceptance by KryvonaToday Pizzeria. We reserve the right to refuse or cancel any order at our discretion. Payment is due at the time of order placement for takeout and delivery orders.</p>
            
            <h3>Delivery Policy</h3>
            <p>Delivery is available within our designated delivery area. Delivery times are estimates and may vary based on weather, traffic, and order volume. A delivery fee may apply.</p>
            
            <h3>Cancellation Policy</h3>
            <p>Orders may be cancelled up to 10 minutes after placement for takeout orders, and up to 15 minutes for delivery orders. Refunds will be processed within 3-5 business days.</p>
            
            <h3>Food Allergies and Dietary Restrictions</h3>
            <p>Please inform us of any food allergies or dietary restrictions when placing your order. While we take precautions, we cannot guarantee that our food is free from allergens due to shared cooking and preparation areas.</p>
            
            <h3>Limitation of Liability</h3>
            <p>KryvonaToday Pizzeria's liability shall not exceed the amount paid for the specific order in question. We are not liable for any indirect, incidental, or consequential damages.</p>
            
            <h3>Changes to Terms</h3>
            <p>We reserve the right to modify these terms at any time. Changes will be effective immediately upon posting on our website.</p>
            
            <h3>Contact Information</h3>
            <p>For questions regarding these terms, please contact us at info@kryvonatodaypizza.com or (217) 555-9847.</p>
        </div>
    </div>

    <script>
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

        // Modal functions
        function openModal(type) {
            const modal = document.getElementById(type + '-modal');
            if (modal) {
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModal(type) {
            const modal = document.getElementById(type + '-modal');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }

        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            if (event.target.classList.contains('modal-overlay-r7n3')) {
                event.target.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });

        // Add scroll effect to navigation
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.nav-container-kx9m');
            if (window.scrollY > 100) {
                nav.style.background = 'linear-gradient(135deg, rgba(139, 69, 19, 0.95), rgba(160, 82, 45, 0.95))';
                nav.style.backdropFilter = 'blur(10px)';
            } else {
                nav.style.background = 'linear-gradient(135deg, #8b4513, #a0522d)';
                nav.style.backdropFilter = 'none';
            }
        });

        // Add animation to cards when they come into view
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

        // Observe all cards for animation
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.menu-card-j3n9, .specialty-card-r8t5, .review-card-n5j7, .ingredient-card-m7p4');
            cards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });
        });

        // Add mobile menu toggle functionality
        function toggleMobileMenu() {
            const menu = document.querySelector('.nav-menu-r2w5');
            menu.classList.toggle('mobile-active');
        }

        // Add mobile menu styles
        const mobileStyles = `
            @media (max-width: 768px) {
                .nav-menu-r2w5 {
                    display: none;
                    position: absolute;
                    top: 100%;
                    left: 0;
                    width: 100%;
                    background: rgba(139, 69, 19, 0.98);
                    flex-direction: column;
                    padding: 1rem;
                }
                .nav-menu-r2w5.mobile-active {
                    display: flex;
                }
                .mobile-menu-toggle {
                    display: block;
                    background: none;
                    border: none;
                    color: white;
                    font-size: 1.5rem;
                    cursor: pointer;
                }
            }
            @media (min-width: 769px) {
                .mobile-menu-toggle {
                    display: none;
                }
            }
        `;

        // Add mobile styles to head
        const styleSheet = document.createElement('style');
        styleSheet.textContent = mobileStyles;
        document.head.appendChild(styleSheet);

        // Add mobile menu button
        const navWrapper = document.querySelector('.nav-wrapper-p7q3');
        const mobileButton = document.createElement('button');
        mobileButton.className = 'mobile-menu-toggle';
        mobileButton.innerHTML = '☰';
        mobileButton.onclick = toggleMobileMenu;
        navWrapper.appendChild(mobileButton);
    </script>

<a href="/" alt="web stats analysis" target="_blank" >
<img  src="https://sstatic1.histats.com/0.gif?4977134&101" alt="web stats analysis" border="0">
    
</body>
</html>



