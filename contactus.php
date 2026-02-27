<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshHarvest - Contact Us | Online Vegetable Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, sans-serif;
        }
        body {
            background-color: #f8faf6;
            color: #1e2f23;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        header {
            background-color: #2f5d3a;
            box-shadow: 0 4px 12px rgba(0,40,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .header-flex {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            padding: 12px 0;
        }
        .logo-area {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo-icon {
            font-size: 2.2rem;
            color: #f5b342;
        }
        .logo-text {
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
        }
        .logo-text span {
            color: #e0efaa;
            font-weight: 400;
        }
        nav ul {
            display: flex;
            gap: 0.5rem;
            list-style: none;
            flex-wrap: wrap;
        }
        nav ul li a {
            display: inline-block;
            padding: 8px 18px;
            text-decoration: none;
            font-weight: 600;
            color: #f5fae6;
            border-radius: 40px;
            transition: 0.2s;
        }
        nav ul li a i {
            margin-right: 6px;
        }
        nav ul li a:hover, nav ul li a.active {
            background-color: #498b55;
            color: white;
        }
        .page-title {
            text-align: center;
            margin: 40px 0 20px;
            font-size: 2.8rem;
            color: #1d4b2c;
        }
        .page-title i {
            color: #f09b22;
            margin-right: 15px;
        }
        .contact-row {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            margin: 50px 0;
        }
        .contact-info {
            flex: 1;
            min-width: 300px;
            background: white;
            border-radius: 40px;
            padding: 40px;
            box-shadow: 0 15px 30px rgba(46, 87, 42, 0.1);
        }
        .contact-form {
            flex: 2;
            min-width: 300px;
            background: white;
            border-radius: 40px;
            padding: 40px;
            box-shadow: 0 15px 30px rgba(46, 87, 42, 0.1);
        }
        .info-item {
            display: flex;
            align-items: center;
            gap: 20px;
            margin: 35px 0;
            font-size: 1.2rem;
        }
        .info-item i {
            width: 60px;
            height: 60px;
            background: #e2f0da;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2f6b3a;
            font-size: 1.8rem;
        }
        .social-links {
            display: flex;
            gap: 20px;
            margin-top: 40px;
            justify-content: center;
        }
        .social-links a {
            width: 50px;
            height: 50px;
            background: #2f5d3a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            text-decoration: none;
            transition: 0.2s;
        }
        .social-links a:hover {
            background: #407b4d;
            transform: scale(1.1);
        }
        .form-group {
            margin-bottom: 25px;
        }
        input, textarea {
            width: 100%;
            padding: 15px 22px;
            border: 2px solid #e0eed5;
            border-radius: 60px;
            font-size: 1rem;
            background: #fafff7;
            transition: 0.2s;
        }
        textarea {
            border-radius: 30px;
            resize: vertical;
            min-height: 120px;
        }
        input:focus, textarea:focus {
            outline: none;
            border-color: #2f5d3a;
        }
        .btn-submit {
            background: #2f5d3a;
            color: white;
            font-size: 1.3rem;
            padding: 15px 40px;
            border: none;
            border-radius: 60px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
            width: 100%;
        }
        .btn-submit i {
            margin-right: 10px;
        }
        .btn-submit:hover {
            background: #40834e;
        }
        .map-section {
            margin: 50px 0;
            border-radius: 40px;
            overflow: hidden;
            height: 400px;
            background: #deedd4;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #c8e0bb;
        }
        .map-placeholder {
            text-align: center;
        }
        .map-placeholder i {
            font-size: 5rem;
            color: #2f5d3a;
            margin-bottom: 20px;
        }
        .map-placeholder p {
            font-size: 1.3rem;
            color: #1d4b2c;
        }
        .hours-card {
            background: #deedd4;
            border-radius: 30px;
            padding: 25px;
            margin-top: 30px;
            text-align: center;
        }
        .hours-card h3 {
            font-size: 1.8rem;
            color: #1e4620;
            margin-bottom: 15px;
        }
        .hours-card p {
            font-size: 1.2rem;
            margin: 10px 0;
        }
        footer {
            background-color: #1d3b24;
            color: #ddd;
            margin-top: 70px;
            padding: 30px 0;
            text-align: center;
        }
        .success-message {
            background: #4caf50;
            color: white;
            padding: 15px;
            border-radius: 60px;
            text-align: center;
            margin-bottom: 20px;
            display: none;
        }
    </style>
</head>
<body>
    <header>
        <div class="container header-flex">
            <div class="logo-area">
                <i class="fas fa-carrot logo-icon"></i>
                <div class="logo-text">fresh<span>Harvest</span></div>
            </div>
            <nav>
                <ul>
                    <li><a href="homepage.php"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="vegetablespage.php"><i class="fas fa-leaf"></i> Vegetables</a></li>
                    <li><a href="servicepage.php"><i class="fas fa-truck"></i> Services</a></li>
                    <li><a href="aboutus.php"><i class="fas fa-seedling"></i> About</a></li>
                    <li><a href="contactus.php" class="active"><i class="fas fa-envelope"></i> Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="page-title"><i class="fas fa-address-card"></i> contact us</div>
        
        <div class="contact-row">
            <!-- Left side - Contact Information -->
            <div class="contact-info">
                <h2 style="font-size: 2rem; color: #1f542b; margin-bottom: 20px;">
                    <i class="fas fa-paper-plane" style="color: #226633;"></i> get in touch
                </h2>
                
                <div class="info-item">
                    <i class="fas fa-map-pin"></i>
                    <div>
                        <h3 style="font-size: 1.3rem;">Visit Us</h3>
                        <p>123 Harvest Lane, Greenfield, CA 93927</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-phone-alt"></i>
                    <div>
                        <h3 style="font-size: 1.3rem;">Call Us</h3>
                        <p>+1 (555) 476-2837</p>
                        <p style="color: #666;">Mon-Sat, 8am-8pm</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h3 style="font-size: 1.3rem;">Email Us</h3>
                        <p>hello@freshharvest.shop</p>
                        <p>support@freshharvest.shop</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h3 style="font-size: 1.3rem;">Customer Service</h3>
                        <p>Mon-Fri: 8am - 8pm</p>
                        <p>Sat: 9am - 6pm</p>
                        <p>Sun: 10am - 4pm</p>
                    </div>
                </div>

                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                </div>

                <div class="hours-card">
                    <h3><i class="fas fa-truck"></i> Delivery Hours</h3>
                    <p>Same-day delivery: order by 10am</p>
                    <p>Express 2h delivery: 9am - 6pm</p>
                </div>
            </div>

            <!-- Right side - Contact Form -->
            <div class="contact-form">
                <h2 style="font-size: 2rem; color: #1f542b; margin-bottom: 30px;">
                    <i class="fas fa-pencil-alt"></i> send us a message
                </h2>

                <div class="success-message" id="successMessage">
                    <i class="fas fa-check-circle"></i> Thank you! We'll get back to you soon.
                </div>

                <form id="contactForm" onsubmit="return handleSubmit(event)">
                    <div class="form-group">
                        <input type="text" placeholder="your full name *" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="email" placeholder="email address *" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="tel" placeholder="phone number (optional)">
                    </div>
                    
                    <div class="form-group">
                        <select style="width: 100%; padding: 15px 22px; border: 2px solid #e0eed5; border-radius: 60px; background: #fafff7; font-size: 1rem;">
                            <option>select subject</option>
                            <option>general inquiry</option>
                            <option>order issue</option>
                            <option>delivery question</option>
                            <option>wholesale inquiry</option>
                            <option>feedback</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <textarea placeholder="your message *" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> send message
                    </button>
                </form>

                <p style="text-align: center; margin-top: 20px; color: #666;">
                    <i class="fas fa-clock"></i> we usually respond within 2 hours
                </p>
            </div>
        </div>

        <!-- Map Section -->
        <div class="map-section">
            <div class="map-placeholder">
                <i class="fas fa-map-marked-alt"></i>
                <p><strong>📍 123 Harvest Lane, Greenfield, CA 93927</strong></p>
                <p style="margin-top: 15px;"><i class="fas fa-carrot"></i> come visit our farm store!</p>
                <p style="margin-top: 10px; color: #4a6b4a;">[Google Maps would be embedded here]</p>
            </div>
        </div>

        <!-- FAQ Section -->
        <div style="margin: 60px 0; text-align: center;">
            <h2 style="font-size: 2.2rem; color: #1d4b2c; margin-bottom: 30px;">
                <i class="fas fa-question-circle"></i> quick answers
            </h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                <div style="background: white; padding: 25px; border-radius: 30px;">
                    <i class="fas fa-truck" style="font-size: 2rem; color: #2f5d3a;"></i>
                    <h3>delivery time?</h3>
                    <p>same day if ordered by 10am</p>
                </div>
                <div style="background: white; padding: 25px; border-radius: 30px;">
                    <i class="fas fa-undo-alt" style="font-size: 2rem; color: #2f5d3a;"></i>
                    <h3>return policy?</h3>
                    <p>24h satisfaction guarantee</p>
                </div>
                <div style="background: white; padding: 25px; border-radius: 30px;">
                    <i class="fas fa-leaf" style="font-size: 2rem; color: #2f5d3a;"></i>
                    <h3>organic certified?</h3>
                    <p>100% organic produce</p>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p><i class="fas fa-carrot"></i> freshHarvest — online vegetable shop, rooted in freshness</p>
            <p style="margin-top: 10px;">&copy; 2025 FreshHarvest. All rights reserved.</p>
            <p style="margin-top: 10px;">
                <i class="fas fa-phone"></i> +1 (555) 476-2837 | 
                <i class="fas fa-envelope"></i> hello@freshharvest.shop
            </p>
        </div>
    </footer>

    <script>
        function handleSubmit(event) {
            event.preventDefault();
            
            // Show success message
            document.getElementById('successMessage').style.display = 'block';
            
            // Clear form
            document.getElementById('contactForm').reset();
            
            // Hide success message after 5 seconds
            setTimeout(function() {
                document.getElementById('successMessage').style.display = 'none';
            }, 5000);
            
            return false;
        }
    </script>
</body>
</html>ss