<?php 
session_start();
include 'config/db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Team | Mom's Magic</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f5f5f5; margin: 0; padding: 0; }
        .header { background: white; padding: 20px 10%; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100; }
        .header a { text-decoration: none; color: #fc8019; font-weight: 800; font-size: 24px; display: flex; align-items: center; gap: 10px; }
        
        .container { max-width: 1000px; margin: 50px auto; padding: 0 20px; text-align: center; }
        h1 { font-size: 36px; color: #282c3f; margin-bottom: 10px; }
        p.subtitle { color: #686b78; font-size: 16px; margin-bottom: 40px; }
        
        .team-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; }
        .team-member { background: white; border-radius: 16px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: transform 0.3s; }
        .team-member:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        
        .member-img { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-bottom: 20px; background: #e9ecee; display: inline-block; border: 3px solid #fc8019; padding: 3px; }
        .member-name { font-size: 20px; font-weight: 700; color: #282c3f; margin-bottom: 5px; }
        .member-role { font-size: 14px; color: #fc8019; font-weight: 600; margin-bottom: 15px; text-transform: uppercase; letter-spacing: 0.5px; }
        .member-desc { font-size: 14px; color: #686b78; line-height: 1.6; }
    </style>
</head>
<body>

    <div class="header">
        <a href="index.php"><i class="fas fa-arrow-left" style="font-size:18px;"></i> Mom's Magic</a>
    </div>

    <div class="container">
        <h1>Meet Our Magic Makers</h1>
        <p class="subtitle">The passionate people behind your delicious home-cooked meals.</p>
        
        <div class="team-grid">
            <?php
            $sql = "SELECT * FROM team_members WHERE is_active = 1";
            $result = $conn->query($sql);
            
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $img_src = trim($row['image_url']);
                    if (empty($img_src) || $img_src == 'default_user.png') {
                        $img_src = "https://via.placeholder.com/150/fc8019/ffffff?text=" . urlencode(substr($row['name'], 0, 1));
                    }
                    
                    echo '
                    <div class="team-member">
                        <img src="'.$img_src.'" alt="'.htmlspecialchars($row['name']).'" class="member-img" onerror="this.src=\'https://via.placeholder.com/150/fc8019/ffffff?text='.urlencode(substr($row['name'], 0, 1)).'\'">
                        <div class="member-name">'.htmlspecialchars($row['name']).'</div>
                        '.(!empty($row['role']) ? '<div class="member-role">'.htmlspecialchars($row['role']).'</div>' : '').'
                        <div class="member-desc">'.htmlspecialchars($row['description']).'</div>
                    </div>';
                }
            } else {
                echo "<p style='grid-column: 1 / -1; text-align: center; color: #777;'>Team members will be added soon!</p>";
            }
            ?>
        </div>
    </div>

</body>
</html>