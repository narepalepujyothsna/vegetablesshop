<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshHarvest - Home | Online Vegetable Shop</title>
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
        .hero {
            background: #deedd4;
            border-radius: 80px;
            padding: 60px 40px;
            text-align: center;
            margin: 30px 0;
        }
        .hero i {
            font-size: 5rem;
            color: #3c6e3f;
        }
        .hero h2 {
            font-size: 3rem;
            color: #1f4a2a;
            margin: 15px 0;
        }
        .hero p {
            font-size: 1.3rem;
            color: #2d5a2d;
        }
        .section-title {
            font-size: 2.2rem;
            margin: 50px 0 30px;
            color: #1f4a2a;
        }
        .section-title i {
            color: #f5a623;
            margin-right: 10px;
        }
        .grid-4 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 30px;
            margin: 30px 0;
        }
        .product-card {
            background: white;
            border-radius: 32px;
            padding: 24px 16px 20px;
            text-align: center;
            box-shadow: 0 10px 20px rgba(56, 96, 40, 0.08);
            transition: transform 0.15s;
            border: 1px solid #dcedd0;
        }
        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 25px rgba(46, 87, 42, 0.15);
        }
        .product-img {
            font-size: 4rem;
            color: #589e3d;
            margin-bottom: 10px;
        }
        .product-card h3 {
            font-size: 1.7rem;
            color: #1e4620;
        }
        .price {
            font-size: 1.5rem;
            color: #b66d0e;
            font-weight: 700;
            margin: 10px 0;
        }
        .btn-small {
            background: #2f5d3a;
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 60px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 12px;
        }
        .btn-small i {
            margin-right: 6px;
        }
        .btn-small:hover {
            background: #407b4d;
        }
        .features {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
            background: white;
            border-radius: 60px;
            padding: 40px 20px;
            margin: 50px 0;
        }
        .feature-item {
            text-align: center;
        }
        .feature-item i {
            font-size: 2.5rem;
            color: #3c8d4a;
        }
        hr {
            border: 1px solid #adc7a5;
            margin: 30px 0;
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
                    <li><a href="homepage.php" class="active"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="vegetablespage.php"><i class="fas fa-leaf"></i> Vegetables</a></li>
                    <li><a href="servicepage.php"><i class="fas fa-truck"></i> Services</a></li>
                    <li><a href="aboutus.php"><i class="fas fa-seedling"></i> About</a></li>
                    <li><a href="contactus.php"><i class="fas fa-envelope"></i> Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="page-title"><i class="fas fa-store-alt"></i> FreshHarvest Market</div>
        
        <div class="hero">
            <i class="fas fa-basket-shopping"></i>
            <h2>fresh from farm</h2>
            <p>organic · locally grown · seasonal</p>
        </div>

        <h2 class="section-title"><i class="fas fa-star"></i> today's picks</h2>
        <div class="grid-4">
            <div class="product-card">
                <div class="product-img"><i class="fas fa-carrot"></i></div>
                <h3>carrots</h3>
                <div class="price">$2.49 / bunch</div>
                <button class="btn-small"><i class="fas fa-cart-plus"></i> add</button>
            </div>
            <div class="product-card">
                <div class="product-img"><i class="fas fa-leaf"></i></div>
                <h3>spinach</h3>
                <div class="price">$3.99 / bag</div>
                <button class="btn-small"><i class="fas fa-cart-plus"></i> add</button>
            </div>
            <div class="product-card">
                <div class="product-img"><i class="fas fa-apple-alt"></i></div>
                <h3>tomatoes</h3>
                <div class="price">$2.99 / lb</div>
                <button class="btn-small"><i class="fas fa-cart-plus"></i> add</button>
            </div>
            <div class="product-card">
                <div class="product-img"><i class="fas fa-pepper-hot"></i></div>
                <h3>bell peppers</h3>
                <div class="price">$3.49 / lb</div>
                <button class="btn-small"><i class="fas fa-cart-plus"></i> add</button>
            </div>
        </div>

        <div class="features">
            <div class="feature-item">
                <i class="fas fa-truck"></i>
                <h3>Free delivery</h3>
                <p>on orders over $35</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-undo-alt"></i>
                <h3>30-day returns</h3>
                <p>no questions asked</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-certificate"></i>
                <h3>100% organic</h3>
                <p>certified quality</p>
            </div>
        </div>

        <hr>
        <p style="text-align: right; font-size: 1.2rem;">
            <i class="fa-regular fa-clock"></i> order by 10am for same-day delivery
        </p>
    </main>

    <footer>
        <div class="container">
            <p><i class="fas fa-carrot"></i> freshHarvest — online vegetable shop, rooted in freshness</p>
            <p style="margin-top: 10px;">&copy; 2025 FreshHarvest. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>