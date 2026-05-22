<?php
$error   = htmlspecialchars($_GET['error']   ?? '');
$success = htmlspecialchars($_GET['success'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | Adventure Park</title>
  <style>
  body {
  margin: 0;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-image: url('bg.jpg');
  background-size: cover;            /* Make image cover entire screen */
  background-repeat: no-repeat;      /* Prevent tiling */
  background-position: center;       /* Center the image */
  background-attachment: fixed;      /* Fix image while scrolling */
}


    header {
      background: linear-gradient(to right, #000000, #1e1e2f);
      color: #fff;
      padding: 20px;
      text-align: center;
      font-size: 24px;
    }

    header span {
      display: block;
      font-size: 14px;
      color: yellow;
      margin-top: 5px;
    }

    nav {
      text-align: right;
      padding: 0 30px;
      margin-top: -40px;
    }

    nav a {
      color: white;
      text-decoration: none;
      margin-left: 25px;
      font-weight: bold;
    }

    .container {
      max-width: 400px;
      /* background-color:rgba(255, 78, 78, 0.39); */
      margin: 80px auto;
      padding: 40px 30px;
      border-radius: 15px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    }

    h2 {
      text-align: center;
      margin-bottom: 30px;
      color: black;
      font-size: 35PX;
    }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 10px;
      font-size: 16px;
    }

    button {
      width: 100%;
      background-color:rgb(1, 22, 44);
      color: white;
      padding: 12px;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      cursor: pointer;
    }

    button:hover {
      background-color:rgb(164, 205, 16);
    }

    .footer {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }

    .footer a {
      color: #007bff;
      text-decoration: none;
    }

    .footer a:hover {
      text-decoration: underline;
    }
  .error {
    background: #ffcccc;
    border: 1px solid red;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 8px;
    color: red;
    font-weight: bold;
    text-align: center;
  }
  .success {
    background: #ccffcc;
    border: 1px solid green;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 8px;
    color: green;
    font-weight: bold;
    text-align: center;
  }
  </style>
</head>
<body>

  <header>
    ADVENTURE PARK
    <span>Unleash the Adventure Within!</span>
    <nav>
      <a href="home.html">Home</a>
      <a href="blog.html">Blog</a>
      <a href="contact.html">Contact Us</a>
      <a href="booking.php">Book Now</a>
      <a href="register_form.php">Register</a>
    </nav>
  </header>

  <div class="container">
    <h2>Login to Adventure Park</h2>
    <?php if ($error): ?>
      <div class="error"><?= $error ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="success"><?= $success ?></div>
    <?php endif; ?>
    <form action="login.php" method="POST">
      <input type="email" name="email" placeholder="Enter your email" required>
      <input type="password" name="password" placeholder="Enter your password" required>
      <button type="submit">Login</button>
    </form>
    <div class="footer">
      Don't have an account? <a href="register_form.php">Register here</a>
    </div>
  </div>

</body>
</html>
