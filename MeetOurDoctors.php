<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Care Hospital — Meet Our Doctors</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome (for icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom Styles -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
        }
        .doctors-section {
            padding: 60px 0;
        }
        .doctors-section h2 {
            text-align: center;
            font-weight: 700;
             color: #0d6efd;
            margin-bottom: 8px;
        }
        .doctors-section p.subtitle {
            text-align: center;
            color: #555;
            margin-bottom: 30px;
            font-size: 1.1rem;
        }
        .doctor-card {
            background: #fff;
            border-radius: 10px;
            border: none;
            box-shadow: 0px 4px 12px  #0d6efd;;
            text-align: center;
            padding: 20px;
            transition: 0.3s ease;
        }
        .doctor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 6px 15px rgba(0,0,0,0.1);
        }
        .doctor-img {
            width: 130px;
            height: 130px;
            object-fit: cover;
            border-radius: 50%;
            
            border: 4px solid  #0d6efd;
            margin-bottom: 15px;
        }
        .doctor-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: black;
        }
        .doctor-title {
            font-size: 1rem;
            color: #777;
            margin-bottom: 8px;
        }
        .doctor-desc {
            font-size: 0.95rem;
            color: #555;
            margin-bottom: 12px;
        }
        .btn-contact {
            font-size: 0.95rem;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>




<div class="container doctors-section">
    <h2>Meet Our Doctors</h2>
    <p class="subtitle">Experienced professionals committed to your health</p>

    <div class="row g-4 justify-content-center">

        <!-- Doctor 1 -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="doctor-card">
                <img src="img/d3.jfif" alt="Dr. A. Kumar" class="doctor-img">
                <div class="doctor-name">Dr. Anil Kumar</div>
                <div class="doctor-title">Cardiologist</div>
                <div class="doctor-desc">Expert in heart diseases, advanced cardiac care & diagnostics.</div>
                <a href="#" class="btn btn-sm btn-primary btn-contact"><i class="fas fa-phone"></i> Contact</a>
            </div>
        </div>

        <!-- Doctor 2 -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="doctor-card">
                <img src="img/d2.jfif" alt="Dr. P. Singh" class="doctor-img">
                <div class="doctor-name">Dr. Priya Singh</div>
                <div class="doctor-title">Neurologist</div>
                <div class="doctor-desc">Specialized in brain & nervous system disorders.</div>
                <a href="#" class="btn btn-sm btn-primary btn-contact"><i class="fas fa-phone"></i> Contact</a>
            </div>
        </div>

        <!-- Doctor 3 -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="doctor-card">
                <img src="img/d7.jfif" alt="Dr. R. Sharma" class="doctor-img">
                <div class="doctor-name">Dr. Ritu Sharma</div>
                <div class="doctor-title">Orthopedic Surgeon</div>
                <div class="doctor-desc">Experienced in bone & joint care and surgery.</div>
                <a href="#" class="btn btn-sm btn-primary btn-contact"><i class="fas fa-phone"></i> Contact</a>
            </div>
        </div>

        <!-- Doctor 4 -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="doctor-card">
                <img src="img/d6.jfif" alt="Dr. S. Gupta" class="doctor-img">
                <div class="doctor-name">Dr. Sunita Gupta</div>
                <div class="doctor-title">Pediatrician</div>
                <div class="doctor-desc">Care for infants, kids & adolescents with compassion.</div>
                <a href="#" class="btn btn-sm btn-primary btn-contact"><i class="fas fa-phone"></i> Contact</a>
            </div>
        </div>

        <!-- Add more doctors here -->

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<?php include 'footer.php'; ?>


</body>
</html>
