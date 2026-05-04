<?php
session_start();
include '../config/db_connect.php';

// Check Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'kitchen') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Kitchen ID nikalo
$sql = "SELECT * FROM kitchens WHERE owner_id = '$user_id'";
$res = $conn->query($sql);
if ($res->num_rows == 0) {
    // This case might happen if a user is 'kitchen' role but has no kitchen assigned.
    // Or if the kitchen was deleted from admin panel.
    die("Error: No kitchen associated with your account. Please contact support.");
}
$kitchen = $res->fetch_assoc();
$kitchen_id = $kitchen['kitchen_id'];
$kitchen_name = $kitchen['kitchen_name'];

// Check if kitchen is active
$is_active = $kitchen['is_active'];

// --- Fetch Statistics ---
// Total Revenue from COMPLETED orders
$rev_sql = "SELECT SUM(total_amount) as total_revenue FROM orders WHERE kitchen_id = '$kitchen_id' AND status = 'delivered'";
$total_revenue = $conn->query($rev_sql)->fetch_assoc()['total_revenue'] ?? 0;

// Total Orders
$total_orders_sql = "SELECT COUNT(order_id) as total_orders FROM orders WHERE kitchen_id = '$kitchen_id'";
$total_orders = $conn->query($total_orders_sql)->fetch_assoc()['total_orders'] ?? 0;

// Pending/Active Orders
$active_orders_sql = "SELECT COUNT(order_id) as active_orders FROM orders WHERE kitchen_id = '$kitchen_id' AND status NOT IN ('delivered', 'cancelled')";
$active_orders = $conn->query($active_orders_sql)->fetch_assoc()['active_orders'] ?? 0;

// Total Menu Items
$menu_items_sql = "SELECT COUNT(item_id) as total_items FROM menu_items WHERE kitchen_id = '$kitchen_id'";
$total_items = $conn->query($menu_items_sql)->fetch_assoc()['total_items'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Partner Dashboard | <?php echo htmlspecialchars($kitchen_name); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f7f6; margin: 0; padding: 0; }
        .main-header { background: #2c3e50; color: white; padding: 20px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        .main-header h1 { margin: 0; font-size: 24px; }
        .main-header .header-actions { display: flex; align-items: center; gap: 20px; }
        .main-header .header-actions a { color: white; text-decoration: none; font-weight: 600; transition: opacity 0.3s; font-size: 14px; }
        .main-header .header-actions a:hover { opacity: 0.8; }
        .container { padding: 30px 5%; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 20px; }
        .stat-card .icon { font-size: 32px; width: 60px; height: 60px; border-radius: 50%; display: flex; justify-content: center; align-items: center; }
        .stat-card .info h3 { margin: 0; font-size: 24px; color: #2c3e50; }
        .stat-card .info p { margin: 0; color: #7f8c8d; }

        .revenue .icon { background: #e8f8f0; color: #1abc9c; }
        .orders .icon { background: #eaf2f8; color: #3498db; }
        .pending .icon { background: #fef9e7; color: #f1c40f; }
        .menu .icon { background: #fdedec; color: #e74c3c; }

        .content-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-top: 30px; }
        .content-box h2 { margin-top: 0; color: #34495e; border-bottom: 1px solid #ecf0f1; padding-bottom: 15px; margin-bottom: 20px; }
        .content-box .box-header { display: flex; justify-content: space-between; align-items: center; }
        .btn { background: #fc8019; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ecf0f1; }
        th { background: #f9fafb; font-size: 13px; text-transform: uppercase; color: #95a5a6; }
        td { font-size: 14px; color: #34495e; }
        .action-btn { padding: 5px 10px; text-decoration: none; border-radius: 3px; color: white; font-size: 12px; margin-right: 5px; }
        .edit { background: #3498db; }
        .delete { background: #e74c3c; }

        /* Custom Requests Styling */
        .request-item { background:#f9fafb; padding:15px; margin-bottom:10px; border-radius:8px; border-left: 4px solid #3498db; }
        .request-item p { margin: 0; }
        .request-item .req-text { margin: 5px 0 10px; color:#fc8019; font-size:16px; font-weight:600; }
        .request-item .req-meta { font-size:12px; color:#7f8c8d; margin-bottom: 10px; }
        .resolve-btn { background:#2ecc71; border:none; cursor:pointer; padding:8px 15px; font-size:13px; color: white; border-radius: 5px; font-weight: bold; }
    </style>
</head>
<body>

    <div class="main-header">
        <div>
            <h1><i class="fas fa-store"></i> <?php echo htmlspecialchars($kitchen_name); ?></h1>
            <?php if(!empty($kitchen['fssai_number'])): ?>
                <div style="font-size: 13px; color: #a3e4d7; margin-top: 5px; font-weight: 600; letter-spacing: 0.5px;"><i class="fas fa-certificate"></i> FSSAI Lic. No: <?php echo htmlspecialchars($kitchen['fssai_number']); ?></div>
            <?php endif; ?>
        </div>
        <div class="header-actions">
            <a href="orders.php"><i class="fas fa-bell"></i> View Orders</a>
            <a href="edit_profile.php"><i class="fas fa-edit"></i> Edit Profile</a>
            <a href="../logout.php" style="color: #e74c3c;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="container">
        <?php if($is_active == 0): ?>
            <div style="background: #fceceb; color: #e74c3c; padding: 15px; border-radius: 5px; margin-bottom: 30px; border: 1px solid #e74c3c;">
                <strong>Notice:</strong> Your kitchen is currently pending admin approval. Customers cannot see your menu yet.
            </div>
        <?php endif; ?>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card revenue">
                <div class="icon"><i class="fas fa-rupee-sign"></i></div>
                <div class="info">
                    <h3><?php echo number_format($total_revenue, 2); ?></h3>
                    <p>Total Revenue (Completed)</p>
                </div>
            </div>
            <div class="stat-card orders">
                <div class="icon"><i class="fas fa-box-open"></i></div>
                <div class="info">
                    <h3><?php echo $total_orders; ?></h3>
                    <p>Total Orders Received</p>
                </div>
            </div>
            <div class="stat-card pending">
                <div class="icon"><i class="fas fa-clock"></i></div>
                <div class="info">
                    <h3><?php echo $active_orders; ?></h3>
                    <p>Active/Pending Orders</p>
                </div>
            </div>
            <div class="stat-card menu">
                <div class="icon"><i class="fas fa-utensils"></i></div>
                <div class="info">
                    <h3><?php echo $total_items; ?></h3>
                    <p>Menu Items</p>
                </div>
            </div>
        </div>

        <!-- Custom Requests Section -->
        <div class="content-box">
            <h2><i class="fas fa-comments" style="color:#3498db;"></i> Custom Food Requests</h2>
            <?php
            $req_sql = "SELECT cr.*, u.phone, u.full_name FROM custom_requests cr JOIN users u ON cr.user_id = u.user_id WHERE cr.kitchen_id = '$kitchen_id' AND cr.status = 'pending' ORDER BY cr.created_at DESC";
            $req_res = $conn->query($req_sql);
            if($req_res && $req_res->num_rows > 0) {
                while($req = $req_res->fetch_assoc()) {
                    echo '<div class="request-item">';
                    echo '<p><strong>'.htmlspecialchars($req['full_name']).'</strong> requested:</p>';
                    echo '<p class="req-text">"'.htmlspecialchars($req['request_text']).'"</p>';
                    echo '<p class="req-meta">Requested on: '.date('d M Y, h:i A', strtotime($req['created_at'])).'</p>';
                    echo '<form action="resolve_request.php" method="POST" style="display:inline;">';
                    echo '<input type="hidden" name="req_id" value="'.$req['id'].'">';
                    echo '<button type="submit" class="resolve-btn"><i class="fas fa-check"></i> Mark as Resolved</button>';
                    echo '</form>';
                    echo '</div>';
                }
            } else {
                echo '<p style="color:#7f8c8d; font-size:14px; text-align:center;">No pending custom requests.</p>';
            }
            ?>
        </div>

        <!-- Menu Management Section -->
        <div class="content-box">
            <div class="box-header">
                <h2><i class="fas fa-book-open" style="color:#fc8019;"></i> Manage Menu Items</h2>
                <a href="add_item.php" class="btn">+ Add New Item</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sql_items = "SELECT * FROM menu_items WHERE kitchen_id = '$kitchen_id' ORDER BY item_id DESC";
                $result = $conn->query($sql_items);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        
                        // Image Path Logic
                        $img_path = $row['item_image'];
                        if (empty($img_path)) {
                            $img_src = "https://via.placeholder.com/50";
                        } elseif (strpos($img_path, 'http') !== 0 && strpos($img_path, 'data:image') !== 0) {
                            $img_src = "../uploads/" . $img_path;
                        } else {
                            $img_src = $img_path;
                        }

                        $status = $row['is_available'] ? "<span style='color:green; font-weight:bold;'>Available</span>" : "<span style='color:red; font-weight:bold;'>Sold Out</span>";
                        $type = $row['type'] == 'veg' ? "🟢 Veg" : "🔴 Non-Veg";

                        echo "<tr>
                                <td><img src='{$img_src}' width='50' height='50' style='border-radius:5px; object-fit:cover;'></td>
                                <td>".htmlspecialchars($row['item_name'])."</td>
                                <td>{$type}</td>
                                <td>₹{$row['price']}</td>
                                <td>{$status}</td>
                                <td>
                                    <a href='edit_item.php?id={$row['item_id']}' class='action-btn edit'>Edit</a>
                                    <a href='delete_item.php?id={$row['item_id']}' class='action-btn delete' onclick='return confirm(\"Are you sure?\");'>Delete</a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center; color:#7f8c8d;'>No items added yet. Click '+ Add New Item' to get started.</td></tr>";
                }
                ?>
                </tbody>
                </table>
            
            <div style="margin-top: 50px; text-align: right;">
                <a href="delete_profile.php" style="color: #e74c3c; font-size: 12px; text-decoration: none; font-weight: bold;" onclick="return confirm('WARNING: This will permanently delete your kitchen and all menu items! Are you absolutely sure?');">Delete Kitchen Account</a>
            </div>
        </div>
    </div>

</body>
</html>