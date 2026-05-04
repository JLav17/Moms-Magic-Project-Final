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
    $sql = "SELECT * FROM team_members WHERE id = $id";
    $member = $conn->query($sql)->fetch_assoc();
    if (!$member) {
        header("Location: manage_team.php"); exit;
    }
} else { 
    header("Location: manage_team.php"); exit; 
}

// 2. Handle Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $role = $conn->real_escape_string($_POST['role']);
    $desc = $conn->real_escape_string($_POST['description']);
    $img_url = $conn->real_escape_string($_POST['image_url']);

    // IMAGE LOGIC
    if (!empty($_FILES["image"]["name"])) {
        $target_dir = "../uploads/";
        $image_name = time() . "_team_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        
        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Delete the old image to keep server clean
            $old_img = $member['image_url'];
            if (strpos($old_img, 'uploads/') === 0 && file_exists('../' . $old_img)) {
                unlink('../' . $old_img);
            }
            
            $final_image = "uploads/" . $image_name;
            $sql_update = "UPDATE team_members SET name='$name', role='$role', description='$desc', image_url='$final_image' WHERE id=$id";
        }
    } elseif (!empty($img_url)) {
        $sql_update = "UPDATE team_members SET name='$name', role='$role', description='$desc', image_url='$img_url' WHERE id=$id";
    } else {
        // Only update text fields if no new image/url is provided
        $sql_update = "UPDATE team_members SET name='$name', role='$role', description='$desc' WHERE id=$id";
    }

    if (isset($sql_update) && $conn->query($sql_update) === TRUE) {
        echo "<script>alert('Team Member Updated Successfully! ✅'); window.location.href='manage_team.php';</script>";
    } else { 
        echo "Error: " . $conn->error; 
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin - Edit Team Member</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f4f4; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px;}
        .form-box { background: white; padding: 40px; border-radius: 10px; width: 100%; max-width: 450px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; font-family: inherit; box-sizing: border-box; }
        button { width: 100%; background: #3498db; color: white; padding: 12px; border: none; font-weight: bold; cursor: pointer; border-radius: 5px; transition: 0.3s; font-size: 16px; margin-top: 15px; }
        button:hover { background: #2980b9; }
        .or-text { text-align: center; font-size: 12px; color: #777; margin: 5px 0; font-weight: bold;}
        label { font-weight: 600; font-size: 13px; color: #555; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2 style="text-align:center; margin-top:0; color:#282c3f;">Edit Team Member ✏️</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>Full Name:</label> <input type="text" name="name" value="<?php echo htmlspecialchars($member['name']); ?>" required>
            <label>Role / Position:</label> <input type="text" name="role" value="<?php echo htmlspecialchars($member['role']); ?>">
            <label>Description:</label> <textarea name="description" rows="2"><?php echo htmlspecialchars($member['description']); ?></textarea>
            <hr style="border:0; border-top:1px solid #eee; margin:15px 0;">
            <label>Change Display Photo (Optional):</label><br>
            <input type="text" name="image_url" placeholder="Paste New Image URL here...">
            <div class="or-text">--- OR ---</div>
            <input type="file" name="image" accept="image/*">
            <button type="submit">UPDATE MEMBER</button>
        </form>
        <br>
        <a href="manage_team.php" style="text-decoration:none; color:#555; display:block; text-align:center; font-size:14px; font-weight:600;">&larr; Back to Manage Team</a>
    </div>
</body>
</html>