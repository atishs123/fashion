<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Fashion</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link rel="stylesheet" href="<?= base_url('assets/css/navbar.css') ?>" />

  <style>
    /* Toggle effect */
    .mobile-menu {
      position: fixed;
      top: 0;
      right: -100%;
      width: 80%;
      height: 100%;
      background: #fff;
      z-index: 1000;
      transition: right 0.3s ease;
      box-shadow: -2px 0 10px rgba(0,0,0,0.2);
      padding: 20px;
    }

    .mobile-menu.open {
      right: 0;
    }

    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.5);
      display: none;
      z-index: 999;
    }

    .overlay.active {
      display: block;
    }

    .mobile-menu-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .custom-cursor {
      position: fixed;
      width: 12px;
      height: 12px;
      background: var(--primary);
      border-radius: 50%;
      pointer-events: none;
      mix-blend-mode: difference;
      z-index: 9999;
    }

    .particle {
      position: fixed;
      width: 8px;
      height: 8px;
      border-radius: 50%;
      opacity: 0.6;
      pointer-events: none;
      animation: fly 0.8s ease-out forwards;
      z-index: 9999;
    }

    @keyframes fly {
      to {
        transform: translate(var(--dx), var(--dy)) scale(0);
        opacity: 0;
      }
    }
  </style>
</head>

<body>
  <header id="header">
    <div class="container header-container">
      <a href="#" class="logo">
        <img src="<?=base_url('assets/images/fashion11.png')?>" alt="logo"/>
      </a>
      <nav>
        <ul class="desktop-nav">
          <li><a href="<?=base_url('user/home')?>">Home</a></li>
          <li><a href="<?=base_url('user/about')?>">About Us</a></li>
          <li><a href="<?=base_url('user/portfolio')?>">Portfolio</a></li>
          <li><a href="<?=base_url('user/custom_design')?>">Custom Design</a></li>
          <li><a href="<?=base_url('user/blog')?>">Blog</a></li>
          <li><a href="<?=base_url('user/inquiry')?>">Inquiry</a></li>
        </ul>
        <div class="auth-buttons">
          <a href="<?=base_url('user/login')?>" class="btn-login">Login</a>
        </div>
      </nav>
      <div class="mobile-menu-btn" id="mobileMenuBtn">
        <i class="fas fa-bars"></i>
      </div>
    </div>
  </header>

  <!-- Mobile Menu -->
  <div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu-header">
      <a href="#" class="logo">
        <img src="<?=base_url('assets/images/fashion11.png')?>" alt="logo" style="max-width: 120px;" />
      </a>
      <div class="close-menu" id="closeMenu">
        <i class="fas fa-times"></i>
      </div>
    </div>
    <ul class="mobile-nav">
      <li><a href="<?=base_url('user/home')?>">Home</a></li>
      <li><a href="<?=base_url('user/about')?>">About Us</a></li>
      <li><a href="<?=base_url('user/portfolio')?>">Portfolio</a></li>
      <li><a href="<?=base_url('user/custom_design')?>">Custom Design</a></li>
      <li><a href="<?=base_url('user/blog')?>">Blog</a></li>
      <li><a href="<?=base_url('user/inquiry')?>">Inquiry</a></li>
    </ul>
    <div class="mobile-auth-buttons">
      <a href="<?=base_url('user/login')?>" class="btn-login">Login</a>
      <a href="<?=base_url('user/signup')?>" class="btn-signup">Sign Up</a>
    </div>
  </div>

  <div class="overlay" id="overlay"></div>  

  <!-- Page Content -->
  <main style="margin-top: 30px; padding: 20px;"></main>

  <!-- Mobile Menu Script -->
  <script>
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const closeMenu = document.getElementById('closeMenu');
    const overlay = document.getElementById('overlay');

    mobileMenuBtn.addEventListener('click', () => {
      mobileMenu.classList.add('open');
      overlay.classList.add('active');
    });

    closeMenu.addEventListener('click', () => {
      mobileMenu.classList.remove('open');
      overlay.classList.remove('active');
    });

    overlay.addEventListener('click', () => {
      mobileMenu.classList.remove('open');
      overlay.classList.remove('active');
    });
  </script>

  <!-- Cursor & Particle Animation -->
  <div class="custom-cursor"></div>
  <script>
    const cursor = document.querySelector('.custom-cursor');
    const colors = [
      getComputedStyle(document.documentElement).getPropertyValue('--primary').trim() || '#e91e63',
      getComputedStyle(document.documentElement).getPropertyValue('--secondary').trim() || '#ff9800',
      getComputedStyle(document.documentElement).getPropertyValue('--accent').trim() || '#3f51b5',
      getComputedStyle(document.documentElement).getPropertyValue('--gray-light').trim() || '#e0e0e0'
    ];

    document.addEventListener('mousemove', (e) => {
      cursor.style.left = `${e.clientX}px`;
      cursor.style.top = `${e.clientY}px`;

      for (let i = 0; i < 4; i++) {
        const particle = document.createElement('div');
        particle.classList.add('particle');
        particle.style.left = `${e.clientX}px`;
        particle.style.top = `${e.clientY}px`;
        particle.style.background = colors[Math.floor(Math.random() * colors.length)];
        const dx = (Math.random() - 0.5) * 100 + 'px';
        const dy = (Math.random() - 0.5) * 100 + 'px';
        particle.style.setProperty('--dx', dx);
        particle.style.setProperty('--dy', dy);
        document.body.appendChild(particle);
        setTimeout(() => {
          particle.remove();
        }, 800);
      }
    });
  </script>
</body>
</html>
