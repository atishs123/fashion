<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Custom Design | Fashion Point</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Material Design Icons -->
  <link href="https://cdn.materialdesignicons.com/7.2.96/css/materialdesignicons.min.css" rel="stylesheet">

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
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
    .section-title {
      font-size: 2rem;
      font-weight: bold;
      color: #E91E63;
      margin-bottom: 1rem;
    }
    .step-icon {
      font-size: 2.2rem;
      color: #E91E63;
    }
    .custom-section {
      padding: 50px 0;
    }
  </style>
</head>
<body>
<!-- 🧵 INTRODUCTION SECTION -->
<section class="py-5 bg-light">
  <div class="container text-center">
    <h2 class="section-title text-uppercase">🧵 Get Your Outfit Custom-Made</h2>
    <p class="lead mt-3">
      Dreaming of a one-of-a-kind outfit? Let us bring your vision to life!
    </p>
    <p class="text-muted">
      Whether it’s <strong>bridal, ethnic, western, or festive</strong> – we create made-to-measure outfits tailored just for you.
    </p>
  </div>
</section>

<!-- 📸 INSPIRATION / MOODBOARD SECTION -->
<section class="py-5">
  <div class="container" >
    <h3 class="text-center mb-4"> Your Inspiration, Our Craft</h3>
    <p class="text-center mb-5 text-muted">Browse some of our past custom creations and get inspired by celebrity looks, client designs, and creative sketches.</p>

    <!-- Carousel or Grid Gallery -->
    <div class="row g-4" data-aos="fade-up-right">
      <!-- Image 1 -->
      <div class="col-6 col-md-4 col-lg-3">
        <img src="<?=base_url('assets/images/custom5.webp')?>" class="img-fluid rounded shadow-sm" alt="Custom Outfit 1">
      </div>
      <!-- Image 2 -->
      <div class="col-6 col-md-4 col-lg-3">
        <img src="<?=base_url('assets/images/custon2.avif')?>" class="img-fluid rounded shadow-sm" alt="Custom Outfit 2">
      </div>
      <!-- Image 3 -->
      <div class="col-6 col-md-4 col-lg-3">
        <img src="<?=base_url('assets/images/custon3.jpg')?>" class="img-fluid rounded shadow-sm" alt="Custom Outfit 3">
      </div>
      <!-- Image 4 -->
      <div class="col-6 col-md-4 col-lg-3">
        <img src="<?=base_url('assets/images/custom4.jpg')?>" class="img-fluid rounded shadow-sm" alt="Custom Outfit 4">
      </div>
      <!-- Add more images as needed -->
    </div>
  </div> 
</section>

<!-- 🔄 How It Works Section -->
<section class="py-5" id="custom-process">
  <div class="container">
    <h2 class="text-center mb-4">How It Works</h2>
    <p class="text-center text-muted mb-5">From your idea to your dream outfit – our custom design journey.</p>

    <div class="row text-center g-4">

      <!-- Step 1 -->
      <div class="col-md-2 offset-md-1">
        <div class="p-3 border rounded shadow-sm h-100">
          <i class="fas fa-lightbulb fa-2x mb-2 text-primary"></i>
          <h6>1. Design Request</h6>
          <p class="text-muted small">Share your vision or inspiration with us.</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-2">
        <div class="p-3 border rounded shadow-sm h-100">
          <i class="fas fa-comments fa-2x mb-2 text-primary"></i>
          <h6>2. Consultation</h6>
          <p class="text-muted small">Discuss fabrics, budget & occasion via call or visit.</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-2">
        <div class="p-3 border rounded shadow-sm h-100">
          <i class="fas fa-pencil-ruler fa-2x mb-2 text-primary"></i>
          <h6>3. Sketch Approval</h6>
          <p class="text-muted small">We create a sketch. You approve or request changes.</p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-md-2">
        <div class="p-3 border rounded shadow-sm h-100">
          <i class="fas fa-cut fa-2x mb-2 text-primary"></i>
          <h6>4. Stitching</h6>
          <p class="text-muted small">Our artisans handcraft your outfit to perfection.</p>
        </div>
      </div>

      <!-- Step 5 -->
      <div class="col-md-2">
        <div class="p-3 border rounded shadow-sm h-100">
          <i class="fas fa-gift fa-2x mb-2 text-primary"></i>
          <h6>5. Delivery</h6>
          <p class="text-muted small">Your dream outfit is delivered at your doorstep.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 📬 Contact Form -->
<section class="bg-light py-5" id="contact-form">
  <div class="container">
    <h3 class="text-center mb-4">Book a Custom Design Appointment</h3>

    <form action="<?= base_url('contact/submit') ?>" method="post" class="row g-3">
      <div class="col-md-6">
        <input type="text" name="name" class="form-control" placeholder="Your Name" required>
      </div>
      <div class="col-md-6">
        <input type="email" name="email" class="form-control" placeholder="Your Email" required>
      </div>
      <div class="col-12">
        <textarea name="message" rows="4" class="form-control" placeholder="Tell us about your design idea..." required></textarea>
      </div>
      <div class="col-12 text-center">
        <button type="submit" class="btn btn-dark px-4">Submit</button>
      </div>
    </form>
  </div> 
</section>


  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
