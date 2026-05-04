<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help & Support | Mom's Magic</title>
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
        .contact-box { background: #fffcf9; border: 1px solid #fce8d5; padding: 20px; border-radius: 8px; margin-bottom: 30px; }
        .contact-box p { margin: 5px 0; color: #282c3f; font-weight: 600; }
        .contact-box i { color: #fc8019; width: 25px; }
        ul { color: #686b78; font-size: 15px; line-height: 1.8; margin-bottom: 15px; padding-left: 20px; }
        li { margin-bottom: 8px; }
    </style>
</head>
<body>

    <div class="header">
        <a href="index.php"><i class="fas fa-arrow-left" style="font-size:18px;"></i> Mom's Magic</a>
    </div>

    <div class="container">
        <h1>Help & Support</h1>
        <p>We are here to help! If you have any issues with your order, account, or our platform, please reach out to us.</p>
        
        <div class="contact-box">
            <p><i class="fas fa-phone-alt"></i> Call us: +91 98765 43210</p>
            <p><i class="fas fa-envelope"></i> Email: support@momsmagic.com</p>
            <p><i class="fas fa-clock"></i> Hours: 8:00 AM to 11:00 PM (Mon-Sun)</p>
        </div>

        <h2>Frequently Asked Questions</h2>
        
        <h3 style="color: #282c3f; font-size: 16px; margin-top: 25px;">1. Where is my order?</h3>
        <p>You can track your order status in real-time by going to the <a href="my_orders.php" style="color: #fc8019; text-decoration: none; font-weight: 600;">Orders</a> section in your account.</p>
        
        <h3 style="color: #282c3f; font-size: 16px; margin-top: 25px;">2. How do I cancel my order?</h3>
        <p>Orders can only be cancelled before the kitchen partner starts preparing your food. To cancel, please call our support team immediately.</p>

        <h3 style="color: #282c3f; font-size: 16px; margin-top: 25px;">3. Can I partner my home kitchen with Mom's Magic?</h3>
        <p>Yes! We are always looking for passionate home chefs. Click on the "Partner with us" link on the homepage to register your kitchen.</p>

        <h3 style="color: #282c3f; font-size: 16px; margin-top: 25px;">4. What payment methods do you accept?</h3>
        <p>We accept Credit/Debit Cards, UPI (GPay, PhonePe, Paytm), and Cash on Delivery (COD).</p>
    </div>

</body>
</html>