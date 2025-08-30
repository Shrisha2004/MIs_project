<?php
session_start();
include '../db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM login WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['username']; // store username in session
            // Redirect to homepage folder
            header("Location: http://localhost/JEWELAURA/homepage/");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No user found with that email.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login - JewelAura</title>
  <style>
    body {
      font-family: Poppins, sans-serif;
      margin:0;
      height:100vh;
      display:flex;
      justify-content:center;
      align-items:center;
      background: url('../login_page/loginimg.webp') no-repeat center center/cover;
      position: relative;
    }

    body::before {
      content:"";
      position:absolute;
      top:0; left:0;
      width:100%; height:100%;
      background:rgba(0,0,0,0.4);
      z-index:0;
    }

    .form-box {
      background:#fff;
      padding:30px;
      border-radius:12px;
      box-shadow:0 4px 10px rgba(0,0,0,0.2);
      width:350px;
      position:relative;
      z-index:1;
    }

    h2 { color:#b76e79; text-align:center; }

    input { width:100%; padding:10px; margin:10px 0; border:1px solid #ccc; border-radius:6px; }

    button { width:100%; background:#b76e79; color:#fff; border:none; padding:12px; border-radius:6px; cursor:pointer; font-weight:bold; }
    button:hover { background:#a05d68; }

    p { text-align:center; }
    p a { color:#b76e79; text-decoration:none; font-weight:500; }
    p a:hover { text-decoration:underline; }
  </style>
</head>
<body>
  <div class="form-box">
    <h2>Login</h2>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
    <p>Don’t have an account? <a href="../register_page/register.php">Register</a></p>
  </div>
</body>
</html>
