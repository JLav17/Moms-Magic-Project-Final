<?php
// Database Configuration
$servername = "localhost";
$username = "root";      // XAMPP ka default username
$password = "";          // XAMPP mein default password khali hota hai
$database = "moms_magic_db"; // Jo naam tumne phpMyAdmin mein rakha tha

// Create Connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check Connection
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

// Auto-add columns if they don't exist in the database yet
$check_col = $conn->query("SHOW COLUMNS FROM users LIKE 'address'");
if($check_col && $check_col->num_rows == 0) {
    $conn->query("ALTER TABLE users ADD COLUMN address TEXT DEFAULT NULL");
    $conn->query("ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) DEFAULT 'default_user.png'");
}

// Auto-add fssai_number column to kitchens table if it doesn't exist
$check_fssai_col = $conn->query("SHOW COLUMNS FROM kitchens LIKE 'fssai_number'");
if($check_fssai_col && $check_fssai_col->num_rows == 0) {
    $conn->query("ALTER TABLE kitchens ADD COLUMN fssai_number VARCHAR(50) DEFAULT NULL");
}

// Auto-add transaction_id column to orders table if it doesn't exist
$check_txn_col = $conn->query("SHOW COLUMNS FROM orders LIKE 'transaction_id'");
if($check_txn_col && $check_txn_col->num_rows == 0) {
    $conn->query("ALTER TABLE orders ADD COLUMN transaction_id VARCHAR(255) DEFAULT 'N/A'");
}

// Auto-add wallet_balance column to users table if it doesn't exist
$check_wallet_col = $conn->query("SHOW COLUMNS FROM users LIKE 'wallet_balance'");
if($check_wallet_col && $check_wallet_col->num_rows == 0) {
    $conn->query("ALTER TABLE users ADD COLUMN wallet_balance DECIMAL(10,2) DEFAULT 10000.00");
}

// Auto-create team_members table if it doesn't exist
$conn->query("CREATE TABLE IF NOT EXISTS team_members (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    role VARCHAR(100) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    image_url VARCHAR(255) DEFAULT 'default_user.png',
    is_active TINYINT(1) DEFAULT 1,
    PRIMARY KEY (id)
)");

// Auto-create custom_requests table for Hybrid Model
$conn->query("CREATE TABLE IF NOT EXISTS custom_requests (
    id INT(11) NOT NULL AUTO_INCREMENT,
    user_id INT(11) NOT NULL,
    kitchen_id INT(11) NOT NULL,
    request_text TEXT NOT NULL,
    status ENUM('pending', 'resolved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
)");

// Fix image column lengths for long URLs (like Google/Instagram)
$conn->query("ALTER TABLE kitchens MODIFY COLUMN image TEXT");
$conn->query("ALTER TABLE menu_items MODIFY COLUMN item_image TEXT");
$conn->query("ALTER TABLE users MODIFY COLUMN profile_image TEXT");
$conn->query("ALTER TABLE team_members MODIFY COLUMN image_url TEXT");
$conn->query("ALTER TABLE food_categories MODIFY COLUMN image_url TEXT");
$conn->query("ALTER TABLE marketing_banners MODIFY COLUMN image_url TEXT");
// Connected successfully (Message hidden to keep UI clean)

?>