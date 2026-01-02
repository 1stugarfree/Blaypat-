<?php
// Include database configuration if needed for contact form submissions
// require_once 'config.php';

// Process form submission
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $subject = htmlspecialchars(trim($_POST['subject'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));
    $preferred_contact = htmlspecialchars(trim($_POST['preferred_contact'] ?? ''));
    $vehicle_interest = htmlspecialchars(trim($_POST['vehicle_interest'] ?? ''));
    
    // Simple validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }
    
    if (empty($message)) {
        $errors[] = 'Message is required';
    }
    
    if (empty($errors)) {
        // In a real application, you would:
        // 1. Save to database using $conn
        // 2. Send email notification
        // 3. Send confirmation email to user
        
        // For now, simulate success
        $success_message = "Thank you, $name! Your message has been received. Our team at Blaytay's Vehicles will contact you via $preferred_contact within 24 hours.";
        
        // Reset form
        $name = $email = $phone = $subject = $message = $preferred_contact = $vehicle_interest = '';
    } else {
        $error_message = implode('<br>', $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Blaytay's Vehicles</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #1a2980;
            --primary-cyan: #26d0ce;
            --secondary-blue: #0d1b5c;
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
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1549399542-7e3f8b79c341?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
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

        /* Contact Section */
        .contact-section {
            padding: 60px 0;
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
            margin: 40px auto 60px;
            font-size: 18px;
        }

        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-bottom: 80px;
        }

        /* Contact Form */
        .contact-form {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--primary-blue);
        }

        .form-control {
            width: 100%;
            padding: 14px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-cyan);
            box-shadow: 0 0 0 3px rgba(38, 208, 206, 0.1);
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .select-wrapper {
            position: relative;
        }

        .select-wrapper select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%231a2980' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 20px center;
            background-size: 16px;
            padding-right: 50px;
        }

        .radio-group {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .radio-option input[type="radio"] {
            width: 18px;
            height: 18px;
            accent-color: var(--primary-cyan);
        }

        .submit-btn {
            background: linear-gradient(135deg, var(--primary-blue), var(--primary-cyan));
            color: white;
            border: none;
            padding: 16px 40px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: block;
            width: 100%;
            margin-top: 20px;
        }

        .submit-btn:hover {
            background: linear-gradient(135deg, var(--primary-cyan), var(--primary-blue));
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        /* Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            font-weight: 500;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Contact Info */
        .contact-info {
            padding: 20px;
        }

        .info-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }

        .info-card h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 22px;
            margin-bottom: 20px;
            color: var(--primary-blue);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-card h3 i {
            color: var(--primary-cyan);
            font-size: 24px;
        }

        .info-card ul {
            list-style: none;
        }

        .info-card ul li {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .info-card ul li i {
            color: var(--primary-cyan);
            margin-top: 4px;
            font-size: 18px;
        }

        .info-card ul li strong {
            display: block;
            color: var(--primary-blue);
            margin-bottom: 4px;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary-blue), var(--primary-cyan));
            color: white;
            border-radius: 50%;
            font-size: 20px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .social-links a:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        /* Map Section */
        .map-section {
            margin: 80px 0;
        }

        .map-container {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            height: 400px;
        }

        .map-placeholder {
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            padding: 20px;
        }

        .map-placeholder i {
            font-size: 60px;
            margin-bottom: 20px;
            opacity: 0.8;
        }

        .map-placeholder h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 28px;
            margin-bottom: 10px;
        }

        /* FAQ Section */
        .faq-section {
            margin-bottom: 80px;
        }

        .faq-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .faq-item {
            background: white;
            margin-bottom: 15px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .faq-question {
            padding: 20px 30px;
            font-weight: 600;
            color: var(--primary-blue);
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .faq-question:hover {
            background-color: #f8f9fa;
        }

        .faq-question i {
            color: var(--primary-cyan);
            transition: transform 0.3s ease;
        }

        .faq-answer {
            padding: 0 30px;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .faq-item.active .faq-answer {
            padding: 0 30px 30px 30px;
            max-height: 500px;
        }

        .faq-item.active .faq-question i {
            transform: rotate(180deg);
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
            .contact-container {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .page-header h1 {
                font-size: 38px;
            }
        }

        @media (max-width: 768px) {
            nav {
                display: none;
            }
            
            .page-header {
                padding: 80px 0;
            }
            
            .page-header h1 {
                font-size: 32px;
            }
            
            .contact-form {
                padding: 30px;
            }
            
            .section-title {
                font-size: 28px;
            }
        }

        @media (max-width: 576px) {
            .radio-group {
                flex-direction: column;
                gap: 10px;
            }
            
            .info-card {
                padding: 20px;
            }
            
            .faq-question {
                padding: 15px 20px;
            }
            
            .faq-answer {
                padding: 0 20px;
            }
            
            .faq-item.active .faq-answer {
                padding: 0 20px 20px 20px;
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
                    <li><a href="vehicles.php">Vehicles</a></li>
                    <li><a href="partners.php">Partners</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="contact.php" class="active">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Contact Blaytay's Vehicles</h1>
            <p>Get in touch with our team for inquiries, test drives, or any questions about our land-water vehicles. We're here to help!</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <h2 class="section-title">Get In Touch</h2>
            <p class="section-subtitle">Have questions about our amphibious vehicles? Our team at Blaytay's Vehicles is ready to assist you with any inquiries.</p>
            
            <?php if ($success_message): ?>
                <div class="alert alert-success">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div class="alert alert-error">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <div class="contact-container">
                <!-- Contact Form -->
                <div class="contact-form">
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" class="form-control" 
                                   value="<?php echo htmlspecialchars($name ?? ''); ?>" 
                                   placeholder="Enter your full name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-control" 
                                   value="<?php echo htmlspecialchars($email ?? ''); ?>" 
                                   placeholder="Enter your email" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control" 
                                   value="<?php echo htmlspecialchars($phone ?? ''); ?>" 
                                   placeholder="Enter your phone number">
                        </div>
                        
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" name="subject" class="form-control" 
                                   value="<?php echo htmlspecialchars($subject ?? ''); ?>" 
                                   placeholder="What is this regarding?">
                        </div>
                        
                        <div class="form-group">
                            <label for="vehicle_interest">Vehicle Interest</label>
                            <div class="select-wrapper">
                                <select id="vehicle_interest" name="vehicle_interest" class="form-control">
                                    <option value="">Select a vehicle (optional)</option>
                                    <option value="nissan" <?php echo ($vehicle_interest ?? '') == 'nissan' ? 'selected' : ''; ?>>Nissan Altima 2.5 SV</option>
                                    <option value="bmw" <?php echo ($vehicle_interest ?? '') == 'bmw' ? 'selected' : ''; ?>>BMW 328 i</option>
                                    <option value="ford" <?php echo ($vehicle_interest ?? '') == 'ford' ? 'selected' : ''; ?>>Ford F-150 XLT</option>
                                    <option value="tundra" <?php echo ($vehicle_interest ?? '') == 'tundra' ? 'selected' : ''; ?>>Toyota Tundra</option>
                                    <option value="other" <?php echo ($vehicle_interest ?? '') == 'other' ? 'selected' : ''; ?>>Other Vehicle</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Preferred Contact Method</label>
                            <div class="radio-group">
                                <label class="radio-option">
                                    <input type="radio" name="preferred_contact" value="email" 
                                           <?php echo ($preferred_contact ?? '') == 'email' ? 'checked' : 'checked'; ?>>
                                    <span>Email</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="preferred_contact" value="phone"
                                           <?php echo ($preferred_contact ?? '') == 'phone' ? 'checked' : ''; ?>>
                                    <span>Phone</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="preferred_contact" value="both"
                                           <?php echo ($preferred_contact ?? '') == 'both' ? 'checked' : ''; ?>>
                                    <span>Both</span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Your Message *</label>
                            <textarea id="message" name="message" class="form-control" 
                                      placeholder="Tell us about your inquiry, questions, or schedule a test drive..." 
                                      required><?php echo htmlspecialchars($message ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
                
                <!-- Contact Information -->
                <div class="contact-info">
                    <div class="info-card">
                        <h3><i class="fas fa-map-marker-alt"></i> Visit Our Showroom</h3>
                        <ul>
                            <li>
                                <i class="fas fa-building"></i>
                                <div>
                                    <strong>Blaytay's Vehicles HQ</strong>
                                    123 Innovation Drive<br>
                                    Auto Tech Park<br>
                                    San Francisco, CA 94107<br>
                                    United States
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-clock"></i>
                                <div>
                                    <strong>Business Hours</strong>
                                    Monday - Friday: 9:00 AM - 7:00 PM<br>
                                    Saturday: 10:00 AM - 5:00 PM<br>
                                    Sunday: 12:00 PM - 4:00 PM
                                </div>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="info-card">
                        <h3><i class="fas fa-phone-alt"></i> Contact Details</h3>
                        <ul>
                            <li>
                                <i class="fas fa-phone"></i>
                                <div>
                                    <strong>Sales & Inquiries</strong>
                                    <a href="tel:+15551234567">(555) 123-4567</a>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-phone"></i>
                                <div>
                                    <strong>Service Department</strong>
                                    <a href="tel:+15551234568">(555) 123-4568</a>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <strong>Email Address</strong>
                                    <a href="mailto:info@blaytaysvehicles.com">info@blaytaysvehicles.com</a>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-headset"></i>
                                <div>
                                    <strong>Emergency Support</strong>
                                    24/7 Roadside & Water Assistance<br>
                                    <a href="tel:+15551230000">(555) 123-0000</a>
                                </div>
                            </li>
                        </ul>
                        
                        <div class="social-links">
                            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                            <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="container">
            <h2 class="section-title">Find Our Showroom</h2>
            <p class="section-subtitle">Visit our state-of-the-art facility to experience our vehicles firsthand</p>
            
            <div class="map-container">
                <div class="map-placeholder">
                    <i class="fas fa-map-marked-alt"></i>
                    <h3>Blaytay's Vehicles Headquarters</h3>
                    <p>123 Innovation Drive, Auto Tech Park, San Francisco, CA 94107</p>
                    <p style="margin-top: 20px;">
                        <a href="https://maps.google.com/?q=123+Innovation+Drive+San+Francisco+CA" 
                           target="_blank" 
                           style="color: white; text-decoration: underline;">
                           Open in Google Maps
                        </a>
                    </p>
                </div>
                <!-- In a real implementation, you would embed a Google Maps iframe here -->
                <!--
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.681434336318!2d-122.419415184682!3d37.774929779759!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8085808c0a2c7b3f%3A0x1a3b1c3b3b3b3b3b!2sSan+Francisco%2C+CA!5e0!3m2!1sen!2sus!4v1234567890" 
                    width="100%" 
                    height="400" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
                -->
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <p class="section-subtitle">Quick answers to common questions about Blaytay's Vehicles</p>
            
            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">
                        <span>How do I schedule a test drive for an amphibious vehicle?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>You can schedule a test drive by filling out our contact form, calling our sales department at (555) 123-4567, or visiting our showroom. We recommend scheduling in advance as test drives are popular. We offer both land and water test experiences.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>What is the maintenance schedule for amphibious vehicles?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Our vehicles require regular maintenance similar to standard cars, plus additional marine-specific checks. We recommend service every 6 months or 5,000 miles, whichever comes first. Blaytay's Vehicles offers comprehensive service packages that include both terrestrial and aquatic maintenance.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Do you offer financing options for your vehicles?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, we work with multiple lenders to provide competitive financing options. We offer traditional auto loans, lease options, and specialized financing for commercial buyers. Contact our finance department for a personalized quote.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>What certifications do your technicians have?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>All Blaytay's Vehicles technicians are certified in both automotive and marine systems. They undergo 300+ hours of specialized training in amphibious vehicle technology and hold certifications from ASE, NMEA, and our proprietary amphibious systems certification program.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Do you offer international shipping?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, we ship worldwide. We handle all customs documentation and compliance for the destination country. Shipping costs and timelines vary by location. Contact our international sales team for a detailed quote and shipping schedule.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
                        <li><i class="fas fa-map-marker-alt"></i> 123 Innovation Drive, Auto Tech Park</li>
                        <li><i class="fas fa-phone"></i> (555) 123-4567</li>
                        <li><i class="fas fa-envelope"></i> info@blaytaysvehicles.com</li>
                        <li><i class="fas fa-clock"></i> Mon-Fri: 9AM-7PM, Sat: 10AM-5PM, Sun: 12PM-4PM</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> Blaytay's Vehicles. All rights reserved. | <a href="privacy.php" style="color: #aaa;">Privacy Policy</a> | <a href="terms.php" style="color: #aaa;">Terms of Service</a></p>
            </div>
        </div>
    </footer>

    <script>
        // FAQ Toggle Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const faqItems = document.querySelectorAll('.faq-item');
            
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                
                question.addEventListener('click', () => {
                    // Close all other items
                    faqItems.forEach(otherItem => {
                        if (otherItem !== item && otherItem.classList.contains('active')) {
                            otherItem.classList.remove('active');
                        }
                    });
                    
                    // Toggle current item
                    item.classList.toggle('active');
                });
            });
            
            // Form submission feedback
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const submitBtn = this.querySelector('.submit-btn');
                    const originalText = submitBtn.innerHTML;
                    
                    // Show loading state
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
                    submitBtn.disabled = true;
                    
                    // In a real application, this would be handled by AJAX
                    // For now, we'll just revert after 2 seconds if no page reload
                    setTimeout(() => {
                        if (!document.querySelector('.alert-success')) {
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        }
                    }, 2000);
                });
            }
            
            // Smooth scroll for FAQ
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 100,
                            behavior: 'smooth'
                        });
                    }
                });
            });
            
            // Phone number formatting
            const phoneInput = document.getElementById('phone');
            if (phoneInput) {
                phoneInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 3 && value.length <= 6) {
                        value = value.replace(/(\d{3})(\d{0,3})/, '($1) $2');
                    } else if (value.length > 6) {
                        value = value.replace(/(\d{3})(\d{3})(\d{0,4})/, '($1) $2-$3');
                    }
                    e.target.value = value;
                });
            }
        });
    </script>
</body>
</html>