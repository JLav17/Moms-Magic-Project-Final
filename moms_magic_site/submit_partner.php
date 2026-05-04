<?php
session_start();
include 'config/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $owner_name = $conn->real_escape_string($_POST['owner_name']);
    $kitchen_name = $conn->real_escape_string($_POST['kitchen_name']);
    $city = $conn->real_escape_string($_POST['city']);
    $address = $conn->real_escape_string($_POST['address']);
    $fssai_number = $conn->real_escape_string($_POST['fssai_number']);
    $phone = trim($_POST['phone']);

    // Strict Phone Number Validation (Valid Indian Mobile Number starting with 6, 7, 8, or 9)
    if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) {
        echo "<script>alert('Invalid Phone Number! Please enter a valid 10-digit mobile number.'); window.location.href='index.php';</script>";
        exit;
    }
    $phone = $conn->real_escape_string($phone);

    // 1. Check if user exists by phone
    $user_sql = "SELECT user_id FROM users WHERE phone = '$phone'";
    $user_res = $conn->query($user_sql);
    
    if ($user_res->num_rows > 0) {
        $user_row = $user_res->fetch_assoc();
        $user_id = $user_row['user_id'];
    } else {
        $conn->query("INSERT INTO users (phone, role, full_name) VALUES ('$phone', 'user', '$owner_name')");
        $user_id = $conn->insert_id;
    }

    // 2. Insert Kitchen with is_active = 0 (Pending admin review - will not show on site yet)
    $sql = "INSERT INTO kitchens (owner_id, kitchen_name, city, address, fssai_number, is_active) VALUES ('$user_id', '$kitchen_name', '$city', '$address', '$fssai_number', 0)";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Thank you! Your restaurant details have been securely submitted. Our team will contact you soon.'); window.location.href='index.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>