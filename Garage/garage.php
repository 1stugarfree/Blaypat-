<?php
// You can add PHP code here if needed
// For example: session_start(), database connections, etc.
require_once 'config.php';

// Now you can use the constants and functions
$conn = getDBConnection();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blaytay's Cars | Drive on Land and Water</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@800;900&display=swap" rel="stylesheet">
    <style>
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

        /* Header Styles */
        header {
            background: linear-gradient(135deg, #1a2980 0%, #26d0ce 100%);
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
            color: #26d0ce;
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

        nav a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            z-index: 101;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1553440569-bcc63803a83d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1925&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            text-align: center;
            margin-bottom: 60px;
        }

        .hero h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 48px;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .hero p {
            font-size: 20px;
            max-width: 700px;
            margin: 0 auto 40px;
            color: #e0e0e0;
        }

        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }

        .btn {
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary {
            background-color: #26d0ce;
            color: white;
        }

        .btn-primary:hover {
            background-color: #1eb4b2;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .btn-secondary {
            background-color: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-secondary:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-3px);
        }

        /* Partners Section */
        .partners-section {
            padding: 60px 0;
            background-color: white;
            text-align: center;
            margin-bottom: 60px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-radius: 10px;
        }

        .section-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 32px;
            margin-bottom: 50px;
            color: #1a2980;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            width: 80px;
            height: 4px;
            background-color: #26d0ce;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
        }

        .partners-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            margin-top: 40px;
        }

        .partner-card {
            background-color: #f8fafc;
            padding: 30px 20px;
            border-radius: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .partner-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .partner-logo {
            font-size: 42px;
            color: #1a2980;
            margin-bottom: 15px;
            height: 80px;
            width: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
            border-radius: 50%;
            border: 2px solid rgba(26, 41, 128, 0.1);
        }

        .partner-name {
            font-weight: 700;
            font-size: 20px;
            color: #1a2980;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .partner-tagline {
            font-size: 14px;
            color: #666;
            font-style: italic;
            margin-top: 5px;
            max-width: 150px;
        }

        .partner-card:hover .partner-logo {
            background: linear-gradient(135deg, #26d0ce 0%, #1a2980 100%);
            color: white;
            border-color: rgba(38, 208, 206, 0.3);
        }

        /* Services Section */
        .services-section {
            padding: 60px 0;
            background-color: #f0f7ff;
            margin-bottom: 60px;
        }

        .services-content {
            display: flex;
            align-items: center;
            gap: 60px;
        }

        .services-text {
            flex: 1;
        }

        .services-text h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 32px;
            margin-bottom: 20px;
            color: #1a2980;
        }

        .services-text p {
            font-size: 18px;
            color: #555;
            margin-bottom: 30px;
        }

        .services-image {
            flex: 1;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .services-image img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.5s ease;
        }

        .services-image:hover img {
            transform: scale(1.05);
        }

        .service-features {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 30px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .feature i {
            color: #26d0ce;
            font-size: 22px;
            background-color: rgba(38, 208, 206, 0.1);
            padding: 12px;
            border-radius: 50%;
            min-width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .feature h4 {
            margin-bottom: 5px;
            color: #1a2980;
        }

        .feature p {
            font-size: 14px;
            color: #666;
            margin: 0;
        }

        /* Footer */
        footer {
            background-color: #1a2980;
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
            color: #26d0ce;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 10px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .footer-column ul li i {
            margin-top: 3px;
            color: #26d0ce;
            min-width: 20px;
        }

        .footer-column ul li a {
            color: #e0e0e0;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-column ul li a:hover {
            color: #26d0ce;
        }

        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background-color: #26d0ce;
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #aaa;
            font-size: 14px;
        }

        .copyright i {
            margin: 0 5px;
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 38px;
            }
            
            .partners-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .services-content {
                flex-direction: column;
            }
        }

        @media (max-width: 768px) {
            .header-content {
                flex-wrap: wrap;
            }
            
            nav {
                display: none;
                width: 100%;
                margin-top: 20px;
                background-color: rgba(26, 41, 128, 0.95);
                position: absolute;
                top: 100%;
                left: 0;
                padding: 20px;
                border-radius: 0 0 10px 10px;
            }
            
            nav.active {
                display: block;
            }
            
            nav ul {
                flex-direction: column;
                gap: 15px;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .hero {
                padding: 80px 0;
            }
            
            .hero h1 {
                font-size: 32px;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }
            
            .btn {
                width: 80%;
                max-width: 300px;
            }
            
            .service-features {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .partners-grid {
                grid-template-columns: 1fr;
            }
            
            .hero h1 {
                font-size: 28px;
            }
            
            .section-title {
                font-size: 26px;
            }
            
            .hero p {
                font-size: 18px;
                padding: 0 10px;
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
            <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle navigation menu">
                <i class="fas fa-bars"></i>
            </button>
            <nav id="mainNav">
                <ul>
                    <li><a href="garage.php">Home</a></li>
                    <li><a href="vehicles.php">Vehicles</a></li>
                    <li><a href="partners.php">Partners</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <h1>Explore Land and Sea Like Never Before!</h1>
            <p>Experience the Ultimate Freedom with Our Blaytay's Cars<br>Drive on Land and Water!</p>
            <div class="cta-buttons">
                <button class="btn btn-primary" id="buyCarBtn">BUY CAR</button>
                <button class="btn btn-secondary" id="sellCarBtn">SELL CAR</button>
            </div>
        </div>
    </section>

    <!-- Partners Section -->
    <section class="partners-section" id="partners">
        <div class="container">
            <h2 class="section-title">Our Car Brand Partners</h2>
            <div class="partners-grid">
                <div class="partner-card">
                    <div class="partner-logo">
                        <i class="fas fa-sun"></i>
                    </div>
                    <div class="partner-name">NISSAN</div>
                    <p class="partner-tagline">Innovation that excites</p>
                </div>
                <div class="partner-card">
                    <div class="partner-logo">
                        <i class="fas fa-chess-rook"></i>
                    </div>
                    <div class="partner-name">BMW</div>
                    <p class="partner-tagline">The ultimate driving machine</p>
                </div>
                <div class="partner-card">
                    <div class="partner-logo">
                        <i class="fas fa-horse-head"></i>
                    </div>
                    <div class="partner-name">FORD</div>
                    <p class="partner-tagline">Built Ford tough</p>
                </div>
                <div class="partner-card">
                    <div class="partner-logo">
                        <i class="fas fa-truck-pickup"></i>
                    </div>
                    <div class="partner-name">TUNDRA</div>
                    <p class="partner-tagline">Unstoppable performance</p>
                </div>
            </div>
        </div>
    </section>

   <!-- Services Section -->
<section class="services-section" id="services">
    <div class="container">
        <div class="services-content">
            <div class="services-text">
                <h2>Our Core Services</h2>
                <p>At Blaytay's Vehicles, we specialize in connecting buyers and sellers of premium Versatile vehicles with a streamlined, professional experience.</p>
                <div class="service-features">
                    <div class="feature">
                        <i class="fas fa-shopping-cart"></i>
                        <div>
                            <h4>Vehicle Purchasing</h4>
                            <p>Find your perfect Versatile vehicle from our curated collection</p>
                        </div>
                    </div>
                    <div class="feature">
                        <i class="fas fa-handshake"></i>
                        <div>
                            <h4>Vehicle Selling</h4>
                            <p>Get the best value for your Versatile vehicle with our expert assistance</p>
                        </div>
                    </div>
                    <div class="feature">
                        <i class="fas fa-search-dollar"></i>
                        <div>
                            <h4>Market Valuation</h4>
                            <p>Professional appraisal services for buying and selling decisions</p>
                        </div>
                    </div>
                    <div class="feature">
                        <i class="fas fa-file-contract"></i>
                        <div>
                            <h4>Transaction Support</h4>
                            <p>Complete paperwork and documentation assistance for smooth transfers</p>
                        </div>
                    </div>
                </div>
                <div class="cta-buttons" style="margin-top: 40px;">
                    <button class="btn btn-primary" id="buyServiceBtn">
                        <i class="fas fa-car mr-2"></i> BUY A VEHICLE
                    </button>
                    <button class="btn btn-secondary" id="sellServiceBtn">
                        <i class="fas fa-dollar-sign mr-2"></i> SELL A VEHICLE
                    </button>
                </div>
            </div>
            <div class="services-image">
                <img src="BMW.jpeg" alt="Blaytay's Buying & Selling Services">
                <!-- <div class="image-overlay" style="position: absolute; bottom: 20px; left: 20px; background: rgba(26, 41, 128, 0.8); color: white; padding: 15px; border-radius: 8px;"> -->   
            </div>
        </div>
    </div>
</section>

    <!-- Footer -->
    <footer id="contact">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Blaytay's</h3>
                    <p>Experience the ultimate freedom of driving on both land and water with our premium Blaytay's vehicles.</p>
                    <div class="social-icons">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul>
                   <li><a href="garage.php">Home</a></li>
                    <li><a href="vehicles.php" class="active">Vehicles</a></li>
                    <li><a href="partners.php">Partners</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> 123 Ocean Drive, Miami, FL</li>
                        <li><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
                        <li><i class="fas fa-envelope"></i> info@blaytayscars.com</li>
                        <li><i class="fas fa-clock"></i> Mon-Fri: 9am-6pm</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> Blaytay's Cars. All rights reserved. | Designed with <i class="fas fa-heart" style="color: #ff4757;"></i></p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mainNav = document.getElementById('mainNav');
        
        mobileMenuBtn.addEventListener('click', () => {
            const isActive = mainNav.classList.toggle('active');
            mobileMenuBtn.innerHTML = isActive 
                ? '<i class="fas fa-times"></i>' 
                : '<i class="fas fa-bars"></i>';
            mobileMenuBtn.setAttribute('aria-expanded', isActive);
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!mainNav.contains(e.target) && !mobileMenuBtn.contains(e.target) && mainNav.classList.contains('active')) {
                mainNav.classList.remove('active');
                mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
                mobileMenuBtn.setAttribute('aria-expanded', 'false');
            }
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('nav a, .footer-column a[href^="#"]').forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                
                // Only process hash links
                if (href.startsWith('#')) {
                    e.preventDefault();
                    const targetId = href;
                    const targetSection = document.querySelector(targetId);
                    
                    if (targetSection) {
                        window.scrollTo({
                            top: targetSection.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                    
                    // Close mobile menu after clicking a link
                    if (mainNav.classList.contains('active')) {
                        mainNav.classList.remove('active');
                        mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
                        mobileMenuBtn.setAttribute('aria-expanded', 'false');
                    }
                }
            });
        });

        // CTA button interactions
        document.getElementById('buyCarBtn').addEventListener('click', function() {
            alert('Thank you for your interest in buying a Blaytay\'s car! Our sales team will contact you shortly.');
        });

        document.getElementById('sellCarBtn').addEventListener('click', function() {
            alert('Great! We would love to evaluate your Blaytay\'s vehicle. Our team will reach out to you soon.');
        });

        // Partner card hover effects with better performance
        document.querySelectorAll('.partner-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transition = 'all 0.3s ease';
            });
        });

        // Close mobile menu on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && mainNav.classList.contains('active')) {
                mainNav.classList.remove('active');
                mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
                mobileMenuBtn.setAttribute('aria-expanded', 'false');
            }
        });
         // Add this to your existing JavaScript section
    document.getElementById('buyServiceBtn').addEventListener('click', function() {
        window.location.href = 'vehicles.php';
    });

    document.getElementById('sellServiceBtn').addEventListener('click', function() {
        const formData = {
            name: prompt("Please enter your name:"),
            email: prompt("Please enter your email:"),
            phone: prompt("Please enter your phone number:"),
            vehicleType: prompt("What type ofVersatile vehicle do you want to sell?")
        };
        
        if (formData.name && formData.email) {
            alert(`Thank you ${formData.name}! Our selling specialist will contact you at ${formData.email} within 24 hours to discuss your ${formData.vehicleType}.`);
            // In a real application, you would send this data to your server
            console.log("Sell vehicle request:", formData);
        }
    });
    </script>
</body>
</html>