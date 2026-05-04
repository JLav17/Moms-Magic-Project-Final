<?php
session_start();
include '../config/db_connect.php';

// Admin verification
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php"); exit;
}

// 1. Fetch Data for Editing
if (isset($_GET['id'])) {
    $item_id = $conn->real_escape_string($_GET['id']);
    $sql = "SELECT * FROM menu_items WHERE item_id = '$item_id'";
    $item = $conn->query($sql)->fetch_assoc();
} else { header("Location: dashboard.php"); exit; }

// 2. Handle Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $desc = $conn->real_escape_string($_POST['desc']);
    $price = $_POST['price'];
    $type = $_POST['type'];
    $status = $_POST['status'];
    $img_url = $_POST['img_url'];

    // IMAGE LOGIC
    if (!empty($_FILES["image"]["name"])) {
        $target_dir = "../uploads/";
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        
        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $sql_update = "UPDATE menu_items SET item_name='$name', description='$desc', price='$price', type='$type', is_available='$status', item_image='$image_name' WHERE item_id='$item_id'";
        }
    } elseif (!empty($img_url)) {
        $safe_url = $conn->real_escape_string($img_url);
        $sql_update = "UPDATE menu_items SET item_name='$name', description='$desc', price='$price', type='$type', is_available='$status', item_image='$safe_url' WHERE item_id='$item_id'";
    } else {
        $sql_update = "UPDATE menu_items SET item_name='$name', description='$desc', price='$price', type='$type', is_available='$status' WHERE item_id='$item_id'";
    }

    if ($conn->query($sql_update) === TRUE) {
        echo "<script>alert('Item Updated Successfully! ✅'); window.location.href='dashboard.php';</script>";
    } else { echo "Error: " . $conn->error; }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin - Edit Item</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f4f4; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px;}
        .form-box { background: white; padding: 40px; border-radius: 10px; width: 100%; max-width: 450px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        input, select, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; font-family: inherit; }
        button { width: 100%; background: #3498db; color: white; padding: 12px; border: none; font-weight: bold; cursor: pointer; border-radius: 5px; transition: 0.3s;}
        button:hover { background: #2980b9; }
        .current-img { width: 100px; height: 80px; object-fit: cover; border-radius: 5px; margin-top: 5px; }
        .or-text { text-align: center; font-size: 12px; color: #777; margin: 5px 0; }
    </style>
</head>
<body>

    <div class="form-box">
        <h2 style="text-align:center;">Admin: Edit Item ✏️</h2>
        <form method="POST" enctype="multipart/form-data">
            
            <label>Item Name:</label>
            <input type="text" name="name" value="<?php echo $item['item_name']; ?>" required>
            
            <label>Description:</label>
            <textarea name="desc" rows="2"><?php echo $item['description']; ?></textarea>
            
            <label>Price (₹):</label>
            <input type="number" name="price" value="<?php echo $item['price']; ?>" required>
            
            <label>Type:</label>
            <select name="type">
                <option value="veg" <?php if($item['type']=='veg') echo 'selected'; ?>>Veg 🟢</option>
                <option value="non-veg" <?php if($item['type']=='non-veg') echo 'selected'; ?>>Non-Veg 🔴</option>
            </select>

            <label>Status:</label>
            <select name="status">
                <option value="1" <?php if($item['is_available']==1) echo 'selected'; ?>>Available</option>
                <option value="0" <?php if($item['is_available']==0) echo 'selected'; ?>>Sold Out</option>
            </select>
            
            <hr style="border:0; border-top:1px solid #eee; margin:15px 0;">
            
            <button type="submit">UPDATE ITEM</button>
        </form>
        <br>
        <a href="dashboard.php" style="text-decoration:none; color:#555; display:block; text-align:center;">&larr; Back to Dashboard</a>
    </div>

</body>
</html>