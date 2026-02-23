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
<style>
*{box-sizing: border-box;}
body{margin:0px; padding:0px;}

.appointment-box:hover{
	transform: translateY(-10px);
  box-shadow: 0 20px 45px rgba(0,0,0,0.12);
}

</style>
</head>
<body>

<?php include 'header.php'; ?>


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
        
        <select required>
          <option value=""> Specilist</option>
          <option>Cardiologists</option>
          <option>Dermatologists</option>
          <option>Endcrinologists</option>
		  <option>Gastroenterologists</option>
          <option>Ophthalmologists</option>
        </select>
		<select required>
          <option value="">Shift</option>
          <option>Morning</option>
          <option>Afternoon</option>
          <option>Evening</option>
        </select>
		<select required>
          <option value="">Live Consultation</option>
          <option>Yes</option>
          <option>No</option>
        </select>
        <input type="date" placeholder="Date" required>
		<input type="text" placeholder="Address" required>
        <input type="text" placeholder="Massage" required>
        

        <button type="submit" class="btn-primary">
          Book Appointment
        </button>
      </form>
	  
	 

    </div>

  </div>
</section>






       


<?php include 'footer.php'; ?>

</body>
</html>
