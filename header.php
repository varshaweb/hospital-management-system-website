<style>

/* ===== TOP BAR ===== */
.top-bar {
  background: linear-gradient(90deg, #0d6efd, #20c997);
  color: #fff;
  font-size: 14px;
}

.top-flex {
  display: flex;
  justify-content: space-between;
  align-items: center;
  height: 42px;
}

.top-left span {
  margin-right: 18px;
}

.top-right a {
  color: #fff;
  margin-right: 12px;
}

.complain-btn {
  background: #ff4d4f;
  color: #fff;
  text-decoration: none;
  padding: 6px 18px;
  border-radius: 20px;
  font-size: 13px;
  font-weight: 500;
  display: inline-flex;
  align-items: center;
  transition: all 0.3s ease;
}

.complain-btn:hover {
  background: #e63b3d;
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(255, 77, 79, 0.35);
}

@media (max-width: 768px) {
  .top-flex {
    flex-direction: column;
    gap: 6px;
    height: auto;
    padding: 6px 0;
    text-align: center;
  }

  .top-left span {
    display: block;
    margin: 2px 0;
  }
}


/* ===== NAVBAR ===== */
.navbar {
  background: #fff;
  box-shadow: 0 8px 25px rgba(0,0,0,0.08);
  position: sticky;
  top: 0;
  z-index: 999;
}

.nav-wrapper {
  display: flex;
  align-items: center;
  justify-content: space-between;
  height: 84px;
}

.logo {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 22px;
  font-weight: 700;
  color: #0d6efd;
}

.nav-links {
  display: flex;
  align-items: center;
  gap: 10px;
}

.nav-links a {
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 44px;
  padding: 8px 14px;
  line-height: 1.2;
  white-space: nowrap;  /* KEY FIX */
}


.nav-links a {
  text-decoration: none;
  color: #333;
  margin: 0 14px;
  font-weight: 500;
  padding: 6px 10px;
  border-radius: 6px;
  transition: 0.3s ease;
}

.nav-links a:hover,
.nav-links a.active {
  color: #0d6efd;
  background: rgba(13, 110, 253, 0.08);
}


/* LOGIN BUTTON */
.login-btn {
  background: #0d6efd;
  color: #fff !important;
  padding: 10px 22px;
  border-radius: 25px;
}

/* ===== DROPDOWN ===== */
.dropdown {
  position: relative;
}

.dropdown-toggle {
  display: flex;
  align-items: center;
  gap: 6px;
}

.dropdown-menu {
  position: absolute;
  top: 42px;
  left: 0;
  width: 250px;
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.15);
  padding: 12px 0;
  opacity: 0;
  visibility: hidden;
  transform: translateY(12px);
  transition: 0.3s;
}

.dropdown-menu a {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 22px;
  color: #333;
}

.dropdown-menu a i {
  color: #0d6efd;
}

.dropdown:hover .dropdown-menu {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}

/* ===== MOBILE ===== */
.menu-icon {
  display: none;
  font-size: 22px;
}

@media (max-width: 991px) {
  .menu-icon {
    display: block;
  }

  .nav-links {
    position: absolute;
    top: 78px;
    left: 0;
    width: 100%;
    background: #fff;
    flex-direction: column;
    display: none;
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
  }

  .nav-links.show {
    display: flex;
  }

  .nav-links a {
    padding: 14px 0;
  }

  .dropdown-menu {
    position: static;
    box-shadow: none;
    width: 100%;
    display: none;
    opacity: 1;
    visibility: visible;
    transform: none;
  }

  .dropdown.active .dropdown-menu {
    display: block;
  }
}

</style>


<!-- ===== TOP BAR ===== -->
<div class="top-bar">
  <div class="container top-flex">
    <div class="top-left">
      <span><i class="fa-solid fa-envelope"></i>carehospital@gmail.com</span>
      <span><i class="fa-solid fa-phone"></i> +91 9010203695</span>
    </div>

    <div class="top-right">
      <a href="#"><i class="fab fa-facebook-f"></i></a>
      <a href="#"><i class="fab fa-instagram"></i></a>
      <a href="#"><i class="fab fa-youtube"></i></a>
      <a href="javascript:void(0)" class="complain-btn" onclick="toggleComplaint()">
  Complain
</a>

    </div>
  </div>
</div>

<!-- ===== NAVBAR ===== -->
<header class="navbar">
  <div class="container nav-wrapper">

    <!-- LOGO -->
    <div class="logo">
      <!-- SVG LOGO -->
      <svg width="40" height="40" viewBox="0 0 64 64">
        <rect x="6" y="6" width="52" height="52" rx="12" fill="#0d6efd"/>
        <rect x="28" y="16" width="8" height="32" fill="#ffffff"/>
        <rect x="16" y="28" width="32" height="8" fill="#ffffff"/>
      </svg>
      <span>Care Hospital</span>
    </div>

    <!-- NAV LINKS -->
    <nav class="nav-links" id="navLinks">
      <a href="index.php" class="active">Home</a>
      <a href="AnnualCalendar.php">Annual Calendar</a>
      <a href="Appointment.php">Appointment</a>
      <a href="Events.php">Events</a>

      <!-- ABOUT DROPDOWN -->
      <div class="nav-item dropdown">
        <a href="#" class="dropdown-toggle">About Us <i class="fa-solid fa-chevron-down"></i></a>
        <div class="dropdown-menu">
          <a href="AboutHospital.php"><i class="fa-solid fa-hospital"></i> About Hospital</a>
          <a href="Vision&Mission.php"><i class="fa-solid fa-bullseye"></i> Vision & Mission</a>
          <a href="MeetOurDoctors.php"><i class="fa-solid fa-user-doctor"></i> Meet Our Doctors</a>
          <a href="FAQs.php"><i class="fa-solid fa-circle-question"></i> FAQs</a>
          <a href="Departments.php"><i class="fa-solid fa-building"></i> Departments</a>
          <a href="Testimonials.php"><i class="fa-solid fa-star"></i> Testimonials</a>
        </div>
      </div>

      <a href="Gallery.php">Gallery</a>
      <a href="contact.php">Contact Us</a>
    </nav>

    <!-- MOBILE ICON -->
    <div class="menu-icon" onclick="toggleMenu()">
      <i class="fa-solid fa-bars"></i>
    </div>

  </div>
</header>

<script>
function toggleMenu() {
  document.getElementById("navLinks").classList.toggle("show");
}

document.querySelectorAll('.dropdown-toggle').forEach(item => {
  item.addEventListener('click', function (e) {
    if (window.innerWidth < 991) {
      e.preventDefault();
      this.parentElement.classList.toggle('active');
    }
  });
});
</script>