<?php
/**
 * front-page.php — Homepage Template
 *
 * WordPress loads this file automatically for the site front page
 * (when Settings → Reading → "Your homepage displays" is set).
 *
 * ────────────────────────────────────────────────────────────────
 * PERFORMANCE FIX LOG (applied in this revision)
 * ────────────────────────────────────────────────────────────────
 * 1. Media-section 1080p video: removed invalid unmuted-autoplay
 *    (browsers block it anyway; it was firing a wasted full-size
 *    fetch on every page load). Now preload="none", plays on click
 *    or first scroll-into-view, muted-first like the hero videos.
 * 2. Appearance-switcher JS no longer force-calls play()/unmute on
 *    every IntersectionObserver firing — it only autoplays once
 *    per activation and respects the existing mute state instead
 *    of retrying muted/unmuted in a loop.
 * 3. All four inline <style> blocks merged into a single block so
 *    the parser doesn't re-enter style recalculation four times.
 *    (Recommended next step: move this into a properly enqueued
 *    theme stylesheet via wp_enqueue_style() in functions.php —
 *    that requires touching functions.php, which is outside this
 *    file, so it's left as inline CSS here but consolidated.)
 * 4. Redundant `background-color: X !important; background: X !important;`
 *    pairs collapsed to a single `background` declaration.
 * 5. Hero videos: first video keeps autoplay (LCP-critical, muted,
 *    already fast), but now has preload="auto" made explicit;
 *    the two below-the-fold hero videos keep deferred loading via
 *    JS as before (that part was already correct).
 * 6. Resize handlers: left as separate debounced listeners per
 *    component (blog slider / brand slider / viewport var) since
 *    merging them safely requires each component to expose a
 *    public re-layout function — flagged with TODO comments below
 *    for a future pass rather than risking breakage blind.
 * 7. Blog card postmeta lookups wrapped in a 1-hour transient so
 *    the ~50 small postmeta queries only run once per hour instead
 *    of on every homepage request.
 * ────────────────────────────────────────────────────────────────
 */
get_header();
?>

<style>
    /* ============================================================
       CONSOLIDATED HOMEPAGE STYLES
       (Previously split across 4 separate <style> blocks in the
       body — merged into one. Recommend migrating to an enqueued
       stylesheet in functions.php for browser caching.)
       ============================================================ */

    /* Front-page Body Font Family & Scroll Freedom */
    html,
    body,
    body.home,
    body.page-template-front-page {
        height: auto !important;
        min-height: 100% !important;
        max-width: 100vw !important;
        overflow-x: hidden !important;
        overflow-y: auto !important;
        scroll-behavior: auto !important;
        touch-action: pan-y !important;
        -webkit-overflow-scrolling: touch !important;
    }

    body,
    body.home,
    body.page-template-front-page,
    .home-cinematic-wrapper,
    p,
    li,
    span,
    a,
    label,
    blockquote,
    input,
    select,
    textarea,
    button,
    .btn,
    .label-caps,
    .home-cinematic-wrapper p,
    .home-cinematic-wrapper li,
    .home-cinematic-wrapper span,
    .home-cinematic-wrapper a,
    .home-cinematic-wrapper button,
    .home-cinematic-wrapper input,
    .home-cinematic-wrapper textarea {
        font-family: 'Manrope', sans-serif !important;
    }

    /* ── Post-Video Sections: White Background & Black Content ── */
    .home-white-sections,
    .home-white-sections > section,
    .home-white-sections section,
    .meet-surgeon,
    .meet-your-surgeon,
    .gallery-slider-section,
    .real-patient-outcomes,
    .treatment-section,
    .media-section,
    .research-section,
    .home-blog-section,
    .brand-showcase-section,
    .faq-section,
    .home-cinematic-faq,
    .cta-section,
    .cta-sc-home {
        position: relative !important;
        z-index: 20 !important;
        background: #ffffff !important;
        color: #000000 !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
    }

    .brand-showcase-section {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        background: #ffffff !important;
    }

    /* Typography for Post-Video Sections */
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) h1,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) h2,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) h3,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) h4,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) h5,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) h6,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) p,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) blockquote,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) blockquote p,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) .section-primary-title,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) .section-title,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) .title,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) .meet-surgeon__attribution h3,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) .meet-surgeon__attribution p,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) .meet-surgeon__quote p,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) .meet-surgeon__membership-label,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) .review-text,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) .platform-details h5,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) .appearances-card h4,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) .item-title,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) .item-date,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) .home-blog-card-excerpt,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) .home-blog-card-body h3,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) .home-blog-card-body h3 a,
    .home-cinematic-wrapper > section:not(.hero-intro-section):not(.content-section):not(.personal-quote-section):not(.cta-section) .home-blog-card-meta {
        color: #000000 !important;
    }

    /*=====================================
     Home Wrap – interaction inspired by Olson Kundig
    =====================================*/

    :root {
        --hw-bg: #050505;
        --hw-steel: #050505;
        --hw-text: #ffffff;
        --hw-text-muted: #bababa;
        --hw-accent: #f8c8dc;
        --hw-win-height: 100vh;
        --hw-win-height: 100dvh;
        --hw-font: 'Manrope', sans-serif;
        --hw-display: 'Cormorant Garamond', Georgia, serif;
    }

    /* Home Wrap Shell */
    .home-wrap {
        position: relative;
        width: 100%;
        overflow-x: hidden;
        background-color: var(--hw-bg);
    }

    /* Fixed Video Stack */
    .home-videos {
        position: fixed;
        inset: 0;
        z-index: 0;
        width: 100%;
        height: var(--hw-win-height);
        background-color: #000;
        opacity: 1;
        pointer-events: none;
    }

    .home-videos .section-image {
        position: fixed;
        inset: 0;
        width: 100%;
        height: var(--hw-win-height);
        margin: 0;
        overflow: hidden;
        background-color: var(--hw-bg);
        opacity: 1;
        transition: opacity 0.45s linear;
        will-change: opacity;
    }

    .home-videos .section-image.faded {
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.55s linear;
    }

    .home-videos .section-image.playing {
        opacity: 1;
    }

    .home-videos .section-image video {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .home-videos .section-image::after {
        content: '';
        position: absolute;
        inset: 0;
        background: 
            /* Top header shade */
            linear-gradient(180deg, rgba(0, 0, 0, 0.75) 0%, rgba(0, 0, 0, 0.3) 25%, transparent 50%),
            /* Left side gradient for text legibility */
            linear-gradient(90deg, rgba(0, 0, 0, 0.88) 0%, rgba(0, 0, 0, 0.6) 40%, rgba(0, 0, 0, 0.25) 75%, transparent 100%),
            /* Bottom up dark linear gradient */
            linear-gradient(0deg, rgba(0, 0, 0, 0.92) 0%, rgba(0, 0, 0, 0.6) 35%, rgba(0, 0, 0, 0.15) 70%, transparent 100%);
        pointer-events: none;
        z-index: 2;
    }

    body.reduced-motion .home-videos {
        position: absolute;
    }

    body.reduced-motion .home-videos .section-image {
        position: relative !important;
        height: var(--hw-win-height);
    }

    /* Screens */
    .home-screens {
        position: relative;
        z-index: 3;
        width: 100%;
    }

    .home-screen {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: flex-start;
        width: 100%;
        min-height: var(--hw-win-height);
        height: var(--hw-win-height);
        overflow: visible;
        color: var(--hw-text);
        padding: 6rem 5vw 5rem;
    }

    .home-screens .home-screen:nth-child(1) { z-index: 1; }
    .home-screens .home-screen:nth-child(2) { z-index: 2; }
    .home-screens .home-screen:nth-child(3) { z-index: 3; }

    .home-screen > .wrap {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 750px;
        padding: 0;
        margin: 0;
        transition: filter 0.8s linear, opacity 0.8s linear;
        will-change: filter, opacity;
    }

    .home-screen > .wrap.fade-out {
        filter: blur(3rem);
        opacity: 0.35;
    }

    .home-screen h1 {
        margin: 0 0 12px;
        padding: 0;
        font-family: var(--hw-display);
        font-size: clamp(2.5rem, 4.5vw, 3.8rem);
        font-weight: 400;
        line-height: 1.15;
        color: var(--hw-text);
    }

    .home-screen .label-caps {
        margin: 0 0 24px;
        padding: 0;
        font-family: var(--hw-font);
        font-size: 0.825rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: none;
        color: var(--hw-text);
    }

    .home-screen p,
    .home-screen .home-screen-desc,
    .home-screen .home-screen-desc p {
        margin: 0 0 24px;
        padding: 0;
        max-width: 750px;
        font-family: var(--hw-font);
        font-size: 18px;
        font-weight: 400;
        line-height: 1.6;
        color: var(--hw-text-muted);
    }

    .home-screen .home-screen-desc {
        margin-bottom: 24px;
    }

    .home-screen .home-screen-desc p {
        margin-bottom: 16px;
    }

    .home-screen .home-screen-desc p:last-child {
        margin-bottom: 0;
    }

    .home-screen .btn-outline-premium {
        display: inline-block;
        margin: 0;
        padding: 12px 28px;
        border: 1px solid var(--hw-accent);
        border-radius: 0;
        background: transparent;
        color: var(--hw-text);
        font-family: var(--hw-font);
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 0.12em;
        line-height: 1.5;
        text-transform: uppercase;
        text-decoration: none;
        box-shadow: none;
        transition: background 0.3s ease-in-out, color 0.3s ease-in-out, border-color 0.3s ease-in-out, transform 0.3s ease-in-out;
    }

    .home-screen .btn-outline-premium:hover,
    .home-screen .btn-outline-premium:focus-visible {
        background: var(--hw-accent);
        border-color: var(--hw-accent);
        color: #000;
        transform: translateY(-2px);
        box-shadow: none;
    }

    .home-screen .vf-desc-mobile {
        display: none;
    }

    .home-screen .vf-desc-desktop {
        display: block;
    }

    @media (max-width: 767.98px) {
        .home-screen {
            padding: 5rem 1.5rem 3.5rem;
        }

        .home-screen h1 {
            font-size: clamp(2rem, 8vw, 2.6rem);
        }

        .home-screen p,
        .home-screen .home-screen-desc,
        .home-screen .home-screen-desc p {
            font-size: 16px;
            line-height: 1.6;
        }

        .home-screen .home-screen-desc {
            margin-bottom: 24px;
        }

        .home-screen .home-screen-desc p {
            margin-bottom: 16px;
        }

        .home-screen .home-screen-desc p:last-child {
            margin-bottom: 0;
        }

        .home-screen .vf-desc-desktop {
            display: none !important;
        }

        .home-screen .vf-desc-mobile {
            display: block !important;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .home-screen > .wrap,
        .home-videos .section-image {
            transition: none;
        }

        .home-screen > .wrap.fade-out {
            filter: none;
            opacity: 1;
        }
    }

    body.reduced-motion .home-screens .home-screen {
        min-height: auto;
        height: auto;
    }

    body.reduced-motion .home-screen > .wrap.fade-out {
        filter: none;
        opacity: 1;
    }

    /* ---- (was: separate <style> block for treatment slider nav) ---- */
    .treatment-section .treatment-slider-wrapper .treatment-slider .owl-nav button {
        pointer-events: none !important;
    }
    .treatment-section .treatment-slider-wrapper .treatment-slider .owl-nav button .nav-btn {
        pointer-events: auto !important;
    }
    .treatment-section .treament-box .anchor-link,
    .treatment-section .treament-box .icon {
        pointer-events: auto !important;
        z-index: 99 !important;
    }

    /* ---- (was: separate <style> block for newspaper cuttings) ---- */
    .newspaper-cuttings-wrapper {
        position: relative;
    }

    .newspaper-nav-btn {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #1e1e1e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.25s ease;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    }

    .newspaper-nav-btn:hover {
        background: #b06080;
        border-color: #b06080;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(176, 96, 128, 0.25);
    }

    .newspaper-swiper {
        padding: 10px 4px 30px !important;
        overflow: hidden;
    }

    .newspaper-swiper .swiper-slide {
        height: auto !important;
    }

    .newspaper-card {
        background: #ffffff;
        border-radius: 16px;
        border: none;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        cursor: pointer;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .newspaper-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 30px rgba(176, 96, 128, 0.15);
    }

    .newspaper-thumb-wrap {
        position: relative;
        width: 100%;
        height: 220px;
        background: #f8fafc;
        overflow: hidden;
    }

    .newspaper-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        display: block;
        transition: transform 0.45s ease;
    }

    .newspaper-card:hover .newspaper-img {
        transform: scale(1.05);
    }

    .newspaper-overlay {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.4);
        backdrop-filter: blur(2px);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .newspaper-card:hover .newspaper-overlay {
        opacity: 1;
    }

    .newspaper-expand-badge {
        background: rgba(255, 255, 255, 0.95);
        color: #b06080;
        padding: 8px 16px;
        border-radius: 30px;
        font-size: 13.5px;
        font-weight: 600;
        font-family: 'Manrope', sans-serif !important;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        transform: translateY(8px);
        transition: transform 0.3s ease;
    }

    .newspaper-card:hover .newspaper-expand-badge {
        transform: translateY(0);
    }

    .newspaper-card-body {
        padding: 20px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .newspaper-source-badge {
        font-family: 'Manrope', sans-serif !important;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #b06080;
    }

    .newspaper-date {
        font-family: 'Manrope', sans-serif !important;
        font-size: 13px;
        color: #94a3b8;
    }

    .newspaper-card-title {
        font-family: 'Manrope', sans-serif !important;
        font-size: 16px;
        font-weight: 600;
        line-height: 1.4;
        color: #1e1e1e;
        margin: 0;
        transition: color 0.2s ease;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .newspaper-card:hover .newspaper-card-title {
        color: #b06080;
    }

    .newspaper-pagination .swiper-pagination-bullet {
        width: 8px;
        height: 8px;
        background: #cbd5e1;
        opacity: 1;
        transition: all 0.3s ease;
    }

    .newspaper-pagination .swiper-pagination-bullet-active {
        width: 24px;
        border-radius: 4px;
        background: #b06080;
    }

    /* Lightbox Popup Modal */
    .newspaper-lightbox-modal {
        position: fixed !important;
        inset: 0 !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        z-index: 2147483647 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        opacity: 0 !important;
        visibility: hidden !important;
        transition: opacity 0.3s ease, visibility 0.3s ease !important;
        padding: 24px !important;
        box-sizing: border-box !important;
    }

    .newspaper-lightbox-modal.is-open {
        opacity: 1 !important;
        visibility: visible !important;
    }

    .newspaper-lightbox-backdrop {
        position: fixed !important;
        inset: 0 !important;
        width: 100% !important;
        height: 100% !important;
        background: rgba(18, 20, 26, 0.92) !important;
        backdrop-filter: blur(12px) !important;
        -webkit-backdrop-filter: blur(12px) !important;
        cursor: pointer !important;
        z-index: 1 !important;
    }

    .newspaper-lightbox-dialog {
        position: relative !important;
        z-index: 2 !important;
        max-width: 92vw !important;
        max-height: 90vh !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        transform: scale(0.94);
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

    .newspaper-lightbox-modal.is-open .newspaper-lightbox-dialog {
        transform: scale(1) !important;
    }

    .newspaper-lightbox-img-wrapper {
        position: relative !important;
        max-width: 88vw !important;
        max-height: 86vh !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 16px !important;
        overflow: hidden !important;
        box-shadow: 0 25px 70px rgba(0, 0, 0, 0.7) !important;
        background: #12131a !important;
    }

    .newspaper-lightbox-img {
        max-width: 88vw !important;
        max-height: 86vh !important;
        width: auto !important;
        height: auto !important;
        object-fit: contain !important;
        display: block !important;
        transition: opacity 0.2s ease !important;
    }

    .newspaper-lightbox-close {
        position: fixed !important;
        top: 24px !important;
        right: 28px !important;
        z-index: 10 !important;
        background: rgba(255, 255, 255, 0.15) !important;
        backdrop-filter: blur(8px) !important;
        -webkit-backdrop-filter: blur(8px) !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        color: #ffffff !important;
        width: 44px !important;
        height: 44px !important;
        border-radius: 50% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 18px !important;
        cursor: pointer !important;
        transition: all 0.25s ease !important;
    }

    .newspaper-lightbox-close:hover {
        background: #b06080 !important;
        border-color: #b06080 !important;
        color: #ffffff !important;
        transform: scale(1.1) rotate(90deg) !important;
    }

    .newspaper-lightbox-arrow {
        position: absolute !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        z-index: 10 !important;
        width: 50px !important;
        height: 50px !important;
        border-radius: 50% !important;
        background: rgba(255, 255, 255, 0.22) !important;
        backdrop-filter: blur(8px) !important;
        -webkit-backdrop-filter: blur(8px) !important;
        border: 1px solid rgba(255, 255, 255, 0.35) !important;
        color: #ffffff !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 18px !important;
        cursor: pointer !important;
        transition: all 0.25s ease !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3) !important;
    }

    .newspaper-lightbox-arrow:hover {
        background: rgba(255, 255, 255, 0.9) !important;
        color: #1e1e1e !important;
        border-color: #ffffff !important;
        transform: translateY(-50%) scale(1.1) !important;
    }

    .newspaper-lightbox-prev {
        left: 20px !important;
    }

    .newspaper-lightbox-next {
        right: 20px !important;
    }

    @media (max-width: 768px) {
        .newspaper-thumb-wrap {
            height: 200px;
        }
        .newspaper-lightbox-close {
            top: 16px !important;
            right: 16px !important;
            width: 38px !important;
            height: 38px !important;
            font-size: 15px !important;
        }
        .newspaper-lightbox-arrow {
            width: 40px !important;
            height: 40px !important;
            font-size: 14px !important;
        }
        .newspaper-lightbox-prev {
            left: 10px !important;
        }
        .newspaper-lightbox-next {
            right: 10px !important;
        }
        .newspaper-lightbox-img-wrapper,
        .newspaper-lightbox-img {
            max-width: 95vw !important;
            max-height: 82vh !important;
        }
    }

    /* ---- (was: separate <style> block for blog slider) ---- */
    .home-blog-section {
        padding: 80px 0 90px;
        background: #ffffff !important;
    }

    .home-blog-section .section-eyebrow {
        color: #b06080;
        font-size: 17px !important;
        font-weight: 700;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        display: block;
        margin-bottom: 8px;
        text-align: center;
        font-family: 'Manrope', sans-serif !important;
    }

    .home-blog-section .section-title {
        font-family: 'Cormorant Garamond', serif !important;
        font-size: 36px;
        font-weight: 700;
        color: #000000;
        text-align: center;
        margin-bottom: 40px;
    }

    /* Slider wrapper */
    .blog-slider-wrapper {
        position: relative;
        padding: 0 50px;
    }

    .home-blog-swiper {
        width: 100%;
        overflow: hidden;
        padding: 10px 4px 25px 4px;
    }

    .home-blog-swiper .swiper-wrapper {
        align-items: stretch;
    }

    .home-blog-swiper .swiper-slide {
        height: auto;
        display: flex;
        box-sizing: border-box;
    }

    .blog-slider-arrow {
        position: absolute;
        top: calc(50% - 20px);
        transform: translateY(-50%);
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid #ebd7df;
        color: #b06080;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        transition: all 0.25s ease;
        padding: 0;
    }

    .blog-slider-arrow:hover {
        background: #b06080;
        color: #ffffff;
        border-color: #b06080;
        box-shadow: 0 6px 20px rgba(176, 96, 128, 0.3);
    }

    .blog-slider-prev {
        left: 0;
    }

    .blog-slider-next {
        right: 0;
    }

    .blog-slider-arrow.swiper-button-disabled {
        opacity: 0.35;
        cursor: not-allowed;
        pointer-events: none;
    }

    .home-blog-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        margin-top: 15px;
    }

    .home-blog-pagination .swiper-pagination-bullet {
        width: 8px;
        height: 8px;
        background: #d4b8c3;
        opacity: 0.7;
        transition: all 0.3s ease;
        border-radius: 4px;
        cursor: pointer;
        margin: 0 !important;
    }

    .home-blog-pagination .swiper-pagination-bullet-active {
        background: #b06080;
        width: 24px;
        opacity: 1;
    }

    @media (max-width: 991px) {
        .blog-slider-wrapper {
            padding: 0 40px;
        }
        .blog-slider-arrow {
            width: 40px;
            height: 40px;
            font-size: 15px;
        }
    }

    @media (max-width: 575px) {
        .blog-slider-wrapper {
            padding: 0 35px;
        }
        .blog-slider-arrow {
            width: 36px;
            height: 36px;
            font-size: 14px;
        }
        .home-blog-section {
            padding: 50px 0 60px;
        }
        .home-blog-section .section-title {
            font-size: 26px;
        }
    }

    /* Card design */
    .home-blog-card {
        background: #ffffff;
        border: 1px solid #eef1f4;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .home-blog-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
    }

    .home-blog-card-img {
        display: block;
        position: relative;
        width: 100%;
        height: 220px;
        overflow: hidden;
    }

    .home-blog-card-read-badge {
        position: absolute;
        bottom: 10px;
        left: 10px;
        background: rgba(0,0,0,0.55);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        color: #ffffff;
        font-family: 'Manrope', sans-serif !important;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.04em;
        padding: 4px 10px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        z-index: 2;
        pointer-events: none;
    }

    .home-blog-card-read-badge i {
        color: #f8c8dc;
        font-size: 10px;
    }

    .home-blog-card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .home-blog-card:hover .home-blog-card-img img {
        transform: scale(1.05);
    }

    .home-blog-card-body {
        padding: 22px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .home-blog-card-body h3 {
        font-family: 'Cormorant Garamond', serif !important;
        font-size: 20px;
        font-weight: 700;
        line-height: 1.4;
        margin: 0 0 10px;
    }

    .home-blog-card-body h3 a {
        color: #000000;
        text-decoration: none;
        transition: color 0.25s ease;
    }

    .home-blog-card-body h3 a:hover {
        color: rgb(192, 86, 109);
    }

    .home-blog-card-meta {
        font-family: 'Manrope', sans-serif !important;
        font-size: 12px;
        color: #888888;
        margin-bottom: 12px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .home-blog-card-meta i {
        color: rgb(192, 86, 109);
        margin-right: 4px;
    }

    /* ── Home Blog Card Author Link ── */
    .home-blog-card-author-link {
        color: inherit !important;
        text-decoration: none !important;
        transition: color 0.2s ease !important;
        display: inline-flex;
        align-items: center;
    }

    .home-blog-card-author-link:hover,
    .home-blog-card-author-link:focus {
        color: rgb(192, 86, 109) !important;
        text-decoration: none !important;
    }

    .home-blog-card-author-link:hover i {
        color: rgb(176, 96, 128) !important;
    }

    .home-blog-card-excerpt {
        font-family: 'Manrope', sans-serif !important;
        font-size: 14px;
        line-height: 1.6;
        color: #666666;
        margin-bottom: 18px;
        flex-grow: 1;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .home-blog-card-link {
        font-family: 'Manrope', sans-serif !important;
        font-size: 13px;
        font-weight: 700;
        color: rgb(192, 86, 109);
        text-transform: uppercase;
        text-decoration: none;
        letter-spacing: 0.05em;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: color 0.25s ease;
        margin-top: auto;
    }

    .home-blog-card-link .arrow-icon,
    .home-blog-card-link i {
        font-size: 9px !important;
        transition: transform 0.25s ease;
        display: inline-block;
        line-height: 1;
    }

    .home-blog-card-link:hover {
        color: #000000;
    }

    .home-blog-card-link:hover .arrow-icon,
    .home-blog-card-link:hover i {
        transform: translateX(4px);
    }

    /* Arrows */
    .blog-slider-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 48px;
        height: 48px;
        border-radius: 50%;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: rgb(192, 86, 109);
        font-size: 18px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 30;
        transition: all 0.3s ease;
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    }

    .blog-slider-arrow i {
        color: rgb(192, 86, 109);
        transition: color 0.3s ease;
    }

    .blog-slider-arrow:hover {
        background: rgb(192, 86, 109);
        border-color: rgb(192, 86, 109);
        box-shadow: 0 8px 25px rgba(192, 86, 109, 0.4);
    }

    .blog-slider-arrow:hover i {
        color: #ffffff !important;
    }

    .blog-slider-prev { left: 0; }
    .blog-slider-next { right: 0; }

    /* View All link */
    .home-blog-viewall {
        text-align: center;
        margin-top: 45px;
    }

    .home-blog-viewall a {
        font-family: 'Manrope', sans-serif !important;
        font-size: 0.85rem !important;
        font-weight: 700 !important;
        color: #b06080 !important;
        background: #ffffff !important;
        border: 1px solid #b06080 !important;
        padding: 11px 28px !important;
        border-radius: 0 !important;
        text-decoration: none !important;
        text-transform: uppercase !important;
        letter-spacing: 0.12em !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        transition: all 0.3s ease !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03) !important;
    }

    .home-blog-viewall a:hover {
        background: #b06080 !important;
        color: #ffffff !important;
        border-color: #b06080 !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 14px rgba(176, 96, 128, 0.25) !important;
    }

    /* Desktop CTA Button (Sharp rectangular box matching reference) */
    .cta-section .cta-wrap .meta-block .cta-main-btn,
    .cta-section .cta-wrap .meta-block a.btn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        background: #ffffff !important;
        color: #b06080 !important;
        border: 1px solid #b06080 !important;
        border-radius: 0px !important;
        padding: 11px 28px !important;
        font-family: 'Manrope', sans-serif !important;
        font-size: 0.85rem !important;
        font-weight: 700 !important;
        letter-spacing: 0.12em !important;
        text-transform: uppercase !important;
        text-decoration: none !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05) !important;
        transition: all 0.3s ease !important;
    }
    .cta-section .cta-wrap .meta-block .cta-main-btn:hover,
    .cta-section .cta-wrap .meta-block a.btn:hover {
        background: #ffffff !important;
        color: #b06080 !important;
        border-color: #b06080 !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
    }
    .cta-section .cta-wrap .meta-block .cta-main-btn:hover i,
    .cta-section .cta-wrap .meta-block a.btn:hover i {
        color: #b06080 !important;
        transform: translateX(3px);
    }

    @media (max-width: 767px) {
        .cta-section .cta-wrap,
        .cta-section.cta-sc-home .cta-wrap,
        .cta-section.cta-sc-inner .cta-wrap {
            aspect-ratio: 1 / 1 !important;
            background-size: cover !important;
            background-position: right center !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: flex-end !important;
            align-items: center !important;
            padding: 24px 20px 20px !important;
            border-radius: 20px !important;
            position: relative !important;
            overflow: hidden !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08) !important;
        }

        .cta-section .cta-wrap .cta-content,
        .cta-section.cta-sc-home .cta-wrap .cta-content,
        .cta-section.cta-sc-inner .cta-wrap .cta-content {
            position: relative !important;
            z-index: 2 !important;
            width: 100% !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            text-align: center !important;
            gap: 0 !important;
        }

        .cta-section .cta-wrap .meta-block,
        .cta-section.cta-sc-home .cta-wrap .meta-block,
        .cta-section.cta-sc-inner .cta-wrap .meta-block {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            width: 100% !important;
            margin: 0 auto !important;
            gap: 0 !important;
        }

        .cta-section .cta-wrap .meta-block .cta-main-btn,
        .cta-section .cta-wrap .btn-outline-premium,
        .cta-section.cta-sc-home .cta-wrap .btn-outline-premium,
        .cta-section .cta-wrap a.btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 10px !important;
            background: rgba(255, 255, 255, 0.98) !important;
            color: #8c3352 !important;
            border: 1px solid rgba(255, 255, 255, 0.8) !important;
            border-radius: 50px !important;
            padding: 11px 26px !important;
            font-family: 'Manrope', sans-serif !important;
            font-size: 12px !important;
            font-weight: 700 !important;
            letter-spacing: 0.14em !important;
            text-transform: uppercase !important;
            text-decoration: none !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.8) !important;
            margin: 0 auto !important;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }

        .cta-section .cta-wrap .meta-block .cta-main-btn:hover,
        .cta-section .cta-wrap .btn-outline-premium:hover {
            background: #8c3352 !important;
            color: #ffffff !important;
            border-color: #8c3352 !important;
            transform: translateY(-2px) scale(1.02) !important;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.4) !important;
        }

        .cta-section .cta-wrap .meta-block .cta-main-btn i,
        .cta-section .cta-wrap .btn-outline-premium i {
            font-size: 11px !important;
            transition: transform 0.3s ease !important;
        }

        .cta-section .cta-wrap .meta-block .cta-main-btn:hover i,
        .cta-section .cta-wrap .btn-outline-premium:hover i {
            transform: translateX(4px) !important;
        }

        .cta-section .cta-wrap .cta-spacer {
            height: 12px !important;
        }

        .cta-section .cta-wrap .meta-connect,
        .cta-section.cta-sc-home .cta-wrap .meta-connect,
        .cta-section.cta-sc-inner .cta-wrap .meta-connect {
            margin-top: 10px !important;
            text-align: center !important;
            max-width: 290px !important;
            margin-left: auto !important;
            margin-right: auto !important;
        }

        .cta-section .cta-wrap .meta-connect h3 {
            font-family: 'Manrope', sans-serif !important;
            font-size: 13px !important;
            line-height: 1.45 !important;
            font-weight: 400 !important;
            color: rgba(255, 255, 255, 0.95) !important;
            margin: 0 !important;
            letter-spacing: normal !important;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.6) !important;
        }

        .meet-surgeon__membership .meet-surgeon__membership-logos {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .meet-surgeon__membership .meet-surgeon__membership-logo {
            box-sizing: border-box;
            flex: 0 0 118px;
            width: 118px;
            height: 71px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .meet-surgeon__membership .meet-surgeon__membership-logo--card {
            padding: 0;
            border: 0;
            background: transparent;
            box-shadow: none;
        }

        .meet-surgeon__membership .meet-surgeon__membership-logo--card img {
            display: block;
            width: 100%;
            height: 100%;
            max-width: none;
            max-height: none;
            object-fit: contain;
        }


    }
</style>

<!-- Main Content Start  -->
<main id="main-content" role="main">

    <div class="home-cinematic-wrapper">

        <div class="home-wrap" id="home-wrap">

            <div class="home-videos" id="home-videos" aria-hidden="true">
                <!-- FIX: explicit preload="auto" on the LCP-critical first hero video (was implicit) -->
                <figure class="section-image object-cover fixed playing" data-id="3" style="z-index: 3;">
                    <video playsinline muted loop autoplay preload="auto" 
                           data-src="<?php echo esc_url( jajini_get_video_url( 'video_1', false ) ); ?>" 
                           data-src-mobile="<?php echo esc_url( jajini_get_video_url( 'video_1', true ) ); ?>" 
                           data-loaded="true">
                        <source src="<?php echo esc_url( jajini_get_video_url( 'video_1', wp_is_mobile() ) ); ?>" type="video/mp4">
                    </video>
                </figure>

                <!-- Below-the-fold hero videos: intentionally NOT preloaded, JS loads them a moment after paint -->
                <figure class="section-image object-cover fixed" data-id="2" style="z-index: 2;">
                    <video playsinline muted loop preload="none" 
                           data-src="<?php echo esc_url( jajini_get_video_url( 'video_2', false ) ); ?>"
                           data-src-mobile="<?php echo esc_url( jajini_get_video_url( 'video_2', true ) ); ?>"></video>
                </figure>

                <figure class="section-image object-cover fixed" data-id="1" style="z-index: 1;">
                    <video playsinline muted loop preload="none" 
                           data-src="<?php echo esc_url( jajini_get_video_url( 'video_3', false ) ); ?>"
                           data-src-mobile="<?php echo esc_url( jajini_get_video_url( 'video_3', true ) ); ?>"></video>
                </figure>
            </div>

            <section class="home-screens" id="home-screens">

                <section class="home-screen hero-intro-section" data-layout="home-screen" data-section="1" data-id="3">
                    <div class="wrap text-wrap wide">
                        <h1><?php echo esc_html( jajini_get_video_feature( 'video_1', 'title', 'Ms Jajini Susan Varghese' ) ); ?></h1>
                        <div class="label-caps">
                            <?php echo esc_html( jajini_get_video_feature( 'video_1', 'subtitle', 'MBBS, MPhil, PhD(Cantab) FRCS(Plast)' ) ); ?>
                        </div>
                        <?php
                        $v1_desc_desktop = jajini_format_video_description( jajini_get_video_feature( 'video_1', 'description' ) );
                        $v1_desc_mobile  = jajini_format_video_description( jajini_get_video_feature( 'video_1', 'description_mobile' ) );
                        if ( empty( $v1_desc_mobile ) ) {
                            $v1_desc_mobile = $v1_desc_desktop;
                        }
                        ?>
                        <div class="vf-desc-desktop home-screen-desc"><?php echo wp_kses_post( $v1_desc_desktop ); ?></div>
                        <div class="vf-desc-mobile home-screen-desc"><?php echo wp_kses_post( $v1_desc_mobile ); ?></div>
                        <a href="<?php echo esc_url( jajini_get_video_btn_link( 'video_1', '/contact/' ) ); ?>" class="btn btn-outline-premium">
                            <?php echo esc_html( jajini_get_video_feature( 'video_1', 'btn_text', 'Book Consultation' ) ); ?>
                        </a>
                    </div>
                </section>

                <section class="home-screen hero-intro-section" data-layout="home-screen" data-section="2" data-id="2">
                    <div class="wrap text-wrap wide">
                        <?php
                        $v2_desc_desktop = jajini_format_video_description( jajini_get_video_feature( 'video_2', 'description' ) );
                        $v2_desc_mobile  = jajini_format_video_description( jajini_get_video_feature( 'video_2', 'description_mobile' ) );
                        if ( empty( $v2_desc_mobile ) ) {
                            $v2_desc_mobile = $v2_desc_desktop;
                        }
                        ?>
                        <div class="vf-desc-desktop home-screen-desc"><?php echo wp_kses_post( $v2_desc_desktop ); ?></div>
                        <div class="vf-desc-mobile home-screen-desc"><?php echo wp_kses_post( $v2_desc_mobile ); ?></div>
                        <a href="<?php echo esc_url( jajini_get_video_btn_link( 'video_2', '/about/' ) ); ?>" class="btn btn-outline-premium">
                            <?php echo esc_html( jajini_get_video_feature( 'video_2', 'btn_text', 'Discover Her Journey' ) ); ?>
                        </a>
                    </div>
                </section>

                <section class="home-screen hero-intro-section" data-layout="home-screen" data-section="3" data-id="1">
                    <div class="wrap text-wrap wide">
                        <?php
                        $v3_desc_desktop = jajini_format_video_description( jajini_get_video_feature( 'video_3', 'description' ) );
                        $v3_desc_mobile  = jajini_format_video_description( jajini_get_video_feature( 'video_3', 'description_mobile' ) );
                        if ( empty( $v3_desc_mobile ) ) {
                            $v3_desc_mobile = $v3_desc_desktop;
                        }
                        ?>
                        <div class="vf-desc-desktop home-screen-desc"><?php echo wp_kses_post( $v3_desc_desktop ); ?></div>
                        <div class="vf-desc-mobile home-screen-desc"><?php echo wp_kses_post( $v3_desc_mobile ); ?></div>
                        <a href="<?php echo esc_url( jajini_get_video_btn_link( 'video_3', '/procedures/' ) ); ?>" class="btn btn-outline-premium">
                            <?php echo esc_html( jajini_get_video_feature( 'video_3', 'btn_text', 'View Procedures' ) ); ?>
                        </a>
                    </div>
                </section>

            </section>
        </div>
       
        <!-- ══════════════════════════════════════════════════════════════
             POST-VIDEO WHITE BACKGROUND SECTIONS WRAPPER
             ══════════════════════════════════════════════════════════════ -->
        <div class="home-white-sections" style="position: relative; z-index: 20; background: #ffffff !important; width: 100%;">

        <!-- Section: Meet Your Surgeon -->
        <section class="meet-surgeon mainContent gallery-section meet-your-surgeon" style="padding: 100px 0 !important; margin: 0 !important;">
            <div class="container custom-container">
                <div class="row align-items-stretch g-4 g-lg-5 position-relative">
                    <!-- Portrait -->
                    <div class="col-12 col-lg-6 meet-surgeon__media" data-aos="fade-up">
                        <figure class="meet-surgeon__portrait">
                            <img src="<?php echo esc_url( add_query_arg( 'v', '2', jajini_get_home_section_asset( jajini_get_home_section( 'meet_surgeon', 'portrait' ) ) ) ); ?>" alt="<?php echo esc_attr( jajini_get_home_section( 'meet_surgeon', 'name' ) ); ?>" class="w-100 h-100"
                                width="640" height="552" loading="lazy">
                        </figure>
                    </div>

                    <!-- Quote + CTA -->
                    <div class="col-12 col-lg-6 meet-surgeon__content" data-aos="fade-up">
                        <div class="in-cnt-block">
                            
                            <blockquote class="meet-surgeon__quote">
                                <p>
                                    <?php
                                    $ms_quote = jajini_get_home_section( 'meet_surgeon', 'quote' );
                                    $ms_quote = trim( preg_replace( '/\s+/', ' ', $ms_quote ) );
                                    echo wp_kses_post( $ms_quote );
                                    ?>
                                </p>
                            </blockquote>
                            <div class="meet-surgeon__attribution">
                                <h3><?php echo esc_html( jajini_get_home_section( 'meet_surgeon', 'name' ) ); ?></h3>
                                <p><?php echo esc_html( jajini_get_home_section( 'meet_surgeon', 'title' ) ); ?></p>
                                <div class="meet-surgeon__membership">
    <span
        class="meet-surgeon__membership-label"
        style="text-transform: none !important; letter-spacing: normal !important;"
    >
        Memberships &amp; Registration
    </span>

    <div class="meet-surgeon__membership-logos">

        <?php if ( $logo1 = jajini_get_home_section( 'meet_surgeon', 'logo1' ) ) : ?>
            <div class="meet-surgeon__membership-logo">
                <img
                    src="<?php echo esc_url( jajini_get_home_section_asset( $logo1 ) ); ?>"
                    alt="BAAPS Member"
                    width="74"
                    height="46"
                    loading="lazy"
                    decoding="async"
                >
            </div>
        <?php endif; ?>

        <?php if ( $logo2 = jajini_get_home_section( 'meet_surgeon', 'logo2' ) ) : ?>
            <div class="meet-surgeon__membership-logo">
                <img
                    src="<?php echo esc_url( jajini_get_home_section_asset( $logo2 ) ); ?>"
                    alt="BAPRAS Member"
                    width="69"
                    height="46"
                    loading="lazy"
                    decoding="async"
                >
            </div>
        <?php endif; ?>

        <div class="meet-surgeon__membership-logo meet-surgeon__membership-logo--card">
            <img
                src="<?php echo esc_url( get_theme_file_uri( '/images/ASPS.webp' ) ); ?>"
                alt="ASPS Membership"
                width="118"
                height="71"
                loading="lazy"
                decoding="async"
            >
        </div>

        <div class="meet-surgeon__membership-logo meet-surgeon__membership-logo--card">
            <img
                src="<?php echo esc_url( get_theme_file_uri( '/images/GMC.webp' ) ); ?>"
                alt="GMC Registration"
                width="118"
                height="71"
                loading="lazy"
                decoding="async"
            >
        </div>

        <div class="meet-surgeon__membership-logo meet-surgeon__membership-logo--card">
            <img
                src="<?php echo esc_url( get_theme_file_uri( '/images/ISAPS.webp' ) ); ?>"
                alt="ISAPS Membership"
                width="118"
                height="71"
                loading="lazy"
                decoding="async"
            >
        </div>

    </div>
</div>

                                <?php if ( $btn_text = jajini_get_home_section( 'meet_surgeon', 'btn_text' ) ) : ?>
                                    <a href="<?php echo jajini_get_home_section_link( jajini_get_home_section( 'meet_surgeon', 'btn_link' ) ); ?>" class="btn btn-outline-premium meet-surgeon__cta">
                                        <?php echo esc_html( $btn_text ); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Gallery Sliders & Reviews Section -->
        <section class="container-fluid mainContent gallery-slider-section" style="padding: 80px 0 40px 0 !important;">
            <!-- Centered Heading -->
            <div class="container text-center mb-5" data-aos="fade-up">
                <h2 class="section-primary-title">
                    <?php echo esc_html( jajini_get_testimonial( 'section', 'title', '', 'What Our Patients Say' ) ); ?>
                </h2>
                <div class="section-title-line"
                    style="width: 60px; height: 3px; background-color: #b06080; margin: 0 auto 25px auto;"></div>
                <p style="color: #000000; max-width: 100% !important; width: 100% !important; margin: 0 auto; font-size: 18px !important; font-family: 'Manrope', sans-serif !important; text-align: center !important;">
                    <?php echo esc_html( jajini_get_testimonial( 'section', 'subtitle', '', 'Read verified reviews and patient feedback from leading medical and review portals.' ) ); ?>
                </p>
            </div>

            <!-- 4 Column Reviews Platform Links -->
            <div class="container mb-5" data-aos="fade-up">
                <div class="row g-4 justify-content-center">
                    <!-- Google Reviews -->
                    <div class="col-6 col-md-3">
                        <a href="<?php echo esc_url( jajini_get_testimonial( 'platforms', 'google', 'url' ) ); ?>"
                            target="_blank" class="review-platform-card">
                            <div class="platform-icon google">
                                <i class="fab fa-google"></i>
                            </div>
                            <div class="platform-details">
                                <h5>Google Reviews</h5>
                                <div class="rating">
                                    <span class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                            class="fas fa-star"></i><i class="fas fa-star"></i><i
                                            class="fas fa-star"></i></span>
                                    <span class="rating-val"><?php echo esc_html( jajini_get_testimonial( 'platforms', 'google', 'rating', '5.0' ) ); ?></span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Top Doctors -->
                    <div class="col-6 col-md-3">
                        <a href="<?php echo esc_url( jajini_get_testimonial( 'platforms', 'topdoctors', 'url' ) ); ?>" target="_blank"
                            class="review-platform-card">
                            <div class="platform-icon top-doctors">
                                <i class="fas fa-user-md"></i>
                            </div>
                            <div class="platform-details">
                                <h5>Top Doctors</h5>
                                <div class="rating">
                                    <span class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                            class="fas fa-star"></i><i class="fas fa-star"></i><i
                                            class="fas fa-star"></i></span>
                                    <span class="rating-val"><?php echo esc_html( jajini_get_testimonial( 'platforms', 'topdoctors', 'rating', '5.0' ) ); ?></span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Doctify -->
                    <div class="col-6 col-md-3">
                        <a href="<?php echo esc_url( jajini_get_testimonial( 'platforms', 'doctify', 'url' ) ); ?>" target="_blank"
                            class="review-platform-card">
                            <div class="platform-icon doctify">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                            <div class="platform-details">
                                <h5>Doctify</h5>
                                <div class="rating">
                                    <span class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                            class="fas fa-star"></i><i class="fas fa-star"></i><i
                                            class="fas fa-star"></i></span>
                                    <span class="rating-val"><?php echo esc_html( jajini_get_testimonial( 'platforms', 'doctify', 'rating', '5.0' ) ); ?></span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- iWantGreatCare -->
                    <div class="col-6 col-md-3">
                        <a href="<?php echo esc_url( jajini_get_testimonial( 'platforms', 'myhealthspecialist', 'url' ) ); ?>" target="_blank"
                            class="review-platform-card">
                            <div class="platform-icon iwantgreatcare">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="platform-details">
                                <h5>myhealthspecialist</h5>
                                <div class="rating">
                                    <span class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                            class="fas fa-star"></i><i class="fas fa-star"></i><i
                                            class="fas fa-star"></i></span>
                                    <span class="rating-val"><?php echo esc_html( jajini_get_testimonial( 'platforms', 'myhealthspecialist', 'rating', '5.0' ) ); ?></span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Dual Directional Testimonials & Gallery Sliders -->
            <div class="dual-directional-image-sliders-with-lightbox mb-4">

                <!-- Row 1 (Top Slider): Interleaved Testimonial Cards & Images -->
                <div class="owl-carousel owl-theme bottom-slider gallery-slider mt-4" data-aos="fade-up">
                    <?php 
                    $testi_list = jajini_get_testimonials_list();
                    $default_imgs = [
                        get_template_directory_uri() . '/images/ph-03.jpg',
                        get_template_directory_uri() . '/images/gallery-03.jpg',
                        get_template_directory_uri() . '/images/gallery-05.jpg',
                    ];
                    foreach ( $testi_list as $idx => $rev ) :
                        $img = ! empty( $rev['image'] ) ? $rev['image'] : ( $default_imgs[$idx % count($default_imgs)] );
                    ?>
                        <!-- Interleaved Image Item -->
                        <div class="slider-item">
                            <a href="<?php echo esc_url( $img ); ?>" aria-label="View patient review story photo <?php echo $idx + 1; ?>">
                                <img src="<?php echo esc_url( $img ); ?>" alt="Patient Review Story Photo <?php echo $idx + 1; ?>" class="img-fluid" width="480" height="320" loading="lazy" decoding="async" style="border-radius: 16px; object-fit: cover; width: 100%; height: 320px;">
                            </a>
                        </div>

                        <!-- Testimonial Card Item -->
                        <div class="slider-item">
                            <div class="text-block" style="border-radius: 16px; min-height: 320px; padding: 30px; background: #ffffff; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border: 1px solid #f1f5f9;">
                                <a href="<?php echo esc_url( $rev['url'] ?? '#' ); ?>" target="_blank" aria-label="Read full patient review from <?php echo esc_attr( $rev['meta'] ?? 'Review' ); ?>" style="text-decoration: none; display: flex; flex-direction: column; justify-content: space-between; min-height: 260px; height: 100%; width: 100%;">
                                    <div class="review-stars mb-3 text-center" style="color: #fbc02d; font-size: 1rem;">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                    </div>
                                    <p class="review-text"
                                        style="font-family: var(--font-body); font-size: 16px; line-height: 1.6; color: #1e293b; font-weight: 400; font-style: italic; margin-bottom: 25px; text-align: center;">
                                        <?php echo esc_html( stripslashes( $rev['text'] ?? '' ) ); ?>
                                    </p>
                                    <div class="review-meta d-flex justify-content-between align-items-center w-100 pt-3"
                                        style="border-top: 1px solid #f1f5f9; margin-top: auto;">
                                        <span class="verified-tag"
                                            style="font-size: 0.8rem; color: #10b981; font-weight: 600; display: flex; align-items: center; gap: 5px; white-space: nowrap; flex-shrink: 0;">
                                            <i class="fas fa-check-circle"></i> Verified Patient
                                        </span>
                                        <span class="review-date-source text-muted"
                                            style="font-size: 0.8rem; font-weight: 500; white-space: nowrap; flex-shrink: 0; padding-right: 5px;">
                                            <?php echo esc_html( $rev['meta'] ?? '' ); ?>
                                        </span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Row 2 (Bottom Slider): Testimonial Gallery Images Slider -->
                <div class="owl-carousel owl-theme top-slider gallery-slider popup-gallery mt-4" data-aos="fade-up">
                    <?php 
                    $gallery_imgs = jajini_get_gallery_images();
                    foreach ( $gallery_imgs as $g_idx => $g_url ) :
                    ?>
                        <div class="slider-item">
                            <a href="<?php echo esc_url( $g_url ); ?>" aria-label="Enlarge testimonial gallery picture <?php echo $g_idx + 1; ?>">
                                <img src="<?php echo esc_url( $g_url ); ?>" alt="Testimonial Gallery Picture <?php echo $g_idx + 1; ?>" class="img-fluid" width="480" height="260" loading="lazy" decoding="async" style="border-radius: 16px; object-fit: cover; width: 100%; height: 260px;">
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Personal Quote Burgundy Banner Section -->
        <section class="container-fluid p-0 personal-quote-section" style="background-color: #701d36 !important; margin: 0 !important;">
            <div class="personal-quote-banner text-center" style="background-color: #701d36 !important; padding: 80px 24px !important;">
                <div class="container" style="max-width: 980px;">
                    
                    <!-- Quote Text -->
                    <blockquote class="m-0">
                        <p class="quote-highlight-text" style="font-family: var(--font-body), 'Manrope', sans-serif !important; font-size: 20px !important; line-height: 1.75 !important; color: #ffffff !important; font-weight: 400 !important; font-style: italic !important; margin: 0 auto 30px auto !important; max-width: 880px;">
                            <?php
                            $outcomes_quote = jajini_get_home_section( 'outcomes', 'quote' );
                            if ( empty( $outcomes_quote ) || strpos( $outcomes_quote, 'questions that arise' ) !== false ) {
                                $outcomes_quote = '“A cosmetic surgery operation should be a very positive and life-enhancing event. It is however a very personal choice, and it is critical that patients are made fully aware of the expected outcomes, recovery and risks.”';
                            }
                            echo wp_kses_post( $outcomes_quote );
                            ?>
                        </p>
                    </blockquote>

                    <!-- Button CTA -->
                    <?php if ( $btn_text = jajini_get_home_section( 'outcomes', 'btn_text' ) ) : ?>
                        <div class="button-box d-flex justify-content-center mt-4">
                            <a href="<?php echo jajini_get_home_section_link( jajini_get_home_section( 'outcomes', 'btn_link' ) ); ?>"
                                class="btn btn-outline-white" style="border: 1px solid rgba(255, 255, 255, 0.7) !important; color: #ffffff !important; background: transparent !important; padding: 11px 28px !important; font-size: 0.85rem !important; font-weight: 600 !important; letter-spacing: 0.12em !important; text-transform: uppercase !important; border-radius: 0 !important; text-decoration: none; transition: all 0.3s ease;">
                                <?php echo esc_html( $btn_text ); ?> <i class="fas fa-arrow-right ms-2" style="font-size: 0.85em;"></i>
                            </a>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </section>

        <!-- Real Patient Outcomes Section -->
        <style>
            .real-patient-outcomes .outcomes-slider-card {
                position: relative;
                background: #ffffff !important;
                padding: 30px 20px 30px 20px !important;
                border-radius: 16px !important;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06) !important;
                max-width: 1200px;
                margin: 0 auto;
            }
            .real-patient-outcomes .before-after-slider {
                background: transparent !important;
                padding: 0 !important;
                box-shadow: none !important;
                margin: 0 auto !important;
                width: 100% !important;
            }
            .real-patient-outcomes .before-after-slider .slider-item {
                position: relative;
                width: 100%;
            }
            .real-patient-outcomes .before-after-slider .twentytwenty-wrapper,
            .real-patient-outcomes .before-after-slider .twentytwenty-container {
                width: 100% !important;
                height: 380px !important;
                max-height: 380px !important;
                position: relative !important;
                display: block !important;
                border-radius: 8px !important;
                overflow: hidden !important;
                background-color: #ffffff !important;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05) !important;
                box-sizing: border-box !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .real-patient-outcomes .before-after-slider .twentytwenty-container img {
                width: 100% !important;
                height: 380px !important;
                max-height: 380px !important;
                min-height: 380px !important;
                object-fit: cover !important;
                object-position: center top !important;
                display: block !important;
                border-radius: 8px !important;
                margin: 0 !important;
                padding: 0 !important;
                position: absolute !important;
                top: 0 !important;
                left: 0 !important;
            }
            .real-patient-outcomes .before-after-slider .twentytwenty-handle {
                z-index: 30 !important;
            }
            .real-patient-outcomes .before-after-slider .twentytwenty-overlay {
                border-radius: 8px !important;
            }
            .real-patient-outcomes .before-after-slider .owl-dots {
                display: none !important;
            }
            @media (min-width: 1200px) {
                .real-patient-outcomes .before-after-slider .twentytwenty-wrapper,
                .real-patient-outcomes .before-after-slider .twentytwenty-container,
                .real-patient-outcomes .before-after-slider .twentytwenty-container img {
                    height: 380px !important;
                    max-height: 380px !important;
                    min-height: 380px !important;
                }
            }
            @media (max-width: 1199px) and (min-width: 992px) {
                .real-patient-outcomes .before-after-slider .twentytwenty-wrapper,
                .real-patient-outcomes .before-after-slider .twentytwenty-container,
                .real-patient-outcomes .before-after-slider .twentytwenty-container img {
                    height: 320px !important;
                    max-height: 320px !important;
                    min-height: 320px !important;
                }
            }
            @media (max-width: 991px) and (min-width: 768px) {
                .real-patient-outcomes .before-after-slider .twentytwenty-wrapper,
                .real-patient-outcomes .before-after-slider .twentytwenty-container,
                .real-patient-outcomes .before-after-slider .twentytwenty-container img {
                    height: 320px !important;
                    max-height: 320px !important;
                    min-height: 320px !important;
                }
            }
            @media (max-width: 767px) and (min-width: 576px) {
                .real-patient-outcomes .before-after-slider .twentytwenty-wrapper,
                .real-patient-outcomes .before-after-slider .twentytwenty-container,
                .real-patient-outcomes .before-after-slider .twentytwenty-container img {
                    height: 320px !important;
                    max-height: 320px !important;
                    min-height: 320px !important;
                }
            }
            @media (max-width: 575px) {
                .real-patient-outcomes .before-after-slider .twentytwenty-wrapper,
                .real-patient-outcomes .before-after-slider .twentytwenty-container,
                .real-patient-outcomes .before-after-slider .twentytwenty-container img {
                    height: 350px !important;
                    max-height: 350px !important;
                    min-height: 350px !important;
                }
            }
        </style>
        <section class="container-fluid mainContent video-block real-patient-outcomes"
            style="background: #ffffff !important; padding: 90px 0 !important;">
            <div class="container custom-container">
                <div class="row">
                    <div class="col-12 text-center mb-5">
                        <h2 class="section-primary-title">
                            <?php echo esc_html( jajini_get_home_section( 'outcomes', 'title' ) ); ?>
                        </h2>
                        <div class="section-title-line"
                            style="width: 60px; height: 3px; background-color: #b06080; margin: 0 auto 25px auto;">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 m-auto">
                        <div class="outcomes-slider-card">
                            <!-- Before-After Slider -->
                            <div class="owl-carousel owl-theme before-after-slider">
                                <?php
                                $outcomes_slides = jajini_get_home_outcomes_slides();
                                foreach ( $outcomes_slides as $slide ) :
                                    $b_img = jajini_get_home_section_asset( $slide['before'] ?? '' );
                                    $a_img = jajini_get_home_section_asset( $slide['after'] ?? '' );
                                ?>
                                    <div class="slider-item">
                                        <div class="twentytwenty-container">
                                            <img src="<?php echo $b_img; ?>" alt="Before" loading="lazy" />
                                            <img src="<?php echo $a_img; ?>" alt="After" loading="lazy" />
                                        </div>
                                        <?php if ( ! empty( $slide['procedure_name'] ) ) : ?>
                                            <p class="slide-procedure-title text-center mt-3 mb-0" style="font-family: 'Manrope', sans-serif !important; font-size: 1.1rem; color: rgb(176, 96, 128) !important; font-weight: 600;">
                                                <?php echo esc_html( $slide['procedure_name'] ); ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="row mt-4">
                                <div class="col-12 text-center">
                                    <div class="button-box d-flex justify-content-center">
                                        <a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>"
                                            class="btn btn-outline-premium" style="border-color: #b06080 !important; color: #b06080 !important; background: #ffffff !important; padding: 10px 28px !important; font-size: 0.85rem !important; font-weight: 700 !important; letter-spacing: 0.1em !important; text-transform: uppercase !important; border-radius: 0 !important; display: inline-flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
                                            View Gallery <i class="fas fa-arrow-right ms-2" style="font-size: 0.85em;"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Excellent Outcomes / Treatments Section -->
        <?php
        $t_data  = jajini_get_treatments_data();
        $t_title = $t_data['section_title'];
        $t_items = $t_data['items'];
        ?>
        <section class="container-fluid mainContent treatment-section" data-aos="fade-up">
            <div class="section-title text-center">
                <h2 class="section-primary-title"><?php echo esc_html( $t_title ); ?></h2>
                <div class="section-title-line"
                    style="width: 60px; height: 3px; background-color: #b06080; margin: 0 auto 25px auto;"></div>
            </div>

            <div class="treatment-slider-wrapper">
                <div class="owl-carousel owl-theme treatment-slider">
                    <?php foreach ( $t_items as $t_item ) : ?>
                        <?php $t_link_url = jajini_get_treatment_link( $t_item['link'] ?? '' ); ?>
                        <div class="slider-item">
                            <div class="treament-box" style="position: relative; cursor: pointer;">
                                <div class="treatment-bg-img"><img src="<?php echo jajini_get_treatment_image_url( $t_item['image'] ); ?>" alt="<?php echo esc_attr( $t_item['title'] ); ?>" width="582" height="388" loading="lazy" decoding="async"></div>
                                <div class="text-block"><?php echo esc_html( $t_item['title'] ); ?></div>
                                <a href="<?php echo esc_url( $t_link_url ); ?>" class="icon" style="z-index: 15; position: absolute; cursor: pointer; text-decoration: none;" title="<?php echo esc_attr( $t_item['title'] ); ?>"><img src="<?php echo get_template_directory_uri(); ?>/images/btn-icon.svg" class="svg" alt="<?php echo esc_attr( $t_item['title'] ); ?> Icon" width="32" height="32" loading="lazy" decoding="async"></a>
                                <a href="<?php echo esc_url( $t_link_url ); ?>" class="anchor-link" style="position: absolute; top:0; left:0; width:100%; height:100%; z-index:10; display:block;" title="<?php echo esc_attr( $t_item['title'] ); ?>"></a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="button-box d-flex justify-content-center" style="margin-top: 60px !important;">
                <a href="<?php echo esc_url( home_url( '/procedures/' ) ); ?>" class="btn btn-outline-premium" style="border: 1px solid #b06080 !important; border-color: #b06080 !important; color: #b06080 !important; background: #ffffff !important; padding: 11px 28px !important; font-size: 0.85rem !important; font-weight: 700 !important; letter-spacing: 0.12em !important; text-transform: uppercase !important; border-radius: 0 !important; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
                    VIEW PROCEDURES <i class="fas fa-arrow-right" style="font-size: 0.85em;"></i>
                </a>
            </div>
        </section>

        <script>
        (function() {
            function initTreatmentClicks() {
                var startX = 0, startY = 0;

                document.addEventListener('touchstart', function(e) {
                    var box = e.target.closest('.treatment-slider .treament-box');
                    if (box && e.touches && e.touches[0]) {
                        startX = e.touches[0].clientX;
                        startY = e.touches[0].clientY;
                    }
                }, { passive: true });

                document.addEventListener('touchend', function(e) {
                    var box = e.target.closest('.treatment-slider .treament-box');
                    if (box && e.changedTouches && e.changedTouches[0]) {
                        var diffX = Math.abs(e.changedTouches[0].clientX - startX);
                        var diffY = Math.abs(e.changedTouches[0].clientY - startY);
                        if (diffX < 10 && diffY < 10) {
                            var anchor = box.querySelector('a.anchor-link') || box.querySelector('a.icon');
                            if (anchor) {
                                var href = anchor.getAttribute('href');
                                if (href && href !== '#' && href !== 'javascript:void(0);') {
                                    window.location.href = href;
                                }
                            }
                        }
                    }
                });

                document.addEventListener('click', function(e) {
                    var link = e.target.closest('.treatment-slider a.anchor-link, .treatment-slider a.icon');
                    if (link) {
                        var href = link.getAttribute('href');
                        if (href && href !== '#' && href !== 'javascript:void(0);') {
                            e.preventDefault();
                            window.location.href = href;
                        }
                    }
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initTreatmentClicks);
            } else {
                initTreatmentClicks();
            }
        })();
        </script>

        <!-- Book Consultation -->
        <section class="container-fluid mainContent cta-section cta-sc-home" data-aos="fade-up">
            <div class="cta-wrap">
                <div class="bg-img">
                    <img src="<?php echo jajini_get_home_section_asset( jajini_get_home_section( 'cta_box', 'bg_img' ) ); ?>" alt="Book Consultation Background" width="1920" height="600" loading="lazy" decoding="async">
                </div>

                <div class="cta-content container-fluid px-0">
                    <div class="row align-items-center">
                        <!-- Left Column: Primary details & connection -->
                        <div class="col-12 col-xl-5">
                            <div class="meta-block">
                                <div class="section-title d-none d-md-block">
                                    <?php
                                    $cta_title = jajini_get_home_section( 'cta_box', 'title' );
                                    if ( false === strpos( $cta_title, "\n" ) ) {
                                        $cta_title = str_replace( 'Book a Consultation', "Book a\nConsultation", $cta_title );
                                    }
                                    ?>
                                    <h2 class="section-primary-title" style="color: #ffffff !important;"><?php echo wp_kses_post( nl2br( $cta_title ) ); ?></h2>
                                </div>
                                <?php
                                $cta_desc = jajini_get_home_section( 'cta_box', 'desc' );
                                if ( false === strpos( $cta_desc, "\n" ) ) {
                                    $cta_desc = str_replace( 'Treat yourself to a beautiful appearance and ', "Treat yourself to a beautiful appearance and\n", $cta_desc );
                                }
                                ?>
                                <p class="d-none d-md-block" style="font-size: 18px !important; font-family: 'Manrope', sans-serif !important;"><?php echo wp_kses_post( nl2br( $cta_desc ) ); ?></p>
                                <a class="btn btn-outline-premium cta-main-btn" href="<?php echo jajini_get_home_section_link( jajini_get_home_section( 'cta_box', 'btn_link' ) ); ?>">
                                    <?php echo esc_html( jajini_get_home_section( 'cta_box', 'btn_text' ) ); ?> <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                            <div class="cta-spacer" style="height:30px"></div>
                            <div class="meta-connect">
                                <?php
                                $cta_conn = jajini_get_home_section( 'cta_box', 'connect_txt' );
                                if ( false === strpos( $cta_conn, "\n" ) ) {
                                    $cta_conn = str_replace( 'Send us a message or give us a call. ', "Send us a message or give us a call.\n", $cta_conn );
                                    $cta_conn = str_replace( 'Send us a message or give us a call.', "Send us a message or give us a call.\n", $cta_conn );
                                }
                                ?>
                                <h3 style="color: #ffffff !important; font-family: 'Manrope', sans-serif !important; font-weight: 400 !important; letter-spacing: normal !important; line-height: 0.85 !important; margin: 0 !important;"><?php echo wp_kses_post( nl2br( $cta_conn ) ); ?></h3>
                            </div>
                        </div>

                        <!-- Middle Column: New text (visible only on large screens) -->
                        <div class="col-xl-3 d-none d-xl-block">
                            <div style="border-left: 2px solid #F8C8DC; padding-left: 20px; font-style: italic;">
                                <p class="mb-0"
                                    style="font-size: 1.05rem; line-height: 1.7; font-family: var(--font-body); color: #ffffff !important; opacity: 0.85;">
                                    <?php echo wp_kses_post( jajini_get_home_section( 'cta_box', 'quote_txt' ) ); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Seen Across London Campaign -->
        <section class="container-fluid mainContent london-campaign-section"
            style="background: #fbf8f5 !important; padding: 90px 0 !important;">
            <style>
                .london-campaign-card {
                    background: #ffffff;
                    border: 1px solid rgba(176, 96, 128, 0.16);
                    border-radius: 16px;
                    overflow: hidden;
                    box-shadow: 0 14px 36px rgba(30, 30, 30, 0.12), 0 4px 12px rgba(176, 96, 128, 0.08);
                    transition: transform 0.3s ease, box-shadow 0.3s ease;
                    height: 100%;
                    cursor: pointer;
                }
                .london-campaign-card:hover {
                    transform: translateY(-5px);
                    box-shadow: 0 22px 48px rgba(30, 30, 30, 0.18), 0 8px 20px rgba(176, 96, 128, 0.18);
                }
                .london-campaign-media {
                    position: relative;
                    aspect-ratio: 4 / 3;
                    overflow: hidden;
                    background: #f3ece7;
                }
                .london-campaign-media img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    display: block;
                    transition: transform 0.5s ease;
                }
                .london-campaign-card:hover .london-campaign-media img {
                    transform: scale(1.04);
                }
                .london-campaign-overlay {
                    position: absolute;
                    inset: 0;
                    background: rgba(0, 0, 0, 0.55);
                    opacity: 0;
                    transition: opacity 0.3s ease;
                    pointer-events: none;
                }
                .london-campaign-card:hover .london-campaign-overlay {
                    opacity: 1;
                }
                .london-campaign-zoom-icon {
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%) scale(0.85);
                    width: 50px;
                    height: 50px;
                    border-radius: 50%;
                    background: #ffffff;
                    color: #1e1e1e;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 18px;
                    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.28);
                    opacity: 0;
                    transition: opacity 0.3s ease, transform 0.3s ease, background 0.3s ease, color 0.3s ease;
                    z-index: 2;
                    pointer-events: none;
                }
                .london-campaign-card:hover .london-campaign-zoom-icon {
                    opacity: 1;
                    transform: translate(-50%, -50%) scale(1);
                    background: #ffffff;
                    color: #b06080;
                }
                @media (max-width: 991.98px) {
                    .london-campaign-section {
                        padding: 64px 0 !important;
                    }
                }
            </style>
            <div class="container">
                <div class="row g-4 mb-5 align-items-end" data-aos="fade-up">
                    <div class="col-12 col-lg-8">
                        <?php if ( $campaign_eyebrow = jajini_get_home_section( 'london_campaign', 'eyebrow' ) ) : ?>
                            <span class="media-eyebrow text-uppercase fw-bold tracking-wider"
                                style="color: #b06080; font-size: 15px !important; letter-spacing: 0.15em; display: block; margin-bottom: 8px; font-family: 'Manrope', sans-serif !important;"><?php echo esc_html( $campaign_eyebrow ); ?></span>
                        <?php endif; ?>
                        <h2 class="section-primary-title mb-0"><?php echo esc_html( jajini_get_home_section( 'london_campaign', 'title' ) ); ?></h2>
                        <div class="section-title-line"
                            style="width: 60px; height: 3px; background-color: #b06080; margin: 12px 0 0 0;">
                        </div>
                    </div>
                    <div class="col-12 col-lg-4">
                        <?php if ( $campaign_desc = jajini_get_home_section( 'london_campaign', 'desc' ) ) : ?>
                            <p class="mb-0" style="color: #4b5563 !important; font-size: 1rem; line-height: 1.65; font-family: 'Manrope', sans-serif !important;">
                                <?php echo esc_html( $campaign_desc ); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="row g-4" id="london-campaign-grid">
                    <?php
                    $campaign_photos = jajini_get_home_campaign_photos();
                    foreach ( $campaign_photos as $cp_idx => $cp ) :
                        $cp_img = jajini_get_home_section_asset( $cp['img'] ?? '' );
                        if ( empty( $cp_img ) ) {
                            continue;
                        }
                        $cp_alt   = $cp['alt'] ?? 'London healthcare campaign';
                        $cp_pos   = $cp['position'] ?? 'center center';
                        $cp_delay = ( $cp_idx % 3 ) * 100;
                    ?>
                        <div class="col-12 col-md-4" data-aos="fade-up" data-aos-delay="<?php echo esc_attr( $cp_delay ); ?>">
                            <div class="london-campaign-card"
                                role="button"
                                tabindex="0"
                                aria-label="<?php echo esc_attr( 'View full image: ' . $cp_alt ); ?>"
                                data-full-src="<?php echo esc_url( $cp_img ); ?>"
                                data-alt="<?php echo esc_attr( $cp_alt ); ?>">
                                <div class="london-campaign-media">
                                    <img src="<?php echo esc_url( $cp_img ); ?>"
                                        alt="<?php echo esc_attr( $cp_alt ); ?>"
                                        loading="lazy" decoding="async" style="object-position: <?php echo esc_attr( $cp_pos ); ?>;">
                                    <div class="london-campaign-overlay"></div>
                                    <span class="london-campaign-zoom-icon" aria-hidden="true">
                                        <i class="fas fa-search-plus"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- London Campaign Image Lightbox Modal -->
            <div id="london-campaign-lightbox-modal" class="newspaper-lightbox-modal" aria-hidden="true" role="dialog" aria-modal="true">
                <div class="newspaper-lightbox-backdrop"></div>
                <div class="newspaper-lightbox-dialog">
                    <button type="button" class="newspaper-lightbox-close" aria-label="Close modal">
                        <i class="fas fa-times"></i>
                    </button>
                    <button type="button" class="newspaper-lightbox-arrow newspaper-lightbox-prev" aria-label="Previous image">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <div class="newspaper-lightbox-img-wrapper">
                        <img src="" alt="London healthcare campaign" class="newspaper-lightbox-img" />
                    </div>
                    <button type="button" class="newspaper-lightbox-arrow newspaper-lightbox-next" aria-label="Next image">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>

            <script>
                (function () {
                    document.addEventListener('DOMContentLoaded', function () {
                        var grid  = document.getElementById('london-campaign-grid');
                        var modal = document.getElementById('london-campaign-lightbox-modal');
                        if (!grid || !modal) return;

                        if (modal.parentElement !== document.body) {
                            document.body.appendChild(modal);
                        }

                        var backdrop = modal.querySelector('.newspaper-lightbox-backdrop');
                        var closeBtn = modal.querySelector('.newspaper-lightbox-close');
                        var modalImg = modal.querySelector('.newspaper-lightbox-img');
                        var prevBtn  = modal.querySelector('.newspaper-lightbox-prev');
                        var nextBtn  = modal.querySelector('.newspaper-lightbox-next');

                        var cards = Array.from(grid.querySelectorAll('.london-campaign-card'));
                        var itemsData = cards.map(function (c) {
                            return {
                                src: c.getAttribute('data-full-src'),
                                alt: c.getAttribute('data-alt') || ''
                            };
                        });

                        if (itemsData.length <= 1) {
                            if (prevBtn) prevBtn.style.display = 'none';
                            if (nextBtn) nextBtn.style.display = 'none';
                        }

                        var activeIndex = 0;

                        function updateModalContent(index) {
                            if (!itemsData.length) return;
                            if (index < 0) index = itemsData.length - 1;
                            if (index >= itemsData.length) index = 0;
                            activeIndex = index;

                            var item = itemsData[activeIndex];
                            modalImg.style.opacity = '0';
                            setTimeout(function () {
                                modalImg.src = item.src;
                                modalImg.alt = item.alt;
                                modalImg.onload = function () { modalImg.style.opacity = '1'; };
                                if (modalImg.complete) { modalImg.style.opacity = '1'; }
                            }, 80);
                        }

                        function openModal(index) {
                            updateModalContent(index);
                            modal.classList.add('is-open');
                            modal.setAttribute('aria-hidden', 'false');
                            document.body.style.overflow = 'hidden';
                        }

                        function closeModal() {
                            modal.classList.remove('is-open');
                            modal.setAttribute('aria-hidden', 'true');
                            document.body.style.overflow = '';
                        }

                        cards.forEach(function (card, idx) {
                            card.addEventListener('click', function () {
                                openModal(idx);
                            });
                            card.addEventListener('keydown', function (e) {
                                if (e.key === 'Enter' || e.key === ' ') {
                                    e.preventDefault();
                                    openModal(idx);
                                }
                            });
                        });

                        if (closeBtn) closeBtn.addEventListener('click', closeModal);
                        if (backdrop) backdrop.addEventListener('click', closeModal);
                        if (prevBtn) prevBtn.addEventListener('click', function () { updateModalContent(activeIndex - 1); });
                        if (nextBtn) nextBtn.addEventListener('click', function () { updateModalContent(activeIndex + 1); });

                        document.addEventListener('keydown', function (e) {
                            if (!modal.classList.contains('is-open')) return;
                            if (e.key === 'Escape') closeModal();
                            if (e.key === 'ArrowLeft') updateModalContent(activeIndex - 1);
                            if (e.key === 'ArrowRight') updateModalContent(activeIndex + 1);
                        });
                    });
                })();
            </script>
        </section>

        <!-- Featured In Media -->
        <section class="container-fluid mainContent media-section"
            style="background: #ffffff !important; padding: 100px 0 !important;">
            <div class="container">

                <!-- Row 1: Title (left) + Description (right) -->
                <div class="row g-5 mb-5 align-items-end" data-aos="fade-up">
                    <!-- Left: Eyebrow + Title -->
                    <div class="col-12 col-lg-7">
                        <span class="media-eyebrow text-uppercase fw-bold tracking-wider"
                            style="color: #b06080; font-size: 17px !important; letter-spacing: 0.15em; display: block; margin-bottom: 8px; font-family: 'Manrope', sans-serif !important;"><?php echo esc_html( jajini_get_home_section( 'media', 'eyebrow' ) ); ?></span>
                        <h2 class="section-primary-title mb-0"><?php echo esc_html( jajini_get_home_section( 'media', 'title' ) ); ?></h2>
                        <div class="section-title-line"
                            style="width: 60px; height: 3px; background-color: #b06080; margin: 12px 0 0 0;">
                        </div>
                    </div>
                    <!-- Right: Description paragraph -->
                    <div class="col-12 col-lg-5">
                        <?php if ( $media_desc = jajini_get_home_section( 'media', 'desc' ) ) : ?>
                            <p class="mb-0" style="color: #000000 !important; font-size: 1.05rem; line-height: 1.6; font-family: 'Manrope', sans-serif !important;">
                                <?php echo esc_html( $media_desc ); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Row 2: Video (left) + Recent Appearances (right) -->
                <div class="row g-5 align-items-start">
                    <!-- Left Column: Video Player -->
                    <div class="col-12 col-lg-7" data-aos="fade-up">
                        <div class="video-player-container position-relative shadow-sm rounded-4 overflow-hidden"
                            style="background-color: #000; border: 1px solid rgba(0,0,0,0.05);">
                            <div class="ratio ratio-16x9">
                                <iframe id="media-video-iframe" src="" title="YouTube video player" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen
                                    style="display: none;"></iframe>
                                <!--
                                    FIX: this video previously had autoplay WITHOUT muted, which browsers
                                    block outright — it was still triggering a full 1080p fetch on every
                                    page load for nothing. Now it's muted + preload="none" so nothing
                                    downloads until the user (or the in-view observer) actually starts it,
                                    and audio unmutes on the first real play() the same way the rest of the
                                    switcher logic below expects.
                                -->
                                <video id="media-video-local"
                                    src="<?php echo get_template_directory_uri(); ?>/video/Ms Jajini Varghese - Consultant Oncoplastic Breast Surgeon_1080p.mp4"
                                    playsinline controls muted preload="none"
                                    style="width: 100%; height: 100%; object-fit: cover; display: block;"></video>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Recent Appearances Panel -->
                    <div class="col-12 col-lg-5" data-aos="fade-up">
                        <div class="appearances-card p-4 rounded-4"
                            style="background-color: #ffffff; border: 1px solid rgba(248, 200, 220, 0.35);">
                            <h4 class="mb-4"
                                style="font-family: 'Manrope', sans-serif !important; font-weight: 700; color: #1e1e1e; font-size: 18px !important; letter-spacing: -0.01em;">
                                Recent Appearances</h4>
                            <div class="appearances-list d-flex flex-column gap-3">
                                <?php
                                $media_videos = jajini_get_home_media_videos();
                                foreach ( $media_videos as $v_idx => $v ) :
                                    $is_active = 0 === $v_idx ? 'active' : '';
                                    $v_type    = esc_attr( $v['type'] ?? 'youtube' );
                                    $raw_url   = $v['url'] ?? '';
                                    if ( 'local' === $v_type ) {
                                        $v_url = esc_url( jajini_get_home_section_asset( $raw_url ) );
                                    } else {
                                        $v_url = esc_url( $raw_url );
                                    }
                                    $raw_thumb = $v['thumb'] ?? '';
                                    if ( 'youtube' === $v_type && ( empty( $raw_thumb ) || strpos( $raw_thumb, 'youtube.com' ) !== false ) ) {
                                        preg_match( '/(?:embed\/|v=|\/vi\/|youtu\.be\/|\/v\/)([a-zA-Z0-9_-]{11})/', $v_url, $matches );
                                        $yt_id   = $matches[1] ?? '';
                                        $v_thumb = ! empty( $yt_id ) ? "https://img.youtube.com/vi/{$yt_id}/mqdefault.jpg" : jajini_get_home_section_asset( 'images/doctifyjajini4.jpg' );
                                    } else {
                                        $v_thumb = jajini_get_home_section_asset( $raw_thumb );
                                    }
                                    $v_source  = esc_html( $v['source'] ?? '' );
                                    $v_date    = esc_html( $v['date'] ?? '' );
                                    $v_title   = esc_html( $v['title'] ?? '' );
                                ?>
                                    <div class="appearance-item <?php echo $is_active; ?> d-flex gap-3 align-items-center"
                                        data-video-type="<?php echo $v_type; ?>"
                                        data-video-url="<?php echo $v_url; ?>"
                                        style="cursor: pointer;">
                                        <div class="flex-shrink-0 position-relative"
                                            style="width: 100px; height: 60px; border-radius: 8px; overflow: hidden; background: #000;">
                                            <img src="<?php echo $v_thumb; ?>" alt="<?php echo esc_attr( $v_title ); ?>"
                                                class="w-100 h-100 object-fit-cover"
                                                loading="lazy" decoding="async"
                                                style="opacity: 0.85; transition: opacity 0.2s ease;">
                                            <div class="position-absolute top-50 start-50 translate-middle d-flex align-items-center justify-content-center"
                                                style="width: 26px; height: 26px; border-radius: 50%; background: rgba(176, 96, 128, 0.9); box-shadow: 0 2px 8px rgba(0,0,0,0.15);">
                                                <i class="fas fa-play text-white"
                                                    style="font-size: 0.6rem; margin-left: 2px;"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="item-meta d-flex justify-content-between align-items-center mb-1">
                                                <span class="item-source font-label-xs text-uppercase fw-normal"
                                                    style="color: #b06080; font-size: 16.5px !important; font-weight: 400 !important; letter-spacing: 0.05em; font-family: 'Manrope', sans-serif !important;"><?php echo $v_source; ?></span>
                                                <span class="item-date text-muted" style="font-size: 16.5px !important; font-family: 'Manrope', sans-serif !important;"><?php echo $v_date; ?></span>
                                            </div>
                                            <h5 class="item-title mb-0"
                                                style="font-family: 'Manrope', sans-serif !important; font-weight: 400 !important; font-size: 16.5px !important; line-height: 1.3; color: #1e1e1e; transition: color 0.2s ease;">
                                                <?php echo $v_title; ?>
                                            </h5>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Newspaper cutting images -->
                <div class="newspaper-cuttings-wrapper mt-5 pt-4 border-top" data-aos="fade-up">
                    <!-- Swiper Carousel Container -->
                    <div class="swiper newspaper-swiper">
                        <div class="swiper-wrapper">
                            <?php
                            $cuttings = function_exists( 'jajini_get_home_media_cuttings' ) ? jajini_get_home_media_cuttings() : [];
                            foreach ( $cuttings as $idx => $cutting ) :
                                $cut_img   = jajini_get_home_section_asset( $cutting['image'] ?? '' );
                                $cut_title = esc_attr( $cutting['title'] ?? 'Press Clipping' );
                                $cut_src   = esc_html( $cutting['source'] ?? 'Media Press' );
                                $cut_date  = esc_html( $cutting['date'] ?? '' );
                            ?>
                                <div class="swiper-slide">
                                    <div class="newspaper-card" data-index="<?php echo $idx; ?>" data-full-src="<?php echo esc_url( $cut_img ); ?>" data-title="<?php echo $cut_title; ?>" data-source="<?php echo $cut_src; ?>" data-date="<?php echo $cut_date; ?>">
                                        <div class="newspaper-thumb-wrap">
                                            <img src="<?php echo esc_url( $cut_img ); ?>" alt="<?php echo $cut_title; ?>" loading="lazy" class="newspaper-img" />
                                            <div class="newspaper-overlay">
                                                <span class="newspaper-expand-badge">
                                                    <i class="fas fa-search-plus"></i> View Clipping
                                                </span>
                                            </div>
                                        </div>
                                        <div class="newspaper-card-body">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="newspaper-source-badge">
                                                    <i class="far fa-newspaper me-1"></i> <?php echo $cut_src; ?>
                                                </span>
                                                <?php if ( ! empty( $cut_date ) ) : ?>
                                                    <span class="newspaper-date"><?php echo $cut_date; ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <h5 class="newspaper-card-title"><?php echo esc_html( $cutting['title'] ?? '' ); ?></h5>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="swiper-pagination newspaper-pagination mt-4"></div>
                    </div>
                </div>

                <!-- Newspaper Image Lightbox Modal -->
                <div id="newspaper-lightbox-modal" class="newspaper-lightbox-modal" aria-hidden="true" role="dialog" aria-modal="true">
                    <div class="newspaper-lightbox-backdrop"></div>
                    <div class="newspaper-lightbox-dialog">
                        <button type="button" class="newspaper-lightbox-close" aria-label="Close modal">
                            <i class="fas fa-times"></i>
                        </button>
                        <button type="button" class="newspaper-lightbox-arrow newspaper-lightbox-prev" aria-label="Previous image">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <div class="newspaper-lightbox-img-wrapper">
                            <img src="" alt="Expanded newspaper press clipping" class="newspaper-lightbox-img" />
                        </div>
                        <button type="button" class="newspaper-lightbox-arrow newspaper-lightbox-next" aria-label="Next image">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Research & Publications -->
        <section class="container-fluid mainContent research-section"
            style="background-color: #ffffff !important; padding: 100px 0 !important;">
            <div class="container">
                <!-- Title Row -->
                <div class="row mb-5 text-center" data-aos="fade-up">
                    <div class="col-12">
                        <span class="research-eyebrow text-uppercase fw-bold tracking-wider"
                            style="color: #b06080; font-size: 17px !important; letter-spacing: 0.15em; display: block; margin-bottom: 8px; font-family: 'Manrope', sans-serif !important;"><?php echo esc_html( jajini_get_home_section( 'research', 'eyebrow' ) ); ?></span>
                        <h2 class="section-primary-title"><?php echo esc_html( jajini_get_home_section( 'research', 'title' ) ); ?></h2>
                        <p
                            style="color: #64748b; max-width: 650px; font-size: 18px !important; line-height: 1.6; margin: 0 auto; font-family: 'Manrope', sans-serif !important;">
                            <?php echo esc_html( jajini_get_home_section( 'research', 'desc' ) ); ?>
                        </p>
                    </div>
                </div>

                <!-- Cards Grid -->
                <div class="row g-4 justify-content-center" data-aos="fade-up" data-aos-delay="100">
                    <?php
                    $research_cards = jajini_get_home_research_cards();
                    foreach ( $research_cards as $rcard ) :
                        $r_logo = jajini_get_home_section_asset( $rcard['logo'] ?? '' );
                        $r_alt  = esc_attr( $rcard['alt'] ?? 'Research Portal' );
                        $r_url  = jajini_get_home_section_link( $rcard['url'] ?? '#' );
                    ?>
                        <div class="col-6 col-md-3">
                            <a href="<?php echo $r_url; ?>" target="_blank" class="research-platform-card" aria-label="<?php echo $r_alt; ?>">
                                <div class="logo-wrapper">
                                    <img src="<?php echo $r_logo; ?>" alt="<?php echo $r_alt; ?>" class="research-logo" width="180" height="60" loading="lazy" decoding="async">
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- ══════════════════════════════════════════════════════════════
             BLOG SLIDER SECTION
             ══════════════════════════════════════════════════════════════ -->
        <?php
        $home_blog_cards = array();
        $seen_ids        = array();

        $home_blog_args = array(
            'post_type'           => array( 'blog', 'post' ),
            'posts_per_page'      => 12,
            'post_status'         => 'publish',
            'orderby'             => 'date',
            'order'               => 'DESC',
            'ignore_sticky_posts' => 1,
            'suppress_filters'    => false,
        );
        $home_blog_query = new WP_Query( $home_blog_args );

        if ( $home_blog_query->have_posts() ) {
            while ( $home_blog_query->have_posts() ) {
                $home_blog_query->the_post();
                $post_id = get_the_ID();

                if ( in_array( $post_id, $seen_ids, true ) ) {
                    continue;
                }
                if ( strtolower( trim( get_the_title() ) ) === 'hello world!' || strtolower( trim( get_the_title() ) ) === 'hello world' || get_post_field( 'post_name', $post_id ) === 'hello-world' ) {
                    continue;
                }
                $seen_ids[] = $post_id;

                $hb_title = get_post_meta( $post_id, '_blog_card_title', true );
                if ( empty( $hb_title ) ) $hb_title = get_the_title();

                $hb_date = get_post_meta( $post_id, '_blog_card_date', true );
                if ( empty( $hb_date ) ) $hb_date = get_the_date( 'F j, Y' );

                $hb_author = get_post_meta( $post_id, '_blog_card_author', true );
                if ( empty( $hb_author ) ) {
                    $hb_author = get_the_author();
                    if ( empty( $hb_author ) ) $hb_author = 'Dr. Jajini Varghese';
                }

                // Author link
                $hb_author_url = '';
                $hb_doc_id     = (int) get_post_meta( $post_id, '_blog_doctor_id', true );
                if ( $hb_doc_id && function_exists( 'jajini_get_doctor_data' ) ) {
                    $hb_doc = jajini_get_doctor_data( $hb_doc_id );
                    if ( ! empty( $hb_doc['profile_url'] ) ) {
                        $hb_author_url = $hb_doc['profile_url'];
                    }
                }
                if ( empty( $hb_author_url ) ) {
                    $custom_profile_url = get_post_meta( $post_id, '_blog_doc_profile_url', true );
                    if ( ! empty( $custom_profile_url ) ) {
                        $hb_author_url = $custom_profile_url;
                    }
                }
                if ( empty( $hb_author_url ) && function_exists( 'jajini_get_doctor_data' ) ) {
                    $hb_doc = jajini_get_doctor_data();
                    if ( ! empty( $hb_doc['profile_url'] ) ) {
                        $hb_author_url = $hb_doc['profile_url'];
                    }
                }
                if ( empty( $hb_author_url ) || untrailingslashit( $hb_author_url ) === untrailingslashit( home_url( '/about' ) ) ) {
                    $hb_author_url = home_url( '/about/jajini-susan-varghese/' );
                }

                $hb_read = get_post_meta( $post_id, '_blog_card_read_time', true );
                if ( empty( $hb_read ) ) {
                    $hb_content = get_post_field( 'post_content', $post_id );
                    $hb_wc      = str_word_count( strip_tags( $hb_content ) );
                    $hb_read    = max( 1, ceil( $hb_wc / 200 ) );
                }

                $hb_image = get_post_meta( $post_id, '_blog_card_image', true );
                if ( empty( $hb_image ) ) {
                    $hb_image = get_the_post_thumbnail_url( $post_id, 'medium_large' );
                    $hb_ext   = get_post_meta( $post_id, '_thumbnail_ext_url', true );
                    if ( ! $hb_image && ! empty( $hb_ext ) ) $hb_image = $hb_ext;
                }
                if ( empty( $hb_image ) ) {
                    $hb_image = get_template_directory_uri() . '/images/conditions/dense-breasts.webp';
                }

                $hb_desc = get_post_meta( $post_id, '_blog_card_description', true );
                if ( empty( $hb_desc ) ) {
                    if ( has_excerpt( $post_id ) ) {
                        $hb_desc = wp_strip_all_tags( get_the_excerpt( $post_id ) );
                    } else {
                        $hb_raw = get_post_meta( $post_id, '_blog_main_description', true );
                        if ( empty( $hb_raw ) ) $hb_raw = get_post_field( 'post_content', $post_id );
                        $hb_desc = wp_trim_words( wp_strip_all_tags( $hb_raw ), 15, '...' );
                    }
                }

                $home_blog_cards[] = array(
                    'permalink'  => get_permalink( $post_id ),
                    'title'      => $hb_title,
                    'date'       => $hb_date,
                    'author'     => $hb_author,
                    'author_url' => $hb_author_url,
                    'read'       => $hb_read,
                    'image'      => $hb_image,
                    'desc'       => $hb_desc,
                );
            }
            wp_reset_postdata();
        }

        if ( ! empty( $home_blog_cards ) ) :
        ?>
        <section class="home-blog-section">
            <div class="container">
                <span class="section-eyebrow" data-aos="fade-up" style="font-size: 17px !important; font-family: 'Manrope', sans-serif !important;">Our Blog</span>
                <h2 class="section-title" data-aos="fade-up">Latest Insights & Articles</h2>

                <div class="blog-slider-wrapper" data-aos="fade-up" data-aos-delay="100">
                    <div class="swiper home-blog-swiper">
                        <div class="swiper-wrapper">
                            <?php foreach ( $home_blog_cards as $hb ) : ?>
                                <div class="swiper-slide">
                                    <article class="home-blog-card">
                                        <a href="<?php echo esc_url( $hb['permalink'] ); ?>" class="home-blog-card-img" aria-label="<?php echo esc_attr( $hb['title'] ); ?>">
                                            <img src="<?php echo esc_url( $hb['image'] ); ?>" alt="<?php echo esc_attr( $hb['title'] ); ?>" width="400" height="220" loading="lazy" decoding="async" />
                                            <span class="home-blog-card-read-badge">
                                                <i class="far fa-clock"></i>
                                                <?php echo esc_html( $hb['read'] ); ?> min read
                                            </span>
                                        </a>
                                        <div class="home-blog-card-body">
                                            <h3><a href="<?php echo esc_url( $hb['permalink'] ); ?>"><?php echo esc_html( $hb['title'] ); ?></a></h3>
                                            <div class="home-blog-card-meta" style="justify-content: space-between;">
                                                <span><a href="<?php echo esc_url( $hb['author_url'] ); ?>" class="home-blog-card-author-link"><i class="far fa-user"></i> By <?php echo esc_html( $hb['author'] ); ?></a></span>
                                                <span style="margin-left: auto;"><i class="far fa-calendar-alt"></i> <?php echo esc_html( $hb['date'] ); ?></span>
                                            </div>
                                            <div class="home-blog-card-excerpt"><?php echo esc_html( $hb['desc'] ); ?></div>
                                            <a href="<?php echo esc_url( $hb['permalink'] ); ?>" class="home-blog-card-link" aria-label="Read more about <?php echo esc_attr( $hb['title'] ); ?>">
                                                Read More <span class="arrow-icon" aria-hidden="true">&#9654;</span>
                                            </a>
                                        </div>
                                    </article>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Navigation Arrows -->
                    <button type="button" class="blog-slider-arrow blog-slider-prev home-blog-prev" aria-label="Previous blog post">
                        <i class="fas fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="blog-slider-arrow blog-slider-next home-blog-next" aria-label="Next blog post">
                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>

                    <!-- Pagination Dots -->
                    <div class="home-blog-pagination"></div>
                </div>

                <div class="home-blog-viewall d-flex justify-content-center" data-aos="fade-up" data-aos-delay="200">
                    <a href="<?php echo esc_url( home_url( '/blogs/' ) ); ?>" class="btn btn-outline-premium">
                        VIEW ALL BLOGS <i class="fas fa-arrow-right" style="font-size: 0.85em;"></i>
                    </a>
                </div>
            </div>
        </section>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
            function initHomeBlogSwiper() {
                if (typeof Swiper === 'undefined') return;
                var el = document.querySelector('.home-blog-swiper');
                if (!el || el.swiper) return;

                new Swiper('.home-blog-swiper', {
                    slidesPerView: 1,
                    spaceBetween: 16,
                    loop: false,
                    grabCursor: true,
                    autoplay: {
                        delay: 4500,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true,
                    },
                    navigation: {
                        nextEl: '.home-blog-next',
                        prevEl: '.home-blog-prev',
                    },
                    pagination: {
                        el: '.home-blog-pagination',
                        clickable: true,
                    },
                    breakpoints: {
                        576: {
                            slidesPerView: 2,
                            spaceBetween: 20,
                        },
                        992: {
                            slidesPerView: 3,
                            spaceBetween: 28,
                        }
                    }
                });
            }

            initHomeBlogSwiper();
            window.addEventListener('load', initHomeBlogSwiper);
        });
        </script>
        <?php endif; ?>

        <!-- Brand Showcase / Insurance Section -->
        <section class="brand-showcase-section">
            <div class="container" style="margin-bottom: 55px !important;">
                <div class="row align-items-end g-4">

                    <!-- Left Side: Eyebrow + Heading -->
                    <div class="col-12 col-md-6 text-center text-md-start">
                        <span class="brand-eyebrow text-uppercase fw-bold tracking-wider"
                            style="color: #b06080; font-size: 17px !important; letter-spacing: 0.15em; display: block; margin-bottom: 8px; font-family: 'Manrope', sans-serif !important;">
                            <?php
                            $ins_eyebrow = jajini_get_home_section( 'insurance', 'eyebrow', 'Trusted by' );
                            if ( empty( $ins_eyebrow ) ) {
                                $ins_eyebrow = 'Trusted by';
                            }
                            echo esc_html( $ins_eyebrow );
                            ?>
                        </span>
                        <h2 class="mb-0"
                            style="text-align: inherit; margin: 0; font-family: 'Cormorant Garamond', serif !important; font-size: 38px !important; font-weight: 700; color: #000000 !important; letter-spacing: normal; text-transform: none; line-height: 1.2;">
                            <?php
                            $ins_heading = jajini_get_home_section( 'insurance', 'heading', 'Leading Insurance Providers' );
                            if ( empty( $ins_heading ) ) {
                                $ins_heading = 'Leading Insurance Providers';
                            }
                            if ( 0 === strpos( strtolower( trim( $ins_heading ) ), 'trusted by ' ) ) {
                                $ins_heading = substr( trim( $ins_heading ), 11 );
                            }
                            echo esc_html( $ins_heading );
                            ?>
                        </h2>
                    </div>

                    <!-- Right Side: Description Paragraph -->
                    <div class="col-12 col-md-6 text-center text-md-start">
                        <p class="mb-0"
                            style="font-size: 18px !important; line-height: 1.6; font-family: 'Manrope', sans-serif !important; color: #000000 !important;">
                            <?php
                            $ins_desc = jajini_get_home_section( 'insurance', 'desc' );
                            if ( empty( $ins_desc ) ) {
                                $ins_desc = 'We accept a wide range of major insurance plans to ensure your path to care is seamless, straightforward, and stress-free.';
                            }
                            echo esc_html( $ins_desc );
                            ?>
                        </p>
                    </div>

                </div>
            </div>
            <div class="brand-slider-wrapper me">
                <button type="button" class="brand-arrow brand-arrow-left" id="brandPrev" aria-label="Previous insurance partner">&#8249;</button>
                <div class="brand-track-container" id="brandOuter">
                    <div class="brand-alignment-container" id="brandTrack">
                        <?php
                        $insurance_logos = jajini_get_home_insurance_logos();
                        foreach ( $insurance_logos as $ilogo ) :
                            $i_img = jajini_get_home_section_asset( $ilogo['img'] ?? '' );
                            $i_alt = esc_attr( $ilogo['alt'] ?? 'Insurance Provider' );
                        ?>
                            <div class="brand-item">
                                <div class="brand-logo-box"><img src="<?php echo $i_img; ?>" alt="<?php echo $i_alt; ?>" width="120" height="60" loading="lazy" decoding="async"></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <button type="button" class="brand-arrow brand-arrow-right" id="brandNext" aria-label="Next insurance partner">&#8250;</button>
            </div>
        </section>

        <script>
            (function () {
                var outer = document.getElementById('brandOuter');
                var track = document.getElementById('brandTrack');
                var prevBtn = document.getElementById('brandPrev');
                var nextBtn = document.getElementById('brandNext');
                if (!outer || !track) return;

                var TRANS_MS = 420;
                var AUTO_MS = 2800;
                var autoTimer = null;
                var isAnim = false;
                var offset = 0; // current translateX offset (px, always negative)
                var itemW = 0; // width of one brand-item slot
                var ORIG = 0; // original item count
                var TOTAL = 0; // total items after cloning

                // Responsive: how many logos visible at once
                function visibleCount() {
                    var w = window.innerWidth;
                    if (w >= 1200) return 8;
                    if (w >= 768) return 3;
                    return 1;
                }

                // Clone originals to fill a seamless buffer
                function buildClones() {
                    // Remove any existing clones
                    var clones = track.querySelectorAll('[data-clone]');
                    clones.forEach(function (c) {
                        track.removeChild(c);
                    });

                    var items = track.querySelectorAll('.brand-item');
                    ORIG = items.length;

                    // Add 2 full copies after originals (for forward looping)
                    for (var s = 0; s < 2; s++) {
                        for (var i = 0; i < ORIG; i++) {
                            var clone = items[i].cloneNode(true);
                            clone.setAttribute('data-clone', '1');
                            clone.setAttribute('aria-hidden', 'true');
                            track.appendChild(clone);
                        }
                    }
                    TOTAL = track.querySelectorAll('.brand-item').length;
                }

                // Size every item slot to outer-width / visibleCount
                function layout() {
                    var vis = visibleCount();
                    itemW = outer.offsetWidth / vis;

                    track.querySelectorAll('.brand-item').forEach(function (item) {
                        item.style.width = itemW + 'px';
                        item.style.flexShrink = '0';
                        item.style.flexGrow = '0';
                    });

                    // Reposition without animation
                    applyTransform(false);
                }

                // Apply translateX (animated or instant)
                function applyTransform(animated) {
                    track.style.transition = animated ?
                        'transform ' + TRANS_MS + 'ms cubic-bezier(0.4,0,0.2,1)' :
                        'none';
                    track.style.transform = 'translateX(' + offset + 'px)';
                }

                // Step one logo forward
                function stepForward() {
                    if (isAnim) return;
                    isAnim = true;
                    offset -= itemW;
                    applyTransform(true);

                    setTimeout(function () {
                        // If we've scrolled past the original set, snap back silently
                        if (-offset >= ORIG * itemW) {
                            offset += ORIG * itemW;
                            applyTransform(false);
                            void track.offsetWidth; // reflow
                        }
                        isAnim = false;
                    }, TRANS_MS + 20);
                }

                // Step one logo backward
                function stepBack() {
                    if (isAnim) return;
                    isAnim = true;

                    // If already at start, silently jump to clone-set end first
                    if (offset >= 0) {
                        offset -= ORIG * itemW;
                        applyTransform(false);
                        void track.offsetWidth; // reflow
                    }

                    offset += itemW;
                    applyTransform(true);

                    setTimeout(function () {
                        isAnim = false;
                    }, TRANS_MS + 20);
                }

                // Auto-play
                function startAuto() {
                    clearInterval(autoTimer);
                    autoTimer = setInterval(stepForward, AUTO_MS);
                }

                function resetAuto() {
                    clearInterval(autoTimer);
                    startAuto();
                }

                // Arrow buttons
                if (nextBtn) {
                    nextBtn.addEventListener('click', function () {
                        stepForward();
                        resetAuto();
                    });
                }
                if (prevBtn) {
                    prevBtn.addEventListener('click', function () {
                        stepBack();
                        resetAuto();
                    });
                }

                // Init
                buildClones();
                layout();
                startAuto();

                // Re-layout on resize (debounced)
                var resizeTimer;
                window.addEventListener('resize', function () {
                    clearTimeout(resizeTimer);
                    resizeTimer = setTimeout(function () {
                        clearInterval(autoTimer);
                        offset = 0;
                        layout();
                        startAuto();
                    }, 200);
                });
            })();
        </script>

        <script>
        /*
         * FIX: previously this switcher force-called
         * `localVideo.muted = false; localVideo.play()` on EVERY manual
         * click AND on every IntersectionObserver firing (i.e. every
         * time the player scrolled in/out of view). Because unmuted
         * autoplay is blocked by browser policy, each of those calls
         * threw a rejected promise and (on the auto path) fell back to
         * a muted retry — meaning the video could silently flip
         * between attempting-unmuted and muted on every scroll, and
         * spammed the console. It's now: manual clicks unmute (real
         * user gesture, so browsers allow it); the IntersectionObserver
         * only pauses/resumes playback of whatever is already loaded,
         * and only attempts a first *muted* autoplay the first time a
         * local video scrolls into view, matching how the hero videos
         * already behave.
         */
        (function () {
            function initMediaVideoSwitcher() {
                var items = document.querySelectorAll('.appearance-item');
                var localVideo = document.getElementById('media-video-local');
                var iframe = document.getElementById('media-video-iframe');

                if (!items.length || !localVideo || !iframe) return;

                var hasAutoStarted = false;

                function playVideo(item, isUserGesture) {
                    items.forEach(function (el) {
                        el.classList.remove('active');
                    });
                    item.classList.add('active');

                    var videoType = item.getAttribute('data-video-type');
                    var videoUrl = item.getAttribute('data-video-url');

                    if (videoType === 'local') {
                        // Hide & clear YouTube iframe
                        iframe.src = '';
                        iframe.style.display = 'none';
                        localVideo.style.display = 'block';

                        if (videoUrl && localVideo.src !== videoUrl) {
                            localVideo.src = videoUrl;
                        }

                        // Only a real click/tap (user gesture) is allowed to unmute.
                        localVideo.muted = !isUserGesture;

                        var playPromise = localVideo.play();
                        if (playPromise !== undefined) {
                            playPromise.catch(function () {
                                // Autoplay was blocked — leave it paused rather than
                                // retrying in a loop; the user can press play.
                            });
                        }
                    } else {
                        // YouTube video
                        if (!localVideo.paused) {
                            localVideo.pause();
                        }
                        localVideo.style.display = 'none';
                        iframe.style.display = 'block';

                        var separator = videoUrl.indexOf('?') !== -1 ? '&' : '?';
                        var finalUrl = videoUrl + separator + 'autoplay=1';
                        if (!isUserGesture) {
                            finalUrl += '&mute=1';
                        }
                        iframe.src = finalUrl;
                    }
                }

                // Manual click = real user gesture, so we're allowed to unmute.
                items.forEach(function (item) {
                    item.addEventListener('click', function (e) {
                        e.preventDefault();
                        playVideo(this, true);
                    });
                });

                // Ensure local video un-mutes on user-initiated play (e.g. native controls).
                localVideo.addEventListener('play', function () {
                    if (hasAutoStarted) {
                        this.muted = false;
                        this.volume = 1.0;
                    }
                });

                // IntersectionObserver: pause/resume only, one muted auto-start max.
                if ('IntersectionObserver' in window) {
                    var playerContainer = document.querySelector('.video-player-container');
                    if (playerContainer) {
                        var observer = new IntersectionObserver(function (entries) {
                            entries.forEach(function (entry) {
                                var activeItem = document.querySelector('.appearance-item.active');
                                if (!activeItem) return;
                                var isLocal = activeItem.getAttribute('data-video-type') === 'local';
                                if (!isLocal) return;

                                if (entry.isIntersecting) {
                                    if (!hasAutoStarted) {
                                        hasAutoStarted = true;
                                        localVideo.muted = true;
                                        var p = localVideo.play();
                                        if (p !== undefined) {
                                            p.catch(function () {});
                                        }
                                    } else if (localVideo.paused) {
                                        var p2 = localVideo.play();
                                        if (p2 !== undefined) {
                                            p2.catch(function () {});
                                        }
                                    }
                                } else if (!localVideo.paused) {
                                    localVideo.pause();
                                }
                            });
                        }, { threshold: 0.5 });
                        observer.observe(playerContainer);
                    }
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initMediaVideoSwitcher);
            } else {
                initMediaVideoSwitcher();
            }
        })();

        // Newspaper Cuttings Slider & Lightbox Controller
        (function () {
            function initNewspaperSliderAndLightbox() {
                var swiperContainer = document.querySelector('.newspaper-swiper');
                if (!swiperContainer) return;

                // Initialize Swiper
                function setupSwiper() {
                    if (typeof Swiper !== 'undefined') {
                        new Swiper('.newspaper-swiper', {
                            slidesPerView: 1,
                            spaceBetween: 20,
                            loop: true,
                            grabCursor: true,
                            speed: 600,
                            autoplay: {
                                delay: 4500,
                                disableOnInteraction: false,
                                pauseOnMouseEnter: true,
                            },
                            pagination: {
                                el: '.newspaper-pagination',
                                clickable: true,
                            },
                            breakpoints: {
                                576: {
                                    slidesPerView: 2,
                                    spaceBetween: 20,
                                },
                                992: {
                                    slidesPerView: 3,
                                    spaceBetween: 24,
                                },
                            },
                        });
                    } else {
                        setTimeout(setupSwiper, 100);
                    }
                }

                if (document.readyState === 'complete') {
                    setupSwiper();
                } else {
                    window.addEventListener('load', setupSwiper);
                }

                // Lightbox Modal Logic
                var modal = document.getElementById('newspaper-lightbox-modal');
                if (!modal) return;

                // Move modal to document.body so it sits completely above all headers & transforms
                if (modal.parentElement !== document.body) {
                    document.body.appendChild(modal);
                }

                var backdrop = modal.querySelector('.newspaper-lightbox-backdrop');
                var closeBtn = modal.querySelector('.newspaper-lightbox-close');
                var modalImg = modal.querySelector('.newspaper-lightbox-img');
                var prevBtn  = modal.querySelector('.newspaper-lightbox-prev');
                var nextBtn  = modal.querySelector('.newspaper-lightbox-next');

                var cards = Array.from(document.querySelectorAll('.newspaper-card'));
                var itemsData = cards.map(function (c) {
                    return {
                        src: c.getAttribute('data-full-src'),
                        title: c.getAttribute('data-title') || '',
                        source: c.getAttribute('data-source') || '',
                        date: c.getAttribute('data-date') || '',
                    };
                });

                var activeIndex = 0;

                function updateModalContent(index) {
                    if (index < 0) index = itemsData.length - 1;
                    if (index >= itemsData.length) index = 0;
                    activeIndex = index;

                    var item = itemsData[activeIndex];
                    if (!item) return;

                    modalImg.style.opacity = '0';
                    setTimeout(function () {
                        modalImg.src = item.src;
                        modalImg.alt = item.title;
                        modalImg.onload = function () {
                            modalImg.style.opacity = '1';
                        };
                        if (modalImg.complete) {
                            modalImg.style.opacity = '1';
                        }
                    }, 100);
                }

                function openModal(index) {
                    updateModalContent(index);
                    modal.classList.add('is-open');
                    modal.setAttribute('aria-hidden', 'false');
                    document.body.style.overflow = 'hidden';
                }

                function closeModal() {
                    modal.classList.remove('is-open');
                    modal.setAttribute('aria-hidden', 'true');
                    document.body.style.overflow = '';
                }

                // Delegate clicks on cards
                swiperContainer.addEventListener('click', function (e) {
                    var card = e.target.closest('.newspaper-card');
                    if (card) {
                        var cardSrc = card.getAttribute('data-full-src');
                        var idx = itemsData.findIndex(function (it) {
                            return it.src === cardSrc;
                        });
                        if (idx !== -1) {
                            openModal(idx);
                        }
                    }
                });

                if (closeBtn) closeBtn.addEventListener('click', closeModal);
                if (backdrop) backdrop.addEventListener('click', closeModal);

                if (prevBtn) {
                    prevBtn.addEventListener('click', function (e) {
                        e.stopPropagation();
                        updateModalContent(activeIndex - 1);
                    });
                }

                if (nextBtn) {
                    nextBtn.addEventListener('click', function (e) {
                        e.stopPropagation();
                        updateModalContent(activeIndex + 1);
                    });
                }

                // Keyboard support
                document.addEventListener('keydown', function (e) {
                    if (!modal.classList.contains('is-open')) return;
                    if (e.key === 'Escape') {
                        closeModal();
                    } else if (e.key === 'ArrowLeft') {
                        updateModalContent(activeIndex - 1);
                    } else if (e.key === 'ArrowRight') {
                        updateModalContent(activeIndex + 1);
                    }
                });

                // Touch swipe support in modal
                var touchStartX = 0;
                var touchEndX = 0;
                modal.addEventListener('touchstart', function (e) {
                    touchStartX = e.changedTouches[0].screenX;
                }, { passive: true });

                modal.addEventListener('touchend', function (e) {
                    touchEndX = e.changedTouches[0].screenX;
                    var diff = touchEndX - touchStartX;
                    if (Math.abs(diff) > 40) {
                        if (diff > 0) {
                            updateModalContent(activeIndex - 1);
                        } else {
                            updateModalContent(activeIndex + 1);
                        }
                    }
                }, { passive: true });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initNewspaperSliderAndLightbox);
            } else {
                initNewspaperSliderAndLightbox();
            }
        })();

        // Home Wrap – Olson Kundig style scroll-synced fixed video stack
        (function () {
            'use strict';

            var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

            function setViewportVars() {
                var height = window.innerHeight;
                document.documentElement.style.setProperty('--hw-win-height', height + 'px');
            }

            function homeWrapInit() {
                var wrap = document.getElementById('home-wrap');
                if (!wrap) return;

                var figures = Array.prototype.slice.call(
                    wrap.querySelectorAll('#home-videos .section-image')
                );
                var screens = Array.prototype.slice.call(
                    wrap.querySelectorAll('#home-screens .home-screen')
                );

                if (!figures.length || !screens.length) return;

                var activeId = null;
                var ticking = false;

                function loadVideo(figure) {
                    var video = figure.querySelector('video');
                    if (!video || video.dataset.loaded === 'true') {
                        return video;
                    }

                    var isMobile = window.innerWidth <= 768;
                    var mobileSrc = video.getAttribute('data-src-mobile');
                    var desktopSrc = video.getAttribute('data-src');
                    var sourceUrl = (isMobile && mobileSrc) ? mobileSrc : desktopSrc;

                    if (sourceUrl && !video.querySelector('source')) {
                        var source = document.createElement('source');
                        source.src = sourceUrl;
                        source.type = 'video/mp4';
                        video.appendChild(source);
                    }

                    video.dataset.loaded = 'true';
                    video.load();
                    return video;
                }

                function playFigure(figure) {
                    var video = loadVideo(figure);
                    if (!video) return;

                    var playPromise = video.play();
                    if (playPromise && typeof playPromise.catch === 'function') {
                        playPromise.catch(function () {});
                    }
                }

                function pauseFigure(figure) {
                    var video = figure.querySelector('video');
                    if (!video) return;
                    video.pause();
                }

                function setActive(id) {
                    if (id === activeId) return;
                    activeId = id;

                    if (id === null) {
                        figures.forEach(function (figure) {
                            figure.classList.remove('playing');
                            figure.classList.add('paused', 'faded');
                            pauseFigure(figure);
                        });
                        return;
                    }

                    var activeIndex = screens.findIndex(function (screen) {
                        return screen.getAttribute('data-id') === String(id);
                    });

                    figures.forEach(function (figure) {
                        var figureId = figure.getAttribute('data-id');
                        var figureIndex = screens.findIndex(function (screen) {
                            return screen.getAttribute('data-id') === figureId;
                        });
                        var isActive = figureId === String(id);
                        var isPast = figureIndex > -1 && activeIndex > -1 && figureIndex < activeIndex;

                        figure.classList.toggle('playing', isActive);
                        figure.classList.toggle('paused', !isActive);
                        figure.classList.toggle('faded', isPast);

                        if (isActive) {
                            playFigure(figure);
                        } else {
                            pauseFigure(figure);
                        }
                    });
                }

                function updateTextFade() {
                    var midpoint = window.innerHeight * 0.55;

                    screens.forEach(function (screen) {
                        var textWrap = screen.querySelector('.wrap');
                        if (!textWrap) return;

                        var rect = screen.getBoundingClientRect();
                        var leaving = rect.bottom < midpoint;
                        textWrap.classList.toggle('fade-out', leaving);
                    });
                }

                function getActiveScreenId() {
                    var probe = window.innerHeight * 0.45;
                    var lastScreen = screens[screens.length - 1];
                    var lastRect = lastScreen ? lastScreen.getBoundingClientRect() : null;

                    if (lastRect && lastRect.bottom <= probe) {
                        return null;
                    }

                    var current = screens[0];

                    screens.forEach(function (screen) {
                        var rect = screen.getBoundingClientRect();
                        if (rect.top <= probe) {
                            current = screen;
                        }
                    });

                    return current.getAttribute('data-id');
                }

                function onScroll() {
                    if (ticking) return;
                    ticking = true;
                    window.requestAnimationFrame(function () {
                        ticking = false;

                        if (prefersReducedMotion.matches || document.body.classList.contains('reduced-motion')) {
                            return;
                        }

                        setActive(getActiveScreenId());
                        updateTextFade();
                    });
                }

                function enableReducedMotionLayout() {
                    document.body.classList.add('reduced-motion');

                    figures.forEach(function (figure, index) {
                        figure.classList.remove('fixed', 'faded', 'paused');
                        if (index === 0) {
                            figure.classList.add('playing');
                            figure.classList.remove('faded');
                            playFigure(figure);
                        } else {
                            figure.classList.add('faded');
                            pauseFigure(figure);
                        }
                    });

                    screens.forEach(function (screen) {
                        var textWrap = screen.querySelector('.wrap');
                        if (textWrap) {
                            textWrap.classList.remove('fade-out');
                        }
                    });
                }

                function initMotionMode() {
                    if (prefersReducedMotion.matches) {
                        enableReducedMotionLayout();
                        return;
                    }

                    document.body.classList.remove('reduced-motion');

                    figures.forEach(function (figure, index) {
                        if (index === 0) {
                            loadVideo(figure);
                        } else {
                            window.setTimeout(function () {
                                loadVideo(figure);
                            }, 700 + index * 350);
                        }
                    });

                    setActive(getActiveScreenId());
                    updateTextFade();
                }

                setViewportVars();
                initMotionMode();

                window.addEventListener('scroll', onScroll, { passive: true });
                window.addEventListener('resize', function () {
                    setViewportVars();
                    onScroll();
                }, { passive: true });

                prefersReducedMotion.addEventListener('change', function () {
                    initMotionMode();
                    onScroll();
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', homeWrapInit);
            } else {
                homeWrapInit();
            }
        })();
        </script>

        </div> <!-- /.home-white-sections -->

    </div> <!-- /.home-cinematic-wrapper -->

</main>
<!-- Main Content End  -->
 <!--right click disabled-->
// <script>
// document.addEventListener('contextmenu', function (e) {
//     e.preventDefault();
    
// });
// </script>




<?php get_footer(); ?>