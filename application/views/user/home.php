<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artisan Collective | Premium Home Decor</title>
    <!-- Flickity for sliders -->
    <link rel="stylesheet" href="https://unpkg.com/flickity@2/dist/flickity.min.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Bootstrap JS (with Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

 <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

  
  <!-- Google Fonts (optional) -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/home.css') ?>">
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



 <!-- Slides -->
 <div id="fashionCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">

    <!-- Bridal Slide -->
<div class="carousel-item active">
  <img src="<?=base_url('assets/images/slider1.jpg')?>" 
       class="d-block w-100 full-slider-img" 
       alt="Bridal">
  <div class="carousel-caption text-start">
    <h3 class="text-light">Bridal Collection</h3>
    <a href="<?=base_url('user/bridal_collection')?>" class="btn btn-primary me-2 mt-2">View More</a>
  </div>
</div>


    <!-- Party Wear Slide -->
    <div class="carousel-item" >
     <img src="<?=base_url('assets/images/slider2.webp')?>" 
       class="d-block w-100 full-slider-img" 
       alt="Bridal">
  <div class="carousel-caption text-start">
    <h3 class="text-light">Party Wear</h3>
    <a href="<?=base_url('user/blog_red')?>" class="btn btn-primary me-2 mt-2">View More</a>
  </div>
    </div>

    <!-- Casual Fashion Slide -->
    <div class="carousel-item">
       <img src="<?=base_url('assets/images/slider3.jpg')?>" 
       class="d-block w-100 full-slider-img" 
       alt="Bridal">
  <div class="carousel-caption text-start">
    <h3 class="text-light">Casual Fashion</h3>
    <a href="#" class="btn btn-primary me-2 mt-2">View More</a>
  </div>
    </div>

  </div>

  <!-- Previous Button -->
  <button class="carousel-control-prev" type="button" data-bs-target="#fashionCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>

  <!-- Next Button -->
  <button class="carousel-control-next" type="button" data-bs-target="#fashionCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>


    <section class="py-5 bg-light" >
  <div class="container">
    <h2 class="text-center mb-4">Featured Collections</h2>
    <div class="row g-4"  data-aos="fade-right">

      <!-- Bridal Collection -->
      <div class="col-md-3 col-sm-6">
        <div class="card collection-card border-0">
          <div class="img-wrapper">
            <img src="<?=base_url('assets/images/slider1.jpg')?>" class="card-img-top" alt="Bridal">
            <div class="overlay">
              <a href="#" class="btn btn-light">Explore</a>
            </div>
          </div>
          <div class="card-body text-center">
            <h5 class="card-title">Bridal Collection</h5>
          </div>
          <a href="<?=base_url('user/bridal_collection')?>" class="btn btn-dark">Explore</a>

        </div>
      </div>

      <!-- Party Wear -->
      <div class="col-md-3 col-sm-6">
        <div class="card collection-card border-0">
          <div class="img-wrapper">
            <img src="<?=base_url('assets/images/feture.webp')?>" class="card-img-top" alt="Party Wear">
            <div class="overlay">
            </div>
          </div>
          <div class="card-body text-center">
            <h5 class="card-title">Party Wear</h5>
          </div>
          <a href="<?=base_url('user/blog_red')?>" class="btn btn-dark">Explore</a>

        </div>
      </div>

      <!-- Casual / Daily Wear -->
      <div class="col-md-3 col-sm-6">
        <div class="card collection-card border-0">
          <div class="img-wrapper">
            <img src="<?=base_url('assets/images/feture2.jpg')?>" class="card-img-top" alt="Casual">
            
          </div>
          <div class="card-body text-center">
            <h5 class="card-title">Casual / Daily Wear</h5>
          </div>
          <a href="<?=base_url('user/blog_red')?>" class="btn btn-dark">Explore</a>

        </div>
      </div>

      <!-- Festive / Designer -->
      <div class="col-md-3 col-sm-6">
        <div class="card collection-card border-0">
          <div class="img-wrapper">
            <img src="<?=base_url('assets/images/feture.webp')?>" class="card-img-top" alt="Festive">
            
          </div>
          <div class="card-body text-center">
            <h5 class="card-title">Festive / Designer</h5>
          </div>
          <a href="<?=base_url('user/blog_red')?>" class="btn btn-dark">Explore</a>

        </div>
      </div>

    </div>
  </div>
</section>


   <section class="py-5" >
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0"> New Arrivals / Latest Designs</h2>
      <a href="<?=base_url('user/blog_red')?>" class="btn btn-outline-primary">View All</a>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
      <div class="col-md-3">
        <select class="form-select">
          <option selected>Category</option>
          <option value="1">Bridal</option>
          <option value="2">Party Wear</option>
          <option value="3">Casual</option>
        </select>

      </div>
      <div class="col-md-3" >
        <select class="form-select">
          <option selected>Color</option>
          <option value="1">Red</option>
          <option value="2">Black</option>
          <option value="3">Pastel</option>
        </select>
      </div>
      <div class="col-md-3">
        <select class="form-select">
          <option selected>Size</option>
          <option value="1">S</option>
          <option value="2">M</option>
          <option value="3">L</option>
          <option value="4">XL</option>
        </select>
      </div>
    </div>

    <!-- Product Grid -->
    <div class="row g-4"  data-aos="fade-right">
      <!-- Product 1 -->
      <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm h-100">
          <img src="<?=base_url('assets/images/arrivels1.jpg')?>" class="card-img-top" alt="Dress 1">
          <div class="card-body text-center">
            <h6 class="card-title mb-1">Elegant Bridal Gown</h6>
            <p class="text-muted mb-0">₹12,999</p>
          </div>
        </div>
      </div>

      <!-- Product 2 -->
      <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm h-100">
          <img src="<?=base_url('assets/images/arrivels2.webp')?>" class="card-img-top" alt="Dress 2">
          <div class="card-body text-center">
            <h6 class="card-title mb-1">Designer Party Saree</h6>
            <p class="text-muted mb-0">₹5,499</p>
          </div>
        </div>
      </div>

      <!-- Product 3 -->
      <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm h-100">
          <img src="<?=base_url('assets/images/arrivels3.webp')?>" class="card-img-top" alt="Dress 3">
          <div class="card-body text-center">
            <h6 class="card-title mb-1">Casual Kurti</h6>
            <p class="text-muted mb-0">₹1,999</p>
          </div>
        </div>
      </div>

      <!-- Product 4 -->
      <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm h-100">
          <img src="<?=base_url('assets/images/arrivels4.webp')?>" class="card-img-top" alt="Dress 4">
          <div class="card-body text-center">
            <h6 class="card-title mb-1">Festive Salwar Suit</h6>
            <p class="text-muted mb-0">₹2,899</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5 bg-white border-top">
  <div class="container"  data-aos="flip-left">
    <div class="row align-items-center">
      
      <!-- Designer Photo -->
      <div class="col-md-5 mb-4 mb-md-0">
        <img src="<?=base_url('assets/images/designer.png')?>" 
             alt="Designer" class="img-fluid rounded shadow">
      </div>
      
      <!-- Text Content -->
      <div class="col-md-7" >
        <h2 class="mb-3">About the Designer</h2>
        <p class="mb-3">
          Meet <strong>Nataliya Naymark</strong>, the creative mind behind our signature styles.
           With a passion for timeless elegance and attention to detail, every piece in our collection is a blend of tradition and modern fashion.
            From bridal couture to everyday wear, Atish brings dreams to life—one stitch at a time.
        </p>
        
        <!-- Tagline -->
        <blockquote class="blockquote fst-italic">
          “Custom styles tailored to perfection”
        </blockquote>

        <!-- Button -->
        <a href="<?=base_url('user/about')?>" class="btn btn-outline-dark mt-3">Read Full Story</a>
      </div>
      
    </div>
  </div>
</section>
<section class="py-5 bg-white">
  <div class="container">
    <h2 class="text-center mb-4">Lookbook Gallery</h2>
    
    <div class="row g-3 gallery-grid" data-aos="flip-left">
      <div class="col-md-4 col-sm-6"> 
        <img src="<?=base_url('assets/images/look1.jpg')?>" class="img-fluid rounded shadow-sm">
      </div>
      <div class="col-md-4 col-sm-6">
        <img src="<?=base_url('assets/images/look2.jpg')?>" class="img-fluid rounded shadow-sm">
      </div>
      <div class="col-md-4 col-sm-6">
        <img src="<?=base_url('assets/images/look3.jpg')?>" class="img-fluid rounded shadow-sm">
      </div>
      <div class="col-md-4 col-sm-6">
        <img src="<?=base_url('assets/images/look4.avif')?>" class="img-fluid rounded shadow-sm">
      </div>
      <div class="col-md-4 col-sm-6">
        <img src="<?=base_url('assets/images/look5.webp')?>" class="img-fluid rounded shadow-sm">
      </div>
      <div class="col-md-4 col-sm-6">
        <img src="<?=base_url('assets/images/look6.jpg')?>" class="img-fluid rounded shadow-sm">
      </div>
    </div>

    <!-- Centered View Gallery Button -->
    <div class="text-center mt-4">
      <a href="<?=base_url('user/blog')?>" class="btn btn-dark px-4 py-2 rounded-pill">View Blog</a>
    </div>
  </div>
</section>

<section class="py-5 bg-light" data-aos="flip-up">
  <div class="container">
    <h2 class="text-center mb-5">What Our Clients Say</h2>

    <div class="row g-4">
      <!-- Testimonial 1 -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body text-center">
            <img src="<?=base_url('assets/images/65.jpg')?>" class="rounded-circle mb-3" width="80" height="80" alt="Client 1">
            <blockquote class="blockquote">
              <p>"Absolutely loved the collection! Great service and amazing quality."</p>
            </blockquote>
            <div class="text-warning mb-2">★★★★☆</div>
            <h6 class="fw-bold mb-0">Ritika Jain</h6>
            <small class="text-muted">Mumbai</small>
          </div>
        </div>
      </div>

      <!-- Testimonial 2 -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body text-center">
            <img src="<?=base_url('assets/images/38.jpg')?>" class="rounded-circle mb-3" width="80" height="80" alt="Client 2">
            <blockquote class="blockquote">
              <p>"The custom design exceeded expectations. Elegant & classy!"</p>
            </blockquote>
            <div class="text-warning mb-2">★★★★★</div>
            <h6 class="fw-bold mb-0">Amit Verma</h6>
            <small class="text-muted">Delhi</small>
          </div>
        </div>
      </div>

      <!-- Testimonial 3 -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body text-center">
            <img src="<?=base_url('assets/images/42.jpg')?>" class="rounded-circle mb-3" width="80" height="80" alt="Client 3">
            <blockquote class="blockquote">
              <p>"A wonderful experience. Got so many compliments on the dress!"</p>
            </blockquote>
            <div class="text-warning mb-2">★★★★☆</div>
            <h6 class="fw-bold mb-0">Sneha Patil</h6>
            <small class="text-muted">Pune</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="py-5 text-white" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1555529771-35a38c24e7f6?auto=format&fit=crop&w=1500&q=80') center/cover no-repeat;">
  <div class="container text-center">
    <h2 class="mb-3 display-5 fw-bold">🧵 Get Your Outfit Designed</h2>
    <p class="lead mb-4">Experience fashion that’s made just for you. Book a personal consultation with our designer today!</p>
    <a href="<?=base_url('user/inquiry')?>" class="btn btn-light btn-lg px-4 py-2 rounded-pill">Book Appointment</a>
  </div>
</section>

<section class="py-5 bg-light"  data-aos="fade-left"
     data-aos-anchor="#example-anchor"
     data-aos-offset="500"
     data-aos-duration="500">
  <div class="container text-center" >
    <h2 class="mb-3"> Follow Us on Instagram</h2>
    <p class="mb-4 text-muted">@fashion_handle</p>

    <div class="row g-3 justify-content-center">
      <!-- Fixed-size Instagram Images -->
      <div class="col-6 col-md-2">
        <img src="<?=base_url('assets/images/insta1.jpeg')?>" class="img-fluid rounded shadow-sm" style="width: 100%; height: 180px; object-fit: cover;" alt="Instagram 1">
      </div>
      <div class="col-6 col-md-2">
        <img src="<?=base_url('assets/images/insta2.jpeg')?>" class="img-fluid rounded shadow-sm" style="width: 100%; height: 180px; object-fit: cover;" alt="Instagram 2">
      </div>
      <div class="col-6 col-md-2">
        <img src="<?=base_url('assets/images/insta3.jpeg')?>" class="img-fluid rounded shadow-sm" style="width: 100%; height: 180px; object-fit: cover;" alt="Instagram 3">
      </div>
      <div class="col-6 col-md-2">
        <img src="<?=base_url('assets/images/insta4.jpeg')?>" class="img-fluid rounded shadow-sm" style="width: 100%; height: 180px; object-fit: cover;" alt="Instagram 4">
      </div>
      <div class="col-6 col-md-2">
        <img src="<?=base_url('assets/images/insta5.jpeg')?>" class="img-fluid rounded shadow-sm" style="width: 100%; height: 180px; object-fit: cover;" alt="Instagram 5">
      </div>
      <div class="col-6 col-md-2">
        <img src="<?=base_url('assets/images/insta6.jpeg')?>" class="img-fluid rounded shadow-sm" style="width: 100%; height: 180px; object-fit: cover;" alt="Instagram 6">
      </div>
    </div>

    <a href="https://instagram.com/fashion_handle" target="_blank" class="btn btn-dark mt-4 px-4 py-2 rounded-pill">
      Follow @fashion_handle
    </a>
  </div>
</section>

<section class="py-5" 
     data-aos-easing="ease-out-cubic"
     data-aos-duration="2000">
  <div class="container">
    <h2 class="text-center mb-5"> Latest Style Tips</h2>

    <div class="row g-4" data-aos="flip-left">
      
      <!-- Blog Post 1 -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <img src="<?=base_url('assets/images/style1.webp')?>" class="card-img-top" alt="Summer Trends">
          <div class="card-body">
            <h5 class="card-title">Top 5 Summer Fashion Trends</h5>
            <p class="card-text text-muted">Stay cool and stylish with these breezy, vibrant picks for the summer season.</p>
            <a href="#" class="btn btn-outline-dark btn-sm">Read More</a>
          </div>
        </div>
      </div>

      <!-- Blog Post 2 -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <img src="<?=base_url('assets/images/style2.jpeg')?>" class="card-img-top" alt="Winter Layering">
          <div class="card-body">
            <h5 class="card-title">Mastering Winter Layering</h5>
            <p class="card-text text-muted">Layer like a pro—discover how to mix comfort, warmth, and elegance.</p>
            <a href="#" class="btn btn-outline-dark btn-sm">Read More</a>
          </div>
        </div>
      </div>

      <!-- Blog Post 3 -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <img src="<?=base_url('assets/images/style3.jpeg')?>" class="card-img-top" alt="Office Look">
          <div class="card-body">
            <h5 class="card-title">Chic Office Looks for 2025</h5>
            <p class="card-text text-muted">Refresh your work wardrobe with these sharp, confident outfits.</p>
            <a href="#" class="btn btn-outline-dark btn-sm">Read More</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<section class="py-5 bg-dark text-white">
  <div class="container text-center">
    <h2 class="mb-3"> Get Style Updates & Exclusive Offers</h2>
    <p class="mb-4 text-muted">Subscribe to our newsletter and never miss a trend.</p>

    <form class="row justify-content-center g-2">
      <div class="col-sm-8 col-md-6">
        <input type="email" class="form-control form-control-lg rounded-pill" placeholder="Enter your email" required>
      </div>
      <div class="col-sm-4 col-md-2">
        <button type="submit" class="btn btn-light btn-lg w-100 rounded-pill">Subscribe</button>
      </div>
    </form>
  </div>
</section>






   

    <!-- Scripts -->
    <script src="https://unpkg.com/flickity@2/dist/flickity.pkgd.min.js"></script>
    <script>
    
     
        
    </script>
</body>
</html>