<?php
session_start();
include '../config/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'kitchen') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Pehle Kitchen ID nikalo
$sql = "SELECT kitchen_id FROM kitchens WHERE owner_id = '$user_id'";
$res = $conn->query($sql);
$row = $res->fetch_assoc();
$kitchen_id = $row['kitchen_id'];

// 1. Pehle Menu Items delete karo (Warna error aayega)
$conn->query("DELETE FROM menu_items WHERE kitchen_id = '$kitchen_id'");

// 2. Ab Kitchen delete karo
$sql_del = "DELETE FROM kitchens WHERE kitchen_id = '$kitchen_id'";

if ($conn->query($sql_del) === TRUE) {
    // Role wapis 'user' kar do (Optional)
    $conn->query("UPDATE users SET role='user' WHERE user_id='$user_id'");
    
    // Logout kara do ya Home bhej do
    echo "<script>alert('Sad to see you go! Your Kitchen has been deleted.'); window.location.href='../index.php';</script>";
} else {
    echo "Error: " . $conn->error;
}
?>