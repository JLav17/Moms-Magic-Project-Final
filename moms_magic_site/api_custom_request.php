<?php
session_start();
include 'config/db_connect.php';

if(!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please Sign In to request custom food!'); window.location.href='index.php';</script>";
    exit;
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $kitchen_id = intval($_POST['kitchen_id']);
    $request_text = $conn->real_escape_string($_POST['request_text']);

    $sql = "INSERT INTO custom_requests (user_id, kitchen_id, request_text) VALUES ('$user_id', '$kitchen_id', '$request_text')";
    if($conn->query($sql)) {
        echo "<script>alert('Awesome! Your request has been sent to the Kitchen.\\n\\nThey will review it and add your custom item to their menu shortly. Please check the menu again in a few minutes!'); window.location.href='restaurant.php?id=$kitchen_id';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>