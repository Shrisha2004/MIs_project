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
<title>Armcuffs - JewelAura</title>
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
  <div class="quote">Aura of Elegance ~ WE CREATE FOR DIVAS</div>
  <a href="../homepage/home.php" class="home-link">Home</a>
</header>

<h1>Armcuffs</h1>

<div class="products">

  <div class="product-card">
    <img src="armcuff1.jpg" alt="Snake Coil Armcuff">
    <h3>Snake Coil Armcuff</h3>
    <p>Rs.300</p>
    <form method="POST">
      <input type="hidden" name="id" value="armcuff1">
      <input type="hidden" name="name" value="Snake Coil Armcuff">
      <input type="hidden" name="price" value="300">
      <input type="hidden" name="image" value="../armcuff_page/armcuff1.jpg">
      <button type="submit" name="add_to_cart" class="add-to-cart">Add to Cart</button>
    </form>
  </div>

  <div class="product-card">
    <img src="armcuff2.jpg" alt="Minimal Armcuff">
    <h3>Minimal Armcuff</h3>
    <p>Rs.250</p>
    <form method="POST">
      <input type="hidden" name="id" value="armcuff2">
      <input type="hidden" name="name" value="Minimal Armcuff">
      <input type="hidden" name="price" value="250">
      <input type="hidden" name="image" value="../armcuff_page/armcuff2.jpg">
      <button type="submit" name="add_to_cart" class="add-to-cart">Add to Cart</button>
    </form>
  </div>

  <div class="product-card">
    <img src="armcuff3.jpg" alt="Elegant Adjustable Armcuff">
    <h3>Elegant Adjustable Armcuff</h3>
    <p>Rs.400</p>
    <form method="POST">
      <input type="hidden" name="id" value="armcuff3">
      <input type="hidden" name="name" value="Elegant Adjustable Armcuff">
      <input type="hidden" name="price" value="400">
      <input type="hidden" name="image" value="../armcuff_page/armcuff3.jpg">
      <button type="submit" name="add_to_cart" class="add-to-cart">Add to Cart</button>
    </form>
  </div>

</div>

<?php if(isset($added_to_cart) && $added_to_cart): ?>
<div class="popup" id="popup1">
  <div class="popup-content">
    <h2>Item Added to Cart!</h2>
    <a href="armcuff.php" class="continue">Continue Shopping</a>
    <a href="../cart_page/my_cart.php" class="cart-link">Go to Cart</a>
  </div>
</div>
<?php endif; ?>

</body>
</html>
