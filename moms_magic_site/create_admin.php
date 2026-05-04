<?php
include 'config/db_connect.php';

$admin_phone = '9999999999';
$admin_name = 'Super Admin';

// Check if the user already exists
$check_sql = "SELECT * FROM users WHERE phone = '$admin_phone'";
$result = $conn->query($check_sql);

if ($result->num_rows > 0) {
    // User exists, just upgrade their role to admin
    $conn->query("UPDATE users SET role = 'admin' WHERE phone = '$admin_phone'");
    echo "<h2 style='color: green; text-align: center; margin-top: 50px;'>✅ Admin Account Updated!</h2>";
    echo "<p style='text-align: center;'>You can now log in using the phone number: <b>$admin_phone</b></p>";
} else {
    // User does not exist, create a new admin record
    $conn->query("INSERT INTO users (phone, role, full_name) VALUES ('$admin_phone', 'admin', '$admin_name')");
    echo "<h2 style='color: green; text-align: center; margin-top: 50px;'>🎉 Admin Account Successfully Created!</h2>";
    echo "<p style='text-align: center;'>You can now log in using the phone number: <b>$admin_phone</b></p>";
}

echo "<div style='text-align: center; margin-top: 20px;'><a href='index.php' style='padding: 10px 20px; background: #fc8019; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;'>Go to Homepage</a></div>";
?>