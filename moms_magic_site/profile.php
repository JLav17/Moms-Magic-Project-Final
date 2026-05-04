<?php
session_start();
include 'config/db_connect.php';

// Security Check
if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$msg = "";

// Handle Account Deletion
if(isset($_POST['delete_account'])) {
    // Fetch DP to delete from server
    $res = $conn->query("SELECT profile_image FROM users WHERE user_id='$user_id'");
    if($res && $res->num_rows > 0) {
        $old_img = $res->fetch_assoc()['profile_image'];
        if(!empty($old_img) && $old_img != 'default_user.png' && file_exists('uploads/'.$old_img)) {
            unlink('uploads/'.$old_img);
        }
    }
    
    // Delete the user and destroy session
    $conn->query("DELETE FROM users WHERE user_id='$user_id'");
    session_destroy();
    echo "<script>alert('Your account has been deleted successfully.'); window.location.href='index.php';</script>";
    exit;
}

// Handle Profile Update
if(isset($_POST['update_profile'])) {
    $name = $conn->real_escape_string($_POST['full_name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);

    // Check if phone number is already taken by someone else
    $check = $conn->query("SELECT user_id FROM users WHERE phone='$phone' AND user_id!='$user_id'");
    if($check->num_rows > 0) {
        $msg = "<div class='alert error'>Phone number is already associated with another account!</div>";
    } else {
        // Handle DP Upload
        $img_query = "";
        if(!empty($_FILES['dp']['name'])) {
            $target_dir = "uploads/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            
            $img_name = time() . "_dp_" . basename($_FILES["dp"]["name"]);
            if(move_uploaded_file($_FILES["dp"]["tmp_name"], $target_dir . $img_name)) {
                
                // Delete old image
                $res = $conn->query("SELECT profile_image FROM users WHERE user_id='$user_id'");
                if($res && $res->num_rows > 0) {
                    $old_img = $res->fetch_assoc()['profile_image'];
                    if(!empty($old_img) && $old_img != 'default_user.png' && file_exists('uploads/'.$old_img)) {
                        unlink('uploads/'.$old_img);
                    }
                }
                $img_query = ", profile_image='$img_name'";
            }
        }

        // Update Database
        $sql = "UPDATE users SET full_name='$name', phone='$phone', address='$address' $img_query WHERE user_id='$user_id'";
        if($conn->query($sql)) {
            $_SESSION['name'] = $name; // Update session name
            $_SESSION['phone'] = $phone; // Update session phone
            $msg = "<div class='alert success'>Profile updated successfully! ✅</div>";
        } else {
            $msg = "<div class='alert error'>Error updating profile: " . $conn->error . "</div>";
        }
    }
}

// Fetch Current User Data
$user = $conn->query("SELECT * FROM users WHERE user_id='$user_id'")->fetch_assoc();
$wallet_balance = isset($user['wallet_balance']) ? $user['wallet_balance'] : '10000.00';

// Determine Display Picture
$dp_path = trim($user['profile_image']);
if (empty($dp_path) || $dp_path == 'default_user.png') {
    $display_img = "https://via.placeholder.com/150/fc8019/ffffff?text=" . urlencode(substr($user['full_name'], 0, 1));
} elseif (filter_var($dp_path, FILTER_VALIDATE_URL) || strpos($dp_path, 'http') !== false || strpos($dp_path, 'data:image') === 0) {
    $display_img = $dp_path;
} else {
    $display_img = "uploads/" . $dp_path;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Profile | Mom's Magic</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f7f6; margin: 0; padding: 0; }
        .header { background: white; padding: 20px 10%; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100; display: flex; justify-content: space-between; align-items: center; }
        .header a { text-decoration: none; color: #282c3f; font-weight: 800; font-size: 24px; display: flex; align-items: center; gap: 10px; }
        
        .profile-layout { max-width: 1100px; margin: 40px auto; padding: 0 20px; display: grid; grid-template-columns: 320px 1fr; gap: 30px; align-items: start; }
        @media(max-width: 800px) { .profile-layout { grid-template-columns: 1fr; } }

        /* SIDEBAR STYLES */
        .sidebar { background: white; border-radius: 20px; padding: 35px 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); text-align: center; }
        .profile-img { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; box-shadow: 0 5px 15px rgba(252, 128, 25, 0.2); border: 4px solid white; outline: 3px solid #fc8019; margin-bottom: 20px; }
        .user-name { margin: 0 0 5px; color: #282c3f; font-size: 22px; font-weight: 800; }
        .user-phone { margin: 0 0 25px; color: #686b78; font-size: 14px; font-weight: 500; }
        
        .wallet-card { background: linear-gradient(135deg, #fc8019, #f55100); border-radius: 16px; padding: 20px; color: white; text-align: left; position: relative; overflow: hidden; margin-bottom: 25px; box-shadow: 0 8px 20px rgba(252, 128, 25, 0.25); }
        .wallet-card::after { content: ''; position: absolute; top: -50%; right: -20%; width: 150px; height: 150px; background: rgba(255,255,255,0.1); border-radius: 50%; }
        .wallet-label { font-size: 12px; opacity: 0.9; text-transform: uppercase; font-weight: 700; letter-spacing: 1px; display: flex; align-items: center; gap: 6px; }
        .wallet-balance { font-size: 32px; font-weight: 800; margin: 8px 0 5px; }
        .wallet-desc { font-size: 11px; opacity: 0.85; font-weight: 500; }

        .quick-links { display: flex; flex-direction: column; gap: 10px; text-align: left; }
        .q-link { padding: 12px 15px; border-radius: 10px; color: #3e4152; text-decoration: none; font-weight: 600; font-size: 14px; display: flex; align-items: center; gap: 12px; transition: 0.2s; }
        .q-link:hover { background: #f9fafb; color: #fc8019; }
        .q-link i { font-size: 18px; width: 24px; text-align: center; }

        /* MAIN CONTENT STYLES */
        .main-content { display: flex; flex-direction: column; gap: 25px; }
        .content-box { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
        .box-title { margin: 0 0 5px; color: #282c3f; font-size: 20px; font-weight: 800; }
        .box-subtitle { margin: 0 0 25px; color: #7e808c; font-size: 13px; }

        .form-group { margin-bottom: 20px; }
        .form-group label { font-size: 13px; color: #3e4152; font-weight: 700; display: block; margin-bottom: 8px; }
        .form-group input, .form-group textarea { width: 100%; padding: 14px; background: #f9fafb; border: 1px solid #e9ecee; border-radius: 10px; font-size: 15px; outline: none; font-family: inherit; box-sizing: border-box; transition: 0.3s; color: #282c3f; }
        .form-group input:focus, .form-group textarea:focus { background: white; border-color: #fc8019; box-shadow: 0 0 0 4px rgba(252, 128, 25, 0.1); }
        
        .btn-update { width: 100%; padding: 15px; background: #1ba672; color: white; border: none; border-radius: 10px; font-size: 15px; font-weight: 700; cursor: pointer; transition: 0.3s; box-shadow: 0 4px 15px rgba(27, 166, 114, 0.2); }
        .btn-update:hover { background: #14855a; transform: translateY(-2px); }
        
        .btn-delete { width: 100%; padding: 15px; background: white; color: #e74c3c; border: 1px solid #fceceb; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; transition: 0.3s; }
        .btn-delete:hover { background: #fceceb; }
        
        /* PAYMENT METHODS UI */
        .payment-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; }
        .pay-card { border: 1px solid #e9ecee; border-radius: 12px; padding: 15px; display: flex; align-items: center; gap: 15px; transition: 0.3s; background: #fdfdfd; }
        .pay-card:hover { border-color: #fc8019; box-shadow: 0 4px 15px rgba(252, 128, 25, 0.08); background: white; }
        .pay-icon { width: 45px; height: 45px; border-radius: 10px; display: flex; justify-content: center; align-items: center; font-size: 24px; }
        .pay-info h4 { margin: 0; color: #282c3f; font-size: 15px; font-weight: 700; }
        .pay-info p { margin: 2px 0 0; color: #7e808c; font-size: 12px; font-family: monospace; font-size: 13px; }

        .alert { padding: 15px; border-radius: 10px; margin-bottom: 25px; font-size: 14px; font-weight: 600; text-align: left; }
        .alert.success { background: #e8f8f0; color: #1ba672; border: 1px solid #1ba672; }
        .alert.error { background: #fceceb; color: #e74c3c; border: 1px solid #e74c3c; }
    </style>
</head>
<body>

    <div class="header">
        <a href="index.php"><i class="fas fa-arrow-left" style="font-size:18px;"></i> Mom's Magic</a>
    </div>

    <div class="profile-layout">
        
        <!-- SIDEBAR -->
        <div class="sidebar">
            <img src="<?php echo $display_img; ?>" alt="Profile Picture" class="profile-img">
            <h2 class="user-name"><?php echo htmlspecialchars($user['full_name']); ?></h2>
            <p class="user-phone">+91 <?php echo htmlspecialchars($user['phone']); ?></p>

            <div class="wallet-card">
                <div class="wallet-label"><i class="fas fa-wallet"></i> Magic Wallet</div>
                <div class="wallet-balance">₹<?php echo number_format($wallet_balance, 2); ?></div>
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <div class="wallet-desc">Test Balance • Deducts on orders</div>
                    <a href="api_recharge_wallet.php" style="background: rgba(255,255,255,0.2); color: white; text-decoration: none; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; backdrop-filter: blur(5px); transition: 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.4)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'"><i class="fas fa-plus"></i> ₹10,000</a>
                </div>
            </div>

            <div class="quick-links">
                <a href="my_orders.php" class="q-link"><i class="fas fa-shopping-bag"></i> My Orders</a>
                <a href="support.php" class="q-link"><i class="fas fa-headset"></i> Help & Support</a>
                <a href="logout.php" class="q-link" style="color: #e74c3c;"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="main-content">
            
            <?php echo $msg; ?>

            <!-- Personal Details -->
            <div class="content-box">
                <h3 class="box-title">Personal Details</h3>
                <p class="box-subtitle">Update your personal information and address.</p>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Change Display Picture (Optional)</label>
                        <input type="file" name="dp" accept="image/*" style="padding: 10px; background: white;">
                    </div>
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" pattern="[0-9]{10}" required>
                    </div>
                    <div class="form-group">
                        <label style="display:flex; justify-content:space-between; align-items:center;">
                            Delivery Address
                            <span onclick="getCurrentLocation('profile-address')" style="color:#fc8019; cursor:pointer; font-size:12px; font-weight:bold; text-transform:none;"><i class="fas fa-crosshairs"></i> Auto-Locate</span>
                        </label>
                        <textarea name="address" id="profile-address" rows="3" placeholder="Enter your full address so we can deliver your food fast!"><?php echo htmlspecialchars($user['address']); ?></textarea>
                    </div>
                    <button type="submit" name="update_profile" class="btn-update">SAVE CHANGES</button>
                </form>
            </div>

            <!-- Saved Payments (UI Only) -->
            <div class="content-box">
                <h3 class="box-title">Saved Payment Methods</h3>
                <p class="box-subtitle">Manage your cards and UPI IDs for faster checkout.</p>
                
                <div class="payment-grid">
                    <div class="pay-card">
                        <div class="pay-icon" style="background:#f4f7f6; color:#1a1f71;"><i class="fab fa-cc-visa"></i></div>
                        <div class="pay-info">
                            <h4>HDFC Bank Visa</h4>
                            <p>**** **** 4242</p>
                        </div>
                    </div>
                    <div class="pay-card">
                        <div class="pay-icon" style="background:#f4f7f6; color:#fc8019;"><i class="fab fa-google-pay"></i></div>
                        <div class="pay-info">
                            <h4>Google Pay</h4>
                            <p>testing@okaxis</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="content-box" style="border: 1px solid #fceceb; box-shadow: none;">
                <form method="POST" onsubmit="return confirm('Are you completely sure you want to delete your account? This action cannot be undone and you will lose your order history.');">
                    <button type="submit" name="delete_account" class="btn-delete"><i class="fas fa-exclamation-triangle"></i> DELETE MY ACCOUNT</button>
                </form>
            </div>

        </div>
    </div>

    <script>
        function getCurrentLocation(inputId) {
            const inputField = document.getElementById(inputId);
            if (navigator.geolocation) {
                inputField.value = "Fetching your exact location... 📍";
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
                                alert("Could not detect full address. Please type manually.");
                            }
                        }).catch(error => { inputField.value = ""; alert("Error fetching address."); });
                }, function(error) {
                    inputField.value = ""; alert("Please allow Location Access in your browser popup to use this feature!");
                });
            } else {
                alert("Geolocation is not supported by your browser.");
            }
        }
    </script>

</body>
</html>