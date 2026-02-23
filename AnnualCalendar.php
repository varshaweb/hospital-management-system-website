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
  padding: 50px 50px;
   background: #ffffff;

}

.appointment-box {
  background: #ffffff;
  border-radius: 22px;
  grid-template-columns: 1.2fr 1fr;
  gap: 40px;
  margin-top:10px;
  border:2px solid  blue;
  align-items: center;
  box-shadow: 0 25px 60px rgba(0,0,0,0.2);
}


.p1{
	
	font-size:25px;
	font-weight:bold;
}

p{margin-left:20px;}

/* RESPONSIVE */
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
  
 <center> <h1><b>Annual Calendar</b></h1></center>
  
    <div class="appointment-box">
      <p class="p1">Holiday</p>
	  <p>
	  <strong>25-12-2024   - </strong>  Thank you for the outstanding care that you give your patients. All hospital staff are heroes! I pray that you all stay well and have a Merry Christmas.
      </p>
	  <p>
	  <strong>14-03-2025    - </strong>   This is a general notice that informs you all that our school will be closed for the occasion of Holi from March 13th to March 15th.
      </p>
	  <p>
	  <strong>20-10-2025   - </strong>   "Happy Diwali to our incredible healthcare team! As we celebrate the festival of lights, we acknowledge the warmth and kindness you bring to every day. May this Diwali fill your lives with happiness and bring you closer to your dreams."
      </p>
    </div>
	
	<div class="appointment-box">
       <p class="p1">Activity</p>
	   <p>
	  <strong>10-01-2025    - </strong>  Thank you for the outstanding care that you give your patients. All hospital staff are heroes! I pray that you all stay well and have a Merry Christmas.
      </p>
	  <p>
	  <strong>18-03-2025   - </strong>   This is a general notice that informs you all that our school will be closed for the occasion of Holi from March 13th to March 15th.
      </p>
	  <p>
	  <strong>15-08-2025   - </strong>  Thank you for the outstanding care that you give your patients. All hospital staff are heroes! I pray that you all stay well and have a Merry Christmas.
      </p>
	  <p>
	  <strong>25-12-2024   - </strong>  Thank you for the outstanding care that you give your patients. All hospital staff are heroes! I pray that you all stay well and have a Merry Christmas.
      </p>
	  <p>
	  <strong>25-12-2024   - </strong>  Thank you for the outstanding care that you give your patients. All hospital staff are heroes! I pray that you all stay well and have a Merry Christmas.
      </p>
	  <p>
	  <strong>25-12-2024   - </strong>  Thank you for the outstanding care that you give your patients. All hospital staff are heroes! I pray that you all stay well and have a Merry Christmas.
      </p>
    </div>
	
	<div class="appointment-box">
       <p class="p1">Vacation</p>
	   <p>
	  <strong>10-11-2025 To 15-11-2025    - </strong>   Hospitals celebrate Children's Day with a variety of events that include entertainment, creative activities, and gifts to make the day special for young patients. Celebrations often feature performances like magic and puppet shows, creative outlets like coloring and painting, games, and food.
      </p>
    </div>
	

  </div>
</section>






       


<?php include 'footer.php'; ?>

</body>
</html>
