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
    <title>Manage Menu Items | Admin</title>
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
        .add-btn { background: #fc8019; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 14px; transition: 0.3s; display: inline-flex; align-items: center; gap: 5px; }
        .add-btn:hover { background: #e67e22; }

        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ecf0f1; vertical-align: middle; }
        th { background: #f9fafb; font-size: 13px; text-transform: uppercase; color: #95a5a6; }
        td { font-size: 14px; color: #34495e; }
        
        .item-img { width: 60px; height: 60px; border-radius: 8px; object-fit: cover; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        
        .btn { padding: 6px 12px; border-radius: 4px; text-decoration: none; color: white; font-weight: 600; font-size: 12px; display: inline-flex; align-items: center; gap: 5px; transition: 0.2s; border: none; cursor: pointer; }
        .btn-edit { background: #3498db; } .btn-edit:hover { background: #2980b9; }
        .btn-reject { background: #e74c3c; } .btn-reject:hover { background: #c0392b; }
        
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .badge-active { background: #e8f8f0; color: #1ba672; }
        .badge-cancelled { background: #fceceb; color: #e74c3c; }
    </style>
</head>
<body>
    <div class="main-header">
        <h1><i class="fas fa-list-alt"></i> Menu Catalog</h1>
        <div class="header-actions">
            <a href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>
    </div>

    <div class="container">
        <div class="content-box">
            <div class="box-header">
                <h2><i class="fas fa-hamburger" style="color:#fc8019;"></i> All Menu Items</h2>
                <a href="add_item.php" class="add-btn"><i class="fas fa-plus"></i> Add New Item</a>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Item Name</th>
                            <th>Restaurant</th>
                            <th>Type</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql_items = "SELECT mi.*, k.kitchen_name FROM menu_items mi JOIN kitchens k ON mi.kitchen_id = k.kitchen_id ORDER BY mi.item_id DESC";
                        $res_items = $conn->query($sql_items);
                        if ($res_items && $res_items->num_rows > 0) {
                            while($row = $res_items->fetch_assoc()) {
                                $status = $row['is_available'] ? '<span class="badge badge-active">Available</span>' : '<span class="badge badge-cancelled">Sold Out</span>';
                                $type = $row['type'] == 'veg' ? '🟢 Veg' : '🔴 Non-Veg';
                                
                                // Image handling
                                $img_path = $row['item_image'];
                                if (empty($img_path)) {
                                    $img_src = "https://via.placeholder.com/60?text=Food";
                                } elseif (strpos($img_path, 'http') !== 0 && strpos($img_path, 'data:image') !== 0) {
                                    $img_src = "../uploads/" . $img_path;
                                } else {
                                    $img_src = $img_path;
                                }

                                echo "<tr>
                                    <td><img src='{$img_src}' class='item-img' alt='Item Image'></td>
                                    <td><b>".htmlspecialchars($row['item_name'])."</b></td>
                                    <td>".htmlspecialchars($row['kitchen_name'])."</td>
                                    <td>{$type}</td>
                                    <td>₹".htmlspecialchars($row['price'])."</td>
                                    <td>$status</td>
                                    <td style='display:flex; gap:10px; margin-top: 15px;'>
                                        <a href='edit_item.php?id={$row['item_id']}' class='btn btn-edit'><i class='fas fa-edit'></i> Edit</a>
                                        <a href='delete_item.php?id={$row['item_id']}' class='btn btn-reject' onclick='return confirm(\"Are you sure you want to delete this item?\")'><i class='fas fa-trash'></i> Delete</a>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' style='text-align:center; color:#7f8c8d; padding: 40px;'>No menu items found. Start by adding new items.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>