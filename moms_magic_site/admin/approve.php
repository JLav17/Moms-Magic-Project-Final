<?php
session_start();
include '../config/db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header("Location: ../index.php"); exit; }

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $conn->query("UPDATE kitchens SET is_active = 1 WHERE kitchen_id = '$id'");
    
    // Make the owner a 'kitchen' role so they can log in and manage orders
    $res = $conn->query("SELECT owner_id FROM kitchens WHERE kitchen_id = '$id'");
    if ($res && $res->num_rows > 0) {
        $owner_id = $res->fetch_assoc()['owner_id'];
        $conn->query("UPDATE users SET role = 'kitchen' WHERE user_id = '$owner_id'");
    }
}
header("Location: dashboard.php");
?>