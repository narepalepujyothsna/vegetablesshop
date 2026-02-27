<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshHarvest - Services | Online Vegetable Shop</title>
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
        .services-intro {
            text-align: center;
            font-size: 1.3rem;
            max-width: 800px;
            margin: 20px auto 50px;
            color: #3a5e3f;
        }
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin: 40px 0;
        }
        .service-card {
            background: white;
            border-radius: 32px;
            padding: 40px 25px;
            text-align: center;
            box-shadow: 0 10px 20px rgba(56, 96, 40, 0.08);
            transition: transform 0.15s;
            border: 1px solid #dcedd0;
        }
        .service-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 25px rgba(46, 87, 42, 0.15);
        }
        .feature-icon {
            font-size: 4rem;
            color: #568f4e;
            margin-bottom: 20px;
        }
        .service-card h3 {
            font-size: 1.8rem;
            color: #1f4a2a;
            margin-bottom: 15px;
        }
        .service-card p {
            font-size: 1.1rem;
            color: #4a6b4a;
            line-height: 1.6;
        }
        .pricing-table {
            background: #e9f3e3;
            border-radius: 60px;
            padding: 40px;
            margin: 60px 0;
        }
        .pricing-table h2 {
            text-align: center;
            font-size: 2.2rem;
            margin-bottom: 30px;
            color: #1d4b2c;
        }
        .price-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .price-item {
            background: white;
            border-radius: 30px;
            padding: 25px;
            text-align: center;
        }
        .price-item h4 {
            font-size: 1.5rem;
            color: #2f5d3a;
        }
        .price-item .amount {
            font-size: 2rem;
            color: #b66d0e;
            font-weight: 700;
            margin: 10px 0;
        }
        footer {
            background-color: #1d3b24;
            color: #ddd;
            margin-top: 70px;
            padding: 30px 0;
            text-align: center;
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
                    <li><a href="servicepage.php" class="active"><i class="fas fa-truck"></i> Services</a></li>
                    <li><a href="aboutus.php"><i class="fas fa-seedling"></i> About</a></li>
                    <li><a href="contactus.php"><i class="fas fa-envelope"></i> Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="page-title"><i class="fas fa-concierge-bell"></i> our services</div>
        
        <div class="services-intro">
            <p>We go beyond just selling vegetables — we provide a complete farm-to-table experience with services designed for your convenience.</p>
        </div>

        <div class="grid-3">
            <div class="service-card">
                <i class="fas fa-truck-fast feature-icon"></i>
                <h3>same day delivery</h3>
                <p>order before 10am, delivered by 6pm – free for orders over $35</p>
            </div>
            <div class="service-card">
                <i class="fas fa-rotate-left feature-icon"></i>
                <h3>easy returns</h3>
                <p>not happy? we refund or replace within 24h, no questions asked.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-leaf feature-icon"></i>
                <h3>organic guarantee</h3>
                <p>certified organic produce directly from local farms.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-calendar-check feature-icon"></i>
                <h3>weekly subscription</h3>
                <p>get a custom veggie box every week – skip or pause anytime.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-hand-holding-heart feature-icon"></i>
                <h3>community support</h3>
                <p>we donate 5% of profit to local food banks.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-bolt feature-icon"></i>
                <h3>express 2h delivery</h3>
                <p>in city limits — small fee, huge convenience.</p>
            </div>
        </div>

        <div class="pricing-table">
            <h2><i class="fas fa-tags"></i> delivery pricing</h2>
            <div class="price-grid">
                <div class="price-item">
                    <h4>standard</h4>
                    <div class="amount">$3.99</div>
                    <p>2-4 hours</p>
                </div>
                <div class="price-item">
                    <h4>express</h4>
                    <div class="amount">$7.99</div>
                    <p>within 2 hours</p>
                </div>
                <div class="price-item">
                    <h4>free</h4>
                    <div class="amount">$0</div>
                    <p>orders over $35</p>
                </div>
                <div class="price-item">
                    <h4>subscription</h4>
                    <div class="amount">free</div>
                    <p>for weekly boxes</p>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p><i class="fas fa-carrot"></i> freshHarvest — online vegetable shop, rooted in freshness</p>
            <p style="margin-top: 10px;">&copy; 2025 FreshHarvest. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>