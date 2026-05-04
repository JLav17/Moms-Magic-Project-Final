<?php
session_start();
include '../config/db_connect.php';

// Check if the logged-in user is an Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// Add new Banner
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_banner'])) {
    $alt_text = $conn->real_escape_string($_POST['alt_text']);
    $image_url = $conn->real_escape_string($_POST['image_url']);
    
    $final_image = $image_url;
    if (!empty($_FILES["image"]["name"])) {
        $target_dir = "../uploads/";
        $image_name = time() . "_banner_" . basename($_FILES["image"]["name"]);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image_name)) {
            $final_image = "uploads/" . $image_name;
        }
    }
    
    $sql = "INSERT INTO marketing_banners (alt_text, image_url, is_active) VALUES ('$alt_text', '$final_image', 1)";
    if ($conn->query($sql) === TRUE) {
        header("Location: manage_banners.php");
        exit;
    }
}

// Toggle Banner Status
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    
    $res = $conn->query("SELECT is_active FROM marketing_banners WHERE id = $id");
    if ($res && $res->num_rows > 0) {
        $current_status = $res->fetch_assoc()['is_active'];
        $new_status = $current_status == 1 ? 0 : 1;
        $conn->query("UPDATE marketing_banners SET is_active = $new_status WHERE id = $id");
    }
    
    header("Location: manage_banners.php");
    exit;
}

// Delete Banner
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Delete the image file from server if it exists
    $res = $conn->query("SELECT image_url FROM marketing_banners WHERE id = $id");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $img_path = $row['image_url'];
        if (strpos($img_path, 'uploads/') === 0) {
            $file_to_delete = '../' . $img_path;
            if (file_exists($file_to_delete)) {
                unlink($file_to_delete);
            }
        }
    }
    
    $conn->query("DELETE FROM marketing_banners WHERE id = $id");
    header("Location: manage_banners.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Banners | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 800px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        h2 { color: #282c3f; margin-top: 0; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; font-family: inherit; }
        button { width: 100%; background: #e67e22; color: white; padding: 12px; border: none; cursor: pointer; border-radius: 5px; font-weight: bold; font-size: 16px; transition: 0.3s; }
        button:hover { background: #d35400; }
        .item-list { margin-top: 40px; }
        .item { display: flex; justify-content: space-between; align-items: center; padding: 15px; border-bottom: 1px solid #eee; }
        .item img { height: 60px; width: 120px; object-fit: cover; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .del-btn { background: #e74c3c; color: white; padding: 6px 12px; text-decoration: none; border-radius: 5px; font-size: 13px; font-weight: 600; }
        .action-btns { display: flex; align-items: center; }
        .edit-btn { background: #3498db; color: white; padding: 6px 12px; text-decoration: none; border-radius: 5px; font-size: 13px; font-weight: 600; margin-right: 5px; }
        .toggle-btn { background: #f39c12; color: white; padding: 6px 12px; text-decoration: none; border-radius: 5px; font-size: 13px; font-weight: 600; margin-right: 5px; }
        .toggle-btn.inactive { background: #95a5a6; }
        .item.inactive-item { opacity: 0.6; background: #fafafa; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Upload Marketing Banner 🎟️</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="alt_text" placeholder="Banner Title / Alt Text (e.g. 50% Off Diwali Sale)" required>
            <input type="text" name="image_url" placeholder="Image URL (Optional if uploading file)">
            <div style="text-align: center; margin: 10px 0; color: #777; font-weight: bold;">--- OR ---</div>
            <input type="file" name="image" accept="image/*">
            <button type="submit" name="add_banner">ADD BANNER</button>
        </form>
        
        <br>
        <a href="dashboard.php" style="text-decoration:none; color:#e67e22; display:block; text-align:center; font-weight:600;">&larr; Back to Admin Dashboard</a>
        
        <div class="item-list">
            <h3>Existing Banners</h3>
            <?php
            $res = $conn->query("SELECT * FROM marketing_banners ORDER BY id DESC");
            while($row = $res->fetch_assoc()) {
                $img_src = $row['image_url'];
                if (strpos($img_src, 'http') !== 0 && strpos($img_src, 'data:image') !== 0 && !empty($img_src)) { $img_src = '../' . $img_src; }
                
                $inactive_class = $row['is_active'] == 0 ? 'inactive-item' : '';
                $toggle_text = $row['is_active'] == 1 ? 'Hide' : 'Show';
                $toggle_btn_class = $row['is_active'] == 1 ? 'toggle-btn' : 'toggle-btn inactive';
                $hidden_badge = $row['is_active'] == 0 ? "<span style='font-size:11px; background:#eee; padding:2px 6px; border-radius:4px; color:#777; margin-left:10px;'>Hidden</span>" : "";

                echo "<div class='item {$inactive_class}'>
                        <div style='display:flex; align-items:center; gap:20px;'>
                            <img src='{$img_src}' alt='img'> 
                            <span style='font-weight:600; color:#3e4152;'>{$row['alt_text']} {$hidden_badge}</span>
                        </div>
                        <div class='action-btns'>
                            <a href='?toggle={$row['id']}' class='{$toggle_btn_class}'>{$toggle_text}</a>
                            <a href='edit_banner.php?id={$row['id']}' class='edit-btn'>Edit</a>
                            <a href='?delete={$row['id']}' class='del-btn' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                        </div>
                      </div>";
            }
            ?>
        </div>
    </div>
</body>
</html>