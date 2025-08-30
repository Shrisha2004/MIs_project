<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>JewelAura - Home</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins&display=swap" rel="stylesheet">
  <style>
    body { margin:0; font-family:'Poppins',sans-serif; background:#fffafc; color:#333; }
    header { display:flex; justify-content:space-between; align-items:center; padding:20px; background:#fdf2f8; }
    header h1 { font-family:'Playfair Display',serif; font-size:28px; color:#b76e79; }
    nav a { margin:0 15px; text-decoration:none; color:#555; font-weight:500; }
    nav a:hover { color:#b76e79; }

    .hero { text-align:center; padding:60px 20px; position:relative; }
    .hero img { width:100%; max-height:500px; object-fit:cover; border-radius:12px; opacity:0.8; }
    .hero-text { position:absolute; top:40%; left:50%; transform:translate(-50%,-50%); color:#fff; text-shadow:0 3px 8px rgba(0,0,0,0.6); }
    .hero-text h2 { font-size:40px; color:#0b0707; margin-bottom:15px; }
    .hero-text p { font-weight: 600; }

    .categories {
      display:flex;
      justify-content:center;
      align-items:center;
      gap:25px;
      padding:40px;
      flex-wrap:nowrap;
    }
    .cat-card {
      background:#fff;
      border-radius:12px;
      overflow:hidden;
      box-shadow:0 4px 10px rgba(0,0,0,0.1);
      text-align:center;
      cursor:pointer;
      text-decoration:none;
      width:150px;
    }
    .cat-card img {
      width:100%;
      height:120px;
      object-fit:contain;
      padding:10px;
    }
    .cat-card h3 {
      margin:10px 0;
      font-size:16px;
      color:#b76e79;
    }
    .cat-card:hover { transform:scale(1.05); transition:0.3s; }

    footer { text-align:center; padding:30px; background:#fdf2f8; font-size:14px; }
  </style>
</head>
<body>

<header>
  <h1>JewelAura</h1>
  <nav>
    <a href="cart.php">Cart</a>
    <a href="contact.php">Contact</a>
    <a href="../login_page/login.php">Login / Register</a>
    <a href="#">🔍</a>
  </nav>
</header>

<div class="hero">
  <img src="jewellery.webp" alt="Elegant Jewellery">
  <div class="hero-text">
    <h2>AURA OF ELEGANCE </h2>
    <p>We Create For Divas</p>
  </div>
</div>

<section class="categories">
  <a href="../ring_page/rings.php" class="cat-card">
    <img src="rings.png" alt="Rings"/>
    <h3>Rings</h3>
  </a>
  <a href="../bracelet_page/bracelet.php" class="cat-card">
    <img src="bracelets.jpg" alt="Bracelets"/>
    <h3>Bracelets</h3>
  </a>
  <a href="../earring_page/earring.php" class="cat-card">
    <img src="earings.png" alt="Earrings"/>
    <h3>Earrings</h3>
  </a>
  <a href="../necklace_page/necklace.php" class="cat-card">
    <img src="necklaces.png" alt="Necklaces"/>
    <h3>Necklaces</h3>
  </a>
  <a href="../armcuff_page/armcuff.php" class="cat-card">
    <img src="armcuff.png" alt="Armcuffs"/>
    <h3>Armcuffs</h3>
  </a>
</section>

<footer>
  <p>&copy; 2025 JewelAura. Crafted with Elegance.</p>
</footer>

</body>
</html>
