<?php
include 'config/db_connect.php';

if(isset($_GET['q'])) {
    $q = $conn->real_escape_string($_GET['q']);
    $html = '';

    // 1. Search Kitchens
    $sql_k = "SELECT kitchen_id, kitchen_name FROM kitchens WHERE kitchen_name LIKE '%$q%' AND is_active = 1 LIMIT 3";
    $res_k = $conn->query($sql_k);
    if ($res_k && $res_k->num_rows > 0) {
        while($row = $res_k->fetch_assoc()) {
            $html .= '<a href="restaurant.php?id='.$row['kitchen_id'].'" class="autocomplete-item">
                        <i class="fas fa-store" style="color:#1ba672;"></i> 
                        <span>'.$row['kitchen_name'].' <small style="color:#999; font-weight:normal;">(Restaurant)</small></span>
                      </a>';
        }
    }

    // 2. Search Categories
    $sql_c = "SELECT name FROM food_categories WHERE name LIKE '%$q%' AND is_active = 1 LIMIT 3";
    $res_c = $conn->query($sql_c);
    if ($res_c && $res_c->num_rows > 0) {
        while($row = $res_c->fetch_assoc()) {
            $html .= '<a href="category_items.php?category='.urlencode($row['name']).'" class="autocomplete-item">
                        <i class="fas fa-utensils" style="color:#fc8019;"></i> 
                        <span>'.$row['name'].' <small style="color:#999; font-weight:normal;">(Category)</small></span>
                      </a>';
        }
    }

    // 3. Search Menu Items (Using DISTINCT to avoid dupes)
    $sql_m = "SELECT DISTINCT item_name FROM menu_items WHERE item_name LIKE '%$q%' AND is_available = 1 LIMIT 4";
    $res_m = $conn->query($sql_m);
    if ($res_m && $res_m->num_rows > 0) {
        while($row = $res_m->fetch_assoc()) {
            $html .= '<a href="index.php?search='.urlencode($row['item_name']).'#kitchen-section" class="autocomplete-item">
                        <i class="fas fa-hamburger" style="color:#3498db;"></i> 
                        <span>'.$row['item_name'].' <small style="color:#999; font-weight:normal;">(Dish)</small></span>
                      </a>';
        }
    }

    if(empty($html)) {
        $html = '<div class="autocomplete-item" style="cursor:default; color:#999; justify-content:center; font-weight:400;">No matches found 😔</div>';
    }
    echo $html;
}
?>