<?php
session_start();
include '../config/db_connect.php';

// Check if the logged-in user is an Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

if (isset($_GET['id'])) {
    $item_id = $conn->real_escape_string($_GET['id']);
    
    // Delete the image file from server if it exists locally
    $res = $conn->query("SELECT item_image FROM menu_items WHERE item_id = '$item_id'");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $img_path = trim($row['item_image']);
        if (!empty($img_path) && strpos($img_path, 'http') !== 0 && $img_path !== 'default.jpg') {
            $file_to_delete = '../uploads/' . $img_path;
            if (file_exists($file_to_delete)) {
                unlink($file_to_delete);
            }
        }
    }
    
    $sql = "DELETE FROM menu_items WHERE item_id = '$item_id'";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Item Deleted Successfully!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    header("Location: dashboard.php");
}
?>