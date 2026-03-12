<?php require_once 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Printing Press - Wedding Cards</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; }
        .card-img-top { height: 250px; object-fit: cover; }
        footer { background: #343a40; color: white; padding: 20px 0; margin-top: 50px; }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-print"></i> Printing Press</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
                    <li class="nav-item"><a class="nav-link active" href="wedding_cards.php">Wedding Cards</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="order.php"><i class="fas fa-shopping-cart"></i> Order Now</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="bg-primary text-white text-center py-5">
        <h1>Wedding Card Collection</h1>
        <p class="lead">Choose beautiful cards for your wedding.</p>
    </div>

    <!-- Cards -->
    <div class="container mt-5">
        <div class="row">
            <?php
            $cards = $conn->query("SELECT * FROM wedding_cards ORDER BY id DESC");
            if ($cards->num_rows == 0) {
                echo "<p class='text-center'>No cards available.</p>";
            }
            while($card = $cards->fetch_assoc()):
            ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="uploads/wedding_cards/<?= $card['image_path'] ?>" class="card-img-top" alt="Wedding Card">
                    <div class="card-body">
                        <h5 class="card-title">Card Number: <?= $card['card_number'] ?></h5>
                        <p class="card-text">Rate: <?= number_format($card['rate'], 2) ?> Rs.</p>
                        <a href="order.php?card_id=<?= $card['id'] ?>" class="btn btn-primary w-100">Order Now</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center mt-5">
        <div class="container">
            <p>&copy; 2025 Printing Press - All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>