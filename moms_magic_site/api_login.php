<?php
session_start();
include 'config/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $phone = trim($_POST['phone']);
    $login_type = isset($_POST['role_type']) ? $_POST['role_type'] : 'user';
    $full_name = (isset($_POST['full_name']) && trim($_POST['full_name']) !== '') ? $conn->real_escape_string(trim($_POST['full_name'])) : 'New User';

    // 1. Phone Number Validation (Valid Indian Mobile Number starting with 6, 7, 8, or 9)
    if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) {
        echo "<script>alert('Invalid Phone Number! Please enter a valid 10-digit mobile number.'); window.location.href='index.php';</script>";
        exit;
    }

    // 2. Check if user exists (For Admin/Partner restrictions)
    $check_sql = "SELECT * FROM users WHERE phone = '$phone'";
    $result = $conn->query($check_sql);

    if ($result->num_rows > 0) {
        $user_row = $result->fetch_assoc();
        $actual_role = $user_row['role'];
        
        // STRICT ROLE CHECK: Restrict cross-portal logins
        if ($actual_role != $login_type) {
            if ($login_type == 'admin') {
                echo "<script>alert('Access Denied! This number is not registered as an Admin.'); window.location.href='index.php';</script>";
                exit;
            } elseif ($login_type == 'kitchen') {
                echo "<script>alert('Access Denied! This number is not a Partner account.'); window.location.href='index.php';</script>";
                exit;
            } else {
                // If Admin or Kitchen tries to login via the generic 'User Sign In'
                $role_name = ucfirst($actual_role == 'kitchen' ? 'Partner' : $actual_role);
                echo "<script>alert('You are registered as a $role_name. Please use the $role_name Login portal.'); window.location.href='index.php';</script>";
                exit;
            }
        }
    } else {
        // User doesn't exist - Check new user constraints
        if ($login_type == 'admin') {
            echo "<script>alert('Admin account not found in the database!'); window.location.href='index.php';</script>";
            exit;
        } elseif ($login_type == 'kitchen') {
            echo "<script>alert('Partner account not found! Please register using the Partner With Us form.'); window.location.href='index.php';</script>";
            exit;
        }
    }

    // 3. GENERATE OTP (Random 4-digit number)
    $otp = rand(1000, 9999);

    // 4. Save details temporarily and Redirect
    $_SESSION['temp_login'] = [
        'phone' => $phone, 'role_type' => $login_type, 'full_name' => $full_name, 'otp' => $otp
    ];

    header("Location: verify_otp.php");
    exit;
}
?>