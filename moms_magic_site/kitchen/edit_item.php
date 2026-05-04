<?php
session_start();
include '../config/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'kitchen') {
    header("Location: ../index.php"); exit;
}

// 1. Fetch Data for Editing
if (isset($_GET['id'])) {
    $item_id = $conn->real_escape_string($_GET['id']); // Security Fix
    $sql = "SELECT * FROM menu_items WHERE item_id = '$item_id'";
    $item = $conn->query($sql)->fetch_assoc();
} else { header("Location: dashboard.php"); }

// 2. Handle Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Inputs ko safe banao
    $name = $conn->real_escape_string($_POST['name']);
    $desc = $conn->real_escape_string($_POST['desc']);
    $price = $_POST['price'];
    $type = $_POST['type'];
    $status = $_POST['status'];
    $img_url = $_POST['img_url'];

    // IMAGE LOGIC
    if (!empty($_FILES["image"]["name"])) {
        // A. New File Uploaded
        $target_dir = "../uploads/";
        // Unique Name (Time + Filename)
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        
        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $sql_update = "UPDATE menu_items SET item_name='$name', description='$desc', price='$price', type='$type', is_available='$status', item_image='$image_name' WHERE item_id='$item_id'";
        }
    
    } elseif (!empty($img_url)) {
        // B. New URL Pasted
        $safe_url = $conn->real_escape_string($img_url);
        $sql_update = "UPDATE menu_items SET item_name='$name', description='$desc', price='$price', type='$type', is_available='$status', item_image='$safe_url' WHERE item_id='$item_id'";
    
    } else {
        // C. No Change in Image (Sirf text update karo)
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
    <title>Edit Item</title>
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
        input:focus, select:focus, textarea:focus { border-color: #3498db; }
        
        button[type="submit"] { width: 100%; background: #3498db; color: white; padding: 15px; border: none; font-weight: bold; cursor: pointer; border-radius: 5px; font-size: 16px; transition: background 0.3s; display: flex; justify-content: center; align-items: center; gap: 10px; }
        button:hover { background: #2980b9; }
        
        .current-img { width: 100px; height: 80px; object-fit: cover; border-radius: 5px; margin-top: 10px; border: 1px solid #ecf0f1; }
        .or-text { text-align: center; margin: 15px 0; color: #95a5a6; font-size: 14px; font-weight: 600; position: relative; }
        .or-text::before, .or-text::after { content: ''; position: absolute; top: 50%; width: 40%; height: 1px; background: #ecf0f1; }
        .or-text::before { left: 0; }
        .or-text::after { right: 0; }
    </style>
</head>
<body>

    <div class="main-header">
        <h1><i class="fas fa-edit"></i> Edit Item</h1>
        <div class="header-actions">
            <a href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>
    </div>

    <div class="container">
        <div class="form-box">
            <h2><i class="fas fa-info-circle" style="color:#3498db;"></i> Update Details</h2>
            <form method="POST" enctype="multipart/form-data">
                
                <div class="form-group"><label>Item Name:</label><input type="text" name="name" value="<?php echo htmlspecialchars($item['item_name']); ?>" required></div>
                
                <div class="form-group"><label>Description:</label><textarea name="desc" rows="2"><?php echo htmlspecialchars($item['description']); ?></textarea></div>
                
                <div class="form-group"><label>Price (₹):</label><input type="number" name="price" value="<?php echo htmlspecialchars($item['price']); ?>" required></div>
                
                <div class="form-group"><label>Dietary Type:</label><select name="type"><option value="veg" <?php if($item['type']=='veg') echo 'selected'; ?>>Veg 🟢</option><option value="non-veg" <?php if($item['type']=='non-veg') echo 'selected'; ?>>Non-Veg 🔴</option></select></div>

                <div class="form-group"><label>Status:</label><select name="status"><option value="1" <?php if($item['is_available']==1) echo 'selected'; ?>>Available</option><option value="0" <?php if($item['is_available']==0) echo 'selected'; ?>>Sold Out</option></select></div>
                
                <hr style="border:0; border-top:1px dashed #bdc3c7; margin:20px 0;">
                <div class="form-group"><label><i class="fas fa-camera"></i> Change Photo:</label>
                
                <?php $img_src = $item['item_image']; if(empty($img_src)){ $img_src = "https://via.placeholder.com/100?text=No+Image"; }elseif(strpos($img_src, 'http') !== 0){ $img_src = "../uploads/" . $img_src; } ?>
                <div style="display: flex; gap: 15px; margin-bottom: 10px;"><img src="<?php echo $img_src; ?>" class="current-img"></div>
                
                <input type="text" name="img_url" placeholder="Paste New Image URL here...">
                <div class="or-text">OR</div>
                <input type="file" name="image"></div>
                
                <button type="submit"><i class="fas fa-sync-alt"></i> UPDATE ITEM</button>
            </form>
        </div>
    </div>

</body>
</html>