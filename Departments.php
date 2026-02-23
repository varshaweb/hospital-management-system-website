<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Care Hospital — Departments</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
        }

        .departments-section {
            padding: 60px 0;
        }

        .departments-section h2 {
            text-align: center;
            font-weight: 700;
             color: #0d6efd;;
            margin-bottom: 10px;
        }

        .departments-section p.subtitle {
            text-align: center;
            color: #555;
            margin-bottom: 40px;
            font-size: 1.1rem;
        }

        .dept-card {
            background: #fff;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            transition: 0.3s;
            border: none;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.05);
        }

        .dept-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.1);
        }

        .dept-icon {
            font-size: 40px;
            color: black;
            margin-bottom: 15px;
        }

        .dept-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: black;
            margin-bottom: 10px;
        }

        .dept-desc {
            font-size: 1rem;
            color: #555;
        }
		.btn{margin-top:10px;}
    </style>

    <!-- Optional: FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>

<?php include 'header.php'; ?>



<div class="container departments-section">
    <h2>Hospital Departments</h2>
    <p class="subtitle">Explore our medical and surgical expertise</p>

    <div class="row g-4 justify-content-center">

        <!-- Department 1 -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="dept-card">
                <div class="dept-icon"><i class="fas fa-heartbeat"></i></div>
                <div class="dept-title">Cardiology</div>
                <div class="dept-desc">Specialized care for heart and vascular conditions with advanced diagnostics and treatments.</div>
           <a href="Appointment.php"><button type="button" class="btn btn-primary">Book Appointmenst</button></a>
		   </div>
        </div>

        <!-- Department 2 -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="dept-card">
                <div class="dept-icon"><i class="fas fa-brain"></i></div>
                <div class="dept-title">Neurology</div>
                <div class="dept-desc">Comprehensive evaluation and management of brain, spinal cord and nervous system conditions.</div>
            <a href="Appointment.php"><button type="button" class="btn btn-primary">Book Appointmenst</button></a>
			</div>
        </div>

        <!-- Department 3 -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="dept-card">
                <div class="dept-icon"><i class="fas fa-bone"></i></div>
                <div class="dept-title">Orthopedics</div>
                <div class="dept-desc">Expert treatment for bone, joint and musculoskeletal issues.</div>
            <a href="Appointment.php"><button type="button" class="btn btn-primary">Book Appointmenst</button></a>
			</div>
        </div>

        <!-- Department 4 -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="dept-card">
                <div class="dept-icon"><i class="fas fa-child"></i></div>
                <div class="dept-title">Pediatrics</div>
                <div class="dept-desc">Dedicated healthcare for infants, children and adolescents.</div>
            <a href="Appointment.php"><button type="button" class="btn btn-primary">Book Appointmenst</button></a>
			</div>
        </div>

        <!-- Add more departments -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="dept-card">
                <div class="dept-icon"><i class="fas fa-x-ray"></i></div>
                <div class="dept-title">Radiology</div>
                <div class="dept-desc">Advanced imaging services including X-ray, CT & MRI for accurate diagnosis.</div>
               <a href="Appointment.php"><button type="button" class="btn btn-primary">Book Appointmenst</button></a>
			</div>
        </div>

        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="dept-card">
                <div class="dept-icon"><i class="fas fa-hospital-user"></i></div>
                <div class="dept-title">General Medicine</div>
                <div class="dept-desc">Routine and specialized medical services across a range of adult health conditions.</div>
                <a href="Appointment.php"><button type="button" class="btn btn-primary">Book Appointmenst</button></a>
			</div>
        </div>

    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<?php include 'footer.php'; ?>

</body>
</html>
