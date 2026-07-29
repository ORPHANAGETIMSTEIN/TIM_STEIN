<?php
$pageTitle = "Contact";
$activePage = "contact";
include 'includes/header.php';
?>

<main class="container py-5">
  <section class="row g-5 align-items-start py-4 reveal">
    <div class="col-lg-6">
      <span class="hero-badge">Contact the home</span>
      <h1 class="display-5 fw-bold mb-3">Let’s talk about how you can help</h1>
      <p class="lead text-muted">Whether you want to visit, volunteer, or support a program, we would love to hear from you.</p>
      <div class="card border-0 shadow-sm p-4 mt-4">
        <p class="mb-2"><strong>Email:</strong> timsteinorphanagehome@gmail.com</p>
        <p class="mb-2"><strong>Phone:</strong> +1 (828) 301-8555</p>
        <p class="mb-0"><strong>Signal only:</strong> Phone calls and texts available on this number</p>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card border-0 shadow-sm p-4">
        <h3 class="fw-bold mb-3">Send a message</h3>
        <form>
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" placeholder="Your name">
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" placeholder="you@example.com">
          </div>
          <div class="mb-3">
            <label class="form-label">Your message</label>
            <textarea class="form-control" rows="4" placeholder="Tell us how you'd like to help"></textarea>
          </div>
          <button type="submit" class="btn btn-warning fw-semibold">Send</button>
        </form>
      </div>
    </div>
  </section>
</main>

<?php include 'includes/footer.php'; ?>
