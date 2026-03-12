<?php require_once 'includes/config.php';
session_start();
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}
$customer_id = $_SESSION['customer_id'];
$customer = $conn->query("SELECT * FROM customers WHERE id = $customer_id")->fetch_assoc();
$orders = $conn->query("SELECT * FROM orders WHERE customer_id = $customer_id ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Account - Printing Press</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Printing Press</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-5">
        <h1>Welcome, <?= $customer['name'] ?></h1>
        <h3>Your Orders</h3>
        <?php if ($orders->num_rows == 0): ?>
            <p>You have no orders yet. <a href="order.php">Place an order</a></p>
        <?php else: ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Advance</th>
                        <th>Due</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($o = $orders->fetch_assoc()): ?>
                    <tr>
                        <td><?= $o['id'] ?></td>
                        <td><?= $o['order_date'] ?></td>
                        <td><?= number_format($o['total_amount'], 2) ?></td>
                        <td><?= number_format($o['advance'], 2) ?></td>
                        <td><?= number_format($o['due_amount'], 2) ?></td>
                        <td><?= ucfirst($o['status']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>