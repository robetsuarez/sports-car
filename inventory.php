    <?php
    require_once 'db.php';

    $cars = [];
    try {
        $stmt = $pdo->query("SELECT * FROM cars ORDER BY year DESC, id DESC");
        $cars = $stmt->fetchAll();
    } catch (PDOException $e) {
        $cars = [];
    }
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Inventory | SportsCarStore</title>
        <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@400;600;700&display=swap" rel="stylesheet">
        <style>
            /* ... (Keep your existing CSS here) ... */
            
            :root{
                --red:#cc0000;
                --red2:#ff2222;
                --dark:#111;
                --gold:#c8a84b;
            }

            /* NEW: Add Button Styling */
            .admin-controls {
                display: flex;
                justify-content: flex-end;
                margin-bottom: 20px;
            }

            .btn-add {
                background: var(--red);
                color: #fff;
                text-decoration: none;
                font-family: 'Bebas Neue', sans-serif;
                padding: 12px 25px;
                font-size: 20px;
                letter-spacing: 1px;
                transition: 0.3s;
            }

            .btn-add:hover {
                background: #fff;
                color: var(--red);
                box-shadow: inset 0 0 0 2px var(--red);
            }

            /* NEW: Action Buttons on Cards */
            .card-actions {
                display: flex;
                gap: 10px;
                padding: 10px 0;
                border-top: 1px solid #eee;
                margin-top: 10px;
            }

            .btn-edit, .btn-delete {
                font-size: 11px;
                text-transform: uppercase;
                text-decoration: none;
                font-weight: 700;
            }

            .btn-edit { color: var(--gold); }
            .btn-delete { color: var(--red); }
            
            /* Preserve your existing styles below */
            * { margin:0; padding:0; box-sizing:border-box; }
            body { font-family:'Barlow', sans-serif; background:#fff; color:#111; }
            .topbar { background:#111; border-bottom:2px solid var(--red); padding:10px 40px; display:flex; justify-content:space-between; align-items:center; font-size:13px; }
            .topbar a { color:#fff; text-decoration:none; }
            .tb-group { display:flex; gap:25px; }
            nav { background:#0a0a0a; padding:18px 40px; display:flex; justify-content:space-between; align-items:center; border-bottom:3px solid var(--red); position:sticky; top:0; z-index:999; }
            .logo { text-decoration:none; font-family:'Bebas Neue', sans-serif; font-size:42px; color:#fff; letter-spacing:1px; }
            .logo span { color:var(--red); }
            .nav-links { display:flex; gap:10px; }
            .nav-links a { color:#fff; text-decoration:none; font-family:'Barlow Condensed', sans-serif; text-transform:uppercase; font-size:15px; letter-spacing:1px; padding:8px 14px; transition:0.3s; }
            .nav-links a:hover, .nav-links .active { color:var(--red2); }
            .inventory-wrapper { max-width:1450px; margin:auto; padding:60px 40px; }
            .inventory-header { margin-bottom:30px; border-bottom:1px solid #eee; padding-bottom:20px; display:flex; justify-content:space-between; align-items:flex-end; }
            .inventory-header h1 { font-family:'Bebas Neue', sans-serif; font-size:58px; letter-spacing:1px; color:#111; }
            .car-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:40px 25px; }
            .car-card { text-decoration:none; color:inherit; display:block; transition:0.3s; }
            .car-card:hover { transform:translateY(-5px); }
            .car-meta-top { margin-bottom:15px; min-height:70px; }
            .car-year-make { display:block; font-family:'Barlow Condensed', sans-serif; font-size:16px; font-weight:700; letter-spacing:1px; text-transform:uppercase; color:#222; }
            .car-model-name { display:block; font-family:'Barlow Condensed', sans-serif; font-size:30px; color:#888; text-transform:uppercase; line-height:1; margin-top:2px; }
            .car-img-box { width:100%; aspect-ratio:4/3; overflow:hidden; background:#f3f3f3; margin-bottom:15px; }
            .car-img { width:100%; height:100%; object-fit:cover; transition:0.6s; }
            .car-card:hover .car-img { transform:scale(1.08); }
            .car-snippet { font-size:12px; color:#666; text-transform:uppercase; line-height:1.5; margin-bottom:15px; height:36px; overflow:hidden; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; }
            .car-price-box { border-top:1px solid #eee; padding-top:12px; }
            .price-label { display:block; font-size:11px; color:#aaa; text-transform:uppercase; letter-spacing:1px; margin-bottom:3px; }
            .price-amount { font-family:'Barlow Condensed', sans-serif; font-size:28px; color:#222; }
            .empty-box { grid-column:1/-1; text-align:center; padding:80px 20px; border:1px solid #eee; background:#fafafa; }
            .empty-box h2 { font-family:'Bebas Neue', sans-serif; font-size:50px; color:#999; margin-bottom:10px; }
        </style>
    </head>
    <body>

    <div class="topbar">
        <div class="tb-group"><a href="#">📍 Poblacion, 5 Street, Inabanga Bohol</a></div>
        <div class="tb-group">
            <a href="tel:3103309909">📞 09636923537</a>
            <a href="#">✉ icasportscar@gmail.com</a>
        </div>
    </div>

    <nav>
        <a href="index.php" class="logo"><span>Sports</span>Car<span>Store</span></a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            
        </div>
    </nav>

    <div class="inventory-wrapper">
        <div class="inventory-header">
            <h1>Cars For Sale</h1>
            <a href="add_car.php" class="btn-add">+ Add New Vehicle</a>
        </div>

        <div class="car-grid">
            <?php if(!empty($cars)): ?>
                <?php foreach($cars as $car): ?>
                    <div class="car-card-container">
                        <a href="car_details.php?id=<?= $car['id']; ?>" class="car-card">
                            <div class="car-meta-top">
                                <span class="car-year-make">
                                    <?= htmlspecialchars($car['year']); ?> <?= htmlspecialchars($car['brand']); ?>
                                </span>
                                <span class="car-model-name"><?= htmlspecialchars($car['model']); ?></span>
                            </div>

                            <div class="car-img-box">
                                <?php if(!empty($car['image'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($car['image']); ?>" class="car-img" alt="Car">
                                <?php else: ?>
                                    <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:#eee; color:#999; font-family:'Bebas Neue'; font-size:24px;">IMAGE PENDING</div>
                                <?php endif; ?>
                            </div>

                            <div class="car-snippet"><?= htmlspecialchars(substr($car['description'], 0, 80)); ?>...</div>

                            <div class="car-price-box">
                                <span class="price-label">Price</span>
                                <div class="price-amount">₱<?= number_format($car['price'], 0); ?></div>
                            </div>
                        </a>
                        
                        <div class="card-actions">
                            <a href="edit_car.php?id=<?= $car['id']; ?>" class="btn-edit">Edit</a>
                            <a href="delete_car.php?id=<?= $car['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-box">
                    <h2>NO CARS AVAILABLE</h2>
                    <p>Click "Add New Vehicle" to start your inventory.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    </body>
    </html>