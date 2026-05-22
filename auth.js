document.addEventListener('DOMContentLoaded', () => {
  const loginForm = document.getElementById('loginForm');
  const registerForm = document.getElementById('registerForm');
  const successMessage = document.getElementById('successMessage');
  const tabs = document.querySelectorAll('.tab-btn');
  const authCard = document.querySelector('.auth-card');

  // Toggle between login and register tabs
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');

      if (tab.dataset.tab === 'login') {
        loginForm.classList.add('active');
        registerForm.classList.remove('active');
        successMessage.style.display = 'none';
      } else {
        registerForm.classList.add('active');
        loginForm.classList.remove('active');
        successMessage.style.display = 'none';
      }
    });
  });

  // Show/hide password toggle
  document.querySelectorAll('.toggle-password').forEach(button => {
    button.addEventListener('click', () => {
      const input = button.previousElementSibling;
      if (input.type === 'password') {
        input.type = 'text';
        button.innerHTML = '<i class="fas fa-eye-slash"></i>';
      } else {
        input.type = 'password';
        button.innerHTML = '<i class="fas fa-eye"></i>';
      }
    });
  });

  // Helper to display alert messages
  function showAlert(message) {
    alert(message);
  }

  // Handle login form submit
  loginForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    const email = document.getElementById('loginEmail').value.trim();
    const password = document.getElementById('loginPassword').value.trim();

    if (!email || !password) {
      showAlert('Please fill in all fields.');
      return;
    }

    try {
      const response = await fetch('login.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, password })
      });
      const data = await response.json();

      if (data.success) {
        successMessage.querySelector('h3').textContent = `Welcome back, ${data.name}!`;
        successMessage.style.display = 'block';
        loginForm.style.display = 'none';
        registerForm.style.display = 'none';
      } else {
        showAlert(data.error || 'Login failed.');
      }
    } catch (error) {
      showAlert('An error occurred. Please try again.');
      console.error(error);
    }
  });

  // Handle register form submit
  registerForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    const name = document.getElementById('registerName').value.trim();
    const email = document.getElementById('registerEmail').value.trim();
    const phone = document.getElementById('registerPhone').value.trim();
    const password = document.getElementById('registerPassword').value.trim();
    const confirmPassword = document.getElementById('confirmPassword').value.trim();
    const agreeTerms = document.getElementById('agreeTerms').checked;

    if (!name || !email || !phone || !password || !confirmPassword) {
      showAlert('Please fill in all fields.');
      return;
    }
    if (password !== confirmPassword) {
      showAlert('Passwords do not match.');
      return;
    }
    if (!agreeTerms) {
      showAlert('You must agree to the Terms & Conditions.');
      return;
    }

    try {
      const response = await fetch('register.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ name, email, phone, password })
      });
      const data = await response.json();

      if (data.success) {
        successMessage.querySelector('h3').textContent = `Account created! Welcome, ${name}!`;
        successMessage.style.display = 'block';
        loginForm.style.display = 'none';
        registerForm.style.display = 'none';
      } else {
        showAlert(data.error || 'Registration failed.');
      }
    } catch (error) {
      showAlert('An error occurred. Please try again.');
      console.error(error);
    }
  });
});
