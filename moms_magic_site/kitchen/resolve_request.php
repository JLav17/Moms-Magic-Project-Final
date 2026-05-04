<?php
session_start();
include '../config/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'kitchen') {
    header("Location: ../index.php"); exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $req_id = intval($_POST['req_id']);
    $conn->query("UPDATE custom_requests SET status = 'resolved' WHERE id = '$req_id'");
    
    echo "<script>alert('Request Marked as Resolved!\\n\\nTip: If you agreed to cook this, don\'t forget to click \'+ Add New Item\' to quickly add their custom dish to your menu so they can order it!'); window.location.href='dashboard.php';</script>";
    exit;
}
header("Location: dashboard.php");
?>