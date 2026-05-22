<?php $error = htmlspecialchars($_GET['error'] ?? ''); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register | Adventure Park</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-image: url('bg.jpg');
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
      background-attachment: fixed;
      position: relative;
    }

    /* Dark overlay for readability */
    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      z-index: -1;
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
      max-width: 450px;
      /* background-color: rgba(255, 255, 255, 0.9); */
      margin: 80px auto;
      padding: 40px 30px;
      border-radius: 15px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    h2 {
      text-align: center;
      margin-bottom: 35px;
      color: black;
      font-size: 32px;
    }

    input[type="text"],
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
      background-color: rgb(1, 22, 44);
      color: white;
      padding: 12px;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      cursor: pointer;
    }

    button:hover {
      background-color: rgb(164, 205, 16);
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
      <a href="login_form.php">Login</a>
    </nav>
  </header>

  <div class="container">
    <h2>Create Your Account</h2>
    <?php if ($error): ?>
      <div class="error"><?= $error ?></div>
    <?php endif; ?>
    <form action="register_user.php" method="POST">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email Address" required>
      <input type="text" name="phone" placeholder="Phone Number" maxlength="15" required>

      <input type="password" name="password" placeholder="Password" required>
      <input type="password" name="confirm_password" placeholder="Confirm Password" required>
      <button type="submit">Register</button>
    </form>
    <!-- <div class="footer">
      Already have an account? <a href="login.php">Login here</a>
    </div> -->
  </div>

</body>
</html>
