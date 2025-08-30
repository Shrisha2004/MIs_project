<?php
session_start();
include '../db_connect.php';

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total_price = 0;

foreach ($cart_items as $item) {
    $total_price += $item['price'] * $item['quantity'];
}

// Delete item from cart
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    unset($_SESSION['cart'][$id]);
    header("Location: my_cart.php");
    exit();
}

// Update quantity
if (isset($_POST['update'])) {
    foreach ($_POST['quantities'] as $id => $qty) {
        if($qty > 0) {
            $_SESSION['cart'][$id]['quantity'] = intval($qty);
        }
    }
    header("Location: my_cart.php");
    exit();
}

// Purchase
if (isset($_POST['purchase'])) {
    unset($_SESSION['cart']);
    $success = "Purchase successful! Thank you for shopping.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Cart - JewelAura</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins&display=swap" rel="stylesheet">
<style>
body {
    font-family:'Poppins',sans-serif;
    margin:0;
    background:#fffafc;
    color:#333;
}
header {
    background:#fdf2f8;
    padding:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
header h1 {
    font-family:'Playfair Display',serif;
    font-size:28px;
    color:#b76e79;
}
nav a {
    margin:0 15px;
    text-decoration:none;
    color:#555;
    font-weight:500;
}
nav a:hover {color:#b76e79;}
.cart-container {
    max-width:900px;
    margin:40px auto;
    padding:20px;
    background:#fff;
    border-radius:12px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}
.cart-item {
    display:flex;
    align-items:center;
    justify-content:space-between;
    border-bottom:1px solid #eee;
    padding:15px 0;
}
.cart-item img {
    width:80px;
    height:80px;
    object-fit:contain;
    border-radius:8px;
    margin-right:20px;
}
.item-info {
    flex:2;
}
.item-info h4 {margin:0 0 5px 0;color:#b76e79;}
.item-info p {margin:0;color:#555;font-size:14px;}
.quantity {
    flex:1;
    display:flex;
    align-items:center;
}
.quantity input {
    width:50px;
    padding:6px;
    text-align:center;
    border:1px solid #ccc;
    border-radius:6px;
}
.delete-btn {
    background:#f95e5e;
    border:none;
    padding:6px 12px;
    border-radius:6px;
    color:#fff;
    cursor:pointer;
}
.delete-btn:hover {background:#e04b4b;}
.cart-footer {
    text-align:right;
    margin-top:20px;
}
.cart-footer h3 {margin-bottom:15px;}
.purchase-btn, .update-btn {
    background:#b76e79;
    color:#fff;
    border:none;
    padding:12px 25px;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
    margin-left:10px;
}
.purchase-btn:hover, .update-btn:hover {background:#a05d68;}
.success-msg {
    text-align:center;
    color:green;
    font-weight:bold;
    margin-bottom:15px;
}
.empty-cart {text-align:center;color:#555;font-size:16px;margin:40px 0;}
</style>
</head>
<body>

<header>
    <h1>JewelAura</h1>
    <nav>
        <a href="../homepage/home.php">Home</a>
        <a href="../contact.php">Contact</a>
        <a href="../login_page/login.php">Login / Register</a>
        <a href="#">🔍</a>
    </nav>
</header>

<div class="cart-container">
    <h2 style="text-align:center;color:#b76e79;">My Cart</h2>
    <?php if(isset($success)) echo "<div class='success-msg'>$success</div>"; ?>
    
    <?php if(empty($cart_items)): ?>
        <p class="empty-cart">Your cart is empty!</p>
    <?php else: ?>
    <form method="POST">
        <?php foreach($cart_items as $id => $item): ?>
        <div class="cart-item">
            <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
            <div class="item-info">
                <h4><?php echo $item['name']; ?></h4>
                <p>Price: $<?php echo number_format($item['price'],2); ?></p>
            </div>
            <div class="quantity">
                <input type="number" name="quantities[<?php echo $id; ?>]" value="<?php echo $item['quantity']; ?>" min="1">
            </div>
            <a href="?delete=<?php echo $id; ?>"><button type="button" class="delete-btn">Delete</button></a>
        </div>
        <?php endforeach; ?>
        <div class="cart-footer">
            <h3>Total: $<?php echo number_format($total_price,2); ?></h3>
            <button class="update-btn" type="submit" name="update">Update Cart</button>
            <button class="purchase-btn" type="submit" name="purchase">Purchase</button>
        </div>
    </form>
    <?php endif; ?>
</div>

</body>
</html>
