<?php
session_start();
include '../config/db_connect.php';

// Check if the logged-in user is an Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $owner_id = $_SESSION['user_id']; // Assign to Admin to satisfy database constraints without a real partner
    $name = $conn->real_escape_string($_POST['name']);
    $desc = $conn->real_escape_string($_POST['desc']);
    $address = $conn->real_escape_string($_POST['address']);
    $city = $conn->real_escape_string($_POST['city']);
    $img_url = $_POST['img_url']; 
    
    $final_image = ""; // Empty string will use your default placeholder on the frontend

    // IMAGE LOGIC: File Upload > URL > Default
    if (!empty($_FILES["image"]["name"])) {
        $target_dir = "../uploads/";
        $image_name = time() . "_kitchen_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $final_image = $image_name;
        }
    } elseif (!empty($img_url)) {
        $final_image = $conn->real_escape_string($img_url);
    }

    // Insert into kitchens directly as active (Live)
    $sql_insert = "INSERT INTO kitchens (owner_id, kitchen_name, city, address, description, image, is_active) 
                   VALUES ('$owner_id', '$name', '$city', '$address', '$desc', '$final_image', 1)";

    if ($conn->query($sql_insert) === TRUE) {
        echo "<script>alert('Demo Kitchen successfully added and is now LIVE! 🏪'); window.location.href='dashboard.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin - Add Demo Kitchen</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f4f4; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .form-box { background: white; padding: 40px; border-radius: 10px; width: 100%; max-width: 500px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; font-family: inherit; box-sizing: border-box; }
        button { width: 100%; background: #2ecc71; color: white; padding: 15px; border: none; font-weight: bold; font-size: 16px; cursor: pointer; border-radius: 5px; margin-top: 15px; transition: 0.3s; }
        button:hover { background: #27ae60; }
        .or-text { text-align: center; margin: 5px 0; color: #777; font-size: 14px; font-weight: bold; }
        h2 { text-align: center; color: #333; margin-bottom: 5px; }
        p.subtitle { text-align: center; color: #777; font-size: 13px; margin-top: 0; margin-bottom: 20px; }
        label { font-size: 13px; font-weight: 600; color: #555; }
    </style>
</head>
<body>

    <div class="form-box">
        <h2>Admin: Add Demo Kitchen 🏪</h2>
        <p class="subtitle">Instantly create a showcase restaurant</p>
        <form method="POST" enctype="multipart/form-data">
            
            <label>Restaurant Name:</label>
            <input type="text" name="name" placeholder="e.g. Mama's Kitchen" required>
            
            <label>City:</label>
            <input type="text" name="city" placeholder="e.g. Mumbai" required>
            
            <label>Address / Area:</label>
            <input type="text" name="address" placeholder="e.g. Andheri West" required>
            
            <label>Description (Cuisines/About):</label>
            <textarea name="desc" placeholder="e.g. Authentic North Indian Food" rows="2"></textarea>
            
            <hr style="border:0; border-top:1px solid #eee; margin:15px 0;">
            <label>Display Photo (Optional):</label>
            <input type="text" name="img_url" placeholder="Paste Image URL here...">
            <div class="or-text">--- OR ---</div>
            <input type="file" name="image" accept="image/*">
            <button type="submit">CREATE DEMO KITCHEN</button>
        </form>
        <br>
        <a href="dashboard.php" style="text-decoration:none; color:#555; display:block; text-align:center; font-weight: 600;">&larr; Back to Admin Dashboard</a>
    </div>

</body>
</html>