<?php
session_start();
include '../config/db_connect.php';

// Check Login & Admin Role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    // Redirect to index if not admin
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Portal | Mom's Magic</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* New styles from partner dashboard */
        body { font-family: 'Poppins', sans-serif; background: #f4f7f6; margin: 0; padding: 0; }
        .main-header { background: #2c3e50; color: white; padding: 20px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        .main-header h1 { margin: 0; font-size: 24px; }
        .main-header a { color: white; text-decoration: none; font-weight: 600; }
        .container { padding: 30px 5%; }

        /* Stats Grid */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 20px; }
        .stat-card .icon { font-size: 32px; width: 60px; height: 60px; border-radius: 50%; display: flex; justify-content: center; align-items: center; }
        .stat-card .info h3 { margin: 0; font-size: 24px; color: #2c3e50; }
        .stat-card .info p { margin: 0; color: #7f8c8d; }
        
        /* Stat Card Colors */
        .users .icon { background: #eaf2f8; color: #3498db; }
        .kitchens .icon { background: #e8f8f0; color: #1abc9c; }
        .orders .icon { background: #fef9e7; color: #f1c40f; }
        .revenue .icon { background: #fdedec; color: #e74c3c; }

        /* Action Buttons Grid */
        .actions-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 30px; }
        .action-btn-card { background: white; padding: 20px; border-radius: 10px; text-decoration: none; color: #34495e; font-weight: 600; font-size: 15px; display: flex; align-items: center; gap: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: all 0.3s ease; border-left: 4px solid transparent; }
        .action-btn-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,0.08); }
        .action-btn-card i { font-size: 20px; width: 30px; text-align: center; }
        .action-btn-card.team { border-left-color: #3498db; } .action-btn-card.team i { color: #3498db; }
        .action-btn-card.demo { border-left-color: #2ecc71; } .action-btn-card.demo i { color: #2ecc71; }
        .action-btn-card.banners { border-left-color: #e67e22; } .action-btn-card.banners i { color: #e67e22; }
        .action-btn-card.categories { border-left-color: #8e44ad; } .action-btn-card.categories i { color: #8e44ad; }
        .action-btn-card.add-item { border-left-color: #fc8019; } .action-btn-card.add-item i { color: #fc8019; }
        .action-btn-card.manage-items { border-left-color: #9b59b6; } .action-btn-card.manage-items i { color: #9b59b6; }
        .action-btn-card.manage-orders { border-left-color: #e84393; } .action-btn-card.manage-orders i { color: #e84393; }

        /* Content Box for Tables */
        .content-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .content-box h2 { margin-top: 0; color: #34495e; border-bottom: 1px solid #ecf0f1; padding-bottom: 15px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ecf0f1; vertical-align: middle; }
        th { background: #f9fafb; font-size: 13px; text-transform: uppercase; color: #95a5a6; }
        td { font-size: 14px; color: #34495e; }
        
        /* BUTTONS */
        .btn { padding: 8px 14px; border-radius: 6px; text-decoration: none; color: white; font-weight: 600; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; transition: 0.2s; border: none; cursor: pointer; }
        .btn-approve { background: #1ba672; } .btn-approve:hover { background: #14855a; }
        .btn-reject { background: #e74c3c; } .btn-reject:hover { background: #c0392b; }
        .btn-edit { background: #3498db; } .btn-edit:hover { background: #2980b9; }
        
        /* BADGES */
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .badge-pending { background: #fef9e7; color: #f39c12; }
        .badge-active { background: #e8f8f0; color: #1ba672; }
        .badge-cancelled { background: #fceceb; color: #e74c3c; }
    </style>
</head>
<body>

    <div class="main-header">
        <h1><i class="fas fa-user-shield"></i> Admin Control Panel</h1>
        <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="container">
        <?php
        // Fetch Quick Stats for the Admin Overview
        $stat_users = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='user'")->fetch_assoc()['c'];
        $stat_kitchens = $conn->query("SELECT COUNT(*) as c FROM kitchens WHERE is_active=1")->fetch_assoc()['c'];
        $stat_orders = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
        $stat_revenue = $conn->query("SELECT SUM(total_amount) as s FROM orders WHERE status='delivered'")->fetch_assoc()['s'];
        $stat_revenue = $stat_revenue ? $stat_revenue : 0;
        ?>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card users">
                <div class="icon"><i class="fas fa-users"></i></div>
                <div class="info">
                    <h3><?php echo $stat_users; ?></h3>
                    <p>Total Users</p>
                </div>
            </div>
            <div class="stat-card kitchens">
                <div class="icon"><i class="fas fa-store"></i></div>
                <div class="info">
                    <h3><?php echo $stat_kitchens; ?></h3>
                    <p>Live Kitchens</p>
                </div>
            </div>
            <div class="stat-card orders">
                <div class="icon"><i class="fas fa-box"></i></div>
                <div class="info">
                    <h3><?php echo $stat_orders; ?></h3>
                    <p>Total Orders</p>
                </div>
            </div>
            <div class="stat-card revenue">
                <div class="icon"><i class="fas fa-rupee-sign"></i></div>
                <div class="info">
                    <h3><?php echo number_format($stat_revenue, 2); ?></h3>
                    <p>Total Revenue</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons Grid -->
        <div class="actions-grid">
            <a href="manage_team.php" class="action-btn-card team"><i class="fas fa-users"></i> Manage Team</a>
            <a href="add_demo_kitchen.php" class="action-btn-card demo"><i class="fas fa-store-alt"></i> Add Demo Kitchen</a>
            <a href="manage_banners.php" class="action-btn-card banners"><i class="fas fa-images"></i> Manage Banners</a>
            <a href="manage_categories.php" class="action-btn-card categories"><i class="fas fa-th-list"></i> Manage Food Options</a>
            <a href="add_item.php" class="action-btn-card add-item"><i class="fas fa-plus"></i> Add Menu Item</a>
            <a href="manage_items.php" class="action-btn-card manage-items"><i class="fas fa-list-alt"></i> Manage Menu Items</a>
            <a href="manage_orders.php" class="action-btn-card manage-orders"><i class="fas fa-shopping-bag"></i> Manage Orders</a>
        </div>

        <!-- KITCHENS MANAGEMENT -->
        <div class="content-box">
            <h2><i class="fas fa-store" style="color:#1abc9c;"></i> Kitchens Management</h2>
            
            <!-- PENDING KITCHEN REQUESTS -->
            <h3 style="font-size: 16px; color: #f39c12; margin-top: 30px; margin-bottom: 10px;">Pending Requests</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Kitchen Name</th>
                                <th>Owner Details</th>
                                <th>City</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql_pending = "SELECT k.*, u.phone, u.full_name AS owner_name FROM kitchens k JOIN users u ON k.owner_id = u.user_id WHERE k.is_active = 0";
                            $result_pending = $conn->query($sql_pending);
                            if ($result_pending->num_rows > 0) {
                                while($row = $result_pending->fetch_assoc()) {
                                    echo "<tr>
                                        <td><b>".htmlspecialchars($row['kitchen_name'])."</b><br><small style='color:#1ba672; font-weight:600;'><i class='fas fa-certificate'></i> FSSAI: ".htmlspecialchars($row['fssai_number'])."</small></td>
                                        <td><b>".htmlspecialchars($row['owner_name'])."</b><br><small style='color:#7f8c8d;'><i class='fas fa-phone-alt'></i> +91 ".htmlspecialchars($row['phone'])."</small></td>
                                        <td>".htmlspecialchars($row['city'])."</td>
                                        <td><span class='badge badge-pending'>Pending</span></td>
                                        <td style='display:flex; gap:10px;'>
                                            <a href='approve.php?id={$row['kitchen_id']}' class='btn btn-approve'><i class='fas fa-check'></i> Approve</a>
                                            <a href='reject.php?id={$row['kitchen_id']}' class='btn btn-reject' onclick='return confirm(\"Reject & Delete?\")'><i class='fas fa-times'></i> Reject</a>
                                        </td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' style='text-align:center; color:#7f8c8d;'>No pending requests.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

            <!-- LIVE KITCHENS -->
            <h3 style="font-size: 16px; color: #1ba672; margin-top: 40px; margin-bottom: 10px;">Live Kitchens</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Kitchen Name</th>
                                <th>Owner Details</th>
                                <th>City</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql_active = "SELECT k.*, u.full_name AS owner_name, u.phone AS owner_phone FROM kitchens k JOIN users u ON k.owner_id = u.user_id WHERE k.is_active = 1";
                            $result_active = $conn->query($sql_active);
                            if ($result_active->num_rows > 0) {
                                while($row = $result_active->fetch_assoc()) {
                                    echo "<tr>
                                        <td><b>".htmlspecialchars($row['kitchen_name'])."</b><br><small style='color:#1ba672; font-weight:600;'><i class='fas fa-certificate'></i> FSSAI: ".htmlspecialchars($row['fssai_number'])."</small></td>
                                        <td><b>".htmlspecialchars($row['owner_name'])."</b><br><small style='color:#7f8c8d;'><i class='fas fa-phone-alt'></i> +91 ".htmlspecialchars($row['owner_phone'])."</small></td>
                                        <td>".htmlspecialchars($row['city'])."</td>
                                        <td><span class='badge badge-active'>Live</span></td>
                                        <td style='display:flex; gap:10px;'>
                                            <a href='edit_kitchen.php?id={$row['kitchen_id']}' class='btn btn-edit'><i class='fas fa-edit'></i> Edit</a>
                                            <a href='reject.php?id={$row['kitchen_id']}' class='btn btn-reject' onclick='return confirm(\"Completely delete this kitchen?\")'><i class='fas fa-trash'></i> Delete</a>
                                        </td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' style='text-align:center; color:#7f8c8d;'>No active kitchens.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
        </div>
    </div>

</body>
</html>