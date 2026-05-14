<?php
require_once 'db.php';

// Get the ID from the URL
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: inventory.php");
    exit;
}

try {
    // Fetch specifically the car clicked by the user
    $stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
    $stmt->execute([$id]);
    $car = $stmt->fetch();

    if (!$car) {
        die("Vehicle not found in our inventory.");
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($car['year'] . ' ' . $car['brand'] . ' ' . $car['model']); ?> | SportsCarStore</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@400;600;700&family=Barlow+Condensed:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --red: #cc0000;
            --dark: #0a0a0a;
            --light-gray: #f4f4f4;
            --gold: #c8a84b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Barlow', sans-serif;
            background: #fff;
            color: #111;
            line-height: 1.6;
        }

        /* Header Style Match */
        nav {
            background: var(--dark);
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid var(--red);
        }

        .logo {
            text-decoration: none;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 32px;
            color: #fff;
            letter-spacing: 1px;
        }

        .logo span { color: var(--red); }

        /* Details Layout */
        .details-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 50px;
        }

        /* Image Section */
        .image-gallery {
            width: 100%;
        }

        .main-image {
            width: 100%;
            aspect-ratio: 16/9;
            object-fit: cover;
            background: #eee;
            border-bottom: 5px solid var(--red);
        }

        /* Info Section */
        .info-panel h1 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 55px;
            line-height: 1;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .info-panel .brand-sub {
            display: block;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--red);
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .price-tag {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 42px;
            font-weight: 700;
            color: #111;
            margin-bottom: 30px;
            padding: 15px 0;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
        }

        .description-box {
            margin-bottom: 40px;
        }

        .description-box h3 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 24px;
            margin-bottom: 10px;
            color: #444;
        }

        .description-box p {
            color: #555;
            font-size: 17px;
        }

        /* Buttons */
        .action-btns {
            display: flex;
            gap: 15px;
        }

        .btn {
            flex: 1;
            padding: 18px;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 22px;
            text-decoration: none;
            text-align: center;
            transition: 0.3s;
            cursor: pointer;
        }

        .btn-contact {
            background: var(--dark);
            color: #fff;
        }

        .btn-back {
            background: #eee;
            color: #333;
        }

        .btn:hover {
            opacity: 0.8;
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (max-width: 900px) {
            .details-container {
                grid-template-columns: 1fr;
            }
            .info-panel h1 { font-size: 42px; }
        }
    </style>
</head>
<body>

<nav>
    <a href="inventory.php" class="logo"><span>Sports</span>Car<span>Store</span></a>
</nav>

<div class="details-container">
    
    <!-- LEFT SIDE: IMAGE -->
    <div class="image-gallery">
        <?php if(!empty($car['image'])): ?>
            <img src="uploads/<?= htmlspecialchars($car['image']); ?>" class="main-image" alt="Vehicle Image">
        <?php else: ?>
            <div class="main-image" style="display:flex; align-items:center; justify-content:center; font-family:'Bebas Neue'; font-size:30px; color:#ccc;">
                IMAGE PENDING
            </div>
        <?php endif; ?>
    </div>

    <!-- RIGHT SIDE: INFORMATION -->
    <div class="info-panel">
        <span class="brand-sub"><?= htmlspecialchars($car['year']); ?> <?= htmlspecialchars($car['brand']); ?></span>
        <h1><?= htmlspecialchars($car['model']); ?></h1>

        <div class="price-tag">
            ₱<?= number_format($car['price'], 0); ?>
        </div>

        <div class="description-box">
            <h3>Vehicle Description</h3>
            <p>
                <?= !empty($car['description']) 
                    ? nl2br(htmlspecialchars($car['description'])) 
                    : "Experience luxury and performance with this " . htmlspecialchars($car['brand']) . ". This vehicle has been meticulously inspected and is ready for its next owner."; 
                ?>
            </p>
        </div>

        <div class="action-btns">
            <a href="inventory.php" class="btn btn-contact">Back to Inventory</a>
            
        </div>
    </div>

</div>

</body>
</html> 