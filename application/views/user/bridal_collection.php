<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title></title>
    <meta name="description" content="Explore our exclusive bridal lehengas, sarees, gowns & accessories handmade with premium fabrics." />
    <meta name="keywords" content="bridal collection, bridal lehenga, bridal saree, wedding gown, fashion" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- OpenGraph -->
    <meta property="og:title" content="Bridal Collection" />
    <meta property="og:description" content="Explore our exclusive bridal lehengas, sarees, gowns & accessories." />
    <meta property="og:image" content="<?= base_url('assets/images/og-bridal.jpg') ?>" />
    <meta property="og:type" content="website" />

    <!-- Bootstrap / Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

         <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Google Fonts (optional) -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins&display=swap" rel="stylesheet">
 <!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">


    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/bridal.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/navbar.css') ?>">
</head>
<body>
  
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 1000, // animation duration in ms
    once: true      // whether animation should happen only once
  });
</script>



<!-- Hero Banner Section -->
<section class="hero-banner position-relative text-center text-white d-flex align-items-center">
  <div class="container position-relative z-2">
    <h1 class="display-3 fw-bold">Bridal Collection</h1>
    <p class="lead mb-4">Where Elegance Meets Eternity</p>
    <a href="#bridal-products" class="btn btn-outline-light btn-lg">Explore the Collection</a>
  </div>
</section>

<div class="container py-5"  data-aos="flip-left">
  <div class="row g-4">

  <!-- Product 1 -->
  <div class="col-sm-6 col-md-4 col-lg-3">
    <div class="card product-card h-100 border-0 shadow-sm">
      <div class="position-relative overflow-hidden">
        <img src="https://www.mohifashion.com/cdn/shop/products/1670586146551.jpg?v=1675030946&width=1946" class="card-img-top" alt="Red Embroidered Bridal Lehenga">
        <div class="quick-view-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
             style="background: rgba(0,0,0,0.4); opacity: 0; transition: opacity 0.3s;">
          <button class="btn btn-light btn-sm">👁️ Quick View</button>
        </div>
      </div>
      <div class="card-body text-center">
        <h6 class="fw-bold">Red Embroidered Bridal Lehenga</h6>
        <p class="mb-1"><span class="text-danger fw-bold">₹18,999</span> <del class="text-muted ms-2">₹24,999</del></p>
        <p class="small text-muted">Category: Lehenga | Color: Red</p>
      </div>
    </div>
  </div>

  <!-- Product 2 -->
  <div class="col-sm-6 col-md-4 col-lg-3">
    <div class="card product-card h-100 border-0 shadow-sm">
      <div class="position-relative overflow-hidden">
        <img src="https://images.meesho.com/images/products/479003713/lcwdq_512.jpg" class="card-img-top" alt="Golden Silk Saree with Embroidery">
        <div class="quick-view-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
             style="background: rgba(0,0,0,0.4); opacity: 0; transition: opacity 0.3s;">
          <button class="btn btn-light btn-sm">👁️ Quick View</button>
        </div>
      </div>
      <div class="card-body text-center">
        <h6 class="fw-bold">Golden Silk Saree with Embroidery</h6>
        <p class="mb-1"><span class="text-danger fw-bold">₹9,499</span> <del class="text-muted ms-2">₹13,000</del></p>
        <p class="small text-muted">Category: Saree | Color: Gold</p>
      </div>
    </div>
  </div>

  <!-- Product 3 -->
  <div class="col-sm-6 col-md-4 col-lg-3">
    <div class="card product-card h-100 border-0 shadow-sm">
      <div class="position-relative overflow-hidden">
        <img src="https://i.pinimg.com/736x/aa/e2/05/aae205ddc2a0dc5057f043200728fdf2.jpg" class="card-img-top" alt="Bridal Gown with Net Dupatta">
        <div class="quick-view-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
             style="background: rgba(0,0,0,0.4); opacity: 0; transition: opacity 0.3s;">
          <button class="btn btn-light btn-sm">👁️ Quick View</button>
        </div>
      </div>
      <div class="card-body text-center">
        <h6 class="fw-bold">Bridal Gown with Net Dupatta</h6>
        <p class="mb-1"><span class="text-danger fw-bold">₹7,899</span> <del class="text-muted ms-2">₹11,999</del></p>
        <p class="small text-muted">Category: Gown | Color: Baby Pink</p>
      </div>
    </div>
  </div>

  <!-- Product 4 -->
  <div class="col-sm-6 col-md-4 col-lg-3">
    <div class="card product-card h-100 border-0 shadow-sm">
      <div class="position-relative overflow-hidden">
        <img src="https://images.meesho.com/images/products/449294854/pnhtz_512.webp" class="card-img-top" alt="Bridal Accessories Set">
        <div class="quick-view-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
             style="background: rgba(0,0,0,0.4); opacity: 0; transition: opacity 0.3s;">
          <button class="btn btn-light btn-sm">👁️ Quick View</button>
        </div>
      </div>
      <div class="card-body text-center">
        <h6 class="fw-bold">Bridal Accessories Set</h6>
        <p class="mb-1"><span class="text-danger fw-bold">₹2,499</span> <del class="text-muted ms-2">₹3,999</del></p>
        <p class="small text-muted">Category: Accessories | Color: Gold</p>
      </div>
    </div>
  </div>

    
    <!-- Product Card End -->

  </div>
</div>



</body>
</html>
