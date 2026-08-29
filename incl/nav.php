<?php
// Prevent session error if session already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg bg-white shadow-sm fixed-top py-3">
  <div class="container">

    <!-- Logo -->
    <a class="navbar-brand fw-bold text-dark animate__animated animate__flipInY" href="index.php">
      <i class="fa-brands fa-asymmetrik fa-xl me-2 animate__animated animate__bounce"></i>
      Apricus Consulting
    </a>

    <!-- Toggle Button -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
      data-bs-target="#navbarNav"
      aria-controls="navbarNav"
      aria-expanded="false"
      aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <!-- Center Menu -->
      <ul class="navbar-nav mx-auto">

        <li class="nav-item">
          <a class="nav-link animate__animated animate__fadeInUp" href="index.php">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link animate__animated animate__fadeInUp" href="about.php">About Us</a>
        </li>

        <li class="nav-item">
          <a class="nav-link animate__animated animate__fadeInUp" href="service.php">Services</a>
        </li>

        <li class="nav-item">
          <a class="nav-link animate__animated animate__fadeInUp" href="researchandinsights.php">Research & Insights</a>
        </li>

        <li class="nav-item">
          <a class="nav-link animate__animated animate__fadeInUp" href="contactus.php">Contact Us</a>
        </li>

      </ul>

      <!-- Right Side -->
      <div class="d-flex align-items-center">

        
            <a href="dashboard.php" class="me-3 text-white btn btn-outline-primary rounded-pill px-3 bg-danger shadow-md">
                <i class="fa-solid fa-user-tie fa-lg animate__animated animate__fadeInUp"></i><span class='animate__animated animate__fadeInUp mx-1'> Admin Login</span>
            </a>
            
        
            <!-- <a href="signin.php" class="btn btn-outline-secondary rounded-pill px-3">
                Sign In
            </a> -->
       

      </div>

    </div>
  </div>
</nav>

