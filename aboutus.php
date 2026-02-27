<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshHarvest - About Us | Online Vegetable Shop</title>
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
        .about-story {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            background: #e9f3e3;
            border-radius: 50px;
            padding: 50px;
            margin: 40px 0;
            align-items: center;
        }
        .about-text {
            flex: 2;
            font-size: 1.2rem;
        }
        .about-text h2 {
            color: #1f542b;
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        .about-text p {
            margin-bottom: 20px;
            line-height: 1.8;
        }
        .about-text i {
            color: #3e994e;
            margin-right: 10px;
        }
        .about-highlight {
            flex: 1;
            background: white;
            border-radius: 40px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        .about-highlight i {
            font-size: 4rem;
            color: #508d4e;
        }
        .about-highlight h3 {
            font-size: 2rem;
            margin: 20px 0;
            color: #1e4620;
        }
        .about-highlight p {
            font-size: 1.1rem;
            color: #4a6b4a;
            line-height: 1.8;
        }
        .stats {
            display: flex;
            gap: 20px;
            justify-content: center;
            background: #cbe5c1;
            border-radius: 80px;
            padding: 40px;
            margin: 50px 0;
            flex-wrap: wrap;
        }
        .stat-item {
            text-align: center;
            min-width: 180px;
        }
        .stat-item i {
            font-size: 3rem;
            color: #2f5d3a;
            margin-bottom: 15px;
        }
        .stat-item span {
            display: block;
            font-size: 2.5rem;
            font-weight: 700;
            color: #1d4b2c;
        }
        .stat-item p {
            font-size: 1.2rem;
            color: #2f5d3a;
            font-weight: 600;
        }
        .mission {
            text-align: center;
            padding: 60px 40px;
            background: white;
            border-radius: 50px;
            margin: 50px 0;
            box-shadow: 0 10px 30px rgba(0,40,0,0.1);
        }
        .mission h2 {
            font-size: 2.5rem;
            color: #1f542b;
            margin-bottom: 30px;
        }
        .mission p {
            font-size: 1.3rem;
            max-width: 800px;
            margin: 0 auto 30px;
            line-height: 1.8;
            color: #2f5d3a;
        }
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin: 50px 0;
        }
        .value-card {
            background: white;
            border-radius: 40px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: 0 15px 30px rgba(46, 87, 42, 0.1);
            transition: transform 0.3s;
            border: 1px solid #c8e0bb;
        }
        .value-card:hover {
            transform: translateY(-10px);
        }
        .value-card i {
            font-size: 3.5rem;
            color: #2f5d3a;
            margin-bottom: 20px;
        }
        .value-card h3 {
            font-size: 1.8rem;
            color: #1e4620;
            margin-bottom: 15px;
        }
        .value-card p {
            color: #4a6b4a;
            line-height: 1.6;
        }
        .team-section {
            margin: 60px 0;
            text-align: center;
        }
        .team-section h2 {
            font-size: 2.5rem;
            color: #1f542b;
            margin-bottom: 40px;
        }
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }
        .team-member {
            background: white;
            border-radius: 40px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            border: 1px solid #dcedd0;
        }
        .team-member i {
            font-size: 5rem;
            color: #2f5d3a;
            margin-bottom: 15px;
        }
        .team-member h3 {
            font-size: 1.8rem;
            color: #1e4620;
            margin-bottom: 5px;
        }
        .team-member .role {
            color: #f5b342;
            font-weight: 600;
            font-size: 1.2rem;
            margin-bottom: 15px;
        }
        .team-member p {
            color: #4a6b4a;
            line-height: 1.6;
        }
        .team-member .social {
            margin-top: 20px;
        }
        .team-member .social a {
            color: #2f5d3a;
            margin: 0 10px;
            font-size: 1.3rem;
            transition: 0.2s;
        }
        .team-member .social a:hover {
            color: #f5b342;
        }
        footer {
            background-color: #1d3b24;
            color: #ddd;
            margin-top: 70px;
            padding: 40px 0;
            text-align: center;
        }
        footer i {
            color: #efb152;
        }
        .footer-content {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 30px;
            margin-bottom: 30px;
            text-align: left;
        }
        .footer-section {
            flex: 1;
            min-width: 250px;
        }
        .footer-section h3 {
            color: #e0efaa;
            margin-bottom: 20px;
            font-size: 1.3rem;
        }
        .footer-section p, .footer-section a {
            color: #ddd;
            text-decoration: none;
            line-height: 1.8;
            display: block;
        }
        .footer-section a:hover {
            color: #f5b342;
        }
        .copyright {
            border-top: 1px solid #3a5a3a;
            padding-top: 20px;
        }
        .btn {
            background: #2f5d3a;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 60px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background: #407b4d;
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
                    <li><a href="homepage.html"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="vegetables page.html"><i class="fas fa-leaf"></i> Vegetables</a></li>
                    <li><a href="servicepage.html"><i class="fas fa-truck"></i> Services</a></li>
                    <li><a href="aboutus page.html" class="active"><i class="fas fa-seedling"></i> About</a></li>
                    <li><a href="contact us page.html"><i class="fas fa-envelope"></i> Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="page-title">
            <i class="fas fa-seedling"></i> about freshHarvest
        </div>

        <!-- Story Section -->
        <div class="about-story">
            <div class="about-text">
                <h2><i class="fas fa-leaf"></i> growing since 2012</h2>
                <p>what started as a tiny family farm stand on a 2-acre plot is now a trusted online vegetable shop for over 8,000 families. We work directly with small, sustainable farms within 50 miles. No middlemen, no huge warehouses – just freshly picked vegetables, often within 24 hours of harvest.</p>
                <p><i class="fas fa-check-circle"></i> every season we rotate our offerings to bring you what truly grows best in our local soil.</p>
                <p><i class="fas fa-check-circle"></i> we believe that healthy food should be accessible to everyone, which is why we keep our prices fair and our quality high.</p>
                <p><i class="fas fa-check-circle"></i> our farmers use traditional, sustainable methods that protect the environment and produce the most flavorful vegetables.</p>
                <a href="vegetables page.html" class="btn" style="margin-top: 20px;"><i class="fas fa-shopping-basket"></i> shop our harvest</a>
            </div>
            <div class="about-highlight">
                <i class="fas fa-heart"></i>
                <h3>8,200+</h3>
                <p>happy customers</p>
                <hr style="margin: 20px 0; border-color: #c8e0bb;">
                <p><i class="fas fa-certificate"></i> certified organic<br><i class="fas fa-leaf"></i> zero plastic packaging<br><i class="fas fa-tractor"></i> family-owned since 2012<br><i class="fas fa-hand-holding-heart"></i> community supported</p>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="stats">
            <div class="stat-item">
                <i class="fas fa-store"></i>
                <span>3</span>
                <p>local stores</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-users"></i>
                <span>25+</span>
                <p>employees</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-tractor"></i>
                <span>15</span>
                <p>partner farms</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-carrot"></i>
                <span>50+</span>
                <p>vegetable varieties</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-truck"></i>
                <span>10k+</span>
                <p>deliveries/year</p>
            </div>
        </div>

        <!-- Mission Section -->
        <div class="mission">
            <h2><i class="fas fa-bullseye"></i> our mission</h2>
            <p>"to reconnect people with the source of their food by making farm-fresh, organic vegetables accessible, affordable, and convenient – while supporting local farmers and nurturing the land for future generations."</p>
            <div style="display: flex; gap: 20px; justify-content: center; margin-top: 30px;">
                <span style="background: #deedd4; padding: 10px 25px; border-radius: 60px;"><i class="fas fa-leaf"></i> organic</span>
                <span style="background: #deedd4; padding: 10px 25px; border-radius: 60px;"><i class="fas fa-hand-holding-heart"></i> fair trade</span>
                <span style="background: #deedd4; padding: 10px 25px; border-radius: 60px;"><i class="fas fa-recycle"></i> sustainable</span>
            </div>
        </div>

        <!-- Values Section -->
        <h2 style="text-align: center; font-size: 2.5rem; color: #1f542b; margin: 60px 0 30px;">our core values</h2>
        <div class="values-grid">
            <div class="value-card">
                <i class="fas fa-heart"></i>
                <h3>integrity</h3>
                <p>we're honest about where your food comes from and how it's grown. no hidden chemicals, no misleading labels.</p>
            </div>
            <div class="value-card">
                <i class="fas fa-handshake"></i>
                <h3>community</h3>
                <p>we support local farmers and give back through our "5% for hunger" program, donating to local food banks.</p>
            </div>
            <div class="value-card">
                <i class="fas fa-seedling"></i>
                <h3>sustainability</h3>
                <p>from compostable packaging to solar-powered delivery vans, we're committed to protecting the planet.</p>
            </div>
            <div class="value-card">
                <i class="fas fa-star"></i>
                <h3>quality</h3>
                <p>we hand-select every vegetable that goes to our customers. if we wouldn't eat it, we don't sell it.</p>
            </div>
        </div>

        <!-- Team Section -->
        <div class="team-section">
            <h2><i class="fas fa-users"></i> meet our team</h2>
            <div class="team-grid">
                <div class="team-member">
                    <i class="fas fa-user-circle"></i>
                    <h3>sarah johnson</h3>
                    <div class="role">founder & farmer</div>
                    <p>sarah started freshHarvest on her family's farm. she hand-selects every variety we grow.</p>
                    <div class="social">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                <div class="team-member">
                    <i class="fas fa-user-circle"></i>
                    <h3>mike chen</h3>
                    <div class="role">head of operations</div>
                    <p>mike ensures your veggies arrive fresh and on time, managing our delivery fleet.</p>
                    <div class="social">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                <div class="team-member">
                    <i class="fas fa-user-circle"></i>
                    <h3>elena rodriguez</h3>
                    <div class="role">customer happiness</div>
                    <p>elena leads our support team, making sure every customer is satisfied.</p>
                    <div class="social">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div style="background: linear-gradient(145deg, #2f5d3a, #1d4b2c); color: white; border-radius: 60px; padding: 60px; text-align: center; margin: 60px 0;">
            <h2 style="font-size: 2.5rem; margin-bottom: 20px;">ready to taste the difference?</h2>
            <p style="font-size: 1.3rem; margin-bottom: 30px; opacity: 0.9;">join thousands of families getting farm-fresh delivery</p>
            <a href="register.php" style="background: #f5b342; color: #1d4b2c; padding: 15px 50px; border-radius: 60px; text-decoration: none; font-weight: 700; font-size: 1.3rem; display: inline-block;"><i class="fas fa-user-plus"></i> sign up today</a>
            <p style="margin-top: 20px; font-size: 1rem;"><i class="fas fa-leaf"></i> first order gets 10% off</p>
        </div>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-carrot"></i> freshHarvest</h3>
                    <p>bringing farm-fresh organic vegetables to your doorstep since 2012.</p>
                    <div style="margin-top: 20px;">
                        <i class="fas fa-map-pin"></i> 123 Harvest Lane, Greenfield, CA<br>
                        <i class="fas fa-phone"></i> +1 (555) 476-2837<br>
                        <i class="fas fa-envelope"></i> hello@freshharvest.shop
                    </div>
                </div>
                <div class="footer-section">
                    <h3>quick links</h3>
                    <a href="homepage.php"><i class="fas fa-chevron-right"></i> home</a>
                    <a href="vegetablespage.php"><i class="fas fa-chevron-right"></i> vegetables</a>
                    <a href="servicepage.php"><i class="fas fa-chevron-right"></i> services</a>
                    <a href="aboutus.php"><i class="fas fa-chevron-right"></i> about us</a>
                    <a href="contactus.php"><i class="fas fa-chevron-right"></i> contact</a>
                </div>
                <div class="footer-section">
                    <h3>follow us</h3>
                    <a href="#"><i class="fab fa-facebook"></i> facebook</a>
                    <a href="#"><i class="fab fa-instagram"></i> instagram</a>
                    <a href="#"><i class="fab fa-twitter"></i> twitter</a>
                    <a href="#"><i class="fab fa-pinterest"></i> pinterest</a>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2025 freshHarvest. all rights reserved. | <a href="#" style="color: #ddd;">privacy policy</a> | <a href="#" style="color: #ddd;">terms of service</a></p>
                <p style="margin-top: 10px;"><i class="fas fa-leaf"></i> proudly local, sustainably grown</p>
            </div>
        </div>
    </footer>
</body>
</html>