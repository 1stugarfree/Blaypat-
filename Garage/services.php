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
    <title>Blaytay's Cars | Our Services</title>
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

        /* Services Hero */
        .services-hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1553440569-bcc63803a83d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1925&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            text-align: center;
            margin-bottom: 60px;
        }

        .services-hero h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 48px;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .services-hero p {
            font-size: 20px;
            max-width: 700px;
            margin: 0 auto 40px;
            color: #e0e0e0;
        }

        /* Services Grid */
        .services-grid-section {
            padding: 80px 0;
            background-color: #fff;
        }

        .section-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 32px;
            margin-bottom: 50px;
            color: #1a2980;
            text-align: center;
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

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 50px;
        }

        .service-card {
            background: #fff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 1px solid #e0e7ff;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .service-icon {
            background: linear-gradient(135deg, #1a2980 0%, #26d0ce 100%);
            color: white;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
        }

        .service-content {
            padding: 30px;
        }

        .service-content h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            margin-bottom: 15px;
            color: #1a2980;
        }

        .service-content p {
            color: #666;
            margin-bottom: 20px;
            line-height: 1.8;
        }

        .service-features {
            list-style: none;
            margin-top: 20px;
        }

        .service-features li {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #555;
        }

        .service-features li i {
            color: #26d0ce;
        }

        .btn {
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: inline-block;
            text-decoration: none;
            text-align: center;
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

        /* Process Section */
        .process-section {
            padding: 80px 0;
            background-color: #f0f7ff;
        }

        .process-steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            margin-top: 50px;
        }

        .process-step {
            text-align: center;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .step-number {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #1a2980 0%, #26d0ce 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            font-weight: 700;
            margin: 0 auto 20px;
        }

        .step-content h4 {
            font-family: 'Montserrat', sans-serif;
            color: #1a2980;
            margin-bottom: 15px;
        }

        /* CTA Section */
        .cta-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #1a2980 0%, #26d0ce 100%);
            color: white;
            text-align: center;
        }

        .cta-section h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 36px;
            margin-bottom: 20px;
        }

        .cta-section p {
            font-size: 18px;
            max-width: 600px;
            margin: 0 auto 40px;
            opacity: 0.9;
        }

        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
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
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .process-steps {
                grid-template-columns: repeat(2, 1fr);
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
            
            .services-hero {
                padding: 80px 0;
            }
            
            .services-hero h1 {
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
        }

        @media (max-width: 576px) {
            .services-grid {
                grid-template-columns: 1fr;
            }
            
            .process-steps {
                grid-template-columns: 1fr;
            }
            
            .services-hero h1 {
                font-size: 28px;
            }
            
            .section-title {
                font-size: 26px;
            }
            
            .services-hero p {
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
                    <li><a href="services.php" class="active">Services</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Services Hero -->
    <section class="services-hero">
        <div class="container">
            <h1>Comprehensive Vehicle Services</h1>
            <p>From purchase to maintenance, we provide complete solutions for your versatile vehicle needs on land and water.</p>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="services-grid-section">
        <div class="container">
            <h2 class="section-title">Our Premium Services</h2>
            <div class="services-grid">
                <!-- Service 1 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="service-content">
                        <h3>Vehicle Purchase</h3>
                        <p>Find your perfect Versatile vehicle from our curated collection of premium land-water vehicles.</p>
                        <ul class="service-features">
                            <li><i class="fas fa-check-circle"></i> Extensive vehicle inventory</li>
                            <li><i class="fas fa-check-circle"></i> Professional consultation</li>
                            <li><i class="fas fa-check-circle"></i> Test drive arrangements</li>
                            <li><i class="fas fa-check-circle"></i> Financing assistance</li>
                        </ul>
                        <a href="vehicles.php" class="btn btn-primary">Browse Vehicles</a>
                    </div>
                </div>

                <!-- Service 2 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <div class="service-content">
                        <h3>Vehicle Sales</h3>
                        <p>Get the best value for your Versatile vehicle with our expert sales assistance and market knowledge.</p>
                        <ul class="service-features">
                            <li><i class="fas fa-check-circle"></i> Free valuation service</li>
                            <li><i class="fas fa-check-circle"></i> Professional marketing</li>
                            <li><i class="fas fa-check-circle"></i> Buyer screening</li>
                            <li><i class="fas fa-check-circle"></i> Transaction handling</li>
                        </ul>
                        <a href="#sell-vehicle" class="btn btn-primary" id="sellVehicleBtn">Sell Your Vehicle</a>
                    </div>
                </div>

                <!-- Service 3 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-search-dollar"></i>
                    </div>
                    <div class="service-content">
                        <h3>Market Valuation</h3>
                        <p>Professional appraisal services for accurate buying and selling decisions.</p>
                        <ul class="service-features">
                            <li><i class="fas fa-check-circle"></i> Comprehensive assessment</li>
                            <li><i class="fas fa-check-circle"></i> Market analysis</li>
                            <li><i class="fas fa-check-circle"></i> Detailed reports</li>
                            <li><i class="fas fa-check-circle"></i> Expert recommendations</li>
                        </ul>
                        <a href="#valuation" class="btn btn-primary">Get Valuation</a>
                    </div>
                </div>

                <!-- Service 4 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-file-contract"></i>
                    </div>
                    <div class="service-content">
                        <h3>Transaction Support</h3>
                        <p>Complete paperwork and documentation assistance for smooth vehicle transfers.</p>
                        <ul class="service-features">
                            <li><i class="fas fa-check-circle"></i> Document preparation</li>
                            <li><i class="fas fa-check-circle"></i> Legal compliance</li>
                            <li><i class="fas fa-check-circle"></i> Title transfer</li>
                            <li><i class="fas fa-check-circle"></i> Registration assistance</li>
                        </ul>
                        <a href="#support" class="btn btn-primary">Learn More</a>
                    </div>
                </div>

                <!-- Service 5 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <div class="service-content">
                        <h3>Maintenance & Service</h3>
                        <p>Professional maintenance services for your Versatile vehicles, both land and water capabilities.</p>
                        <ul class="service-features">
                            <li><i class="fas fa-check-circle"></i> Regular maintenance</li>
                            <li><i class="fas fa-check-circle"></i> Specialized repairs</li>
                            <li><i class="fas fa-check-circle"></i> Parts replacement</li>
                            <li><i class="fas fa-check-circle"></i> Warranty service</li>
                        </ul>
                        <a href="#maintenance" class="btn btn-primary">Schedule Service</a>
                    </div>
                </div>

                <!-- Service 6 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="service-content">
                        <h3>Insurance & Protection</h3>
                        <p>Comprehensive insurance solutions tailored for versatile land-water vehicles.</p>
                        <ul class="service-features">
                            <li><i class="fas fa-check-circle"></i> Dual coverage plans</li>
                            <li><i class="fas fa-check-circle"></i> Competitive rates</li>
                            <li><i class="fas fa-check-circle"></i> Quick claims processing</li>
                            <li><i class="fas fa-check-circle"></i> 24/7 support</li>
                        </ul>
                        <a href="#insurance" class="btn btn-primary">Get Quote</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="process-section">
        <div class="container">
            <h2 class="section-title">How It Works</h2>
            <div class="process-steps">
                <div class="process-step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h4>Consultation</h4>
                        <p>Discuss your needs with our vehicle specialists</p>
                    </div>
                </div>
                <div class="process-step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h4>Selection</h4>
                        <p>Choose from our curated vehicle collection</p>
                    </div>
                </div>
                <div class="process-step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h4>Transaction</h4>
                        <p>Complete purchase with full documentation</p>
                    </div>
                </div>
                <div class="process-step">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h4>Delivery</h4>
                        <p>Receive your vehicle and start your journey</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Ready to Experience Freedom?</h2>
            <p>Contact us today to learn more about our services and find your perfect Versatile vehicle.</p>
            <div class="cta-buttons">
                <a href="tel:+15551234567" class="btn btn-secondary">
                    <i class="fas fa-phone"></i> CALL NOW
                </a>
                <a href="#contact" class="btn btn-primary">
                    <i class="fas fa-envelope"></i> CONTACT US
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Blaytay's</h3>
                    <p>Experience the ultimate freedom of driving on both land and water with our premium Versatile vehicles.</p>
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
                        <li><i class="fas fa-chevron-right"></i><a href="garage.php">Home</a></li>
                        <li><i class="fas fa-chevron-right"></i><a href="vehicles.php">Vehicles</a></li>
                        <li><i class="fas fa-chevron-right"></i><a href="partners.php">Partners</a></li>
                        <li><i class="fas fa-chevron-right"></i><a href="services.php">Services</a></li>
                        <li><i class="fas fa-chevron-right"></i><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> 123 Ocean Drive, Miami, FL</li>
                        <li><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
                        <li><i class="fas fa-envelope"></i> info@blaytaysvehicles.com</li>
                        <li><i class="fas fa-clock"></i> Mon-Fri: 9am-6pm, Sat: 10am-4pm</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> Blaytay's Vehicles. All rights reserved. | Designed with <i class="fas fa-heart" style="color: #ff4757;"></i></p>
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

        // Service button interactions
        document.getElementById('sellVehicleBtn').addEventListener('click', function(e) {
            e.preventDefault();
            const formData = {
                name: prompt("Please enter your name:"),
                email: prompt("Please enter your email:"),
                phone: prompt("Please enter your phone number:"),
                vehicleType: prompt("What type of Versatile vehicle do you want to sell?")
            };
            
            if (formData.name && formData.email) {
                alert(`Thank you ${formData.name}! Our selling specialist will contact you at ${formData.email} within 24 hours to discuss your ${formData.vehicleType}.`);
                console.log("Sell vehicle request:", formData);
            }
        });

        // Add hover effects to service cards
        document.querySelectorAll('.service-card').forEach(card => {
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

        // Add animation to process steps on scroll
        const observerOptions = {
            threshold: 0.2,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe process steps
        document.querySelectorAll('.process-step').forEach(step => {
            step.style.opacity = '0';
            step.style.transform = 'translateY(20px)';
            step.style.transition = 'all 0.6s ease';
            observer.observe(step);
        });
    </script>
</body>
</html>