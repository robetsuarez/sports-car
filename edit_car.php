<?php
require_once 'db.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: inventory.php"); exit; }

// Fetch current car data
$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->execute([$id]);
$car = $stmt->fetch();

if (!$car) { die("Car not found."); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $year  = $_POST['year'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    $image_name = $car['image']; // Default to current image

    // If a new image is uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image_name);
        
        // Optional: Delete the old physical file to save space
        if (!empty($car['image']) && file_exists("uploads/" . $car['image'])) {
            unlink("uploads/" . $car['image']);
        }
    }

    $stmt = $pdo->prepare("UPDATE cars SET brand=?, model=?, year=?, price=?, description=?, image=? WHERE id=?");
    $stmt->execute([$brand, $model, $year, $price, $description, $image_name, $id]);

    header("Location: inventory.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Vehicle | SportsCarStore</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Barlow', sans-serif; background: #0a0a0a; color: #fff; padding: 50px; }
        .form-box { max-width: 500px; margin: auto; background: #111; padding: 30px; border-top: 4px solid #c8a84b; }
        h1 { font-family: 'Bebas Neue', sans-serif; font-size: 40px; color: #c8a84b; margin-bottom: 20px; }
        label { display: block; margin: 10px 0 5px; font-size: 11px; text-transform: uppercase; color: #888; letter-spacing: 1px; }
        input, textarea { width: 100%; padding: 12px; background: #1a1a1a; border: 1px solid #333; color: #fff; margin-bottom: 10px; }
        .current-img { width: 100%; height: 150px; object-fit: cover; margin-bottom: 10px; border: 1px solid #333; }
        button { background: #c8a84b; color: #000; border: none; padding: 15px; width: 100%; font-family: 'Bebas Neue'; font-size: 20px; cursor: pointer; font-weight: bold; }
        .back { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; font-size: 13px; }
    </style>
</head>
<body>

<div class="form-box">
    <h1>Edit Vehicle</h1>
    <form action="" method="POST" enctype="multipart/form-data">
        <label>Brand</label>
        <input type="text" name="brand" value="<?= htmlspecialchars($car['brand']) ?>" required>
        
        <label>Model</label>
        <input type="text" name="model" value="<?= htmlspecialchars($car['model']) ?>" required>
        
        <label>Year</label>
        <input type="number" name="year" value="<?= $car['year'] ?>" required>
        
        <label>Price (PHP)</label>
        <input type="number" name="price" value="<?= $car['price'] ?>" required>
        
        <label>Description</label>
        <textarea name="description" rows="3"><?= htmlspecialchars($car['description']) ?></textarea>
        
        <label>Current Image</label>
        <?php if($car['image']): ?>
            <img src="uploads/<?= $car['image'] ?>" class="current-img">
        <?php endif; ?>
        
        <label>Replace Image (Leave blank to keep current)</label>
        <input type="file" name="image">
        
        <button type="submit">Update Information</button>
    </form>
    <a href="inventory.php" class="back">Cancel Changes</a>
</div>

</body>
</html>