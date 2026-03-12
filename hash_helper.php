<?php
require_once 'includes/functions.php';
$new_password = 'your_desired_password'; // Change this
$hash = hashPassword($new_password);
echo "Hash for '$new_password' is: " . $hash;
?>