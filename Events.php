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

<link rel="stylesheet" href="">
<style>

*{box-sizing: border-box;}
body{margin:0px; padding:0px;}

.appointment-cta {
  padding: 50px 200px;
  
}

.appointment-box{
	display:flex;
	padding: 10px;
	width:900px;
	height:250px;
	border:2px solid #0d6efd;
	border-radius:10px;
	margin-top:20px;
}
	


.s2{
	width: 650px;
	font-size:17px;
}
.s2 h2{color:#0d6efd;}
.s2 .btn{
	font-size:20px;
	color: white;
	background:#0d6efd;
	border:none;
	padding:10px;
	border-radius:5px;
	width: 150px;
	font-weight: bold;
}
.s2 a{text-decoration:none;}
.s3{
	width:300px;
}

.s3 img{
	height: 190px; border-radius:2%; 
}



@media (max-width: 900px) {
  .appointment-box {
    grid-template-columns: 1fr;
    text-align: center;
  }

  .appointment-text p {
    margin: 0 auto;
  }
}

</style>
</head>
<body>

<?php include 'header.php'; ?>


<!-- appointment -->
 <section class="appointment-cta">
  <div class="container">

    <div class="appointment-box">
	<div class="s2">
	    <h2>National Blood Donor Month</h2>
		<p>Venue: Hospital Hall Room</p>
		<p>Date: 01/01/2026 - 01/30/2026</p>
		<p>National Blood Donor Month (NBDM) is observed every January in the U.S. </p>
		<a href="viewdetails.php"><p class="btn">View Details</p></a>
	</div>
	<div class="s3">
	   	  <img src="img2.jpg" alt="Social Media Marketing Services India Bless" class="img-fluid about-seo-img">
	</div>
    </div>
	
	<div class="appointment-box">
	
	<div class="s2">
	    <h2>National Handwashing Awareness Week</h2>
		<p>Venue: Hospital Hall Room</p>
		<p>Date: 02/05/2026 - 01/30/2026</p>
		<p>National Blood Donor Month (NBDM) is observed every January in the U.S. to honor </p>
		<a href="viewdetails.php"><p class="btn">View Details</p></a>
	</div>
	<div class="s3">
	   	  <img src="img/h2.jfif" alt="Social Media Marketing Services India Bless" class="img-fluid about-seo-img">
	</div>

    </div>
	
	<div class="appointment-box">
	
	<div class="s2">
	    <h2>World Neuroendocrine Cancer Day</h2>
		<p>Venue: Hospital Hall Room</p>
		<p>Date: 03/07/2026 - 01/30/2026</p>
		<p>National Blood Donor Month (NBDM) is observed every January in the U.S. to honor </p>
		<a href="viewdetails.php"><p class="btn">View Details</p></a>
	</div>
	<div class="s3">
	   	  <img src="img/h3.jfif" alt="Social Media Marketing Services India Bless" class="img-fluid about-seo-img">
	</div>

    </div>
	
	
	
	
	
	
	

  </div>
</section>






       


<?php include 'footer.php'; ?>

</body>
</html>
