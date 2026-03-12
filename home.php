<?php require_once 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="ur">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پرنٹنگ پریس - ہوم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { direction: rtl; font-family: 'Urdu', Tahoma, sans-serif; }
        .hero { background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://via.placeholder.com/1920x600'); background-size: cover; color: white; padding: 100px 0; text-align: center; }
        .service-card { transition: transform 0.3s; border: none; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .service-card:hover { transform: translateY(-5px); }
        .service-icon { font-size: 3rem; color: #007bff; margin-bottom: 15px; }
        footer { background: #343a40; color: white; padding: 20px 0; margin-top: 50px; }
    </style>
</head>
<body>
    <!-- نیویگیشن بار -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-print"></i> پرنٹنگ پریس</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.php">ہوم</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">تعارف</a></li>
                    <li class="nav-item"><a class="nav-link" href="services.php">خدمات</a></li>
                    <li class="nav-item"><a class="nav-link" href="wedding_cards.php">شادی کارڈ</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">رابطہ</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="order.php"><i class="fas fa-shopping-cart"></i> آرڈر دیں</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ہیرو سیکشن -->
    <section class="hero">
        <div class="container">
            <h1>خوش آمدید پرنٹنگ پریس میں</h1>
            <p class="lead">معیاری پرنٹنگ، بروقت ڈلیوری، مناسب قیمتیں</p>
            <a href="order.php" class="btn btn-primary btn-lg">آرڈر دیں</a>
        </div>
    </section>

    <!-- خدمات کا تعارف -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-4">ہماری خدمات</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card service-card text-center p-3">
                        <div class="service-icon"><i class="fas fa-envelope"></i></div>
                        <h4>لیٹر پیڈ</h4>
                        <p>کمپنیوں اور دفاتر کے لیے معیاری لیٹر پیڈ</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card service-card text-center p-3">
                        <div class="service-icon"><i class="fas fa-id-card"></i></div>
                        <h4>وزٹنگ کارڈ</h4>
                        <p>پروفیشنل وزٹنگ کارڈ ڈیزائن اور پرنٹنگ</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card service-card text-center p-3">
                        <div class="service-icon"><i class="fas fa-image"></i></div>
                        <h4>پینا فلکس</h4>
                        <p>بڑے سائز کے بینرز اور پینا فلکس</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card service-card text-center p-3">
                        <div class="service-icon"><i class="fas fa-heart"></i></div>
                        <h4>شادی کارڈ</h4>
                        <p>خوبصورت اور منفرد شادی کارڈز</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card service-card text-center p-3">
                        <div class="service-icon"><i class="fas fa-stamp"></i></div>
                        <h4>اسٹامپ</h4>
                        <p>کمپنیوں اور دفاتر کے لیے اسٹامپ</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card service-card text-center p-3">
                        <div class="service-icon"><i class="fas fa-book"></i></div>
                        <h4>بروشر</h4>
                        <p>پروموشنل بروشرز اور پمفلٹ</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- تازہ ترین شادی کارڈز -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-4">تازہ ترین شادی کارڈ</h2>
            <div class="row">
                <?php
                $cards = $conn->query("SELECT * FROM wedding_cards ORDER BY id DESC LIMIT 4");
                while($card = $cards->fetch_assoc()):
                ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <img src="uploads/wedding_cards/<?= $card['image_path'] ?>" class="card-img-top" alt="کارڈ" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title">کارڈ نمبر: <?= $card['card_number'] ?></h5>
                            <p class="card-text">ریٹ: <?= number_format($card['rate'], 2) ?> روپے</p>
                            <a href="order.php?card_id=<?= $card['id'] ?>" class="btn btn-sm btn-primary">آرڈر کریں</a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <div class="text-center mt-3">
                <a href="wedding_cards.php" class="btn btn-outline-primary">مزید دیکھیں</a>
            </div>
        </div>
    </section>

    <!-- کال ٹو ایکشن -->
    <section class="py-5">
        <div class="container text-center">
            <h3>کیا آپ کو پرنٹنگ کی ضرورت ہے؟</h3>
            <p class="lead">آج ہی آرڈر دیں اور بہترین معیار حاصل کریں۔</p>
            <a href="contact.php" class="btn btn-success">ہم سے رابطہ کریں</a>
        </div>
    </section>

    <!-- فوٹر -->
    <footer class="text-center">
        <div class="container">
            <p>&copy; 2025 پرنٹنگ پریس - جملہ حقوق محفوظ ہیں۔</p>
            <p>
                <a href="#" class="text-white me-2"><i class="fab fa-facebook"></i></a>
                <a href="#" class="text-white me-2"><i class="fab fa-whatsapp"></i></a>
                <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>