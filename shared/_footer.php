<footer>
  <div class="container">
    <div class="footer-content">
      <div class="footer-brand">
        <div class="d-flex align-items-center gap-2 mb-3">
          <img src="images/company-logo.jpg" alt="Website Logo" style="width: 40px; height: 40px; border-radius: 8px;">
          <h3 class="m-0">SCHOOL MANAGEMENT</h3>
        </div>
        <p>Empowering education through technology.</p>
        <p>Q9P3+75H, My Town, My city, My Country</p>
      </div>

      <div class="footer-links">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="about-us.php">About Us</a></li>
          <li><a href="login.php">Login</a></li>
        </ul>
      </div>

      <div class="footer-links">
        <h4>Connect With Us</h4>
        <p>Follow us on social media for updates.</p>
        <div class="social-icons">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="row align-items-center">
        <div class="col-md-6 text-md-start text-center mb-3 mb-md-0">
          <p class="mb-0">&copy; <?php echo date('Y'); ?> School Management System. All rights reserved.</p>
        </div>
        <div class="col-md-6 text-md-end text-center">
          <p class="mb-0">
            Time Zone: <?php
            date_default_timezone_set('Asia/Kolkata');
            echo date('D M d Y H:i:s T');
            ?>
          </p>
        </div>
      </div>
    </div>
  </div>
</footer>



  <script src="https://kit.fontawesome.com/a81368914c.js"></script>
  <script src="js/bootstrap.bundle.js"></script>
  <script src="./shared/app.js"></script>
</body>

</html>
