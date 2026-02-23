<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Care Hospital | Register</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link rel="stylesheet" href="register.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="register-page">
  <div class="register-wrapper">

    <!-- SUCCESS OVERLAY -->
    <div class="success-overlay" id="successOverlay">
      <div class="checkmark">
        <i class="fa-solid fa-check"></i>
      </div>
      <p>Registration Successful</p>
    </div>

    <h2>Create Account</h2>
    <p>Register with Mamta Hospital</p>

    <form id="registerForm">

      <!-- ROLE -->
      <div class="input-group">
        <select required>
          <option value="">Register As</option>
          <option>Patient</option>
          <option>Doctor</option>
        </select>
        <label>Role</label>
      </div>

      <!-- NAME -->
      <div class="input-group">
        <input type="text" required placeholder=" ">
        <label>Full Name</label>
        <i class="fa-solid fa-user"></i>
      </div>

      <!-- EMAIL -->
      <div class="input-group">
        <input type="email" required placeholder=" ">
        <label>Email Address</label>
        <i class="fa-solid fa-envelope"></i>
      </div>

      <!-- PHONE -->
      <div class="input-group">
        <input type="tel" required placeholder=" ">
        <label>Mobile Number</label>
        <i class="fa-solid fa-phone"></i>
      </div>

      <!-- PASSWORD -->
      <div class="input-group">
        <input type="password" id="password" required placeholder=" ">
        <label>Password</label>
        <i class="fa-solid fa-eye" onclick="togglePassword()"></i>
      </div>

      <!-- CONFIRM PASSWORD -->
      <div class="input-group">
        <input type="password" required placeholder=" ">
        <label>Confirm Password</label>
        <i class="fa-solid fa-lock"></i>
      </div>

      <button type="submit" class="register-btn" id="registerBtn">
        <span>Create Account</span>
        <div class="spinner"></div>
      </button>

      <div class="register-footer">
        Already have an account? <a href="login.php">Login</a>
      </div>

    </form>
  </div>
</main>

<?php include 'footer.php'; ?>

<script>
function togglePassword() {
  const p = document.getElementById("password");
  p.type = p.type === "password" ? "text" : "password";
}

document.getElementById("registerForm").addEventListener("submit", function(e) {
  e.preventDefault();

  const btn = document.getElementById("registerBtn");
  const overlay = document.getElementById("successOverlay");

  btn.classList.add("loading");

  setTimeout(() => {
    btn.classList.remove("loading");
    overlay.classList.add("show");

    setTimeout(() => {
      window.location.href = "login.php";
    }, 1500);
  }, 1500);
});
</script>

</body>
</html>
