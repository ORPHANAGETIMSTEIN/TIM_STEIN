<?php
$pageTitle = "Home";
$activePage = "home";
include 'includes/header.php';
?>

<main>
  <section class="hero-section">
    <div class="container py-5">
      <div class="row align-items-center g-5">
        <div class="col-lg-7 reveal">
          <div class="hero-card">
            <span class="hero-badge">A place of warmth, learning, and belonging</span>
            <h1 class="display-4 fw-bold mb-3">Welcome to TIMI STEIN'S ORPHANAGE</h1>
            <p class="lead mb-4">We bring children, families, and volunteers together through joyful care, creative learning, and a welcoming community spirit.</p>
            <div class="d-flex flex-wrap gap-3">
              <a class="btn btn-warning fw-semibold px-4" href="visit.php">Plan Your Visit</a>
              <a class="btn btn-outline-light fw-semibold px-4" href="activities.php">Explore Daily Life</a>
            </div>
          </div>
        </div>
        <div class="col-lg-5 reveal">
          <div class="row g-3">
            <div class="col-6">
              <div class="stat-block p-4 text-center">
                <h3 class="fw-bold mb-1">120+</h3>
                <p class="mb-0 text-muted">Children supported</p>
              </div>
            </div>
            <div class="col-6">
              <div class="stat-block p-4 text-center">
                <h3 class="fw-bold mb-1">35</h3>
                <p class="mb-0 text-muted">Volunteer programs</p>
              </div>
            </div>
            <div class="col-12">
              <div class="stat-block p-4">
                <h4 class="fw-bold">Every day is a new story</h4>
                <p class="mb-0 text-muted">From music and art to mentorship and meals, the home is designed to nurture confidence and joy.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="container py-5">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-4 reveal">
        <div class="card h-100 border-0 shadow-sm p-3">
          <div class="card-visual mb-3">
            <img src="assets/volunteers.jpg" class="img-fluid" alt="Volunteers supporting the orphanage">
          </div>
          <h3 class="fw-bold">Bright Futures</h3>
          <p class="text-muted">We create safe spaces where children can learn, grow, and dream bigger through education and care.</p>
        </div>
      </div>
      <div class="col-lg-4 reveal">
        <div class="card h-100 border-0 shadow-sm p-3">
          <div class="card-visual mb-3">
            <img src="assets/CSR-Ethisch-Verantwoord-Reizen-Lachende-kinderen-Trevor-Cole-header-1200x800-1-1.jpg" class="img-fluid" alt="Children smiling together">
          </div>
          <h3 class="fw-bold">Community Love</h3>
          <p class="text-muted">Friendly visitors, mentors, and local partners make every day feel open, generous, and hopeful.</p>
        </div>
      </div>
      <div class="col-lg-4 reveal">
        <div class="card h-100 border-0 shadow-sm p-3">
          <div class="card-visual mb-3">
            <img src="assets/20250729T1419-WEST-BANK-ORPHANAGE-1801677.jpg" class="img-fluid" alt="Orphanage home environment">
          </div>
          <h3 class="fw-bold">A Beautiful Home</h3>
          <p class="text-muted">Our spaces are bright, welcoming, and filled with the comfort of routine, play, and shared joy.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="container py-5">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 reveal">
        <h2 class="section-title">Why visitors return</h2>
        <p class="text-muted">The orphanage is more than a place—it is a living story shaped by care, art, laughter, and consistency.</p>
        <ul class="list-group list-group-flush">
          <li class="list-group-item px-0">Warm guided tours with meaningful conversation</li>
          <li class="list-group-item px-0">Creative programs that celebrate children’s talents</li>
          <li class="list-group-item px-0">Easy ways to contribute through donations and volunteering</li>
        </ul>
      </div>
      <div class="col-lg-6 reveal">
        <div class="card border-0 shadow p-4">
          <h3 class="fw-bold">Join the story</h3>
          <p class="text-muted">Come for a visit, take part in a workshop, or simply share your kindness with the children and caregivers.</p>
          <a href="contact.php" class="btn btn-outline-primary fw-semibold">Get in touch</a>
        </div>
      </div>
    </div>
  </section>

  <section class="container py-5">
    <div class="text-center mb-4 reveal">
      <h2 class="section-title">Moments from the home</h2>
      <p class="text-muted">A glimpse of joy, responsibility, and growth in daily life.</p>
    </div>
    <div class="row g-4 gallery-grid reveal">
      <div class="col-md-4"><img src="assets/Haven-of-Hope-Bolivia-Refugio-de-Esperanza-kids-dining-scaled.jpg" alt="Children sharing a meal"></div>
      <div class="col-md-4"><img src="assets/4228377Russian-Orphans1_pic.jpg" alt="Children in a caring community"></div>
      <div class="col-md-4"><img src="assets/volunteers18.webp" alt="Volunteers spending time with children"></div>
    </div>
  </section>
</main>

<?php include 'includes/footer.php'; ?>
