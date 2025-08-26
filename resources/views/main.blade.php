<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Carousel UI</title>
  <link rel="stylesheet" href="{{ asset('assets/styles.css') }}">
</head>
<body>
  <!-- Your HTML remains the same, but I've added the viewport meta tag above for proper scaling on mobile devices. -->
  <nav class="navbar">
    <div class="navbar-left">
      <button class="menu-btn" id="menuToggle" aria-label="Open menu">
        <span class="menu-bar"></span>
        <span class="menu-bar"></span>
        <span class="menu-bar"></span>
      </button>
    </div>
    <form class="search-bar" onsubmit="return false;">
      <input type="text" placeholder="recherche" aria-label="Search">
    </form>
    <div class="navbar-right">
      <select class="lang-select" aria-label="Select language">
        <option value="en">EN</option>
        <option value="fr">FR</option>
      </select>
      <a href="#contact" class="contact-btn">Contact</a>
    </div>
  </nav>
  <div class="navbar-line"></div>
  <div class="sidebar" id="sidebar">
    <button class="sidebar-close" id="sidebarClose" aria-label="Close sidebar">&larr;</button>
    <a href="{{ route('dashboard.topsat') }}">TOPSat</a>
    <a href="{{ route('dashboard.toplink') }}">TOPLink</a>
    <a href="{{ route('dashboard.topnet') }}">TOPNet</a>
  </div>
  <div class="sidebar-overlay" id="sidebarOverlay"></div>
  <main>
    <div class="carousel">
      <!-- Card 1 -->
      <div class="card" data-card="1">
        <a href="{{ route('dashboard.topnet') }}" class="card-link">
          <div class="card-title"><img src="{{ asset('assets/logo/TOPNet-Logo-300x110.png') }}" alt="TOPNet Logo" class="logo-img"></div>
          <div class="inner-card">
            <div class="product-img">
              <img src="{{ asset('assets/img/3.png') }}" alt="Product" class="slider-img active">
              <img src="{{ asset('assets/img/4.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/5.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/6.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/7.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/8.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/9.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/10.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/11.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/12.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/13.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/14.png') }}" alt="Product" class="slider-img">
            </div>
            <div class="dots">
              <span class="dot active"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
            </div>
          </div>
        </a>
      </div>
      <!-- Card 2 -->
      <div class="card" data-card="2">
        <a href="{{ route('dashboard.toplink') }}" class="card-link">
          <div class="card-title"><img src="{{ asset('assets/logo/TOPLink-Logo-300x110.png') }}" alt="TOPLink Logo" class="logo-img"></div>
          <div class="inner-card">
            <div class="product-img">
              <img src="{{ asset('assets/img/3.png') }}" alt="Product" class="slider-img active">
              <img src="{{ asset('assets/img/4.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/5.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/6.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/7.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/8.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/9.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/10.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/11.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/12.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/13.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/14.png') }}" alt="Product" class="slider-img">
            </div>
            <div class="dots">
              <span class="dot active"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
            </div>
          </div>
        </a>
      </div>
      <!-- Card 3 -->
      <div class="card" data-card="3">
        <a href="{{ route('dashboard.topsat') }}" class="card-link">
          <div class="card-title"><img src="{{ asset('assets/logo/TOPSat-Logo-300x110.png') }}" alt="TOPSat Logo" class="logo-img"></div>
          <div class="inner-card">
            <div class="product-img">
              <img src="{{ asset('assets/img/3.png') }}" alt="Product" class="slider-img active">
              <img src="{{ asset('assets/img/4.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/5.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/6.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/7.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/8.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/9.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/10.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/11.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/12.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/13.png') }}" alt="Product" class="slider-img">
              <img src="{{ asset('assets/img/14.png') }}" alt="Product" class="slider-img">
            </div>
            <div class="dots">
              <span class="dot active"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
            </div>
          </div>
        </a>
      </div>
    </div>
  </main>
  <footer>
    <div class="footer-line"></div>
    <div class="footer-content">
      <div class="footer-item"><span class="footer-icon">🌐</span> www.topnls.com</div>
      <div class="footer-item"><span class="footer-icon">📞</span> +212-6000000</div>
      <div class="footer-item"><span class="footer-icon">📍</span> Agadir, 80000 Maroc</div>
    </div>
  </footer>
  <script src="{{ asset('assets/script.js') }}"></script>
</body>
</html>