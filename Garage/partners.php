<?php
// partners.php
require_once 'config.php';

// Get database connection
$conn = getDBConnection();

// Initialize variables for database operations
$partners = [];
$error_message = '';

// Try to fetch partners from database
try {
    // Example: Fetch partners from database if table exists
    $query = "SELECT * FROM partners WHERE status = 'active' ORDER BY display_order ASC";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $partners[] = $row;
        }
    } else {
        // Fallback to static data if database is empty
        $partners = [
            [
                'id' => 1,
                'name' => 'Nissan',
                'tagline' => 'Innovation that excites',
                'description' => 'Nissan brings decades of automotive innovation to our partnership, specializing in reliable and technologically advanced vehicles that excel in diverse driving conditions.',
                'logo' => '',
                'color_gradient' => '#1a2980,#26d0ce',
                'features' => json_encode([
                    ['icon' => 'bolt', 'title' => 'Electric & Hybrid Technology', 'description' => 'Pioneering sustainable mobility solutions'],
                    ['icon' => 'shield-alt', 'title' => 'Safety Innovation', 'description' => 'Advanced driver assistance systems'],
                    ['icon' => 'cogs', 'title' => 'All-Wheel Drive Systems', 'description' => 'Enhanced traction for varied terrains']
                ])
            ],
            [
                'id' => 2,
                'name' => 'BMW',
                'tagline' => 'The ultimate driving machine',
                'description' => "BMW's commitment to luxury, performance, and engineering excellence makes them the perfect partner for our premium amphibious vehicle offerings.",
                'logo' => 'bmw-logo.png',
                'color_gradient' => '#003087,#009ADA',
                'features' => json_encode([
                    ['icon' => 'tachometer-alt', 'title' => 'Performance Engineering', 'description' => 'Precision handling and powerful performance'],
                    ['icon' => 'crown', 'title' => 'Luxury Craftsmanship', 'description' => 'Premium materials and attention to detail'],
                    ['icon' => 'microchip', 'title' => 'Intelligent Systems', 'description' => 'Cutting-edge technology integration']
                ])
            ],
            [
                'id' => 3,
                'name' => 'Ford',
                'tagline' => 'Built Ford tough',
                'description' => "Ford's legacy of durability and innovation brings rugged reliability to our amphibious vehicle lineup, ensuring vehicles that can handle any challenge.",
                'logo' => 'ford-logo.png',
                'color_gradient' => '#003087,#E71316',
                'features' => json_encode([
                    ['icon' => 'hard-hat', 'title' => 'Durability & Strength', 'description' => 'Built to withstand extreme conditions'],
                    ['icon' => 'truck-monster', 'title' => 'Off-Road Capability', 'description' => 'Superior performance on rough terrain'],
                    ['icon' => 'tools', 'title' => 'Practical Innovation', 'description' => 'Smart solutions for real-world challenges']
                ])
            ]
        ];
    }
} catch (Exception $e) {
    $error_message = "Unable to load partner information. Please try again later.";
    error_log("Partners page error: " . $e->getMessage());
}

// Close connection
if ($conn) {
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Partners | Blaytay's Cars</title>
    <meta name="description" content="Explore our trusted automotive partners at Blaytay's Cars. We collaborate with world-renowned brands to bring you premium amphibious vehicles.">
    <meta name="keywords" content="automotive partners, car manufacturers, vehicle technology, amphibious vehicles, Blaytay's Cars">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@800;900&display=swap" rel="stylesheet">
    
    <!-- Loading Spinner CSS -->
    <style>
        .loading-spinner {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 9999;
        }
        
        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #26d0ce;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .page-loading .loading-spinner {
            display: block;
        }
        
        .page-loaded .loading-spinner {
            display: none;
        }
    </style>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-blue: #1a2980;
            --primary-cyan: #26d0ce;
            --secondary-blue: #003087;
            --secondary-red: #E71316;
            --light-bg: #f8fafc;
            --text-dark: #333;
            --text-medium: #555;
            --text-light: #666;
            --white: #ffffff;
            --gray-light: #f0f7ff;
            --shadow-light: rgba(0, 0, 0, 0.08);
            --shadow-medium: rgba(0, 0, 0, 0.15);
            --shadow-dark: rgba(0, 0, 0, 0.3);
            --border-light: rgba(38, 208, 206, 0.1);
            --border-medium: rgba(38, 208, 206, 0.3);
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --transition-standard: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            --spacing-xs: 5px;
            --spacing-sm: 15px;
            --spacing-md: 25px;
            --spacing-lg: 30px;
            --spacing-xl: 40px;
            --border-radius: 15px;
            --header-height: 80px;
        }

        html {
            scroll-behavior: smooth;
            font-size: 16px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background-color: var(--light-bg);
            overflow-x: hidden;
        }

        /* Skip to Main Content for Accessibility */
        .skip-to-main {
            position: absolute;
            top: -40px;
            left: 0;
            background: var(--primary-blue);
            color: white;
            padding: 8px 16px;
            z-index: 9999;
            text-decoration: none;
            border-radius: 0 0 4px 0;
            transition: top 0.3s;
        }

        .skip-to-main:focus {
            top: 0;
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-cyan) 100%);
            color: var(--white);
            padding: 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            box-shadow: 0 4px 12px var(--shadow-dark);
            height: var(--header-height);
            transition: all 0.3s ease;
        }

        header.scrolled {
            height: 70px;
            box-shadow: 0 4px 20px var(--shadow-dark);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--white);
        }

        .logo-icon {
            font-family: 'Montserrat', sans-serif;
            font-size: 32px;
            font-weight: 900;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-icon i {
            color: var(--primary-cyan);
            font-size: 36px;
            transition: transform 0.3s ease;
        }

        .logo:hover .logo-icon i {
            transform: rotate(15deg);
        }

        .logo-text {
            font-family: 'Montserrat', sans-serif;
            font-size: 28px;
            font-weight: 900;
        }

        /* Navigation */
        nav ul {
            display: flex;
            list-style: none;
            gap: 30px;
            margin: 0;
            padding: 0;
        }

        nav a {
            color: var(--white);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 8px 16px;
            border-radius: 4px;
            position: relative;
            font-size: 16px;
        }

        nav a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--primary-cyan);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        nav a:hover::after,
        nav a.active::after {
            width: 80%;
        }

        nav a:hover {
            color: var(--primary-cyan);
            transform: translateY(-2px);
        }

        nav a.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--primary-cyan);
        }

        /* Mobile Navigation */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            color: var(--white);
            font-size: 28px;
            cursor: pointer;
            padding: 8px;
            border-radius: 4px;
            transition: all 0.3s ease;
            width: 44px;
            height: 44px;
            align-items: center;
            justify-content: center;
        }

        .mobile-menu-btn:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .mobile-menu-btn:focus {
            outline: 2px solid var(--primary-cyan);
        }

        /* Back to Top Button */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            z-index: 999;
            box-shadow: 0 4px 15px var(--shadow-dark);
            transition: all 0.3s ease;
            opacity: 0;
            transform: translateY(20px);
        }

        .back-to-top.visible {
            display: flex;
            opacity: 1;
            transform: translateY(0);
        }

        .back-to-top:hover {
            background: var(--primary-cyan);
            transform: translateY(-5px);
            box-shadow: 0 6px 20px var(--shadow-dark);
        }

        /* Hero Section */
        .page-hero {
            background: linear-gradient(rgba(26, 41, 128, 0.9), rgba(38, 208, 206, 0.8)), 
                        url('https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: var(--white);
            padding: 140px 0 80px;
            text-align: center;
            margin-bottom: 60px;
            min-height: 70vh;
            display: flex;
            align-items: center;
        }

        .hero-content {
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-hero h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-shadow: 0 2px 10px var(--shadow-dark);
        }

        .page-hero p {
            font-size: clamp(1rem, 2vw, 1.25rem);
            max-width: 800px;
            margin: 0 auto 40px;
            opacity: 0.9;
            line-height: 1.8;
        }

        /* Search and Filter Section */
        .filter-section {
            background: var(--white);
            padding: 30px;
            border-radius: var(--border-radius);
            box-shadow: 0 5px 20px var(--shadow-light);
            margin: -40px auto 40px;
            max-width: 1000px;
            position: relative;
            z-index: 10;
        }

        .filter-container {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
        }

        .search-box {
            flex: 1;
            min-width: 300px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 15px 20px 15px 50px;
            border: 2px solid var(--border-light);
            border-radius: 50px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: var(--gray-light);
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary-cyan);
            box-shadow: 0 0 0 3px rgba(38, 208, 206, 0.2);
        }

        .search-box i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-medium);
        }

        .filter-select {
            padding: 15px 20px;
            border: 2px solid var(--border-light);
            border-radius: 50px;
            font-size: 16px;
            background: var(--gray-light);
            min-width: 200px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-select:focus {
            outline: none;
            border-color: var(--primary-cyan);
            box-shadow: 0 0 0 3px rgba(38, 208, 206, 0.2);
        }

        /* Partners Section */
        .main-partners-section {
            padding: 60px 0;
            background-color: var(--white);
        }

        .section-title {
            font-family: 'Montserrat', sans-serif;
            font-size: clamp(2rem, 4vw, 2.5rem);
            margin-bottom: 50px;
            color: var(--primary-blue);
            text-align: center;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-blue), var(--primary-cyan));
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .partners-intro {
            text-align: center;
            max-width: 800px;
            margin: 0 auto 50px;
            font-size: 1.125rem;
            color: var(--text-medium);
            line-height: 1.8;
            animation: fadeIn 1s ease-out 0.3s both;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Partner Cards Grid */
        .detailed-partners-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(350px, 100%), 1fr));
            gap: var(--spacing-xl);
            margin-top: var(--spacing-xl);
        }

        .detailed-partner-card {
            background: linear-gradient(145deg, var(--white), var(--gray-light));
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: 0 10px 30px var(--shadow-light);
            transition: var(--transition-standard);
            border: 1px solid var(--border-light);
            display: flex;
            flex-direction: column;
            height: 100%;
            position: relative;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .detailed-partner-card:nth-child(1) { animation-delay: 0.1s; }
        .detailed-partner-card:nth-child(2) { animation-delay: 0.2s; }
        .detailed-partner-card:nth-child(3) { animation-delay: 0.3s; }

        .detailed-partner-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-blue), var(--primary-cyan));
            transform: scaleX(0);
            transition: transform 0.5s ease;
        }

        .detailed-partner-card:hover::before {
            transform: scaleX(1);
        }

        .detailed-partner-card:focus-within,
        .detailed-partner-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px var(--shadow-medium);
            border-color: var(--border-medium);
            outline: none;
        }

        .partner-header {
            padding: var(--spacing-lg);
            text-align: center;
            color: var(--white);
            flex-shrink: 0;
            min-height: 200px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .partner-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-cyan) 100%);
            opacity: 0.9;
        }

        .partner-header-content {
            position: relative;
            z-index: 1;
        }

        .partner-icon {
            width: 100px;
            height: 100px;
            margin: 0 auto var(--spacing-sm);
            border-radius: 50%;
            border: 3px solid rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .detailed-partner-card:hover .partner-icon {
            transform: scale(1.1) rotate(5deg);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .partner-icon i {
            font-size: 48px;
            color: white;
        }

        .partner-icon img {
            width: 70%;
            height: 70%;
            object-fit: contain;
            filter: brightness(0) invert(1);
        }

        .partner-name {
            font-family: 'Montserrat', sans-serif;
            font-size: clamp(1.5rem, 2.5vw, 2rem);
            font-weight: 800;
            margin-bottom: var(--spacing-xs);
            letter-spacing: 1px;
            text-transform: uppercase;
            text-shadow: 0 2px 4px var(--shadow-dark);
        }

        .partner-tagline {
            font-size: clamp(0.875rem, 1.5vw, 1rem);
            opacity: 0.95;
            font-style: italic;
            margin: 0;
            text-shadow: 0 1px 2px var(--shadow-dark);
        }

        .partner-body {
            padding: var(--spacing-lg);
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .partner-description {
            color: var(--text-medium);
            margin-bottom: var(--spacing-md);
            line-height: 1.7;
            font-size: clamp(0.875rem, 1.5vw, 0.9375rem);
            flex-grow: 1;
        }

        .partner-features {
            margin-top: var(--spacing-md);
        }

        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: var(--spacing-sm);
            margin-bottom: var(--spacing-sm);
            padding-bottom: var(--spacing-sm);
            border-bottom: 1px solid var(--border-light);
            transition: all 0.3s ease;
        }

        .feature-item:hover {
            transform: translateX(5px);
            border-bottom-color: var(--primary-cyan);
        }

        .feature-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .feature-icon {
            color: var(--primary-cyan);
            font-size: 1.25rem;
            margin-top: 3px;
            flex-shrink: 0;
            width: 24px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .feature-item:hover .feature-icon {
            transform: scale(1.2);
            color: var(--primary-blue);
        }

        .feature-text {
            flex: 1;
        }

        .feature-text h4 {
            color: var(--primary-blue);
            font-size: clamp(0.9375rem, 1.5vw, 1rem);
            margin-bottom: var(--spacing-xs);
            font-weight: 600;
            line-height: 1.3;
        }

        .feature-text p {
            color: var(--text-light);
            font-size: clamp(0.8125rem, 1.5vw, 0.875rem);
            line-height: 1.5;
            margin: 0;
        }

        /* Partnership Benefits */
        .benefits-section {
            padding: 80px 0;
            background: linear-gradient(135deg, var(--gray-light) 0%, var(--white) 100%);
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .benefit-card {
            background: var(--white);
            padding: 35px 25px;
            border-radius: var(--border-radius);
            text-align: center;
            box-shadow: 0 5px 20px var(--shadow-light);
            transition: var(--transition-standard);
            border: 1px solid var(--border-light);
            position: relative;
            overflow: hidden;
        }

        .benefit-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-blue), var(--primary-cyan));
            transform: scaleX(0);
            transition: transform 0.5s ease;
        }

        .benefit-card:hover::before {
            transform: scaleX(1);
        }

        .benefit-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px var(--shadow-medium);
            border-color: var(--border-medium);
        }

        .benefit-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-cyan) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            color: var(--white);
            font-size: 32px;
            transition: all 0.3s ease;
        }

        .benefit-card:hover .benefit-icon {
            transform: rotate(15deg) scale(1.1);
        }

        .benefit-title {
            color: var(--primary-blue);
            font-size: 1.25rem;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .benefit-description {
            color: var(--text-light);
            font-size: 0.9375rem;
            line-height: 1.6;
        }

        /* CTA Section */
        .partnership-cta {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-cyan) 100%);
            color: var(--white);
            padding: 80px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .partnership-cta::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
            opacity: 0.3;
            z-index: 0;
            animation: float 20s linear infinite;
        }

        @keyframes float {
            0% { transform: translateY(0) translateX(0); }
            50% { transform: translateY(-20px) translateX(20px); }
            100% { transform: translateY(0) translateX(0); }
        }

        .cta-content {
            position: relative;
            z-index: 1;
        }

        .partnership-cta h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: clamp(2rem, 4vw, 2.5rem);
            margin-bottom: 20px;
            text-shadow: 0 2px 4px var(--shadow-dark);
        }

        .partnership-cta p {
            font-size: clamp(1rem, 2vw, 1.125rem);
            max-width: 700px;
            margin: 0 auto 40px;
            opacity: 0.95;
            line-height: 1.8;
        }

        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 16px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-width: 200px;
        }

        .btn:focus {
            outline: 2px solid var(--white);
            outline-offset: 2px;
        }

        .btn-primary {
            background-color: var(--white);
            color: var(--primary-blue);
        }

        .btn-primary:hover {
            background-color: var(--gray-light);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px var(--shadow-dark);
        }

        .btn-secondary {
            background-color: transparent;
            color: var(--white);
            border: 2px solid var(--white);
        }

        .btn-secondary:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px var(--shadow-dark);
        }

        /* Contact Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            z-index: 10000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal.active {
            display: flex;
            animation: fadeIn 0.3s ease;
        }

        .modal-content {
            background: var(--white);
            border-radius: var(--border-radius);
            max-width: 500px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-cyan) 100%);
            color: var(--white);
            padding: 25px;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 1.5rem;
        }

        .modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            background: none;
            border: none;
            color: var(--white);
            font-size: 24px;
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: rotate(90deg);
        }

        .modal-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-dark);
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--border-light);
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: var(--gray-light);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-cyan);
            box-shadow: 0 0 0 3px rgba(38, 208, 206, 0.2);
        }

        .form-control:invalid {
            border-color: var(--danger);
        }

        .form-control:valid {
            border-color: var(--success);
        }

        .btn-block {
            width: 100%;
        }

        /* Toast Notification */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--success);
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 5px 15px var(--shadow-dark);
            z-index: 10001;
            transform: translateX(100%);
            opacity: 0;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            max-width: 400px;
        }

        .toast.show {
            transform: translateX(0);
            opacity: 1;
        }

        .toast.error {
            background: var(--danger);
        }

        .toast.warning {
            background: var(--warning);
            color: var(--text-dark);
        }

        /* Footer */
        footer {
            background-color: var(--primary-blue);
            color: var(--white);
            padding: 60px 0 20px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.25rem;
            margin-bottom: 25px;
            color: var(--primary-cyan);
            position: relative;
            padding-bottom: 10px;
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--primary-cyan);
        }

        .footer-column ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-column ul li {
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .footer-column ul li i {
            margin-top: 3px;
            color: var(--primary-cyan);
            min-width: 20px;
        }

        .footer-column ul li a {
            color: #e0e0e0;
            text-decoration: none;
            transition: all 0.3s ease;
            padding: 4px 0;
            display: block;
        }

        .footer-column ul li a:hover {
            color: var(--primary-cyan);
            transform: translateX(5px);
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
            width: 44px;
            height: 44px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 18px;
        }

        .social-icons a:hover {
            background-color: var(--primary-cyan);
            transform: translateY(-5px);
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.875rem;
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .detailed-partners-grid {
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            }
            
            .page-hero h1 {
                font-size: clamp(2rem, 5vw, 3rem);
            }
            
            .filter-container {
                flex-direction: column;
            }
            
            .search-box {
                min-width: 100%;
            }
            
            .filter-select {
                min-width: 100%;
            }
        }

        @media (max-width: 768px) {
            .header-content {
                flex-wrap: wrap;
                height: auto;
                padding: 15px 20px;
            }
            
            nav {
                display: none;
                width: 100%;
                margin-top: 15px;
                background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-cyan) 100%);
                position: fixed;
                top: var(--header-height);
                left: 0;
                right: 0;
                padding: 20px;
                border-radius: 0 0 15px 15px;
                box-shadow: 0 10px 30px var(--shadow-dark);
                z-index: 999;
                max-height: calc(100vh - var(--header-height));
                overflow-y: auto;
            }
            
            nav.active {
                display: block;
                animation: slideDown 0.3s ease;
            }
            
            @keyframes slideDown {
                from {
                    opacity: 0;
                    transform: translateY(-20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            nav ul {
                flex-direction: column;
                gap: 15px;
            }
            
            .mobile-menu-btn {
                display: flex;
            }
            
            .page-hero {
                padding: 120px 0 60px;
                min-height: 60vh;
            }
            
            .page-hero h1 {
                font-size: clamp(1.75rem, 4vw, 2.5rem);
            }
            
            .cta-buttons {
                flex-direction: column;
                gap: 15px;
            }
            
            .btn {
                min-width: 100%;
            }
            
            .benefits-grid {
                grid-template-columns: 1fr;
            }
            
            .back-to-top {
                bottom: 20px;
                right: 20px;
                width: 44px;
                height: 44px;
            }
        }

        @media (max-width: 576px) {
            .container {
                padding: 0 15px;
            }
            
            .page-hero {
                padding: 100px 0 40px;
            }
            
            .page-hero p {
                font-size: 1rem;
                padding: 0 10px;
            }
            
            .filter-section {
                padding: 20px;
                margin: -30px auto 30px;
            }
            
            .detailed-partners-grid {
                grid-template-columns: 1fr;
                gap: var(--spacing-lg);
            }
            
            .partner-header {
                padding: var(--spacing-md);
                min-height: 180px;
            }
            
            .partner-icon {
                width: 80px;
                height: 80px;
            }
            
            .partner-body {
                padding: var(--spacing-md);
            }
            
            .feature-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            
            .modal {
                padding: 10px;
            }
            
            .modal-content {
                max-height: 95vh;
            }
            
            .modal-header {
                padding: 20px;
            }
            
            .modal-body {
                padding: 20px;
            }
        }

        /* Accessibility Improvements */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            
            .detailed-partner-card,
            .benefit-card,
            .btn {
                transition: none !important;
            }
            
            .detailed-partner-card:hover,
            .benefit-card:hover {
                transform: none !important;
            }
        }

        /* Dark Mode Support */
        @media (prefers-color-scheme: dark) {
            :root {
                --text-dark: #e0e0e0;
                --text-medium: #b0b0b0;
                --text-light: #909090;
                --white: #1a1a1a;
                --light-bg: #121212;
                --gray-light: #2a2a2a;
                --shadow-light: rgba(0, 0, 0, 0.3);
                --shadow-medium: rgba(0, 0, 0, 0.5);
            }
            
            .detailed-partner-card,
            .benefit-card {
                background: linear-gradient(145deg, #2a2a2a, #1a1a1a);
            }
            
            .partner-description {
                color: var(--text-medium);
            }
            
            .feature-text p {
                color: var(--text-light);
            }
            
            .filter-select,
            .search-box input,
            .form-control {
                background: #2a2a2a;
                border-color: #404040;
                color: var(--text-dark);
            }
        }

        /* Print Styles */
        @media print {
            .mobile-menu-btn,
            .back-to-top,
            .cta-buttons,
            .social-icons,
            .filter-section {
                display: none !important;
            }
            
            header {
                position: static;
            }
            
            .page-hero {
                background: none !important;
                color: #000 !important;
                padding: 20px 0 !important;
            }
            
            .detailed-partner-card {
                break-inside: avoid;
                box-shadow: none !important;
                border: 1px solid #ddd !important;
            }
        }
    </style>
</head>
<body class="page-loading">
    <!-- Loading Spinner -->
    <div class="loading-spinner">
        <div class="spinner"></div>
    </div>

    <!-- Skip to Main Content -->
    <a href="#main-content" class="skip-to-main">Skip to main content</a>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTopBtn" aria-label="Back to top">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Header -->
    <header id="mainHeader">
        <div class="header-content">
            <a href="garage.php" class="logo">
                <div class="logo-icon">
                    <i class="fas fa-car"></i>
                    <span class="logo-text">BLAYTAY'S VEHICLES</span>
                </div>
            </a>
            <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle navigation menu" aria-expanded="false">
                <i class="fas fa-bars"></i>
            </button>
            <nav id="mainNav">
                <ul>
                    <li><a href="garage.php">Home</a></li>
                    <li><a href="vehicles.php">Vehicles</a></li>
                    <li><a href="partners.php" class="active">Partners</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="page-hero">
        <div class="container">
            <div class="hero-content">
                <h1>Our Trusted Partners</h1>
                <p>Collaborating with world-renowned automotive brands to bring you the best of land and water vehicles</p>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main id="main-content" role="main">
        <!-- Search and Filter Section -->
        <div class="filter-section">
            <div class="container">
                <div class="filter-container">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="partnerSearch" placeholder="Search partners by name or features..." 
                               aria-label="Search partners">
                    </div>
                    <select class="filter-select" id="partnerFilter" aria-label="Filter partners">
                        <option value="all">All Partners</option>
                        <option value="premium">Premium Brands</option>
                        <option value="innovation">Innovation Focus</option>
                        <option value="durability">Durability Focus</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Main Partners Section -->
        <section class="main-partners-section">
            <div class="container">
                <h2 class="section-title">Featured Automotive Partners</h2>
                
                <?php if ($error_message): ?>
                    <div class="error-message" role="alert">
                        <p><?php echo htmlspecialchars($error_message); ?></p>
                    </div>
                <?php endif; ?>
                
                <p class="partners-intro">
                    At Blaytay's Cars, we've partnered with the most innovative and reliable automotive brands in the world. 
                    These partnerships ensure that we can offer you vehicles that combine cutting-edge technology, 
                    exceptional performance, and the versatility to handle both land and water environments.
                </p>

                <div class="detailed-partners-grid" id="partnersContainer">
                    <?php foreach ($partners as $partner): 
                        $features = json_decode($partner['features'] ?? '[]', true);
                    ?>
                    <div class="detailed-partner-card" 
                         data-category="<?php echo strtolower($partner['name']); ?>"
                         data-search="<?php echo strtolower($partner['name'] . ' ' . $partner['tagline']); ?>">
                        <div class="partner-header">
                            <div class="partner-header-content">
                                <div class="partner-icon">
                                    <?php if (!empty($partner['logo'])): ?>
                                        <img src="<?php echo htmlspecialchars($partner['logo']); ?>" 
                                             alt="<?php echo htmlspecialchars($partner['name']); ?> logo">
                                    <?php else: ?>
                                        <i class="fas fa-car"></i>
                                    <?php endif; ?>
                                </div>
                                <h2 class="partner-name"><?php echo htmlspecialchars($partner['name']); ?></h2>
                                <p class="partner-tagline"><?php echo htmlspecialchars($partner['tagline']); ?></p>
                            </div>
                        </div>
                        <div class="partner-body">
                            <p class="partner-description">
                                <?php echo htmlspecialchars($partner['description']); ?>
                            </p>
                            
                            <div class="partner-features">
                                <?php foreach ($features as $feature): ?>
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-<?php echo htmlspecialchars($feature['icon']); ?>"></i>
                                    </div>
                                    <div class="feature-text">
                                        <h4><?php echo htmlspecialchars($feature['title']); ?></h4>
                                        <p><?php echo htmlspecialchars($feature['description']); ?></p>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <!-- No Results Message -->
                    <div class="no-results" id="noResults" style="display: none; grid-column: 1 / -1; text-align: center; padding: 40px;">
                        <i class="fas fa-search fa-3x" style="color: #ddd; margin-bottom: 20px;"></i>
                        <h3>No partners found</h3>
                        <p>Try adjusting your search or filter criteria</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Partnership Benefits Section -->
        <section class="benefits-section">
            <div class="container">
                <h2 class="section-title">Benefits of Our Partnerships</h2>
                
                <div class="benefits-grid">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <h3 class="benefit-title">Quality Assurance</h3>
                        <p class="benefit-description">
                            All vehicles meet the highest standards of quality and safety from our partner manufacturers.
                        </p>
                    </div>
                    
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <h3 class="benefit-title">Advanced Technology</h3>
                        <p class="benefit-description">
                            Access to cutting-edge automotive technology and innovation from leading brands.
                        </p>
                    </div>
                    
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h3 class="benefit-title">Technical Support</h3>
                        <p class="benefit-description">
                            Comprehensive support and maintenance from certified technicians and partners.
                        </p>
                    </div>
                    
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-sync-alt"></i>
                        </div>
                        <h3 class="benefit-title">Continuous Innovation</h3>
                        <p class="benefit-description">
                            Regular updates and improvements based on the latest automotive advancements.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="partnership-cta">
            <div class="container">
                <div class="cta-content">
                    <h2>Interested in Becoming a Partner?</h2>
                    <p>
                        Are you an automotive manufacturer or technology provider interested in partnering 
                        with Blaytay's Cars? Join us in revolutionizing amphibious vehicle technology.
                    </p>
                    <div class="cta-buttons">
                        <button class="btn btn-secondary" id="contactSalesBtn">
                            <i class="fas fa-envelope"></i> CONTACT OUR TEAM
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Contact Modal -->
    <div class="modal" id="contactModal" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Contact Our Partnership Team</h3>
                <button class="modal-close" id="modalClose" aria-label="Close modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="contactForm">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="company">Company Name *</label>
                        <input type="text" id="company" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Your Message *</label>
                        <textarea id="message" class="form-control" rows="4" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane"></i> SEND MESSAGE
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast" id="toast"></div>

    <!-- Footer -->
    <footer>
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
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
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
                        <li><i class="fas fa-envelope"></i> partnerships@blaytayscars.com</li>
                        <li><i class="fas fa-clock"></i> Mon-Fri: 9am-6pm EST</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> Blaytay's Cars. All rights reserved. | Designed with <i class="fas fa-heart" style="color: #ff4757;"></i> for accessibility and user experience.</p>
            </div>
        </div>
    </footer>

    <script>
        // Page Loading State
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                document.body.classList.remove('page-loading');
                document.body.classList.add('page-loaded');
            }, 500);
        });

        // Header Scroll Effect
        const header = document.getElementById('mainHeader');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mainNav = document.getElementById('mainNav');
        
        mobileMenuBtn.addEventListener('click', function() {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !isExpanded);
            mainNav.classList.toggle('active');
            
            // Update icon
            const icon = this.querySelector('i');
            icon.className = isExpanded ? 'fas fa-bars' : 'fas fa-times';
            
            // Prevent body scroll when menu is open
            document.body.style.overflow = !isExpanded ? 'hidden' : '';
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!mainNav.contains(e.target) && !mobileMenuBtn.contains(e.target) && mainNav.classList.contains('active')) {
                mainNav.classList.remove('active');
                mobileMenuBtn.setAttribute('aria-expanded', 'false');
                mobileMenuBtn.querySelector('i').className = 'fas fa-bars';
                document.body.style.overflow = '';
            }
        });

        // Close mobile menu on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && mainNav.classList.contains('active')) {
                mainNav.classList.remove('active');
                mobileMenuBtn.setAttribute('aria-expanded', 'false');
                mobileMenuBtn.querySelector('i').className = 'fas fa-bars';
                document.body.style.overflow = '';
            }
        });

        // Back to Top Button
        const backToTopBtn = document.getElementById('backToTopBtn');
        
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTopBtn.classList.add('visible');
            } else {
                backToTopBtn.classList.remove('visible');
            }
        });

        backToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Partner Search and Filter
        const partnerSearch = document.getElementById('partnerSearch');
        const partnerFilter = document.getElementById('partnerFilter');
        const partnerCards = document.querySelectorAll('.detailed-partner-card');
        const noResults = document.getElementById('noResults');

        function filterPartners() {
            const searchTerm = partnerSearch.value.toLowerCase();
            const filterValue = partnerFilter.value;
            let visibleCount = 0;

            partnerCards.forEach(card => {
                const searchData = card.getAttribute('data-search');
                const category = card.getAttribute('data-category');
                
                let matchesSearch = searchData.includes(searchTerm);
                let matchesFilter = filterValue === 'all' || 
                                   (filterValue === 'premium' && category === 'bmw') ||
                                   (filterValue === 'innovation' && category === 'nissan') ||
                                   (filterValue === 'durability' && category === 'ford');

                if (matchesSearch && matchesFilter) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Show/hide no results message
            if (visibleCount === 0) {
                noResults.style.display = 'block';
            } else {
                noResults.style.display = 'none';
            }
        }

        partnerSearch.addEventListener('input', filterPartners);
        partnerFilter.addEventListener('change', filterPartners);

        // Contact Modal
        const contactModal = document.getElementById('contactModal');
        const contactBtn = document.getElementById('contactSalesBtn');
        const modalClose = document.getElementById('modalClose');
        const contactForm = document.getElementById('contactForm');
        const toast = document.getElementById('toast');

        contactBtn.addEventListener('click', function() {
            contactModal.classList.add('active');
            document.body.style.overflow = 'hidden';
            contactModal.setAttribute('aria-hidden', 'false');
        });

        modalClose.addEventListener('click', function() {
            contactModal.classList.remove('active');
            document.body.style.overflow = '';
            contactModal.setAttribute('aria-hidden', 'true');
        });

        // Close modal on outside click
        contactModal.addEventListener('click', function(e) {
            if (e.target === contactModal) {
                contactModal.classList.remove('active');
                document.body.style.overflow = '';
                contactModal.setAttribute('aria-hidden', 'true');
            }
        });

        // Close modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && contactModal.classList.contains('active')) {
                contactModal.classList.remove('active');
                document.body.style.overflow = '';
                contactModal.setAttribute('aria-hidden', 'true');
            }
        });

        // Form Submission
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = {
                name: document.getElementById('name').value,
                company: document.getElementById('company').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                message: document.getElementById('message').value,
                timestamp: new Date().toISOString()
            };

            // Validate form
            if (!formData.name || !formData.company || !formData.email || !formData.message) {
                showToast('Please fill in all required fields', 'error');
                return;
            }

            // Show loading state
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> SENDING...';
            submitBtn.disabled = true;

            // Simulate form submission (replace with actual AJAX call)
            setTimeout(() => {
                // In production, you would send this to your server:
                // fetch('submit-partnership.php', {
                //     method: 'POST',
                //     headers: { 'Content-Type': 'application/json' },
                //     body: JSON.stringify(formData)
                // })
                
                console.log('Partnership inquiry submitted:', formData);
                
                // Reset form
                contactForm.reset();
                
                // Show success message
                showToast('Thank you! Our partnership team will contact you within 48 hours.', 'success');
                
                // Close modal
                contactModal.classList.remove('active');
                document.body.style.overflow = '';
                contactModal.setAttribute('aria-hidden', 'true');
                
                // Reset button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 1500);
        });

        // Toast Notification Function
        function showToast(message, type = 'success') {
            toast.textContent = message;
            toast.className = `toast ${type} show`;
            
            // Add icon based on type
            const icon = type === 'success' ? 'check-circle' : 
                        type === 'error' ? 'exclamation-circle' : 
                        'info-circle';
            toast.innerHTML = `<i class="fas fa-${icon}"></i> ${message}`;
            
            setTimeout(() => {
                toast.classList.remove('show');
            }, 5000);
        }

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                
                if (href === '#') return;
                
                e.preventDefault();
                const targetId = href;
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    const headerHeight = header.offsetHeight;
                    const targetPosition = targetElement.offsetTop - headerHeight - 20;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                    
                    // Update URL without page reload
                    history.pushState(null, null, href);
                    
                    // Focus the target element for accessibility
                    targetElement.setAttribute('tabindex', '-1');
                    targetElement.focus();
                    targetElement.removeAttribute('tabindex');
                }
            });
        });

        // Initialize form validation
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('blur', function() {
                this.classList.add('touched');
            });
        });

        // Keyboard navigation for partner cards
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && e.target.classList.contains('detailed-partner-card')) {
                e.target.click();
            }
        });

        // Lazy loading for images
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                            img.removeAttribute('data-src');
                        }
                        imageObserver.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }

        // Add focus styles for keyboard navigation
        document.addEventListener('keyup', function(e) {
            if (e.key === 'Tab') {
                document.body.classList.add('keyboard-nav');
            }
        });

        document.addEventListener('click', function() {
            document.body.classList.remove('keyboard-nav');
        });

        // Print functionality
        const printButton = document.createElement('button');
        printButton.className = 'btn btn-secondary print-btn';
        printButton.innerHTML = '<i class="fas fa-print"></i> Print This Page';
        printButton.style.margin = '20px auto';
        printButton.style.display = 'block';
        printButton.addEventListener('click', () => window.print());
        
        // Add print button before footer
        document.querySelector('footer').parentNode.insertBefore(printButton, document.querySelector('footer'));
    </script>
</body>
</html>