<header>
  <div class="container">
    <div class="logo">
      <a href="./index.php" class="d-flex align-items-center text-decoration-none">
        <img src="./images/company-logo.jpg" alt="Logo" />
        <h3>SCHOOL MANAGEMENT</h3>
      </a>
    </div>

    <div class="nav-links">
      <a href="./index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a>
      <a href="./about-us.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'about-us.php' ? 'active' : ''; ?>">About Us</a>
      <a href="./login.php" class="btn">Login</a>
      <button class="theme-toggle" id="theme-toggle" aria-label="Toggle Dark Mode">
        <i class="fas fa-moon"></i>
      </button>
    </div>

    <div class="hamburger-menu">
      <div class="bar"></div>
    </div>
  </div>
</header>