<?php require_once 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - Printing Press</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
            margin-bottom: 40px;
        }
        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .hero p {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        .filter-bar {
            background: white;
            padding: 20px;
            border-radius: 50px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .category-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }
        .category-pill {
            background: #f1f1f1;
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
        }
        .category-pill.active, .category-pill:hover {
            background: #667eea;
            color: white;
        }
        .search-box {
            border-radius: 50px;
            border: 1px solid #e0e0e0;
            padding: 8px 20px;
            width: 100%;
            max-width: 300px;
            margin: 0 auto;
            display: block;
        }
        .service-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
            cursor: pointer;
            border: none;
        }
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .service-card img {
            width: 100%;
            height: 240px;
            object-fit: cover;
        }
        .service-content {
            padding: 20px;
        }
        .service-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }
        .service-category {
            font-size: 0.85rem;
            color: #667eea;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        .service-description {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 15px;
        }
        .service-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: #333;
        }
        .btn-details {
            background: #667eea;
            color: white;
            border-radius: 50px;
            padding: 8px 20px;
            font-size: 0.9rem;
            border: none;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-details:hover {
            background: #5a67d8;
            color: white;
        }
        footer {
            background: #1a1a1a;
            color: white;
            padding: 40px 0;
            margin-top: 60px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-print"></i> Printing Press</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link active" href="services.php">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="wedding_cards.php">Wedding Cards</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <?php if(isset($_SESSION['customer_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="dashboard.php">My Account</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" style="margin-top: 56px;">
        <div class="container">
            <h1 data-aos="fade-up">Our Products & Services</h1>
            <p data-aos="fade-up" data-aos-delay="100">High-quality printing solutions tailored to your needs</p>
        </div>
    </section>

    <!-- Filter & Search Bar -->
    <div class="container">
        <div class="filter-bar d-flex flex-wrap justify-content-between align-items-center">
            <div class="category-pills mb-2 mb-md-0">
                <button class="category-pill active" data-filter="all">All</button>
                <button class="category-pill" data-filter="letter-pads">Letter Pads</button>
                <button class="category-pill" data-filter="visiting-cards">Visiting Cards</button>
                <button class="category-pill" data-filter="panaflex">Panaflex</button>
                <button class="category-pill" data-filter="wedding-cards">Wedding Cards</button>
                <button class="category-pill" data-filter="stamps">Stamps</button>
                <button class="category-pill" data-filter="brochures">Brochures</button>
            </div>
            <input type="text" class="search-box" id="searchInput" placeholder="Search services...">
        </div>
    </div>

    <!-- Services Grid -->
    <div class="container">
        <div class="row g-4" id="servicesGrid">
            <?php
            // Fetch all services from database
            $services = $conn->query("SELECT * FROM services ORDER BY id");
            if ($services->num_rows > 0):
                while($service = $services->fetch_assoc()):
            ?>
            <div class="col-md-6 col-lg-4 service-item" data-category="<?= htmlspecialchars($service['category']) ?>" data-title="<?= strtolower(htmlspecialchars($service['title'])) ?>" data-aos="fade-up">
                <div class="service-card">
                    <img src="<?= htmlspecialchars($service['image_url']) ?>" alt="<?= htmlspecialchars($service['title']) ?>">
                    <div class="service-content">
                        <div class="service-category"><?= ucfirst(str_replace('-', ' ', htmlspecialchars($service['category']))) ?></div>
                        <h3 class="service-title"><?= htmlspecialchars($service['title']) ?></h3>
                        <p class="service-description"><?= htmlspecialchars($service['description']) ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="service-price">PKR <?= number_format($service['price']) ?></span>
                            <a href="order.php?service=<?= urlencode($service['title']) ?>" class="btn-details">Order Now</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                endwhile;
            else:
                echo "<p class='text-center'>No services found.</p>";
            endif;
            ?>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-print"></i> Printing Press</h5>
                    <p>Your trusted partner for all printing needs.</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="about.php">About</a></li>
                        <li><a href="services.php">Services</a></li>
                        <li><a href="wedding_cards.php">Wedding Cards</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Follow Us</h5>
                    <a href="#" class="me-2"><i class="fab fa-facebook fa-2x"></i></a>
                    <a href="#" class="me-2"><i class="fab fa-whatsapp fa-2x"></i></a>
                    <a href="#" class="me-2"><i class="fab fa-instagram fa-2x"></i></a>
                </div>
            </div>
            <hr class="bg-light">
            <p class="text-center mb-0">&copy; 2025 Printing Press. All rights reserved.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });

        // Filter functionality
        $('.category-pill').click(function() {
            $('.category-pill').removeClass('active');
            $(this).addClass('active');
            var filter = $(this).data('filter');
            if (filter === 'all') {
                $('.service-item').show();
            } else {
                $('.service-item').hide();
                $('.service-item[data-category="' + filter + '"]').show();
            }
        });

        // Search functionality
        $('#searchInput').on('keyup', function() {
            var search = $(this).val().toLowerCase();
            $('.service-item').each(function() {
                var title = $(this).data('title');
                if (title.includes(search)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
            // Show all if search is empty and reset filter active
            if (search === '') {
                $('.category-pill.active').click(); // re-apply filter
            }
        });
    </script>
</body>
</html>