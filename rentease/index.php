<?php

include "navbar.php";
$_SESSION['apart_cnt'] = 0;
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent Ease - Home</title>
    <!-- css file link -->
    <link rel="stylesheet" href="index.css">
    <!-- Bootstrap link -->
    <link rel="stylesheet"href="css/bootstrap.min.css"></link>
    <scrip scr="js/bootstrap.bundle.min.js"></scrip>
    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    
    <!-- Banner Image -->
    <div class="banner-image w-100 vh-100 d-flex justify-content-center align-items-center">
        <div class="content text-center">
            <h1 class="text-white pb-5">FIND YOUR PERFECT PLACE</h1>
            <div class="input-group">
                <form method="GET" action="ManageRental.php?id=1" class="d-flex w-100 align-items-center">
                    <input type="search" name="search" class="form-control rounded" placeholder="Type your desired area" aria-label="Search" aria-describedby="search-addon" style="flex: 1;" />
                    <button type="submit" class="btn btn-primary ms-2">Search</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="container my-5 d-grid gap-5">
        <div class="p-5">
            <header>
                <h1 class="text-center">Explore Rental Houses in Sylhet</h1>
            </header>
        </div>

        <!-- Include Apartment List -->
        <?php include "allApartment.php"; ?>

        <div class="col-12 text-center">
            <a class="btn btn-primary py-3 px-5" href="ManageRental.php?id=1">Browse More Property</a>
        </div>
    </div>

    <!-- Footer -->
    <?php include "footer.html"; ?>

</body>
</html>
