<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fashion Blog | Style Insights & Trends</title>
    <style>
       
    </style>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
      <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Google Fonts (optional) -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins&display=swap" rel="stylesheet">
  <!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
  

  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 1000, // animation duration in ms
    once: true      // whether animation should happen only once
  });
</script>

      <link rel="stylesheet" href="<?= base_url('assets/css/blog.css') ?>">
      <link rel="stylesheet" href="<?= base_url('assets/css/navbar.css') ?>">
</head>
<body>
  
<section class="py-5 text-center bg-light">
  <div class="container">
    <h1 class="fw-bold">Our Blog</h1>
    <p class="text-muted">Explore the latest fashion insights, trends, and stories</p>
  </div>
</section>
<section class="py-4">
  <div class="container">
    <div class="card border-0 shadow-lg">
      <img src="https://t4.ftcdn.net/jpg/05/96/62/65/360_F_596626503_jrzjZNYStDexiWxQFqO7oCh6M8PdMlJs.jpg" class="card-img-top" alt="Featured Blog">
      <div class="card-body">
        <h3 class="card-title">The Journey of Our Brand</h3>
        <p class="card-text">Know how we started, our values, and how we create timeless fashion pieces...</p>
        <a href="<?=base_url('user/about')?>" class="btn btn-primary">Read More</a>
      </div>
    </div>
  </div>
</section>



  <!-- 🏷️ Page Heading -->
  <section class="py-5 bg-light text-center">
    <div class="container">
      <h1 class="display-4 fw-bold">Fashion Insights</h1>
    </div>
  </section>

  <!-- ✍️ Introduction / Tagline -->
  <section class="text-center mb-5">
    <div class="container">
      <p class="lead text-muted">Get inspired by the latest trends, bridal looks, designer tips & behind-the-scenes moments from the world of fashion.</p>
    </div>
  </section>
<!-- 🗂️ Blog Post List / Cards (Same Image) -->
<section class="pb-5"  data-aos="flip-left">
  <div class="container">
    <div class="row g-4">

      <!-- Blog Card 1 -->
      <div class="col-md-4">
        <div class="card h-100 shadow">
          <img src="https://cdn.prod.website-files.com/62c4493d98e9ab3585c1e686/64fb22ddb31e21a81b02bc8c_WARM.webp" class="card-img-top" alt="Bridal Trends">
          <div class="card-body">
            <h5 class="card-title">Top 5 Bridal Trends in 2025</h5>
            <p class="card-text">Discover the most talked-about bridal outfits and styles taking over the fashion scene this season.</p>
            <a href="<?=base_url('user/bridal_collection')?>" class="btn btn-outline-dark btn-sm">Read More</a>
          </div>
        </div>
      </div>

      <!-- Blog Card 2 -->
      <div class="col-md-4">
        <div class="card h-100 shadow">
          <img src="https://res.cloudinary.com/jerrick/image/upload/d_642250b563292b35f27461a7.png,f_jpg,fl_progressive,q_auto,w_1024/6492c391d23765001defe741.jpg" class="card-img-top" alt="Behind the Scenes">
          <div class="card-body">
            <h5 class="card-title">Behind the Scenes: A Designer’s Day</h5>
            <p class="card-text">Go behind the curtain and see what it takes to craft runway-ready looks with grace and precision.</p>
            <a href="<?=base_url('user/portfolio#contact') ?>" class="btn btn-outline-dark btn-sm">Read More</a>
          </div>
        </div>
      </div>

      <!-- Blog Card 3 -->
      <div class="col-md-4">
        <div class="card h-100 shadow">
          <img src="https://img.freepik.com/free-photo/happy-fashion-designer-working-her-studio_1303-21470.jpg" class="card-img-top" alt="Men's Fashion">
          <div class="card-body">
            <h5 class="card-title">Client Diaries: Real Stories</h5>
            <p class="card-text">Heartwarming experiences from clients who trusted our designs for their special moments.</p>
            <a href="#" class="btn btn-outline-dark btn-sm">Read More</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>



</body>
</html>