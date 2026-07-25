/**
 * WINZONE — sliders + UI behaviour.
 *
 * Two independent IIFEs on purpose: services.html loads this file but has no
 * Swiper, so the slider block bails early. Keeping the UI block separate means
 * that bail can't take the navbar/reveal behaviour down with it.
 */

/* ---------- Sliders ---------- */
(function () {
  "use strict";

  if (typeof Swiper === "undefined") return;

  // Shared: picks up slides added to the DOM after init, so when these are
  // rendered from an API later Swiper re-initialises itself with no extra call.
  var dynamicAware = {
    observer: true,
    observeParents: true,
    observeSlideChildren: true,
  };

  var heroSwiper = null;
  var cardSwiper = null;

  if (document.getElementById("heroSwiper")) {
    heroSwiper = new Swiper("#heroSwiper", Object.assign({}, dynamicAware, {
      loop: true,
      speed: 700,
      autoHeight: true, // wrapper follows each banner image's natural height
      autoplay: { delay: 4500, disableOnInteraction: false },
      pagination: { el: "#heroPagination", clickable: true },
      navigation: { nextEl: "#heroNext", prevEl: "#heroPrev" },
      keyboard: { enabled: true },
      a11y: { enabled: true },
    }));
  }

  if (document.getElementById("cardSwiper")) {
    cardSwiper = new Swiper("#cardSwiper", Object.assign({}, dynamicAware, {
      loop: true,
      speed: 500,
      spaceBetween: 24,
      slidesPerView: 1,
      grabCursor: true,
      autoplay: { delay: 5000, disableOnInteraction: false },
      // Replaces the old JS that chunked cards into Bootstrap slides by hand.
      breakpoints: {
        576: { slidesPerView: 2 },
        992: { slidesPerView: 3 },
        1200: { slidesPerView: 4 },
      },
      navigation: { nextEl: "#cardNext", prevEl: "#cardPrev" },
      a11y: { enabled: true },
    }));
  }

  // Exposed so future dynamic code can push slides then refresh.
  window.WZ = { heroSwiper: heroSwiper, cardSwiper: cardSwiper };
})();

/* ---------- UI behaviour ---------- */
(function () {
  "use strict";

  // Navbar goes solid once you leave the top of the page.
  var navbar = document.querySelector(".navbar");
  if (navbar) {
    var onScroll = function () {
      navbar.classList.toggle("is-scrolled", window.scrollY > 12);
    };
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  }

  // Reveal-on-scroll. The .js-reveal flag is set from JS so that if this file
  // fails to load the content is simply visible instead of stuck invisible.
  var targets = document.querySelectorAll("[data-reveal]");
  if (!targets.length) return;

  if (!("IntersectionObserver" in window)) return; // leave everything visible

  document.body.classList.add("js-reveal");

  var io = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        entry.target.classList.add("is-visible");
        io.unobserve(entry.target);
      });
    },
    { threshold: 0.12, rootMargin: "0px 0px -40px 0px" }
  );

  targets.forEach(function (el) {
    io.observe(el);
  });
})();
