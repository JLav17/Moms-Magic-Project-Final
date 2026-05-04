<?php
session_start();
include '../config/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'kitchen') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM kitchens WHERE owner_id = '$user_id'";
$res = $conn->query($sql);
$kitchen = $res->fetch_assoc();
$kitchen_id = $kitchen['kitchen_id'];

// UPDATE LOGIC
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $fssai_number = $conn->real_escape_string($_POST['fssai_number']);
    $desc = $conn->real_escape_string($_POST['desc']);
    $address = $conn->real_escape_string($_POST['address']);
    $city = $conn->real_escape_string($_POST['city']);
    $img_url = $conn->real_escape_string($_POST['img_url']);

    if (isset($_POST['remove_image'])) {
        // Image delete karo aur database se hatao
        $old_img = $kitchen['image'];
        if(!empty($old_img) && strpos($old_img, 'http') !== 0 && file_exists('../uploads/'.$old_img)) {
            unlink('../uploads/'.$old_img);
        }
        $sql_update = "UPDATE kitchens SET kitchen_name='$name', fssai_number='$fssai_number', description='$desc', address='$address', city='$city', image='' WHERE kitchen_id='$kitchen_id'";
    
    } elseif (!empty($_FILES["image"]["name"])) {
        // 1. File Uploaded
        $target_dir = "../uploads/";
        $image_name = basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image_name);
        
        $sql_update = "UPDATE kitchens SET kitchen_name='$name', fssai_number='$fssai_number', description='$desc', address='$address', city='$city', image='$image_name' WHERE kitchen_id='$kitchen_id'";
    
    } elseif (!empty($img_url)) {
        // 2. URL Pasted
        $sql_update = "UPDATE kitchens SET kitchen_name='$name', fssai_number='$fssai_number', description='$desc', address='$address', city='$city', image='$img_url' WHERE kitchen_id='$kitchen_id'";
    
    } else {
        // 3. No Change in Image
        $sql_update = "UPDATE kitchens SET kitchen_name='$name', fssai_number='$fssai_number', description='$desc', address='$address', city='$city' WHERE kitchen_id='$kitchen_id'";
    }

    if ($conn->query($sql_update) === TRUE) {
        echo "<script>alert('Profile Updated!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Kitchen Profile</title>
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
        .form-box { background: white; padding: 30px 40px; border-radius: 10px; width: 100%; max-width: 550px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .form-box h2 { margin-top: 0; color: #2c3e50; border-bottom: 1px solid #ecf0f1; padding-bottom: 15px; margin-bottom: 25px; }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; color: #34495e; margin-bottom: 8px; font-size: 14px; }
        input[type="text"], textarea, input[type="file"] { width: 100%; padding: 12px 15px; border: 1px solid #bdc3c7; border-radius: 5px; font-family: 'Poppins', sans-serif; font-size: 14px; color: #2c3e50; box-sizing: border-box; outline: none; transition: border-color 0.3s; }
        input:focus, textarea:focus { border-color: #fc8019; }
        
        button[type="submit"] { width: 100%; background: #fc8019; color: white; padding: 15px; border: none; font-weight: bold; cursor: pointer; border-radius: 5px; font-size: 16px; transition: background 0.3s; display: flex; justify-content: center; align-items: center; gap: 10px; }
        button[type="submit"]:hover { background: #e67e22; }
        
        .current-img { width: 100px; height: 80px; object-fit: cover; border-radius: 5px; margin-top: 10px; border: 1px solid #ecf0f1; }
        .or-text { text-align: center; margin: 15px 0; color: #95a5a6; font-size: 14px; font-weight: 600; position: relative; }
        .or-text::before, .or-text::after { content: ''; position: absolute; top: 50%; width: 40%; height: 1px; background: #ecf0f1; }
        .or-text::before { left: 0; }
        .or-text::after { right: 0; }
        
        .locate-btn { background: #e8f8f0; color: #1ba672; border: 1px solid #1ba672; padding: 8px 12px; border-radius: 5px; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; transition: 0.3s; margin: 0; }
        .locate-btn:hover { background: #1ba672; color: white; }
    </style>
</head>
<body>

    <div class="main-header">
        <h1><i class="fas fa-store"></i> Edit Profile</h1>
        <div class="header-actions">
            <a href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>
    </div>

    <div class="container">
        <div class="form-box">
            <h2><i class="fas fa-info-circle" style="color:#fc8019;"></i> Kitchen Details</h2>
            <form method="POST" enctype="multipart/form-data">
                
                <div class="form-group"><label>Kitchen Name:</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($kitchen['kitchen_name']); ?>" required></div>
                
                <div class="form-group"><label>FSSAI License Number:</label>
                <input type="text" name="fssai_number" value="<?php echo htmlspecialchars($kitchen['fssai_number'] ?? ''); ?>" required pattern="^[0-9]{14}$" title="FSSAI number must be exactly 14 digits"></div>
                
                <div class="form-group"><label>About (Description):</label>
                <textarea name="desc" rows="3" placeholder="Tell us about your food..."><?php echo isset($kitchen['description']) ? htmlspecialchars($kitchen['description']) : ''; ?></textarea></div>
                
                <div class="form-group"><label style="display:flex; justify-content:space-between; align-items:center;">Address:
                    <button type="button" class="locate-btn" onclick="getCurrentLocation('partner-address')"><i class="fas fa-crosshairs"></i> Auto-Locate</button>
                </label>
                <input type="text" id="partner-address" name="address" value="<?php echo htmlspecialchars($kitchen['address']); ?>" required></div>
                
                <div class="form-group"><label>City:</label>
                <input type="text" name="city" value="<?php echo htmlspecialchars($kitchen['city']); ?>" required></div>
                
                <hr style="border:0; border-top:1px dashed #bdc3c7; margin:20px 0;">
                <div class="form-group"><label><i class="fas fa-camera"></i> Kitchen Photo:</label>
                
                <?php 
                    $k_img = $kitchen['image'];
                    if(!empty($k_img)) {
                        // Check if URL or File
                        if(strpos($k_img, 'http') !== 0 && strpos($k_img, 'data:image') !== 0) {
                            $k_src = "../uploads/" . $k_img;
                        } else {
                            $k_src = $k_img;
                        }
                        echo '<div style="display:flex; align-items:center; gap:15px; margin-bottom:10px;">';
                        echo '<img src="'.$k_src.'" class="current-img">';
                        echo '<label style="font-size:13px; color:#e74c3c; cursor:pointer; font-weight:normal; display:flex; align-items:center; gap:5px;"><input type="checkbox" name="remove_image" value="1"> Remove current photo</label>';
                        echo '</div>';
                    }
                ?>
                
                <input type="text" name="img_url" placeholder="Paste Image URL here...">
                <div class="or-text">OR</div>
                <input type="file" name="image"></div>
                
                <button type="submit"><i class="fas fa-save"></i> SAVE CHANGES</button>
            </form>
        </div>
    </div>

    <script>
        function getCurrentLocation(inputId) {
            const inputField = document.getElementById(inputId);
            if (navigator.geolocation) {
                inputField.value = "Fetching exact location... 📍";
                navigator.geolocation.getCurrentPosition(function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    // Using LocationIQ API for accurate and fast reverse geocoding
                    fetch(`https://us1.locationiq.com/v1/reverse.php?key=pk.be45704a6d38af99eb096fbd46e668da&lat=${lat}&lon=${lng}&format=json`)
                        .then(response => response.json())
                        .then(data => {
                            if(data && data.display_name) {
                                inputField.value = data.display_name;
                            } else {
                                inputField.value = "";
                                alert("Could not detect full address.");
                            }
                        });
                }, function(error) {
                    inputField.value = ""; alert("Please allow Location Access!");
                });
            }
        }
    </script>
</body>
</html>+                                               