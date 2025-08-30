<?php
session_start();
include '../db_connect.php';
$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total_price = 0;
foreach ($cart_items as $item) {
    $total_price += $item['price'] * $item['quantity'];
}
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    unset($_SESSION['cart'][$id]);
    header("Location: popup_cart.php");
    exit();
}
if (isset($_POST['purchase'])) {
    unset($_SESSION['cart']);
    $success = "Purchase successful! Thank you for shopping.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Cart - JewelAura</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins&display=swap" rel="stylesheet">
<style>
body {font-family:'Poppins',sans-serif;margin:0;background:#fdf2f8;}
.cart-overlay {position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);display:flex;justify-content:center;align-items:center;z-index:1000;}
.cart-container {background:#fff;width:90%;max-width:600px;border-radius:12px;padding:30px;box-shadow:0 4px 20px rgba(0,0,0,0.3);position:relative;animation:slideIn 0.4s ease;}
.close-btn {position:absolute;top:15px;right:20px;font-size:24px;font-weight:bold;color:#b76e79;cursor:pointer;}
.cart-item {display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;border-bottom:1px solid #eee;padding-bottom:10px;}
.cart-item img {width:60px;height:60px;object-fit:contain;border-radius:8px;margin-right:15px;}
.item-info {flex:1;}
.item-info h4 {margin:0 0 5px 0;color:#b76e79;}
.item-info p {margin:0;font-size:14px;color:#333;}
.quantity {display:flex;align-items:center;}
.quantity input {width:50px;padding:5px;text-align:center;border:1px solid #ccc;border-radius:6px;margin:0 5px;}
.delete-btn {background:#f95e5e;border:none;padding:6px 10px;border-radius:6px;color:#fff;cursor:pointer;}
.delete-btn:hover {background:#e04b4b;}
.cart-footer {text-align:right;margin-top:20px;}
.cart-footer h3 {margin-bottom:15px;}
.purchase-btn {background:#b76e79;color:#fff;border:none;padding:12px 25px;border-radius:8px;font-weight:bold;cursor:pointer;}
.purchase-btn:hover {background:#a05d68;}
.success-msg {text-align:center;color:green;font-weight:bold;margin-bottom:15px;}
@keyframes slideIn {from { transform: translateY(-50px); opacity:0; } to { transform: translateY(0); opacity:1; }}
</style>
</head>
<body>
<div class="cart-overlay">
    <div class="cart-container">
        <span class="close-btn" onclick="window.close()">×</span>
        <h2>Your Cart</h2>
        <?php if(isset($success)) echo "<div class='success-msg'>$success</div>"; ?>
        <?php if(empty($cart_items)): ?>
            <p>Your cart is empty!</p>
        <?php else: ?>
            <?php foreach($cart_items as $id => $item): ?>
                <div class="cart-item">
                    <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                    <div class="item-info">
                        <h4><?php echo $item['name']; ?></h4>
                        <p>Price: $<?php echo number_format($item['price'],2); ?></p>
                    </div>
                    <div class="quantity">
                        <input type="number" value="<?php echo $item['quantity']; ?>" min="1" disabled>
                    </div>
                    <a href="?delete=<?php echo $id; ?>"><button class="delete-btn">Delete</button></a>
                </div>
            <?php endforeach; ?>
            <div class="cart-footer">
                <h3>Total: $<?php echo number_format($total_price,2); ?></h3>
                <form method="POST">
                    <button class="purchase-btn" name="purchase">Purchase</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
