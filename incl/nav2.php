

<nav class="navbar navbar-expand-lg bg-white shadow-sm fixed-top py-4">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand fw-bold text-dark" href="index.php">
       <i class="fa-solid fa-apple-whole fa-2xl"></i>
      Apple Restaurant
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
      aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav mx-auto">
        <a class="nav-link active me-4" href="index.php">Home</a>
        <a class="nav-link me-4" href="menu.php">Menu</a>
        <a class="nav-link me-4" href="mobileapp.php">Mobile App</a>
        <a class="nav-link me-4" href="contactus.php">Contact Us</a>
      </div>

      <!-- Right Icons -->
      <div class="d-flex align-items-center">
        <!-- <a href="user_dashboard.php" class="me-3 text-dark">
          <i class="fa-solid fa-user-tie fa-xl"></i>
        </a> -->
        <a href="order_history.php" class="me-3 text-dark">
          <i class="bi bi-bag fs-5"></i>
        </a>

        <?php if (isset($_SESSION['username'])): ?>
          <span class="fw-bold text-dark me-3">
            <i class="fa-solid fa-user-tie fa-xl"></i>
            <?php echo htmlspecialchars($_SESSION['username']); ?>
          </span>
          <a href="logout.php" class="btn btn-outline-danger rounded-pill px-3">Logout</a>
        <?php else: ?>
          <!-- <a href="signin.php" class="btn btn-outline-secondary rounded-pill px-3">Sign In</a> -->
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
