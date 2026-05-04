<?php
session_start();
include '../config/db_connect.php';

// Check if Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

if (isset($_GET['id'])) {
    $order_id = $conn->real_escape_string($_GET['id']);
    
    // Check order details to prevent double refund
    $order_res = $conn->query("SELECT user_id, total_amount, status FROM orders WHERE order_id = '$order_id'");
    
    if($order_res && $order_res->num_rows > 0) {
        $order_data = $order_res->fetch_assoc();
        
        if($order_data['status'] != 'cancelled' && $order_data['status'] != 'delivered') {
            $u_id = $order_data['user_id'];
            $refund_amt = $order_data['total_amount'];
            
            // Cancel the order
            $conn->query("UPDATE orders SET status = 'cancelled' WHERE order_id = '$order_id'");
            
            // Refund amount to user's wallet
            $conn->query("UPDATE users SET wallet_balance = wallet_balance + $refund_amt WHERE user_id = '$u_id'");
            
            echo "<script>alert('Order #$order_id cancelled successfully. ₹$refund_amt refunded to user\\'s wallet.'); window.location.href='manage_orders.php';</script>";
        } else {
            echo "<script>alert('Order is already cancelled or delivered.'); window.location.href='manage_orders.php';</script>";
        }
    } else {
        header("Location: manage_orders.php");
    }
} else {
    header("Location: manage_orders.php");
}
?>