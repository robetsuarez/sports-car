<?php
require_once 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory | PRFCARSGARAGE</title>

    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root{
            --red:#cc0000;
            --red2:#ff2222;
            --dark:#111;
            --gold:#c8a84b;
        }

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Barlow', sans-serif;
            background:#fff;
            color:#111;
        }

        .topbar{
            background:#111;
            border-bottom:2px solid var(--red);
            padding:10px 40px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            font-size:13px;
        }

        .topbar a{
            color:#fff;
            text-decoration:none;
        }

        .tb-group{
            display:flex;
            gap:25px;
        }

        nav{
            background:#0a0a0a;
            padding:18px 40px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            border-bottom:3px solid var(--red);
            position:sticky;
            top:0;
            z-index:999;
        }

        .logo{
            text-decoration:none;
            font-family:'Bebas Neue', sans-serif;
            font-size:42px;
            color:#fff;
            letter-spacing:1px;
        }

        .logo span{
            color:var(--red);
        }

        .nav-links{
            display:flex;
            gap:10px;
        }

        .nav-links a{
            color:#fff;
            text-decoration:none;
            font-family:'Barlow Condensed', sans-serif;
            text-transform:uppercase;
            font-size:15px;
            letter-spacing:1px;
            padding:8px 14px;
            transition:0.3s;
        }

        .nav-links a:hover{
            color:var(--red2);
        }

        .inventory-wrapper{
            max-width:1450px;
            margin:auto;
            padding:60px 40px;
        }

        .inventory-header{
            margin-bottom:40px;
            border-bottom:1px solid #eee;
            padding-bottom:25px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            flex-wrap:wrap;
            gap:20px;
        }

        .inventory-header h1{
            font-family:'Bebas Neue', sans-serif;
            font-size:58px;
            letter-spacing:1px;
        }

        .search-wrapper{
            flex:1;
            max-width:450px;
        }

        .search-input{
            width:100%;
            padding:12px 20px;
            border:1px solid #ddd;
            background:#f9f9f9;
            font-size:16px;
            outline:none;
            transition:0.3s;
        }

        .search-input:focus{
            border-color:var(--red);
            background:#fff;
        }

        .btn-add{
            background:var(--red);
            color:#fff;
            text-decoration:none;
            font-family:'Bebas Neue', sans-serif;
            padding:12px 25px;
            font-size:20px;
            letter-spacing:1px;
            transition:0.3s;
        }

        .btn-add:hover{
            background:#fff;
            color:var(--red);
            box-shadow:inset 0 0 0 2px var(--red);
        }

        .car-grid{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:40px 25px;
        }

        .car-card-container{
            display:flex;
            flex-direction:column;
        }

        .car-card{
            text-decoration:none;
            color:inherit;
            display:block;
            transition:0.3s;
        }

        .car-card:hover{
            transform:translateY(-5px);
        }

        .car-meta-top{
            margin-bottom:15px;
            min-height:70px;
        }

        .car-year-make{
            display:block;
            font-family:'Barlow Condensed', sans-serif;
            font-size:16px;
            font-weight:700;
            text-transform:uppercase;
        }

        .car-model-name{
            display:block;
            font-family:'Barlow Condensed', sans-serif;
            font-size:30px;
            color:#888;
            text-transform:uppercase;
        }

        .car-img-box{
            width:100%;
            aspect-ratio:4/3;
            overflow:hidden;
            background:#f3f3f3;
            margin-bottom:15px;
        }

        .car-img{
            width:100%;
            height:100%;
            object-fit:cover;
            transition:0.6s;
        }

        .car-card:hover .car-img{
            transform:scale(1.08);
        }

        .car-snippet{
            font-size:12px;
            color:#666;
            text-transform:uppercase;
            line-height:1.5;
            margin-bottom:15px;
        }

        .car-price-box{
            border-top:1px solid #eee;
            padding-top:12px;
        }

        .price-label{
            display:block;
            font-size:11px;
            color:#aaa;
            text-transform:uppercase;
        }

        .price-amount{
            font-family:'Barlow Condensed', sans-serif;
            font-size:28px;
        }

        .card-actions{
            display:flex;
            gap:15px;
            padding:12px 0;
            border-top:1px solid #eee;
            margin-top:10px;
        }

        .btn-edit{
            color:var(--gold);
            text-decoration:none;
            font-weight:700;
        }

        .btn-delete{
            color:var(--red);
            text-decoration:none;
            font-weight:700;
        }

        .empty-box{
            grid-column:1/-1;
            text-align:center;
            padding:80px 20px;
            border:1px solid #eee;
            background:#fafafa;
        }

        .empty-box h2{
            font-family:'Bebas Neue', sans-serif;
            font-size:50px;
            color:#999;
        }

        @media (max-width:1100px){
            .car-grid{
                grid-template-columns:repeat(3,1fr);
            }
        }

        @media (max-width:850px){
            .car-grid{
                grid-template-columns:repeat(2,1fr);
            }
        }

        @media (max-width:500px){
            .car-grid{
                grid-template-columns:1fr;
            }
        }
    </style>
</head>

<body>

<div class="topbar">
    <div class="tb-group">
        <a href="#">📍 Poblacion, 5 Street, Inabanga Bohol</a>
    </div>

    <div class="tb-group">
        <a href="tel:09636923537">📞 09636923537</a>
        <a href="#">✉ prfcarsgarage@gmail.com</a>
    </div>
</div>

<nav>
    <a href="index.php" class="logo">
        <span>PRF</span>CARS<span>GARAGE</span>
    </a>

    <div class="nav-links">
        <a href="index.php">Home</a>
    </div>
</nav>

<div class="inventory-wrapper">

    <div class="inventory-header">
        <h1>Cars For Sale</h1>

        <div class="search-wrapper">
            <input
                type="text"
                id="liveSearch"
                class="search-input"
                placeholder="Search by brand, model or year..."
            >
        </div>

        <a href="add_car.php" class="btn-add">
            + Add New Vehicle
        </a>
    </div>

    <div class="car-grid" id="car-results">
        <?php include 'search_handler.php'; ?>
    </div>

</div>

<script>

const searchInput = document.getElementById("liveSearch");
const resultsContainer = document.getElementById("car-results");

searchInput.addEventListener("keyup", function(){

    let query = this.value;

    fetch("search_handler.php?query=" + encodeURIComponent(query))
    .then(response => response.text())
    .then(data => {
        resultsContainer.innerHTML = data;
    })
    .catch(error => {
        console.log(error);
    });

});

</script>

</body>
</html>