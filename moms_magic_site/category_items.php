<?php 
session_start();
include 'config/db_connect.php'; 

$category_name = isset($_GET['category']) ? htmlspecialchars($_GET['category']) : '';

if (empty($category_name)) {
    header("Location: index.php");
    exit;
}

$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
$cart_total = 0;
if(isset($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) {
        $cart_total += ($item['price'] * $item['qty']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $category_name; ?> Options | Mom's Magic</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f5f5f5; margin: 0; padding: 0; }
        
        /* HEADER */
        .top-nav { background: white; padding: 20px 10%; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; justify-content: space-between; position: sticky; top: 0; z-index: 100; align-items: center; }
        .top-nav a { text-decoration: none; font-weight: 800; color: #fc8019; font-size: 22px; display: flex; align-items: center; gap: 10px; }
        .top-nav .cart-link { color: #3d4152; font-size: 16px; font-weight: 600; }
        .cart-badge { background-color: #fc8019; color: white; padding: 2px 8px; border-radius: 50%; font-size: 12px; font-weight: bold; }
        .cart-badge.active { background-color: #48c479; }

        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .page-title { font-size: 28px; color: #282c3f; margin-bottom: 30px; border-bottom: 2px solid #eee; padding-bottom: 15px; }
        .page-title span { color: #fc8019; }

        /* ITEM GRID */
        .kitchen-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 32px; padding-bottom: 100px; }
        .kitchen-card { background: white; border-radius: 16px; overflow: hidden; transition: transform 0.2s ease, box-shadow 0.2s ease; cursor: pointer; text-decoration: none; color: inherit; display: block; border: 1px solid #eee; box-shadow: 0 4px 10px rgba(0,0,0,0.02); }
        .kitchen-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.08); }
        
        .kitchen-img-box { position: relative; width: 100%; height: 180px; overflow: hidden; }
        .kitchen-img-box img { width: 100%; height: 100%; object-fit: cover; }
        .kitchen-img-overlay { position: absolute; bottom: 0; left: 0; right: 0; height: 60px; background: linear-gradient(to bottom, rgba(0,0,0,0), rgba(0,0,0,0.8)); display: flex; align-items: flex-end; padding: 12px; }
        .kitchen-offer { font-size: 18px; font-weight: 800; color: #ffffff; letter-spacing: -0.5px; }
        
        .card-info { padding: 15px; }
        .card-info h3 { margin: 0 0 5px; font-size: 18px; color: #02060c; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .meta-rating { display: flex; align-items: center; gap: 5px; font-size: 14px; font-weight: 600; color: #fc8019; margin-bottom: 5px; }
        .meta-rating i { font-size: 14px; }
        .type, .location { color: #686b78; font-size: 13px; margin: 3px 0 0 0; }
        
        .empty-card { text-align: center; padding: 60px 20px; background: white; border-radius: 16px; width: 100%; grid-column: 1 / -1; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }

        /* CART SUMMARY POPUP BAR */
        .cart-summary-bar { position: fixed; bottom: 0; left: 0; right: 0; background: #60b246; color: white; padding: 15px 10%; display: flex; justify-content: space-between; align-items: center; z-index: 1000; box-shadow: 0 -4px 15px rgba(0,0,0,0.1); }
        .cart-summary-info { display: flex; flex-direction: column; gap: 2px; }
        .cart-summary-info .items-text { font-size: 12px; font-weight: 600; text-transform: uppercase; opacity: 0.9; }
        .cart-summary-info .price-text { font-size: 18px; font-weight: 800; }
        .cart-summary-btn { color: white; text-decoration: none; font-weight: 700; font-size: 15px; display: flex; align-items: center; gap: 8px; transition: 0.2s; }
        .cart-summary-btn:hover { opacity: 0.8; }

        /* ADD TO CART WIDGETS */
        .action-container { position: absolute; bottom: 10px; right: 10px; z-index: 10; }
        .add-btn { background: white; color: #1ba672; border: 1px solid #d4d5d9; border-radius: 6px; width: 80px; height: 32px; font-weight: 800; font-size: 13px; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.1); display: flex; justify-content: center; align-items: center; text-transform: uppercase; }
        .add-btn:hover { background: #f9f9f9; border-color: #1ba672; }
        .qty-control { background: white; border: 1px solid #1ba672; border-radius: 6px; display: flex; align-items: center; justify-content: space-between; width: 80px; height: 32px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); overflow: hidden; }
        .qty-control button { background: #fdfdfd; border: none; color: #1ba672; font-size: 16px; font-weight: bold; width: 28px; height: 100%; cursor: pointer; transition: 0.2s; padding: 0; display: flex; justify-content: center; align-items: center; }
        .qty-control button:hover { background: #e8f8f0; }
        .qty-control span { font-size: 13px; font-weight: 700; color: #1ba672; }
    </style>
</head>
<body>

    <div class="top-nav">
        <a href="index.php"><i class="fas fa-arrow-left" style="font-size:18px;"></i> Mom's Magic</a>
        <a href="checkout.php" class="cart-link">
            <i class="fas fa-shopping-cart"></i> Cart 
            <span class="cart-badge <?php echo ($cart_count > 0) ? 'active' : ''; ?>"><?php echo $cart_count; ?></span>
        </a>
    </div>

    <div class="container">
        <h1 class="page-title">Top kitchens serving <span>'<?php echo $category_name; ?>'</span></h1>
        
        <div class="kitchen-grid">
            <?php
            $cat_esc = $conn->real_escape_string($category_name);
            $sql = "SELECT mi.*, k.kitchen_name, k.city, k.kitchen_id 
                    FROM menu_items mi 
                    JOIN kitchens k ON mi.kitchen_id = k.kitchen_id 
                    WHERE k.is_active = 1 AND mi.is_available = 1 
                    AND mi.item_name LIKE '%$cat_esc%'";
            
            $result = $conn->query($sql);
            
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $item_id = $row['item_id'];
                    $item_name = addslashes($row['item_name']);
                    $item_price = $row['price'];
                    $qty_in_cart = isset($_SESSION['cart'][$item_id]) ? $_SESSION['cart'][$item_id]['qty'] : 0;
                    
                    $img = trim($row['item_image']);
                    if (empty($img)) { $img = "https://via.placeholder.com/300x200?text=Delicious+Food"; } 
                    elseif (filter_var($img, FILTER_VALIDATE_URL) || strpos($img, 'http') !== false || strpos($img, 'www.') !== false) { $img = $img; } 
                    else { $img = "uploads/" . $img; }
                    
                    $type_icon = (isset($row['type']) && $row['type'] == 'veg') ? '<span style="color:#1ba672; font-weight:bold;">🟢 Veg</span>' : '<span style="color:#e74c3c; font-weight:bold;">🔴 Non-Veg</span>';

                    $action_html = '<div id="item-action-'.$item_id.'" class="action-container" onclick="event.preventDefault();">';
                    if ($qty_in_cart > 0) {
                        $action_html .= '
                            <div class="qty-control">
                                <button onclick="updateCart(\'remove\', '.$item_id.', \''.$item_name.'\', '.$item_price.')">-</button>
                                <span>'.$qty_in_cart.'</span>
                                <button onclick="updateCart(\'add\', '.$item_id.', \''.$item_name.'\', '.$item_price.')">+</button>
                            </div>';
                    } else {
                        $action_html .= '<button class="add-btn" onclick="updateCart(\'add\', '.$item_id.', \''.$item_name.'\', '.$item_price.')">ADD</button>';
                    }
                    $action_html .= '</div>';

                    echo '
                    <a href="restaurant.php?id='.$row['kitchen_id'].'" class="kitchen-card">
                        <div class="kitchen-img-box">
                            <img src="'.$img.'" alt="Food Image">
                            <div class="kitchen-img-overlay">
                                <span class="kitchen-offer">₹'.$row['price'].'</span>
                            </div>
                            '.$action_html.'
                        </div>
                        <div class="card-info">
                            <h3>'.$row['item_name'].'</h3>
                            <div class="meta-rating"><i class="fas fa-store"></i> Sold by '.$row['kitchen_name'].'</div>
                            <p class="type">'.$type_icon.'</p>
                            <p class="location"><i class="fas fa-map-marker-alt" style="color:#999; margin-right:4px;"></i> '.$row['city'].'</p>
                        </div>
                    </a>';
                }
            } else {
                echo '<div class="empty-card">
                        <h3 style="font-size:20px; color:#282c3f; margin-bottom:10px;">No kitchens found for this item 😔</h3>
                        <p style="color:#777;">Try exploring our other delicious categories on the homepage.</p>
                      </div>';
            }
            ?>
        </div>
    </div>

    <!-- CART SUMMARY BAR -->
    <div id="cart-summary-bar" class="cart-summary-bar" style="display: <?php echo ($cart_count > 0) ? 'flex' : 'none'; ?>;">
        <div class="cart-summary-info">
            <span class="items-text" id="summary-items"><?php echo $cart_count; ?> ITEM<?php echo $cart_count > 1 ? 'S' : ''; ?></span>
            <span class="price-text" id="summary-price">₹<?php echo $cart_total; ?></span>
        </div>
        <a href="checkout.php" class="cart-summary-btn">VIEW CART <i class="fas fa-shopping-bag"></i></a>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        function updateCart(action, id, name, price) {
            $.ajax({
                url: "api_add_to_cart.php",
                method: "POST",
                data: { 
                    action: action,
                    item_id: id, 
                    item_name: name, 
                    price: price 
                },
                dataType: "json",
                success: function(response) {
                    if(response.error === 'multiple_kitchens') {
                        alert('Oops! You can only order from ONE restaurant at a time. Please clear your cart first.');
                        return;
                    }

                    // Update top cart text if it exists
                    let cartBadge = $(".cart-badge");
                    if (cartBadge.length) {
                        cartBadge.text(response.total_cart_count);
                        if (response.total_cart_count > 0) {
                            cartBadge.addClass("active");
                        } else {
                            cartBadge.removeClass("active");
                        }
                    }
                    
                    // Update bottom summary bar
                    if(response.total_cart_count > 0) {
                        $("#cart-summary-bar").css("display", "flex");
                        let itemText = response.total_cart_count == 1 ? "1 ITEM" : response.total_cart_count + " ITEMS";
                        $("#summary-items").text(itemText);
                        $("#summary-price").text("₹" + response.total_price);
                    } else {
                        $("#cart-summary-bar").css("display", "none");
                    }

                    let container = $("#item-action-" + id);
                    if(response.item_qty > 0) {
                        // Change to dynamic +/- widget
                        container.html(`
                            <div class="qty-control">
                                <button onclick="updateCart('remove', ${id}, '${name.replace(/'/g, "\\'")}', ${price})">-</button>
                                <span>${response.item_qty}</span>
                                <button onclick="updateCart('add', ${id}, '${name.replace(/'/g, "\\'")}', ${price})">+</button>
                            </div>
                        `);
                    } else {
                        // Revert back to single ADD button
                        container.html(`
                            <button class="add-btn" onclick="updateCart('add', ${id}, '${name.replace(/'/g, "\\'")}', ${price})">ADD</button>
                        `);
                    }
                },
                error: function() {
                    alert("Something went wrong!");
                }
            });
        }
    </script>
</body>
</html>