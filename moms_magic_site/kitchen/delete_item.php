<?php
session_start();
include '../config/db_connect.php';

// Check Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'kitchen') {
    header("Location: ../index.php");
    exit;
}

if (isset($_GET['id'])) {
    $item_id = $_GET['id'];

    // Delete query chalao
    $sql = "DELETE FROM menu_items WHERE item_id = '$item_id'";

    if ($conn->query($sql) === TRUE) {
        // Success: Wapis dashboard bhejo
        echo "<script>alert('Item Deleted Successfully!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    header("Location: dashboard.php");
}
?>