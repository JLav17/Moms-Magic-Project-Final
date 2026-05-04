<?php
session_start();
include 'config/db_connect.php';

// Check login
if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// --- DELETE ORDER LOGIC ---
if(isset($_POST['delete_order'])) {
    $del_id = intval($_POST['order_id']);
    $conn->query("DELETE FROM orders WHERE order_id='$del_id' AND user_id='$user_id'");
    echo "<script>alert('Order removed from history successfully!'); window.location.href='my_orders.php';</script>";
    exit;
}

// --- CANCEL ORDER LOGIC ---
if(isset($_POST['cancel_order'])) {
    $cancel_id = intval($_POST['order_id']);
    
    // Pehle order ka amount nikalo refund ke liye
    $check_order = $conn->query("SELECT total_amount FROM orders WHERE order_id='$cancel_id' AND user_id='$user_id' AND status='pending'");
    
    if($check_order && $check_order->num_rows > 0) {
        $refund_amt = $check_order->fetch_assoc()['total_amount'];
        
        // Status cancel karo
        $conn->query("UPDATE orders SET status='cancelled' WHERE order_id='$cancel_id'");
        
        // Wallet me paise wapas daalo
        $conn->query("UPDATE users SET wallet_balance = wallet_balance + $refund_amt WHERE user_id='$user_id'");
        
        echo "<script>alert('Order cancelled successfully! ₹$refund_amt has been refunded to your Magic Wallet.'); window.location.href='my_orders.php';</script>";
    } else {
        echo "<script>alert('Order cannot be cancelled at this stage.'); window.location.href='my_orders.php';</script>";
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Past Orders | Mom's Magic</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- LEAFLET.JS FOR LIVE MAP -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <style>
        body { font-family: 'Poppins', sans-serif; background: #e9ecee; padding: 0; margin: 0; }
        .header { background: white; padding: 20px 10%; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100; display: flex; justify-content: space-between; align-items: center; }
        .header a { text-decoration: none; color: #282c3f; font-weight: 800; font-size: 24px; display: flex; align-items: center; gap: 10px; }
        
        .container { max-width: 700px; margin: 40px auto; padding: 0 20px; }
        .section-title { font-size: 20px; color: #282c3f; font-weight: 800; margin: 30px 0 20px; letter-spacing: -0.5px; text-transform: uppercase; }

        .order-card { background: white; padding: 25px; margin-bottom: 25px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #eee; transition: 0.3s; }
        .order-card:hover { box-shadow: 0 8px 25px rgba(0,0,0,0.08); }
        
        .order-header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px dashed #d4d5d9; padding-bottom: 15px; margin-bottom: 20px; }
        .order-header h3 { margin: 0; font-size: 18px; color: #3e4152; font-weight: 700; }
        .order-date { font-size: 12px; color: #777; font-weight: 400; margin-top: 5px; display: block; }
        
        .status-badge { padding: 6px 14px; border-radius: 6px; font-size: 12px; font-weight: 700; text-transform: uppercase; display: inline-flex; align-items: center; gap: 6px; }
        
        /* Status Colors */
        .bg-pending { background: #fff4e5; color: #f39c12; }
        .bg-cooking { background: #e8f0fe; color: #3498db; }
        .bg-out_for_delivery { background: #fcf8e3; color: #f1c40f; }
        .bg-delivered { background: #e8f8f0; color: #1ba672; }
        .bg-cancelled { background: #fceceb; color: #e74c3c; }

        .item-row { display: flex; justify-content: space-between; font-size: 14px; color: #3e4152; font-weight: 500; margin-bottom: 10px; }
        .qty-badge { border: 1px solid #e1e5ee; padding: 2px 6px; border-radius: 4px; font-size: 11px; margin-left: 8px; color: #686b78; }
        
        .order-footer { margin-top: 20px; border-top: 1px dashed #d4d5d9; padding-top: 20px; display: flex; justify-content: space-between; align-items: center; }
        .total-price { font-weight: 800; font-size: 18px; color: #282c3f; }
        .reorder-btn { background: #fc8019; color: white; border: none; padding: 10px 20px; font-weight: bold; cursor: pointer; text-decoration: none; border-radius: 6px; font-size: 14px; transition: 0.3s; }
        .reorder-btn:hover { background: #e67e22; box-shadow: 0 4px 10px rgba(252,128,25,0.3); }
        
        .empty-state { text-align: center; padding: 60px 20px; background: white; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-top: 40px; }

        /* TRACKING TIMELINE STYLES */
        .tracking-box { background: #fdfdfd; border: 1px solid #eee; border-radius: 12px; padding: 20px; margin-bottom: 20px; }
        
        /* LIVE MAP STYLES */
        .live-map-container { position: relative; width: 100%; height: 250px; overflow: hidden; z-index: 1; background: #e9ecee; }
        .live-map { width: 100%; height: 100%; }
        .live-badge { position: absolute; top: 10px; left: 10px; background: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 800; color: #2ecc71; display: flex; align-items: center; gap: 6px; z-index: 400; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .distance-badge { position: absolute; top: 10px; right: 10px; background: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 800; color: #3e4152; display: flex; align-items: center; gap: 6px; z-index: 400; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .live-dot { width: 8px; height: 8px; background: #2ecc71; border-radius: 50%; animation: pulse-green 1.5s infinite; }
        .store-pin-leaflet { background: #fc8019; color: white; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 14px; border: 3px solid white; box-shadow: 0 4px 10px rgba(252, 128, 25, 0.4); }
        .home-pin-leaflet { background: #3498db; color: white; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 14px; border: 3px solid white; box-shadow: 0 4px 10px rgba(52, 152, 219, 0.4); }
        .bike-pin-leaflet { font-size: 32px; line-height: 30px; text-align: center; filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.4)); margin-top: -15px; margin-left: -15px; }

        /* MODERN TRACKING UI */
        .active-order-card { background: white; margin-bottom: 35px; border-radius: 24px; box-shadow: 0 10px 40px rgba(252, 128, 25, 0.12); border: 1px solid rgba(252, 128, 25, 0.2); overflow: hidden; }
        .active-order-header { padding: 25px; background: linear-gradient(to right, #fffdfa, #fff); border-bottom: 1px solid #fce8d5; display: flex; justify-content: space-between; align-items: center; }
        .eta-box { text-align: right; background: white; padding: 10px 18px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); border: 1px solid #f0f0f5; }
        .valet-card-modern { background: white; padding: 18px 25px; border-radius: 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); margin: -50px 25px 25px; position: relative; z-index: 10; border: 1px solid #eee; }
        .valet-img { width: 50px; height: 50px; border-radius: 50%; background: #eee; object-fit: cover; }
        .valet-info h4 { margin: 0; font-size: 16px; color: #282c3f; font-weight: 700; display: flex; align-items: center; gap: 6px; }
        .valet-info h4 i { color: #1ba672; font-size: 14px; }
        .valet-info p { margin: 2px 0 0; font-size: 13px; color: #777; font-weight: 500; }
        .valet-call { margin-left: auto; width: 45px; height: 45px; background: #e8f8f0; color: #1ba672; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 20px; text-decoration: none; transition: 0.3s; }
        .valet-call:hover { background: #1ba672; color: white; transform: scale(1.05); }

        .timeline-modern { position: relative; padding-left: 45px; margin: 20px 25px 30px; }
        .timeline-modern::before { content: ''; position: absolute; left: 16px; top: 10px; bottom: 30px; width: 2px; background: #e9ecee; }
        .step-modern { position: relative; margin-bottom: 35px; }
        .step-modern:last-child { margin-bottom: 0; }
        .step-icon { position: absolute; left: -45px; top: 0; width: 34px; height: 34px; border-radius: 50%; background: white; border: 2px solid #e9ecee; display: flex; justify-content: center; align-items: center; font-size: 14px; color: #a9abb5; z-index: 2; transition: 0.3s; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        
        .step-modern.step-done .step-icon { background: #1ba672; border-color: #1ba672; color: white; }
        .step-modern.step-current .step-icon { background: #fc8019; border-color: #fc8019; color: white; box-shadow: 0 0 0 5px rgba(252, 128, 25, 0.2); animation: pulse-icon 1.5s infinite; }
        
        .step-content h4 { margin: 0; font-size: 15px; color: #a9abb5; font-weight: 700; transition: 0.3s; }
        .step-content p { margin: 4px 0 0; font-size: 13px; color: #babbc5; font-weight: 500; transition: 0.3s; }
        
        .step-modern.step-done .step-content h4, .step-modern.step-current .step-content h4 { color: #282c3f; }
        .step-modern.step-done .step-content p, .step-modern.step-current .step-content p { color: #686b78; }

        .active-items-list { background: #fdfdfd; padding: 20px 25px; border-top: 1px dashed #e9ecee; }

        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(252, 128, 25, 0.4); } 70% { box-shadow: 0 0 0 10px rgba(252, 128, 25, 0); } 100% { box-shadow: 0 0 0 0 rgba(252, 128, 25, 0); } }
        @keyframes pulse-green { 0% { box-shadow: 0 0 0 0 rgba(46, 204, 113, 0.5); } 70% { box-shadow: 0 0 0 6px rgba(46, 204, 113, 0); } 100% { box-shadow: 0 0 0 0 rgba(46, 204, 113, 0); } }
        @keyframes pulse-icon { 0% { box-shadow: 0 0 0 0 rgba(252, 128, 25, 0.4); } 70% { box-shadow: 0 0 0 8px rgba(252, 128, 25, 0); } 100% { box-shadow: 0 0 0 0 rgba(252, 128, 25, 0); } }
    </style>
</head>
<body>

    <div class="header">
        <a href="index.php"><i class="fas fa-arrow-left" style="font-size:18px;"></i> Mom's Magic</a>
        <span style="font-weight:600; color:#fc8019;">Hi, <?php echo isset($_SESSION['name']) ? explode(' ', trim($_SESSION['name']))[0] : 'User'; ?> 👋</span>
    </div>

    <div class="container">

        <?php
        // --- 1. FETCH ACTIVE ORDERS ---
        $active_sql = "SELECT o.*, k.kitchen_name, k.city, k.address AS kitchen_address FROM orders o JOIN kitchens k ON o.kitchen_id = k.kitchen_id WHERE o.user_id = '$user_id' AND o.status NOT IN ('delivered', 'cancelled') ORDER BY o.order_id DESC";
        $active_result = $conn->query($active_sql);

        if ($active_result->num_rows > 0) {
            echo '<h2 class="section-title">Active Orders</h2>';
            
            while($order = $active_result->fetch_assoc()) {
                $status = $order['status'];
                
                // Determine Status Level for Tracking
                $status_level = 1;
                $eta = "30-35";
                if ($status == 'cooking') $status_level = 2;
                if ($status == 'cooking') $eta = "15-20";
                if ($status == 'out_for_delivery') $status_level = 3;
                if ($status == 'out_for_delivery') $eta = "05-10";

                echo '<div class="active-order-card">';
                
                // HEADER
                $title_text = "Tracking Order";
                if ($status == 'pending') $title_text = "Awaiting Confirmation";
                if ($status == 'cooking') $title_text = "Food is being prepared";
                if ($status == 'out_for_delivery') $title_text = "Order is on the way";
                
                echo '<div class="active-order-header">
                        <div>
                            <h3 style="margin:0; font-size:18px; color:#282c3f; font-weight:800;">'.$title_text.'</h3>
                            <p style="margin:4px 0 0; font-size:13px; color:#686b78; font-weight:500;">From <b>'.$order['kitchen_name'].'</b> • Order #'.$order['order_id'].'</p>
                        </div>
                        <div class="eta-box">
                            <span style="font-size:11px; color:#777; text-transform:uppercase; font-weight:800; letter-spacing:0.5px;">Arriving in</span>
                            <div style="font-size:22px; font-weight:800; color:#fc8019; line-height:1.2;">'.$eta.'<span style="font-size:14px; font-weight:700;"> mins</span></div>
                        </div>
                      </div>';

                // Map & Valet Info (Only show if out for delivery)
                if ($status_level == 3) {
                    echo '
                    <div style="position: relative;">
                        <div class="live-map-container">
                            <div class="live-badge"><div class="live-dot"></div> LIVE TRACKING</div>
                            <div class="distance-badge"><i class="fas fa-spinner fa-spin" style="color:#fc8019;"></i></div>
                            <div id="live-map-'.$order['order_id'].'" class="live-map" data-map="true" data-kitchen="'.htmlspecialchars($order['kitchen_address'] . ', ' . $order['city']).'" data-kitchen-city="'.htmlspecialchars($order['city']).'" data-delivery="'.htmlspecialchars($order['delivery_address']).'"></div>
                        </div>
                        
                        <div class="valet-card-modern">
                            <img src="https://images.unsplash.com/photo-1590086782792-42dd2350140d?ixlib=rb-1.2.1&auto=format&fit=crop&w=100&q=80" class="valet-img">
                            <div class="valet-info">
                                <h4>Rahul Sharma <i class="fas fa-check-circle" title="Verified Partner"></i></h4>
                                <p>Delivery Partner • ⭐ 4.8 Rating</p>
                            </div>
                            <a href="tel:+919876543210" class="valet-call"><i class="fas fa-phone-alt"></i></a>
                        </div>
                    </div>';
                }

                // Vertical Tracking Timeline
                echo '
                        <div class="timeline-modern">
                            <div class="step-modern '.($status_level >= 1 ? ($status_level == 1 ? 'step-current' : 'step-done') : '').'">
                                <div class="step-icon"><i class="fas fa-file-invoice"></i></div>
                                <div class="step-content"><h4>Order Confirmed</h4><p>Restaurant has accepted your order.</p></div>
                            </div>
                            <div class="step-modern '.($status_level >= 2 ? ($status_level == 2 ? 'step-current' : 'step-done') : '').'">
                                <div class="step-icon"><i class="fas fa-fire-burner"></i></div>
                                <div class="step-content"><h4>Food is being prepared</h4><p>Your delicious meal is getting ready.</p></div>
                            </div>
                            <div class="step-modern '.($status_level >= 3 ? 'step-current' : '').'">
                                <div class="step-icon"><i class="fas fa-motorcycle"></i></div>
                                <div class="step-content"><h4>Out for Delivery</h4><p>Delivery partner is on the way to you.</p></div>
                            </div>
                        </div>
                      ';
                
                // Items List
                $oid = $order['order_id'];
                $items_res = $conn->query("SELECT od.*, mi.item_name FROM order_details od JOIN menu_items mi ON od.item_id = mi.item_id WHERE order_id='$oid'");
                echo '<div class="active-items-list">';
                while($item = $items_res->fetch_assoc()){
                    echo "<div class='item-row' style='margin-bottom:5px;'>
                            <span>{$item['quantity']} x {$item['item_name']}</span>
                          </div>";
                }
                echo '</div>';
                
                // Cancel Order Button (Only when pending)
                if ($status == 'pending') {
                    echo '<div style="padding: 15px 25px; background: #fffcf9; border-top: 1px solid #fce8d5; display: flex; justify-content: space-between; align-items: center;">
                            <span style="color:#e74c3c; font-size:12px; font-weight:600;"><i class="fas fa-info-circle"></i> Can only cancel before cooking starts</span>
                            <form method="POST" onsubmit="return confirm(\'Are you sure you want to cancel this order? This cannot be undone.\');" style="margin:0;">
                                <input type="hidden" name="order_id" value="'.$order['order_id'].'">
                                <button type="submit" name="cancel_order" style="background: white; color: #e74c3c; border: 1px solid #e74c3c; padding: 8px 16px; border-radius: 8px; font-weight: 700; font-size: 13px; cursor: pointer; transition: 0.3s;" onmouseover="this.style.background=\'#fceceb\'" onmouseout="this.style.background=\'white\'"><i class="fas fa-times-circle"></i> CANCEL ORDER</button>
                            </form>
                          </div>';
                }

                echo '</div>';
            }
        }
        ?>

        <?php
        // --- 2. FETCH PAST ORDERS ---
        $past_sql = "SELECT o.*, k.kitchen_name FROM orders o JOIN kitchens k ON o.kitchen_id = k.kitchen_id WHERE o.user_id = '$user_id' AND o.status IN ('delivered', 'cancelled') ORDER BY o.order_id DESC";
        $past_result = $conn->query($past_sql);

        if ($past_result->num_rows > 0 || $active_result->num_rows > 0) {
            if($past_result->num_rows > 0) echo '<h2 class="section-title">Past Orders</h2>';
            
            while($order = $past_result->fetch_assoc()) {
                $status = $order['status'];
                $class = "status-".$status; // CSS class for border color
                $bg_class = "bg-".$status;  // CSS class for badge color
                
                // Icon and Text assignment
                $status_text = strtoupper(str_replace("_", " ", $status));
                $icon = '<i class="fas fa-clock"></i>';
                if($status == 'delivered') $icon = '<i class="fas fa-check-circle"></i>';
                if($status == 'cooking') $icon = '<i class="fas fa-fire-burner"></i>';
                if($status == 'out_for_delivery') $icon = '<i class="fas fa-motorcycle"></i>';
                if($status == 'cancelled') $icon = '<i class="fas fa-times-circle"></i>';

                echo '<div class="order-card">';
                
                // Header: Order ID aur Status Badge
                echo '<div class="order-header">
                        <div>
                            <h3>'.$order['kitchen_name'].'</h3>
                            <span class="order-date">Order #'.$order['order_id'].' • '.date("d M Y, h:i A", strtotime($order['order_date'])).'</span>
                        </div>
                        <span class="status-badge '.$bg_class.'">'.$icon.' '.$status_text.'</span>
                      </div>';
                
                // Items List
                echo '<div class="item-list">';
                $oid = $order['order_id'];
                $items_res = $conn->query("SELECT od.*, mi.item_name FROM order_details od JOIN menu_items mi ON od.item_id = mi.item_id WHERE order_id='$oid'");
                
                while($item = $items_res->fetch_assoc()){
                    echo "<div class='item-row'>
                            <span>{$item['item_name']} <span class='qty-badge'>x{$item['quantity']}</span></span>
                            <span>₹".($item['price'] * $item['quantity'])."</span>
                          </div>";
                }
                echo '</div>';

                // Footer: Total Price and Action
                echo '<div class="order-footer">
                        <span class="total-price">Total Bill: ₹'.$order['total_amount'].'</span>
                        <div style="display:flex; gap:10px;">
                            <form method="POST" onsubmit="return confirm(\'Are you sure you want to remove this order from your history?\');">
                                <input type="hidden" name="order_id" value="'.$order['order_id'].'">
                                <button type="submit" name="delete_order" class="reorder-btn" style="background:#fff5f5; color:#e74c3c; border:1px solid #fceceb;">DELETE</button>
                            </form>
                            <a href="restaurant.php?id='.$order['kitchen_id'].'" class="reorder-btn">REORDER</a>
                        </div>
                      </div>';
                
                echo '</div>';
            }
        } else {
            echo "<div class='empty-state'>
                    <img src='https://media-assets.swiggy.com/swiggy/image/upload/fl_lossy,f_auto,q_auto,w_400/Food_Delivery_App_Empty_Cart_2x_yeyz1b' width='200' style='margin-bottom: 20px;' alt='No orders'>
                    <h3 style='color: #282c3f; margin: 0 0 10px;'>No orders placed yet</h3>
                    <p style='color: #686b78; margin-bottom: 20px; font-size: 14px;'>Hungry? Let's fix that.</p>
                    <a href='index.php' class='reorder-btn'>BROWSE RESTAURANTS</a>
                  </div>";
        }
        ?>
    </div>

    <!-- LIVE TRACKING JAVASCRIPT -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let maps = document.querySelectorAll('.live-map');
            
            maps.forEach(async function(mapDiv) {
                let mapId = mapDiv.id;
                let kitchenQuery = mapDiv.getAttribute('data-kitchen');
                let kitchenCity = mapDiv.getAttribute('data-kitchen-city');
                let deliveryQuery = mapDiv.getAttribute('data-delivery');
                
                // Default coordinates fallback (Delhi)
                let restLat = 28.6139, restLng = 77.2090;
                let homeLat = 28.6289, homeLng = 77.2240;

                try {
                    // 1. Fetch real coordinates for the Restaurant (Origin)
                    let res1 = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(kitchenQuery + ', India')}`);
                    let data1 = await res1.json();
                    
                    if (data1 && data1.length > 0) {
                        restLat = parseFloat(data1[0].lat);
                        restLng = parseFloat(data1[0].lon);
                    } else if (kitchenCity) {
                        // Fallback: Agar exact address nahi mila, to kam se kam City search karo
                        let resCity = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(kitchenCity + ', India')}`);
                        let dataCity = await resCity.json();
                        if (dataCity && dataCity.length > 0) {
                            restLat = parseFloat(dataCity[0].lat);
                            restLng = parseFloat(dataCity[0].lon);
                        }
                    }
                    
                    // Delay 1 second to respect free API rate limits
                    await new Promise(r => setTimeout(r, 1000));
                    
                    // 2. Fetch real coordinates for Customer (Destination)
                    let res2 = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(deliveryQuery + ', India')}`);
                    let data2 = await res2.json();
                    
                    if (data2 && data2.length > 0) {
                        homeLat = parseFloat(data2[0].lat);
                        homeLng = parseFloat(data2[0].lon);
                    } else {
                        // Fallback: Drop user pin slightly near the restaurant
                        homeLat = restLat + 0.015;
                        homeLng = restLng + 0.015;
                    }
                } catch (error) {
                    console.error("Geocoding failed, falling back to defaults.");
                }
                
                // Initialize Map (Disable dragging/zooming so it acts like a clean UI widget)
                let map = L.map(mapId, { zoomControl: false, dragging: false, scrollWheelZoom: false }).setView([restLat, restLng], 14);

                // Add a clean, muted map style (similar to Blinkit/Swiggy)
                L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                    attribution: ''
                }).addTo(map);

                // Calculate Distance using Leaflet's built in method
                let distMeters = map.distance([restLat, restLng], [homeLat, homeLng]);
                let distKm = (distMeters / 1000).toFixed(1);
                let distBadge = mapDiv.parentElement.querySelector('.distance-badge');
                if(distBadge) {
                    distBadge.innerHTML = '<i class="fas fa-route" style="color:#fc8019;"></i> ' + distKm + ' km';
                }

                // Create custom HTML icons
                let restIcon = L.divIcon({ className: 'store-pin-leaflet', html: '<i class="fas fa-store"></i>', iconSize: [28,28] });
                let homeIcon = L.divIcon({ className: 'home-pin-leaflet', html: '<i class="fas fa-home"></i>', iconSize: [28,28] });
                let bikeIcon = L.divIcon({ className: 'bike-pin-leaflet', html: '🛵', iconSize: [30,30] });

                // Add pins to map
                L.marker([restLat, restLng], {icon: restIcon}).addTo(map);
                L.marker([homeLat, homeLng], {icon: homeIcon}).addTo(map);

                // Draw dashed route line
                let polyline = L.polyline([[restLat, restLng], [homeLat, homeLng]], { color: '#1ba672', weight: 4, dashArray: '5, 8' }).addTo(map);
                map.fitBounds(polyline.getBounds(), { padding: [40, 40] });

                // Animate Bike along the line
                let bikeMarker = L.marker([restLat, restLng], {icon: bikeIcon}).addTo(map);
                let progress = 0;
                
                setInterval(() => {
                    progress += 0.005; // Speed of the bike
                    if(progress > 1) progress = 0; // Reset when it reaches home
                    
                    let currentLat = restLat + (homeLat - restLat) * progress;
                    let currentLng = restLng + (homeLng - restLng) * progress;
                    bikeMarker.setLatLng([currentLat, currentLng]);
                }, 50);
            });
        });
    </script>
</body>
</html>