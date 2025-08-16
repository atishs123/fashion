
  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Google Fonts (optional) -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/blog_red') ?>">
    <!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
 <!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">




<section class="py-5 bg-light">
  <style>
    .product-card .card-img-top {
      height: 280px;
      object-fit: cover;
    }

    .product-card .quick-view-overlay {
      background: rgba(0, 0, 0, 0.4);
      opacity: 0;
      transition: opacity 0.3s;
    }

    .product-card .quick-view-overlay:hover {
      opacity: 1 !important;
    }

    @media (max-width: 576px) {
      .product-card .card-img-top {
        height: 200px;
      }
    }
  </style>
  
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 1000, // animation duration in ms
    once: true      // whether animation should happen only once
  });
</script>

  <div class="container" >
    <h2 class="fw-bold text-center mb-4">Party Wear Collection</h2>
    <div class="row g-4">

      <!-- Product Card 1 -->
      <div class="col-sm-6 col-md-4 col-lg-3" data-aos="flip-left">
        <div class="card product-card position-relative h-100 border-0 shadow-sm">
          <div class="position-relative overflow-hidden">
            <img src="https://pratapsons.com/cdn/shop/files/P-2435_2_copy.jpg?v=1738435015" class="card-img-top" alt="Sequin Embellished Gown">
            <div class="quick-view-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
            </div>
          </div>
          <div class="card-body text-center">
            <h6 class="fw-bold">Sequin Embellished Gown</h6>
            <p class="mb-1">
              <span class="text-danger fw-bold">₹4,499</span>
              <del class="text-muted ms-2">₹5,999</del>
            </p>
            <p class="small text-muted">Category: Gown | Color: Navy Blue</p>
          </div>
        </div>
      </div>

      <!-- Product Card 2 -->
      <div class="col-sm-6 col-md-4 col-lg-3" data-aos="flip-left">
        <div class="card product-card position-relative h-100 border-0 shadow-sm">
          <div class="position-relative overflow-hidden">
            <img src="https://poojapeshoria.com/cdn/shop/files/IMG_9670.jpg?v=1748583752" class="card-img-top" alt="Shimmer Crop Top & Skirt Set">
            <div class="quick-view-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
            </div>
          </div>
          <div class="card-body text-center">
            <h6 class="fw-bold">Shimmer Crop Top & Skirt Set</h6>
            <p class="mb-1">
              <span class="text-danger fw-bold">₹3,299</span>
              <del class="text-muted ms-2">₹4,499</del>
            </p>
            <p class="small text-muted">Category: Co-Ord Set | Color: Rose Gold</p>
          </div>
        </div>
      </div>

      <!-- Product Card 3 -->
      <div class="col-sm-6 col-md-4 col-lg-3" data-aos="flip-left">
        <div class="card product-card position-relative h-100 border-0 shadow-sm">
          <div class="position-relative overflow-hidden">
            <img src="https://m.media-amazon.com/images/I/51EHgazfxHL._UY1100_.jpg" class="card-img-top" alt="One Shoulder Party Dress">
            <div class="quick-view-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
            </div>
          </div>
          <div class="card-body text-center">
            <h6 class="fw-bold">One Shoulder Party Dress</h6>
            <p class="mb-1">
              <span class="text-danger fw-bold">₹2,899</span>
              <del class="text-muted ms-2">₹3,799</del>
            </p>
            <p class="small text-muted">Category: Dress | Color: Black</p>
          </div>
        </div>
      </div>

      <!-- Product Card 4 -->
      <div class="col-sm-6 col-md-4 col-lg-3"  data-aos="flip-left">
        <div class="card product-card position-relative h-100 border-0 shadow-sm">
          <div class="position-relative overflow-hidden">
            <img src="https://m.media-amazon.com/images/I/71owalEhYAL._UY1100_.jpg" class="card-img-top" alt="Metallic A-Line Dress">
            <div class="quick-view-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
            </div>
          </div>
          <div class="card-body text-center">
            <h6 class="fw-bold">Metallic A-Line Dress</h6>
            <p class="mb-1">
              <span class="text-danger fw-bold">₹3,699</span>
              <del class="text-muted ms-2">₹4,899</del>
            </p>
            <p class="small text-muted">Category: Dress | Color: Silver</p>
          </div>
        </div>
      </div>





      <!-- Product Card 1 -->
  <div class="col-sm-6 col-md-4 col-lg-3" data-aos="flip-left">
    <div class="card product-card position-relative h-100 border-0 shadow-sm">
      <div class="position-relative overflow-hidden">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQKLwb3OX4OdnSe6_60Zw8Gb63ywNVXhvmr2A&s" class="card-img-top" alt="Sequin Embellished Gown">
      </div>
      <div class="card-body text-center">
        <h6 class="fw-bold">Sequin Embellished Gown</h6>
        <p class="mb-1"><span class="text-danger fw-bold">₹4,499</span> <del class="text-muted ms-2">₹5,999</del></p>
        <p class="small text-muted">Category: Gown | Color: Navy Blue</p>
      </div>
    </div>
  </div>

  <!-- Product Card 2 -->
  <div class="col-sm-6 col-md-4 col-lg-3" data-aos="flip-left">
    <div class="card product-card position-relative h-100 border-0 shadow-sm">
      <div class="position-relative overflow-hidden">
        <img src="https://anayadesignerstudio.com/cdn/shop/files/Designer-Sequin-Crop-Top-Skirt-Party-Wear-For-Wedding.jpg?v=1714619293" class="card-img-top" alt="Shimmer Crop Top & Skirt">
      </div>
      <div class="card-body text-center">
        <h6 class="fw-bold">Shimmer Crop Top & Skirt</h6>
        <p class="mb-1"><span class="text-danger fw-bold">₹3,299</span> <del class="text-muted ms-2">₹4,499</del></p>
        <p class="small text-muted">Category: Co-Ord Set | Color: Rose Gold</p>
      </div>
    </div>
  </div>

  <!-- Product Card 3 -->
  <div class="col-sm-6 col-md-4 col-lg-3" data-aos="flip-left">
    <div class="card product-card position-relative h-100 border-0 shadow-sm">
      <div class="position-relative overflow-hidden">
        <img src="https://assets.ajio.com/medias/sys_master/root/20240625/LuEz/667ab2cf6f60443f31a41917/-473Wx593H-467003619-burgundy-MODEL.jpg" class="card-img-top" alt="One Shoulder Party Dress">
      </div>
      <div class="card-body text-center">
        <h6 class="fw-bold">One Shoulder Party Dress</h6>
        <p class="mb-1"><span class="text-danger fw-bold">₹2,899</span> <del class="text-muted ms-2">₹3,799</del></p>
        <p class="small text-muted">Category: Dress | Color: Black</p>
      </div>
    </div>
  </div>

  <!-- Product Card 4 -->
  <div class="col-sm-6 col-md-4 col-lg-3"  data-aos="flip-left">
    <div class="card product-card position-relative h-100 border-0 shadow-sm">
      <div class="position-relative overflow-hidden">
        <img src="https://cdn-5.stacees.co.uk/uploads/2024/12/26/2024122621125595283_S8487P.jpg" class="card-img-top" alt="Metallic A-Line Dress">
      </div>
      <div class="card-body text-center">
        <h6 class="fw-bold">Metallic A-Line Dress</h6>
        <p class="mb-1"><span class="text-danger fw-bold">₹3,699</span> <del class="text-muted ms-2">₹4,899</del></p>
        <p class="small text-muted">Category: Dress | Color: Silver</p>
      </div>
    </div>
  </div>

  <!-- Product Card 5 -->
  <div class="col-sm-6 col-md-4 col-lg-3" data-aos="flip-left">
    <div class="card product-card position-relative h-100 border-0 shadow-sm">
      <div class="position-relative overflow-hidden">
        <img src="https://img.perniaspopupshop.com/catalog/product/b/a/BAYRC102309_1.jpg?impolicy=detailimageprod" class="card-img-top" alt="Embellished Net Dress">
      </div>
      <div class="card-body text-center">
        <h6 class="fw-bold">Embellished Net Dress</h6>
        <p class="mb-1"><span class="text-danger fw-bold">₹3,299</span> <del class="text-muted ms-2">₹4,299</del></p>
        <p class="small text-muted">Category: Dress | Color: Lavender</p>
      </div>
    </div>
  </div>

  <!-- Product Card 6 -->
  <div class="col-sm-6 col-md-4 col-lg-3" data-aos="flip-left">
    <div class="card product-card position-relative h-100 border-0 shadow-sm">
      <div class="position-relative overflow-hidden">
        <img src="https://brownliving.in/cdn/shop/products/primrose-elegant-evening-dress-verified-sustainable-products-on-brown-living-782242.jpg?v=1736019077" class="card-img-top" alt="Stylish Evening Gown">
      </div>
      <div class="card-body text-center">
        <h6 class="fw-bold">Stylish Evening Gown</h6>
        <p class="mb-1"><span class="text-danger fw-bold">₹4,799</span> <del class="text-muted ms-2">₹6,299</del></p>
        <p class="small text-muted">Category: Gown | Color: Wine</p>
      </div>
    </div>
  </div>

  <!-- Product Card 7 -->
  <div class="col-sm-6 col-md-4 col-lg-3" data-aos="flip-left">
    <div class="card product-card position-relative h-100 border-0 shadow-sm">
      <div class="position-relative overflow-hidden">
        <img src="https://m.media-amazon.com/images/I/91ObpppMb3L._UY1100_.jpg" class="card-img-top" alt="Lace Bodycon Dress">
      </div>
      <div class="card-body text-center">
        <h6 class="fw-bold">Lace Bodycon Dress</h6>
        <p class="mb-1"><span class="text-danger fw-bold">₹2,499</span> <del class="text-muted ms-2">₹3,199</del></p>
        <p class="small text-muted">Category: Dress | Color: Cream</p>
      </div>
    </div>
  </div>

  <!-- Product Card 8 -->
  <div class="col-sm-6 col-md-4 col-lg-3" data-aos="flip-left">
    <div class="card product-card position-relative h-100 border-0 shadow-sm">
      <div class="position-relative overflow-hidden">
        <img src="https://www.teasemyvelvetbody.com/cdn/shop/files/Layered_Dress.jpg?v=1734762367" class="card-img-top" alt="Ruffle Layered Dress">
      </div>
      <div class="card-body text-center">
        <h6 class="fw-bold">Ruffle Layered Dress</h6>
        <p class="mb-1"><span class="text-danger fw-bold">₹3,099</span> <del class="text-muted ms-2">₹4,299</del></p>
        <p class="small text-muted">Category: Dress | Color: Peach</p>
      </div>
    </div>
  </div>

  <!-- Product Card 9 -->
  <div class="col-sm-6 col-md-4 col-lg-3" data-aos="flip-left">
    <div class="card product-card position-relative h-100 border-0 shadow-sm">
      <div class="position-relative overflow-hidden">
        <img src="https://assets.myntassets.com/w_412,q_60,dpr_2,fl_progressive/assets/images/29084096/2024/4/20/242f9630-0022-4dc0-a58a-dfb34689da741713593212245AmbraeeFloralPrintFitFlareMaxiDress1.jpg" class="card-img-top" alt="Floral Fit & Flare Dress">
      </div>
      <div class="card-body text-center">
        <h6 class="fw-bold">Floral Fit & Flare Dress</h6>
        <p class="mb-1"><span class="text-danger fw-bold">₹2,999</span> <del class="text-muted ms-2">₹3,799</del></p>
        <p class="small text-muted">Category: Dress | Color: Pastel Blue</p>
      </div>
    </div>
  </div> <a href="<?=base_url('user/home')?>" class="btn btn-primary"><<<<<<<<<< Back</a>

    </div>
    
  </div>
</section>
  
