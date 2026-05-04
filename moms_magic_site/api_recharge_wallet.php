<?php
session_start();
include 'config/db_connect.php';

if(isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $conn->query("UPDATE users SET wallet_balance = wallet_balance + 10000 WHERE user_id = '$user_id'");
}

if(isset($_SERVER['HTTP_REFERER'])) {
    header("Location: " . $_SERVER['HTTP_REFERER']);
} else {
    header("Location: profile.php");
}
exit;
?>