<?php
$pageTitle = $pageTitle ?? "TIMI STEIN'S ORPHANAGE";
$activePage = $activePage ?? "home";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($pageTitle); ?> | TIMI STEIN'S ORPHANAGE</title>
  <meta name="description" content="A warm and vibrant orphanage experience filled with care, joy, and community connection.">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="sticky-top shadow-sm">
    <nav class="navbar navbar-expand-lg navbar-dark py-3">
      <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="index.php">
          <span class="brand-mark">✦</span> TIMI STEIN'S ORPHANAGE
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="siteNav">
          <ul class="navbar-nav ms-auto align-items-lg-center">
            <li class="nav-item"><a class="nav-link <?php echo $activePage === 'home' ? 'active' : ''; ?>" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link <?php echo $activePage === 'about' ? 'active' : ''; ?>" href="about.php">About</a></li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle <?php echo $activePage === 'visit' ? 'active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown">Plan Your Visit</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="visit.php">Book a Tour</a></li>
                <li><a class="dropdown-item" href="visit.php#visit-guide">Visit Guide</a></li>
              </ul>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle <?php echo $activePage === 'activities' ? 'active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown">What to Do</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="activities.php">Daily Activities</a></li>
                <li><a class="dropdown-item" href="activities.php#programs">Programs & Events</a></li>
              </ul>
            </li>
            <li class="nav-item"><a class="nav-link <?php echo $activePage === 'contact' ? 'active' : ''; ?>" href="contact.php">Contact</a></li>
            <li class="nav-item ms-lg-3">
              <a class="btn btn-light btn-sm fw-semibold px-3" href="visit.php">Support the Home</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
