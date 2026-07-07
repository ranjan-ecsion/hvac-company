<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ComfortAir - HVAC Services</title>
  
  
  
  <link rel="stylesheet" href="initial_style.css">

  <style>



  </style>
</head>
<body>

  <nav class="navbar-custom" id="mainHeader">
    <div class="container navbar-container">
      
      <a class="navbar-brand d-flex align-items-center" href="index.php">
        <i class="fa-solid fa-wind me-2"></i>
        <span>ComfortAir</span>
      </a>

      <button class="custom-toggler" id="hamburgerToggle" aria-label="Toggle navigation menu">
        <span class="toggler-line line-top"></span>
        <span class="toggler-line line-mid"></span>
        <span class="toggler-line line-bottom"></span>
      </button>

      <ul class="nav-menu gap-4" id="navMenu">
        <li><a class="nav-link" href="index.php">Home</a></li>
        <li><a class="nav-link" href="services.php">Services</a></li>
        <li><a class="nav-link" href="problem.php">Problem</a></li>
        <li><a class="nav-link" href="services-area.php">Services Area</a></li>

        <li><a class="nav-link" href="about.php">About Us</a></li>
        <li><a class="nav-link" href="teams.php">Teams</a></li>
        <li><a class="nav-link" href="maintenance.php">Mentenance</a></li>
        <li><a class="nav-link" href="contact.php">Contact</a></li>
        <li class="d-lg-none">
          <a href="tel:1234567890" class="btn-nav-cta d-flex align-items-center">
            <i class="fa-solid fa-phone me-2"></i>CALL NOW
          </a>
        </li>
      </ul>



    </div>
  </nav>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">


  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const toggleBtn = document.getElementById('hamburgerToggle');
      const navMenu = document.getElementById('navMenu');

      toggleBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleBtn.classList.toggle('open');
        navMenu.classList.toggle('mobile-open');
      });

      // Close mobile drawer automatically when clicking anywhere on the screen outside it
      document.addEventListener('click', (e) => {
        if (!navMenu.contains(e.target) && !toggleBtn.contains(e.target)) {
          toggleBtn.classList.remove('open');
          navMenu.classList.remove('mobile-open');
        }
      });
    });
  </script>
</body>
</html>