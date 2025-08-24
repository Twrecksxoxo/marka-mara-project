<?php
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title >Tareqs Haven</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Orbitron:wght@700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/370-project/assets/style.css">

    
  </head>
<body>
<nav class="navbar navbar-expand-lg navbar-light">
  <div class="container-fluid">
    <div class="d-flex w-100 align-items-center justify-content-between flex-nowrap" style="min-width:0;">
      <div class="d-flex align-items-center">
        <a class="navbar-brand ms-2" href="index.php" style="font-family: 'Dancing Script', cursive; font-size: 2rem;color: #e75480;">Tareqs Haven</a>
        <ul class="navbar-nav flex-row gap-5 ms-5">
          <li class="nav-item"><a class="nav-link px-3" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="cart.php">Cart</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link px-3" href="#" id="navbarCategoryDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Categories
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarCategoryDropdown">
              <li><a class="dropdown-item" href="/370-project/index.php">All</a></li>
              <?php foreach (get_categories() as $cat): ?>
                <li><a class="dropdown-item" href="/370-project/index.php?category=<?php echo $cat['id']; ?>"><?php echo e($cat['name']); ?></a></li>
              <?php endforeach; ?>
            </ul>
          </li>
        </ul>
      </div>
      <div class="d-flex align-items-center">
        <button class="navbar-toggler ms-auto mb-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav flex-row gap-5 me-3">
            <?php if (is_logged_in()): ?>
              <li class="nav-item"><a class="nav-link px-3" href="order_history.php">Orders</a></li>
              <?php if (is_admin()): ?>
                <li class="nav-item"><a class="nav-link px-3" href="admin/index.php">Admin</a></li>
              <?php endif; ?>
              <li class="nav-item"><a class="nav-link px-3" href="/370-project/logout.php">Logout</a></li>
            <?php else: ?>
              <li class="nav-item"><a class="nav-link px-3" href="login.php">Login</a></li>
              <li class="nav-item"><a class="nav-link px-3" href="register.php">Register</a></li>
            <?php endif; ?>
            <li class="nav-item"><a class="nav-link px-3" href="about.php" style="font-weight:600;">About</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</nav>

<!-- Background Carousel -->
<div class="background-carousel">
  <div class="bg-slide" style="background-image: url('/370-project/assets/bg1.jpg');"></div>
  <div class="bg-slide" style="background-image: url('/370-project/assets/bg2.jpg');"></div>
  <div class="bg-slide" style="background-image: url('/370-project/assets/bg3.jpg');"></div>
</div>

<div class="container mt-4">
<script>
// Only move the carousel row being hovered when pressing left/right arrow keys
document.addEventListener('DOMContentLoaded', function() {
  let hoveredCarousel = null;
  document.querySelectorAll('.carousel').forEach(function(carousel) {
    carousel.addEventListener('mouseenter', function() {
      hoveredCarousel = carousel;
    });
    carousel.addEventListener('mouseleave', function() {
      if (hoveredCarousel === carousel) hoveredCarousel = null;
    });
  });
  document.addEventListener('keydown', function(e) {
    if ((e.key === 'ArrowLeft' || e.key === 'ArrowRight') && hoveredCarousel) {
      const bsCarousel = bootstrap.Carousel.getOrCreateInstance(hoveredCarousel);
      if (e.key === 'ArrowLeft') {
        bsCarousel.prev();
      } else if (e.key === 'ArrowRight') {
        bsCarousel.next();
      }
    }
  });
});
</script>