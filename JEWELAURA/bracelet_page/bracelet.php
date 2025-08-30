<?php
session_start();

// Add product to cart
if(isset($_POST['add_to_cart'])) {
    $product_id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];

    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if(isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += 1;
    } else {
        $_SESSION['cart'][$product_id] = [
            'name' => $name,
            'price' => $price,
            'image' => $image,
            'quantity' => 1
        ];
    }

    $added_to_cart = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bracelets - JewelAura</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins&display=swap" rel="stylesheet">
<style>
body {font-family:'Poppins',sans-serif;margin:0;background:#fffafc;color:#333;}
header {display:flex;justify-content:space-between;align-items:center;padding:20px 40px;background:#fdf2f8;border-bottom:2px solid #f1e1e4;}
.logo {font-family:'Playfair Display',serif;font-size:24px;color:#b76e79;font-weight:600;}
.quote {font-size:16px;font-weight:bold;color:#a05d68;text-align:center;flex-grow:1;margin:0 20px;}
.home-link {text-decoration:none;padding:8px 15px;background:#b76e79;color:#fff;border-radius:6px;font-weight:500;transition:0.2s;}
.home-link:hover {background:#a05d68;}
h1 {text-align:center;margin:20px 0;color:#b76e79;font-size:32px;}
.products {display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;padding:0 40px 40px 40px;}
.product-card {background:#fff;border-radius:12px;box-shadow:0 4px 10px rgba(0,0,0,0.1);text-align:center;padding:15px;transition:transform 0.2s;}
.product-card:hover {transform:translateY(-5px);}
.product-card img {width:100%;max-height:250px;object-fit:contain;border-radius:10px;}
.product-card h3 {margin:10px 0 5px;font-size:18px;color:#444;}
.product-card p {margin:0 0 10px 0;color:#b76e79;font-weight:600;font-size:16px;}
.add-to-cart {display:inline-block;padding:8px 15px;background:#b76e79;color:#fff;border-radius:6px;text-decoration:none;font-weight:500;transition:0.2s;}
.add-to-cart:hover {background:#a05d68;}
.popup {position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);display:flex;justify-content:center;align-items:center;z-index:1000;}
.popup-content {background:#fff;padding:30px;border-radius:12px;text-align:center;max-width:300px;box-shadow:0 4px 10px rgba(0,0,0,0.2);}
.popup-content h2 {color:#b76e79;margin-bottom:15px;}
.popup-content a {display:inline-block;margin:10px 5px;padding:8px 15px;border-radius:6px;text-decoration:none;font-weight:500;}
.continue {background:#f3f3f3;color:#333;}
.cart-link {background:#b76e79;color:#fff;}
.cart-link:hover {background:#a05d68;}
</style>
</head>
<body>

<header>
  <div class="logo">JewelAura</div>
  <div class="quote">AURA OF ELEGANCE ~ We Create For Divas</div>
  <a href="../homepage/home.php" class="home-link">Home</a>
</header>

<h1>Bracelets</h1>

<div class="products">

  <div class="product-card">
    <img src="bracelet1.jpg" alt="Elegant Gold Plated Bracelet">
    <h3>Elegant Gold Plated Bracelet</h3>
    <p>Rs.1000</p>
    <form method="POST">
      <input type="hidden" name="id" value="bracelet1">
      <input type="hidden" name="name" value="Elegant Gold Plated Bracelet">
      <input type="hidden" name="price" value="1000">
      <input type="hidden" name="image" value="../bracelet_page/bracelet1.jpg">
      <button type="submit" name="add_to_cart" class="add-to-cart">Add to Cart</button>
    </form>
  </div>

  <div class="product-card">
    <img src="bracelet2.webp" alt="Golden Stackable Bracelet Set">
    <h3>Golden Stackable Bracelet Set</h3>
    <p>Rs.800</p>
    <form method="POST">
      <input type="hidden" name="id" value="bracelet2">
      <input type="hidden" name="name" value="Golden Stackable Bracelet Set">
      <input type="hidden" name="price" value="800">
      <input type="hidden" name="image" value="../bracelet_page/bracelet2.webp">
      <button type="submit" name="add_to_cart" class="add-to-cart">Add to Cart</button>
    </form>
  </div>

  <div class="product-card">
    <img src="bracelet3.jpg" alt="Vintage Cross Wire Bangle">
    <h3>Vintage Cross Wire Bangle</h3>
    <p>Rs.600</p>
    <form method="POST">
      <input type="hidden" name="id" value="bracelet3">
      <input type="hidden" name="name" value="Vintage Cross Wire Bangle">
      <input type="hidden" name="price" value="600">
      <input type="hidden" name="image" value="../bracelet_page/bracelet3.jpg">
      <button type="submit" name="add_to_cart" class="add-to-cart">Add to Cart</button>
    </form>
  </div>

</div>

<?php if(isset($added_to_cart) && $added_to_cart): ?>
<div class="popup" id="popup1">
  <div class="popup-content">
    <h2>Item Added to Cart!</h2>
    <a href="bracelet.php" class="continue">Continue Shopping</a>
    <a href="../cart_page/my_cart.php" class="cart-link">Go to Cart</a>
  </div>
</div>
<?php endif; ?>

</body>
</html>
