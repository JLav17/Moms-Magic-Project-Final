<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy | Mom's Magic</title>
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
        <h1>Privacy Policy</h1>
        <p>Last updated: <?php echo date('F d, Y'); ?></p>
        
        <h2>1. Information We Collect</h2>
        <p>At Mom's Magic, we collect information that you provide directly to us when you create an account, place an order, or contact customer support. This may include your name, phone number, delivery address, and payment details.</p>
        
        <h2>2. How We Use Your Information</h2>
        <p>We use the information we collect to:</p>
        <ul>
            <li>Process and fulfill your orders efficiently.</li>
            <li>Communicate with you regarding your order status and updates.</li>
            <li>Improve our platform, services, and overall user experience.</li>
        </ul>

        <h2>3. Data Sharing & Security</h2>
        <p>We share your delivery address and phone number with our home-kitchen partners and delivery personnel strictly for order fulfillment purposes. We implement reasonable security measures to protect your personal information from unauthorized access.</p>

        <h2>4. Your Rights</h2>
        <p>You have the right to access, update, or delete your personal information at any time. If you wish to terminate your account or request data deletion, please contact our support team.</p>

        <h2>5. Contact Us</h2>
        <p>If you have any questions or concerns about this Privacy Policy, please reach out to us through the Help & Support section on our website.</p>
    </div>

</body>
</html>