<?php 
session_start();
include 'config/db_connect.php'; 

// Calculate cart count
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mom's Magic | Home Food Delivery</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* BASIC SETUP */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        html { scroll-behavior: smooth; }
        body { background-color: #f5f5f5; overflow-x: hidden; }

        /* NAVBAR */
        .navbar {
            display: flex; justify-content: space-between; align-items: center;
            padding: 15px 10%; background: white; box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            position: sticky; top: 0; z-index: 100;
            
        }
        .logo { font-size: 26px; font-weight: 800; color: #fc8019; text-decoration: none; display: flex; align-items: center; gap: 10px; }
        .nav-links { display: flex; gap: 35px; align-items: center; font-size: 16px; }
        .nav-item { text-decoration: none; color: #3d4152; font-weight: 600; display: flex; align-items: center; gap: 8px; cursor: pointer; transition: 0.3s; }
        .nav-item:hover { color: #fc8019; }

        /* CART BADGE */
        .cart-badge { background-color: #fc8019; color: white; padding: 2px 8px; border-radius: 50%; font-size: 12px; font-weight: bold; }
        .cart-badge.active { background-color: #48c479; }

        /* HERO SECTION (ORANGE STYLE) */
        .hero {
            background-color: #ff5200;
            background-image: 
                url('https://media-assets.swiggy.com/swiggy/image/upload/fl_lossy,f_auto,q_auto/portal/testing/seo-home/Veggies_new.png'),
                url('https://media-assets.swiggy.com/swiggy/image/upload/fl_lossy,f_auto,q_auto/portal/testing/seo-home/sushi.png');
            background-repeat: no-repeat, no-repeat;
            background-position: left 5% bottom, right -20px top;
            background-size: 220px, 320px;
            padding: 40px 10% 60px;
            display: flex; flex-direction: column; align-items: center;
            text-align: center;
        }
        .hero-top-bar {
            display: flex; justify-content: flex-end; width: 100%; gap: 30px; align-items: center; margin-bottom: 60px;
            position: relative; z-index: 2;
        }
        .hero-link { color: white; text-decoration: none; font-weight: 600; font-size: 16px; cursor: pointer; }
        .hero-get-app { border: 1px solid white; padding: 10px 15px; border-radius: 12px; display: flex; align-items: center; gap: 8px; color: white; font-weight: 600; text-decoration: none; }
        .hero-signin { background: black; color: white; padding: 12px 24px; border-radius: 16px; font-weight: 600; text-decoration: none; cursor: pointer; }
        
        .hero-title { font-size: 48px; font-weight: 700; color: white; letter-spacing: -0.5px; margin-bottom: 30px; width: 70%; line-height: 1.2; position: relative; z-index: 2; }
        
        .hero-search-container {
            display: flex; gap: 15px; width: 80%; max-width: 900px;
            position: relative; z-index: 2;
        }
        .hero-search-box {
            flex: 1; background: white; border-radius: 16px; display: flex; align-items: center; padding: 0 20px; height: 60px; border: 1.5px solid rgba(2,6,12,0.15); box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .hero-search-box input { border: none; outline: none; width: 100%; font-size: 18px; font-weight: 600; color: #02060c; padding-left: 15px; }
        .hero-search-box input::placeholder { color: rgba(2,6,12,0.6); font-weight: 400; }
        @media (max-width: 768px) { .hero { background-size: 120px, 160px; background-position: left bottom, right top; } .hero-search-container { flex-direction: column; width: 100%; } .hero-title { width: 100%; font-size: 36px; } .hero-top-bar { display: none; } }
        
        /* AUTOCOMPLETE DROPDOWN */
        .hero-search-box { position: relative; }
        .autocomplete-results { position: absolute; top: calc(100% + 5px); left: 0; width: 100%; background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); max-height: 350px; overflow-y: auto; z-index: 20; display: none; border: 1px solid #eee; text-align: left; }
        .autocomplete-item { padding: 15px 20px; border-bottom: 1px solid #f0f0f5; display: flex; align-items: center; gap: 15px; cursor: pointer; color: #3e4152; text-decoration: none; transition: 0.2s; font-size: 15px; font-weight: 600; }
        .autocomplete-item:hover { background: #f9f9f9; }
        .autocomplete-item:last-child { border-bottom: none; }
        .autocomplete-item i { width: 20px; text-align: center; font-size: 18px; }

        /* OVERLAYS & SIDEBARS */
        .overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 900; display: none; }
        .login-sidebar { position: fixed; top: 0; right: -400px; width: 400px; height: 100%; background: white; z-index: 1000; padding: 40px; transition: 0.3s ease-in-out; box-shadow: -5px 0 15px rgba(0,0,0,0.1); display: flex; flex-direction: column; }
        .login-sidebar.active { right: 0; }
        .partner-sidebar { position: fixed; top: 0; right: -450px; width: 450px; height: 100%; background: white; z-index: 1000; transition: 0.3s ease-in-out; box-shadow: -5px 0 15px rgba(0,0,0,0.1); overflow-y: auto; display: flex; flex-direction: column; }
        .partner-sidebar.active { right: 0; }
        .close-btn { font-size: 24px; cursor: pointer; margin-bottom: 20px; color: #777; width: fit-content; }
        .sidebar-title { font-size: 30px; margin-bottom: 10px; color: #282c3f; }
        .input-group { margin-top: 20px; margin-bottom: 20px; }
        .input-group input { width: 100%; padding: 15px; border: 1px solid #d4d5d9; font-size: 16px; outline: none; margin-bottom: 15px; }
        .login-submit-btn { width: 100%; background: #fc8019; color: white; border: none; padding: 15px; font-size: 16px; font-weight: bold; margin-top: 20px; cursor: pointer; transition: 0.3s; }
        .login-submit-btn:hover { background: #e67e22; }

        /* MARKETING CAROUSEL */
        .marketing-carousel { margin-bottom: 50px; }
        .marketing-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .marketing-carousel h2 { font-size: 24px; font-weight: 800; color: #02060c; letter-spacing: -0.6px; margin: 0; }
        .banner-grid { display: flex; gap: 24px; overflow-x: auto; scrollbar-width: none; scroll-behavior: smooth; padding-bottom: 10px; }
        .banner-grid::-webkit-scrollbar { display: none; }
        .banner-item { flex: 0 0 auto; width: 425px; max-width: 90vw; height: auto; aspect-ratio: 425 / 252; text-decoration: none; border-radius: 20px; overflow: hidden; transition: transform 0.3s ease; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .banner-item:hover { transform: scale(0.96); }
        .banner-item img { width: 100%; height: 100%; object-fit: cover; display: block; }

        /* FOOD OPTIONS SLIDER */
        .food-options { margin-bottom: 40px; border-bottom: 1px solid #f0f0f5; padding-bottom: 40px; }
        .food-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .food-options h2 { font-size: 24px; font-weight: 800; color: #02060c; letter-spacing: -0.6px; margin: 0; }
        .nav-arrows { display: flex; gap: 12px; }
        .nav-arrows button { background: #e2e2e7; border: none; border-radius: 50%; width: 34px; height: 34px; cursor: pointer; font-size: 14px; color: #02060c; transition: background 0.3s ease; display: flex; align-items: center; justify-content: center; }
        .nav-arrows button:hover { background: #d4d5d9; }
        .food-grid { display: grid; grid-template-columns: repeat(6, 1fr); gap: 24px; padding-bottom: 10px; }
        .food-item { text-decoration: none; cursor: pointer; transition: transform 0.3s ease; text-align: center; }
        .food-item:hover { transform: scale(1.05); }
        .food-item img { width: 100%; max-width: 144px; height: auto; object-fit: contain;}

        /* RESTAURANT CARDS */
        .container { padding: 40px 10%; }
        .section-title { font-size: 28px; font-weight: 600; color: #282c3f; margin-bottom: 30px; }
        
        .kitchen-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); 
            gap: 32px; padding-bottom: 50px;
        }
        
        .kitchen-card { background: transparent; border-radius: 16px; overflow: hidden; transition: transform 0.1s ease; cursor: pointer; text-decoration: none; color: inherit; display: block; border: none; }
        .kitchen-card:hover { transform: scale(0.96); }
        
        .kitchen-img-box { position: relative; width: 100%; height: 180px; border-radius: 16px; overflow: hidden; }
        .kitchen-img-box img { width: 100%; height: 100%; object-fit: cover; }
        .kitchen-img-overlay { position: absolute; bottom: 0; left: 0; right: 0; height: 80px; background: linear-gradient(to bottom, rgba(0,0,0,0), rgba(0,0,0,0.9)); display: flex; align-items: flex-end; padding: 12px; }
        .kitchen-offer { font-size: 20px; font-weight: 800; color: #ffffff; letter-spacing: -0.5px; }
        
        .card-info { padding: 12px 4px; }
        .card-info h3 { margin-bottom: 2px; font-size: 25px; color: #02060c; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .meta-rating { display: flex; align-items: center; gap: 5px; font-size: 15px; font-weight: 600; color: #02060c; margin-bottom: 2px; }
        .meta-rating i { color: #1ba672; font-size: 16px; }
        .type, .location { color: #686b78; font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .empty-card { text-align: center; padding: 40px; background: white; border-radius: 10px; width: 100%; }

        /* FOOTER */
        .footer { background-color: #f0f0f5; padding: 50px 10%; margin-top: 50px; }
        .footer-content { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 30px; }
        .footer-logo { font-size: 24px; font-weight: 800; color: #fc8019; text-decoration: none; display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
        .footer-col h4 { font-size: 18px; font-weight: 600; color: #02060c; margin-bottom: 20px; }
        .footer-col ul { list-style: none; padding: 0; }
        .footer-col ul li { margin-bottom: 15px; }
        .footer-col ul li a { text-decoration: none; color: rgba(2,6,12,0.6); font-size: 16px; font-weight: 400; transition: color 0.3s; }
        .footer-col ul li a:hover { color: #02060c; }
        .footer-social { display: flex; gap: 15px; margin-top: 20px; }
        .footer-social a { color: #02060c; font-size: 24px; text-decoration: none; opacity: 0.6; transition: opacity 0.3s; }
        .footer-social a:hover { opacity: 1; }
        .footer-bottom { border-top: 1px solid rgba(2,6,12,0.1); margin-top: 40px; padding-top: 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; }
        .app-links img { height: 40px; margin-left: 10px; cursor: pointer; }
        @media (max-width: 768px) { .footer-content { grid-template-columns: 1fr 1fr; } .food-grid { grid-template-columns: repeat(4, 1fr); gap: 15px; } }
        @media (max-width: 480px) { .footer-content { grid-template-columns: 1fr; } .footer-bottom { flex-direction: column; text-align: center; } .food-grid { grid-template-columns: repeat(3, 1fr); gap: 10px; } }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="logo"><i class="fas fa-utensils"></i> Mom's Magic</a>
        
        <div class="nav-links">
            <!-- <a href="#search-container" onclick="setTimeout(() => document.getElementById('search-input').focus(), 100)" class="nav-item"><i class="fas fa-search"></i> Search</a>
            <a href="#" class="nav-item"><i class="fas fa-tags"></i> Offers <span style="color: #ffa700; font-size: 10px; font-weight: bold; margin-left: -5px; margin-top: -10px;">NEW</span></a> -->
           
            <?php 
            if(isset($_SESSION['user_id'])) { 
                if($_SESSION['role'] == 'kitchen') {
                    echo '<a href="kitchen/dashboard.php" class="nav-item"><i class="fas fa-store"></i> Partner Dashboard</a>';
                } elseif($_SESSION['role'] == 'admin') {
                    echo '<a href="admin/dashboard.php" class="nav-item"><i class="fas fa-user-shield"></i> Admin Panel</a>';
                } else {
                    // Fetch user DP
                    $u_id = $_SESSION['user_id'];
                    $dp_q = $conn->query("SELECT profile_image, full_name FROM users WHERE user_id='$u_id'");
                    $nav_dp = "default_user.png"; $nav_name = "User";
                    if($dp_q && $dp_q->num_rows > 0) {
                        $u_data = $dp_q->fetch_assoc();
                        $nav_dp = trim($u_data['profile_image']);
                        $nav_name = trim($u_data['full_name']);
                    }
                    if (empty($nav_dp) || $nav_dp == 'default_user.png') {
                        $nav_img = "https://via.placeholder.com/150/fc8019/ffffff?text=" . urlencode(substr($nav_name, 0, 1));
                    } elseif (filter_var($nav_dp, FILTER_VALIDATE_URL) || strpos($nav_dp, 'http') !== false || strpos($nav_dp, 'data:image') === 0) { $nav_img = $nav_dp;
                    } else { $nav_img = "uploads/" . $nav_dp; }

                    echo '<a href="profile.php" class="nav-item"><img src="'.$nav_img.'" style="width:26px; height:26px; border-radius:50%; object-fit:cover; border:2px solid #fc8019; margin-right:-4px;"> Profile</a>';
                    echo '<a href="my_orders.php" class="nav-item"><i class="fas fa-box"></i> Orders</a>';
                }
            ?>
            <a href="logout.php" class="nav-item" style="color: #e74c3c; font-weight: bold;">Logout</a>
            <?php } else { ?>
                <div class="nav-item" onclick="openLogin('user')">
                    <i class="fas fa-user"></i> Sign In
                </div>
            <?php } ?>

            <a href="checkout.php" class="nav-item">
                <i class="fas fa-shopping-cart"></i> Cart 
                <span class="cart-badge <?php echo ($cart_count > 0) ? 'active' : ''; ?>"><?php echo $cart_count; ?></span>
            </a>
        </div>
    </nav>

    <div class="hero">
        <div class="hero-top-bar">
        
            <a href="#" onclick="openPartnerForm()" class="hero-link">Partner with us</a>
            <a href="#" onclick="openLogin('kitchen')" class="hero-link">Partner Login</a>
        
            <!-- <?php if(!isset($_SESSION['user_id'])) { ?>
                <div class="hero-signin" onclick="openLogin('user')">Sign in</div>
            <?php } ?> -->
        </div>

        <h1 class="hero-title">HOMEMADE FOOD DELIVERY MANAGEMENT SYSTEM</h1>
        
        <form method="GET" action="index.php#kitchen-section" class="hero-search-container" id="search-container">
            <div class="hero-search-box">
                <i class="fas fa-map-marker-alt" style="color: #ff5200; font-size: 20px;"></i>
                <input type="text" id="location-input" name="location" value="<?php echo isset($_GET['location']) ? htmlspecialchars($_GET['location']) : ''; ?>" placeholder="Enter your delivery location">
            </div>
            <div class="hero-search-box">
                <input type="text" name="search" id="search-input" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" placeholder="Search for restaurant, item or more" autocomplete="off" onkeyup="fetchAutocomplete(this.value)">
                <button type="submit" style="background:none; border:none; cursor:pointer; outline:none; display:flex; padding:0;">
                    <i class="fas fa-search" style="color: rgba(2,6,12,0.6); font-size: 20px;"></i>
                </button>
                
                <!-- Auto-complete Dropdown Container -->
                <div id="autocomplete-dropdown" class="autocomplete-results"></div>
            </div>
        </form>
    </div>

    <div class="container">
        
        <!-- MARKETING BANNERS -->
        <div class="marketing-carousel">
            <div class="marketing-header">
                <h2>Best offers for you</h2>
                <div class="nav-arrows">
                    <button onclick="scrollBannerGrid(-420)"><i class="fas fa-arrow-left"></i></button>
                    <button onclick="scrollBannerGrid(420)"><i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
            <div class="banner-grid" id="bannerGrid">
                <?php
                $sql_banners = "SELECT * FROM marketing_banners WHERE is_active = 1";
                $res_banners = $conn->query($sql_banners);
                if ($res_banners && $res_banners->num_rows > 0) {
                    while ($banner = $res_banners->fetch_assoc()) {
                        echo '<a href="#" class="banner-item"><img src="'.$banner['image_url'].'" alt="'.$banner['alt_text'].'"></a>';
                    }
                }
                ?>
            </div>
        </div>

        <!-- ORDER OUR BEST FOOD OPTIONS SECTION -->
        <div class="food-options">
            <div class="food-header">
                <h2>Order our best food options</h2>
            </div>
            <div class="food-grid" id="foodGrid">
                <?php
                $sql_categories = "SELECT * FROM food_categories WHERE is_active = 1";
                $res_categories = $conn->query($sql_categories);
                if ($res_categories && $res_categories->num_rows > 0) {
                    while ($cat = $res_categories->fetch_assoc()) {
                        echo '<a href="category_items.php?category='.urlencode($cat['name']).'" class="food-item"><img src="'.$cat['image_url'].'" alt="'.$cat['name'].'"></a>';
                    }
                }
                ?>
            </div>
        </div>

        <?php 
        $search_query = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '';
        $location_query = isset($_GET['location']) ? htmlspecialchars($_GET['location']) : '';
        ?>
        <h2 class="section-title" id="kitchen-section">
            <?php 
            if (!empty($search_query) || !empty($location_query)) {
                echo "Search results";
                if(!empty($search_query)) echo " for '" . $search_query . "'";
                if(!empty($location_query)) echo " in '" . $location_query . "'";
                echo '<a href="index.php#kitchen-section" style="font-size:14px; color:#fc8019; text-decoration:none; margin-left:15px; font-weight:bold;">Clear Filter &times;</a>';
            } else { 
                echo "Kitchens with online food delivery"; 
            } 
            ?>
        </h2>
        <div class="kitchen-grid">
            <?php
            if (!empty($active_category)) {
                // Filter kitchens that have menu items containing the category name
                $cat_esc = $conn->real_escape_string($active_category);
                $sql = "SELECT DISTINCT k.* FROM kitchens k 
                        JOIN menu_items mi ON k.kitchen_id = mi.kitchen_id 
                        WHERE k.is_active = 1 AND mi.item_name LIKE '%$cat_esc%'";
            } elseif (!empty($search_query) || !empty($location_query)) {
                $search_esc = $conn->real_escape_string($search_query);
                $loc_esc = $conn->real_escape_string($location_query);
                
                $sql = "SELECT DISTINCT k.* FROM kitchens k 
                        LEFT JOIN menu_items mi ON k.kitchen_id = mi.kitchen_id 
                        WHERE k.is_active = 1";
                        
                if (!empty($search_esc)) {
                    $sql .= " AND (k.kitchen_name LIKE '%$search_esc%' OR mi.item_name LIKE '%$search_esc%')";
                }
                if (!empty($loc_esc)) {
                    $sql .= " AND (k.city LIKE '%$loc_esc%' OR k.address LIKE '%$loc_esc%')";
                }
            } else {
                // Default: Show all active kitchens
                $sql = "SELECT * FROM kitchens WHERE is_active = 1";
            }
            
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $img = trim($row['image']);
                    if (empty($img)) { $img = "https://b.zmtcdn.com/data/pictures/chains/1/18412861/b92f952136055f24da0300a75d1d6402.jpg"; } 
                    elseif (filter_var($img, FILTER_VALIDATE_URL) || strpos($img, 'http') !== false || strpos($img, 'www.') !== false || strpos($img, 'data:image') === 0) { $img = $img; } 
                    else { $img = "uploads/" . $img; }

                    echo '
                    <a href="restaurant.php?id='.$row['kitchen_id'].'" class="kitchen-card">
                        <div class="kitchen-img-box">
                            <img src="'.$img.'" alt="Kitchen Image">
                            <div class="kitchen-img-overlay">
                                <span class="kitchen-offer"></span>
                            </div>
                        </div>
                        <div class="card-info">
                            <h3>'.$row['kitchen_name'].'</h3>
                            <div class="meta-rating">
                                <i class="fas fa-star"></i>Freshly Delivered, Always Hot 🔥 
                                <i class="fas fa-check-circle" style="color:#48c479;"></i> 100% Hygiene & Safety Assured
                            </div>
                            <p class="type">North Indian, Home Style</p>
                            <p class="location">'.$row['city'].'</p>
                        </div>
                    </a>';
                }
            } else {
                echo '<div class="empty-card" style="grid-column: 1 / -1;">
                        <h3>No kitchens found 😔</h3>
                        <p style="color:#777; margin-top:10px;">Try selecting a different category or <a href="index.php#kitchen-section" style="color:#fc8019; text-decoration:none; font-weight:bold;">view all kitchens</a>.</p>
                      </div>';
            }
            
            ?>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-col">
                <a href="#" class="footer-logo"><i class="fas fa-utensils"></i> Mom's Magic</a>
                <p style="color: rgba(2,6,12,0.6); font-size: 16px; margin-top: 10px;">© 2025 Mom's Magic Limited</p>
                <a href="#" onclick="openLogin('admin')" style="color: rgba(2,6,12,0.3); font-size: 12px; text-decoration: none; margin-top: 5px; display: inline-block; cursor: pointer;">Admin Login</a>
            </div>
            
            <div class="footer-col">
                <h4>Company</h4>
                <ul>
                    <!-- <li><a href="#">About Us</a></li> -->
                    <!-- <li><a href="#">Careers</a></li> -->
                <li><a href="team.php">Team</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>Contact us</h4>
                <ul>
                    <li><a href="support.php">Help & Support</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>Legal</h4>
                <ul>
                    <li><a href="terms.php">Terms & Conditions</a></li>
                    <li><a href="cookie.php">Cookie Policy</a></li>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                </ul>
                
                <!-- <h4 style="margin-top: 30px;">Social Links</h4>
                <div class="footer-social">
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div> -->
            </div>
        </div>
        
        <!-- <div class="footer-bottom">
            <h4 style="font-size: 18px; font-weight: 600; color: rgba(2,6,12,0.75);">For better experience, download the app now</h4>
            <div class="app-links">
                <a href="#"><img src="https://media-assets.swiggy.com/swiggy/image/upload/fl_lossy,f_auto,q_auto,w_200,h_65/icon-AppStore_lg30tv" alt="App Store"></a>
                <a href="#"><img src="https://media-assets.swiggy.com/swiggy/image/upload/fl_lossy,f_auto,q_auto,w_200,h_65/icon-GooglePlay_1_zixjxl" alt="Google Play"></a>
            </div>
        </div> -->
    </footer>

    <!-- OVERLAYS & SIDEBARS -->
    <div class="overlay" id="overlay" onclick="closeAllSidebars()"></div>
    
    <div class="login-sidebar" id="loginSidebar">
        <div class="close-btn" onclick="closeLogin()">&times;</div>
        
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <h2 class="sidebar-title" id="loginTitle">Login</h2>
                <p id="loginSubtext" style="color: #fc8019; font-weight: 500; font-size: 14px;">or create an account</p>
                <hr style="width: 30px; border: 1.5px solid #000; margin-top: 15px; margin-bottom: 20px;">
            </div>
            <img src="https://media-assets.swiggy.com/swiggy/image/upload/fl_lossy,f_auto,q_auto/Image-login_btpq7r" width="100" alt="Login">
        </div>
        
        <form action="api_login.php" method="POST" onsubmit="showLoader()">
            <div class="input-group">
                <input type="text" name="full_name" placeholder="Name (Required only if new user)">
                <input type="tel" name="phone" placeholder="Phone Number" required pattern="[0-9]{10}">
            </div>
            <input type="hidden" name="role_type" id="roleInput" value="user">
            <button type="submit" id="loginBtn" class="login-submit-btn">CONTINUE</button>
            <p style="font-size: 12px; color: #686b78; margin-top: 10px;">By clicking on Login, I accept the Terms & Conditions & Privacy Policy</p>
        </form>
    </div>

    <!-- PARTNER WITH US SIDEBAR -->
    <div class="partner-sidebar" id="partnerSidebar">
        <div class="close-btn" onclick="closePartnerForm()" style="position: absolute; top: 15px; right: 20px; width: 35px; height: 35px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 10px rgba(0,0,0,0.15); z-index: 10; margin: 0; font-size: 20px;">&times;</div>
        
        <div style="background: url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80') center/cover; height: 200px; position: relative;">
            <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.9), transparent); display: flex; flex-direction: column; justify-content: flex-end; padding: 25px;">
                <h2 style="color: white; margin: 0; font-size: 26px; font-weight: 700;">Partner with us</h2>
                <p style="color: #e0e0e0; font-size: 13px; margin-top: 5px; font-weight: 300;">Join Mom's Magic & reach more customers.</p>
            </div>
        </div>

        <div style="padding: 30px; flex: 1; background: #fff;">
            <form action="submit_partner.php" method="POST">
                <div style="margin-bottom: 25px;">
                    <label style="font-size: 12px; color: #686b78; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 10px; display: block;">RESTAURANT DETAILS</label>
                    <input type="text" name="kitchen_name" placeholder="Restaurant Name" required style="width: 100%; padding: 15px; border: 1px solid #d4d5d9; border-radius: 8px; font-size: 15px; outline: none; margin-bottom: 15px; transition: 0.3s;" onfocus="this.style.borderColor='#fc8019'" onblur="this.style.borderColor='#d4d5d9'">
                    <input type="text" name="fssai_number" placeholder="14-Digit FSSAI License Number" required pattern="^[0-9]{14}$" title="FSSAI number must be exactly 14 digits" style="width: 100%; padding: 15px; border: 1px solid #d4d5d9; border-radius: 8px; font-size: 15px; outline: none; margin-bottom: 15px; transition: 0.3s;" onfocus="this.style.borderColor='#fc8019'" onblur="this.style.borderColor='#d4d5d9'">
                    <input type="text" name="city" placeholder="City (e.g. Agra)" required style="width: 100%; padding: 15px; border: 1px solid #d4d5d9; border-radius: 8px; font-size: 15px; outline: none; margin-bottom: 15px; transition: 0.3s;" onfocus="this.style.borderColor='#fc8019'" onblur="this.style.borderColor='#d4d5d9'">
                    <div style="position: relative;">
                        <textarea name="address" id="partner-address" placeholder="Full Address" required style="width: 100%; padding: 15px; border: 1px solid #d4d5d9; border-radius: 8px; font-size: 15px; outline: none; resize: vertical; height: 90px; font-family: inherit; transition: 0.3s;" onfocus="this.style.borderColor='#fc8019'" onblur="this.style.borderColor='#d4d5d9'"></textarea>
                        <span onclick="getCurrentLocation('partner-address')" style="position: absolute; bottom: 15px; right: 15px; color: #fc8019; font-size: 12px; font-weight: bold; cursor: pointer; background: white; padding: 2px 5px; border-radius: 4px;"><i class="fas fa-crosshairs"></i> Auto-Locate</span>
                    </div>
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="font-size: 12px; color: #686b78; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 10px; display: block;">OWNER DETAILS</label>
                    <input type="text" name="owner_name" placeholder="Full Name" required style="width: 100%; padding: 15px; border: 1px solid #d4d5d9; border-radius: 8px; font-size: 15px; outline: none; margin-bottom: 15px; transition: 0.3s;" onfocus="this.style.borderColor='#fc8019'" onblur="this.style.borderColor='#d4d5d9'">
                    <div style="display: flex; gap: 10px;">
                        <span style="padding: 15px; border: 1px solid #d4d5d9; border-radius: 8px; background: #f9f9f9; color: #555; font-size: 15px; font-weight: 600;">+91</span>
                        <input type="tel" name="phone" placeholder="Phone Number" required pattern="[0-9]{10}" style="width: 100%; padding: 15px; border: 1px solid #d4d5d9; border-radius: 8px; font-size: 15px; outline: none; transition: 0.3s;" onfocus="this.style.borderColor='#fc8019'" onblur="this.style.borderColor='#d4d5d9'">
                    </div>
                </div>
                
                <button type="submit" style="width: 100%; background: #fc8019; color: white; border: none; padding: 16px; border-radius: 8px; font-size: 15px; font-weight: bold; cursor: pointer; transition: 0.3s; box-shadow: 0 4px 10px rgba(252, 128, 25, 0.3);" onmouseover="this.style.background='#e67e22'" onmouseout="this.style.background='#fc8019'">SUBMIT REGISTRATION</button>
                <p style="font-size: 11px; color: #93959f; margin-top: 15px; text-align: center;">By clicking submit, you agree to Mom's Magic Terms & Conditions.</p>
                <p style="font-size: 14px; text-align: center; margin-top: 20px; color: #333;">Already a partner? <a href="#" onclick="closePartnerForm(); openLogin('kitchen')" style="color: #fc8019; font-weight: bold; text-decoration: none;">Login here</a></p>
            </form>
        </div>
    </div>

    <script>
        function openLogin(type = 'user') {
            document.getElementById('loginSidebar').classList.add('active');
            document.getElementById('overlay').style.display = 'block';
            document.getElementById('roleInput').value = type;
            if (type === 'admin') { 
                document.getElementById('loginTitle').innerText = "Admin Login 👨‍💻"; 
                document.getElementById('loginSubtext').innerText = "Enter your admin phone number"; 
            } else if (type === 'kitchen') { 
                document.getElementById('loginTitle').innerText = "Partner Login 👨‍🍳"; 
                document.getElementById('loginSubtext').innerText = "Enter your registered phone number"; 
            } else { 
                document.getElementById('loginTitle').innerText = "Login / Sign up 👤"; 
                document.getElementById('loginSubtext').innerText = "or create an account"; 
            }
        }
        function closeLogin() { 
            document.getElementById('loginSidebar').classList.remove('active'); 
            document.getElementById('overlay').style.display = 'none';
        }
        function openPartnerForm() {
            document.getElementById('partnerSidebar').classList.add('active');
            document.getElementById('overlay').style.display = 'block';
        }
        function closePartnerForm() {
            document.getElementById('partnerSidebar').classList.remove('active');
            document.getElementById('overlay').style.display = 'none';
        }
        function closeAllSidebars() {
            closeLogin();
            closePartnerForm();
        }
        function showLoader() {
            let btn = document.getElementById('loginBtn');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            btn.style.opacity = '0.8';
        }

        function scrollBannerGrid(amount) {
            const grid = document.getElementById('bannerGrid');
            grid.scrollBy({ left: amount, behavior: 'smooth' });
        }

        function fetchAutocomplete(query) {
            const dropdown = document.getElementById('autocomplete-dropdown');
            if (query.length < 2) { // Only fetch if user typed 2 or more characters
                dropdown.style.display = 'none';
                return;
            }
            fetch('api_search_autocomplete.php?q=' + encodeURIComponent(query))
                .then(response => response.text())
                .then(data => {
                    if(data.trim() !== '') {
                        dropdown.innerHTML = data;
                        dropdown.style.display = 'block';
                    } else {
                        dropdown.style.display = 'none';
                    }
                });
        }

        // Hide dropdown when clicking outside the search box
        document.addEventListener('click', function(e) {
            if (!document.getElementById('search-input').contains(e.target)) {
                document.getElementById('autocomplete-dropdown').style.display = 'none';
            }
        });
        
    </script>
    
    
    <script>
        function getCurrentLocation(inputId) {
            const inputField = document.getElementById(inputId);
            if (navigator.geolocation) {
                inputField.value = "Fetching exact location... 📍";
                navigator.geolocation.getCurrentPosition(function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    // Using LocationIQ API for accurate and fast reverse geocoding
                    fetch(`https://us1.locationiq.com/v1/reverse.php?key=pk.be45704a6d38af99eb096fbd46e668da&lat=${lat}&lon=${lng}&format=json`)
                        .then(response => response.json())
                        .then(data => {
                            if(data && data.display_name) {
                                inputField.value = data.display_name;
                            } else {
                                inputField.value = "";
                                alert("Could not detect full address.");
                            }
                        });
                }, function(error) {
                    inputField.value = ""; alert("Please allow Location Access!");
                });
            }
        }
    </script>

</body>
</html>