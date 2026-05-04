<?php
session_start();
include '../config/db_connect.php';

// Check karo kitchen owner login hai ya nahi
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'kitchen') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Kitchen ID nikalo
$sql_k = "SELECT kitchen_id FROM kitchens WHERE owner_id = '$user_id'";
$res_k = $conn->query($sql_k);
$kitchen = $res_k->fetch_assoc();
$kitchen_id = $kitchen['kitchen_id'];

// Fetch latest order ID to track new incoming orders
$latest_order_id = 0;
$sql_max = "SELECT MAX(order_id) as max_id FROM orders WHERE kitchen_id = '$kitchen_id'";
$max_res = $conn->query($sql_max);
if ($max_res && $max_res->num_rows > 0) {
    $row = $max_res->fetch_assoc();
    $latest_order_id = $row['max_id'] ? $row['max_id'] : 0;
}

// --- STATUS UPDATE LOGIC ---
if(isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    $conn->query("UPDATE orders SET status = '$new_status' WHERE order_id = '$order_id'");
    echo "<script>alert('Status Updated!');</script>";
}

// --- DELETE ORDER LOGIC ---
if(isset($_POST['delete_order'])) {
    $del_id = intval($_POST['order_id']);
    $conn->query("DELETE FROM orders WHERE order_id='$del_id' AND kitchen_id='$kitchen_id'");
    echo "<script>alert('Order entirely removed from history!'); window.location.href='orders.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Incoming Orders</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f7f6; margin: 0; padding: 0; }
        .main-header { background: #2c3e50; color: white; padding: 20px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.2); position: sticky; top: 0; z-index: 100; }
        .main-header h1 { margin: 0; font-size: 24px; }
        .main-header .header-actions { display: flex; align-items: center; gap: 20px; }
        .main-header .header-actions a { color: white; text-decoration: none; font-weight: 600; transition: opacity 0.3s; font-size: 14px; display: flex; align-items: center; gap: 8px; }
        .main-header .header-actions a:hover { opacity: 0.8; }
        
        .container { padding: 30px 5%; max-width: 1000px; margin: 0 auto; }
        
        .order-card { background: white; padding: 25px; margin-bottom: 25px; border-radius: 10px; border-left: 5px solid #fc8019; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .order-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ecf0f1; padding-bottom: 15px; margin-bottom: 15px; }
        .order-header h3 { margin: 0; font-size: 20px; color: #2c3e50; }
        .order-header .date { font-size: 13px; color: #7f8c8d; font-weight: 400; margin-left: 10px; }
        
        .order-details p { margin: 8px 0; font-size: 14px; color: #34495e; }
        .order-details i { width: 20px; color: #95a5a6; text-align: center; }
        
        .item-list { margin-top: 15px; background: #f9fafb; padding: 15px; border-radius: 8px; font-size: 14px; border: 1px solid #ecf0f1; color: #2c3e50; }
        .item-list ul { margin: 10px 0 0 0; padding-left: 20px; color: #34495e; }
        .item-list li { margin-bottom: 5px; }
        
        .action-bar { display: flex; justify-content: space-between; align-items: center; margin-top: 20px; flex-wrap: wrap; gap: 15px; background: #fffcf9; padding: 15px; border-radius: 8px; border: 1px dashed #fce8d5; }
        .status-select { padding: 10px 15px; border-radius: 5px; border: 1px solid #bdc3c7; font-family: inherit; font-size: 14px; color: #2c3e50; outline: none; background: white; cursor: pointer; }
        .btn { background: #fc8019; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-family: inherit; font-weight: 600; font-size: 14px; transition: opacity 0.3s; display: inline-flex; align-items: center; gap: 8px; }
        .btn:hover { opacity: 0.9; }
        .btn-danger { background: #e74c3c; }
        
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; }
        .badge-pending { background: #fef9e7; color: #f39c12; }
        .badge-cooking { background: #eaf2f8; color: #3498db; }
        .badge-out_for_delivery { background: #fcf8e3; color: #f1c40f; }
        .badge-delivered { background: #e8f8f0; color: #1abc9c; }
    </style>
</head>
<body>

    <div class="main-header">
        <h1><i class="fas fa-bell"></i> Incoming Orders</h1>
        <div class="header-actions">
            <a href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
            <a href="../logout.php" style="color: #e74c3c;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="container">
    <?php
    // Orders fetch karo (Latest pehle)
    $sql = "SELECT * FROM orders WHERE kitchen_id = '$kitchen_id' ORDER BY order_id DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while($order = $result->fetch_assoc()) {
            
            // Customer ka naam nikalo
            $u_id = $order['user_id'];
            $user_res = $conn->query("SELECT phone FROM users WHERE user_id = '$u_id'");
            $user_data = $user_res->fetch_assoc();

            $status_class = 'badge-'.$order['status'];
            $display_status = str_replace('_', ' ', $order['status']);

            echo '<div class="order-card">';
            echo '  <div class="order-header">';
            echo '      <h3>Order #'.$order['order_id'].' <span class="date">('.date('d M Y, h:i A', strtotime($order['order_date'])).')</span></h3>';
            echo '      <span class="status-badge '.$status_class.'">'.$display_status.'</span>';
            echo '  </div>';
            echo '  <div class="order-details">';
            echo '      <p><i class="fas fa-phone"></i> <b>Customer Phone:</b> '.$user_data['phone'].'</p>';
            echo '      <p><i class="fas fa-map-marker-alt"></i> <b>Address:</b> '.htmlspecialchars($order['delivery_address']).'</p>';
            echo '      <p><i class="fas fa-rupee-sign"></i> <b>Total Amount:</b> ₹'.$order['total_amount'].'</p>';
            echo '  </div>';

            // --- Items dikhao ---
            echo '<div class="item-list"><b><i class="fas fa-utensils"></i> Items Ordered:</b><ul>';
            $o_id = $order['order_id'];
            $sql_items = "SELECT od.*, mi.item_name FROM order_details od 
                          JOIN menu_items mi ON od.item_id = mi.item_id 
                          WHERE od.order_id = '$o_id'";
            $res_items = $conn->query($sql_items);
            
            while($item = $res_items->fetch_assoc()) {
                echo "<li>{$item['item_name']} <b>x {$item['quantity']}</b></li>";
            }
            echo '</ul></div>';

            // --- Status Update Form ---
            echo '
            <div class="action-bar">
                <form method="POST" style="display:flex; align-items:center; gap:10px;">
                    <input type="hidden" name="order_id" value="'.$order['order_id'].'">
                    <label style="font-weight:600; color:#34495e; font-size:14px;">Update Status:</label>
                    <select name="status" class="status-select">
                        <option value="pending" '.($order['status']=='pending'?'selected':'').'>Pending ⏳</option>
                        <option value="cooking" '.($order['status']=='cooking'?'selected':'').'>Cooking 🍳</option>
                        <option value="out_for_delivery" '.($order['status']=='out_for_delivery'?'selected':'').'>Out for Delivery 🛵</option>
                        <option value="delivered" '.($order['status']=='delivered'?'selected':'').'>Delivered ✅</option>
                    </select>
                    <button type="submit" name="update_status" class="btn"><i class="fas fa-sync-alt"></i> Update</button>
                </form>
                <form method="POST" onsubmit="return confirm(\'Are you sure you want to delete this order entirely?\');">
                    <input type="hidden" name="order_id" value="'.$order['order_id'].'">
                    <button type="submit" name="delete_order" class="btn btn-danger"><i class="fas fa-trash-alt"></i> Delete Order</button>
                </form>
            </div>
            ';

            echo '</div>';
        }
    } else {
        echo "<div style='text-align:center; padding:50px; background:white; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.05); margin-top:20px;'>
                <i class='fas fa-bed' style='font-size:48px; color:#bdc3c7; margin-bottom:15px;'></i>
                <h3 style='color:#2c3e50; margin:0;'>No orders found right now!</h3>
                <p style='color:#7f8c8d; font-size:14px;'>Waiting for the next hungry customer... 😴</p>
              </div>";
    }
    ?>
    </div>

    <!-- AUDIO & AJAX FOR NEW ORDER NOTIFICATION -->
    <audio id="orderSound" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" preload="auto"></audio>
    <script>
        let latestOrderId = <?php echo $latest_order_id; ?>;
        
        setInterval(function() {
            fetch('api_check_new_orders.php')
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success' && data.latest_order_id > latestOrderId) {
                    document.getElementById('orderSound').play();
                    latestOrderId = data.latest_order_id; // Update to prevent multiple plays
                    
                    // Reload page after 2 seconds so the partner can see the new order
                    setTimeout(() => { window.location.reload(); }, 2000);
                }
            })
            .catch(error => console.error("Error checking orders:", error));
        }, 10000); // Checks every 10 seconds
    </script>
</body>
</html>