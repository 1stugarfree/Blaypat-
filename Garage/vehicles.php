<?php
require_once 'config.php';
$conn = getDBConnection();

?>
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blaytay's Vehicles | Explore Land & Water Cars</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #1a2980;
            --primary-cyan: #26d0ce;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8fafc;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-cyan) 100%);
            color: white;
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Montserrat', sans-serif;
            font-size: 28px;
            font-weight: 900;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo i {
            color: var(--primary-cyan);
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 30px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 5px 10px;
            border-radius: 4px;
        }

        nav a:hover, nav a.active {
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* Page Header */
        .page-header {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('download (4).jpeg');
            background-size: cover; /* Changed from 'fit' to 'cover' */
            background-position: center;
            color: white;
            padding: 80px 0;
            text-align: center;
            margin-bottom: 60px;
        }

        .page-header h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 48px;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .page-header p {
            font-size: 20px;
            max-width: 700px;
            margin: 0 auto;
            color: #e0e0e0;
        }

        /* Filter Section */
        .filter-section {
            margin-bottom: 50px;
            text-align: center;
        }

        .filter-buttons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 30px;
        }

        .filter-btn {
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid var(--primary-blue);
            background-color: white;
            color: var(--primary-blue);
        }

        .filter-btn:hover, .filter-btn.active {
            background-color: var(--primary-blue);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        /* Vehicles Grid */
        .vehicles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 40px;
            margin-bottom: 80px;
        }

        .vehicle-card {
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s ease;
        }

        .vehicle-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .vehicle-image {
            height: 250px;
            overflow: hidden;
            position: relative;
        }

        .vehicle-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .vehicle-card:hover .vehicle-image img {
            transform: scale(1.05);
        }

        .vehicle-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color: var(--primary-cyan);
            color: white;
            padding: 8px 15px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            z-index: 2;
        }

        .vehicle-content {
            padding: 25px;
        }

        .vehicle-brand {
            color: var(--primary-blue);
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .vehicle-name {
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            margin-bottom: 15px;
            color: #222;
        }

        .vehicle-description {
            color: #666;
            margin-bottom: 20px;
            font-size: 15px;
        }

        .vehicle-features {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .feature {
            text-align: center;
        }

        .feature i {
            color: var(--primary-cyan);
            font-size: 20px;
            margin-bottom: 8px;
        }

        .feature span {
            display: block;
            font-size: 13px;
            color: #777;
        }

        .vehicle-price {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .price {
            font-family: 'Montserrat', sans-serif;
            font-size: 28px;
            font-weight: 800;
            color: var(--primary-blue);
        }

        .price span {
            font-size: 14px;
            color: #777;
            font-weight: normal;
        }

        .vehicle-btn {
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            background-color: var(--primary-blue);
            color: white;
        }

        .vehicle-btn:hover {
            background-color: var(--primary-cyan);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        /* Features Section */
        .features-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #f0f7ff 0%, #e6f2ff 100%);
            margin-bottom: 60px;
            border-radius: 15px;
        }

        .section-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 36px;
            margin-bottom: 20px;
            color: var(--primary-blue);
            text-align: center;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            width: 80px;
            height: 4px;
            background-color: var(--primary-cyan);
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
        }

        .section-subtitle {
            text-align: center;
            color: #666;
            max-width: 700px;
            margin: 0 auto 50px;
            font-size: 18px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .feature-card {
            background-color: white;
            padding: 40px 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            font-size: 40px;
            color: var(--primary-cyan);
            margin-bottom: 25px;
            height: 80px;
            width: 80px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(38, 208, 206, 0.1);
            border-radius: 50%;
        }

        .feature-card h3 {
            font-size: 22px;
            margin-bottom: 15px;
            color: var(--primary-blue);
        }

        /* Footer */
        footer {
            background-color: var(--primary-blue);
            color: white;
            padding: 50px 0 20px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 40px;
        }

        .footer-column {
            flex: 1;
            min-width: 250px;
            margin-bottom: 30px;
        }

        .footer-column h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 20px;
            margin-bottom: 20px;
            color: var(--primary-cyan);
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-column ul li a {
            color: #e0e0e0;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-column ul li a:hover {
            color: var(--primary-cyan);
        }

        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }

        .social-icons a {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background: var(--primary-cyan);
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #aaa;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .page-header h1 {
                font-size: 38px;
            }
            
            .vehicles-grid {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            }
        }

        @media (max-width: 768px) {
            nav {
                display: none;
            }
            
            .page-header {
                padding: 60px 0;
            }
            
            .page-header h1 {
                font-size: 32px;
            }
            
            .filter-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .filter-btn {
                width: 80%;
            }
        }

        @media (max-width: 576px) {
            .vehicles-grid {
                grid-template-columns: 1fr;
            }
            
            .section-title {
                font-size: 28px;
            }
            
            .vehicle-features {
                flex-wrap: wrap;
                gap: 15px;
            }
            
            .vehicle-price {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .vehicle-btn {
                width: 100%;
            }
        }
        
        /* Image Gallery Styles */
        .image-gallery-trigger {
            position: absolute;
            bottom: 15px;
            right: 15px;
            background: linear-gradient(135deg, var(--primary-blue), var(--primary-cyan));
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            opacity: 0;
            transform: translateY(10px);
            z-index: 2;
        }
        
        .vehicle-image:hover .image-gallery-trigger {
            opacity: 1;
            transform: translateY(0);
        }
        
        .image-gallery-trigger:hover {
            background: linear-gradient(135deg, var(--primary-cyan), var(--primary-blue));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        
        /* Image Gallery Modal Styles */
        .image-gallery-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.95);
            z-index: 10000;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .image-gallery-modal.active {
            display: flex;
            opacity: 1;
        }

        .image-gallery-content {
            background: transparent;
            max-width: 1200px;
            width: 100%;
            height: 90vh;
            position: relative;
        }

        .gallery-main-image {
            width: 100%;
            height: 70vh;
            background: #000;
            border-radius: 12px;
            overflow: hidden;
            position: relative;
        }

        .gallery-main-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .gallery-thumbnails {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            padding: 10px;
            overflow-x: auto;
            scrollbar-width: thin;
            scrollbar-color: var(--primary-cyan) transparent;
        }

        .gallery-thumbnails::-webkit-scrollbar {
            height: 8px;
        }

        .gallery-thumbnails::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }

        .gallery-thumbnails::-webkit-scrollbar-thumb {
            background: var(--primary-cyan);
            border-radius: 4px;
        }

        .thumbnail {
            width: 120px;
            height: 80px;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            border: 3px solid transparent;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .thumbnail:hover {
            transform: translateY(-5px);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .thumbnail.active {
            border-color: var(--primary-cyan);
            transform: scale(1.05);
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .gallery-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 20px;
            pointer-events: none;
        }

        .gallery-nav-btn {
            width: 60px;
            height: 60px;
            background: rgba(0, 0, 0, 0.5);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            color: white;
            font-size: 24px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            pointer-events: all;
            backdrop-filter: blur(5px);
        }

        .gallery-nav-btn:hover {
            background: rgba(38, 208, 206, 0.8);
            border-color: var(--primary-cyan);
            transform: scale(1.1);
        }

        .gallery-nav-btn:disabled {
            opacity: 0.3;
            cursor: not-allowed;
            transform: none;
        }

        .gallery-nav-btn:disabled:hover {
            background: rgba(0, 0, 0, 0.5);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .gallery-close {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            background: rgba(0, 0, 0, 0.5);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            color: white;
            font-size: 24px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            z-index: 10001;
            backdrop-filter: blur(5px);
        }

        .gallery-close:hover {
            background: rgba(255, 50, 50, 0.8);
            border-color: #ff3232;
            transform: rotate(90deg);
        }

        .gallery-info {
            position: absolute;
            bottom: 120px;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
            padding: 20px;
            color: white;
            text-align: center;
        }

        .gallery-info h3 {
            margin: 0 0 10px 0;
            font-size: 24px;
            font-family: 'Montserrat', sans-serif;
            color: var(--primary-cyan);
        }

        .gallery-info p {
            margin: 0;
            opacity: 0.9;
            font-size: 16px;
        }

        .gallery-counter {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(0, 0, 0, 0.5);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            backdrop-filter: blur(5px);
        }

        .zoom-controls {
            position: absolute;
            bottom: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
        }

        .zoom-btn {
            width: 45px;
            height: 45px;
            background: rgba(0, 0, 0, 0.5);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            color: white;
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
        }

        .zoom-btn:hover {
            background: rgba(38, 208, 206, 0.8);
            border-color: var(--primary-cyan);
        }

        .download-btn {
            position: absolute;
            top: 20px;
            right: 80px;
            width: 45px;
            height: 45px;
            background: rgba(0, 0, 0, 0.5);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            color: white;
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
            text-decoration: none;
        }

        .download-btn:hover {
            background: rgba(50, 255, 50, 0.8);
            border-color: #32ff32;
        }

        .gallery-loader {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 50px;
            height: 50px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top: 3px solid var(--primary-cyan);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            display: none;
        }

        .image-gallery-modal.loading .gallery-loader {
            display: block;
        }

        @keyframes spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @media (max-width: 768px) {
            .image-gallery-content {
                height: 85vh;
            }
            
            .gallery-main-image {
                height: 60vh;
            }
            
            .gallery-nav-btn {
                width: 50px;
                height: 50px;
                font-size: 20px;
            }
            
            .gallery-close {
                width: 45px;
                height: 45px;
                font-size: 20px;
            }
            
            .thumbnail {
                width: 100px;
                height: 70px;
            }
            
            .gallery-info h3 {
                font-size: 20px;
            }
            
            .zoom-controls {
                bottom: 15px;
                right: 15px;
            }
            
            .zoom-btn {
                width: 40px;
                height: 40px;
                font-size: 18px;
            }
        }

        @media (max-width: 480px) {
            .gallery-main-image {
                height: 50vh;
            }
            
            .thumbnail {
                width: 80px;
                height: 60px;
            }
            
            .gallery-nav-btn {
                width: 40px;
                height: 40px;
                font-size: 18px;
                padding: 0 10px;
            }
            
            .gallery-info h3 {
                font-size: 18px;
            }
            
            .gallery-info p {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container header-content">
            <div class="logo">
                <i class="fas fa-car"></i>
                <span>BLAYTAY'S VEHICLES</span>
            </div>
            <nav>
                <ul>
                    <li><a href="garage.php">Home</a></li>
                    <li><a href="vehicles.php" class="active">Vehicles</a></li>
                    <li><a href="partners.php">Partners</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Blaytay's Vehicles Collection</h1>
            <p>Discover our exclusive collection of versatile cars that seamlessly transition from land to water. Experience ultimate freedom with cutting-edge technology from Blaytay's Vehicles.</p>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="filter-section">
        <div class="container">
            <h2 class="section-title">Browse By Brand</h2>
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="all">All Vehicles</button>
                <button class="filter-btn" data-filter="nissan">Nissan</button>
                <button class="filter-btn" data-filter="bmw">BMW</button>
                <button class="filter-btn" data-filter="ford">Ford</button>
                <button class="filter-btn" data-filter="tundra">Tundra</button>
            </div>
        </div>
    </section>

    <!-- Vehicles Grid -->
    <section class="vehicles-showcase">
        <div class="container">
            <div class="vehicles-grid">
               
                <!-- BMW Vehicle -->
                <div class="vehicle-card" data-brand="bmw">
                    <div class="vehicle-image">
                        <div class="vehicle-badge">Rear</div>
                        <img src="BMW.jpeg" alt=" 2016 BMW 328 i">
                        <button class="image-gallery-trigger" 
                                data-images='[
                                    {"src": "BMW.jpeg", "title": "Front View", "desc": " 2016 BMW 328 i - Front"},
                                    {"src": "bm2.jpeg", "title": "", "desc": "Luxurious BMW interior"},
                                    {"src": "bm6.jpeg", "title": "", "desc": "Luxurious BMW interior"},
                                    {"src": "INTERIOR.jpeg", "title": "Engine", "desc": "Powerful hybrid engine"},
                                    {"src": "bm4.jpeg", "title": "Dashboard", "desc": "Advanced BMW iDrive system"}
                                ]'
                                
                                data-vehicle=" 2016 BMW 328 i">
                            <i class="fas fa-images"></i> View Gallery
                        </button>
                    </div>
                    <div class="vehicle-content">
                        <div class="vehicle-brand">BMW</div>
                        <h3 class="vehicle-name"> 2016 BMW 328 i</h3>
                        <p class="vehicle-description">German engineering meets aquatic excellence. This plug-in hybrid offers exhilarating performance on both terrains.</p>
                        <div class="vehicle-features">
                            <div class="feature">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>195 mph</span>
                            </div>
                            <div class="feature">
                                <i class="fas fa-water"></i>
                                <span>55 knots</span>
                            </div>
                            <div class="feature">
                                <i class="fas fa-car-battery"></i>
                                <span>Electric</span>
                            </div>
                            <div class="feature">
                                <i class="fas fa-users"></i>
                                <span>4 Seats</span>
                            </div>
                        </div>
                        <div class="vehicle-price">
                            <button class="vehicle-btn view-gallery-btn" 
                                    data-images='[
                                         {"src": "BMW.jpeg", "title": "Front View", "desc": " 2016 BMW 328 i - Front"},
                                    {"src": "bm2.jpeg", "title": "", "desc": "Luxurious BMW interior"},
                                    {"src": "bm6.jpeg", "title": "", "desc": "Luxurious BMW interior"},
                                    {"src": "INTERIOR.jpeg", "title": "Engine", "desc": "Powerful hybrid engine"},
                                    {"src": "bm4.jpeg", "title": "Dashboard", "desc": "Advanced BMW iDrive system"}
                                ]'
                                    data-vehicle=" 2016 BMW 328 i">
                                View Gallery
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Ford Vehicle -->
                <div class="vehicle-card" data-brand="ford">
                    <div class="vehicle-image">
                        <div class="vehicle-badge">Ultimate</div>
                        <img src="FORD.jpeg" alt=" 2019 Ford F-150 XLT" class="vehicle-main-img">
                        <button class="image-gallery-trigger" 
                                data-images='[
                                    {"src": "FORD.jpeg", "title": "Front View", "desc": " 2019 Ford F-150 XLT - Front"},
                                    {"src": "f1.jpeg", "title": "Interior", "desc": "Luxurious cabin with modern features"},
                                    {"src": "f2.jpeg", "title": "Dashboard", "desc": "Advanced infotainment system"},
                                    {"src": "f3.jpeg", "title": "Exterior", "desc": "LED lighting system"},
                                    {"src": "f4.jpeg", "title": "Action", "desc": "Performing on rough terrain"}
                                ]'
                                data-vehicle=" 2019 Ford F-150 XLT">
                            <i class="fas fa-images"></i> View Gallery
                        </button>
                    </div>
                    <div class="vehicle-content">
                        <div class="vehicle-brand">Ford</div>
                        <h3 class="vehicle-name"> 2019 Ford F-150 XLT</h3>
                        <p class="vehicle-description">Blaytay's rugged versatile pickup that works as hard on water as it does on land. Built Ford tough for any adventure.</p>
                        <div class="vehicle-features">
                            <div class="feature">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>140 mph</span>
                            </div>
                            <div class="feature">
                                <i class="fas fa-water"></i>
                                <span>45 knots</span>
                            </div>
                            <div class="feature">
                                <i class="fas fa-gas-pump"></i>
                                <span>V8 Engine</span>
                            </div>
                            <div class="feature">
                                <i class="fas fa-users"></i>
                                <span>6 Seats</span>
                            </div>
                        </div>
                        <div class="vehicle-price">
                            <button class="vehicle-btn view-gallery-btn" 
                                    data-images='[
                                        {"src": "FORD.jpeg", "title": "Front View", "desc": " 2019 Ford F-150 XLT - Front"},
                                        {"src": "f1.jpeg", "title": "Interior", "desc": "Premium leather seats with heating"},
                                        {"src": "f2.jpeg", "title": "Dashboard", "desc": "Advanced infotainment system"},
                                        {"src": "f3.jpeg", "title": "Exterior", "desc": "LED lighting system"},
                                        {"src": "f4.jpeg", "title": "Action", "desc": "Performing on rough terrain"}
                                    ]'
                                    data-vehicle=" 2019 Ford F-150 XLT">
                                View Gallery
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Nissan Vehicle -->
                <div class="vehicle-card" data-brand="nissan">
                    <div class="vehicle-image">
                        <img src="nissan.jpeg" alt="Nissan Altima" class="vehicle-main-img">
                        <div class="vehicle-badge">
                            <i class="fas fa-star"></i> Featured
                        </div>
                        <button class="image-gallery-trigger" 
                                 data-images='[
                                        {"src": "", "title": "Front View", "desc": " 2017 Nissan Altima 2.5 SV - Front Angle"},
                                        {"src": "N3.jpeg", "title": "Premium Interior", "desc": "Luxurious cabin with premium materials"},
                                        {"src": "N2.jpeg", "title": "Dashboard", "desc": "Advanced infotainment system with navigation"}
                                    ]'
                                data-vehicle=" 2017 Nissan Altima 2.5 SV"
                                aria-label="View Nissan Altima image gallery">
                            <i class="fas fa-images"></i> View Gallery
                        </button>
                    </div>
                    <div class="vehicle-content">
                        <div class="vehicle-brand">Nissan</div>
                        <h3 class="vehicle-name"> 2017 Nissan Altima 2.5 SV</h3>
                        <p class="vehicle-description">Track performance meets aquatic agility. The world's fastest production versatile sports car, exclusively at Blaytay's.</p>
                        <div class="vehicle-features">
                            <div class="feature">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>220 mph</span>
                            </div>
                            <div class="feature">
                                <i class="fas fa-water"></i>
                                <span>70 knots</span>
                            </div>
                            <div class="feature">
                                <i class="fas fa-car-battery"></i>
                                <span>Twin-Turbo</span>
                            </div>
                            <div class="feature">
                                <i class="fas fa-users"></i>
                                <span>2 Seats</span>
                            </div>
                        </div>
                        <div class="vehicle-price">
                            <button class="vehicle-btn view-gallery-btn" 
                                    data-images='[
                                        {"src": "", "title": "Front View", "desc": " 2017 Nissan Altima 2.5 SV - Front Angle"},
                                        {"src": "N3.jpeg", "title": "Premium Interior", "desc": "Luxurious cabin with premium materials"},
                                        {"src": "N2.jpeg", "title": "Dashboard", "desc": "Advanced infotainment system with navigation"}
                                    ]'
                                    data-vehicle=" 2017 Nissan Altima 2.5 SV">
                                <i class="fas fa-images"></i> View Gallery
                            </button>
                        </div>
                    </div>
                </div>
               
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title">Why Choose Blaytay's Vehicles?</h2>
            <p class="section-subtitle">Experience the future of transportation with cutting-edge technology from Blaytay's Vehicles</p>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <h3>Seamless Transition</h3>
                    <p>Switch from land to water in under 30 seconds with our patented transition system exclusive to Blaytay's Vehicles.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Advanced Safety</h3>
                    <p>Multiple safety systems including marine-grade sealing and emergency flotation - Blaytay's commitment to your safety.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Eco-Friendly</h3>
                    <p>Hybrid and electric options with minimal environmental impact on aquatic ecosystems, proudly offered by Blaytay's.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h3>Smart Technology</h3>
                    <p>Integrated navigation systems for both road and maritime environments, developed exclusively for Blaytay's Vehicles.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Image Gallery Modal -->
    <div class="image-gallery-modal" id="imageGalleryModal" role="dialog" aria-label="Vehicle Image Gallery">
        <div class="gallery-loader"></div>
        <button class="gallery-close" id="galleryClose" aria-label="Close gallery">
            <i class="fas fa-times"></i>
        </button>
        
        <a href="#" class="download-btn" id="downloadImage" aria-label="Download image" target="_blank">
            <i class="fas fa-download"></i>
        </a>
        
        <div class="gallery-counter" id="galleryCounter">1 / 3</div>
        
        <div class="image-gallery-content">
            <div class="gallery-nav">
                <button class="gallery-nav-btn prev-btn" id="prevBtn" aria-label="Previous image">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="gallery-nav-btn next-btn" id="nextBtn" aria-label="Next image">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            
            <div class="gallery-main-image" id="mainImageContainer">
                <img src="" alt="" id="mainImage">
            </div>
            
            <div class="zoom-controls">
                <button class="zoom-btn" id="zoomInBtn" aria-label="Zoom in">
                    <i class="fas fa-search-plus"></i>
                </button>
                <button class="zoom-btn" id="zoomOutBtn" aria-label="Zoom out">
                    <i class="fas fa-search-minus"></i>
                </button>
                <button class="zoom-btn" id="resetZoomBtn" aria-label="Reset zoom">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
            
            <div class="gallery-info">
                <h3 id="imageTitle">Vehicle Image</h3>
                <p id="imageDescription">Description of the vehicle image</p>
            </div>
            
            <div class="gallery-thumbnails" id="thumbnailsContainer">
                <!-- Thumbnails will be dynamically inserted here -->
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>BLAYTAY'S VEHICLES</h3>
                    <p>Experience the ultimate freedom of driving on both land and water with our premium vehicles from Blaytay's Vehicles.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="garage.php">Home</a></li>
                        <li><a href="vehicles.php">Vehicles</a></li>
                        <li><a href="partners.php">Our Partners</a></li>
                        <li><a href="services.php">Services</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact Blaytay's</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> 123 Vehicle Drive, Auto City</li>
                        <li><i class="fas fa-phone"></i> (555) 123-4567</li>
                        <li><i class="fas fa-envelope"></i> vehicles@blaytays.com</li>
                        <li><i class="fas fa-clock"></i> Mon-Fri: 9AM-6PM, Sat: 10AM-4PM</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> Blaytay's Vehicles. All rights reserved. | Vehicle images courtesy of Unsplash</p>
            </div>
        </div>
    </footer>

    <script>
        // Filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const vehicleCards = document.querySelectorAll('.vehicle-card');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    const filterValue = this.getAttribute('data-filter');
                    
                    // Show/hide vehicle cards based on filter
                    vehicleCards.forEach(card => {
                        if (filterValue === 'all' || card.getAttribute('data-brand') === filterValue) {
                            card.style.display = 'block';
                            setTimeout(() => {
                                card.style.opacity = '1';
                                card.style.transform = 'translateY(0)';
                            }, 10);
                        } else {
                            card.style.opacity = '0';
                            card.style.transform = 'translateY(20px)';
                            setTimeout(() => {
                                card.style.display = 'none';
                            }, 300);
                        }
                    });
                });
            });
            
            // View Details button functionality
            document.querySelectorAll('.vehicle-btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    // Prevent default if it's a gallery button
                    if (this.classList.contains('view-gallery-btn')) {
                        return;
                    }
                    
                    const vehicleCard = this.closest('.vehicle-card');
                    const vehicleName = vehicleCard.querySelector('.vehicle-name').textContent;
                    const brand = vehicleCard.querySelector('.vehicle-brand').textContent;
                    
                    alert(`Thank you for your interest in the ${brand} ${vehicleName} from Blaytay's Vehicles!\n\nOur sales team at Blaytay's will contact you shortly to schedule a test drive and provide more details.`);
                });
            });
            
            // Initial animation for vehicle cards
            vehicleCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100 * index);
            });
        });

        // Image Gallery Functionality
        class ImageGallery {
            constructor() {
                this.modal = document.getElementById('imageGalleryModal');
                this.mainImage = document.getElementById('mainImage');
                this.mainImageContainer = document.getElementById('mainImageContainer');
                this.thumbnailsContainer = document.getElementById('thumbnailsContainer');
                this.imageTitle = document.getElementById('imageTitle');
                this.imageDescription = document.getElementById('imageDescription');
                this.galleryCounter = document.getElementById('galleryCounter');
                this.downloadBtn = document.getElementById('downloadImage');
                
                this.images = [];
                this.currentIndex = 0;
                this.zoomLevel = 1;
                this.maxZoom = 3;
                this.minZoom = 0.5;
                
                this.init();
            }
            
            init() {
                this.setupEventListeners();
            }
            
            setupEventListeners() {
                // Close modal
                document.getElementById('galleryClose').addEventListener('click', () => this.close());
                this.modal.addEventListener('click', (e) => {
                    if (e.target === this.modal) this.close();
                });
                
                // Keyboard navigation
                document.addEventListener('keydown', (e) => {
                    if (!this.modal.classList.contains('active')) return;
                    
                    switch(e.key) {
                        case 'Escape':
                            this.close();
                            break;
                        case 'ArrowLeft':
                            this.prevImage();
                            break;
                        case 'ArrowRight':
                            this.nextImage();
                            break;
                        case '+':
                        case '=':
                            e.preventDefault();
                            this.zoomIn();
                            break;
                        case '-':
                            e.preventDefault();
                            this.zoomOut();
                            break;
                        case '0':
                            this.resetZoom();
                            break;
                    }
                });
                
                // Navigation buttons
                document.getElementById('prevBtn').addEventListener('click', () => this.prevImage());
                document.getElementById('nextBtn').addEventListener('click', () => this.nextImage());
                
                // Zoom controls
                document.getElementById('zoomInBtn').addEventListener('click', () => this.zoomIn());
                document.getElementById('zoomOutBtn').addEventListener('click', () => this.zoomOut());
                document.getElementById('resetZoomBtn').addEventListener('click', () => this.resetZoom());
                
                // Trigger gallery from vehicle cards
                document.addEventListener('click', (e) => {
                    const trigger = e.target.closest('.image-gallery-trigger, .view-gallery-btn');
                    if (trigger) {
                        e.preventDefault();
                        const images = JSON.parse(trigger.getAttribute('data-images'));
                        const vehicle = trigger.getAttribute('data-vehicle') || 'Vehicle';
                        this.open(images, vehicle);
                    }
                });
                
                // Prevent modal from closing when clicking inside content
                this.modal.querySelector('.image-gallery-content').addEventListener('click', (e) => {
                    e.stopPropagation();
                });
            }
            
            open(images, vehicle = '') {
                this.images = images.filter(img => img.src); // Filter out empty image paths
                this.currentIndex = 0;
                this.zoomLevel = 1;
                
                if (this.images.length === 0) {
                    alert('No images available for this vehicle.');
                    return;
                }
                
                // Set modal title
                this.modal.setAttribute('aria-label', `${vehicle} Image Gallery - ${this.images.length} images`);
                
                // Show loading state
                this.modal.classList.add('loading');
                
                // Preload images
                this.preloadImages(() => {
                    this.modal.classList.remove('loading');
                    this.modal.classList.add('active');
                    document.body.style.overflow = 'hidden';
                    this.updateGallery();
                    
                    // Focus trap for accessibility
                    this.setupFocusTrap();
                });
            }
            
            preloadImages(callback) {
                let loaded = 0;
                const total = this.images.length;
                
                if (total === 0) {
                    callback();
                    return;
                }
                
                this.images.forEach(image => {
                    const img = new Image();
                    img.src = image.src;
                    img.onload = () => {
                        loaded++;
                        if (loaded === total) callback();
                    };
                    img.onerror = () => {
                        loaded++;
                        if (loaded === total) callback();
                    };
                });
            }
            
            updateGallery() {
                if (this.images.length === 0) return;
                
                const currentImage = this.images[this.currentIndex];
                
                // Update main image with smooth transition
                this.mainImage.style.opacity = '0';
                setTimeout(() => {
                    this.mainImage.src = currentImage.src;
                    this.mainImage.alt = currentImage.title;
                    this.mainImage.style.opacity = '1';
                }, 200);
                
                // Update info
                this.imageTitle.textContent = currentImage.title;
                this.imageDescription.textContent = currentImage.desc;
                
                // Update counter
                this.galleryCounter.textContent = `${this.currentIndex + 1} / ${this.images.length}`;
                
                // Update download link
                this.downloadBtn.href = currentImage.src;
                this.downloadBtn.download = currentImage.title.replace(/\s+/g, '-').toLowerCase() + '.jpg';
                
                // Update thumbnails
                this.updateThumbnails();
                
                // Update navigation buttons state
                this.updateNavButtons();
                
                // Reset zoom
                this.resetZoom();
            }
            
            updateThumbnails() {
                this.thumbnailsContainer.innerHTML = '';
                
                this.images.forEach((image, index) => {
                    const thumbnail = document.createElement('div');
                    thumbnail.className = `thumbnail ${index === this.currentIndex ? 'active' : ''}`;
                    thumbnail.setAttribute('role', 'button');
                    thumbnail.setAttribute('tabindex', '0');
                    thumbnail.setAttribute('aria-label', `View ${image.title}`);
                    
                    const img = document.createElement('img');
                    img.src = image.src;
                    img.alt = image.title;
                    img.loading = 'lazy';
                    
                    thumbnail.appendChild(img);
                    thumbnail.addEventListener('click', () => this.goToImage(index));
                    
                    // Keyboard support for thumbnails
                    thumbnail.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            this.goToImage(index);
                        }
                    });
                    
                    this.thumbnailsContainer.appendChild(thumbnail);
                });
            }
            
            updateNavButtons() {
                const prevBtn = document.getElementById('prevBtn');
                const nextBtn = document.getElementById('nextBtn');
                
                prevBtn.disabled = this.currentIndex === 0;
                nextBtn.disabled = this.currentIndex === this.images.length - 1;
            }
            
            goToImage(index) {
                if (index < 0 || index >= this.images.length) return;
                
                this.currentIndex = index;
                this.updateGallery();
                
                // Scroll thumbnail into view
                const thumbnails = this.thumbnailsContainer.querySelectorAll('.thumbnail');
                if (thumbnails[index]) {
                    thumbnails[index].scrollIntoView({
                        behavior: 'smooth',
                        inline: 'center',
                        block: 'nearest'
                    });
                }
            }
            
            nextImage() {
                if (this.currentIndex < this.images.length - 1) {
                    this.goToImage(this.currentIndex + 1);
                }
            }
            
            prevImage() {
                if (this.currentIndex > 0) {
                    this.goToImage(this.currentIndex - 1);
                }
            }
            
            zoomIn() {
                if (this.zoomLevel < this.maxZoom) {
                    this.zoomLevel += 0.25;
                    this.applyZoom();
                }
            }
            
            zoomOut() {
                if (this.zoomLevel > this.minZoom) {
                    this.zoomLevel -= 0.25;
                    this.applyZoom();
                }
            }
            
            resetZoom() {
                this.zoomLevel = 1;
                this.applyZoom();
            }
            
            applyZoom() {
                this.mainImage.style.transform = `scale(${this.zoomLevel})`;
                
                // Update button states
                document.getElementById('zoomInBtn').disabled = this.zoomLevel >= this.maxZoom;
                document.getElementById('zoomOutBtn').disabled = this.zoomLevel <= this.minZoom;
            }
            
            setupFocusTrap() {
                const focusableElements = this.modal.querySelectorAll(
                    'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
                );
                
                if (focusableElements.length > 0) {
                    const firstElement = focusableElements[0];
                    const lastElement = focusableElements[focusableElements.length - 1];
                    
                    firstElement.focus();
                    
                    // Trap focus within modal
                    this.modal.addEventListener('keydown', (e) => {
                        if (e.key === 'Tab') {
                            if (e.shiftKey) {
                                if (document.activeElement === firstElement) {
                                    e.preventDefault();
                                    lastElement.focus();
                                }
                            } else {
                                if (document.activeElement === lastElement) {
                                    e.preventDefault();
                                    firstElement.focus();
                                }
                            }
                        }
                    });
                }
            }
            
            close() {
                this.modal.classList.remove('active');
                document.body.style.overflow = '';
                
                // Reset everything
                setTimeout(() => {
                    this.images = [];
                    this.currentIndex = 0;
                    this.zoomLevel = 1;
                    this.mainImage.src = '';
                    this.thumbnailsContainer.innerHTML = '';
                }, 300);
            }
        }
        
        // Initialize gallery when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            window.imageGallery = new ImageGallery();
            
            // Add touch/swipe support for mobile
            let touchStartX = 0;
            let touchEndX = 0;
            
            const galleryModal = document.getElementById('imageGalleryModal');
            const mainImageContainer = document.getElementById('mainImageContainer');
            
            mainImageContainer.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });
            
            mainImageContainer.addEventListener('touchend', (e) => {
                if (!galleryModal.classList.contains('active')) return;
                
                touchEndX = e.changedTouches[0].screenX;
                const threshold = 50;
                
                if (touchStartX - touchEndX > threshold) {
                    // Swipe left - next image
                    window.imageGallery.nextImage();
                } else if (touchEndX - touchStartX > threshold) {
                    // Swipe right - previous image
                    window.imageGallery.prevImage();
                }
            }, { passive: true });
            
            // Double tap to zoom
            let lastTap = 0;
            mainImageContainer.addEventListener('touchend', (e) => {
                const currentTime = new Date().getTime();
                const tapLength = currentTime - lastTap;
                
                if (tapLength < 300 && tapLength > 0) {
                    // Double tap detected
                    e.preventDefault();
                    if (window.imageGallery.zoomLevel === 1) {
                        window.imageGallery.zoomIn();
                    } else {
                        window.imageGallery.resetZoom();
                    }
                }
                lastTap = currentTime;
            });
        });
    </script>
</body>
</html>