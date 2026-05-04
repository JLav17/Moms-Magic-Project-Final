<?php
session_start();
include '../config/db_connect.php';

// Check if the logged-in user is an Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// Add new Team Member
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_member'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $role = $conn->real_escape_string($_POST['role']);
    $desc = $conn->real_escape_string($_POST['description']);
    $image_url = $conn->real_escape_string($_POST['image_url']);
    
    $final_image = $image_url;
    if (!empty($_FILES["image"]["name"])) {
        $target_dir = "../uploads/";
        $image_name = time() . "_team_" . basename($_FILES["image"]["name"]);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image_name)) {
            $final_image = "uploads/" . $image_name;
        }
    }
    
    $sql = "INSERT INTO team_members (name, role, description, image_url, is_active) VALUES ('$name', '$role', '$desc', '$final_image', 1)";
    if ($conn->query($sql) === TRUE) {
        header("Location: manage_team.php");
        exit;
    }
}

// Toggle Status
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $res = $conn->query("SELECT is_active FROM team_members WHERE id = $id");
    if ($res && $res->num_rows > 0) {
        $new_status = $res->fetch_assoc()['is_active'] == 1 ? 0 : 1;
        $conn->query("UPDATE team_members SET is_active = $new_status WHERE id = $id");
    }
    header("Location: manage_team.php");
    exit;
}

// Delete Member
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = $conn->query("SELECT image_url FROM team_members WHERE id = $id");
    if ($res && $res->num_rows > 0) {
        $img_path = $res->fetch_assoc()['image_url'];
        if (strpos($img_path, 'uploads/') === 0 && file_exists('../' . $img_path)) {
            unlink('../' . $img_path);
        }
    }
    $conn->query("DELETE FROM team_members WHERE id = $id");
    header("Location: manage_team.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Team | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 800px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        h2 { color: #282c3f; margin-top: 0; }
        input, textarea { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; font-family: inherit; }
        button { width: 100%; background: #3498db; color: white; padding: 12px; border: none; cursor: pointer; border-radius: 5px; font-weight: bold; font-size: 16px; transition: 0.3s; margin-top: 10px; }
        button:hover { background: #2980b9; }
        .item-list { margin-top: 40px; }
        .item { display: flex; justify-content: space-between; align-items: center; padding: 15px; border-bottom: 1px solid #eee; }
        .item img { height: 60px; width: 60px; object-fit: cover; border-radius: 50%; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .del-btn { background: #e74c3c; color: white; padding: 6px 12px; text-decoration: none; border-radius: 5px; font-size: 13px; font-weight: 600; }
        .toggle-btn { background: #f39c12; color: white; padding: 6px 12px; text-decoration: none; border-radius: 5px; font-size: 13px; font-weight: 600; margin-right: 5px; }
        .toggle-btn.inactive { background: #95a5a6; }
        .item.inactive-item { opacity: 0.6; background: #fafafa; }
        .edit-btn { background: #3498db; color: white; padding: 6px 12px; text-decoration: none; border-radius: 5px; font-size: 13px; font-weight: 600; margin-right: 5px; }
        .action-btns { display: flex; align-items: center; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add Team Member 👥</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Full Name (e.g. Aman Kushwaha)" required>
            <input type="text" name="role" placeholder="Role / Position (e.g. Culinary Director)">
            <textarea name="description" placeholder="Short description about the team member..." rows="2"></textarea>
            
            <input type="text" name="image_url" placeholder="Image URL (Optional if uploading file)">
            <div style="text-align: center; margin: 10px 0; color: #777; font-weight: bold;">--- OR ---</div>
            <input type="file" name="image" accept="image/*">
            <button type="submit" name="add_member">ADD TEAM MEMBER</button>
        </form>
        
        <br>
        <a href="dashboard.php" style="text-decoration:none; color:#3498db; display:block; text-align:center; font-weight:600;">&larr; Back to Admin Dashboard</a>
        
        <div class="item-list">
            <h3>Existing Team Members</h3>
            <?php
            $res = $conn->query("SELECT * FROM team_members ORDER BY id DESC");
            while($row = $res->fetch_assoc()) {
                $img_src = $row['image_url'];
                if (strpos($img_src, 'http') !== 0 && strpos($img_src, 'data:image') !== 0 && !empty($img_src)) { $img_src = '../' . $img_src; }
                
                $inactive_class = $row['is_active'] == 0 ? 'inactive-item' : '';
                $toggle_text = $row['is_active'] == 1 ? 'Hide' : 'Show';
                $toggle_btn_class = $row['is_active'] == 1 ? 'toggle-btn' : 'toggle-btn inactive';

                echo "<div class='item {$inactive_class}'>
                        <div style='display:flex; align-items:center; gap:20px;'>
                            <img src='{$img_src}' alt='img' onerror=\"this.src='https://via.placeholder.com/150/fc8019/ffffff?text=".substr($row['name'], 0, 1)."'\"> 
                            <div>
                                <strong style='color:#3e4152;'>{$row['name']}</strong><br>
                                <span style='font-size:12px; color:#777;'>{$row['role']}</span>
                            </div>
                        </div>
                        <div class='action-btns'>
                            <a href='?toggle={$row['id']}' class='{$toggle_btn_class}'>{$toggle_text}</a>
                            <a href='edit_team.php?id={$row['id']}' class='edit-btn'>Edit</a>
                            <a href='?delete={$row['id']}' class='del-btn' onclick='return confirm(\"Delete member?\")'>Delete</a>
                        </div>
                      </div>";
            }
            ?>
        </div>
    </div>
</body>
</html>