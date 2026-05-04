<?php
session_start();
include 'config/db_connect.php';

// Agar temp login data nahi hai, toh index par bhejo
if (!isset($_SESSION['temp_login'])) {
    header("Location: index.php");
    exit;
}

$temp_data = $_SESSION['temp_login'];
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $entered_otp = $_POST['otp'];

    // Initialize attempts tracking if it doesn't exist
    if (!isset($_SESSION['temp_login']['attempts'])) {
        $_SESSION['temp_login']['attempts'] = 0;
    }

    if ($entered_otp == $temp_data['otp']) {
        // OTP Sahi Hai! Actual login/register logic yahan chalega
        $phone = $temp_data['phone'];
        $login_type = $temp_data['role_type'];
        $full_name = $temp_data['full_name'];

        $check_sql = "SELECT * FROM users WHERE phone = '$phone'";
        $result = $conn->query($check_sql);

        if ($result->num_rows > 0) {
            // PURANA USER LOGIN
            $row = $result->fetch_assoc();
            $actual_role = $row['role'];
            
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['phone'] = $row['phone'];
            $_SESSION['role'] = $actual_role; 
            $_SESSION['name'] = $row['full_name'];

            unset($_SESSION['temp_login']); // Clear temp data

            if ($actual_role == 'admin') { header("Location: admin/dashboard.php"); exit; } 
            elseif ($actual_role == 'kitchen') { header("Location: kitchen/dashboard.php"); exit; } 
            else { header("Location: index.php"); exit; }
            
        } else {
            // NAYA USER REGISTRATION
            $insert_sql = "INSERT INTO users (phone, role, full_name) VALUES ('$phone', 'user', '$full_name')";
            if ($conn->query($insert_sql) === TRUE) {
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['phone'] = $phone;
                $_SESSION['role'] = 'user'; 
                $_SESSION['name'] = $full_name;

                unset($_SESSION['temp_login']); // Clear temp data
                header("Location: index.php"); exit;
            } else {
                $error = "Error creating account: " . $conn->error;
            }
        }
    } else {
        // Galat OTP daalne par attempts badhao
        $_SESSION['temp_login']['attempts'] += 1;
        $attempts_left = 3 - $_SESSION['temp_login']['attempts'];
        
        if ($_SESSION['temp_login']['attempts'] >= 3) {
            unset($_SESSION['temp_login']); // Clear temp data so they have to start over
            echo "<script>alert('Maximum attempts reached! Security block applied. Please try logging in again.'); window.location.href='index.php';</script>";
            exit;
        } else {
            $error = "Invalid OTP! You have $attempts_left attempt(s) left.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Verify OTP | Mom's Magic</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f5f5f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .otp-box { background: white; padding: 40px; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); text-align: center; max-width: 400px; width: 100%; box-sizing: border-box; }
        h2 { color: #282c3f; margin-top: 0; font-size: 24px; }
        p { color: #686b78; font-size: 14px; margin-bottom: 20px; line-height: 1.5; }
        .demo-otp { background: #e8f8f0; color: #1ba672; padding: 12px; border-radius: 8px; font-weight: bold; margin-bottom: 20px; border: 1px dashed #1ba672; font-size: 15px; }
        input { width: 100%; padding: 15px; border: 1px solid #d4d5d9; border-radius: 8px; font-size: 22px; font-weight: bold; text-align: center; letter-spacing: 8px; outline: none; margin-bottom: 20px; box-sizing: border-box; }
        input:focus { border-color: #fc8019; }
        button { width: 100%; background: #fc8019; color: white; padding: 15px; border: none; border-radius: 8px; font-weight: bold; font-size: 16px; cursor: pointer; transition: 0.3s; }
        button:hover { background: #e67e22; }
        .error { background: #fceceb; color: #e74c3c; padding: 10px; border-radius: 8px; font-size: 13px; font-weight: bold; margin-bottom: 15px; border: 1px solid #e74c3c; }
    </style>
</head>
<body>
    <div class="otp-box">
        <h2>Verify Your Number</h2>
        <p>We've sent a 4-digit OTP to <br><b style="color:#282c3f; font-size:16px;">+91 <?php echo htmlspecialchars($temp_data['phone']); ?></b></p>
        
        <div class="demo-otp">🛠️ DEMO MODE OTP: <span><?php echo $temp_data['otp']; ?></span></div>
        <?php if($error) echo "<div class='error'>$error</div>"; ?>
        <form method="POST">
            <input type="text" name="otp" maxlength="4" placeholder="XXXX" required autocomplete="off" autofocus>
            <button type="submit">VERIFY & LOGIN</button>
        </form>
        <a href="index.php" style="display:block; margin-top:20px; color:#fc8019; text-decoration:none; font-size:14px; font-weight:600;">&larr; Cancel and go back</a>
    </div>
</body>
</html>