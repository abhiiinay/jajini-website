$(document).ready(function () {

  // Resolve baseUrl dynamically relative to the script location
  var scripts = document.getElementsByTagName('script');
  var scriptPath = "";
  for (var i = 0; i < scripts.length; i++) {
    if (scripts[i].src && scripts[i].src.indexOf('js/custom-slider.js') !== -1) {
      scriptPath = scripts[i].src;
      break;
    }
  }
  var baseUrl = scriptPath ? scriptPath.substring(0, scriptPath.indexOf('js/custom-slider.js')) : "";

  $('.top-slider').owlCarousel({
    loop: true,
    margin: 16,
    nav: false,
    rtl: true,
    dots: false,
    center: true,
    autoplay: true,
    autoplayTimeout: 3000,
    smartSpeed: 7000,
    autoplayHoverPause: true,
    responsive: {
      0: {
        items: 1.5
      },
      600: {
        items: 2
      },
      1000: {
        items: 3
      },
      1500: {
        items: 4
      }
    }

  })

  $('.bottom-slider').owlCarousel({
    loop: true,
    margin: 16,
    nav: false,
    dots: false,
    center: true,
    autoplay: true,
    autoplayTimeout: 3000,
    smartSpeed: 7000,
    autoplayHoverPause: true,
    responsive: {
      0: {
        items: 1.5
      },
      600: {
        items: 2
      },
      1000: {
        items: 3
      },
      1500: {
        items: 4
      }
    }

  })


  $('.treatment-slider').owlCarousel({
    loop: true,
    center: true,
    margin: 24,
    nav: true,
    navText: [
      '<span class="nav-btn prev"><img src="' + baseUrl + 'images/arrow-left.svg"></span>',
      '<span class="nav-btn next"><img src="' + baseUrl + 'images/arrow-right.svg"></span>',
    ],
    dots: false,
    autoplay: true,
    autoplayTimeout: 3000,
    autoplayHoverPause: true,
    mouseDrag: true,
    touchDrag: true,
    pullDrag: true,
    smartSpeed: 600,
    responsive: {
      0: {
        items: 1.25
      },
      600: {
        items: 3.5
      },
      1000: {
        items: 3.5
      },
      1500: {
        items: 5.5
      }
    }
  })

  $('.awards-slider').owlCarousel({
    loop: true,
    center: true,
    margin: 20,
    nav: false,
    dots: false,
    autoplay: true,
    autoplayTimeout: 2500,
    autoplayHoverPause: true,
    mouseDrag: true,
    touchDrag: true,
    pullDrag: true,
    smartSpeed: 600,
    responsive: {
      0: {
        items: 2
      },
      576: {
        items: 3
      },
      768: {
        items: 4
      },
      992: {
        items: 5
      }
    }
  })

  $('.after-before-block').owlCarousel({
    loop: true,
    margin: 24,
    nav: true,
    dots: false,
    autoplay: true,
    autoplayTimeout: 3000,
    autoplayHoverPause: true,
    mouseDrag: true,
    touchDrag: true,
    pullDrag: true,
    smartSpeed: 600,
    responsive: {
      0: {
        items: 1
      },
      600: {
        items: 2
      },
      1000: {
        items: 2
      }
    }
  })


  // Initialize Swiper gallery instances scoped per gallery container (supports multiple main swiper sections)
  $('.bfr-aftr-slider-block').each(function() {
    var $block = $(this);
    var $thumbEl = $block.find('.thumb-slider')[0];
    var $mainEl  = $block.find('.main-slider')[0];
    var $nextEl  = $block.find('.swiper-button-next')[0];
    var $prevEl  = $block.find('.swiper-button-prev')[0];

    if ($mainEl && typeof Swiper !== 'undefined') {
      var thumbSwiper = null;
      if ($thumbEl) {
        thumbSwiper = new Swiper($thumbEl, {
          spaceBetween: 10,
          slidesPerView: 4,
          freeMode: true,
          watchSlidesProgress: true,
        });
      }
      new Swiper($mainEl, {
        spaceBetween: 10,
        navigation: {
          nextEl: $nextEl,
          prevEl: $prevEl,
        },
        thumbs: thumbSwiper ? { swiper: thumbSwiper } : false,
      });
    }
  });

  // Fallback for standalone Swiper sliders (e.g. if rendered outside standard container)
  if (!$('.bfr-aftr-slider-block').length && $('.main-slider').length && typeof Swiper !== 'undefined') {
    var standaloneThumb = $('.thumb-slider').length ? new Swiper(".thumb-slider", {
      spaceBetween: 10,
      slidesPerView: 4,
      freeMode: true,
      watchSlidesProgress: true,
    }) : null;

    new Swiper(".main-slider", {
      spaceBetween: 10,
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
      thumbs: standaloneThumb ? { swiper: standaloneThumb } : false,
    });
  }

  // Robust TwentyTwenty initialization for all Before/After comparison blocks
  function initAllTwentyTwenty() {
    $(".twentytwenty-container").each(function () {
      var $container = $(this);
      if (!$container.data('plugin_twentytwenty') && !$container.parent().hasClass('twentytwenty-wrapper')) {
        $container.twentytwenty({
          default_offset_pct: 0.5,
          orientation: 'horizontal'
        });
      }
    });
    // Trigger resize event to ensure dimensions & clip rectangles are calculated correctly
    $(window).trigger('resize');
  }

  // Before & After Homepage Slider
  $('.before-after-slider').owlCarousel({
    loop: true,
    margin: 24,
    nav: true,
    navText: [
      '<span class="nav-btn prev"><img src="' + baseUrl + 'images/arrow-left.svg"></span>',
      '<span class="nav-btn next"><img src="' + baseUrl + 'images/arrow-right.svg"></span>',
    ],
    dots: false,
    autoplay: false, // Don't autoplay since users want to interact with twentytwenty handle
    mouseDrag: false, // Disable dragging on the carousel itself to prevent conflicts with the twentytwenty handle
    touchDrag: false,
    pullDrag: false,
    smartSpeed: 600,
    responsive: {
      0: {
        items: 1
      },
      992: {
        items: 3
      }
    },
    onInitialized: function() {
      initAllTwentyTwenty();
    },
    onTranslated: function() {
      $(window).trigger('resize');
    }
  });

  // Run TwentyTwenty initialization on DOM ready
  initAllTwentyTwenty();

  // Run on Window Load & slight delay to handle images loading asynchronously
  $(window).on('load', function() {
    initAllTwentyTwenty();
    setTimeout(function() {
      $(window).trigger('resize');
    }, 150);
    setTimeout(function() {
      $(window).trigger('resize');
    }, 500);
  });
});