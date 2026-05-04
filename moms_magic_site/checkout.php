<?php
session_start();

// Security Check: Must be logged in to view cart
if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

include 'config/db_connect.php';
$u_id = $_SESSION['user_id'];
$user_data = $conn->query("SELECT address, wallet_balance FROM users WHERE user_id='$u_id'")->fetch_assoc();
$saved_address = isset($user_data['address']) ? $user_data['address'] : '';
$wallet_balance = isset($user_data['wallet_balance']) ? $user_data['wallet_balance'] : 10000.00;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Secure Checkout | Mom's Magic</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #e9ecee; padding: 0; margin: 0; }
        .header { background: white; padding: 20px 10%; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100; }
        .header a { text-decoration: none; color: #282c3f; font-weight: 800; font-size: 24px; display: flex; align-items: center; gap: 10px; }
        .checkout-container { display: flex; max-width: 1100px; margin: 40px auto; gap: 30px; padding: 0 20px; align-items: flex-start; }
        .left-section { flex: 1.8; display: flex; flex-direction: column; gap: 20px; }
        .right-section { flex: 1.2; background: white; padding: 30px; box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
        
        .box { background: white; padding: 30px; box-shadow: 0 2px 15px rgba(0,0,0,0.05); position: relative; }
        .box h3 { margin-top: 0; font-size: 18px; color: #282c3f; display: flex; align-items: center; gap: 15px; margin-bottom: 20px; justify-content: space-between; }
        .box h3 .title-left { display: flex; align-items: center; gap: 15px; }
        .box h3 i { background: #282c3f; color: white; width: 30px; height: 30px; display: flex; justify-content: center; align-items: center; font-size: 14px; box-shadow: 0 3px 5px rgba(0,0,0,0.2); }
        
        .address-input { width: 100%; padding: 15px; border: 1px solid #d4d5d9; outline: none; font-family: inherit; font-size: 15px; box-sizing: border-box; resize: vertical; min-height: 100px; }
        .address-input:focus { border-color: #fc8019; }
        
        .payment-options { display: flex; flex-direction: column; gap: 15px; }
        .payment-label { display: flex; align-items: center; gap: 15px; padding: 20px; border: 1px solid #d4d5d9; cursor: pointer; transition: 0.3s; font-weight: 600; color: #3e4152; }
        .payment-label:hover { box-shadow: 0 3px 10px rgba(0,0,0,0.05); }
        .payment-options input[type="radio"] { display: none; }
        .payment-options input[type="radio"]:checked + .payment-label { border-color: #60b246; background: #f4fdf1; color: #282c3f; }
        .payment-label i { font-size: 24px; width: 30px; text-align: center; }

        .cart-item { display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 15px; color: #3e4152; font-weight: 600; align-items: center; }
        .cart-item-left { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .qty-control { display: inline-flex; align-items: center; justify-content: space-between; background: white; border: 1px solid #1ba672; border-radius: 6px; width: 70px; height: 28px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .qty-control button { background: #fdfdfd; border: none; color: #1ba672; font-size: 16px; font-weight: bold; width: 24px; height: 100%; cursor: pointer; transition: 0.2s; display: flex; justify-content: center; align-items: center; padding: 0; }
        .qty-control button:hover { background: #e8f8f0; }
        .qty-control span { font-size: 13px; font-weight: 700; color: #1ba672; }
        
        .bill-details { border-top: 1px dashed #d4d5d9; padding-top: 15px; margin-top: 15px; font-size: 13px; color: #686b78; }
        .bill-row { display: flex; justify-content: space-between; margin-bottom: 10px; }
        .to-pay { display: flex; justify-content: space-between; font-size: 16px; font-weight: 800; color: #282c3f; border-top: 2px solid #282c3f; padding-top: 15px; margin-top: 15px; }
        
        .checkout-btn { width: 100%; background: #60b246; color: white; padding: 18px; border: none; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 20px; letter-spacing: 1px; transition: 0.3s; }
        .checkout-btn:hover { background: #509e37; box-shadow: 0 5px 15px rgba(96, 178, 70, 0.3); }
        
        .locate-btn { background: #e8f8f0; color: #1ba672; border: 1px solid #1ba672; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 5px; transition: 0.3s; margin: 0; }
        .locate-btn:hover { background: #1ba672; color: white; }

        .empty-cart { text-align: center; padding: 50px 20px; background: white; margin: 40px auto; max-width: 500px; box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
        @media(max-width: 768px) { .checkout-container { flex-direction: column; } .left-section, .right-section { width: 100%; box-sizing: border-box; } }

        /* SIMULATED PAYMENT GATEWAY STYLES */
        .payment-modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.7); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(5px); }
        .gateway-box { width: 750px; background: #fff; border-radius: 12px; display: flex; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.3); animation: slideUp 0.4s ease; position: relative; }
        @keyframes slideUp { from { transform: translateY(50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        
        .gateway-sidebar { width: 35%; background: #1c1e27; color: white; padding: 30px 0; display: flex; flex-direction: column; }
        .gateway-brand { padding: 0 25px 30px; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 20px; }
        .gateway-brand h2 { margin: 0; font-size: 20px; color: #fc8019; display: flex; align-items: center; gap: 10px; }
        .gateway-brand p { margin: 5px 0 0; font-size: 13px; color: #aaa; }
        
        .gateway-tab { padding: 15px 25px; cursor: pointer; font-weight: 600; color: #aaa; border-left: 4px solid transparent; transition: 0.3s; display: flex; align-items: center; gap: 12px; font-size: 15px; }
        .gateway-tab:hover { background: rgba(255,255,255,0.05); color: white; }
        .gateway-tab.active { background: rgba(255,255,255,0.1); border-left-color: #fc8019; color: white; }
        
        .gateway-content { width: 65%; padding: 30px 40px; position: relative; background: #fdfdfd; }
        .gateway-close { position: absolute; top: 20px; right: 20px; font-size: 24px; color: #999; cursor: pointer; transition: 0.3s; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border-radius: 50%; }
        .gateway-close:hover { background: #eee; color: #333; }
        
        .gateway-amount { text-align: center; margin-bottom: 30px; }
        .gateway-amount p { margin: 0; color: #777; font-size: 14px; font-weight: 600; text-transform: uppercase; }
        .gateway-amount h3 { margin: 5px 0 0; font-size: 32px; color: #282c3f; font-weight: 800; }
        
        .pane { display: none; animation: fadeIn 0.3s ease; }
        .pane.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        
        .qr-container { text-align: center; padding: 20px; border: 1px dashed #ccc; border-radius: 10px; background: white; margin-bottom: 20px; }
        .qr-container img { width: 180px; height: 180px; margin-bottom: 10px; }
        
        .card-input-group { margin-bottom: 20px; }
        .card-input-group label { display: block; font-size: 13px; color: #555; font-weight: 600; margin-bottom: 8px; }
        .card-input-group input { width: 100%; padding: 14px; border: 1px solid #d4d5d9; border-radius: 8px; font-size: 15px; outline: none; font-family: inherit; box-sizing: border-box; transition: 0.3s; }
        .card-input-group input:focus { border-color: #3498db; box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1); }
        .card-row { display: flex; gap: 15px; }
        
        .fake-pay-btn { width: 100%; background: #fc8019; color: white; padding: 16px; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px; display: flex; justify-content: center; align-items: center; gap: 10px; }
        .fake-pay-btn:hover { background: #e67e22; box-shadow: 0 5px 15px rgba(252,128,25,0.3); }
        .fake-pay-btn.card-btn { background: #3498db; }
        .fake-pay-btn.card-btn:hover { background: #2980b9; box-shadow: 0 5px 15px rgba(52,152,219,0.3); }
        
        /* Loader Overlay */
        .gateway-overlay { position: absolute; inset: 0; background: rgba(255,255,255,0.95); z-index: 10; display: none; flex-direction: column; align-items: center; justify-content: center; text-align: center; }
        .gateway-overlay.active { display: flex; }
        .spinner { width: 50px; height: 50px; border: 4px solid #f3f3f3; border-top: 4px solid #fc8019; border-radius: 50%; animation: spin 1s linear infinite; margin-bottom: 20px; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .success-mark { width: 60px; height: 60px; background: #2ecc71; border-radius: 50%; color: white; display: none; align-items: center; justify-content: center; font-size: 30px; margin-bottom: 20px; animation: scaleIn 0.4s ease; }
        @keyframes scaleIn { 0% { transform: scale(0); } 80% { transform: scale(1.2); } 100% { transform: scale(1); } }
    </style>
</head>
<body>

    <div class="header">
        <a href="index.php"><i class="fas fa-arrow-left" style="font-size:18px;"></i> Secure Checkout</a>
    </div>

        <?php
        if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
            $subtotal = 0;
            foreach($_SESSION['cart'] as $id => $item) { $subtotal += ($item['price'] * $item['qty']); }
            $delivery_fee = 40;
            $platform_fee = 5;
            $gst = round($subtotal * 0.05);
            $total = $subtotal + $delivery_fee + $platform_fee + $gst;
            ?>
            
            <form action="place_order.php" method="POST" class="checkout-container">
                <div class="left-section">
                    <div class="box">
                        <h3>
                            <div class="title-left"><i>1</i> Delivery Address</div>
                            <button type="button" class="locate-btn" onclick="getCurrentLocation('checkout-address')"><i class="fas fa-crosshairs"></i> Locate Me</button>
                        </h3>
                        <textarea name="address" id="checkout-address" class="address-input" placeholder="Enter your complete delivery address here..." required><?php echo htmlspecialchars($saved_address); ?></textarea>
                    </div>
                    
                    <div class="box">
                        <h3><i>2</i> Choose Payment Method</h3>
                        <div class="payment-options">
                            <input type="radio" name="payment_method" id="pay_upi" value="UPI" required>
                            <label for="pay_upi" class="payment-label"><i class="fas fa-qrcode" style="color:#fc8019;"></i> Pay via UPI (GPay, PhonePe, Paytm)</label>
                            
                            <input type="radio" name="payment_method" id="pay_wallet" value="Magic Wallet" required>
                            <label for="pay_wallet" class="payment-label"><i class="fas fa-wallet" style="color:#f55100;"></i> Pay via Magic Wallet (Bal: ₹<?php echo number_format($wallet_balance, 2); ?>)</label>

                            <input type="radio" name="payment_method" id="pay_card" value="Credit/Debit Card" required>
                            <label for="pay_card" class="payment-label"><i class="far fa-credit-card" style="color:#3498db;"></i> Credit / Debit Card</label>
                            
                            <input type="radio" name="payment_method" id="pay_cod" value="Cash on Delivery" required checked>
                            <label for="pay_cod" class="payment-label"><i class="fas fa-money-bill-wave" style="color:#2ecc71;"></i> Cash on Delivery (COD)</label>
                        </div>
                    </div>
                </div>
                
                <div class="right-section">
                    <h3 style="margin-top:0; font-size:16px; color:#282c3f; border-bottom:1px solid #eee; padding-bottom:15px; margin-bottom:15px;"><i class="fas fa-shopping-bag"></i> Order Summary</h3>
                    
                    <?php foreach($_SESSION['cart'] as $id => $item) { ?>
                        <div class="cart-item">
                            <div class="cart-item-left">
                                <span><?php echo $item['name']; ?></span>
                                <div class="qty-control">
                                    <button type="button" onclick="updateCart('remove', <?php echo $id; ?>, '<?php echo addslashes($item['name']); ?>', <?php echo $item['price']; ?>)">-</button>
                                    <span><?php echo $item['qty']; ?></span>
                                    <button type="button" onclick="updateCart('add', <?php echo $id; ?>, '<?php echo addslashes($item['name']); ?>', <?php echo $item['price']; ?>)">+</button>
                                </div>
                            </div>
                            <span>₹<?php echo $item['price'] * $item['qty']; ?></span>
                        </div>
                    <?php } ?>
                    
                    <div class="bill-details">
                        <div class="bill-row"><span>Item Total</span> <span>₹<?php echo $subtotal; ?></span></div>
                        <div class="bill-row"><span>Delivery Fee</span> <span>₹<?php echo $delivery_fee; ?></span></div>
                        <div class="bill-row"><span>Platform Fee</span> <span>₹<?php echo $platform_fee; ?></span></div>
                        <div class="bill-row"><span>GST & Restaurant Charges</span> <span>₹<?php echo $gst; ?></span></div>
                    </div>
                    
                    <div class="to-pay"><span>TO PAY</span> <span>₹<?php echo $total; ?></span></div>
                    
                    <input type="hidden" name="total_amount" value="<?php echo $total; ?>">
                    <button type="submit" class="checkout-btn">PROCEED TO PAY</button>
                    <div style="text-align:center; margin-top:15px;"><a href="api_clear_cart.php" style="color:#e74c3c; font-size:12px; text-decoration:none; font-weight:600;">Clear Cart</a></div>
                </div>
            </form>
            
            <!-- SIMULATED PAYMENT GATEWAY MODAL (FOR COLLEGE PROJECT) -->
            <div class="payment-modal" id="paymentModal">
                <div class="gateway-box">
                    <!-- Processing Overlay -->
                    <div class="gateway-overlay" id="gatewayOverlay">
                        <div class="spinner" id="paymentSpinner"></div>
                        <div class="success-mark" id="paymentSuccess">✓</div>
                        <h3 id="paymentStatusText" style="color: #282c3f; margin-top: 10px;">Processing Secure Payment...</h3>
                        <p style="color: #777; font-size: 14px;" id="paymentSubText">Please do not close or refresh this window</p>
                    </div>
                    
                    <div class="gateway-sidebar">
                        <div class="gateway-brand">
                            <h2><i class="fas fa-shield-alt"></i> MagicPay</h2>
                            <p>Testing Environment</p>
                        </div>
                        <div class="gateway-tab active" onclick="switchTab('upi')"><i class="fas fa-qrcode"></i> UPI / QR</div>
                        <div class="gateway-tab" onclick="switchTab('card')"><i class="far fa-credit-card"></i> Card</div>
                        <div class="gateway-tab" onclick="switchTab('wallet')"><i class="fas fa-wallet"></i> Wallet</div>
                    </div>
                    
                    <div class="gateway-content">
                        <div class="gateway-close" onclick="closeGateway()">&times;</div>
                        <div class="gateway-amount">
                            <p>Amount to Pay</p>
                            <h3>₹<?php echo $total; ?></h3>
                        </div>
                        
                        <!-- UPI PANE -->
                        <div class="pane active" id="pane-upi">
                            <div class="qr-container">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=upi://pay?pa=test@ybl&pn=Moms%20Magic&am=<?php echo $total; ?>&cu=INR" alt="QR Code">
                                <p style="font-size: 13px; color: #777; margin-top: 10px;">Scan with GPay, PhonePe, Paytm</p>
                            </div>
                            <button type="button" class="fake-pay-btn" onclick="simulatePayment()"><i class="fas fa-mobile-alt"></i> Simulate App Payment</button>
                        </div>
                        
                        <!-- CARD PANE -->
                        <div class="pane" id="pane-card">
                            <div class="card-input-group">
                                <label>Card Number</label>
                                <input type="text" placeholder="XXXX XXXX XXXX XXXX" maxlength="19" onkeyup="formatCard(this)">
                            </div>
                            <div class="card-row">
                                <div class="card-input-group" style="flex: 1;">
                                    <label>Expiry Date</label>
                                    <input type="text" placeholder="MM/YY" maxlength="5">
                                </div>
                                <div class="card-input-group" style="flex: 1;">
                                    <label>CVV</label>
                                    <input type="password" placeholder="XXX" maxlength="3">
                                </div>
                            </div>
                            <div class="card-input-group">
                                <label>Cardholder Name</label>
                                <input type="text" placeholder="Name on card">
                            </div>
                            <button type="button" class="fake-pay-btn card-btn" onclick="simulatePayment()"><i class="fas fa-lock"></i> Pay ₹<?php echo $total; ?> Securely</button>
                        </div>
                        
                        <!-- WALLET PANE -->
                        <div class="pane" id="pane-wallet">
                            <div style="background: linear-gradient(135deg, #fc8019, #f55100); border-radius: 12px; padding: 20px; color: white; margin-bottom: 20px; position: relative; overflow: hidden;">
                                <p style="margin:0; font-size:12px; text-transform:uppercase; font-weight:700; opacity:0.9;">Available Balance</p>
                                <h3 style="margin:5px 0 0; font-size:28px;">₹<?php echo number_format($wallet_balance, 2); ?></h3>
                                <i class="fas fa-wallet" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); font-size: 50px; opacity: 0.2;"></i>
                            </div>
                            
                            <?php if($wallet_balance >= $total): ?>
                                <button type="button" class="fake-pay-btn" onclick="simulatePayment()"><i class="fas fa-check-circle"></i> Pay ₹<?php echo $total; ?> from Wallet</button>
                            <?php else: ?>
                                <div style="background: #fceceb; color: #e74c3c; padding: 15px; border-radius: 8px; font-size: 14px; font-weight: 600; text-align: center; border: 1px solid #e74c3c; margin-bottom: 10px;">Insufficient Wallet Balance!</div>
                                <a href="api_recharge_wallet.php" style="display: block; text-align: center; background: #2ecc71; color: white; padding: 12px; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 14px;"><i class="fas fa-plus-circle"></i> Add ₹10,000 Dummy Cash</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script>
                // INTERCEPT FORM SUBMISSION
                document.querySelector('.checkout-container').addEventListener('submit', function(e) {
                    let paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
                    
                    if (paymentMethod === 'Cash on Delivery') {
                        return true; // Let the form submit normally for COD
                    } else {
                        e.preventDefault(); // Stop form submission
                        document.getElementById('paymentModal').style.display = 'flex'; // Show Fake Gateway
                        
                        if(paymentMethod === 'UPI') switchTab('upi');
                        else if(paymentMethod === 'Magic Wallet') switchTab('wallet');
                        else switchTab('card');
                    }
                });

                // SWITCH TABS IN GATEWAY
                function switchTab(tab) {
                    document.querySelectorAll('.gateway-tab').forEach(t => t.classList.remove('active'));
                    document.querySelectorAll('.pane').forEach(p => p.classList.remove('active'));
                    
                    if(tab === 'upi') {
                        document.querySelectorAll('.gateway-tab')[0].classList.add('active');
                        document.getElementById('pane-upi').classList.add('active');
                    } else if(tab === 'card') {
                        document.querySelectorAll('.gateway-tab')[1].classList.add('active');
                        document.getElementById('pane-card').classList.add('active');
                    } else if(tab === 'wallet') {
                        document.querySelectorAll('.gateway-tab')[2].classList.add('active');
                        document.getElementById('pane-wallet').classList.add('active');
                    }
                }

                // CLOSE GATEWAY
                function closeGateway() { document.getElementById('paymentModal').style.display = 'none'; }

                // AUTO-FORMAT CARD NUMBER
                function formatCard(input) {
                    let val = input.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
                    let matches = val.match(/\d{4,16}/g);
                    let match = matches && matches[0] || '';
                    let parts = [];
                    for (let i=0, len=match.length; i<len; i+=4) parts.push(match.substring(i, i+4));
                    input.value = parts.length ? parts.join(' ') : val;
                }

                // SIMULATE PAYMENT PROCESSING
                function simulatePayment() {
                    document.getElementById('gatewayOverlay').classList.add('active');
                    
                    // Wait for 2.5 seconds to feel like a real payment verification
                    setTimeout(() => {
                        document.getElementById('paymentSpinner').style.display = 'none';
                        document.getElementById('paymentSuccess').style.display = 'flex';
                        document.getElementById('paymentStatusText').innerText = 'Payment Successful!';
                        document.getElementById('paymentStatusText').style.color = '#2ecc71';
                        document.getElementById('paymentSubText').innerText = 'Redirecting to order confirmation...';
                        
                        // Generate a fake but realistic Transaction ID
                        let txnId = 'TXN' + Math.floor(1000000000 + Math.random() * 9000000000);
                        
                        // Append Transaction ID to original form and submit
                        let form = document.querySelector('.checkout-container');
                        let hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.name = 'transaction_id';
                        hiddenInput.value = txnId;
                        form.appendChild(hiddenInput);
                        
                        // Add a tiny delay so user sees the "Success" checkmark before redirecting
                        setTimeout(() => { form.submit(); }, 1200);
                    }, 2500);
                }

                function updateCart(action, id, name, price) {
                    $.ajax({
                        url: "api_add_to_cart.php",
                        method: "POST",
                        data: { action: action, item_id: id, item_name: name, price: price },
                        dataType: "json",
                        success: function(response) {
                            // Reload the page to securely recalculate GST, fees, and totals via PHP
                            window.location.reload(); 
                        },
                        error: function() { 
                            alert("Something went wrong updating the cart!"); 
                        }
                    });
                }

                function getCurrentLocation(inputId) {
                    const inputField = document.getElementById(inputId);
                    if (navigator.geolocation) {
                        inputField.value = "Fetching your exact location... 📍";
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
                                        alert("Could not detect full address. Please type manually.");
                                    }
                                }).catch(error => { inputField.value = ""; alert("Error fetching address."); });
                        }, function(error) {
                            inputField.value = ""; alert("Please allow Location Access in your browser popup to use this feature!");
                        });
                    } else {
                        alert("Geolocation is not supported by your browser.");
                    }
                }
            </script>
            
            <?php
        } else {
            echo '<div class="empty-cart">
                    <h3>Cart is Empty 😔</h3>
                    <p>Go back and add some yummy food!</p>
                    <a href="index.php" style="color:#fc8019; font-weight:bold;">Browse Restaurants</a>
                  </div>';
        }
        ?>

</body>
</html>