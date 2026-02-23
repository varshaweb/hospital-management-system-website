<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Mamta Hospital — Testimonials</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom Styles -->
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background: #f7f9fa;
    }

    .testimonials-section {
      padding: 60px 0;
    }

    .testimonials-section h2 {
      text-align: center;
      font-weight: 700;
       color: #0d6efd;
      margin-bottom: 10px;
    }

    .testimonials-section p.subtitle {
      text-align: center;
      color: #555;
      margin-bottom: 40px;
      font-size: 1.1rem;
    }

    .testimonial-card {
      background: #fff;
      padding: 25px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
      margin-bottom: 30px;
    }

    .testimonial-img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      object-fit: cover;
    }

    .testimonial-text {
      font-size: 1rem;
      color: #333;
      margin-top: 15px;
    }

    .testimonial-author {
      font-weight: 600;
       color: #0d6efd;
      margin-top: 10px;
    }

    @media (min-width: 768px) {
      .testimonial-card {
        margin-bottom: 0;
      }
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>


<div class="container testimonials-section">
  <h2>What Our Patients Say</h2>
  <p class="subtitle">Real feedback from patients treated at Mamta Hospital</p>

  <div class="row justify-content-center">

    <!-- Testimonial 1 -->
    <div class="col-md-6 col-lg-4">
      <div class="testimonial-card text-center">
        <img src="img/img3.jpg" alt="Patient Photo" class="testimonial-img">
        <div class="testimonial-text">
          “I was amazed by the care and facility here. The doctors and nurses went above and beyond to help me recover.”
        </div>
        <div class="testimonial-author">— Ravi Kumar</div>
      </div>
    </div>

    <!-- Testimonial 2 -->
    <div class="col-md-6 col-lg-4">
      <div class="testimonial-card text-center">
        <img src="img/p1.jfif" alt="Patient Photo" class="testimonial-img">
        <div class="testimonial-text">
          “Professional service and great support staff. Highly recommended for all kinds of treatments.”
        </div>
        <div class="testimonial-author">— Priya Singh</div>
      </div>
    </div>

    <!-- Testimonial 3 -->
    <div class="col-md-6 col-lg-4">
      <div class="testimonial-card text-center">
        <img src="img/p2.jfif" alt="Patient Photo" class="testimonial-img">
        <div class="testimonial-text">
          “My experience was excellent! Friendly people and clean environment made my stay comfortable.”
        </div>
        <div class="testimonial-author">— Anjali Devi</div>
      </div>
    </div>
	
	

  </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'footer.php'; ?>

</body>
</html>
