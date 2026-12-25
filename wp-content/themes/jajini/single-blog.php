<?php
/**
 * Template Post Type: blog
 */

include get_template_directory() . '/header.php';
?>

<style>
/* ── Breadcrumb Navigation ── */
.pageTitle {
    margin-top: 0 !important;
    padding-top: 62px !important;
    padding-bottom: 15px !important;
    background-color: #ffffff !important;
}

@media (max-width: 991.98px) {
    .pageTitle {
        padding-top: 55px !important;
        padding-bottom: 15px !important;
    }
}

.pageTitle,
.pageTitle *,
.pageTitle .breadcrumb-item {
    font-family: 'Manrope', sans-serif !important;
}

.pageTitle .breadcrumb {
    padding: 0 !important;
    margin: 0 !important;
    background: transparent !important;
    display: flex !important;
    align-items: center !important;
    list-style: none !important;
}

.pageTitle .breadcrumb-item {
    font-size: 14px !important;
    color: #444444 !important;
}

.pageTitle .breadcrumb-item a {
    color: #444444 !important;
    text-decoration: none !important;
    transition: color 0.2s ease !important;
}

.pageTitle .breadcrumb-item a:hover {
    color: rgb(176, 96, 128) !important;
}

.pageTitle .breadcrumb-item.active {
    color: rgb(176, 96, 128) !important;
    font-weight: 500 !important;
}

.pageTitle .breadcrumb-item + .breadcrumb-item::before {
    content: "/" !important;
    padding: 0 8px !important;
    color: #888888 !important;
}

/* ── Hero Section ── */
.blog-single-page-title-section {
    padding: 60px 0 !important;
    background-color: rgb(244, 244, 244) !important;
    background-image: none !important;
    min-height: auto !important;
    height: auto !important;
    display: block !important;
    margin-bottom: 40px !important;
}

.blog-single-page-title-section::before {
    display: none !important;
}

.blog-single-page-title-section .title-block {
    text-align: center !important;
    max-width: 100% !important;
    padding-left: 0 !important;
    margin: 0 auto !important;
}

.blog-single-page-title-section .title-block h1 {
    font-family: 'Cormorant Garamond', serif !important;
    font-size: 42px !important;
    line-height: 1.2 !important;
    color: #000000 !important;
    font-weight: 700 !important;
    margin: 0 !important;
    text-align: center !important;
}

/* ── Rich Content Styling ── */
.blog-single-body-content {
    font-family: 'Manrope', sans-serif !important;
    font-size: 16px;
    line-height: 1.8;
    color: #333333;
}

.blog-single-body-content p,
.blog-single-body-content li,
.blog-single-body-content span:not(i),
.blog-single-body-content div:not(i),
.blog-meta-info {
    font-family: 'Manrope', sans-serif !important;
    margin-bottom: 24px;
}

/* ── Blog Meta Author Link ── */
.blog-meta-author-link {
    color: #777777 !important;
    text-decoration: none !important;
    transition: color 0.2s ease, opacity 0.2s ease !important;
    display: inline-flex;
    align-items: center;
}

.blog-meta-author-link:hover,
.blog-meta-author-link:focus {
    color: rgb(192, 86, 109) !important;
    text-decoration: none !important;
}

.blog-meta-author-link:hover i {
    color: rgb(176, 96, 128) !important;
}

.doc-author-name a {
    color: inherit !important;
    text-decoration: none !important;
    transition: color 0.2s ease !important;
}

.doc-author-name a:hover,
.doc-author-name a:focus {
    color: rgb(150, 74, 104) !important;
    text-decoration: none !important;
}

.more-blog-card-author-link {
    color: inherit !important;
    text-decoration: none !important;
    transition: color 0.2s ease !important;
}

.more-blog-card-author-link:hover,
.more-blog-card-author-link:focus {
    color: rgb(192, 86, 109) !important;
    text-decoration: none !important;
}

/* Ensure FontAwesome icons render correctly and are not overridden by wildcard font styles */
.blog-single-page-title-section i,
.blog-meta-info i,
.blog-single-body-content i,
.blog-sidebar i,
.more-blogs-section i,
.more-blog-card i,
.more-blog-card-meta i,
.more-blog-card-read-badge i,
.more-blog-card-readmore i,
i.fas, i.far, i.fab, i.fa, i[class*="fa-"] {
    font-family: 'Font Awesome 6 Free' !important;
    font-style: normal !important;
    font-variant: normal !important;
    text-rendering: auto !important;
    line-height: 1 !important;
}

i.far, i.fa-regular, .far {
    font-weight: 400 !important;
}

i.fas, i.fa-solid, .fas {
    font-weight: 900 !important;
}

i.fab, i.fa-brands, .fab {
    font-family: 'Font Awesome 6 Brands' !important;
    font-weight: 400 !important;
}


.blog-single-body-content h1,
.blog-single-body-content h2, 
.blog-single-body-content h3, 
.blog-single-body-content h4,
.blog-single-body-content h5,
.blog-single-body-content h6 {
    font-family: 'Manrope', sans-serif !important;
    color: #000000;
    font-weight: 700;
    margin-top: 40px;
    margin-bottom: 20px;
}
.blog-single-body-content h2 {
    font-size: 32px !important;
    line-height: 1.3 !important;
    margin-top: 48px !important;
    margin-bottom: 18px !important;
}

.blog-single-body-content h3 {
    font-size: 24px !important;
    line-height: 1.35 !important;
    font-weight: 600 !important;
    margin-top: 36px !important;
    margin-bottom: 14px !important;
}
.blog-single-body-content ul {
    list-style: none !important;
    margin-left: 0 !important;
    margin-bottom: 24px !important;
    padding-left: 0 !important;
}

.blog-single-body-content ol {
    list-style: none !important;
    margin-left: 0 !important;
    margin-bottom: 24px !important;
    padding-left: 0 !important;
    counter-reset: list-counter;
}

.blog-single-body-content ul li {
    margin-bottom: 12px !important;
    font-family: 'Manrope', sans-serif !important;
    font-size: 16px !important;
    line-height: 1.8 !important;
    color: #333333 !important;
    padding-left: 28px !important;
    position: relative;
}

.blog-single-body-content ul li::before {
    content: '' !important;
    position: absolute;
    left: 0;
    top: 11px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: linear-gradient(135deg, rgb(192, 86, 109), rgb(220, 120, 140));
    box-shadow: 0 2px 6px rgba(192, 86, 109, 0.3);
}

.blog-single-body-content ol li {
    margin-bottom: 12px !important;
    font-family: "Inter", sans-serif !important;
    font-size: 16px !important;
    line-height: 1.8 !important;
    color: #333333 !important;
    padding-left: 34px !important;
    position: relative;
    counter-increment: list-counter;
}

.blog-single-body-content ol li::before {
    content: counter(list-counter) !important;
    position: absolute;
    left: 0;
    top: 3px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: linear-gradient(135deg, rgb(192, 86, 109), rgb(220, 120, 140));
    color: #ffffff;
    font-size: 12px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 6px rgba(192, 86, 109, 0.3);
}

.blog-single-body-content strong, 
.blog-single-body-content b {
    font-weight: 700 !important;
    color: #000000 !important;
}

.blog-single-body-content blockquote {
    border-left: 4px solid rgb(192, 86, 109) !important;
    padding-left: 20px !important;
    margin: 30px 0 !important;
    font-style: italic !important;
    color: #555555 !important;
}

/* ── Content Images & Media Alignment (Crisp, High Quality, Non-Stretched) ── */
.blog-single-body-content img {
    max-width: 100% !important;
    height: auto !important;
    width: auto;
    border-radius: 8px;
    object-fit: contain;
    image-rendering: -webkit-optimize-contrast;
    image-rendering: crisp-edges;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    display: inline-block;
    vertical-align: middle;
}

/* Center aligned content images */
.blog-single-body-content img.aligncenter,
.blog-single-body-content .aligncenter img,
.blog-single-body-content figure.aligncenter img,
.blog-single-body-content p > img.aligncenter {
    display: block !important;
    margin-left: auto !important;
    margin-right: auto !important;
    margin-top: 28px !important;
    margin-bottom: 28px !important;
    clear: both;
}

.blog-single-body-content .aligncenter {
    text-align: center !important;
    clear: both;
}

/* Left aligned content images */
.blog-single-body-content img.alignleft,
.blog-single-body-content .alignleft img,
.blog-single-body-content figure.alignleft {
    float: left !important;
    margin: 10px 24px 20px 0 !important;
    display: block !important;
    max-width: 50% !important;
}

/* Right aligned content images */
.blog-single-body-content img.alignright,
.blog-single-body-content .alignright img,
.blog-single-body-content figure.alignright {
    float: right !important;
    margin: 10px 0 20px 24px !important;
    display: block !important;
    max-width: 50% !important;
}

/* None aligned content images */
.blog-single-body-content img.alignnone,
.blog-single-body-content .alignnone img {
    display: block !important;
    margin-top: 20px !important;
    margin-bottom: 20px !important;
}

/* Full-width content images when explicitly intended */
.blog-single-body-content img.size-full:not([width]),
.blog-single-body-content img.size-large:not([width]) {
    width: 100% !important;
}

.blog-single-body-content figure.wp-caption,
.blog-single-body-content .wp-block-image {
    max-width: 100% !important;
    margin: 24px auto !important;
}

.blog-single-body-content .wp-caption-text {
    font-family: 'Manrope', sans-serif !important;
    font-size: 14px !important;
    color: #777777 !important;
    text-align: center !important;
    margin-top: 8px !important;
}

/* ── Blog FAQ Section (Matches faq.php) ── */
.blog-faq-section {
    margin-top: 45px;
    margin-bottom: 40px;
}

.blog-faq-section .blog-faq-title {
    font-family: 'Manrope', sans-serif !important;
    font-size: 26px !important;
    font-weight: 700 !important;
    color: #000000 !important;
    margin-top: 0 !important;
    margin-bottom: 22px !important;
    line-height: 1.3 !important;
}

.blog-faq-section,
.blog-faq-section p,
.blog-faq-section li,
.blog-faq-section span,
.blog-faq-section div,
.blog-faq-section .accordion-button,
.blog-faq-section .accordion-body,
.blog-faq-section .accordion-body p {
    font-family: 'Manrope', sans-serif !important;
}

.blog-faq-section .accordion .accordion-item,
.blog-faq-section .accordion .accordion-header,
.blog-faq-section .accordion .accordion-button,
.blog-faq-section .accordion .accordion-button:not(.collapsed),
.blog-faq-section .accordion .accordion-collapse,
.blog-faq-section .accordion .accordion-body {
    border-radius: 6px !important;
    border: none !important;
    background-color: rgb(249, 250, 251) !important;
}

.blog-faq-section .accordion .accordion-item {
    margin-bottom: 14px !important;
    overflow: hidden !important;
}

.blog-faq-section .accordion .accordion-button {
    padding: 20px 64px 20px 24px !important;
    font-size: 17px !important;
    font-weight: 600 !important;
    color: #111111 !important;
    box-shadow: none !important;
    position: relative !important;
    width: 100% !important;
    text-align: left !important;
    cursor: pointer !important;
}

.blog-faq-section .accordion .accordion-button:not(.collapsed) {
    color: #111111 !important;
    box-shadow: none !important;
}

/* Custom Circular +/- Icon on Right */
.blog-faq-section .accordion .accordion-button::after {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 30px !important;
    height: 30px !important;
    border: 1.5px solid rgb(176, 96, 128) !important;
    border-radius: 50% !important;
    background-image: none !important;
    content: "+" !important;
    font-size: 18px !important;
    font-weight: 500 !important;
    color: rgb(176, 96, 128) !important;
    line-height: 1 !important;
    position: absolute !important;
    right: 22px !important;
    top: 50% !important;
    transform: translateY(-50%) rotate(0deg) !important;
    transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1), background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease !important;
    pointer-events: none !important;
}

.blog-faq-section .accordion .accordion-button:hover::after {
    background-color: rgb(176, 96, 128) !important;
    color: #ffffff !important;
}

.blog-faq-section .accordion .accordion-button:not(.collapsed)::after,
.blog-faq-section .accordion .accordion-button[aria-expanded="true"]::after {
    content: "–" !important;
    border-color: rgb(176, 96, 128) !important;
    color: rgb(176, 96, 128) !important;
    transform: translateY(-50%) rotate(180deg) !important;
}

.blog-faq-section .accordion .accordion-button:not(.collapsed):hover::after,
.blog-faq-section .accordion .accordion-button[aria-expanded="true"]:hover::after {
    content: "–" !important;
    background-color: rgb(176, 96, 128) !important;
    border-color: rgb(176, 96, 128) !important;
    color: #ffffff !important;
}

.blog-faq-section .accordion .accordion-body {
    padding: 8px 24px 24px !important;
    text-align: left !important;
}

.blog-faq-section .accordion .accordion-body p {
    font-family: 'Manrope', sans-serif !important;
    font-size: 16px !important;
    line-height: 1.75 !important;
    color: #222222 !important;
    margin: 0 0 14px 0 !important;
}

.blog-faq-section .accordion .accordion-body p:last-child {
    margin-bottom: 0 !important;
}

.blog-faq-section .accordion .accordion-body ul {
    list-style: disc !important;
    padding-left: 24px !important;
    margin: 10px 0 16px 0 !important;
}

.blog-faq-section .accordion .accordion-body ol {
    list-style: decimal !important;
    padding-left: 24px !important;
    margin: 10px 0 16px 0 !important;
}

.blog-faq-section .accordion .accordion-body li {
    font-family: 'Manrope', sans-serif !important;
    font-size: 16px !important;
    line-height: 1.75 !important;
    color: #222222 !important;
    margin-bottom: 8px !important;
    padding-left: 4px !important;
}

@media (max-width: 767px) {
    .blog-faq-section {
        margin-top: 30px;
        margin-bottom: 30px;
    }
    .blog-faq-section .blog-faq-title {
        font-size: 20px !important;
        margin-bottom: 16px !important;
    }
    .blog-faq-section .accordion .accordion-button {
        padding: 15px 50px 15px 16px !important;
        font-size: 15px !important;
    }
    .blog-faq-section .accordion .accordion-button::after {
        width: 26px !important;
        height: 26px !important;
        font-size: 15px !important;
        right: 14px !important;
    }
    .blog-faq-section .accordion .accordion-body {
        padding: 6px 16px 18px !important;
    }
    .blog-faq-section .accordion .accordion-body p {
        font-size: 14px !important;
        line-height: 1.65 !important;
    }
}

/* ── Sidebar Styling ── */
.blog-sidebar {
    background: #ffffff;
    border: 1px solid #eef1f4;
    border-radius: 8px;
    padding: 30px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    position: sticky;
    top: 100px;
}

/* Desktop container layout */
.blog-single-main-container {
    padding-left: 80px;
    padding-right: 0;
    max-width: 100%;
}

.blog-single-main-container > .row {
    margin-right: 0;
    margin-left: 0;
}

.sidebar-widget-title {
    font-family: "Inter", sans-serif;
    font-size: 20px;
    font-weight: 700;
    color: #000000;
    margin-top: 0;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid #fff4f6;
    position: relative;
}

.sidebar-widget-title::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 50px;
    height: 2px;
    background-color: rgb(192, 86, 109);
}

.latest-blogs-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.latest-blogs-item {
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #f4f6f8;
}

.latest-blogs-item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.latest-blogs-link {
    font-family: "Inter", sans-serif;
    font-size: 15px;
    font-weight: 600;
    line-height: 1.4;
    color: #222222;
    text-decoration: none;
    transition: color 0.25s ease;
    display: block;
}

.latest-blogs-link:hover {
    color: rgb(192, 86, 109);
    text-decoration: none;
}

.latest-blogs-date {
    font-size: 12px;
    color: #999999;
    margin-top: 4px;
    display: block;
}

/* ── Single Blog Featured Image (Non-Cropped / Natural Aspect Ratio) ── */
.blog-single-main-image-wrap {
    width: 100%;
    margin-bottom: 30px;
    background: transparent;
    text-align: center;
}

.blog-single-featured-image {
    width: 100% !important;
    height: auto !important;
    max-height: none !important;
    max-width: 100% !important;
    object-fit: contain !important;
    border-radius: 8px !important;
    margin-bottom: 0 !important;
    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    display: block !important;
}

/* ── More Blogs Section (Carousel Slider) ── */
.more-blogs-section {
    padding: 70px 0 85px;
    background-color: #faf7f8;
    border-top: 1px solid #f0e6ea;
    position: relative;
}

.more-blogs-container {
    max-width: 1240px !important;
    margin: 0 auto !important;
    padding: 0 20px;
    position: relative;
}

.more-blogs-section .section-heading {
    font-family: 'Cormorant Garamond', serif;
    font-size: 38px;
    font-weight: 700;
    color: #000000;
    text-align: center;
    margin-bottom: 8px;
}

.more-blogs-section .section-subheading {
    font-family: "Manrope", sans-serif;
    font-size: 15px;
    color: #777777;
    text-align: center;
    margin-bottom: 35px;
}

.more-blogs-section .section-heading-line {
    width: 50px;
    height: 3px;
    background: linear-gradient(135deg, rgb(192, 86, 109), rgb(220, 120, 140));
    margin: 0 auto 12px;
    border-radius: 3px;
}

.more-blogs-slider-wrapper {
    position: relative;
    padding: 10px 48px 0;
}

.more-blogs-swiper {
    width: 100%;
    overflow: hidden;
    padding: 15px 4px 30px 4px;
}

.more-blogs-swiper .swiper-wrapper {
    align-items: stretch;
}

.more-blogs-swiper .swiper-slide {
    height: auto;
    display: flex;
    box-sizing: border-box;
}

.more-blog-card {
    background: #ffffff;
    border: 1px solid #eee4e8;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.04);
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    width: 100%;
    display: flex;
    flex-direction: column;
    height: 100%;
    margin-bottom: 0;
}

.more-blog-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(176, 96, 128, 0.14);
    border-color: #dfb8c7;
}

.more-blog-card-image-link {
    display: block;
    width: 100%;
    height: 220px;
    overflow: hidden;
    position: relative;
    background-color: #f7f7f7;
}

.more-blog-card-image-link img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.more-blog-card:hover .more-blog-card-image-link img {
    transform: scale(1.06);
}

.more-blog-card-read-badge {
    position: absolute;
    bottom: 12px;
    left: 12px;
    background: rgba(0,0,0,0.65);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    color: #ffffff;
    font-family: "Manrope", sans-serif;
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

.more-blog-card-read-badge i {
    color: #f8c8dc;
    font-size: 10px;
}

.more-blog-card-body {
    padding: 22px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.more-blog-card-title {
    font-family: "Cormorant Garamond", serif !important;
    font-size: 22px;
    font-weight: 700;
    line-height: 1.35;
    margin-top: 0;
    margin-bottom: 10px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 58px;
}

.more-blog-card-title a {
    color: #111111;
    text-decoration: none;
    transition: color 0.25s ease;
}

.more-blog-card-title a:hover {
    color: rgb(192, 86, 109);
}

.more-blog-card-meta {
    font-family: "Manrope", sans-serif;
    font-size: 12.5px;
    color: #888888;
    margin-bottom: 14px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.more-blog-card-meta i {
    color: rgb(192, 86, 109);
    margin-right: 4px;
}

.more-blog-card-desc {
    font-family: "Manrope", sans-serif;
    font-size: 13.5px;
    line-height: 1.65;
    color: #555555;
    margin-bottom: 18px;
    flex-grow: 1;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.more-blog-card-readmore {
    font-family: "Manrope", sans-serif;
    font-size: 12.5px;
    font-weight: 700;
    color: rgb(192, 86, 109);
    text-transform: uppercase;
    text-decoration: none;
    letter-spacing: 0.06em;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.25s ease;
    margin-top: auto;
}

.more-blog-card-readmore:hover {
    color: #000000;
    transform: translateX(4px);
}

/* Slider Controls */
.more-blogs-arrow {
    position: absolute;
    top: calc(50% - 15px);
    transform: translateY(-50%);
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: #ffffff;
    border: 1px solid #ebd7df;
    color: rgb(192, 86, 109);
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    transition: all 0.25s ease;
    padding: 0;
}

.more-blogs-arrow:hover {
    background: rgb(192, 86, 109);
    color: #ffffff;
    border-color: rgb(192, 86, 109);
    box-shadow: 0 6px 20px rgba(192, 86, 109, 0.3);
}

.more-blogs-prev {
    left: 0;
}

.more-blogs-next {
    right: 0;
}

.more-blogs-arrow.swiper-button-disabled {
    opacity: 0.35;
    cursor: not-allowed;
    pointer-events: none;
}

.more-blogs-pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 6px;
    margin-top: 15px;
}

.more-blogs-pagination .swiper-pagination-bullet {
    width: 8px;
    height: 8px;
    background: #d4b8c3;
    opacity: 0.7;
    transition: all 0.3s ease;
    border-radius: 4px;
    cursor: pointer;
    margin: 0 !important;
}

.more-blogs-pagination .swiper-pagination-bullet-active {
    background: rgb(192, 86, 109);
    width: 24px;
    opacity: 1;
}

/* ── Mobile Responsive ── */
@media (max-width: 991px) {
    .blog-sidebar {
        display: none !important;
    }

    .blog-single-page-title-section {
        padding: 40px 20px !important;
        margin-bottom: 25px !important;
        background-color: rgb(244, 244, 244) !important;
        background-image: none !important;
        background: rgb(244, 244, 244) !important;
    }

    .blog-single-page-title-section::before,
    .blog-single-page-title-section::after {
        display: none !important;
        background: none !important;
    }

    .blog-single-page-title-section .title-block h1 {
        font-size: 26px !important;
        line-height: 1.3 !important;
        color: #000000 !important;
    }

    .blog-meta-info {
        gap: 10px !important;
        font-size: 12px !important;
    }

    .blog-single-main-container {
        padding-left: 20px !important;
        padding-right: 20px !important;
    }

    .blog-single-main-container .row {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }

    .blog-single-main-container .col-12 {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    .blog-single-featured-image {
        height: auto !important;
        max-height: none !important;
        border-radius: 6px !important;
        margin-bottom: 20px !important;
    }

    .blog-single-body-content {
        font-size: 15px;
    }

   .blog-single-body-content h2 {
    font-size: 26px !important;
    margin-top: 36px !important;
}

.blog-single-body-content h3 {
    font-size: 21px !important;
    margin-top: 28px !important;
}
    .more-blogs-section {
        padding: 45px 0 55px;
    }

    .more-blogs-section .section-heading {
        font-size: 28px;
    }

    .more-blogs-slider-wrapper {
        padding: 10px 40px 0;
    }

    .more-blog-card-image-link {
        height: 200px;
    }
}

@media (max-width: 767px) {
    .blog-single-page-title-section {
        padding: 30px 15px !important;
        margin-bottom: 20px !important;
        background-color: rgb(244, 244, 244) !important;
        background: rgb(244, 244, 244) !important;
    }

    .blog-single-page-title-section .title-block h1 {
        font-size: 22px !important;
        line-height: 1.35 !important;
        color: #000000 !important;
        padding: 0 5px !important;
    }

    .blog-meta-info {
        flex-direction: row !important;
        flex-wrap: wrap !important;
        justify-content: center !important;
        gap: 8px 16px !important;
        font-size: 12px !important;
        margin-top: 12px !important;
    }

    .blog-single-main-container {
        padding-left: 15px !important;
        padding-right: 15px !important;
    }

    .blog-single-main-container .row {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }

    .blog-single-main-container .col-12 {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    .blog-single-featured-image {
        height: auto !important;
        max-height: none !important;
        border-radius: 6px !important;
    }

    .blog-single-body-content {
        font-size: 14px;
        line-height: 1.7;
    }

    .blog-single-body-content h2 {
    font-size: 23px !important;
    margin-top: 30px !important;
    margin-bottom: 14px !important;
    }

    .blog-single-body-content h3 {
        font-size: 19px !important;
        margin-top: 24px !important;
        margin-bottom: 12px !important;
    }

    .blog-single-body-content ul li {
        padding-left: 24px !important;
        font-size: 14px !important;
    }

    .blog-single-body-content ol li {
        padding-left: 30px !important;
        font-size: 14px !important;
    }

    .blog-single-body-content ol li::before {
        width: 20px;
        height: 20px;
        font-size: 10px;
        top: 4px;
    }

    .blog-single-body-content blockquote {
        padding-left: 15px !important;
        margin: 20px 0 !important;
        font-size: 14px !important;
    }

    .more-blogs-section {
        padding: 40px 0 50px;
    }

    .more-blogs-section .section-heading {
        font-size: 24px;
    }

    .more-blogs-section .section-subheading {
        font-size: 13.5px;
        margin-bottom: 25px;
    }

    .more-blogs-slider-wrapper {
        padding: 0 35px;
    }

    .more-blogs-arrow {
        width: 34px;
        height: 34px;
        font-size: 13px;
    }

    .more-blog-card-image-link {
        height: 190px;
    }

    .more-blog-card-body {
        padding: 16px;
    }

    .more-blog-card-title {
        font-size: 18px;
        min-height: 48px;
    }
}

/* ══════════════════════════════════════════════════════════
   AUTHOR / DOCTOR CARD  (below blog content)
══════════════════════════════════════════════════════════ */
.doc-author-card {
    margin: 40px 0 14px;
    padding: 0;
}

.doc-author-card-inner {
    display: flex;
    align-items: center;
    gap: 24px;
    background: #ffffff;
    border: none;
    border-radius: 14px;
    padding: 12px 0;
    max-width: 560px;
}

.doc-author-photo-wrap {
    flex-shrink: 0;
}

.doc-author-photo {
    width: 115px;
    height: 140px;
    border-radius: 16px;
    object-fit: cover;
    display: block;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
}

.doc-author-photo-placeholder {
    width: 115px;
    height: 140px;
    border-radius: 16px;
    background: #fbf2f6;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 44px;
    color: rgb(176, 96, 128);
}

.doc-author-info {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
}

.doc-author-name {
    font-family: 'Manrope', sans-serif !important;
    font-size: 23px !important;
    font-weight: 700 !important;
    color: rgb(176, 96, 128) !important;
    margin: 0 0 5px !important;
    line-height: 1.25 !important;
}

.doc-author-specialty {
    font-family: 'Manrope', sans-serif !important;
    font-size: 15px !important;
    color: #707070 !important;
    margin: 0 0 16px !important;
    font-weight: 400 !important;
    line-height: 1.35 !important;
}

.doc-author-actions {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.doc-appt-btn {
    font-family: 'Manrope', sans-serif !important;
    font-size: 15px !important;
    font-weight: 600 !important;
    color: rgb(176, 96, 128) !important;
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    transition: color 0.2s ease, transform 0.2s ease !important;
}

.doc-appt-btn:hover {
    color: rgb(148, 72, 102) !important;
    text-decoration: none !important;
}

.doc-profile-btn {
    font-family: 'Manrope', sans-serif !important;
    font-size: 15px !important;
    font-weight: 700 !important;
    color: #111111 !important;
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    transition: color 0.2s ease, transform 0.2s ease !important;
}

.doc-profile-btn:hover {
    color: rgb(176, 96, 128) !important;
    text-decoration: none !important;
}

.doc-btn-arrow {
    font-size: 18px;
    line-height: 1;
    font-weight: 600;
    display: inline-block;
    transition: transform 0.2s ease;
}

.doc-appt-btn:hover .doc-btn-arrow,
.doc-profile-btn:hover .doc-btn-arrow {
    transform: translateX(3px);
}

@media (max-width: 575px) {
    .doc-author-card-inner {
        flex-direction: row;
        gap: 16px;
    }
    .doc-author-photo,
    .doc-author-photo-placeholder {
        width: 95px;
        height: 120px;
    }
    .doc-author-name {
        font-size: 20px !important;
    }
    .doc-author-specialty {
        font-size: 14px !important;
    }
}
</style>

<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

<?php
// A. Retrieve custom card settings or fallbacks
$card_title = get_post_meta( get_the_ID(), '_blog_card_title', true );
if ( empty( $card_title ) ) {
    $card_title = get_the_title();
}

$card_date = get_post_meta( get_the_ID(), '_blog_card_date', true );
if ( empty( $card_date ) ) {
    $card_date = get_the_date();
}

$card_author = get_post_meta( get_the_ID(), '_blog_card_author', true );
if ( empty( $card_author ) ) {
    $card_author = get_the_author();
}

$card_read_time = get_post_meta( get_the_ID(), '_blog_card_read_time', true );
if ( empty( $card_read_time ) ) {
    $content = get_post_field( 'post_content', get_the_ID() );
    $word_count = str_word_count( strip_tags( $content ) );
    $card_read_time = ceil( $word_count / 200 );
    if ( $card_read_time < 1 ) {
        $card_read_time = 1;
    }
}

// B. Retrieve custom main page settings or fallbacks
$main_title = get_post_meta( get_the_ID(), '_blog_main_title', true );
if ( empty( $main_title ) ) {
    $main_title = get_the_title();
}

$main_image = get_post_meta( get_the_ID(), '_blog_main_image', true );
if ( empty( $main_image ) ) {
    $main_image = get_the_post_thumbnail_url( get_the_ID(), 'large' );
    $ext_url = get_post_meta( get_the_ID(), '_thumbnail_ext_url', true );
    if ( ! $main_image && ! empty( $ext_url ) ) {
        $main_image = $ext_url;
    }
}
if ( empty( $main_image ) ) {
    $main_image = get_template_directory_uri() . '/images/conditions/dense-breasts.webp';
}

$main_desc = get_post_meta( get_the_ID(), '_blog_main_description', true );
if ( empty( $main_desc ) ) {
    $main_desc = get_the_content();
}

// C. Retrieve Doctor/Author Profile fields
$selected_doctor_id = (int) get_post_meta( get_the_ID(), '_blog_doctor_id', true );
$doc_data = null;
if ( $selected_doctor_id && function_exists( 'jajini_get_doctor_data' ) ) {
    $doc_data = jajini_get_doctor_data( $selected_doctor_id );
}

// Fallback: If not explicitly selected, check for any published doctor
if ( ! $doc_data && function_exists( 'jajini_get_doctor_data' ) ) {
    $fallback_docs = get_posts( array(
        'post_type'      => 'doctor',
        'posts_per_page' => 1,
        'post_status'    => 'publish',
    ) );
    if ( ! empty( $fallback_docs ) ) {
        $doc_data = jajini_get_doctor_data( $fallback_docs[0]->ID );
    }
}

if ( $doc_data ) {
    $doc_name        = $doc_data['name'];
    $doc_photo       = $doc_data['photo'];
    $doc_specialty   = $doc_data['specialty'];
    $doc_appt_url    = home_url( '/contact/' );
    $doc_profile_url = $doc_data['profile_url'];
} else {
    $doc_photo       = get_post_meta( get_the_ID(), '_blog_doc_photo', true );
    $doc_name        = get_post_meta( get_the_ID(), '_blog_doc_name', true );
    if ( empty( $doc_name ) ) $doc_name = $card_author;
    $doc_specialty   = get_post_meta( get_the_ID(), '_blog_doc_specialty', true );
    $doc_appt_url    = home_url( '/contact/' );
    $doc_profile_url = get_post_meta( get_the_ID(), '_blog_doc_profile_url', true );
}

$profile_href = ! empty( $doc_profile_url ) && untrailingslashit( $doc_profile_url ) !== untrailingslashit( home_url( '/about' ) )
    ? esc_url( $doc_profile_url )
    : home_url( '/about/jajini-susan-varghese/' );
?>

<main>
    <nav class="pageTitle" aria-label="breadcrumb">
        <div class="custom-container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/blogs/' ) ); ?>">Blogs</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo esc_html( $main_title ); ?></li>
            </ol>
        </div>
    </nav>

<!-- Hero Section -->
<section class="container-fluid blog-single-page-title-section">
    <div class="container custom-container">
        <div class="row">
            <div class="col-12 col-xl-10 mx-auto">
                <div class="title-block">
                    <h1><?php echo esc_html( $main_title ); ?></h1>
                    <div class="blog-meta-info" style="font-family: 'Manrope', sans-serif; font-size: 14px; color: #777777; margin-top: 15px; display: flex; flex-wrap: wrap; justify-content: center; gap: 20px;">
                        <span class="meta-item"><a href="<?php echo esc_url( $profile_href ); ?>" class="blog-meta-author-link"><i class="far fa-user" style="color: rgb(192, 86, 109); margin-right: 6px;"></i> By <?php echo esc_html( $card_author ); ?></a></span>
                        <span class="meta-item"><i class="far fa-calendar-alt" style="color: rgb(192, 86, 109); margin-right: 6px;"></i> <?php echo esc_html( $card_date ); ?></span>
                        <span class="meta-item"><i class="far fa-clock" style="color: rgb(192, 86, 109); margin-right: 6px;"></i> <?php echo esc_html( $card_read_time ); ?> min read</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content + Sidebar -->
<div class="container-fluid mainContent pt-0 pb-5">
    <div class="container-fluid blog-single-main-container">
        <div class="row">
            <!-- Left Column: Blog Post Content -->
            <div class="col-12 col-lg-8">
                
                <!-- Blog Main Page Section -->
                <div class="blog-main-page-section mb-5" data-aos="fade-up">
                    <?php if ( ! empty( $main_image ) ) : ?>
                        <div class="blog-single-main-image-wrap">
                            <img src="<?php echo esc_url( $main_image ); ?>" alt="<?php echo esc_attr( $main_title ); ?>" class="blog-single-featured-image" loading="eager" />
                        </div>
                    <?php endif; ?>

                    <div class="blog-single-body-content">
                        <?php
                        $rendered_desc = function_exists( 'jajini_upgrade_content_images' )
                            ? jajini_upgrade_content_images( $main_desc )
                            : $main_desc;
                        echo apply_filters( 'the_content', $rendered_desc );
                        ?>
                    </div>
                </div>

                <?php
                // FAQ Section: No fallback. Only show if "Hide FAQ section" is NOT checked and custom FAQs exist for this blog
                $hide_blog_faqs = get_post_meta( get_the_ID(), '_blog_hide_faqs', true );
                if ( $hide_blog_faqs !== '1' ) :
                    $blog_faqs = get_post_meta( get_the_ID(), '_blog_faqs', true );
                    if ( ! empty( $blog_faqs ) && is_array( $blog_faqs ) ) :
                        $valid_faqs = array();
                        foreach ( $blog_faqs as $item ) {
                            $q = isset( $item['question'] ) ? trim( $item['question'] ) : '';
                            $a = isset( $item['answer'] ) ? trim( $item['answer'] ) : '';
                            if ( ! empty( $q ) || ! empty( strip_tags( $a ) ) ) {
                                $valid_faqs[] = $item;
                            }
                        }

                        if ( ! empty( $valid_faqs ) ) :
                            $blog_faq_title = get_post_meta( get_the_ID(), '_blog_faq_title', true );
                            if ( empty( $blog_faq_title ) ) {
                                $blog_faq_title = 'Frequently Asked Questions';
                            }
                ?>
                <section class="blog-faq-section faq-page-content" data-aos="fade-up">
                    <h2 class="blog-faq-title"><?php echo esc_html( $blog_faq_title ); ?></h2>
                    <div class="accordion" id="blogFaqAccordion">
                        <?php
                        foreach ( $valid_faqs as $index => $item ) :
                            $q = isset( $item['question'] ) ? $item['question'] : '';
                            $a = isset( $item['answer'] ) ? $item['answer'] : '';
                            $head_id   = 'heading-blog-faq-' . ( $index + 1 );
                            $target_id = 'collapse-blog-faq-' . ( $index + 1 );
                            $is_first  = ( 0 === $index );
                        ?>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="<?php echo esc_attr( $head_id ); ?>">
                                <button class="accordion-button <?php echo $is_first ? '' : 'collapsed'; ?>" type="button" data-bs-target="#<?php echo esc_attr( $target_id ); ?>" aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $target_id ); ?>">
                                    <?php echo esc_html( $q ); ?>
                                </button>
                            </h3>
                            <div id="<?php echo esc_attr( $target_id ); ?>" class="accordion-collapse collapse <?php echo $is_first ? 'show' : ''; ?>" aria-labelledby="<?php echo esc_attr( $head_id ); ?>">
                                <div class="accordion-body">
                                    <?php
                                    // Rich content output supporting bullets, paragraphs, and formatting
                                    echo apply_filters( 'the_content', $a );
                                    ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </section>
                <?php
                        endif;
                    endif;
                endif;
                ?>

                <?php if ( ! empty( $doc_name ) ) : ?>
                <!-- ── Author / Doctor Card ── -->
                <div class="doc-author-card" id="doc-author-card" data-aos="fade-up">
                    <div class="doc-author-card-inner">
                        <div class="doc-author-photo-wrap">
                            <a href="<?php echo esc_url( $profile_href ); ?>" title="<?php echo esc_attr( $doc_name ); ?>">
                                <?php if ( ! empty( $doc_photo ) ) : ?>
                                    <img src="<?php echo esc_url( $doc_photo ); ?>" alt="<?php echo esc_attr( $doc_name ); ?>" class="doc-author-photo" />
                                <?php else : ?>
                                    <div class="doc-author-photo-placeholder"><i class="fas fa-user-md"></i></div>
                                <?php endif; ?>
                            </a>
                        </div>
                        <div class="doc-author-info">
                            <h4 class="doc-author-name"><a href="<?php echo esc_url( $profile_href ); ?>"><?php echo esc_html( $doc_name ); ?></a></h4>
                            <?php if ( ! empty( $doc_specialty ) ) : ?>
                                <p class="doc-author-specialty"><?php echo esc_html( $doc_specialty ); ?></p>
                            <?php endif; ?>
                            <div class="doc-author-actions">
                                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="doc-appt-btn">
                                    Book Consultation <span class="doc-btn-arrow">&rsaquo;</span>
                                </a>
                                <a href="<?php echo esc_url( $profile_href ); ?>" class="doc-profile-btn">
                                    View Profile <span class="doc-btn-arrow">&rsaquo;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

            </div><!-- /.col-12 col-lg-8 -->

            <!-- Right Column: Sidebar -->
            <div class="col-12 col-lg-4 mt-5 mt-lg-0 pe-0" style="padding-right: 0 !important;" data-aos="fade-up" data-aos-delay="100">
                <aside class="blog-sidebar">
                    <h3 class="sidebar-widget-title">Latest Blogs</h3>
                    <ul class="latest-blogs-list">
                        <?php
                        $current_post_id = get_the_ID();
                        $latest_args = array(
                            'post_type'      => 'blog',
                            'posts_per_page' => 5,
                            'post__not_in'   => array( $current_post_id ),
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                        );
                        $latest_query = new WP_Query( $latest_args );
                        
                        if ( $latest_query->have_posts() ) :
                            while ( $latest_query->have_posts() ) : $latest_query->the_post();
                                if ( strtolower( trim( get_the_title() ) ) === 'hello world!' || strtolower( trim( get_the_title() ) ) === 'hello world' || get_post_field( 'post_name', get_the_ID() ) === 'hello-world' ) {
                                    continue;
                                }
                                $lb_title = get_post_meta( get_the_ID(), '_blog_card_title', true );
                                if ( empty( $lb_title ) ) {
                                    $lb_title = get_the_title();
                                }
                                $lb_date = get_post_meta( get_the_ID(), '_blog_card_date', true );
                                if ( empty( $lb_date ) ) {
                                    $lb_date = get_the_date();
                                }
                            ?>
                                <li class="latest-blogs-item">
                                    <a href="<?php the_permalink(); ?>" class="latest-blogs-link"><?php echo esc_html( $lb_title ); ?></a>
                                    <span class="latest-blogs-date"><?php echo esc_html( $lb_date ); ?></span>
                                </li>
                            <?php 
                            endwhile;
                            wp_reset_postdata();
                        else :
                            echo '<li>No other blogs found.</li>';
                        endif;
                        ?>
                    </ul>
                </aside>
            </div>
        </div>
    </div>
</div>



<!-- More Blogs Section (Carousel Slider) -->
<?php
$more_args = array(
    'post_type'      => 'blog',
    'posts_per_page' => 12,
    'post__not_in'   => array( $current_post_id ),
    'orderby'        => 'date',
    'order'          => 'DESC',
);
$more_query = new WP_Query( $more_args );

if ( $more_query->have_posts() ) :
?>
<section class="more-blogs-section">
    <div class="container more-blogs-container">
        <div class="section-heading-line"></div>
        <h2 class="section-heading" data-aos="fade-up">More Blogs</h2>
        <p class="section-subheading" data-aos="fade-up" data-aos-delay="50">Explore our latest articles and insights</p>
        
        <div class="more-blogs-slider-wrapper" data-aos="fade-up">
            <div class="swiper more-blogs-swiper">
                <div class="swiper-wrapper">
                    <?php
                    while ( $more_query->have_posts() ) : $more_query->the_post();
                        if ( strtolower( trim( get_the_title() ) ) === 'hello world!' || strtolower( trim( get_the_title() ) ) === 'hello world' || get_post_field( 'post_name', get_the_ID() ) === 'hello-world' ) {
                            continue;
                        }
                        
                        // Card meta
                        $m_title = get_post_meta( get_the_ID(), '_blog_card_title', true );
                        if ( empty( $m_title ) ) $m_title = get_the_title();
                        
                        $m_date = get_post_meta( get_the_ID(), '_blog_card_date', true );
                        if ( empty( $m_date ) ) $m_date = get_the_date();
                        
                        $m_author = get_post_meta( get_the_ID(), '_blog_card_author', true );
                        if ( empty( $m_author ) ) $m_author = get_the_author();
                        
                        $m_read = get_post_meta( get_the_ID(), '_blog_card_read_time', true );
                        if ( empty( $m_read ) ) {
                            $m_content = get_post_field( 'post_content', get_the_ID() );
                            $m_wc = str_word_count( strip_tags( $m_content ) );
                            $m_read = ceil( $m_wc / 200 );
                            if ( $m_read < 1 ) $m_read = 1;
                        }
                        
                        $m_image = get_post_meta( get_the_ID(), '_blog_card_image', true );
                        if ( empty( $m_image ) ) {
                            $m_image = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' );
                            $m_ext = get_post_meta( get_the_ID(), '_thumbnail_ext_url', true );
                            if ( ! $m_image && ! empty( $m_ext ) ) $m_image = $m_ext;
                        }
                        if ( empty( $m_image ) ) {
                            $m_image = get_template_directory_uri() . '/images/conditions/dense-breasts.webp';
                        }
                        
                        $m_desc = get_post_meta( get_the_ID(), '_blog_card_description', true );
                        if ( empty( $m_desc ) ) {
                            $m_desc_raw = get_post_meta( get_the_ID(), '_blog_main_description', true );
                            if ( empty( $m_desc_raw ) ) $m_desc_raw = get_the_content();
                            $m_desc = wp_trim_words( $m_desc_raw, 10, '...' );
                        }
                    ?>
                        <div class="swiper-slide">
                            <article class="more-blog-card">
                                <a href="<?php the_permalink(); ?>" class="more-blog-card-image-link">
                                    <img src="<?php echo esc_url( $m_image ); ?>" alt="<?php echo esc_attr( $m_title ); ?>" loading="lazy" />
                                    <span class="more-blog-card-read-badge">
                                        <i class="far fa-clock"></i>
                                        <?php echo esc_html( $m_read ); ?> min read
                                    </span>
                                </a>
                                <div class="more-blog-card-body">
                                    <h3 class="more-blog-card-title">
                                        <a href="<?php the_permalink(); ?>"><?php echo esc_html( $m_title ); ?></a>
                                    </h3>
                                    <div class="more-blog-card-meta">
                                        <span><a href="<?php echo esc_url( home_url( '/about/jajini-susan-varghese/' ) ); ?>" class="more-blog-card-author-link"><i class="far fa-user"></i> By <?php echo esc_html( $m_author ); ?></a></span>
                                        <span><i class="far fa-calendar-alt"></i> <?php echo esc_html( $m_date ); ?></span>
                                    </div>
                                    <div class="more-blog-card-desc">
                                        <?php echo esc_html( $m_desc ); ?>
                                    </div>
                                    <a href="<?php the_permalink(); ?>" class="more-blog-card-readmore">
                                        Read More <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </article>
                        </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            </div>

            <!-- Slider Navigation Arrows -->
            <button type="button" class="more-blogs-arrow more-blogs-prev" aria-label="Previous Slide">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button type="button" class="more-blogs-arrow more-blogs-next" aria-label="Next Slide">
                <i class="fas fa-chevron-right"></i>
            </button>

            <!-- Slider Pagination Dots -->
            <div class="more-blogs-pagination"></div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function initMoreBlogsSwiper() {
        if (typeof Swiper === 'undefined') return;
        var el = document.querySelector('.more-blogs-swiper');
        if (!el || el.swiper) return;

        new Swiper('.more-blogs-swiper', {
            slidesPerView: 1,
            spaceBetween: 16,
            loop: false,
            grabCursor: true,
            navigation: {
                nextEl: '.more-blogs-next',
                prevEl: '.more-blogs-prev',
            },
            pagination: {
                el: '.more-blogs-pagination',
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

    initMoreBlogsSwiper();
    window.addEventListener('load', initMoreBlogsSwiper);
});
</script>
<?php endif; ?>

<?php endwhile; endif; ?>
</main>

<?php
include get_template_directory() . '/footer.php';
