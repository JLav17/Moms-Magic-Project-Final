<?php
session_start();

if(isset($_POST['item_id'])) {
    
    $id = $_POST['item_id'];
    $action = isset($_POST['action']) ? $_POST['action'] : 'add';

    include 'config/db_connect.php';
    $item_query = $conn->query("SELECT kitchen_id FROM menu_items WHERE item_id = '$id'");
    $k_id = ($item_query && $item_query->num_rows > 0) ? $item_query->fetch_assoc()['kitchen_id'] : 0;

    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
        $_SESSION['cart_kitchen_id'] = $k_id;
    }

    if($action == 'add') {
        // Alert if user tries to add from a different kitchen
        if(count($_SESSION['cart']) > 0 && isset($_SESSION['cart_kitchen_id']) && $_SESSION['cart_kitchen_id'] != $k_id) {
            echo json_encode(['error' => 'multiple_kitchens']);
            exit;
        }
        $_SESSION['cart_kitchen_id'] = $k_id; // Set current kitchen lock

        $name = $_POST['item_name'];
        $price = $_POST['price'];

        if(isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] += 1;
        } else {
            $_SESSION['cart'][$id] = array(
                'name' => $name,
                'price' => $price,
                'qty' => 1
            );
        }
    } elseif($action == 'remove') {
        if(isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] -= 1;
            if($_SESSION['cart'][$id]['qty'] <= 0) {
                unset($_SESSION['cart'][$id]);
            }
        }
        if(count($_SESSION['cart']) == 0) {
            unset($_SESSION['cart_kitchen_id']); // Reset lock if cart is empty
        }
    }

    $total_cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
    $item_qty = isset($_SESSION['cart'][$id]) ? $_SESSION['cart'][$id]['qty'] : 0;

    // Calculate total price of the cart
    $total_price = 0;
    if(isset($_SESSION['cart'])) {
        foreach($_SESSION['cart'] as $item) {
            $total_price += ($item['price'] * $item['qty']);
        }
    }

    echo json_encode([
        'total_cart_count' => $total_cart_count,
        'item_qty' => $item_qty,
        'total_price' => $total_price
    ]);
}
?>