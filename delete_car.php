<?php
require_once 'db.php';

$id = $_GET['id'] ?? null;

if ($id) {
    // 1. Find the image filename so we can delete the file
    $stmt = $pdo->prepare("SELECT image FROM cars WHERE id = ?");
    $stmt->execute([$id]);
    $car = $stmt->fetch();

    if ($car) {
        // 2. Delete the physical image file from the /uploads folder
        if (!empty($car['image']) && file_exists("uploads/" . $car['image'])) {
            unlink("uploads/" . $car['image']);
        }

        // 3. Delete the record from the database
        $del = $pdo->prepare("DELETE FROM cars WHERE id = ?");
        $del->execute([$id]);
    }
}

// Redirect back to inventory immediately
header("Location: inventory.php");
exit();