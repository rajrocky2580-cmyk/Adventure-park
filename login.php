<?php
require 'db.php';
session_start();

$error = '';

$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
$isJsonRequest = strpos($contentType, 'application/json') !== false;

if ($isJsonRequest) {
    $data = json_decode(file_get_contents("php://input"), true);
} else {
    $data = $_POST;
}

// Debug output (remove later)
error_log('Received data: ' . print_r($data, true));


$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$email || !$password) {
        $error = 'Email and password are required.';
        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => $error]);
            exit;
        }
    } else {
        // Fetch user by email
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            $error = 'This email is not registered.';
        } elseif (!password_verify($password, $user['password'])) {
            $error = 'Incorrect password.';
        } else {
            // Success: Set session and redirect or return JSON
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            if ($isJsonRequest) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'name' => $user['name']]);
                exit;
            } else {
                // Redirect to booking.php on success
                header('Location: booking.php');
                exit;
            }
        }

        // If here, error occurred
        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => $error]);
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login | Adventure Park</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-image: url('bg.jpg');
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
      background-attachment: fixed;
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
      margin: 80px auto;
      padding: 40px 30px;
      border-radius: 15px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.2);
      background-color: rgba(255,255,255,0.9);
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
      color: black;
      font-size: 35px;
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
    <a href="register_form.php">Register</a>
  </nav>
</header>

<div class="container">
  <h2>Login to Adventure Park</h2>
  <?php if ($error): ?>
    <div class="error"><?=htmlspecialchars($error)?></div>
  <?php endif; ?>
  <form action="login.php" method="POST" novalidate>
    <input type="email" name="email" placeholder="Enter your email" required value="<?=htmlspecialchars($email ?? '')?>">
    <input type="password" name="password" placeholder="Enter your password" required>
    <button type="submit">Login</button>
  </form>
  <div class="footer">
    Don't have an account? <a href="register_form.php">Register here</a>
  </div>
</div>

</body>
</html>
