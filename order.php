<?php
require_once 'includes/config.php';


// Check if customer is logged in
$logged_in = isset($_SESSION['customer_id']);
if ($logged_in) {
    $customer = $conn->query("SELECT * FROM customers WHERE id = " . intval($_SESSION['customer_id']))->fetch_assoc();
}

// Process order submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $advance = floatval($_POST['advance']);
    $items = $_POST['items'];

    // Determine customer ID
    if ($logged_in) {
        $customer_id = $_SESSION['customer_id'];
    } else {
        // Check if customer exists by phone
        $check = $conn->query("SELECT id FROM customers WHERE phone = '$phone'");
        if ($check->num_rows > 0) {
            $cust = $check->fetch_assoc();
            $customer_id = $cust['id'];
        } else {
            $conn->query("INSERT INTO customers (name, phone, address, customer_type) VALUES ('$name', '$phone', '$address', 'individual')");
            $customer_id = $conn->insert_id;
        }
    }

    $order_date = date('Y-m-d');
    $total_amount = 0;
    foreach ($items as $item) {
        $total_amount += $item['quantity'] * $item['price'];
    }

    $conn->query("INSERT INTO orders (customer_id, order_date, total_amount, advance, notes) 
                  VALUES ($customer_id, '$order_date', $total_amount, $advance, 'Online Order')");
    $order_id = $conn->insert_id;

    foreach ($items as $item) {
        $product_type = sanitize($item['product_type']);
        $paper_size_id = !empty($item['paper_size_id']) ? intval($item['paper_size_id']) : 'NULL';
        $quantity = intval($item['quantity']);
        $price = floatval($item['price']);
        $total = $quantity * $price;

        $conn->query("INSERT INTO order_items (order_id, product_type, paper_size_id, quantity, price_per_unit, total_price) 
                      VALUES ($order_id, '$product_type', $paper_size_id, $quantity, $price, $total)");
    }

    echo "<div class='alert alert-success'>Your order has been received. Order Number: $order_id</div>";
}

// Pre-fill card price if selected
$selected_card_id = isset($_GET['card_id']) ? intval($_GET['card_id']) : 0;
$card_price = 0;
if ($selected_card_id) {
    $card = $conn->query("SELECT rate FROM wedding_cards WHERE id = $selected_card_id")->fetch_assoc();
    $card_price = $card['rate'] ?? 0;
}

$paper_sizes = $conn->query("SELECT * FROM paper_sizes ORDER BY size_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Printing Press - Place Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f8f9fa; }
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
                    <li class="nav-item"><a class="nav-link" href="wedding_cards.php">Wedding Cards</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>
                <ul class="navbar-nav">
                    <?php if ($logged_in): ?>
                        <li class="nav-item"><a class="nav-link" href="dashboard.php">My Account</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link active" href="order.php"><i class="fas fa-shopping-cart"></i> Order Now</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1 class="mb-4">Place a New Order</h1>

        <form method="post" id="orderForm">
            <h4>Customer Information</h4>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" value="<?= $logged_in ? htmlspecialchars($customer['name']) : '' ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Phone Number</label>
                    <input type="text" name="phone" class="form-control" value="<?= $logged_in ? htmlspecialchars($customer['phone']) : '' ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Address</label>
                    <input type="text" name="address" class="form-control" value="<?= $logged_in ? htmlspecialchars($customer['address']) : '' ?>">
                </div>
            </div>

            <h4>Order Details</h4>
            <div id="items">
                <div class="row item-row mb-2">
                    <div class="col-md-3">
                        <select name="items[0][product_type]" class="form-control" required>
                            <option value="letter_pad">Letter Pad</option>
                            <option value="brochure">Brochure</option>
                            <option value="visiting_card">Visiting Card</option>
                            <option value="panaflex">Panaflex</option>
                            <option value="wedding_card" <?= $selected_card_id ? 'selected' : '' ?>>Wedding Card</option>
                            <option value="stamp">Stamp</option>
                            <option value="bilty">Bilty</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="items[0][paper_size_id]" class="form-control">
                            <option value="">Paper Size (Optional)</option>
                            <?php
                            $paper_sizes->data_seek(0);
                            while ($ps = $paper_sizes->fetch_assoc()):
                            ?>
                                <option value="<?= $ps['id'] ?>"><?= $ps['size_name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="items[0][quantity]" class="form-control" placeholder="Quantity" value="1" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="items[0][price]" class="form-control" placeholder="Price per unit" value="<?= $card_price ?>" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-success add-item">+</button>
                        <button type="button" class="btn btn-danger remove-item">-</button>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Advance Payment (Optional)</label>
                    <input type="number" step="0.01" name="advance" class="form-control" value="0">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Submit Order</button>
        </form>
    </div>

    <!-- Footer -->
    <footer class="text-center mt-5">
        <div class="container">
            <p>&copy; 2025 Printing Press - All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            var itemIndex = 1;
            $('.add-item').click(function() {
                var newRow = $('.item-row:first').clone();
                newRow.find('select, input').each(function() {
                    var name = $(this).attr('name');
                    if (name) {
                        name = name.replace(/\[\d+\]/, '[' + itemIndex + ']');
                        $(this).attr('name', name);
                    }
                    $(this).val('');
                });
                $('#items').append(newRow);
                itemIndex++;
            });

            $(document).on('click', '.remove-item', function() {
                if ($('.item-row').length > 1) {
                    $(this).closest('.item-row').remove();
                }
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>