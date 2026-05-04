<?php
session_start();
include 'config/db_connect.php';

// Check karo URL mein ID aayi hai ya nahi (restaurant.php?id=1)
if(isset($_GET['id'])) {
    $kitchen_id = $_GET['id'];
    
    // Kitchen Details Fetch Karo
    $sql_k = "SELECT * FROM kitchens WHERE kitchen_id = '$kitchen_id'";
    $kitchen = $conn->query($sql_k)->fetch_assoc();
} else {
    header("Location: index.php"); // Agar ID nahi hai to wapis home bhejo
}

// Get current cart count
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
    <title><?php echo $kitchen['kitchen_name']; ?> | Menu</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Poppins', sans-serif; background: #f5f5f5; }
        
        /* HEADER STYLE */
        .res-header { background: #171a29; color: white; padding: 40px 10%; display: flex; align-items: center; gap: 30px; }
        .res-img { width: 200px; height: 150px; object-fit: cover; border-radius: 10px; }
        .res-info h1 { margin: 0; font-size: 32px; }
        .res-info p { opacity: 0.8; margin-top: 5px; }
        
        /* MENU LIST STYLE */
        .menu-container { padding: 40px 20% 100px; } /* Added bottom padding so the floating bar doesn't hide the last item */
        .menu-item { display: flex; justify-content: space-between; background: white; padding: 20px; margin-bottom: 20px; border-radius: 10px; border-bottom: 1px solid #e0e0e0; }
        .item-info { width: 70%; }
        .veg-badge { color: green; border: 1px solid green; padding: 2px 5px; font-size: 10px; border-radius: 3px; }
        .non-veg-badge { color: red; border: 1px solid red; padding: 2px 5px; font-size: 10px; border-radius: 3px; }
        
        .item-img-box { position: relative; width: 120px; height: 100px; }
        .item-img-box img { width: 100%; height: 100%; object-fit: cover; border-radius: 10px; }
        
        .add-btn {
            position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%);
            background: white; color: #1ba672; border: 1px solid #d4d5d9; border-radius: 6px;
            width: 90px; height: 36px; font-weight: 800; font-size: 14px; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex; justify-content: center; align-items: center;
        }
        .add-btn:hover { background: #f9f9f9; border-color: #1ba672; }

        .qty-control {
            position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%);
            background: white; border: 1px solid #1ba672; border-radius: 6px;
            display: flex; align-items: center; justify-content: space-between;
            width: 90px; height: 36px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .qty-control button {
            background: #fdfdfd; border: none; color: #1ba672; font-size: 18px;
            font-weight: bold; width: 32px; height: 100%; cursor: pointer; transition: 0.2s;
        }
        .qty-control button:hover { background: #e8f8f0; }
        .qty-control span { font-size: 14px; font-weight: 700; color: #1ba672; }

        /* Top Bar for Navigation */
        .top-nav { background: white; padding: 10px 10%; box-shadow: 0 2px 5px rgba(0,0,0,0.05); display: flex; justify-content: space-between; }
        .top-nav a { text-decoration: none; font-weight: 600; color: #333; }

        /* CART SUMMARY POPUP BAR */
        .cart-summary-bar { position: fixed; bottom: 0; left: 0; right: 0; background: #60b246; color: white; padding: 15px 10%; display: flex; justify-content: space-between; align-items: center; z-index: 1000; box-shadow: 0 -4px 15px rgba(0,0,0,0.1); }
        .cart-summary-info { display: flex; flex-direction: column; gap: 2px; }
        .cart-summary-info .items-text { font-size: 12px; font-weight: 600; text-transform: uppercase; opacity: 0.9; }
        .cart-summary-info .price-text { font-size: 18px; font-weight: 800; }
        .cart-summary-btn { color: white; text-decoration: none; font-weight: 700; font-size: 15px; display: flex; align-items: center; gap: 8px; transition: 0.2s; }
        .cart-summary-btn:hover { opacity: 0.8; }
    </style>
</head>
<body>

    <div class="top-nav">
        <a href="index.php" style="color: #fc8019;">&larr; Back to Home</a>
        <a href="checkout.php">🛒 Cart <span id="cart-count">(<?php echo $cart_count; ?>)</span></a>
    </div>

    <div class="res-header">
        <?php 
            $header_img = trim($kitchen['image']);
            if (empty($header_img)) {
                // Default Image
                $header_img = "https://b.zmtcdn.com/data/pictures/chains/1/18412861/b92f952136055f24da0300a75d1d6402.jpg";
            } elseif (filter_var($header_img, FILTER_VALIDATE_URL) || strpos($header_img, 'http') !== false || strpos($header_img, 'www.') !== false || strpos($header_img, 'data:image') === 0) {
                // Agar URL hai to waise hi rahega
            } else {
                // Local File
                $header_img = "uploads/" . $header_img;
            }
        ?>
        <img src="<?php echo $header_img; ?>" class="res-img">
        <div class="res-info">
            <h1><?php echo $kitchen['kitchen_name']; ?></h1>
            <p><?php echo $kitchen['address']; ?> | <?php echo $kitchen['city']; ?></p>
            <p>⭐ 4.5 Rating • 35 mins delivery</p>
        </div>
    </div>

    <div class="menu-container">
        <!-- HYBRID MODEL: CUSTOM FOOD REQUEST BANNER -->
        <div style="background: #fffcf9; border: 1px dashed #fc8019; padding: 20px; border-radius: 12px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <h3 style="margin: 0; color: #fc8019; font-size: 18px;">Craving something special? 🍲</h3>
                <p style="margin: 5px 0 0; color: #686b78; font-size: 14px;">Tell the home chef exactly what you want, and they will make it for you!</p>
            </div>
            <button onclick="document.getElementById('customModal').style.display='flex'" style="background: #fc8019; color: white; padding: 10px 20px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; white-space: nowrap; box-shadow: 0 4px 10px rgba(252, 128, 25, 0.2);"><i class="fas fa-magic"></i> Request Custom Food</button>
        </div>

        <!-- CUSTOM FOOD MODAL -->
        <div id="customModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:2000; justify-content:center; align-items:center;">
            <div style="background:white; padding:30px; border-radius:16px; width:400px; max-width:90%; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <h3 style="margin-top:0; color:#282c3f;">Request Custom Food 👩‍🍳</h3>
                <p style="color:#686b78; font-size:13px; margin-bottom:20px;">Describe what you want to eat (e.g., "Bina pyaz ki dal aur 4 roti", "Karele ki sabzi", etc.)</p>
                <form action="api_custom_request.php" method="POST">
                    <input type="hidden" name="kitchen_id" value="<?php echo $kitchen_id; ?>">
                    <textarea name="request_text" rows="4" style="width:100%; padding:15px; border:1px solid #d4d5d9; border-radius:8px; margin-bottom:20px; box-sizing:border-box; font-family:inherit; outline:none;" placeholder="Type your custom food request here..." required></textarea>
                    <div style="display:flex; gap:10px;">
                        <button type="button" onclick="document.getElementById('customModal').style.display='none'" style="flex:1; background:#f4f4f5; color:#3e4152; border:none; padding:12px; border-radius:8px; cursor:pointer; font-weight:bold;">Cancel</button>
                        <button type="submit" style="flex:1; background:#1ba672; color:white; border:none; padding:12px; border-radius:8px; cursor:pointer; font-weight:bold;">Send Request</button>
                    </div>
                </form>
            </div>
        </div>

        <h2>Recommended</h2>
        <br>

        <?php
        $sql_items = "SELECT * FROM menu_items WHERE kitchen_id = '$kitchen_id' AND is_available = 1";
        $items = $conn->query($sql_items);

        if ($items->num_rows > 0) {
            while($row = $items->fetch_assoc()) {
                $type_badge = ($row['type'] == 'veg') ? '<span class="veg-badge">VEG</span>' : '<span class="non-veg-badge">NON-VEG</span>';
                
                // MENU ITEM IMAGE FIX START
                $item_img = trim($row['item_image']);
                if (empty($item_img)) {
                     $item_img = "https://via.placeholder.com/100?text=Food";
                } elseif (filter_var($item_img, FILTER_VALIDATE_URL) || strpos($item_img, 'http') !== false || strpos($item_img, 'www.') !== false || strpos($item_img, 'data:image') === 0) {
                     // Keep URL as is
                } else {
                    $item_img = "uploads/" . $item_img;
                }
                // MENU ITEM IMAGE FIX END

                $item_id = $row['item_id'];
                $item_name = addslashes($row['item_name']);
                $item_price = $row['price'];
                $qty_in_cart = isset($_SESSION['cart'][$item_id]) ? $_SESSION['cart'][$item_id]['qty'] : 0;
                
                $action_html = '<div id="item-action-'.$item_id.'">';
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
                <div class="menu-item">
                    <div class="item-info">
                        '.$type_badge.'
                        <h3>'.$row['item_name'].'</h3>
                        <p>₹'.$row['price'].'</p>
                        <p style="color:#777; font-size:14px; margin-top:10px;">'.$row['description'].'</p>
                    </div>
                    <div class="item-img-box">
                        <img src="'.$item_img.'" alt="Food">
                        '.$action_html.'
                    </div>
                </div>
                ';
            }
        } else {
            echo "<p>Menu is updating...</p>";
        }
        ?>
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

                    // Update top cart text
                    $("#cart-count").text("(" + response.total_cart_count + ")");
                    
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