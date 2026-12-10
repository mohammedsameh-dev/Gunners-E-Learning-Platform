<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>E-Learning</title>

  <link rel="stylesheet" href="CSS/bootstrap.min.css" />
  <link rel="stylesheet" href="CSS/index.css" />

  <link rel="icon"
    href="IMGS/Logos/e-learning-icon-button-web-computer-generated-illustration-isolated-white-background-122116026.webp"
    type="image/x-icon" />
</head>

<body>
  <!-- ==========================================
       Navbar
       ========================================== -->
<?php include './components/navbar.php'; ?>


  <!-- ==========================================
       Hero Section
       ========================================== -->
  <div class="fatherMain">
    <main class="container mt-5 pt-5">
      <div class="row align-items-center">
        <!-- Left Column -->
        <div class="col-lg-6 mb-4 mb-lg-0 d-flex flex-column gap-4">
          <div class="d-flex justify-content-start align-items-center gap-2">
            <img src="IMGS/Logos/green-check-mark-verified-tick-16229.png" class="img2" />
            <h3>Get 30% off on first enroll</h3>
          </div>

          <!-- Main Heading -->
          <h1>Advance your engineering skills with us.</h1>
          <h2>
            Build skills with our courses and mentor from world-class
            companies.
          </h2>

          <!-- Quote -->
          <div class="card bg-primary-subtle shadow-sm border-0">
            <div class="card-body text-center">
              <p class="fst-italic mb-0">
                “Learn smarter, not harder.”
              </p>
              <small class="text-muted">— Mo Sameh</small>
            </div>
          </div>



          <!-- Features List -->
          <div class="d-flex gap-4 mt-3 flex-wrap">
            <div class="d-flex align-items-center gap-2">
              <img src="IMGS/Logos/check-circle.svg" alt="check" />
              Flexible
            </div>
            <div class="d-flex align-items-center gap-2">
              <img src="IMGS/Logos/check-circle.svg" alt="check" />
              Learning Path
            </div>
            <div class="d-flex align-items-center gap-2">
              <img src="IMGS/Logos/check-circle.svg" alt="check" />
              Community
            </div>
          </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-6 text-center">
          <img src="IMGS/Logos/Student.png" class="img-fluid" alt="Illustration" />
        </div>
      </div>
    </main>
  </div>

  <!-- ==========================================
       Trusted Companies Section
       ========================================== -->
  <section class="pt-5">
    <h1 style="text-align: center; padding-bottom: 10px">
      Trusted by companies of all sizes
    </h1>
    <div class="logo-marquee">
      <div class="marquee-track">
        <img src="IMGS/Logos/google.svg" alt="Google" />
        <img src="IMGS/Logos/walmart.svg" alt="Walmart" />
        <img src="IMGS/Logos/fedex.svg" alt="FedEx" />
        <img src="IMGS/Logos/airbnb.svg" alt="Airbnb" />
        <img src="IMGS/Logos/google.svg" alt="Google" />
        <img src="IMGS/Logos/walmart.svg" alt="Walmart" />
        <img src="IMGS/Logos/fedex.svg" alt="FedEx" />
        <img src="IMGS/Logos/airbnb.svg" alt="Airbnb" />
      </div>
    </div>
  </section>
  <?php
  include_once("./components/footer.php");
  ?>