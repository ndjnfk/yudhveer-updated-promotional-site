@extends('layouts.app')

@section('title', 'WINZONE — Play Big. Win Bigger.')

@push('styles')
  <!-- Swiper 11 CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
    rel="stylesheet"
  />
@endpush

@section('content')

  <!-- ============ HERO SLIDER (Swiper) ============ -->
  <section class="hero-section">
    <!-- container-fluid, not container: the banner runs edge-to-edge -->
    <div class="container-fluid hero-container">
      <!-- .swiper clips overflow, so the overhanging arrows live outside it -->
      <div class="hero-swiper-wrap">
      <div class="swiper hero-swiper" id="heroSwiper">
        <div class="swiper-wrapper"><!-- slides managed from the admin panel -->
          @forelse ($slides as $slide)
            <div class="swiper-slide">
              @if ($slide->link)
                <a href="{{ $slide->link }}">
                  <img src="{{ asset('storage/' . $slide->image) }}" alt="Play Big. Win Bigger." class="hero-slide-img" />
                </a>
              @else
                <img src="{{ asset('storage/' . $slide->image) }}" alt="Play Big. Win Bigger." class="hero-slide-img" />
              @endif
            </div>
          @empty
            {{-- Fallback banners when no slides have been added yet --}}
            <div class="swiper-slide">
              <img src="{{ asset('images/1.webp') }}" alt="Play Big. Win Bigger." class="hero-slide-img" />
            </div>
            <div class="swiper-slide">
              <img src="{{ asset('images/2.webp') }}" alt="Play Big. Win Bigger." class="hero-slide-img" />
            </div>
          @endforelse
        </div>

      </div>
        <!-- Controls sit below the slides, outside .swiper: it clips overflow
             (halving edge arrows) and edge arrows overlapped the hero copy. -->
        <div class="hero-controls">
          <div class="swiper-button-prev hero-nav" id="heroPrev"></div>
          <div class="swiper-pagination hero-pagination" id="heroPagination"></div>
          <div class="swiper-button-next hero-nav" id="heroNext"></div>
        </div>
      </div>
    </div>
  </section>



  <!-- ============ CATEGORY CARD SLIDER (product-slider style) ============ -->
  <section class="py-3 py-md-5 bg-light">
    <div class="container">
      <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div data-reveal>
          <span class="section-eyebrow">Ways To Play</span>
          <h2 class="section-title mb-1">Game Categories</h2>
          <p class="text-muted mb-0">Slide through our most popular ways to play</p>
        </div>
        <div class="d-flex gap-2">
          <button class="btn btn-outline-primary slider-btn" id="cardPrev" aria-label="Previous">
            <i class="bi bi-chevron-left"></i>
          </button>
          <button class="btn btn-outline-primary slider-btn" id="cardNext" aria-label="Next">
            <i class="bi bi-chevron-right"></i>
          </button>
        </div>
      </div>

      <!-- Swiper handles the responsive card count via `breakpoints` — no JS chunking. -->
      <div class="swiper card-swiper" id="cardSwiper">
        <div class="swiper-wrapper"><!-- game categories managed from the admin panel -->
          @forelse ($categories as $category)
            <div class="swiper-slide">
              <div class="game-card-inner">
                <div class="game-card-media">
                  <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" loading="lazy" />
                  @if ($category->tag)
                    <span class="game-card-tag">{{ $category->tag }}</span>
                  @endif
                </div>
                <h5>{{ $category->name }}</h5>
                @if ($category->description)
                  <p>{{ $category->description }}</p>
                @endif
                <!-- <a href="{{ $category->link ?: '#' }}" class="btn btn-primary btn-sm px-3">PLAY NOW</a> -->
              </div>
            </div>
          @empty
            {{-- Fallback cards when no categories have been added yet --}}
            <div class="swiper-slide">
              <div class="game-card-inner">
                <div class="game-card-media">
                  <img src="{{ asset('images/game-1.svg') }}" alt="Live Casino" loading="lazy" />
                  <span class="game-card-tag">Live</span>
                </div>
                <h5>Live Casino</h5>
                <p>Experience real casino action with live dealers.</p>
                <a href="#" class="btn btn-primary btn-sm px-3">PLAY NOW</a>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="game-card-inner">
                <div class="game-card-media">
                  <img src="{{ asset('images/game-2.svg') }}" alt="Slots" loading="lazy" />
                </div>
                <h5>Slots</h5>
                <p>1000+ slot games with big jackpots &amp; exciting features.</p>
                <a href="#" class="btn btn-primary btn-sm px-3">PLAY NOW</a>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="game-card-inner">
                <div class="game-card-media">
                  <img src="{{ asset('images/game-3.svg') }}" alt="Sports Betting" loading="lazy" />
                </div>
                <h5>Sports Betting</h5>
                <p>Bet on your favorite sports &amp; win real cash.</p>
                <a href="#" class="btn btn-primary btn-sm px-3">PLAY NOW</a>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="game-card-inner">
                <div class="game-card-media">
                  <img src="{{ asset('images/game-4.svg') }}" alt="Esports" loading="lazy" />
                </div>
                <h5>Esports</h5>
                <p>Compete in top esports tournaments &amp; win big.</p>
                <a href="#" class="btn btn-primary btn-sm px-3">PLAY NOW</a>
              </div>
            </div>
          @endforelse
        </div>
      </div>
    </div>
  </section>

  <!-- ============ WELCOME BONUS BANNER ============ -->
  <section class="py-5">
    <div class="container">
      <div class="bonus-banner text-white" data-reveal>
        <div class="row align-items-center g-3">
          <div class="col-md-2 text-center">
            <i class="bi bi-shield-lock-fill display-3"></i>
          </div>
          <div class="col-md-7 text-center text-md-start">
            <p class="text-uppercase mb-1 fw-semibold letter-spacing text-gold">Secure Games</p>
            <h2 class="fw-bold mb-1">Secure <span class="bonus-amount">Platform</span></h2>
            <p class="mb-0 text-white-50">Your Security is Our Priority</p>
          </div>
          <div class="col-md-3 text-center">
            <!-- <a href="#" class="btn btn-gold btn-lg px-4">Play NOW</a> -->
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ FEATURE STRIP ============ -->
  <section class="pb-5 d-none">
    <div class="container">
      <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 feature-strip" data-reveal>
        <div class="col">
          <div class="feature-item">
            <i class="bi bi-wallet2"></i>
            <div><strong>Easy Deposits</strong><small class="d-block text-muted">Multiple Payment Options</small></div>
          </div>
        </div>
        <div class="col">
          <div class="feature-item">
            <i class="bi bi-lightning-charge-fill"></i>
            <div><strong>Fast Withdrawals</strong><small class="d-block text-muted">Get Instant Payouts in Minutes</small></div>
          </div>
        </div>
        <div class="col">
          <div class="feature-item">
            <i class="bi bi-shield-lock-fill"></i>
            <div><strong>Secure Platform</strong><small class="d-block text-muted">Your Security is Our Priority</small></div>
          </div>
        </div>
        <div class="col">
          <div class="feature-item">
            <i class="bi bi-patch-check-fill"></i>
            <div><strong>Fair Play</strong><small class="d-block text-muted">100% Legal &amp; Trusted</small></div>
          </div>
        </div>
      </div>
    </div>
  </section>

@endsection

@push('scripts')
  <!-- Swiper 11 JS -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
@endpush
