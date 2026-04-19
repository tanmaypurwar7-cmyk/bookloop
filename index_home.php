<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookLoop | Buy, Sell & Exchange Books</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <style>
        .hero {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            text-align: center;
            padding: 100px 20px;
            border-radius: 24px;
            margin: 40px auto 60px;
            max-width: 1200px;
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.25);
        }
        .hero h1 {
            font-size: 56px;
            font-weight: 800;
            margin-bottom: 24px;
            letter-spacing: -1.5px;
            line-height: 1.1;
        }
        .hero p {
            font-size: 20px;
            margin-bottom: 40px;
            opacity: 0.9;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }
        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .btn-primary-blue {
            background-color: white;
            color: #1e3a8a;
            padding: 16px 36px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        .btn-primary-blue:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            color: #3b82f6;
        }
        .btn-outline-white {
            background-color: transparent;
            color: white;
            padding: 16px 36px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            border: 2px solid rgba(255,255,255,0.8);
            transition: all 0.3s ease;
        }
        .btn-outline-white:hover {
            background-color: rgba(255,255,255,0.1);
            border-color: white;
            transform: translateY(-3px);
        }
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto 60px;
            padding: 0 20px;
        }
        .feature-card {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            border: 1px solid #edf2f7;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.1);
            border-color: #bfdbfe;
        }
        .feature-icon {
            font-size: 40px;
            margin-bottom: 24px;
            background: #eff6ff;
            width: 80px;
            height: 80px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            color: #3b82f6;
            transform: rotate(-5deg);
        }
        .feature-card h3 {
            font-size: 22px;
            color: #1e293b;
            margin-bottom: 12px;
            font-weight: 700;
        }
        .feature-card p {
            color: #64748b;
            line-height: 1.6;
            font-size: 15px;
        }
        
        /* Override active nav link for home page to match blue theme */
        .navbar .nav-item.active {
            background-color: #eff6ff;
            color: #3b82f6;
        }
        .navbar {
            max-width: 1200px;
            margin-top: 20px;
            margin-left: auto;
            margin-right: auto;
            border-radius: 50px;
        }
    </style>
</head>
<body style="background-color: #f8fafc; margin: 0; font-family: 'Inter', sans-serif;">

    <nav class="navbar" style="background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.03);">
        <a href="index_home.php" class="nav-brand" style="font-size: 22px; font-weight: 800; color: #1a202c; text-decoration: none; letter-spacing: -0.5px;">📚 BookLoop</a>
        <div class="nav-links" style="display: flex; gap: 8px;">
            <a href="index_home.php" class="nav-item active" style="padding: 10px 20px; text-decoration: none; border-radius: 20px; font-weight: 600; font-size: 15px; transition: all 0.2s;">Home</a>
            <a href="index.php" class="nav-item" style="padding: 10px 20px; text-decoration: none; color: #4a5568; border-radius: 20px; font-weight: 600; font-size: 15px; transition: all 0.2s;">Sell Books</a>
            <a href="view_books.php" class="nav-item" style="padding: 10px 20px; text-decoration: none; color: #4a5568; border-radius: 20px; font-weight: 600; font-size: 15px; transition: all 0.2s;">Buy Books</a>
            <a href="exchange.php" class="nav-item" style="padding: 10px 20px; text-decoration: none; color: #4a5568; border-radius: 20px; font-weight: 600; font-size: 15px; transition: all 0.2s;">Exchange</a>
        </div>
    </nav>

    <div class="hero">
        <h1>Buy, Sell & Exchange Books Easily</h1>
        <p>Join the best community marketplace for readers. Find the cheapest deals, sell your old books, or swap them directly with other book lovers in your area.</p>
        <div class="hero-buttons">
            <a href="index.php" class="btn-primary-blue">Sell a Book</a>
            <a href="view_books.php" class="btn-outline-white">Browse Books</a>
        </div>
    </div>

    <div class="features">
        <div class="feature-card">
            <div class="feature-icon">💰</div>
            <h3>Cheapest Books</h3>
            <p>Find course textbooks and best-selling novels at a fraction of their original price from local students and readers.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🔄</div>
            <h3>Exchange System</h3>
            <p>Don't want to spend money? Use our intelligent matching system to trade your books directly for ones you want.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📬</div>
            <h3>Easy Contact</h3>
            <p>Connect instantly with sellers and traders through the provided contact info. No middleman fees.</p>
        </div>
    </div>

</body>
</html>
