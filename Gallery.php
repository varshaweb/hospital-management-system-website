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


<style>
*{box-sizing: border-box;}
body{margin:0px; padding:0px;}
.appointment-cta {
  padding: 0px 80px;
  background: linear-gradient(135deg, #0d6efd, #20c997);
}

.gallery1{
	display: flex;
    padding: 20px; 0px;
}
.card{
	background: #ffffff;
  border-radius: 5px;
  margin-left:20px;
  text-align: center;
  height: 100%;
  transition: all 0.4s ease;
  box-shadow: 0 10px 30px rgba(0,0,0,0.06);	
}
.card:hover{
	transform: translateY(-10px);
  box-shadow: 0 20px 45px rgba(0,0,0,0.12);
}
.card .card-img-top{
	padding-top:20px;
	height: 200px;
	width:250px;
	 
}




@media (max-width: 900px) {
  .gallery1{
     display:flex;
	 flex-direction: column;
  }
  
}
</style>
</head>
<body>

<?php include 'header.php'; ?>


<!-- appointment -->
 <section class="appointment-cta">
  <div class="container">

    
	<div class="gallery1">
	 <div class="card" style="width: 18rem;">
  <img src="img/h7.jfif" class="card-img-top" alt="...">
  <div class="card-body">
    <p class="card-text">Hospital Reception</p>
  </div>
</div>
<div class="card" style="width: 18rem;">
  <img src="img/h6.jfif" class="card-img-top" alt="...">
  <div class="card-body">
    <p class="card-text">OPD Consultation Room</p>
  </div>
</div>
<div class="card" style="width: 18rem;">
  <img src="img/h5.jfif" class="card-img-top" alt="...">
  <div class="card-body">
    <p class="card-text">Diagnostic Laboratory</p>
  </div>
</div>
<div class="card" style="width: 18rem;">
  <img src="img/h2.jfif" class="card-img-top" alt="...">
  <div class="card-body">
    <p class="card-text">ICU & Emergency Care</p>
  </div>
</div>

</div>	
	



<div class="gallery1">
	 <div class="card" style="width: 18rem;">
  <img src="img/h2.jfif" class="card-img-top" alt="...">
  <div class="card-body">
    <p class="card-text">ICU & Emergency Care</p>
  </div>
</div>
<div class="card" style="width: 18rem;">
  <img src="img/h4.jfif" class="card-img-top" alt="...">
  <div class="card-body">
    <p class="card-text">Our Medical Team</p>
  </div>
</div>
<div class="card" style="width: 18rem;">
  <img src="img/h3.jfif" class="card-img-top" alt="...">
  <div class="card-body">
    <p class="card-text">Diagnostic Laboratory</p>
  </div>
</div>
<div class="card" style="width: 18rem;">
  <img src="img/h6.jfif" class="card-img-top" alt="...">
  <div class="card-body">
    <p class="card-text">OPD Consultation Room</p>
  </div>
</div>

</div>	
  

  </div>
</section>






       


<?php include 'footer.php'; ?>

</body>
</html>
