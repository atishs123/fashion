<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Elena Fashion | Footer</title>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary: #111111;
      --light: #ffffff;
      --accent: #e91e63;
      --secondary: #fdd835;
    }

    body {
      margin: 0;
      font-family: 'Playfair Display', serif;
      background-color: #f5f5f5;
    }

    footer.elena-footer {
      background-color: var(--primary);
      color: var(--light);
      padding: 60px 0 30px;
      margin-top: 60px;
    }

    .elena-footer-container {
      width: 90%;
      max-width: 1200px;
      margin: auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 40px;
    }

    .elena-footer-about img {
      height: 80px;
      margin-bottom: 20px;
      border-radius: 12px;
    }

    .elena-footer-about p,
    .elena-footer-contact p,
    .elena-footer-newsletter p {
      font-size: 0.95rem;
      line-height: 1.6;
      opacity: 0.85;
    }

    .elena-social-links {
      margin-top: 15px;
      display: flex;
      gap: 12px;
    }

    .elena-social-links a {
      color: var(--light);
      width: 38px;
      height: 38px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      background-color: rgba(255,255,255,0.1);
      transition: all 0.3s ease;
    }

    .elena-social-links a:hover {
      background-color: var(--accent);
      color: #fff;
      transform: translateY(-3px);
    }

    .elena-footer-heading {
      font-size: 1.2rem;
      margin-bottom: 20px;
      font-weight: 600;
      position: relative;
      padding-bottom: 10px;
    }

    .elena-footer-heading::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 40px;
      height: 2px;
      background-color: var(--accent);
    }

    .elena-footer-links {
      list-style: none;
      padding: 0;
    }

    .elena-footer-links li {
      margin-bottom: 10px;
    }

    .elena-footer-links a {
      text-decoration: none;
      color: var(--light);
      opacity: 0.8;
      transition: all 0.3s ease;
    }

    .elena-footer-links a:hover {
      opacity: 1;
      padding-left: 5px;
      color: var(--secondary);
    }

    .elena-footer-contact p {
      display: flex;
      align-items: flex-start;
    }

    .elena-footer-contact i {
      margin-right: 10px;
      color: var(--secondary);
      font-size: 1rem;
      margin-top: 5px;
    }

    .elena-newsletter-input {
      width: 100%;
      padding: 12px;
      background-color: rgba(255,255,255,0.1);
      border: none;
      border-radius: 4px;
      color: var(--light);
      margin-bottom: 10px;
    }

    .elena-newsletter-input::placeholder {
      color: rgba(255,255,255,0.6);
    }

    .elena-newsletter-btn {
      background-color: var(--accent);
      border: none;
      padding: 10px 20px;
      border-radius: 4px;
      color: #fff;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s ease;
    }

    .elena-newsletter-btn:hover {
      background-color: var(--secondary);
      color: #000;
    }

    .elena-footer-bottom {
      text-align: center;
      margin-top: 40px;
      padding-top: 30px;
      border-top: 1px solid rgba(255,255,255,0.1);
      font-size: 0.9rem;
      opacity: 0.7;
    }

    @media (max-width: 768px) {
      .elena-footer-container {
        grid-template-columns: 1fr;
        gap: 30px;
      }
    }
  </style>
</head>
<body>

  <footer class="elena-footer">
    <div class="elena-footer-container">

      <!-- About + Logo -->
      <div class="elena-footer-about">
        <img src="<?= base_url('assets/images/fashion11.png') ?>" alt=" Fashion Logo">
        <p>Elevating your style with timeless elegance and contemporary designs since 2010. Our passion is to bring you the finest fashion experience.</p>
        <div class="elena-social-links">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-pinterest-p"></i></a>
          <a href="#"><i class="fab fa-youtube"></i></a>
        </div>
      </div>

      <!-- Quick Links -->
      <div>
        <h3 class="elena-footer-heading">Quick Links</h3>
        <ul class="elena-footer-links">
          <li><a href="<?= base_url('user/home') ?>">Home</a></li>
          <li><a href="<?= base_url('user/about') ?>">About Us</a></li>
          <li><a href="<?= base_url('user/portfolio') ?>">Portfolio</a></li>
          <li><a href="<?= base_url('user/custom_design') ?>">Custom Design </a></li>
          <li><a href="<?= base_url('user/blog') ?>">Blog</a></li>
          <li><a href="<?= base_url('user/inquiry') ?>">Contact</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="elena-footer-contact">
        <h3 class="elena-footer-heading">Contact Us</h3>
        <p><i class="fas fa-map-marker-alt"></i>123 Fashion Avenue, New York, NY 10001</p>
        <p><i class="fas fa-phone"></i>9699937729</p>
        <p><i class="fas fa-envelope"></i>atishshinde@gmail.com</p>
        <p><i class="fas fa-clock"></i>Mon–Fri: 9AM – 6PM</p>
      </div>

      <!-- Newsletter -->
      <div class="elena-footer-newsletter">
        <h3 class="elena-footer-heading">Newsletter</h3>
        <p>Subscribe to our newsletter for the latest collections, exclusive offers, and style tips.</p>
        <form>
          <input type="email" class="elena-newsletter-input" placeholder="Your email address" required>
          <button type="submit" class="elena-newsletter-btn">Subscribe</button>
        </form>
      </div>
    </div>

    <!-- Bottom -->
    <div class="elena-footer-bottom">
      <p>&copy; 2025 Elena Fashion. All Rights Reserved. |
        <a href="#" style="color: var(--secondary); text-decoration: none;">Privacy Policy</a> |
        <a href="#" style="color: var(--secondary); text-decoration: none;">Terms of Service</a>
      </p>
    </div>
  </footer>

</body>
</html>
