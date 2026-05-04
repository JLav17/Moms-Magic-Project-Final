<?php
session_start();
include '../config/db_connect.php';

// Check if the logged-in user is an Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kitchen_id = $_POST['kitchen_id'];
    $name = $conn->real_escape_string($_POST['name']);
    $desc = $conn->real_escape_string($_POST['desc']);
    $price = $_POST['price'];
    $type = $_POST['type'];
    $img_url = $_POST['img_url']; 
    
    $final_image = "default.jpg"; // Default image fallback

    // IMAGE LOGIC: File Upload > URL > Default
    if (!empty($_FILES["image"]["name"])) {
        $target_dir = "../uploads/";
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $final_image = $image_name;
        }
    } elseif (!empty($img_url)) {
        $final_image = $conn->real_escape_string($img_url);
    }

    // Insert into menu_items linking directly to the chosen kitchen
    $sql_insert = "INSERT INTO menu_items (kitchen_id, item_name, description, price, type, item_image, is_available) 
                   VALUES ('$kitchen_id', '$name', '$desc', '$price', '$type', '$final_image', 1)";

    if ($conn->query($sql_insert) === TRUE) {
        echo "<script>alert('Item successfully added to the chosen restaurant! 🍔'); window.location.href='add_item.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin - Add Menu Item</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f4f4; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .form-box { background: white; padding: 40px; border-radius: 10px; width: 100%; max-width: 450px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        input, select, textarea { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; font-family: inherit; }
        button { width: 100%; background: #000; color: white; padding: 15px; border: none; font-weight: bold; font-size: 16px; cursor: pointer; border-radius: 5px; margin-top: 10px; transition: 0.3s; }
        button:hover { background: #fc8019; }
        .or-text { text-align: center; margin: 5px 0; color: #777; font-size: 14px; font-weight: bold; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
    </style>
</head>
<body>

    <div class="form-box">
        <h2>Admin: Add Menu Item 🛠️</h2>
        <form method="POST" enctype="multipart/form-data">
            
            <label><b>Select Restaurant:</b></label>
            <select name="kitchen_id" required>
                <option value="" disabled selected>-- Choose a Kitchen --</option>
                <?php
                $k_sql = "SELECT kitchen_id, kitchen_name, is_active FROM kitchens ORDER BY kitchen_name ASC";
                $k_res = $conn->query($k_sql);
                while($k = $k_res->fetch_assoc()) {
                    $status = $k['is_active'] == 1 ? " (Active)" : " (Pending)";
                    echo '<option value="'.$k['kitchen_id'].'">'.$k['kitchen_name'].$status.'</option>';
                }
                ?>
            </select>
            
            <input type="text" name="name" placeholder="Item Name (e.g. Aloo Paratha)" required>
            <textarea name="desc" placeholder="Description (e.g. Served with Dahi and Pickle)" rows="2"></textarea>
            <input type="number" name="price" placeholder="Price (₹)" required>
            <select name="type">
                <option value="veg">Veg 🟢</option>
                <option value="non-veg">Non-Veg 🔴</option>
            </select>
            <hr style="border:0; border-top:1px solid #eee; margin:15px 0;">
            <input type="text" name="img_url" placeholder="Paste Image URL here...">
            <div class="or-text">--- OR ---</div>
            <input type="file" name="image">
            <button type="submit">ADD TO SELECTED MENU</button>
        </form>
        <br>
        <a href="dashboard.php" style="text-decoration:none; color:#555; display:block; text-align:center;">&larr; Back to Admin Dashboard</a>
    </div>

</body>
</html>