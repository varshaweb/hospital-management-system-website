<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Care Hospital</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link rel="stylesheet" href="index.css">
</head>
<body>

<?php include 'header.php'; ?>


<!-- COMPLAINT MODAL -->
<div class="complaint-modal" id="complaintModal">
  <div class="complaint-box">
    <button class="close-complaint" onclick="toggleComplaint()">×</button>

    <h3>Patient Grievance</h3>
    <p>Your concern matters to us. Please share the details.</p>

    <form class="complaint-form" onsubmit="handleComplaint(event)">
      <div class="form-group">
        <input type="text" placeholder="Patient Name" required>
      </div>

      <div class="form-group">
        <input type="tel" placeholder="Contact Number" required>
      </div>

      <div class="form-group">
        <select required>
          <option value="">Complaint Type</option>
          <option>Doctor Related</option>
          <option>Staff Behaviour</option>
          <option>Billing Issue</option>
          <option>Facilities</option>
          <option>Other</option>
        </select>
      </div>

      <div class="form-group">
        <textarea rows="4" placeholder="Describe your issue"></textarea>
      </div>

      <div class="form-group">
        <input type="file">
      </div>

      <button type="submit" class="complaint-submit">
        Submit Complaint
      </button>

      <small>We usually respond within 24 hours.</small>
    </form>
  </div>
</div>

<div class="complaint-success" id="complaintSuccess">
  <div class="success-icon">
    <i class="fa-solid fa-check"></i>
  </div>
  <h3>Complaint Submitted</h3>
  <p>Thank you for sharing your concern.<br>
     Our team will contact you within <strong>24 hours</strong>.
  </p>
  <button onclick="closeSuccess()">Okay</button>
</div>


<script>
function toggleComplaint() {
  document.getElementById('complaintModal')
    .classList.toggle('active');
}
</script>
<script>
function handleComplaint(e) {
  e.preventDefault(); // stop reload

  document.querySelector('.complaint-form').style.display = 'none';
  document.getElementById('complaintSuccess').classList.add('active');

  // Optional auto close after 4 sec
  setTimeout(() => {
    closeSuccess();
  }, 4000);
}

function closeSuccess() {
  document.getElementById('complaintModal').classList.remove('active');

  // reset form for next time
  document.querySelector('.complaint-form').reset();
  document.querySelector('.complaint-form').style.display = 'block';
  document.getElementById('complaintSuccess').classList.remove('active');
}
</script>



<!-- hero section -->

<section class="hero">
  <div class="container hero-grid">
    <div class="hero-content">
      <h1>Compassionate Care<br><span>Advanced Treatment</span></h1>
      <p>
        Care Hospital delivers world-class healthcare with experienced doctors,
        modern technology and patient-first care.
      </p>

      <div class="hero-buttons">
        <a href="#" class="btn-primary">Book Appointment</a>
        <a href="tel:+919876543210" class="btn-outline">Emergency Call</a>
      </div>
    </div>

    <div class="hero-image">
      <img src="https://plus.unsplash.com/premium_photo-1681843129112-f7d11a2f17e3?q=80&w=870&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Doctor">
    </div>
  </div>
</section>

<!-- EMERGENCY STRIP -->

<section class="emergency-strip">
  <div class="container">
    <div class="emergency-box">
      <i class="fa-solid fa-truck-medical"></i>
      <p><strong>24×7 Emergency & Ambulance Service</strong></p>
      <a href="tel:+919876543210">Call Now</a>
    </div>
  </div>
</section>
 
<!-- latest news -->

<section class="latest-news">
  <div class="container">
    <div class="news-wrapper">
      <span class="news-title">Latest News</span>
      <div class="news-marquee">
        <div class="news-track">
          <span>🗓 20 Jan 2026 – Free Health Checkup Camp This Sunday</span>
          <span>🗓 15 Jan 2026 – New Pediatric Specialist Joined Mamta Hospital</span>
          <span>🗓 10 Jan 2026 – 24×7 Emergency Services Upgraded</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- departments -->

<section class="departments">
  <div class="container">
    <h2 class="section-title">Our Departments</h2>

    <div class="dept-grid">
      <div class="dept-card">General Medicine</div>
      <div class="dept-card">Gynecology</div>
      <div class="dept-card">Pediatrics</div>
      <div class="dept-card">Orthopedics</div>
      <div class="dept-card">Emergency Care</div>
      <div class="dept-card">Diagnostics</div>
    </div>
  </div>
</section>

<!-- features -->

<section class="features">
  <div class="container">
    <h2 class="section-title light">Why Choose Us</h2>

    <div class="features-grid">
      <div class="feature">
        <i class="fa-solid fa-microscope"></i>
        <h4>Modern Equipment</h4>
        <p>Advanced diagnostic and treatment facilities</p>
      </div>

      <div class="feature">
        <i class="fa-solid fa-user-doctor"></i>
        <h4>Experienced Doctors</h4>
        <p>Highly qualified medical professionals</p>
      </div>

      <div class="feature">
        <i class="fa-solid fa-heart-pulse"></i>
        <h4>Patient-First Care</h4>
        <p>Compassionate and personalized treatment</p>
      </div>

      <div class="feature">
        <i class="fa-solid fa-headset"></i>
        <h4>24×7 Support</h4>
        <p>Emergency and assistance always available</p>
      </div>
    </div>
  </div>
</section>


<!-- doctors -->

<section class="doctors">
  <div class="container">
    <h2 class="section-title">Meet Our Doctors</h2>
    <p class="section-subtitle">
      Our team of experienced and compassionate medical professionals
    </p>

    <div class="doctor-grid">

      <div class="doctor-card">
        <div class="doctor-img">
          <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2" alt="Doctor">
        </div>
        <h4>Dr. Anjali Sharma</h4>
        <span>Gynecologist</span>
        <p>15+ Years Experience</p>
      </div>

      <div class="doctor-card">
        <div class="doctor-img">
          <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d" alt="Doctor">
        </div>
        <h4>Dr. Rajiv Mehta</h4>
        <span>Orthopedic Surgeon</span>
        <p>18+ Years Experience</p>
      </div>

      <div class="doctor-card">
        <div class="doctor-img">
          <img src="https://images.unsplash.com/photo-1607746882042-944635dfe10e" alt="Doctor">
        </div>
        <h4>Dr. Neha Verma</h4>
        <span>Pediatrician</span>
        <p>12+ Years Experience</p>
      </div>

      <div class="doctor-card">
        <div class="doctor-img">
          <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d" alt="Doctor">
        </div>
        <h4>Dr. Amit Kapoor</h4>
        <span>General Physician</span>
        <p>20+ Years Experience</p>
      </div>

    </div>

    <div class="doctor-cta">
      <a href="#" class="btn-primary">View All Doctors</a>
    </div>
  </div>
</section>


<!-- appointment -->
 <section class="appointment-cta">
  <div class="container">

    <div class="appointment-box">
      
      <div class="appointment-text">
        <h2>Book Your Appointment Today</h2>
        <p>
          Get expert medical consultation from our experienced doctors.
          Your health is our priority.
        </p>
      </div>

      <form class="appointment-form">
        <input type="text" placeholder="Full Name" required>
        <input type="tel" placeholder="Phone Number" required>

        <select required>
          <option value="">Select Department</option>
          <option>Gynecology</option>
          <option>Orthopedics</option>
          <option>Pediatrics</option>
          <option>General Medicine</option>
        </select>

        <button type="submit" class="btn-primary">
          Book Appointment
        </button>
      </form>

    </div>

  </div>
</section>

<!-- testimonial -->

<section class="testimonials">
  <div class="container">

    <h2 class="section-title">What Our Patients Say</h2>
    <p class="section-subtitle">
      Real experiences from patients who trusted Mamta Hospital
    </p>

    <div class="testimonial-slider">

      <div class="testimonial-track">

        <div class="testimonial-card">
          <p>
            “Mamta Hospital provided excellent care and support.
            The doctors were very kind and professional.”
          </p>
          <h4>Ritika Sharma</h4>
          <span>Gynecology Patient</span>
        </div>

        <div class="testimonial-card">
          <p>
            “Clean environment, experienced doctors and quick emergency response.
            Highly recommended hospital.”
          </p>
          <h4>Vikram Singh</h4>
          <span>Orthopedic Patient</span>
        </div>

        <div class="testimonial-card">
          <p>
            “My child received the best treatment here.
            Doctors explained everything patiently.”
          </p>
          <h4>Neha Verma</h4>
          <span>Pediatric Care</span>
        </div>

        <div class="testimonial-card">
          <p>
            “Very well-managed hospital with modern facilities.
            Staff behaviour was excellent.”
          </p>
          <h4>Amit Kapoor</h4>
          <span>General Medicine</span>
        </div>

      </div>

    </div>

  </div>
</section>


<?php include 'footer.php'; ?>

</body>
</html>
