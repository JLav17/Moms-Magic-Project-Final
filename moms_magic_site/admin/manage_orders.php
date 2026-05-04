<?php
session_start();
include '../config/db_connect.php';

// Admin verification
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Orders | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f7f6; margin: 0; padding: 0; }
        .main-header { background: #2c3e50; color: white; padding: 20px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.2); position: sticky; top: 0; z-index: 100; }
        .main-header h1 { margin: 0; font-size: 24px; }
        .main-header .header-actions { display: flex; align-items: center; gap: 20px; }
        .main-header .header-actions a { color: white; text-decoration: none; font-weight: 600; transition: opacity 0.3s; font-size: 14px; display: flex; align-items: center; gap: 8px; }
        .main-header .header-actions a:hover { opacity: 0.8; }
        
        .container { padding: 40px 5%; max-width: 1200px; margin: 0 auto; }
        .content-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        
        .box-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #ecf0f1; padding-bottom: 15px; }
        .box-header h2 { margin: 0; color: #34495e; display: flex; align-items: center; gap: 10px; }

        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ecf0f1; vertical-align: middle; }
        th { background: #f9fafb; font-size: 13px; text-transform: uppercase; color: #95a5a6; }
        td { font-size: 14px; color: #34495e; }
        
        .btn { padding: 6px 12px; border-radius: 4px; text-decoration: none; color: white; font-weight: 600; font-size: 12px; display: inline-flex; align-items: center; gap: 5px; transition: 0.2s; border: none; cursor: pointer; }
        .btn-reject { background: #e74c3c; } .btn-reject:hover { background: #c0392b; }
        
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .badge-pending { background: #fef9e7; color: #f39c12; }
        .badge-active { background: #e8f8f0; color: #1ba672; }
        .badge-cancelled { background: #fceceb; color: #e74c3c; }
    </style>
</head>
<body>
    <div class="main-header">
        <h1><i class="fas fa-shopping-bag"></i> Platform Orders</h1>
        <div class="header-actions">
            <a href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>
    </div>

    <div class="container">
        <div class="content-box">
            <div class="box-header">
                <h2><i class="fas fa-shopping-bag" style="color:#3498db;"></i> All Platform Orders</h2>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer Phone</th>
                            <th>Restaurant</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql_orders = "SELECT o.*, u.phone, k.kitchen_name FROM orders o JOIN users u ON o.user_id = u.user_id JOIN kitchens k ON o.kitchen_id = k.kitchen_id ORDER BY o.order_id DESC";
                        $res_orders = $conn->query($sql_orders);
                        if ($res_orders && $res_orders->num_rows > 0) {
                            while($row = $res_orders->fetch_assoc()) {
                                $status_badge = 'badge-pending';
                                if ($row['status'] == 'delivered') $status_badge = 'badge-active';
                                elseif ($row['status'] == 'cancelled') $status_badge = 'badge-cancelled';
                                
                                echo "<tr>
                                    <td><b>#{$row['order_id']}</b></td>
                                    <td>".htmlspecialchars($row['phone'])."</td>
                                    <td>".htmlspecialchars($row['kitchen_name'])."</td>
                                    <td>₹".htmlspecialchars($row['total_amount'])."</td>
                                    <td><span class='badge {$status_badge}'>".htmlspecialchars($row['status'])."</span></td>
                                    <td>" . ($row['status'] != 'cancelled' && $row['status'] != 'delivered' ? "<a href='cancel_order.php?id={$row['order_id']}' class='btn btn-reject' onclick='return confirm(\"Are you sure you want to cancel this order?\")'><i class='fas fa-ban'></i> Cancel</a>" : "<span style='color:#ccc;'>-</span>") . "</td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center; color:#7f8c8d; padding:40px;'>No orders have been placed yet.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>