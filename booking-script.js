// booking-script.js
(function() {
  function byId(id) { return document.getElementById(id); }
  const steps = [byId('step1'), byId('step2'), byId('step3'), byId('step4')];
  const navs = [byId('nav1'), byId('nav2'), byId('nav3'), byId('nav4')];
  let currentStep = 0;
  function showStep(idx) {
    steps.forEach((s, i) => s && s.classList.toggle('active', i === idx));
    navs.forEach((n, i) => n && n.classList.toggle('active', i === idx));
    currentStep = idx;
    console.log('Switched to step', idx+1);
  }
  // Error message helpers
  function setError(inputId, message) {
    let input = byId(inputId);
    if (!input) return;
    let err = input.nextElementSibling;
    if (!err || !err.classList.contains('error-msg')) {
      err = document.createElement('div');
      err.className = 'error-msg';
      err.style.color = 'red';
      err.style.fontSize = '0.9em';
      err.style.marginTop = '2px';
      input.parentNode.insertBefore(err, input.nextSibling);
    }
    err.textContent = message;
  }
  function clearError(inputId) {
    let input = byId(inputId);
    if (!input) return;
    let err = input.nextElementSibling;
    if (err && err.classList.contains('error-msg')) {
      err.textContent = '';
    }
  }
  // Step 1: User details validation
  var nextBtn = byId('toStep2');
  if (!nextBtn) {
    alert('Booking form error: Next button not found!');
    console.error('Booking form error: Next button with id="toStep2" not found!');
    return;
  }
  nextBtn.onclick = function() {
    const name = byId('name').value.trim();
    const email = byId('email').value.trim();
    const phone = byId('phone').value.trim();
    const address = byId('address').value.trim();
    const visitDate = byId('visitDate').value;
    let valid = true;
    if (!name) { setError('name', 'Name is required.'); valid = false; } else { clearError('name'); }
    if (!email) { setError('email', 'Email is required.'); valid = false; } else { clearError('email'); }
    if (!phone) { setError('phone', 'Phone is required.'); valid = false; } else { clearError('phone'); }
    if (!address) { setError('address', 'Address is required.'); valid = false; } else { clearError('address'); }
    if (!visitDate) { setError('visitDate', 'Date is required.'); valid = false; } else { clearError('visitDate'); }
    if (valid) {
      showStep(1);
    } else {
      console.log('Validation failed on step 1');
    }
  };
  var back1 = byId('backToStep1');
  if (back1) back1.onclick = function() { showStep(0); };
  var next2 = byId('toStep3');
  if (next2) next2.onclick = function() {
    // At least one ride must be selected
    const rideInputs = document.querySelectorAll('.ride-qty');
    let anySelected = false;
    rideInputs.forEach(input => { if(parseInt(input.value) > 0) anySelected = true; });
    if(!anySelected) {
      alert('Please select at least one ride.');
      return;
    }
    // Show summary
    const name = byId('name').value.trim();
    const email = byId('email').value.trim();
    const phone = byId('phone').value.trim();
    const address = byId('address').value.trim();
    const visitDate = byId('visitDate').value;
    let summary = '<strong>Order Summary:</strong><ul>';
    summary += `<li><strong>Name:</strong> ${name}</li>`;
    summary += `<li><strong>Email:</strong> ${email}</li>`;
    summary += `<li><strong>Phone:</strong> ${phone}</li>`;
    summary += `<li><strong>Address:</strong> ${address}</li>`;
    summary += `<li><strong>Date of Visit:</strong> ${visitDate}</li>`;
    let total = 0;
    rideInputs.forEach(input => {
      const qty = parseInt(input.value);
      if(qty > 0) {
        const price = parseInt(input.getAttribute('data-price'));
        const ride = input.getAttribute('data-ride');
        summary += `<li>${ride} x ${qty} = ₹${qty*price}</li>`;
        total += qty*price;
      }
    });
    summary += `</ul><strong>Total: ₹${total}</strong>`;
    byId('orderSummary').innerHTML = summary;
    showStep(2);
  };
  var back2 = byId('backToStep2');
  if (back2) back2.onclick = function() { showStep(1); };
  var next3 = byId('toStep4');
  if (next3) next3.onclick = function() {
    const payment = document.querySelector('input[name="payment"]:checked');
    if(!payment) {
      alert('Please select a payment option.');
      return;
    }
    byId('chosenPayment').textContent = payment.nextSibling.textContent.trim();
    showStep(3);
  };
  // Show the first step on load
  showStep(0);
})(); 