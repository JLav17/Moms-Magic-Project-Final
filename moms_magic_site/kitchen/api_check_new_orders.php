<?php
session_start();
include '../config/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'kitchen') {
    echo json_encode(['status' => 'error']);
    exit;
}

$user_id = $_SESSION['user_id'];
$sql_k = "SELECT kitchen_id FROM kitchens WHERE owner_id = '$user_id'";
$res_k = $conn->query($sql_k);

if ($res_k && $res_k->num_rows > 0) {
    $kitchen_id = $res_k->fetch_assoc()['kitchen_id'];
    
    $sql_ord = "SELECT MAX(order_id) as max_id FROM orders WHERE kitchen_id = '$kitchen_id'";
    $res_ord = $conn->query($sql_ord);
    $max_id = ($res_ord && $res_ord->num_rows > 0) ? $res_ord->fetch_assoc()['max_id'] : 0;
    
    echo json_encode(['status' => 'success', 'latest_order_id' => $max_id ? $max_id : 0]);
} else {
    echo json_encode(['status' => 'error']);
}
?>