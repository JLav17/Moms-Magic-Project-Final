<?php
session_start();
include '../config/db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header("Location: ../index.php"); exit; }

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Kitchen delete karne se pehle menu items delete karne padenge
    $conn->query("DELETE FROM menu_items WHERE kitchen_id = '$id'");
    $conn->query("DELETE FROM kitchens WHERE kitchen_id = '$id'");
}
header("Location: dashboard.php");
?>