<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Adventure Park</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="auth.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
  <video id="bgVideo" src="videos/video.mp4" autoplay loop muted playsinline></video>
  <div class="bg-overlay"></div>
  
  <header>
    <div class="container header-flex">
      <img src="image/logo.png" alt="Adventure Park Logo" class="logo">
      <div class="header-title-group">
        <h1>ADVENTURE PARK</h1>
        <p class="header-tagline">Unleash the Adventure Within!</p>
      </div>
      <nav>
        <a href="home.html">HOME</a>
        <a href="blog.html">BLOG</a>
        <a href="contact.html">CONTACT US</a>
        <a href="booking.php">BOOK NOW</a>
        <a href="auth.php" class="active">LOGIN</a>
        <span class="socials">
          <a href="https://www.facebook.com/raaz.rocky.794" target="_blank"><i class="fab fa-facebook"></i></a>
          <a href="https://www.instagram.com/rajrockyofficial?igsh=NTc4MTIwNjQ2YQ==" target="_blank"><i class="fab fa-instagram"></i></a>
          <a href="https://wa.me/919608816870" target="_blank"><i class="fab fa-whatsapp"></i></a>
        </span>
      </nav>
    </div>
  </header>

  <div class="auth-container">
    <div class="auth-card">
      <div class="auth-header">
        <h2>Welcome Back!</h2>
        <p>Sign in to your Adventure Park account</p>
      </div>

      <div class="auth-tabs">
        <button class="tab-btn active" data-tab="login">Login</button>
        <button class="tab-btn" data-tab="register">Register</button>
      </div>

      <!-- Login Form -->
      <form id="loginForm" class="auth-form active">
        <div class="form-group">
          <div class="input-icon">
            <i class="fas fa-envelope"></i>
            <input type="email" id="loginEmail" placeholder="Email" required>
          </div>
        </div>
        
        <div class="form-group">
          <div class="input-icon">
            <i class="fas fa-lock"></i>
            <input type="password" id="loginPassword" placeholder="Password" required>
            <button type="button" class="toggle-password">
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>

        <div class="form-options">
          <label class="checkbox-container">
            <input type="checkbox" id="rememberMe">
            <span class="checkmark"></span>
            Remember me
          </label>
          <a href="#" class="forgot-password">Forgot Password?</a>
        </div>

        <button type="submit" class="auth-btn">
          <span>Sign In</span>
          <i class="fas fa-arrow-right"></i>
        </button>

        <div class="social-login">
          <p>Or sign in with</p>
          <div class="social-buttons">
            <button type="button" class="social-btn google">
              <i class="fab fa-google"></i>
              Google
            </button>
            <button type="button" class="social-btn facebook">
              <i class="fab fa-facebook-f"></i>
              Facebook
            </button>
          </div>
        </div>
      </form>

      <!-- Register Form -->
      <form id="registerForm" class="auth-form">
        <div class="form-group">
          <div class="input-icon">
            <i class="fas fa-user"></i>
            <input type="text" id="registerName" placeholder="Name" required>
          </div>
        </div>

        <div class="form-group">
          <div class="input-icon">
            <i class="fas fa-envelope"></i>
            <input type="email" id="registerEmail" placeholder="Email" required>
          </div>
        </div>
        
        <div class="form-group">
          <div class="input-icon">
            <i class="fas fa-phone"></i>
            <input type="tel" id="registerPhone" placeholder="Phone" required>
          </div>
        </div>
        
        <div class="form-group">
          <div class="input-icon">
            <i class="fas fa-lock"></i>
            <input type="password" id="registerPassword" placeholder="Password" required>
            <button type="button" class="toggle-password">
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>

        <div class="form-group">
          <div class="input-icon">
            <i class="fas fa-lock"></i>
            <input type="password" id="confirmPassword" placeholder="Confirm Password" required>
            <button type="button" class="toggle-password">
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>

        <div class="form-options">
          <label class="checkbox-container">
            <input type="checkbox" id="agreeTerms" required>
            <span class="checkmark"></span>
            I agree to the <a href="#" class="terms-link">Terms & Conditions</a>
          </label>
        </div>

        <button type="submit" class="auth-btn">
          <span>Create Account</span>
          <i class="fas fa-arrow-right"></i>
        </button>
      </form>

      <!-- Success Message -->
      <div id="successMessage" class="success-message">
        <div class="success-icon">
          <i class="fas fa-check-circle"></i>
        </div>
        <h3>Welcome to Adventure Park!</h3>
        <p>You have successfully signed in to your account.</p>
        <button class="auth-btn" onclick="window.location.href='home.html'">
          Continue to Home
        </button>
      </div>
    </div>
  </div>

  <script src="auth.js"></script>
</body>
</html> 