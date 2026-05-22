<?php
session_start();

// Redirect to login if user not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login_form.php');
    exit;
}

require 'db.php';

// Fetch logged-in user's details for form prefill
$stmt = $pdo->prepare("SELECT name, email, phone FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$userData = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header("Content-Type: application/json");

    $user_id = $_SESSION['user_id'];
    $data = json_decode(file_get_contents("php://input"), true);

    if (
        empty($data['name']) || empty($data['email']) || empty($data['phone']) ||
        empty($data['address']) || empty($data['visitDate']) || empty($data['rides']) ||
        empty($data['total']) || empty($data['payment'])
    ) {
        http_response_code(400);
        echo json_encode(["error" => "Missing required fields"]);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO bookings 
          (user_id, name, email, phone, address, visit_date, rides, total_amount, payment_method)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([
            $user_id,
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['address'],
            $data['visitDate'],
            json_encode($data['rides']),
            $data['total'],
            $data['payment']
        ]);

        echo json_encode(["success" => true]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => "Server error: " . $e->getMessage()]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Book Now | Pacific Park</title>
  <link rel="stylesheet" href="booking-style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;400&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"/>
  <style>
    .step { display: none; }
    .step.active { display: block; }
    .step-nav { margin: 20px 0; text-align: center; }
    .step-nav span { display: inline-block; width: 18px; height: 18px; border-radius: 50%; background: #eee; margin: 0 6px; line-height: 18px; font-size: 12px; color: #555; }
    .step-nav .active { background: #4e54c8; color: #fff; }
    .rides-list { margin: 20px 0; }
    .rides-list label { display: flex; align-items: center; margin-bottom: 10px; }
    .rides-list input[type='number'] { width: 60px; margin-left: 10px; }
    .payment-options label { display: block; margin-bottom: 10px; }
    .summary { background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 20px 0; }
  </style>
</head>
<body class="book-now-body">
  <video id="bgVideo" src="videos/video.mp4" autoplay loop muted playsinline></video>
  <div class="bg-overlay"></div>
  <header>
    <div class="container header-flex">
      <img src="image/logo.png" alt="Adventure Park Logo" class="logo" />
      <div class="header-title-group">
        <h1>ADVENTURE PARK</h1>
        <p class="header-tagline">Unleash the Adventure Within!</p>
      </div>
      <nav>
        <a href="home.html">HOME</a>
        <a href="blog.html">BLOG</a>
        <a href="contact.html">CONTACT US</a>
        <a href="booking.php">BOOK NOW</a>
        <a href="logout.php">LOGOUT</a>
      </nav>
    </div>
  </header>

  <main>
    <div class="book-now-container">
      <form id="multiStepBookingForm" class="glass-card" onsubmit="return false;">
        <div class="step-nav">
          <span id="nav1" class="active">1</span>
          <span id="nav2">2</span>
          <span id="nav3">3</span>
          <span id="nav4">4</span>
        </div>

        <!-- Step 1: User Details -->
        <div class="step active" id="step1">
          <h2>Step 1: Your Details</h2>
          <div class="form-group"><input type="text" id="name" placeholder="Your Name" required
            value="<?= htmlspecialchars($userData['name'] ?? '') ?>" /></div>
          <div class="form-group"><input type="email" id="email" placeholder="Your Email" required
            value="<?= htmlspecialchars($userData['email'] ?? '') ?>" /></div>
          <div class="form-group"><input type="tel" id="phone" placeholder="Your Phone Number" required pattern="[0-9]{10,15}"
            value="<?= htmlspecialchars($userData['phone'] ?? '') ?>" /></div>
          <div class="form-group"><input type="text" id="address" placeholder="Your Address" required /></div>
          <div class="form-group"><input type="date" id="visitDate" required /></div>
          <button type="button" class="button-animate book-btn" id="toStep2">Next</button>
        </div>

        <!-- Step 2: Ride Selection -->
        <div class="step" id="step2">
          <h2>Step 2: Select Rides</h2>
          <div class="rides-list">
            <label>Zipline (₹500)<input type="number" min="0" value="0" data-price="500" class="ride-qty" data-ride="Zipline" /></label>
            <label>Wave Pool (₹300)<input type="number" min="0" value="0" data-price="300" class="ride-qty" data-ride="Wave Pool" /></label>
            <label>Roller Coaster (₹700)<input type="number" min="0" value="0" data-price="700" class="ride-qty" data-ride="Roller Coaster" /></label>
            <label>Chairoplane (₹250)<input type="number" min="0" value="0" data-price="250" class="ride-qty" data-ride="Chairoplane" /></label>
          </div>
          <button type="button" class="button-animate book-btn" id="backToStep1">Back</button>
          <button type="button" class="button-animate book-btn" id="toStep3">Next</button>
        </div>

        <!-- Step 3: Payment Options -->
        <div class="step" id="step3">
          <h2>Step 3: Payment</h2>
          <div class="summary" id="orderSummary"></div>
          <div class="payment-options">
            <label><input type="radio" name="payment" value="upi" required /> UPI</label>
            <label><input type="radio" name="payment" value="card" /> Credit/Debit Card</label>
            <label><input type="radio" name="payment" value="cod" /> Cash on Arrival</label>
          </div>
          <button type="button" class="button-animate book-btn" id="backToStep2">Back</button>
          <button type="button" class="button-animate book-btn" id="toStep4">Pay</button>
        </div>

        <!-- Step 4: Confirmation -->
        <div class="step" id="step4">
          <h2>Booking Confirmed!</h2>
          <div class="form-success show">
            <div class="success-icon">&#10003;</div>
            <p>Thank you for booking!<br>We will contact you soon.<br>Your payment option: <span id="chosenPayment"></span></p>
          </div>
        </div>
      </form>
    </div>
  </main>

  <footer>
    <!-- your existing footer code -->
  </footer>

  <script>
    const steps = document.querySelectorAll('.step');
    const navs = document.querySelectorAll('.step-nav span');

    function showStep(n) {
      steps.forEach((s, i) => {
        s.classList.toggle('active', i === n);
        navs[i].classList.toggle('active', i === n);
      });
    }

    document.getElementById('toStep2').onclick = () => {
      // Validate Step 1 inputs before next step
      const name = document.getElementById('name').value.trim();
      const email = document.getElementById('email').value.trim();
      const phone = document.getElementById('phone').value.trim();
      const address = document.getElementById('address').value.trim();
      const visitDate = document.getElementById('visitDate').value;

      if (!name || !email || !phone || !address || !visitDate) {
        alert("Please fill all your details.");
        return;
      }
      showStep(1);
    };

    document.getElementById('backToStep1').onclick = () => showStep(0);

    document.getElementById('toStep3').onclick = () => {
      const summary = document.getElementById('orderSummary');
      let total = 0;
      let rideSummary = '';
      document.querySelectorAll('.ride-qty').forEach(input => {
        const qty = parseInt(input.value);
        if (qty > 0) {
          const price = parseInt(input.dataset.price);
          const name = input.dataset.ride;
          rideSummary += `${name} x ${qty} = ₹${qty * price}<br>`;
          total += qty * price;
        }
      });
      if(total === 0){
        alert("Please select at least one ride.");
        return;
      }
      summary.innerHTML = rideSummary + `<strong>Total: ₹${total}</strong>`;
      showStep(2);
    };

    document.getElementById('backToStep2').onclick = () => showStep(1);

    document.getElementById('toStep4').onclick = async () => {
      const formData = {
        name: document.getElementById('name').value.trim(),
        email: document.getElementById('email').value.trim(),
        phone: document.getElementById('phone').value.trim(),
        address: document.getElementById('address').value.trim(),
        visitDate: document.getElementById('visitDate').value,
        rides: [],
        total: 0,
        payment: document.querySelector('input[name="payment"]:checked')?.value || ''
      };

      if (!formData.payment) {
        alert("Please select a payment method.");
        return;
      }

      document.querySelectorAll('.ride-qty').forEach(input => {
        const qty = parseInt(input.value);
        if (qty > 0) {
          formData.rides.push({ ride: input.dataset.ride, quantity: qty, price: parseInt(input.dataset.price) });
          formData.total += qty * parseInt(input.dataset.price);
        }
      });

      if (formData.rides.length === 0) {
        alert("Please select at least one ride.");
        return;
      }

      try {
        const res = await fetch('booking.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(formData)
        });
        const json = await res.json();
        if (json.success) {
          showStep(3);
          document.getElementById('chosenPayment').textContent = formData.payment.toUpperCase();
        } else {
          alert(json.error || 'Booking failed. Please try again.');
        }
      } catch (e) {
        alert('Server error. Please try again later.');
      }
    };
  </script>
</body>
</html>
