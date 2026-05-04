<?php
session_start();
include '../config/db_connect.php';

// Admin verification
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php"); exit;
}

// 1. Fetch Data for Editing
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM marketing_banners WHERE id = $id";
    $banner = $conn->query($sql)->fetch_assoc();
    if (!$banner) {
        header("Location: manage_banners.php"); exit;
    }
} else { 
    header("Location: manage_banners.php"); exit; 
}

// 2. Handle Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $alt_text = $conn->real_escape_string($_POST['alt_text']);
    $img_url = $conn->real_escape_string($_POST['image_url']);

    // IMAGE LOGIC
    if (!empty($_FILES["image"]["name"])) {
        $target_dir = "../uploads/";
        $image_name = time() . "_banner_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        
        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Delete the old image to keep server clean
            $old_img = $banner['image_url'];
            if (strpos($old_img, 'uploads/') === 0 && file_exists('../' . $old_img)) {
                unlink('../' . $old_img);
            }
            
            $final_image = "uploads/" . $image_name;
            $sql_update = "UPDATE marketing_banners SET alt_text='$alt_text', image_url='$final_image' WHERE id=$id";
        }
    } elseif (!empty($img_url)) {
        $sql_update = "UPDATE marketing_banners SET alt_text='$alt_text', image_url='$img_url' WHERE id=$id";
    } else {
        // Only update alt_text if no new image/url is provided
        $sql_update = "UPDATE marketing_banners SET alt_text='$alt_text' WHERE id=$id";
    }

    if (isset($sql_update) && $conn->query($sql_update) === TRUE) {
        echo "<script>alert('Banner Updated Successfully! ✅'); window.location.href='manage_banners.php';</script>";
    } else { 
        echo "Error: " . $conn->error; 
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin - Edit Banner</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f4f4; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px;}
        .form-box { background: white; padding: 40px; border-radius: 10px; width: 100%; max-width: 450px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; font-family: inherit; box-sizing: border-box; }
        button { width: 100%; background: #e67e22; color: white; padding: 12px; border: none; font-weight: bold; cursor: pointer; border-radius: 5px; transition: 0.3s; font-size: 16px;}
        button:hover { background: #d35400; }
        .or-text { text-align: center; font-size: 12px; color: #777; margin: 5px 0; font-weight: bold;}
        label { font-weight: 600; font-size: 14px; color: #333; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2 style="text-align:center; margin-top:0; color:#282c3f;">Admin: Edit Banner ✏️</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>Banner Title / Alt Text:</label>
            <input type="text" name="alt_text" value="<?php echo htmlspecialchars($banner['alt_text']); ?>" required>
            
            <hr style="border:0; border-top:1px solid #eee; margin:15px 0;">
            
            <label>Change Banner Image (Optional):</label><br>
            <input type="text" name="image_url" placeholder="Paste New Image URL here...">
            <div class="or-text">--- OR ---</div>
            <input type="file" name="image" accept="image/*">
            
            <button type="submit" style="margin-top:15px;">UPDATE BANNER</button>
        </form>
        <br>
        <a href="manage_banners.php" style="text-decoration:none; color:#555; display:block; text-align:center; font-size:14px; font-weight:600;">&larr; Back to Manage Banners</a>
    </div>
</body>
</html>