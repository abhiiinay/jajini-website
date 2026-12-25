$(document).ready(function () {
  "use strict";

  // Page Loader
  $("#page_loader").delay().fadeOut("slow");

  /*--------------------------
      Header Fixed on Scroll
  ---------------------------*/
  var lastScrollTop = 0;
  var scrollDelta = 10;
  var isTicking = false;

  function updateHeader() {
    var $mainHeader = $("header.main-header");
    var $heroSection = $(".hero-video-section");
    var $innerHeader = $("header.inner-header");
    var scrollTop = $(window).scrollTop();

    // Prevent iOS overscroll / bounce glitch
    if (scrollTop < 0) {
      scrollTop = 0;
    }

    // ── Home page: Transparent over video section, Solid White after video section (Desktop & Mobile) ──
    if ($mainHeader.length) {
      var $meetSurgeon = $(".meet-surgeon, .meet-your-surgeon, .mainContent");
      if ($meetSurgeon.length) {
        var triggerPoint = $meetSurgeon.first().offset().top;
        if (scrollTop >= triggerPoint - 80) {
          $mainHeader.addClass("fixed scrolled");
        } else {
          $mainHeader.removeClass("fixed scrolled");
        }
      } else {
        var $lastVideoSec = $("#section-2");
        if ($lastVideoSec.length) {
          var triggerPoint = $lastVideoSec.offset().top + $lastVideoSec.outerHeight(true);
          if (scrollTop >= triggerPoint - 80) {
            $mainHeader.addClass("fixed scrolled");
          } else {
            $mainHeader.removeClass("fixed scrolled");
          }
        } else {
          if (scrollTop >= 80) {
            $mainHeader.addClass("fixed scrolled");
          } else {
            $mainHeader.removeClass("fixed scrolled");
          }
        }
      }
    }

    // ── Persistent Fixed Header (Desktop & Mobile): Always keep header visible ──
    if ($mainHeader.length) {
      $mainHeader.removeClass("nav-hidden");
    }

    // ── Inner pages: standard threshold ──
    if ($innerHeader.length) {
      if (scrollTop >= 50) {
        $innerHeader.addClass("fixed scrolled");
      } else {
        $innerHeader.removeClass("fixed scrolled");
      }
    }

    isTicking = false;
  }

  function requestHeaderUpdate() {
    if (!isTicking) {
      window.requestAnimationFrame(updateHeader);
      isTicking = true;
    }
  }

  // Run on scroll, touchmove, resize, and immediately on load
  $(window).on("scroll resize orientationchange", requestHeaderUpdate);
  window.addEventListener("scroll", requestHeaderUpdate, { passive: true });
  window.addEventListener("touchmove", requestHeaderUpdate, { passive: true });
  updateHeader();
  $(window).on("load", updateHeader);

  /*--------------------------
      Menu functions
  ---------------------------*/
  $(document).ready(function () {

    // Main top-level dropdown toggle (Procedures, Conditions)
    $(".navbar-nav > .dropdown > .menu-toggle, .navbar-nav > .dropdown > a.nav-link").on("click", function (e) {
      var $link = $(this);
      var href = $link.attr('href');
      var linkText = $.trim($link.text()).toLowerCase();
      var isArrowClick = $(e.target).is('i, img, svg, path') || $(e.target).closest('i').length > 0;

      if (isArrowClick) {
        var $dropdown = $link.next(".dropdown-menu");
        if ($dropdown.length) {
          e.preventDefault();
          e.stopPropagation();

          $(".navbar-nav > .dropdown > .dropdown-menu").not($dropdown).slideUp(200).parent().removeClass("open");
          $link.parent().toggleClass("open");
          $dropdown.stop(true, true).slideToggle(200);
        }
      } else {
        if (href && href !== '#' && href !== 'javascript:void(0);') {
          window.location.href = href;
        } else if (linkText.indexOf('procedure') !== -1) {
          window.location.href = window.location.origin + window.location.pathname.replace(/\/(procedures|conditions|about|contact|\$).*/, '') + '/procedures/';
        } else if (linkText.indexOf('condition') !== -1) {
          window.location.href = window.location.origin + window.location.pathname.replace(/\/(procedures|conditions|about|contact|\$).*/, '') + '/conditions/';
        }
      }
    });

    // Sub dropdown toggle (Breast Cosmetic, Breast Cancer, etc.)
    $(".sub-dropdown > .menu-toggle, .sub-dropdown > a").on("click", function (e) {
      var href = $(this).attr('href');
      var isArrowClick = $(e.target).is('i, img, svg, path') || $(e.target).closest('i').length > 0;

      if (isArrowClick || !href || href === '#' || href === 'javascript:void(0);') {
        var $subMenu = $(this).next(".sub-dropdown-menu");
        if ($subMenu.length) {
          e.preventDefault();
          e.stopPropagation();

          $(".sub-dropdown-menu").not($subMenu).slideUp(200).parent().removeClass("open");
          $(this).parent().toggleClass("open");
          $subMenu.stop(true, true).slideToggle(200);
        }
      } else {
        window.location.href = href;
      }
    });

    // Active state highlighting without auto-triggering toggle clicks on page load
    $(".navbar-nav li a").each(function () {
      var pageUrl = window.location.href.split(/[?#]/)[0];
      if (this.href == pageUrl) {
        $(this).addClass("active");
        $(this).parent().addClass("active");
        $(this).parent().parent().prev().addClass("active");
      }
    });
  });

  AOS.init({
    disable: window.innerWidth < 992,
    startEvent: 'DOMContentLoaded',
    easing: "ease-out-back",
    duration: 1000,
    once: true,
    mirror: true,
  });


  $('.popup-gallery').magnificPopup({
    delegate: 'a',
    type: 'image',
    tLoading: 'Loading image #%curr%...',
    mainClass: 'mfp-img-mobile',
    gallery: {
      enabled: true,
      navigateByImgClick: true,
      preload: [0, 1] // Will preload 0 - before current, and 1 after the current image
    },
  });

  // Window Resize Actions
  $(window).on("load resize", function () {
    if ($(window).width() > 767) {
      // Responsive actions if needed
    }
  });

  // Convert IMG to SVG
  $("img.svg").each(function () {
    const $this = $(this);
    if (!$this.data("svg-loaded")) {
      $.get($this.attr("src"), function (data) {
        const $svg = $(data).find("svg");
        $svg.attr("class", $this.attr("class") + " replaced-svg");
        $this.replaceWith($svg);
        $svg.data("svg-loaded", true);
      }, "xml");
    }
  });

  // Background Images & Colors
  $("[data-bg-image]").each(function () {
    var $this = $(this);
    $this.css("background-image", "url(" + $this.data("bg-image") + ")");
  });

  $("[data-bg-color]").each(function () {
    $(this).css("background-color", $(this).data("bg-color"));
  });

  // Convert .bg-img <img> to CSS background
  $(".bg-img").each(function () {
    var $this = $(this);
    var imgSrc = $this.children("img").attr("src");

    if (imgSrc) {
      $this.parent().css({
        "background-image": "url(" + imgSrc + ")",
        "background-size": "cover",
        "background-position": "center",
      }).addClass("bg-img");

      if ($this.hasClass("background-size-auto")) {
        $this.parent().addClass("background-size-auto");
      }

      $this.remove();
    }
  });

  /*--------------------------
      FAQ / Accordion Toggle Handler
  ---------------------------*/
  $(document).on('click', '.accordion .accordion-button, .faq-block .accordion-button, .faq-page-content .accordion-button', function (e) {
    e.preventDefault();
    e.stopPropagation();

    var $btn = $(this);
    var targetSelector = $btn.attr('data-bs-target') || $btn.attr('data-target') || $btn.attr('href');
    var $target = null;

    if (targetSelector && targetSelector.charAt(0) === '#') {
      $target = $(targetSelector);
    }

    if (!$target || !$target.length) {
      $target = $btn.closest('.accordion-item').find('.accordion-collapse, .collapse').first();
    }

    if (!$target.length) {
      return;
    }

    var $accordion = $btn.closest('.accordion');
    var isExpanded = $btn.attr('aria-expanded') === 'true' || !$btn.hasClass('collapsed') || $target.hasClass('show') || $target.is(':visible');

    if (isExpanded) {
      // Clicked on an open item -> smoothly close it
      $target.stop(true, true).slideUp(300, function () {
        $(this).removeClass('show').css('display', '');
      });
      $btn.addClass('collapsed').attr('aria-expanded', 'false');
    } else {
      // Clicked on a closed item -> close any other open items in this accordion
      if ($accordion.length) {
        var $otherOpen = $accordion.find('.accordion-collapse.show, .accordion-collapse:visible, .collapse.show, .collapse:visible').not($target);
        $otherOpen.stop(true, true).slideUp(300, function () {
          $(this).removeClass('show').css('display', '');
        });
        $accordion.find('.accordion-button').not($btn).addClass('collapsed').attr('aria-expanded', 'false');
      }

      // Smoothly open the clicked answer
      $target.stop(true, true).slideDown(350, function () {
        $(this).addClass('show').css('display', '');
      });
      $btn.removeClass('collapsed').attr('aria-expanded', 'true');
    }
  });

});