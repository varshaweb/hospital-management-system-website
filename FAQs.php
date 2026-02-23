<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Care Hospital FAQ</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Custom FAQ Styles -->
    <style>
        body {
            background: #ffffff;
            font-family: Arial, sans-serif;
        }
        .faq-header {
            text-align: center;
            padding: 50px 0 20px;
        }
        .faq-header h2 {
            font-size: 2.8rem;
            font-weight: 700;
           color: #0d6efd;
        }
        .faq-header p {
          color: black;
            font-size: 1.2rem;
        }
        .accordion-button {
            font-size: 1.1rem;
             color: black;

        }
        .accordion-button:not(.collapsed) {
           color: #0d6efd;
            background: #ffffff;
        }
        .accordion-body {
            font-size: 1rem;
              color: black;

        }
        .faq-section {
            max-width: 900px;
            margin: 20px auto;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>



<div class="container">
    <div class="faq-header">
        <h2>Frequently Asked Questions</h2>
        <p>Here are some common questions about Mamta Hospital and our services</p>
    </div>

    <div class="faq-section">
        <div class="accordion" id="faqAccordion">

            <!-- FAQ Item 1 -->
            <div class="accordion-item mb-3">
                <h2 class="accordion-header" id="faqHeading1">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faqCollapse1" aria-expanded="false" aria-controls="faqCollapse1">
                        Do I need an appointment before visiting Mamta Hospital?
                    </button>
                </h2>
                <div id="faqCollapse1" class="accordion-collapse collapse" aria-labelledby="faqHeading1"
                    data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
For routine consultations and non-emergency services, we strongly recommend booking an appointment in advance to avoid waiting times. However, walk-in patients are welcome in emergencies and for urgent care.                </div>
            </div>
			</div>
			

            <!-- FAQ Item 2 -->
            <div class="accordion-item mb-3">
                <h2 class="accordion-header" id="faqHeading2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faqCollapse2" aria-expanded="false" aria-controls="faqCollapse2">
                        What are the visiting hours at Mamta Hospital?
                    </button>
                </h2>
                <div id="faqCollapse2" class="accordion-collapse collapse" aria-labelledby="faqHeading2"
                    data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
Visiting hours may vary by department, but typically family and friends can visit patients between 10:00 AM and 8:00 PM. Emergency and critical care departments operate 24/7.                </div>
            </div>
</div>
            <!-- FAQ Item 3 -->
            <div class="accordion-item mb-3">
                <h2 class="accordion-header" id="faqHeading3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faqCollapse3" aria-expanded="false" aria-controls="faqCollapse3">
                        Is Mamta Hospital open on weekends and public holidays?
                    </button>
                </h2>
                <div id="faqCollapse3" class="accordion-collapse collapse" aria-labelledby="faqHeading3"
                    data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
our Emergency Department is open 24 hours a day, 7 days a week, including public holidays. Specialist outpatient services may be available on weekends with prior appointment.
                    </div>
                </div>
            </div>
			
			            <!-- FAQ Item 4 -->
            <div class="accordion-item mb-3">
                <h2 class="accordion-header" id="faqHeading3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faqCollapse3" aria-expanded="false" aria-controls="faqCollapse3">
                              What should I bring with me to the hospital?     
				 </button>
                </h2>
                <div id="faqCollapse3" class="accordion-collapse collapse" aria-labelledby="faqHeading3"
                    data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
Please bring a valid ID, any prior medical reports, insurance documents, and a list of current medications. For new patient registrations, basic personal and contact details are required.
                    </div>
                </div>
            </div>
			
			            <!-- FAQ Item 5 -->
            <div class="accordion-item mb-3">
                <h2 class="accordion-header" id="faqHeading3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faqCollapse3" aria-expanded="false" aria-controls="faqCollapse3">
                              What should I bring with me to the hospital?       

                    </button>
                </h2>
                <div id="faqCollapse3" class="accordion-collapse collapse" aria-labelledby="faqHeading3"
                    data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
Please bring a valid ID, any prior medical reports, insurance documents, and a list of current medications. For new patient registrations, basic personal and contact details are required.
                    </div>
                </div>
            </div>

            <!-- Add more FAQ items here -->
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'footer.php'; ?>

</body>
</html>
