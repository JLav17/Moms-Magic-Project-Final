<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions | Mom's Magic</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f5f5f5; margin: 0; padding: 0; }
        .header { background: white; padding: 20px 10%; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100; }
        .header a { text-decoration: none; color: #fc8019; font-weight: 800; font-size: 24px; display: flex; align-items: center; gap: 10px; }
        
        .container { max-width: 800px; margin: 50px auto; padding: 40px; background: white; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h1 { font-size: 32px; color: #282c3f; margin-bottom: 20px; border-bottom: 2px solid #f0f0f5; padding-bottom: 10px; }
        h2 { font-size: 20px; color: #fc8019; margin-top: 30px; margin-bottom: 10px; }
        p { color: #686b78; font-size: 15px; line-height: 1.8; margin-bottom: 15px; }
        ul { color: #686b78; font-size: 15px; line-height: 1.8; margin-bottom: 15px; padding-left: 20px; }
        li { margin-bottom: 8px; }
    </style>
</head>
<body>

    <div class="header">
        <a href="index.php"><i class="fas fa-arrow-left" style="font-size:18px;"></i> Mom's Magic</a>
    </div>

    <div class="container">
        <h1>Terms & Conditions</h1>
        <p>Last updated: <?php echo date('F d, Y'); ?></p>
        
        <h2>1. Introduction</h2>
        <p>Welcome to Mom's Magic. By accessing our website and using our services, you agree to be bound by these Terms & Conditions. Please read them carefully.</p>
        
        <h2>2. Use of Service</h2>
        <p>Mom's Magic acts as an intermediary platform connecting users with home-kitchen partners. We strive to ensure the best quality and timely delivery, but we are not directly responsible for the food preparation.</p>
        <ul>
            <li>Users must provide accurate delivery and contact information.</li>
            <li>Users must be at least 18 years old to create an account.</li>
        </ul>

        <h2>3. Orders & Payments</h2>
        <p>All orders are subject to acceptance and availability. Prices are clearly displayed, but delivery and platform fees may apply. Payments can be made via cash on delivery or online payment methods.</p>

        <h2>4. Cancellations & Refunds</h2>
        <p>Orders can only be cancelled before the kitchen partner accepts and starts preparing the food. Once preparation begins, cancellations may not be eligible for a full refund.</p>

        <h2>5. Changes to Terms</h2>
        <p>We reserve the right to modify these terms at any time. Changes will be posted on this page, and your continued use of the service signifies your acceptance of the updated terms.</p>
    </div>

</body>
</html>