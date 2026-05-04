<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookie Policy | Mom's Magic</title>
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
        <h1>Cookie Policy</h1>
        <p>Last updated: <?php echo date('F d, Y'); ?></p>
        
        <h2>1. What Are Cookies?</h2>
        <p>Cookies are small text files that are stored on your computer or mobile device when you visit a website. They help the website remember your actions and preferences over time, so you don't have to keep re-entering them whenever you come back to the site or browse from one page to another.</p>
        
        <h2>2. How We Use Cookies</h2>
        <p>At Mom's Magic, we use cookies to:</p>
        <ul>
            <li>Keep you signed in to your account.</li>
            <li>Remember the items you have added to your cart.</li>
            <li>Understand how you interact with our platform to improve user experience.</li>
        </ul>

        <h2>3. Types of Cookies We Use</h2>
        <p>We use both session cookies (which expire once you close your web browser) and persistent cookies (which stay on your device for a set period or until you delete them). We may also use third-party cookies for analytics and performance tracking.</p>

        <h2>4. Managing Cookies</h2>
        <p>You can control and/or delete cookies as you wish. You can delete all cookies that are already on your computer and you can set most browsers to prevent them from being placed. If you do this, however, you may have to manually adjust some preferences every time you visit a site and some services and functionalities may not work.</p>
    </div>

</body>
</html>