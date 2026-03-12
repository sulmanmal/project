<?php require_once 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Printing Press - Quality Printing Services</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', Arial, sans-serif; overflow-x: hidden; }
        .hero {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1562577309-2592ab84b1bc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            height: 100vh;
            color: white;
            display: flex;
            align-items: center;
            text-align: center;
        }
        .hero h1 { font-size: 4rem; font-weight: 700; text-shadow: 2px 2px 4px rgba(0,0,0,0.5); }
        .hero p { font-size: 1.5rem; margin-bottom: 2rem; }
        .service-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            text-decoration: none;
            color: inherit;
        }
        .service-card img { height: 200px; object-fit: cover; }
        .service-icon { font-size: 3rem; color: #007bff; margin: 20px 0; }
        .footer { background: #1a1a1a; color: #fff; padding: 40px 0; }
        .footer a { color: #fff; text-decoration: none; transition: color 0.3s; }
        .footer a:hover { color: #007bff; }
        .btn-custom {
            background: #007bff;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-custom:hover {
            background: #0056b3;
            transform: scale(1.05);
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
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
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
    <section class="hero">
        <div class="container">
            <h1 data-aos="fade-up">Premium Printing Solutions</h1>
            <p data-aos="fade-up" data-aos-delay="100">Quality prints delivered on time, every time.</p>
            <a href="order.php" class="btn btn-custom btn-lg" data-aos="fade-up" data-aos-delay="200">Place Your Order</a>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5" data-aos="fade-up">Our Services</h2>
            <div class="row g-4">
                <!-- Service 1: Letter Pads (links to services.php#letter-pads) -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                  <a href="services.php#letter-pads" class="service-card">
                        <img src="https://images.unsplash.com/photo-1586075010923-2dd4570fb338?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" class="card-img-top" alt="Letter Pads">
                        <div class="card-body text-center">
                            <div class="service-icon"><i class="fas fa-envelope"></i></div>
                            <h4>Letter Pads</h4>
                            <p>High-quality letter pads for professional correspondence.</p>
                        </div>
                    </a>
                </div>
                <!-- Service 2: Visiting Cards -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <a href="services.php#visiting-cards" class="service-card">
                        <img src="https://images.unsplash.com/photo-1589994965851-a8f479c573a9?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Visiting Cards" width="390">
                        <div class="card-body text-center">
                          <div class="service-icon"><i class="fas fa-id-card"></i></div>
                            <h4>Visiting Cards</h4>
                            <p>Custom designed visiting cards to make a lasting impression.</p>
                        </div>
                    </a>
              </div>
                <!-- Service 3: Panaflex -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                  <a href="services.php#panaflex" class="service-card">
                        <img src="https://images.pexels.com/photos/373076/pexels-photo-373076.jpeg?auto=compress&cs=tinysrgb&w=500" alt="Panaflex" width="378">
                        <div class="card-body text-center">
                          <div class="service-icon"><i class="fas fa-image"></i></div>
                            <h4>Panaflex</h4>
                            <p>Large format banners for events and advertisements.</p>
                        </div>
                    </a>
              </div>
                <!-- Service 4: Wedding Cards -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                  <a href="services.php#wedding-cards" class="service-card">
                        <img src="https://images.unsplash.com/photo-1513279922550-250c2129b13a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Wedding Cards" width="379">
                        <div class="card-body text-center">
                          <div class="service-icon"><i class="fas fa-heart"></i></div>
                            <h4>Wedding Cards</h4>
                            <p>Elegant and unique wedding invitations.</p>
                        </div>
                    </a>
              </div>
                <!-- Service 5: Stamps -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                  <a href="services.php#stamps" class="service-card">
                        <img src="https://images.pexels.com/photos/6598766/pexels-photo-6598766.jpeg?auto=compress&cs=tinysrgb&w=500" alt="Stamps" width="381">
                        <div class="card-body text-center">
                          <div class="service-icon"><i class="fas fa-stamp"></i></div>
                            <h4>Stamps</h4>
                            <p>Custom rubber stamps for offices and businesses.</p>
							
                  </div>
                    </a>
              </div>
                <!-- Service 6: Brochures -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="600">
                  <a href="services.php#brochures" class="service-card">
                        <img src="https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Brochures" width="381">
                        <div class="card-body text-center">
                          <div class="service-icon"><i class="fas fa-book"></i></div>
                            <h4>Brochures</h4>
                            <p>Eye-catching brochures and promotional material.</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest Wedding Cards -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-5" data-aos="fade-up">Latest Wedding Cards</h2>
            <div class="row">
                <?php
                $cards = $conn->query("SELECT * FROM wedding_cards ORDER BY id DESC LIMIT 4");
                if ($cards->num_rows > 0):
                    while($card = $cards->fetch_assoc()):
                ?>
                <div class="col-md-3 mb-4" data-aos="zoom-in">
                    <div class="card h-100 shadow">
                        <img src="uploads/wedding_cards/<?= $card['image_path'] ?>" class="card-img-top" alt="Wedding Card" style="height: 250px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title"><?= $card['card_number'] ?></h5>
                            <p class="card-text">Price: <?= number_format($card['rate'], 2) ?> PKR</p>
                            <a href="order.php?card_id=<?= $card['id'] ?>" class="btn btn-sm btn-outline-primary">Order Now</a>
                        </div>
                    </div>
                </div>
                <?php 
                    endwhile;
                else:
                ?>
                <p class="text-center">No wedding cards available.</p>
                <?php endif; ?>
            </div>
            <div class="text-center mt-3">
                <a href="wedding_cards.php" class="btn btn-outline-primary">View All</a>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5" style="background: #007bff; color: white;">
        <div class="container text-center">
            <h2 data-aos="fade-up">Ready to print your next project?</h2>
            <p class="lead" data-aos="fade-up" data-aos-delay="100">Get a free quote today!</p>
            <a href="contact.php" class="btn btn-light btn-lg" data-aos="fade-up" data-aos-delay="200">Contact Us</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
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
    <script>
        AOS.init({ duration: 1000, once: true });
    </script>
</body>
</html>