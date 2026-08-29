<?php 
 include 'sections/clientapproach.php';
 include 'incl/footer.php';

?>
<nav class="navbar navbar-expand-lg bg-white shadow-sm fixed-top py-4">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand fw-bold text-dark" href="index.php">
      <!-- <img src="logo.png" alt="Tomato Logo" height="30" class="me-2"> -->
       <!-- <i class="fa-solid fa-apple-whole fa-2xl"></i> -->
       <i class="fa-brands fa-asymmetrik fa-2xl"></i>
      Apricus Consulting
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
      aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
    <!-- <div class="navbar-nav mx-auto">
      <a class="nav-link active me-4" href="index.php">Home</a>
      <a class="nav-link me-4" href="menu.php">About us</a>
      <a class="nav-link me-4" href="mobileapp.php">Services</a>
      <a class="nav-link me-4" href="mobileapp.php">Research & Insights</a>
      <a class="nav-link me-4" href="contactus.php">Contact us</a>
    </div> -->
    <div class="navbar-nav mx-auto">

      <a class="nav-link active me-4" href="index.php">Home</a>

      <!-- About Us -->
      <div class="nav-item dropdown me-4">
        <a class="nav-link" href="about.php" >
          About Us
        </a>
        <!-- <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="#">Our Philosophy</a></li>
          <li><a class="dropdown-item" href="#">Leadership & Team</a></li>
          <li><a class="dropdown-item" href="#">Regulatory & Compliance</a></li>
        </ul> -->
      </div>

      <!-- Services -->
      <div class="nav-item dropdown me-4">
        <a class="nav-link" href="service.php">
          Services
        </a>
        <!-- <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="#">Wealth Management</a></li>
          <li><a class="dropdown-item" href="#">Investment Solutions</a></li>
          <li><a class="dropdown-item" href="#">Trading Services</a></li>
          <li><a class="dropdown-item" href="#">Advisory Models</a></li>
        </ul> -->
      </div>

      <!-- Research & Insights -->
      <div class="nav-item dropdown me-4">
        <a class="nav-link" href="researchandinsights.php">
          Research & Insights
        </a>
        <!-- <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="#">Market Views</a></li>
          <li><a class="dropdown-item" href="#">Investment Articles</a></li>
          <li><a class="dropdown-item" href="#">Reports & Publications</a></li>
          <li><a class="dropdown-item" href="#">Educational Resources</a></li>
        </ul> -->
      </div>

      <!-- Contact Us -->
      <div class="nav-item dropdown">
        <a class="nav-link" href="contactus.php" role="" data-bs-toggle="">
          Contact Us
        </a>
        <!-- <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="contactus.php">Get in Touch</a></li>
          <li><a class="dropdown-item" href="#">Book a Consultation</a></li>
          <li><a class="dropdown-item" href="#">Office Locations</a></li>
        </ul> -->
      </div>

    </div>


      <!-- Right Icons -->
      <div class="d-flex align-items-center">
        <a href="dashboard.php" class="me-3 text-dark"><i class="fa-solid fa-user-tie fa-xl"></i></a>
        <!-- <a href="user_dashboard.php" class="me-3 text-dark"><i class="bi bi-bag fs-5"></i></a> -->
        <a href="signin.php" class="btn btn-outline-secondary rounded-pill px-3">Sign in</a>
      </div>
    </div>
  </div>
</nav>

<!-- Add Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
