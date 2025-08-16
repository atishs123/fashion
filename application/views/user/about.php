<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flickity/2.2.2/flickity.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
 <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Google Fonts (optional) -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins&display=swap" rel="stylesheet">

  <!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">


  <link rel="stylesheet" href="<?= base_url('assets/css/about.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/navbar.css') ?>">

 <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 1000, // animation duration in ms
    once: true      // whether animation should happen only once
  });
</script>


</head>
<body>
<section class="py-5 bg-light"data-aos="flip-left"
     data-aos-easing="ease-out-cubic"
     data-aos-duration="2000" >
  <div class="container">
    <div class="row align-items-center" >
      
      <!-- Designer Image -->
      <div class="col-12 col-md-6 mb-4 mb-md-0 text-center" >
        <img src="<?=base_url('assets/images/designer.png')?>" 
             alt="Designer Studio" 
             class="img-fluid rounded shadow w-75" />
      </div>
      
      <!-- Text Content -->
      <div class="col-12 col-md-6 text-center text-md-start">
        <h1 class="fw-bold display-5">About the Designer</h1>
        <p class="lead text-muted mt-3">“Where passion meets precision.”</p>
      </div>

    </div>
  </div>
</section>
<section class="py-5 bg-white about-section">
  <div class="container">
    <h2 class="text-center fw-bold mb-4">The Journey of Elegance</h2>

    <div class="row justify-content-center">
      <div class="col-md-10">
        <p class="mb-3">
          Founded by <strong>Priya Deshmukh</strong>, <em>Élégance Studio</em> started as a dream to blend traditional Indian craftsmanship with modern aesthetics. With years of experience in couture design, each outfit tells a story of grace, power, and beauty.
        </p>

        <p class="mb-3">
           Priya holds a degree in Fashion Design from the National Institute of Fashion Technology (NIFT) and has worked with renowned designers across India. Her foundation lies in merging age-old embroidery techniques with contemporary silhouettes.
        </p>

        <p class="mb-0">
           Inspired by the richness of Indian textiles and global fashion movements, her collections reflect elegance, originality, and a deep respect for artisanal traditions. Every creation is a celebration of uniqueness and individuality.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="py-5 bg-light">
  <div class="container text-center">
    <h2 class="fw-bold mb-3">🌟 Our Philosophy</h2>
    <p class="lead text-muted mb-4">“Custom styles tailored to perfection.”</p>

    <div class="row justify-content-center">
      <div class="col-md-8">
        <ul class="list-unstyled">
          <li class="mb-2">💎 <strong>Craftsmanship</strong> – Every detail matters</li>
          <li class="mb-2">🧵 <strong>Quality</strong> – Fabrics that speak elegance</li>
          <li class="mb-2">👑 <strong>Elegance</strong> – Classic beauty with a modern soul</li>
        </ul>
      </div>
    </div>
  </div>
</section>
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">🏆 Milestones & Achievements</h2>
    
    <div class="row g-4">
      
      <!-- Awards -->
      <div class="col-md-4">
        <div class="p-4 border rounded shadow-sm h-100">
          <h5 class="fw-bold">🏆 Awards</h5>
          <ul class="list-unstyled mt-3">
            <li>• Best Emerging Designer - Vogue India (2023)</li>
            <li>• Excellence in Bridal Fashion - Femina (2022)</li>
            <li>• Young Designer Award - Indian Fashion Council (2021)</li>
          </ul>
        </div>
      </div>
      
      <!-- Fashion Shows -->
      <div class="col-md-4">
        <div class="p-4 border rounded shadow-sm h-100">
          <h5 class="fw-bold">👗 Fashion Shows</h5>
          <ul class="list-unstyled mt-3">
            <li>• Lakmé Fashion Week - Mumbai (2022)</li>
            <li>• India Couture Week - Delhi (2021)</li>
            <li>• Bridal Asia Showcase - Pune (2023)</li>
          </ul>
        </div>
      </div>
      
      <!-- Featured In -->
      <div class="col-md-4">
        <div class="p-4 border rounded shadow-sm h-100">
          <h5 class="fw-bold">📍 Featured In</h5>
          <ul class="list-unstyled mt-3">
            <li>• A Nagar – Designer Spotlight</li>
            <li>• pune – “Top 10 Modern Couturiers”</li>
            <li>•Nashik –“Power of Handmade Fashion”</li>
          </ul>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="py-5 bg-white"data-aos="flip-left">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">Meet the Team</h2>
    <div class="row text-center">

      <!-- Team Member 1 -->
      <div class="col-md-4 mb-4">
        <img src="https://randomuser.me/api/portraits/women/61.jpg" class="rounded-circle mb-3" width="120" height="120" alt="Designer">
        <h5 class="fw-semibold">Priya Deshmukh</h5>
        <p class="text-muted">Founder & Head Designer</p>
      </div>

      <!-- Team Member 2 -->
      <div class="col-md-4 mb-4">
        <img src="https://randomuser.me/api/portraits/men/41.jpg" class="rounded-circle mb-3" width="120" height="120" alt="Stylist">
        <h5 class="fw-semibold">Ankit Joshi</h5>
        <p class="text-muted">Senior Stylist</p>
      </div>

      <!-- Team Member 3 -->
      <div class="col-md-4 mb-4">
        <img src="https://randomuser.me/api/portraits/women/44.jpg" class="rounded-circle mb-3" width="120" height="120" alt="Tailor">
        <h5 class="fw-semibold">Sunita Rane</h5>
        <p class="text-muted">Master Tailor</p>
      </div>

    </div>
  </div>
</section>

<section class="py-5 bg-light text-center">
  <div class="container">
    <h2 class="fw-bold">Trusted by 2000+ Happy Clients</h2>
    <p class="lead text-muted mt-3">Serving fashion lovers across India and beyond – Dubai, London, New York.</p>

    <div class="row justify-content-center mt-4">
      <div class="col-auto"><img src="https://upload.wikimedia.org/wikipedia/commons/7/76/Vogue_logo.png" alt="Vogue" width="100"></div>
      <div class="col-auto"><img src="https://upload.wikimedia.org/wikipedia/commons/4/4e/Femina_India_logo.png" alt="Femina" width="100"></div>
      <div class="col-auto"><img src="https://upload.wikimedia.org/wikipedia/commons/6/6d/Elle_Magazine_Logo.svg" alt="Elle" width="100"></div>
    </div>
  </div>
</section>
<section class="py-5 text-center bg-dark text-white">
  <div class="container">
    <h2 class="fw-bold">Ready for Your Custom Look?</h2>
    <p class="lead mb-4">Let’s create a design that’s truly yours.</p>
    <a href="contact.html" class="btn btn-warning btn-lg">Book Your Custom Design</a>
  </div>
</section>

<section class="py-5 bg-white text-center">
  <div class="container">
    <h4 class="fw-bold mb-4">Explore More</h4>
    
    <div class="mb-3">
      <a href="<?=base_url('user/portfolio')?>" class="btn btn-outline-dark me-2">Gallery</a>
      <a href="<?=base_url('user/blog')?>" class="btn btn-outline-dark me-2">Blog</a>
    </div>

    <h5 class="mt-4">Follow Us</h5>
    <div>
      <a href="https://instagram.com/fashion_handle" class="me-3" target="_blank">
        <i class="fab fa-instagram fa-2x"></i>
      </a>
      <a href="https://facebook.com/" class="me-3" target="_blank">
        <i class="fab fa-facebook fa-2x"></i>
      </a>
     
      </a>
    </div>
  </div>
</section>







   
   
</body>
</html>