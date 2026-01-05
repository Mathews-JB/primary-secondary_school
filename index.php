<?php include('shared/_header.php');?>

  <main>
    <!-- Hero Section -->
    <section class="hero">
      <div class="container">
        <div class="hero-content">
          <div class="hero-text">
            <span class="badge bg-primary-subtle text-primary mb-3 px-3 py-2 rounded-pill fw-bold">Welcome to Excellence</span>
            <h1 class="display-3 fw-bold mb-4">Empowering Zambia's <br><span class="text-primary">Future Leaders</span></h1>
            <p class="lead mb-5 text-muted">
              Experience world-class education management tailored for Zambian institutions. 
              Streamline administration, enhance learning, and build a brighter tomorrow.
            </p>
            <div class="cta-group d-flex gap-3">
              <a href="login.php" class="btn btn-lg shadow-lg">Get Started <i class="fas fa-arrow-right ms-2"></i></a>
              <a href="about-us.php" class="btn btn-outline btn-lg">Our Mission</a>
            </div>
          </div>
          <div class="hero-image">
            <img src="./images/hero-zambia.png" alt="Zambian Students" class="img-fluid rounded-5 shadow-2xl hover-scale" />
          </div>
        </div>
      </div>
    </section>

    <!-- Motivational Video Section -->
    <section class="video-section section-padding" style="background-color: var(--bg-white);">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="section-title">Inspiration & Growth</h2>
          <p class="section-subtitle">Stories of resilience, hard work, and success from across Zambia.</p>
        </div>
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <div class="ratio ratio-16x9 shadow-lg" style="border-radius: 20px; overflow: hidden;">
              <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ?si=placeholder" title="Motivational Video" allowfullscreen></iframe>
            </div>
            <p class="text-center mt-3 text-muted">Watch: The Spirit of Zambian Excellence</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="section-title">Why Choose Us?</h2>
          <p class="section-subtitle">Tailored for the unique needs of Zambian schools.</p>
        </div>
        
        <?php include('shared/feature-cards.php'); ?>
        
      </div>
    </section>

    <!-- Campus Life Gallery -->
    <section class="carousel-section">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="section-title">Campus Life</h2>
          <p class="section-subtitle">A glimpse into our vibrant learning environment.</p>
        </div>

        <div class="carousel-container">
          <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="images/classroom-zambia.png" class="d-block w-100" alt="Modern Classroom">
                <div class="carousel-caption d-none d-md-block" style="background: rgba(0,0,0,0.5); border-radius: 10px;">
                  <h5>Modern Classrooms</h5>
                  <p>Equipped for 21st-century learning.</p>
                </div>
              </div>
              <div class="carousel-item">
                <img src="images/campus-zambia.png" class="d-block w-100" alt="Beautiful Campus">
                <div class="carousel-caption d-none d-md-block" style="background: rgba(0,0,0,0.5); border-radius: 10px;">
                  <h5>Serene Environment</h5>
                  <p>A perfect atmosphere for academic excellence.</p>
                </div>
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>
      </div>
    </section>

  </main>

  <?php include('shared/_footer.php'); ?>
