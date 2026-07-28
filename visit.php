<?php
$pageTitle = "Plan Your Visit";
$activePage = "visit";
include 'includes/header.php';
?>

<main class="container py-5">
  <section class="row g-5 align-items-center py-4 reveal">
    <div class="col-lg-6">
      <span class="hero-badge">Plan your visit</span>
      <h1 class="display-5 fw-bold mb-3">Come see the warmth of the home in person</h1>
      <p class="lead text-muted">We welcome visitors who want to experience the culture of care at TIMI STEIN'S ORPHANAGE. Tours are arranged to create a respectful and meaningful connection.</p>
    </div>
    <div class="col-lg-6">
      <img src="assets/5-1.jpg" class="img-fluid rounded-4 shadow" alt="Visiting the orphanage">
    </div>
  </section>

  <section class="row g-4 py-4" id="visit-guide">
    <div class="col-lg-6 reveal">
      <div class="card border-0 shadow-sm p-4 h-100">
        <h3 class="fw-bold">Visit guide</h3>
        <ul class="list-group list-group-flush mt-3">
          <li class="list-group-item px-0">Tours are available by appointment.</li>
          <li class="list-group-item px-0">Please arrive with a calm and respectful attitude.</li>
          <li class="list-group-item px-0">Bring a small gift, donations, or a simple message of encouragement.</li>
        </ul>
      </div>
    </div>
    <div class="col-lg-6 reveal">
      <div class="card border-0 shadow-sm p-4 h-100">
        <h3 class="fw-bold">Support options</h3>
        <p class="text-muted">You can support the orphanage by sponsoring activities, donating school supplies, or volunteering for community events.</p>
        <a href="contact.php" class="btn btn-warning fw-semibold">Request a visit</a>
      </div>
    </div>
  </section>
</main>

<?php include 'includes/footer.php'; ?>
