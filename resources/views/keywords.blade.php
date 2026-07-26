@extends('layouts.app')

@section('title', 'BSF Group — Key Words')

@section('content')

  <!-- ============ KEY WORDS HERO ============ -->
  <section class="services-hero services-hero--compact text-white">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-6">
          <span class="hero-pill">KEY WORDS</span>
          <h1 class="services-hero-title">
            EXPLORE OUR <br />
            <span class="text-gradient">GAME GALLERY</span>
          </h1>
          <p class="services-hero-lead">
            Every way to play BSFGroup at a glance — casino, slots, sports and
            more, all in one place.
          </p>
        </div>
        <div class="col-lg-6 text-center">
          <div class="services-hero-visual">
            <i class="bi bi-dice-5-fill card-icon card-icon-1"></i>
            <i class="bi bi-controller card-icon card-icon-2"></i>
            <i class="bi bi-trophy-fill card-icon card-icon-3"></i>
            <i class="bi bi-joystick card-icon card-icon-4"></i>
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
          <li class="breadcrumb-item active" aria-current="page">Key Words</li>
        </ol>
      </nav>
    </div>
  </div>

  <!-- ============ KEY WORDS LIST ============ -->
  <section class="py-5">
    <div class="container">
      <div class="text-center mb-5" data-reveal>
        <span class="section-eyebrow">Our Gallery</span>
        <h2 class="section-title mb-2">KEY WORDS</h2>
        <div class="title-divider mb-3"></div>
      </div>

      @php
        // Each keyword record can hold many lines — flatten them all into points.
        $points = $keywords
            ->flatMap(fn ($k) => preg_split('/\r\n|\r|\n/', (string) $k->text))
            ->map(fn ($t) => trim($t))
            ->filter()
            ->values();
      @endphp

      <div class="row g-3 justify-content-center" data-reveal>
        @forelse ($points as $point)
          <div class="col-12 col-md-6 col-xl-4">
            <div class="keyword-point">
              <i class="bi bi-check2-circle"></i>
              <span>{{ $point }}</span>
            </div>
          </div>
        @empty
          {{-- Fallback points when no keywords have been added yet --}}
          @foreach (['Live Casino Games', 'Online Slots', 'Sports Betting', 'Esports', 'Instant Withdrawals', '24/7 Support'] as $sample)
            <div class="col-12 col-md-6 col-xl-4">
              <div class="keyword-point">
                <i class="bi bi-check2-circle"></i>
                <span>{{ $sample }}</span>
              </div>
            </div>
          @endforeach
        @endforelse
      </div>
    </div>
  </section>

@endsection
