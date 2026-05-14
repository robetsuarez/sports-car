<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $year  = $_POST['year'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    // Image Upload
    $image_name = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image_name);
    }

    $stmt = $pdo->prepare("INSERT INTO cars (brand, model, year, price, description, image) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$brand, $model, $year, $price, $description, $image_name]);

    header("Location: inventory.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Car | SportsCarStore</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Barlow', sans-serif; background: #111; color: #fff; padding: 50px; }
        .form-box { max-width: 500px; margin: auto; background: #1a1a1a; padding: 30px; border-top: 4px solid #cc0000; }
        h1 { font-family: 'Bebas Neue', sans-serif; font-size: 40px; margin-bottom: 20px; }
        label { display: block; margin: 10px 0 5px; font-size: 12px; text-transform: uppercase; color: #888; }
        input, textarea { width: 100%; padding: 10px; background: #222; border: 1px solid #333; color: #fff; margin-bottom: 10px; }
        button { background: #cc0000; color: #fff; border: none; padding: 15px; width: 100%; font-family: 'Bebas Neue'; font-size: 20px; cursor: pointer; }
        .back { display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; }
    </style>
</head>
<body>

<div class="form-box">
    <h1>List New Vehicle</h1>
    <form action="" method="POST" enctype="multipart/form-data">
        <label>Brand</label>
        <input type="text" name="brand" placeholder="e.g. Porsche" required>
        
        <label>Model</label>
        <input type="text" name="model" placeholder="e.g. 911 Turbo S" required>
        
        <label>Year</label>
        <input type="number" name="year" value="2025" required>
        
        <label>Price (PHP)</label>
        <input type="number" name="price" required>
        
        <label>Description</label>
        <textarea name="description" rows="3"></textarea>
        
        <label>Car Image</label>
        <input type="file" name="image" required>
        
        <button type="submit">Add to Inventory</button>
    </form>
    <a href="inventory.php" class="back">Cancel and Go Back</a>
</div>

</body>
</html>