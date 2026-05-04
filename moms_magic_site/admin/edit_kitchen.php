<?php
session_start();
include '../config/db_connect.php';

// Check Admin Role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$kitchen_id = $conn->real_escape_string($_GET['id']);
$sql = "SELECT * FROM kitchens WHERE kitchen_id = '$kitchen_id'";
$res = $conn->query($sql);
$kitchen = $res->fetch_assoc();

// UPDATE LOGIC
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $fssai_number = $conn->real_escape_string($_POST['fssai_number']);
    $desc = $conn->real_escape_string($_POST['desc']);
    $address = $conn->real_escape_string($_POST['address']);
    $city = $conn->real_escape_string($_POST['city']);
    $img_url = $_POST['img_url']; // URL wala input

    // Logic: File Upload -> URL -> Keep Old Image
    if (!empty($_FILES["image"]["name"])) {
        $target_dir = "../uploads/";
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image_name);
        
        $sql_update = "UPDATE kitchens SET kitchen_name='$name', fssai_number='$fssai_number', description='$desc', address='$address', city='$city', image='$image_name' WHERE kitchen_id='$kitchen_id'";
    
    } elseif (!empty($img_url)) {
        $safe_url = $conn->real_escape_string($img_url);
        $sql_update = "UPDATE kitchens SET kitchen_name='$name', fssai_number='$fssai_number', description='$desc', address='$address', city='$city', image='$safe_url' WHERE kitchen_id='$kitchen_id'";
    
    } else {
        $sql_update = "UPDATE kitchens SET kitchen_name='$name', fssai_number='$fssai_number', description='$desc', address='$address', city='$city' WHERE kitchen_id='$kitchen_id'";
    }

    if ($conn->query($sql_update) === TRUE) {
        echo "<script>alert('Restaurant Profile Updated Successfully! ✅'); window.location.href='dashboard.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin - Edit Kitchen</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f4f4; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .form-box { background: white; padding: 40px; border-radius: 10px; width: 100%; max-width: 500px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; font-family: inherit; }
        button { width: 100%; background: #3498db; color: white; padding: 15px; border: none; font-weight: bold; cursor: pointer; border-radius: 5px; font-size: 16px; transition: 0.3s; }
        button:hover { background: #2980b9; }
        label { font-weight: bold; font-size: 14px; color: #333; }
        .or-text { text-align: center; font-size: 12px; color: #777; margin: 5px 0; font-weight: bold; }
    </style>
</head>
<body>

    <div class="form-box">
        <h2 style="text-align:center;">Admin: Edit Restaurant 🏪</h2>
        <form method="POST" enctype="multipart/form-data">
            
            <label>Restaurant Name:</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($kitchen['kitchen_name']); ?>" required>
            
            <label>FSSAI License Number:</label>
            <input type="text" name="fssai_number" value="<?php echo htmlspecialchars($kitchen['fssai_number'] ?? ''); ?>" required pattern="^[0-9]{14}$" title="FSSAI number must be exactly 14 digits">
            
            <label>Description (Cuisines/About):</label>
            <textarea name="desc" rows="2"><?php echo htmlspecialchars($kitchen['description'] ?? ''); ?></textarea>
            
            <label>Address:</label>
            <input type="text" name="address" value="<?php echo htmlspecialchars($kitchen['address'] ?? ''); ?>" required>
            
            <label>City:</label>
            <input type="text" name="city" value="<?php echo htmlspecialchars($kitchen['city']); ?>" required>
            
            <hr style="border:0; border-top:1px solid #eee; margin:20px 0;">
            
            <label>Change Display Photo:</label><br>
            <input type="text" name="img_url" placeholder="Paste Image URL here...">
            <div class="or-text">--- OR ---</div>
            <input type="file" name="image">
            
            <button type="submit" style="margin-top:20px;">UPDATE RESTAURANT DETAILS</button>
        </form>
        <br>
        <a href="dashboard.php" style="text-decoration:none; color:#555; display:block; text-align:center;">&larr; Back to Dashboard</a>
    </div>

</body>
</html>