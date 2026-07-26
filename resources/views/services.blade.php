@extends('layouts.app')

@section('title', 'BSF Group — Our Services')

@section('content')

  <!-- ============ SERVICES HERO ============ -->
  <section class="services-hero services-hero--compact text-white">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-6">
          <span class="hero-pill">OUR SERVICES</span>
          <h1 class="services-hero-title">
            PREMIUM GAMING <br />
            <span class="text-gradient">SERVICES FOR YOU</span>
          </h1>
          <p class="services-hero-lead">
            We provide a world-class online gaming experience with secure
            platform, exciting offers &amp; 24/7 support.
          </p>
        </div>
        <div class="col-lg-6 text-center">
          <div class="services-hero-visual">
            <i class="bi bi-suit-spade-fill card-icon card-icon-1"></i>
            <i class="bi bi-suit-heart-fill card-icon card-icon-2"></i>
            <i class="bi bi-gift-fill card-icon card-icon-3"></i>
            <i class="bi bi-bullseye card-icon card-icon-4"></i>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ BREADCRUMB ============ -->
  <div class="breadcrumb-bar">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 py-2">
          <li class="breadcrumb-item">
            <a href="{{ route('home') }}"><i class="bi bi-house-door-fill"></i> Home</a>
          </li>
          <li class="breadcrumb-item active" aria-current="page">Services</li>
        </ol>
      </nav>
    </div>
  </div>

  <!-- ============ SERVICES GRID ============ -->
  <section class="py-5 services-section">
    <div class="container">
      <div class="text-center mb-5" data-reveal>
        <span class="section-eyebrow">What We Offer</span>
        <h2 class="section-title mb-2">OUR SERVICES</h2>
        <div class="title-divider mb-3"></div>
        <p class="text-muted mb-0">
          Explore the top-notch services we offer to enhance your gaming experience.
        </p>
      </div>

      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" data-reveal>
        @forelse ($services as $service)
          <div class="col">
            <div class="service-card">
              <a href="{{ $service->link ?: '#' }}" class="service-link">
                <img src="{{ asset('storage/' . $service->image) }}" class="service-image" alt="{{ $service->title }}" />
              </a>
            </div>
          </div>
        @empty
          {{-- Fallback cards when no services have been added yet --}}
          @for ($i = 0; $i < 3; $i++)
            <div class="col">
              <div class="service-card">
                <a href="#" class="service-link">
                  <img src="{{ asset('images/3.JPG') }}" class="service-image" alt="Service" />
                </a>
              </div>
            </div>
          @endfor
        @endforelse
      </div>

      <!-- ============ TRUST + CTA STRIP ============ -->
      <div class="row g-4 mt-3">
        <div class="col-lg-6">
          <div class="trust-panel h-100">
            <div class="row row-cols-1 row-cols-sm-2 g-3 w-100">
              <div class="col">
                <div class="trust-item">
                  <span class="trust-item-icon"><i class="bi bi-shield-fill-check"></i></span>
                  <div><strong>Fair Play</strong><small>100% Guaranteed</small></div>
                </div>
              </div>
              <!-- <div class="col">
                <div class="trust-item">
                  <span class="trust-item-icon"><i class="bi bi-lock-fill"></i></span>
                  <div><strong>Advanced Security</strong><small>Protection</small></div>
                </div>
              </div> -->
              <div class="col">
                <div class="trust-item">
                  <span class="trust-item-icon"><i class="bi bi-trophy-fill"></i></span>
                  <div><strong>Best Odds</strong><small>&amp; Payouts</small></div>
                </div>
              </div>
              <div class="col">
                <div class="trust-item">
                  <span class="trust-item-icon"><i class="bi bi-clock-fill"></i></span>
                  <div><strong>24/7 Support</strong><small>Always Here</small></div>
                </div>
              </div>
              <!-- <div class="col">
                <div class="trust-item">
                  <span class="trust-item-icon"><i class="bi bi-shield-lock-fill"></i></span>
                  <div><strong>100% Secure</strong><small>&amp; Encrypted</small></div>
                </div>
              </div> -->
              <div class="col">
                <div class="trust-item">
                  <span class="trust-item-icon"><i class="bi bi-people-fill"></i></span>
                  <div><strong>Trusted by Millions</strong><small>Worldwide</small></div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="cta-panel h-100">
            <div class="cta-content">
              <h3 class="fw-bold mb-2">READY TO WIN BIG?</h3>
              <p class="mb-4">
                Join BSFGroup today and enjoy the best gaming experience with
                exclusive bonuses!
              </p>
              <div class="d-flex flex-wrap gap-3">
                <!-- <a href="#" class="btn btn-primary btn-lg px-4 fw-semibold">
                  PLAY NOW <i class="bi bi-chevron-right"></i>
                </a> -->
                <a href="#" class="btn btn-outline-primary btn-lg px-4 fw-semibold">JOIN NOW</a>
              </div>
            </div>
            <div class="cta-visual">
              <i class="bi bi-suit-spade-fill"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

@endsection
