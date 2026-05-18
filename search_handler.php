<?php
require_once 'db.php';

$queryText = isset($_GET['query']) ? trim($_GET['query']) : '';

try {

    if($queryText != ''){

        $search = "%{$queryText}%";

        $sql = "SELECT * FROM cars
                WHERE brand LIKE :brand
                OR model LIKE :model
                OR CAST(year AS CHAR) LIKE :year
                ORDER BY year DESC, id DESC";

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':brand', $search, PDO::PARAM_STR);
        $stmt->bindValue(':model', $search, PDO::PARAM_STR);
        $stmt->bindValue(':year', $search, PDO::PARAM_STR);

        $stmt->execute();

    } else {

        $stmt = $pdo->query("SELECT * FROM cars ORDER BY year DESC, id DESC");

    }

    $cars = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e){

    echo "<div style='padding:20px;color:red;font-weight:bold;'>
            Database Error: ".$e->getMessage()."
          </div>";
    exit;
}

if(count($cars) > 0):

foreach($cars as $car):
?>

<div class="car-card-container">

    <a href="car_details.php?id=<?= $car['id']; ?>" class="car-card">

        <div class="car-meta-top">

            <span class="car-year-make">
                <?= htmlspecialchars($car['year']); ?>
                <?= htmlspecialchars($car['brand']); ?>
            </span>

            <span class="car-model-name">
                <?= htmlspecialchars($car['model']); ?>
            </span>

        </div>

        <div class="car-img-box">

            <?php if(!empty($car['image'])): ?>

                <img
                    src="uploads/<?= htmlspecialchars($car['image']); ?>"
                    class="car-img"
                    alt="Car Image"
                >

            <?php else: ?>

                <div style="
                    width:100%;
                    height:100%;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    background:#eee;
                    color:#999;
                    font-size:24px;
                    font-family:'Bebas Neue';
                ">
                    IMAGE PENDING
                </div>

            <?php endif; ?>

        </div>

        <div class="car-snippet">
            <?= htmlspecialchars(substr($car['description'] ?? '', 0, 80)); ?>...
        </div>

        <div class="car-price-box">

            <span class="price-label">Price</span>

            <div class="price-amount">
                ₱<?= number_format($car['price'], 0); ?>
            </div>

        </div>

    </a>

    <div class="card-actions">

        <a href="edit_car.php?id=<?= $car['id']; ?>" class="btn-edit">
            Edit
        </a>

        <a
            href="delete_car.php?id=<?= $car['id']; ?>"
            class="btn-delete"
            onclick="return confirm('Are you sure you want to delete this car?')"
        >
            Delete
        </a>

    </div>

</div>

<?php
endforeach;

else:
?>

<div class="empty-box">

    <h2>NO CARS FOUND</h2>

    <p>
        No results for
        "<strong><?= htmlspecialchars($queryText); ?></strong>"
    </p>

</div>

<?php endif; ?>