<?php require_once 'includes/config.php'; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $address = sanitize($_POST['address']);

    // Check if email already exists
    $check = $conn->query("SELECT id FROM customers WHERE email = '$email'");
    if ($check->num_rows > 0) {
        $error = "Email already registered.";
    } else {
        $conn->query("INSERT INTO customers (name, phone, email, password, address, customer_type, is_registered) 
                      VALUES ('$name', '$phone', '$email', '$password', '$address', 'individual', 1)");
        $customer_id = $conn->insert_id;
        $_SESSION['customer_id'] = $customer_id;
        $_SESSION['customer_name'] = $name;
        header("Location: dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Printing Press</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f4f4; font-family: Arial, sans-serif; }
        .register-container { max-width: 500px; margin: 80px auto; }
    </style>
</head>
<body>
    <div class="container register-container">
        <div class="card shadow">
            <div class="card-header bg-primary text-white text-center">
                <h4>Customer Registration</h4>
            </div>
            <div class="card-body">
                <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                <form method="post">
                    <div class="mb-3">
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Phone Number</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Address</label>
                        <textarea name="address" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>
                <p class="mt-3 text-center">Already have an account? <a href="login.php">Login</a></p>
            </div>
        </div>
    </div>
</body>
</html>