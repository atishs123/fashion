<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fashion Portfolio | Collections</title>


    <!-- Font Awesome for icons -->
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
      <link rel="stylesheet" href="<?= base_url('assets/css/portfolio.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/navbar.css') ?>">

<style>
  .custom-card img,
  .card img,
  .img-fluid {
    height: 300px;
    width: 100%;
    object-fit: cover;
  }
</style>
</head>

     
     
</head>
<body>
    <section class="hero-section text-white text-center d-flex align-items-center" style="background: url('https://img.freepik.com/free-vector/hand-drawn-fashion-shop-pattern-background_23-2150849915.jpg') no-repeat center center/cover; height: 80vh;">
  <div class="container">
    <h1 class="display-4 fw-bold">Our Work</h1>
    <p class="lead mt-3">Timeless Fashion Crafted With Passion.</p>
    <a href="#portfolio-gallery" class="btn btn-outline-light btn-lg mt-4">View Collection</a>
  </div>
</section>
<section class="py-4 text-center">
  <div class="container">
    <h2 class="mb-4">Explore by Category</h2>
    <div class="btn-group" role="group" aria-label="Portfolio Filters">
      <button type="button" class="btn btn-outline-dark active" data-filter="all">All</button>
      <a href="<?=base_url('user/bridal_collection')?>" class="btn btn-outline-dark" data-filter="bridal">Bridal</a>
      <button type="button" class="btn btn-outline-dark" data-filter="ethnic">Ethnic</button>
      <button type="button" class="btn btn-outline-dark" data-filter="western">Western</button>
      <button type="button" class="btn btn-outline-dark" data-filter="festive">Festive</button>
      <button type="button" class="btn btn-outline-dark" data-filter="custom">Custom Wear</button>
    </div>
  </div>
</section>

<!--  Section -->
<section class="py-5" data-aos="fade-down-right">
  <div class="container">
    <div class="row g-4">

      <!-- Card 1 -->
      <div class="col-sm-6 col-md-4">
        <div class="card custom-card position-relative overflow-hidden">
          <img src="<?=base_url('assets/images/portfolio1.webp')?>" alt="Bridal">
          <div class="overlay d-flex align-items-center justify-content-center">
            <h5 class="text-white fw-bold">Bridal Collection</h5>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-sm-6 col-md-4">
        <div class="card custom-card position-relative overflow-hidden">
          <img src="<?=base_url('assets/images/portfolio2.webp')?>" alt="Ethnic">
          <div class="overlay d-flex align-items-center justify-content-center">
            <h5 class="text-white fw-bold">Ethnic Wear</h5>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-sm-6 col-md-4">
        <div class="card custom-card position-relative overflow-hidden">
          <img src="<?=base_url('assets/images/portfolio3.jpeg')?>" alt="Western">
          <div class="overlay d-flex align-items-center justify-content-center">
            <h5 class="text-white fw-bold">Western Styles</h5>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="py-5 bg-light" id="contact" data-aos="fade-down-left">
  <div class="container">
    <h2 class="text-center mb-4">Behind the Scenes</h2>
    <div class="row g-4">

      <!-- BTS Image 1 -->
      <div class="col-sm-6 col-md-4">
        <img src="<?=base_url('assets/images/portfolio4.jpg')?>" class="img-fluid rounded shadow" alt="Fitting">
      </div>

      <!-- BTS Image 2 -->
      <div class="col-sm-6 col-md-4">
        <img src="<?=base_url('assets/images/portfolio5.jpeg')?>" class="img-fluid rounded shadow" alt="Fabric Selection">
      </div>

      <!-- BTS Image 3 -->
      <div class="col-sm-6 col-md-4">
        <img src="<?=base_url('assets/images/portfolio6.jpeg')?>" class="img-fluid rounded shadow" alt="Stitching">
      </div>

    </div>
  </div>
</section>

<section class="py-5" data-aos="fade-down-right">
  <div class="container">
    <h2 class="text-center mb-4">Client Looks & Ramp Moments</h2>
    <div class="row g-4">

      <!-- Client Look 1 -->
      <div class="col-sm-6 col-md-4">
        <div class="card border-0 shadow">
          <img src="<?=base_url('assets/images/clint1.jpeg')?>" class="card-img-top" alt="Bride Show">
          <div class="card-body">
            <p class="mb-0 text-muted">Priya's wedding – Custom Bridal Lehenga</p>
          </div>
        </div>
      </div>

      <!-- Client Look 2 -->
      <div class="col-sm-6 col-md-4">
        <div class="card border-0 shadow">
          <img src="<?=base_url('assets/images/clint2.jpg')?>" class="card-img-top" alt="Ramp Look">
          <div class="card-body">
            <p class="mb-0 text-muted">Lakme Fashion Week – Festive Gown</p>
          </div>
        </div>
      </div>

      <!-- Client Look 3 -->
      <div class="col-sm-6 col-md-4">
        <div class="card border-0 shadow">
          <img src="<?=base_url('assets/images/clint3.jpeg')?>" class="card-img-top" alt="Evening Gown">
          <div class="card-body">
            <p class="mb-0 text-muted">Styled by Elegance Studio – Evening Shoot</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
    
<section id="clientLooks" class="py-5 bg-light" data-aos="fade-down-left">
  <div class="container">
    <h2 class="text-center mb-4">Client Looks / On the Ramp</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <img src="<?=base_url('assets/images/clint4.webp')?>" class="img-fluid rounded shadow" alt="Client at Wedding">
      </div>
      <div class="col-md-4">
        <img src="<?=base_url('assets/images/clint5.jpeg')?>" class="img-fluid rounded shadow" alt="Runway Look">
      </div>
      <div class="col-md-4">
        <img src="<?=base_url('assets/images/clint6.jpg')?>" class="img-fluid rounded shadow" alt="Event Appearance">
      </div>
    </div>
  </div>
</section>

<section id="videoShowcase" class="py-5">
  <div class="container">
    <h2 class="text-center mb-4">Video Showcase</h2>
    <div class="ratio ratio-16x9">
      <iframe src="https://www.youtube.com/embed/videoseries?list=PL9e2viG3AuRNYwVfZBhQLEz_gPSYaPsWi" title="Fashion Showreel" allowfullscreen></iframe>
    </div>
  </div>
</section>

<section id="testimonials" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">What Clients Say</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card p-3 shadow">
          <p>"The bridal lehenga was beyond perfect! Every detail was flawless."</p>
          <h6 class="mt-3 text-end">– Priya S.</h6>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3 shadow">
          <p>"Everyone at the wedding asked who my designer was. Thank you!"</p>
          <h6 class="mt-3 text-end">– Arjun K.</h6>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3 shadow">
          <p>"The attention to detail and personal touch made me feel like royalty."</p>
          <h6 class="mt-3 text-end">– Meera D.</h6>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="cta" class="py-5 text-center text-white" style="background-color: #222;">
  <div class="container">
    <h2 class="mb-3">Ready to Design Your Dream Look?</h2>
    <p class="mb-4">Let’s bring your vision to life with a custom creation just for you.</p>
    <a href="<?=base_url('user/inquiry')?>" class="btn btn-danger btn-lg">Book a Consultation</a>
  </div>
</section>



    
  
</body>
</html>