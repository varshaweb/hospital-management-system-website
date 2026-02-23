<style>
/* ===== FOOTER ===== */
.footer {
  background: #0b1c2d;
  color: #cfd8e3;
  padding: 70px 0 0;
}

.footer-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 40px;
}

/* FOOTER COL */
.footer-col h4 {
  color: #fff;
  font-size: 18px;
  margin-bottom: 20px;
}

.footer-col p {
  font-size: 14px;
  line-height: 1.7;
  margin-top: 14px;
}

/* LOGO */
.footer-logo {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 20px;
  font-weight: 700;
  color: #fff;
}

/* LINKS */
.footer-col ul {
  list-style: none;
}

.footer-col ul li {
  margin-bottom: 12px;
}

.footer-col ul li a {
  text-decoration: none;
  color: #cfd8e3;
  font-size: 14px;
  transition: 0.3s;
}

.footer-col ul li a:hover {
  color: #0d6efd;
  padding-left: 4px;
}

/* CONTACT LIST */
.contact-list li {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 14px;
}

/* SOCIAL */
.footer-social {
  display: flex;
  gap: 12px;
  margin-top: 18px;
}

.footer-social a {
  width: 36px;
  height: 36px;
  background: rgba(255,255,255,0.08);
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  color: #fff;
  transition: 0.3s;
  text-decoration: none;
}

.footer-social a:hover {
  background: #0d6efd;
  transform: translateY(-3px);
}

/* BOTTOM */
.footer-bottom {
  margin-top: 50px;
  padding: 18px 0;
  background: #081523;
  text-align: center;
  font-size: 14px;
  color: #9fb0c3;
}

.footer-credit {
  color: #0d6efd;
  text-decoration: none;
  font-weight: 500;
  transition: 0.3s ease;
}

.footer-credit:hover {
  color: #20c997;
  text-decoration: underline;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 991px) {
  .footer-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 575px) {
  .footer-grid {
    grid-template-columns: 1fr;
  }
}

/* ===== FLOATING ICON BUTTONS ===== */
.floating-icons {
  position: fixed;
  right: 12px;
   max-width: 100vw;
  bottom: 18px;
  display: flex;
  flex-direction: column;
  gap: 14px;
  z-index: 9999;
}

.float-icon {
  width: 52px;
  height: 52px;
  border-radius: 50%;
  border: none;
  display: flex;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  color: #fff;
  font-size: 20px;
  cursor: pointer;
  box-shadow: 0 10px 25px rgba(0,0,0,0.25);
  transition: all 0.3s ease;
}

.float-icon i {
  pointer-events: none;    /* icon clean click */
}

/* COLORS */
.float-icon.call {
  background: #0d6efd;
}

.float-icon.whatsapp {
  background: #25d366;
}

.float-icon.appointment {
  background: #20c997;
}

.float-icon.top {
  background: #343a40;
}

/* EMERGENCY SOS */
.float-icon.sos {
  background: #dc3545;
  animation: pulseSOS 1.6s infinite;
}

/* HOVER */
.float-icon:hover {
  transform: translateY(-4px) scale(1.05);
}

.float-icon.top {
  opacity: 0;
  visibility: hidden;
  transform: translateY(10px);
  transition: all 0.3s ease;
}

/* show class */
.float-icon.top.show {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}


/* SOS PULSE */
@keyframes pulseSOS {
  0% {
    box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
  }
  70% {
    box-shadow: 0 0 0 18px rgba(220, 53, 69, 0);
  }
  100% {
    box-shadow: 0 0 0 0 rgba(220, 53, 69, 0);
  }
}

/* MOBILE SAFE SIZE */
@media (max-width: 575px) {
  .float-icon {
    width: 48px;
    height: 48px;
    font-size: 18px;
  }
}
@media (max-width: 600px) {
  .floating-buttons {
    right: 12px;
    bottom: 80px;
  }
}


</style>

<!-- ===== FOOTER ===== -->
<footer class="footer">
  <div class="container footer-grid">

    <!-- ABOUT -->
    <div class="footer-col">
      <div class="footer-logo">
        <svg width="36" height="36" viewBox="0 0 64 64">
          <rect x="6" y="6" width="52" height="52" rx="12" fill="#0d6efd"/>
          <rect x="28" y="16" width="8" height="32" fill="#ffffff"/>
          <rect x="16" y="28" width="32" height="8" fill="#ffffff"/>
        </svg>
        <span>Care Hospital</span>
      </div>
      <p>
        Care Hospital is committed to providing compassionate, high-quality
        healthcare with modern facilities and experienced doctors.
      </p>

      <div class="footer-social">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-youtube"></i></a>
      </div>
    </div>

    <!-- QUICK LINKS -->
    <div class="footer-col">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">About Hospital</a></li>
        <li><a href="Appointment.php">Appointment</a></li>
        <li><a href="Gallery.php">Gallery</a></li>
        <li><a href="#">Contact Us</a></li>
      </ul>
    </div>

    <!-- DEPARTMENTS -->
    <div class="footer-col">
      <h4>Departments</h4>
      <ul>
        <li><a href="#">General Medicine</a></li>
        <li><a href="#">Gynecology</a></li>
        <li><a href="#">Pediatrics</a></li>
        <li><a href="#">Orthopedics</a></li>
        <li><a href="#">Emergency Care</a></li>
      </ul>
    </div>

    <!-- CONTACT -->
    <div class="footer-col">
      <h4>Contact Us</h4>
      <ul class="contact-list">
        <li><i class="fa-solid fa-location-dot"></i> Noida, India</li>
        <li><i class="fa-solid fa-phone"></i> +91 9010203659</li>
        <li><i class="fa-solid fa-envelope"></i> carehospital@gmail.com</li>
        <li><i class="fa-solid fa-clock"></i> 24×7 Emergency Service</li>
      </ul>
    </div>

  </div>


</footer>


<!-- ===== FLOATING ICON BUTTONS ===== -->
<div class="floating-icons">

  <!-- EMERGENCY SOS -->
  <a href="tel:+919876543210" class="float-icon sos" title="Emergency">
    <i class="fa-solid fa-truck-medical"></i>
  </a>

  <!-- CALL -->
  <a href="tel:+918010203637, +918860015516" class="float-icon call" title="Call">
    <i class="fa-solid fa-phone"></i>
  </a>

  <!-- WHATSAPP -->
  <a href="https://wa.me/+918860015516" target="_blank" class="float-icon whatsapp" title="WhatsApp">
    <i class="fab fa-whatsapp"></i>
  </a>

  <!-- APPOINTMENT -->
  <a href="Appointment.php" class="float-icon appointment" title="Appointment">
    <i class="fa-solid fa-calendar-check"></i>
  </a>

  <!-- BACK TO TOP -->
  <button class="float-icon top" onclick="scrollToTop()" title="Back to top">
    <i class="fa-solid fa-arrow-up"></i>
  </button>

</div>





<script>
const backToTopBtn = document.querySelector('.float-icon.top');

window.addEventListener('scroll', () => {
  if (window.scrollY > 300) {
    backToTopBtn.classList.add('show');
  } else {
    backToTopBtn.classList.remove('show');
  }
});

function scrollToTop() {
  window.scrollTo({
    top: 0,
    behavior: 'smooth'
  });
}
</script>


