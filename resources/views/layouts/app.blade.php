<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Welcome to BSF Group')</title>

  <!-- Favicon (?v= bumps whenever the icon changes so browsers refetch it) -->
  <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2" />
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2" />
  <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v=2" />

  <!-- Bootstrap 5 CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <!-- Bootstrap Icons -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    rel="stylesheet"
  />
  <!-- Google Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap"
    rel="stylesheet"
  />

  @stack('styles')

  <!-- Custom CSS -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>
<body>

  <!-- ============ NAVBAR ============ -->
  <nav class="navbar sticky-top py-3">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
        @if ($siteSetting->logo_url)
          <img src="{{ $siteSetting->logo_url }}" alt="BSFGroup" class="brand-logo" />
        @else
          <i class="bi bi-suit-spade-fill text-primary fs-3"></i>
          <span class="brand-text">
            BSFGroup
            <small class="d-block">PLAY. WIN. REPEAT.</small>
          </span>
        @endif
      </a>

      <!-- Desktop (≥992px): three buttons, no centre nav links -->
      <div class="nav-actions d-none d-lg-flex gap-2">
        <a href="{{ route('home') }}" class="btn {{ request()->routeIs('home') ? 'btn-primary' : 'btn-outline-primary' }} px-4 fw-semibold">Home</a>
        <a href="{{ route('services') }}" class="btn {{ request()->routeIs('services') ? 'btn-primary' : 'btn-outline-primary' }} px-4 fw-semibold">Services</a>
        <a href="{{ route('keywords') }}" class="btn {{ request()->routeIs('keywords') ? 'btn-primary' : 'btn-outline-primary' }} px-4 fw-semibold">Key Words</a>
      </div>

      <!-- Tablet / mobile (<992px): opens the side drawer -->
      <button
        class="navbar-toggler wz-burger d-lg-none"
        type="button"
        data-bs-toggle="offcanvas"
        data-bs-target="#sideMenu"
        aria-controls="sideMenu"
        aria-label="Open menu"
      >
        <span></span><span></span><span></span>
      </button>
    </div>
  </nav>

  <!-- ============ SIDE MENU (tablet / mobile drawer) ============ -->
  <div
    class="offcanvas offcanvas-end wz-drawer"
    tabindex="-1"
    id="sideMenu"
    aria-labelledby="sideMenuLabel"
  >
    <div class="offcanvas-header">
      <a class="navbar-brand d-flex align-items-center gap-2 text-white" href="{{ route('home') }}" id="sideMenuLabel">
        @if ($siteSetting->logo_url)
          <img src="{{ $siteSetting->logo_url }}" alt="BSFGroup" class="brand-logo" />
        @else
          <i class="bi bi-suit-spade-fill fs-3"></i>
          <span class="fs-5 fw-bold">BSFGroup</span>
        @endif
      </a>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
      <p class="drawer-eyebrow">Menu</p>
      <div class="d-grid gap-3">
        <a href="{{ route('home') }}" class="btn {{ request()->routeIs('home') ? 'btn-primary' : 'btn-outline-primary' }} btn-lg fw-semibold" data-bs-dismiss="offcanvas">Home</a>
        <a href="{{ route('services') }}" class="btn {{ request()->routeIs('services') ? 'btn-primary' : 'btn-outline-primary' }} btn-lg fw-semibold" data-bs-dismiss="offcanvas">Services</a>
        <a href="{{ route('keywords') }}" class="btn {{ request()->routeIs('keywords') ? 'btn-primary' : 'btn-outline-primary' }} btn-lg fw-semibold" data-bs-dismiss="offcanvas">Key Words</a>
      </div>
      <div class="drawer-footer mt-auto">
        <div class="d-flex gap-2">
          <a href="#" class="social-link" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="social-link" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" class="social-link" aria-label="X"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="social-link" aria-label="Telegram"><i class="bi bi-telegram"></i></a>
        </div>
        <p class="small mb-0 mt-3">Play responsibly — 18+ only.</p>
      </div>
    </div>
  </div>

  <!-- ============ MARQUEE (shared — shows on every page) ============ -->
  @if (isset($marquees) && $marquees->isNotEmpty())
    <section class="marquee-section text-white" data-reveal>
      <marquee>
        @foreach ($marquees as $marquee)
          <span class="text-white fw-600">{{ $marquee->text }}</span>
          @unless ($loop->last)
            <span class="mx-4 text-gold">&bull;</span>
          @endunless
        @endforeach
      </marquee>
    </section>
  @endif

  @yield('content')

  <!-- ============ FOOTER ============ -->
  <footer class="site-footer py-3">
    <div class="container">
      <div class="row g-4 d-none">
        <div class="col-lg-4">
          <a class="navbar-brand d-flex align-items-center gap-2 text-white mb-3" href="{{ route('home') }}">
            @if ($siteSetting->logo_url)
              <img src="{{ $siteSetting->logo_url }}" alt="BSFGroup" class="brand-logo" />
            @else
              <i class="bi bi-suit-spade-fill fs-3"></i>
              <span class="fs-4 fw-bold">BSFGroup</span>
            @endif
          </a>
          <p>India's most trusted online gaming platform. Play responsibly — 18+ only.</p>
          <div class="d-flex gap-2">
            <a href="#" class="social-link" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
            <a href="#" class="social-link" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
            <a href="#" class="social-link" aria-label="X"><i class="bi bi-twitter-x"></i></a>
            <a href="#" class="social-link" aria-label="Telegram"><i class="bi bi-telegram"></i></a>
          </div>
        </div>
        <div class="col-6 col-lg-2">
          <h6 class="text-white text-uppercase mb-3">Games</h6>
          <ul class="list-unstyled d-grid gap-2">
            <li><a href="#" class="footer-link">Live Casino</a></li>
            <li><a href="#" class="footer-link">Slots</a></li>
            <li><a href="#" class="footer-link">Sports</a></li>
            <li><a href="#" class="footer-link">Esports</a></li>
          </ul>
        </div>
        <div class="col-6 col-lg-2">
          <h6 class="text-white text-uppercase mb-3">Company</h6>
          <ul class="list-unstyled d-grid gap-2">
            <li><a href="{{ route('home') }}" class="footer-link">Home</a></li>
            <li><a href="{{ route('services') }}" class="footer-link">Services</a></li>
            <li><a href="{{ route('keywords') }}" class="footer-link">Key Words</a></li>
            <li><a href="#" class="footer-link">Contact</a></li>
          </ul>
        </div>
        <div class="col-lg-4">
          <h6 class="text-white text-uppercase mb-3">Stay Updated</h6>
          <p>Get the latest offers straight to your inbox.</p>
          <form class="d-flex gap-2" onsubmit="return false;">
            <input type="email" class="form-control" placeholder="Enter your email" />
            <button class="btn btn-primary px-3">Subscribe</button>
          </form>
        </div>
      </div>
      <hr class="my-4 d-none" style="border-color: rgba(255, 255, 255, 0.12)" />
      <p class="text-center mb-0 small">© 2026 BSFGroup. All rights reserved. Play responsibly.</p>
    </div>
  </footer>

  <!-- Bootstrap 5 JS Bundle (navbar collapse, dropdowns) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  @stack('scripts')

  <!-- Custom JS -->
  <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
