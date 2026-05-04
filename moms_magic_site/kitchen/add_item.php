<?php
session_start();
include '../config/db_connect.php';

// Check Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'kitchen') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Kitchen ID nikalo
$sql = "SELECT kitchen_id FROM kitchens WHERE owner_id = '$user_id'";
$res = $conn->query($sql);
$kitchen = $res->fetch_assoc();
$kitchen_id = $kitchen['kitchen_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Inputs ko safe banao (Taaki 'Mom's Magic' likhne par error na aaye)
    $name = $conn->real_escape_string($_POST['name']);
    $desc = $conn->real_escape_string($_POST['desc']);
    $price = $_POST['price'];
    $type = $_POST['type'];
    $img_url = $_POST['img_url']; 
    
    $final_image = "default.jpg"; // Default agar kuch nahi dala

    // 2. IMAGE LOGIC: File Upload > URL > Default
    if (!empty($_FILES["image"]["name"])) {
        // Option A: File Upload
        $target_dir = "../uploads/";
        
        // File ka naam unique banao (taaki purani file replace na ho)
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $final_image = $image_name;
        }
    } elseif (!empty($img_url)) {
        // Option B: URL Paste
        $final_image = $conn->real_escape_string($img_url);
    }

    // 3. Database mein daalo
    $sql_insert = "INSERT INTO menu_items (kitchen_id, item_name, description, price, type, item_image, is_available) 
                   VALUES ('$kitchen_id', '$name', '$desc', '$price', '$type', '$final_image', 1)";

    if ($conn->query($sql_insert) === TRUE) {
        echo "<script>alert('Item Added Successfully! 🍔'); window.location.href='dashboard.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add New Item</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f7f6; margin: 0; padding: 0; }
        .main-header { background: #2c3e50; color: white; padding: 20px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.2); position: sticky; top: 0; z-index: 100; }
        .main-header h1 { margin: 0; font-size: 24px; }
        .main-header .header-actions { display: flex; align-items: center; gap: 20px; }
        .main-header .header-actions a { color: white; text-decoration: none; font-weight: 600; transition: opacity 0.3s; font-size: 14px; display: flex; align-items: center; gap: 8px; }
        .main-header .header-actions a:hover { opacity: 0.8; }
        
        .container { padding: 40px 5%; display: flex; justify-content: center; }
        .form-box { background: white; padding: 30px 40px; border-radius: 10px; width: 100%; max-width: 500px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .form-box h2 { margin-top: 0; color: #2c3e50; border-bottom: 1px solid #ecf0f1; padding-bottom: 15px; margin-bottom: 25px; }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; color: #34495e; margin-bottom: 8px; font-size: 14px; }
        input[type="text"], input[type="number"], select, textarea, input[type="file"] { width: 100%; padding: 12px 15px; border: 1px solid #bdc3c7; border-radius: 5px; font-family: 'Poppins', sans-serif; font-size: 14px; color: #2c3e50; box-sizing: border-box; outline: none; transition: border-color 0.3s; }
        input:focus, select:focus, textarea:focus { border-color: #fc8019; }
        
        button[type="submit"] { width: 100%; background: #fc8019; color: white; padding: 15px; border: none; font-weight: bold; cursor: pointer; border-radius: 5px; font-size: 16px; transition: background 0.3s; display: flex; justify-content: center; align-items: center; gap: 10px; }
        button[type="submit"]:hover { background: #e67e22; }
        
        .or-text { text-align: center; margin: 15px 0; color: #95a5a6; font-size: 14px; font-weight: 600; position: relative; }
        .or-text::before, .or-text::after { content: ''; position: absolute; top: 50%; width: 40%; height: 1px; background: #ecf0f1; }
        .or-text::before { left: 0; }
        .or-text::after { right: 0; }
    </style>
</head>
<body>

    <div class="main-header">
        <h1><i class="fas fa-plus-circle"></i> Add New Item</h1>
        <div class="header-actions">
            <a href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>
    </div>

    <div class="container">
        <div class="form-box">
            <h2><i class="fas fa-hamburger" style="color:#fc8019;"></i> Item Details</h2>
            <form method="POST" enctype="multipart/form-data">
                
                <div class="form-group"><label>Item Name:</label><input type="text" name="name" placeholder="e.g. Aloo Paratha" required></div>
                
                <div class="form-group"><label>Description:</label><textarea name="desc" placeholder="e.g. Served with Dahi and Pickle" rows="2"></textarea></div>
                
                <div class="form-group"><label>Price (₹):</label><input type="number" name="price" placeholder="e.g. 50" required></div>
                
                <div class="form-group"><label>Dietary Type:</label>
                <select name="type">
                    <option value="veg">Veg 🟢</option>
                    <option value="non-veg">Non-Veg 🔴</option>
                </select></div>
                
                <hr style="border:0; border-top:1px dashed #bdc3c7; margin:20px 0;">
                <div class="form-group"><label><i class="fas fa-camera"></i> Food Image:</label>
                <input type="text" name="img_url" placeholder="Paste Image URL here...">
                <div class="or-text">OR</div>
                <input type="file" name="image"></div>

                <button type="submit"><i class="fas fa-save"></i> ADD TO MENU</button>
            </form>
        </div>
    </div>

</body>
</html>