<?php
session_start();
include 'config/db_connect.php';

// 1. Check karo user login hai ya nahi
if(!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please Login first!'); window.location.href='index.php';</script>";
    exit;
}

// 2. Check karo cart khali to nahi
if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: index.php");
    exit;
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $user_id = $_SESSION['user_id'];
    $address = $_POST['address'];
    $total_amount = $_POST['total_amount'];
    $payment_method = isset($_POST['payment_method']) ? $conn->real_escape_string($_POST['payment_method']) : 'Cash on Delivery';
    $transaction_id = isset($_POST['transaction_id']) ? $conn->real_escape_string($_POST['transaction_id']) : 'N/A';
    
    // Get actual kitchen_id from the first item in the cart
    $first_item_id = array_key_first($_SESSION['cart']);
    $sql_k = "SELECT kitchen_id FROM menu_items WHERE item_id = '$first_item_id'";
    $res_k = $conn->query($sql_k);
    $kitchen_id = ($res_k && $res_k->num_rows > 0) ? $res_k->fetch_assoc()['kitchen_id'] : 1; 

    // --- STEP A: Orders Table mein entry karo ---
    $sql_order = "INSERT INTO orders (user_id, kitchen_id, total_amount, delivery_address, status, transaction_id) 
                  VALUES ('$user_id', '$kitchen_id', '$total_amount', '$address', 'pending', '$transaction_id')";
    
    if ($conn->query($sql_order) === TRUE) {
        $order_id = $conn->insert_id; 

        // Deduct amount from testing wallet to simulate real transaction
        $conn->query("UPDATE users SET wallet_balance = GREATEST(0, wallet_balance - $total_amount) WHERE user_id = '$user_id'");

        // --- STEP B: Order Details Table mein items daalo ---
        foreach($_SESSION['cart'] as $item_id => $item) {
            $qty = $item['qty'];
            $price = $item['price'];
            
            $sql_detail = "INSERT INTO order_details (order_id, item_id, quantity, price) 
                           VALUES ('$order_id', '$item_id', '$qty', '$price')";
            $conn->query($sql_detail);
        }

        // --- STEP C: Cart Khali karo aur Success Page dikhao ---
        unset($_SESSION['cart']);
        
        echo "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Order Placed Successfully | Mom's Magic</title>
            <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap' rel='stylesheet'>
            <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css'>
            <style>
                body { font-family: 'Poppins', sans-serif; background: #f4f7f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box; }
                .success-container { background: white; max-width: 450px; width: 100%; border-radius: 24px; box-shadow: 0 10px 40px rgba(0,0,0,0.08); overflow: hidden; text-align: center; }
                
                .success-header { background: #e8f8f0; padding: 40px 20px 30px; }
                .checkmark-circle { width: 80px; height: 80px; background: #1ba672; color: white; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 40px; margin: 0 auto 20px; box-shadow: 0 8px 20px rgba(27, 166, 114, 0.3); animation: pop 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; }
                @keyframes pop { 0% { transform: scale(0); } 100% { transform: scale(1); } }
                
                h1 { color: #282c3f; margin: 0 0 10px; font-size: 24px; font-weight: 800; letter-spacing: -0.5px; }
                .subtitle { color: #686b78; margin: 0; font-size: 15px; }
                
                .order-details-box { padding: 30px 20px; text-align: left; }
                .detail-row { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px dashed #e9ecee; }
                .detail-row:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
                
                .detail-label { color: #7e808c; font-size: 12px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 4px; display: block; }
                .detail-value { color: #3e4152; font-size: 15px; font-weight: 600; }
                .address-text { font-size: 13px; color: #686b78; line-height: 1.5; margin-top: 6px; font-weight: 500; }
                
                .action-buttons { padding: 0 20px 30px; display: flex; flex-direction: column; gap: 12px; }
                .btn-track { background: #fc8019; color: white; text-decoration: none; padding: 16px; border-radius: 12px; font-weight: 700; font-size: 15px; transition: 0.3s; display: flex; justify-content: center; align-items: center; gap: 8px; box-shadow: 0 4px 15px rgba(252, 128, 25, 0.3); }
                .btn-track:hover { background: #e67e22; transform: translateY(-2px); }
                .btn-home { background: white; color: #fc8019; border: 1px solid #fc8019; text-decoration: none; padding: 14px; border-radius: 12px; font-weight: 600; font-size: 15px; transition: 0.3s; }
                .btn-home:hover { background: #fffcf9; }
            </style>
        </head>
        <body>
            <div class='success-container'>
                <div class='success-header'>
                    <div class='checkmark-circle'><i class='fas fa-check'></i></div>
                    <h1>Order Placed!</h1>
                    <p class='subtitle'>Your food is being prepared with magic.</p>
                </div>
                
                <div class='order-details-box'>
                    <div class='detail-row'>
                        <div>
                            <span class='detail-label'>Order ID</span>
                            <span class='detail-value'>#$order_id</span>
                        </div>
                        <div style='text-align: right;'>
                            <span class='detail-label'>Total Amount</span>
                            <span class='detail-value'>₹$total_amount</span>
                        </div>
                    </div>
                    
                    <div class='detail-row'>
                        <div>
                            <span class='detail-label'>Payment Mode</span>
                            <span class='detail-value'>$payment_method</span>
                            " . ($transaction_id != 'N/A' ? "<div style='color:#93959f; font-size:11px; margin-top:2px; font-family:monospace;'>TXN: $transaction_id</div>" : "") . "
                        </div>
                    </div>

                    <div class='detail-row'>
                        <div style='width: 100%;'>
                            <span class='detail-label'>Delivering To</span>
                            <div class='address-text'><i class='fas fa-map-marker-alt' style='color:#fc8019; margin-right:6px;'></i>" . htmlspecialchars($address) . "</div>
                        </div>
                    </div>
                </div>
                
                <div class='action-buttons'>
                    <a href='my_orders.php' class='btn-track'>TRACK ORDER <i class='fas fa-arrow-right'></i></a>
                    <a href='index.php' class='btn-home'>Back to Home</a>
                </div>
            </div>
        </body>
        </html>
        ";
        
    } else {
        echo "Error: " . $conn->error;
    }
}
?>