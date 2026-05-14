<?php
require_once 'db.php';

// Fetch featured cars from DB (adjust table/column names to match your schema)
$featuredCars = [];
$totalCars = 0;

try {
    // Count total inventory
    $stmt = $pdo->query("SELECT COUNT(*) FROM cars");
    $totalCars = $stmt->fetchColumn();

    // Fetch featured/latest cars (adjust table name & columns as needed)
    $stmt = $pdo->query("SELECT * FROM cars ORDER BY id DESC LIMIT 8");
    $featuredCars = $stmt->fetchAll();
} catch (\PDOException $e) {
    // Silently handle – page still renders without DB data
    $featuredCars = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>SportsCarStore – Classic & Sports Cars</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:ital,wght@0,400;0,600;0,700;1,400&family=Barlow+Condensed:wght@400;600;700&display=swap" rel="stylesheet"/>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --red:    #cc0000;
            --red2:   #ff2222;
            --dark:   #111111;
            --darker: #0a0a0a;
            --mid:    #1e1e1e;
            --light:  #f5f0eb;
            --gold:   #c8a84b;
            --white:  #ffffff;
            --nav-h:  68px;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Barlow', sans-serif;
            background: var(--darker);
            color: var(--light);
            overflow-x: hidden;
        }

        /* ── TOP BAR ── */
        .topbar {
            background: var(--dark);
            border-bottom: 2px solid var(--red);
            padding: 8px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 13px;
            letter-spacing: .5px;
        }
        .topbar a { color: var(--light); text-decoration: none; transition: color .2s; }
        .topbar a:hover { color: var(--red2); }
        .topbar .tb-group { display: flex; gap: 28px; align-items: center; }
        .topbar .tb-group span { color: var(--gold); margin-right: 5px; }

        /* ── NAV ── */
        nav {
            position: sticky; top: 0; z-index: 999;
            background: rgba(10,10,10,.97);
            backdrop-filter: blur(8px);
            height: var(--nav-h);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            border-bottom: 3px solid var(--red);
            box-shadow: 0 4px 30px rgba(0,0,0,.6);
        }
        .logo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 38px;
            color: var(--white);
            letter-spacing: 1px;
            text-decoration: none;
            line-height: 1;
        }
        .logo span { color: var(--red); }
        .nav-links { display: flex; gap: 6px; align-items: center; }
        .nav-links a {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--light);
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 2px;
            transition: background .2s, color .2s;
            position: relative;
        }
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 4px; left: 14px; right: 14px;
            height: 2px;
            background: var(--red);
            transform: scaleX(0);
            transition: transform .25s;
        }
        .nav-links a:hover { color: var(--white); }
        .nav-links a:hover::after { transform: scaleX(1); }
        .nav-links a.active { color: var(--red2); }
        .nav-links a.active::after { transform: scaleX(1); }
        .nav-cta {
            background: var(--red) !important;
            color: var(--white) !important;
            border-radius: 3px;
            padding: 8px 18px !important;
        }
        .nav-cta:hover { background: var(--red2) !important; }
        .nav-cta::after { display: none !important; }

        /* ── HERO ── */
        .hero {
            position: relative;
            height: 92vh; min-height: 560px;
            display: flex; align-items: flex-end;
            overflow: hidden;
        }
        .hero-bg {
            position: absolute; inset: 0;
            background:
                linear-gradient(to right, rgba(0,0,0,.78) 38%, rgba(0,0,0,.22) 100%),
                url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=80')
                center/cover no-repeat;
            animation: slowZoom 14s ease-in-out infinite alternate;
        }
        @keyframes slowZoom { from { transform: scale(1); } to { transform: scale(1.06); } }
        .hero-content {
            position: relative; z-index: 2;
            padding: 0 60px 80px;
            max-width: 700px;
        }
        .hero-tag {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 13px; letter-spacing: 3px; text-transform: uppercase;
            color: var(--gold);
            border-left: 3px solid var(--red);
            padding-left: 12px;
            margin-bottom: 18px;
            display: inline-block;
        }
        .hero h1 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(56px, 8vw, 110px);
            line-height: .92;
            color: var(--white);
            text-shadow: 0 4px 30px rgba(0,0,0,.5);
            margin-bottom: 20px;
        }
        .hero h1 em { color: var(--red); font-style: normal; }
        .hero p {
            font-size: 17px; color: rgba(245,240,235,.8);
            line-height: 1.6; max-width: 480px;
            margin-bottom: 36px;
        }
        .hero-btns { display: flex; gap: 16px; flex-wrap: wrap; }
        .btn-primary {
            background: var(--red);
            color: var(--white);
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700; font-size: 15px; letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 14px 36px; border: none; border-radius: 2px;
            cursor: pointer; text-decoration: none;
            transition: background .2s, transform .15s;
            display: inline-block;
        }
        .btn-primary:hover { background: var(--red2); transform: translateY(-2px); }
        .btn-outline {
            background: transparent;
            color: var(--white);
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700; font-size: 15px; letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 13px 36px;
            border: 2px solid rgba(255,255,255,.5);
            border-radius: 2px; cursor: pointer; text-decoration: none;
            transition: border-color .2s, transform .15s;
            display: inline-block;
        }
        .btn-outline:hover { border-color: var(--white); transform: translateY(-2px); }
        .hero-stat {
            position: absolute; right: 60px; bottom: 80px; z-index: 2;
            text-align: right;
        }
        .hero-stat .num {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 72px; color: var(--red); line-height: 1;
        }
        .hero-stat .lbl {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 13px; letter-spacing: 2px; text-transform: uppercase;
            color: rgba(245,240,235,.6);
        }

        /* ── SECTION COMMON ── */
        section { padding: 80px 60px; }
        .section-label {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 12px; letter-spacing: 4px; text-transform: uppercase;
            color: var(--red);
            margin-bottom: 8px;
        }
        .section-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(36px, 5vw, 64px);
            color: var(--white);
            line-height: 1;
            margin-bottom: 10px;
        }
        .section-title span { color: var(--red); }
        .section-sub {
            font-size: 15px; color: rgba(245,240,235,.55);
            max-width: 520px; line-height: 1.6; margin-bottom: 50px;
        }
        .divider {
            width: 60px; height: 3px;
            background: var(--red);
            margin: 16px 0 40px;
        }

        /* ── TICKER BAND ── */
        .ticker {
            background: var(--red);
            overflow: hidden; white-space: nowrap;
            padding: 10px 0;
        }
        .ticker-inner {
            display: inline-block;
            animation: ticker 25s linear infinite;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 14px; font-weight: 600; letter-spacing: 2px;
            text-transform: uppercase; color: var(--white);
        }
        .ticker-inner span { margin: 0 40px; }
        .ticker-inner span::before { content: '✦  '; color: rgba(255,255,255,.5); }
        @keyframes ticker { from { transform: translateX(0); } to { transform: translateX(-50%); } }

        /* ── FEATURED GRID ── */
        .featured { background: var(--darker); }
        .car-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
        }
        .car-card {
            background: var(--mid);
            border-radius: 4px;
            overflow: hidden;
            position: relative;
            transition: transform .3s, box-shadow .3s;
            border: 1px solid rgba(255,255,255,.06);
        }
        .car-card:hover { transform: translateY(-6px); box-shadow: 0 16px 50px rgba(0,0,0,.5); }
        .car-card:hover .car-img { transform: scale(1.06); }
        .card-img-wrap { overflow: hidden; height: 200px; background: #222; }
        .car-img {
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform .5s ease;
        }
        .car-img-placeholder {
            width: 100%; height: 100%;
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #1a1a1a, #2a2a2a);
            color: rgba(255,255,255,.15);
            font-family: 'Bebas Neue', sans-serif;
            font-size: 48px;
            letter-spacing: 2px;
        }
        .card-badge {
            position: absolute; top: 14px; left: 14px;
            background: var(--red);
            color: var(--white);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 11px; font-weight: 700; letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 4px 10px; border-radius: 2px;
        }
        .card-body { padding: 20px 22px 24px; }
        .card-year {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 12px; letter-spacing: 2px; text-transform: uppercase;
            color: var(--gold); margin-bottom: 4px;
        }
        .card-name {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 26px; color: var(--white); line-height: 1.1;
            margin-bottom: 6px;
        }
        .card-meta {
            font-size: 13px; color: rgba(245,240,235,.45);
            margin-bottom: 16px; line-height: 1.5;
        }
        .card-footer {
            display: flex; align-items: center; justify-content: space-between;
            border-top: 1px solid rgba(255,255,255,.07);
            padding-top: 14px;
        }
        .card-price {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 22px; font-weight: 700;
            color: var(--white);
        }
        .card-price small { font-size: 13px; color: rgba(245,240,235,.4); margin-right: 3px; }
        .card-link {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 12px; font-weight: 700; letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--red);
            text-decoration: none;
            border-bottom: 1px solid var(--red);
            padding-bottom: 1px;
            transition: color .2s;
        }
        .card-link:hover { color: var(--red2); }

        /* No results */
        .no-results {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            color: rgba(245,240,235,.3);
        }
        .no-results .nr-icon { font-size: 56px; margin-bottom: 16px; }
        .no-results p { font-family: 'Bebas Neue', sans-serif; font-size: 28px; }
        .no-results small { display: block; font-size: 14px; margin-top: 8px; font-family: 'Barlow', sans-serif; }

        /* ── WHY US ── */
        .why { background: var(--dark); }
        .why-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 32px; margin-top: 50px;
        }
        .why-item {
            border-left: 3px solid var(--red);
            padding: 8px 0 8px 24px;
        }
        .why-icon { font-size: 32px; margin-bottom: 14px; }
        .why-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 18px; font-weight: 700; letter-spacing: 1px;
            text-transform: uppercase; color: var(--white);
            margin-bottom: 8px;
        }
        .why-desc { font-size: 14px; color: rgba(245,240,235,.5); line-height: 1.6; }

        /* ── CTA BAND ── */
        .cta-band {
            background: var(--red);
            padding: 56px 60px;
            display: flex; align-items: center; justify-content: space-between;
            gap: 30px; flex-wrap: wrap;
        }
        .cta-band h2 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(32px, 4vw, 56px);
            color: var(--white); line-height: 1;
        }
        .cta-band p { font-size: 15px; color: rgba(255,255,255,.75); margin-top: 8px; }
        .btn-white {
            background: var(--white); color: var(--red);
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700; font-size: 15px; letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 14px 40px; border: none; border-radius: 2px;
            cursor: pointer; text-decoration: none;
            transition: background .2s, transform .15s;
            white-space: nowrap; display: inline-block;
        }
        .btn-white:hover { background: var(--light); transform: translateY(-2px); }

        /* ── FOOTER ── */
        footer {
            background: #080808;
            border-top: 3px solid var(--red);
            padding: 60px 60px 30px;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 48px;
            margin-bottom: 48px;
        }
        .footer-logo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 36px; color: var(--white);
            margin-bottom: 16px; display: block;
            text-decoration: none;
        }
        .footer-logo span { color: var(--red); }
        .footer-desc { font-size: 13px; color: rgba(245,240,235,.4); line-height: 1.7; }
        .footer-heading {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 13px; font-weight: 700; letter-spacing: 2.5px;
            text-transform: uppercase; color: var(--red);
            margin-bottom: 20px;
        }
        .footer-links { list-style: none; }
        .footer-links li { margin-bottom: 10px; }
        .footer-links a {
            font-size: 13px; color: rgba(245,240,235,.45);
            text-decoration: none; transition: color .2s;
        }
        .footer-links a:hover { color: var(--white); }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.07);
            padding-top: 24px;
            display: flex; align-items: center; justify-content: space-between;
            font-size: 12px; color: rgba(245,240,235,.25);
            font-family: 'Barlow Condensed', sans-serif;
            letter-spacing: .5px;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            section { padding: 60px 30px; }
            nav { padding: 0 20px; }
            .topbar { padding: 8px 20px; font-size: 11px; }
            .hero-content { padding: 0 30px 60px; }
            .hero-stat { right: 30px; bottom: 60px; }
            .hero-stat .num { font-size: 52px; }
            .cta-band { padding: 40px 30px; flex-direction: column; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
            footer { padding: 50px 30px 24px; }
        }
        @media (max-width: 600px) {
            .topbar .tb-group:first-child { display: none; }
            .nav-links a { font-size: 12px; padding: 8px 10px; }
            .logo { font-size: 28px; }
            .hero h1 { font-size: 52px; }
            .footer-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- TOP BAR -->
<div class="topbar">
    <div class="tb-group">
        <a href="#"><span>📍</span> Poblacion, 5 Street, Inabanga Bohol</a>
    </div>
    <div class="tb-group">
        <a href="tel:3103309909"><span>📞</span> 09636923537</a>
        <a href="#email"><span>✉</span> icasportcar@gmail.com</a>
    </div>
</div>

<!-- NAV -->
<nav>
    <a class="logo" href="index.php"><span>FPR</span>CarS<span>Garage</span></a>
    <div class="nav-links">
       
        
        
        <a href="logout.php" class="nav-cta">Log Out</a>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-content">
        <div class="hero-tag">Inabanga Bohol • Since 2026</div>
        <h1>The Finest<br><em>Classic &</em><br>Sports Cars</h1>
        <p>Hand-selected inventory of the world's most desirable automobiles. Every car verified, every detail inspected.</p>
        <div class="hero-btns">
            <a href="inventory.php" class="btn-primary">Browse Inventory</a>
            
        </div>
    </div>
    <?php if ($totalCars > 0): ?>
    <div class="hero-stat">
        <div class="num"><?= number_format($totalCars) ?>+</div>
        <div class="lbl">Cars in Stock</div>
    </div>
    <?php endif; ?>
</section>

<!-- TICKER -->
<div class="ticker">
    <div class="ticker-inner">
        <?php
        $tickerItems = ['Classic Cars', 'Sports Cars', 'Convertibles', 'Muscle Cars', 'Luxury Vehicles', 'Collector Editions', 'Rare Finds', 'Pre-Owned Exotics',
                        'Classic Cars', 'Sports Cars', 'Convertibles', 'Muscle Cars', 'Luxury Vehicles', 'Collector Editions', 'Rare Finds', 'Pre-Owned Exotics'];
        foreach ($tickerItems as $item) echo "<span>$item</span>";
        ?>
    </div>
</div>

