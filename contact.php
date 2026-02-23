<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Care Hospital | Contact Us</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link rel="stylesheet" href="contact.css">
</head>
<body>

<?php include 'header.php'; ?>

<!-- HERO -->
<section class="contact-hero">
  <h1>Contact Us</h1>
  <p>We’re here to help you 24×7 with care & compassion</p>
</section>

<!-- INFO CARDS -->
<section class="contact-info">
  <div class="info-card">
    <i class="fa-solid fa-location-dot"></i>
    <h4>Our Location</h4>
    <p>Care Hospital, Noida </p>
  </div>

  <div class="info-card">
    <i class="fa-solid fa-phone"></i>
    <h4>Call Us</h4>
    <p>+91 88765 43260</p>
  </div>

  <div class="info-card">
    <i class="fa-solid fa-envelope"></i>
    <h4>Email</h4>
    <p>support@carehospital.com</p>
  </div>

  <div class="info-card emergency">
    <i class="fa-solid fa-truck-medical"></i>
    <h4>Emergency</h4>
    <p>24×7 Emergency Support</p>
  </div>
</section>

<!-- FORM + MAP -->
<section class="contact-main">

  <!-- FORM -->
  <div class="contact-form">
    <h3>Send Us a Message</h3>
    <p>Your concern matters to us</p>

    <form id="contactForm">
      <div class="form-group">
        <input type="text" required placeholder=" ">
        <label>Full Name</label>
      </div>

      <div class="form-group">
        <input type="email" required placeholder=" ">
        <label>Email Address</label>
      </div>

      <div class="form-group">
        <input type="tel" required placeholder=" ">
        <label>Phone Number</label>
      </div>

      <div class="form-group">
        <select required>
          <option value="">Select Subject</option>
          <option>Appointment</option>
          <option>Emergency</option>
          <option>Complaint</option>
          <option>General Inquiry</option>
        </select>
        <label>Subject</label>
      </div>

      <div class="form-group">
        <textarea rows="4" required placeholder=" "></textarea>
        <label>Your Message</label>
      </div>

      <button type="submit" class="contact-btn">
        Send Message
      </button>

      <span class="success-msg" id="successMsg">
        Message sent successfully ✔
      </span>
    </form>
  </div>

  <!-- MAP -->
  <div class="contact-map">
    <iframe 
      src="https://www.google.com/maps?q=delhi&output=embed"
      loading="lazy">
    </iframe>
  </div>

</section>

<?php include 'footer.php'; ?>

<script>
document.getElementById("contactForm").addEventListener("submit", function(e){
  e.preventDefault();
  document.getElementById("successMsg").classList.add("show");
  this.reset();
});
</script>

</body>
</html>
