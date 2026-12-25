<?php
/**
 * Template Name: Single Procedure
 */

global $post;

// Determine slug and label dynamically from the current page
$slug  = '';
$label = '';

if ( is_a( $post, 'WP_Post' ) ) {
    $slug  = $post->post_name;
    $label = get_the_title( $post->ID );
}

if ( empty( $slug ) ) {
    $slug = get_query_var( 'procedure' );
}

if ( empty( $slug ) ) {
    $slug = get_query_var( 'name' );
}

if ( empty( $label ) ) {
    $label = single_post_title( '', false );
}

// Fallbacks if not set
if ( empty( $slug ) ) {
    $slug = 'therapeutic-mammoplasty';
}
if ( empty( $label ) ) {
    $label = 'Therapeutic Mammoplasty';
}

$proc          = jajini_get_procedure_by_slug( $slug );
$category_slug = isset( $proc['category'] ) ? $proc['category'] : 'breast-cancer';
$cat_data      = jajini_get_procedure_category_by_slug( $category_slug );
$category_name = isset( $cat_data['name'] ) ? $cat_data['name'] : ucwords( str_replace( '-', ' ', $category_slug ) );

include get_template_directory() . '/header.php';
?>

<style>
/* Exact Live Server Hero Banner & Breadcrumb Position Matching for Procedures */
.pageTitle {
    padding: 16px 0 !important;
    background-color: #ffffff !important;
}

.pageTitle .breadcrumb {
    padding: 0 !important;
    margin: 0 !important;
    background: transparent !important;
    display: flex !important;
    align-items: center !important;
}

.pageTitle .breadcrumb-item {
    font-family: 'Manrope', sans-serif !important;
    font-size: 14px !important;
    color: #444444 !important;
}

.pageTitle .breadcrumb-item a {
    color: #444444 !important;
    text-decoration: none !important;
}

.pageTitle .breadcrumb-item.active {
    color: rgb(176, 96, 128) !important;
    font-weight: 500 !important;
}

.page-title-section {
    padding: 35px 0 !important;
    background-color: #f4f4f4 !important;
    background-image: none !important;
    min-height: auto !important;
    height: auto !important;
    display: block !important;
}

.page-title-section::before {
    display: none !important;
}

.page-title-section .title-block {
    text-align: center !important;
    max-width: 100% !important;
    padding-left: 0 !important;
    margin: 0 auto !important;
}

.page-title-section .title-block h1 {
    font-family: 'Cormorant Garamond', serif !important;
    font-size: 40px !important;
    line-height: 1.2 !important;
    color: #000000 !important;
    font-weight: 700 !important;
    margin: 0 !important;
    text-align: center !important;
}

.procedures-single-page-content {
    padding: 25px 0 80px !important;
}

.procedures-single-page-content .custom-container,
.procedure-hero-section .custom-container,
.pageTitle .custom-container,
.page-title-section .custom-container {
    max-width: 1700px !important;
    width: 100% !important;
    margin-left: auto !important;
    margin-right: auto !important;
    padding-left: 24px !important;
    padding-right: 24px !important;
    box-sizing: border-box !important;
}

@media (min-width: 1400px) {
    .procedures-single-page-content .custom-container,
    .procedure-hero-section .custom-container,
    .pageTitle .custom-container,
    .page-title-section .custom-container {
        max-width: 1800px !important;
        padding-left: 30px !important;
        padding-right: 30px !important;
    }
}

@media (max-width: 1199.98px) {
    .procedures-single-page-content .custom-container,
    .procedure-hero-section .custom-container,
    .pageTitle .custom-container,
    .page-title-section .custom-container {
        max-width: 100% !important;
        padding-left: 20px !important;
        padding-right: 20px !important;
    }
}

/* ALL MAIN SECTION HEADINGS: BLACK COLOR & UNIFORM 30PX FONT SIZE (EXCEPT HERO TITLE H1 & ITEM CARD H4) */
.procedures-single-page-content .content-block > h2,
.procedures-single-page-content .extra-content-block > h2,
.procedures-single-page-content .content-with-image .text-block > h2,
.procedures-single-page-content .icon-block > h3,
.procedures-single-page-content .about-jajini .bio-content > h2,
.procedures-single-page-content .about-jajini .bio-content > h4,
.procedures-single-page-content .faq-block > .title {
    font-family: 'Manrope', sans-serif !important;
    font-size: 34px !important;
    line-height: 1.3 !important;
    color: #000000 !important;
    font-weight: 700 !important;
    margin-top: 30px !important;
    margin-bottom: 20px !important;
    text-transform: none !important;
}

.procedures-single-page-content .content-block *,
.procedures-single-page-content .extra-content-block *,
.treatment-page-content *,
.treatment-page-content .content-block h2 {
    text-transform: none !important;
}

.procedures-single-page-content .content-block > h2:first-child,
.procedures-single-page-content .extra-content-block > h2:first-child {
    margin-top: 0 !important;
}

/* Strict Universal Typography Enforcement & Uniform Line Gap for Procedures */
.procedures-single-page-content,
.procedures-single-page-content *,
.treatment-page-content,
.treatment-page-content *,
.procedures-single-page-content h2,
.procedures-single-page-content h3,
.procedures-single-page-content h4,
.procedures-single-page-content h5,
.procedures-single-page-content h6 {
    font-family: 'Manrope', sans-serif !important;
}

.procedures-single-page-content *:not(h1):not(h2):not(h3):not(h4):not(h5):not(h6):not(.btn-read-reviews):not(.btn-read-reviews *) {
    font-family: 'Manrope', sans-serif !important;
    font-size: 18px !important;
    line-height: 35px !important;
}

.procedures-single-page-content p,
.procedures-single-page-content li,
.procedures-single-page-content ul,
.procedures-single-page-content ol,
.procedures-single-page-content .content-block p,
.procedures-single-page-content .extra-content-block p,
.procedures-single-page-content .content-block li,
.procedures-single-page-content .extra-content-block li,
.procedures-single-page-content .content-block ul li p,
.procedures-single-page-content .extra-content-block ul li p,
.procedures-single-page-content .content-block ul li span,
.procedures-single-page-content .extra-content-block ul li span,
.procedures-single-page-content .faq-block .accordion-body p,
.procedures-single-page-content .faq-block .accordion-body li {
    font-family: 'Manrope', sans-serif !important;
    font-size: 18px !important;
    line-height: 35px !important;
    color: #444444 !important;
    font-weight: 400 !important;
}

.procedures-single-page-content .content-block p,
.procedures-single-page-content .extra-content-block p {
    margin-bottom: 24px !important;
}

.procedures-single-page-content .content-block ul,
.procedures-single-page-content .extra-content-block ul,
.procedures-single-page-content .faq-block .accordion-body ul {
    list-style: none !important;
    padding-left: 0 !important;
    margin-top: 20px !important;
    margin-bottom: 30px !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 16px !important;
}

.procedures-single-page-content .content-block ul li,
.procedures-single-page-content .extra-content-block ul li,
.procedures-single-page-content .faq-block .accordion-body ul li {
    position: relative !important;
    padding-left: 32px !important;
    margin-bottom: 0 !important;
    line-height: 35px !important;
}

.procedures-single-page-content .content-block ul li b,
.procedures-single-page-content .extra-content-block ul li b,
.procedures-single-page-content .content-block ul li strong,
.procedures-single-page-content .extra-content-block ul li strong,
.procedures-single-page-content b,
.procedures-single-page-content strong,
.faq-block b,
.faq-block strong,
.accordion-body b,
.accordion-body strong {
    font-family: 'Manrope', sans-serif !important;
    font-size: 18px !important;
    line-height: 35px !important;
    font-weight: 700 !important;
    color: #111111 !important;
}

.procedures-single-page-content .content-block ul li::before,
.procedures-single-page-content .extra-content-block ul li::before {
    content: "" !important;
    position: absolute !important;
    left: 0 !important;
    top: 8px !important;
    width: 18px !important;
    height: 18px !important;
    background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="%23c0566d" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg>') !important;
    background-repeat: no-repeat !important;
    background-position: center !important;
    background-size: contain !important;
}

/* ULTRA SPECIFIC OVERRULE FOR PERFECT LAYOUT ALIGNMENT */
html body .procedures-single-page-content.treatment-page-content .content-block,
html body .procedures-single-page-content.treatment-page-content .icon-block,
html body .procedures-single-page-content.treatment-page-content .extra-content-block,
html body .procedures-single-page-content.treatment-page-content .faq-block {
    width: 100% !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    padding-left: 0 !important;
    padding-right: 0 !important;
    margin-bottom: 40px !important;
    box-sizing: border-box !important;
}

/* Keep gallery / before-after sections at original width even with wider container */
.procedures-single-page-content .before-after-block,
.procedures-single-page-content .bfr-aftr-detail-block {
    max-width: 1100px !important;
    margin-left: auto !important;
    margin-right: auto !important;
}

html body .procedures-single-page-content.treatment-page-content .content-with-image {
    background-color: #fff4f6 !important;
    border-radius: 12px !important;
    padding: 35px 35px !important;
    margin-top: 30px !important;
    margin-bottom: 40px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 40px !important;
    width: 100% !important;
    box-sizing: border-box !important;
}

html body .procedures-single-page-content.treatment-page-content .content-with-image .image-detail {
    flex: 0 0 42% !important;
    max-width: 42% !important;
    width: 42% !important;
    display: block !important;
}

html body .procedures-single-page-content.treatment-page-content .content-with-image .image-detail img {
    width: 100% !important;
    height: auto !important;
    max-height: 340px !important;
    object-fit: cover !important;
    object-position: center top !important;
    border-radius: 8px !important;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05) !important;
    display: block !important;
}

html body .procedures-single-page-content.treatment-page-content .content-with-image .text-block {
    flex: 1 1 54% !important;
    max-width: 55% !important;
    padding-left: 0 !important;
    padding-right: 0 !important;
}

html body .procedures-single-page-content.treatment-page-content .content-with-image .text-block h2 {
    margin-top: 0 !important;
    margin-bottom: 16px !important;
    font-size: 28px !important;
    line-height: 1.3 !important;
    color: #000000 !important;
    font-weight: 700 !important;
}

html body .procedures-single-page-content.treatment-page-content .content-with-image .text-block p {
    margin-bottom: 0 !important;
    font-size: 16px !important;
    line-height: 28px !important;
    color: #444444 !important;
}

html body .procedures-single-page-content.treatment-page-content .icon-block h3,
html body .procedures-single-page-content.treatment-page-content .content-block h2,
html body .procedures-single-page-content.treatment-page-content .content-block p,
html body .procedures-single-page-content.treatment-page-content .extra-content-block h2,
html body .procedures-single-page-content.treatment-page-content .extra-content-block p {
    margin-left: 0 !important;
    padding-left: 0 !important;
}

html body .procedures-single-page-content.treatment-page-content .icon-block .icon-wrapper,
html body .procedures-single-page-content.treatment-page-content .feature-cards-section .icon-wrapper {
    margin-left: -8px !important;
    margin-right: -8px !important;
}

html body .procedures-single-page-content.treatment-page-content .icon-block .icon-wrapper > [class*="col-"],
html body .procedures-single-page-content.treatment-page-content .feature-cards-section .icon-wrapper > [class*="col-"] {
    padding-left: 8px !important;
    padding-right: 8px !important;
}

.procedures-single-page-content .content-with-image {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 45px !important;
}

.procedures-single-page-content .content-with-image .image-detail {
    flex: 0 0 45% !important;
    max-width: 45% !important;
    width: 45% !important;
}

.procedures-single-page-content .content-with-image .image-detail img {
    width: 100% !important;
    height: auto !important;
    border-radius: 12px !important;
    object-fit: cover !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08) !important;
}

.procedures-single-page-content .content-with-image .text-block {
    flex: 1 1 50% !important;
    max-width: 55% !important;
}

.procedures-single-page-content .block-icon {
    display: block !important;
    margin-bottom: 16px !important;
}

.procedures-single-page-content .block-icon img {
    max-height: 48px !important;
    width: auto !important;
    object-fit: contain !important;
}

@media (max-width: 991px) {
    .procedures-single-page-content .content-with-image {
        flex-direction: column !important;
        gap: 25px !important;
    }
    .procedures-single-page-content .content-with-image .image-detail,
    .procedures-single-page-content .content-with-image .text-block {
        flex: 0 0 100% !important;
        max-width: 100% !important;
        width: 100% !important;
    }
}

/* Doctor Bio Overview Section Styling */
.treatment-page-content .about-jajini {
    display: flex !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    flex-direction: row !important;
    background-color: #fff4f6 !important;
    padding: 45px 45px !important;
    margin: 40px 0 !important;
    border-radius: 8px !important;
}

.treatment-page-content .about-jajini .bio-content {
    flex: 0 0 auto !important;
    width: 60% !important;
    padding-right: 40px !important;
}

.treatment-page-content .about-jajini .bio-content h2,
.treatment-page-content .about-jajini .bio-content h4 {
    font-family: 'Manrope', sans-serif !important;
    font-size: 30px !important;
    line-height: 1.3 !important;
    color: #000000 !important;
    font-weight: 700 !important;
    margin-bottom: 20px !important;
}

.treatment-page-content .about-jajini .bio-content p {
    font-family: 'Manrope', sans-serif !important;
    font-size: 16px !important;
    line-height: 28px !important;
    color: #444444 !important;
    margin-bottom: 16px !important;
}

.treatment-page-content .about-jajini .bio-content a:not(.btn-read-reviews) {
    color: rgb(192, 86, 109) !important;
    text-decoration: underline !important;
    font-weight: 500 !important;
}

.procedures-single-page-content .btn-read-reviews,
.treatment-page-content .btn-read-reviews,
.btn-read-reviews {
    background-color: rgb(176, 96, 128) !important;
    color: #ffffff !important;
    border: none !important;
    border-radius: 4px !important;
    font-family: 'Manrope', sans-serif !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    padding: 10px 22px !important;
    font-size: 13.5px !important;
    line-height: 1.3 !important;
    font-weight: 700 !important;
    letter-spacing: 0.08em !important;
    text-transform: uppercase !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    box-shadow: 0 4px 12px rgba(176, 96, 128, 0.22) !important;
    transition: all 0.3s ease !important;
    margin-top: 15px !important;
}

.procedures-single-page-content .btn-read-reviews span,
.treatment-page-content .btn-read-reviews span,
.btn-read-reviews span {
    font-size: 13.5px !important;
    line-height: 1.3 !important;
    font-weight: 700 !important;
    color: #ffffff !important;
    letter-spacing: 0.08em !important;
    text-transform: uppercase !important;
}

.btn-read-reviews:hover {
    background-color: rgb(155, 75, 108) !important;
    color: #ffffff !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(176, 96, 128, 0.32) !important;
}

.btn-read-reviews .btn-arrow {
    color: #ffffff !important;
    font-size: 16px !important;
    line-height: 1 !important;
    transition: transform 0.3s ease !important;
}

.btn-read-reviews:hover .btn-arrow {
    transform: translateX(4px) !important;
}

.treatment-page-content .about-jajini .bio-image {
    flex: 0 0 auto !important;
    width: 40% !important;
}

.treatment-page-content .about-jajini .bio-image img {
    width: 100% !important;
    height: auto !important;
    max-height: 380px !important;
    object-fit: cover !important;
    border-radius: 8px !important;
    box-shadow: 0 4px 15px rgba(0,0,0,0.06) !important;
}

/* At a Glance & Feature Cards Item Card Heading Typography */
.icon-block .icon-item,
.feature-cards-section .icon-item {
    background-color: #fff4f6 !important;
    padding: 35px 30px !important;
    border-radius: 8px !important;
    height: 100% !important;
    text-align: left !important;
    display: flex !important;
    flex-direction: column !important;
}

.icon-block .icon-item .icon,
.feature-cards-section .icon-item .icon {
    width: 40px !important;
    height: 40px !important;
    margin-bottom: 18px !important;
}

.icon-block .icon-item .icon img,
.feature-cards-section .icon-item .icon img {
    max-width: 100% !important;
    max-height: 100% !important;
    object-fit: contain !important;
}

.icon-block .icon-item .text h4,
.feature-cards-section .icon-item .text h4,
.icon-item .text h4,
.icon-item h4 {
    font-family: 'Manrope', sans-serif !important;
    font-size: 22px !important;
    line-height: 1.3 !important;
    color: #000000 !important;
    font-weight: 700 !important;
    margin-top: 0 !important;
    margin-bottom: 8px !important;
}

.icon-block .icon-item .text p,
.feature-cards-section .icon-item .text p,
.icon-item .text p,
.icon-item p {
    font-family: 'Manrope', sans-serif !important;
    font-size: 15px !important;
    line-height: 24px !important;
    color: #444444 !important;
    margin: 0 !important;
    font-weight: 400 !important;
    text-align: left !important;
}

/* FAQ Accordion Section Styling with #F9FAFB Background Color */
.procedures-single-page-content .faq-block {
    width: 100% !important;
    max-width: 1000px !important;
    margin-left: auto !important;
    margin-right: auto !important;
    margin-top: 50px !important;
    margin-bottom: 50px !important;
    text-align: center !important;
}

.procedures-single-page-content .faq-block .sub-title {
    text-align: center !important;
    display: block !important;
    margin-left: auto !important;
    margin-right: auto !important;
    margin-bottom: 4px !important;
}

.procedures-single-page-content .faq-block .title,
.procedures-single-page-content .faq-block h3.title,
.procedures-single-page-content .faq-block h3 {
    text-align: center !important;
    display: block !important;
    margin-left: auto !important;
    margin-right: auto !important;
    margin-top: 6px !important;
    margin-bottom: 30px !important;
}

.procedures-single-page-content .faq-block .accordion {
    border: none !important;
    background: transparent !important;
    text-align: left !important;
}

.procedures-single-page-content .faq-block .accordion .accordion-item {
    border-radius: 6px !important;
    border: none !important;
    background-color: #F9FAFB !important;
    margin-bottom: 14px !important;
    overflow: hidden !important;
}

.procedures-single-page-content .faq-block .accordion .accordion-button {
    background-color: #F9FAFB !important;
    font-family: 'Manrope', sans-serif !important;
    padding: 22px 60px 22px 28px !important;
    font-size: 18px !important;
    font-weight: 500 !important;
    color: #000000 !important;
    box-shadow: none !important;
    position: relative !important;
    border: none !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
}

.procedures-single-page-content .faq-block .accordion .accordion-button:not(.collapsed) {
    color: #000000 !important;
    background-color: #F9FAFB !important;
    box-shadow: none !important;
}

/* Custom Circular +/- Icon on Right */
.procedures-single-page-content .faq-block .accordion .accordion-button::after {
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
    right: 28px !important;
    top: 50% !important;
    transform: translateY(-50%) rotate(0deg) !important;
    transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1), background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease !important;
    pointer-events: none !important;
}

.procedures-single-page-content .faq-block .accordion .accordion-button:hover::after {
    background-color: rgb(176, 96, 128) !important;
    color: #ffffff !important;
}

.procedures-single-page-content .faq-block .accordion .accordion-button:not(.collapsed)::after,
.procedures-single-page-content .faq-block .accordion .accordion-button[aria-expanded="true"]::after {
    content: "–" !important;
    border-color: rgb(176, 96, 128) !important;
    color: rgb(176, 96, 128) !important;
    transform: translateY(-50%) rotate(180deg) !important;
}

.procedures-single-page-content .faq-block .accordion .accordion-button:not(.collapsed):hover::after,
.procedures-single-page-content .faq-block .accordion .accordion-button[aria-expanded="true"]:hover::after {
    content: "–" !important;
    background-color: rgb(176, 96, 128) !important;
    border-color: rgb(176, 96, 128) !important;
    color: #ffffff !important;
}

.procedures-single-page-content .faq-block .accordion .accordion-body {
    padding: 0 28px 28px 28px !important;
    background-color: #F9FAFB !important;
}

.procedures-single-page-content .faq-block .accordion .accordion-body p {
    font-family: 'Manrope', sans-serif !important;
    font-size: 16px !important;
    line-height: 28px !important;
    color: #333333 !important;
    margin: 0 !important;
}

/* Exact Consultation CTA Banner Styling & Alignment */
.cta-section.cta-sc-inner {
    padding: 0 40px !important;
    margin-top: 60px !important;
    margin-bottom: 90px !important;
}

.cta-section.cta-sc-inner .cta-wrap {
    border-radius: 24px !important;
    overflow: hidden !important;
    padding: 100px 80px !important;
    min-height: 580px !important;
    display: flex !important;
    align-items: center !important;
    position: relative !important;
    z-index: 1 !important;
}

.cta-section.cta-sc-inner .cta-wrap::before {
    content: "" !important;
    position: absolute !important;
    left: 0; right: 0; top: 0; bottom: 0;
    width: 100% !important; height: 100% !important;
    background: linear-gradient(to right, rgba(0, 0, 0, 0.72) 0%, rgba(0, 0, 0, 0.38) 55%, rgba(0, 0, 0, 0.1) 100%) !important;
    z-index: 2 !important;
}

.cta-section.cta-sc-inner .cta-wrap .bg-img {
    position: absolute !important;
    left: 0; top: 0; width: 100%; height: 100%;
    z-index: 1 !important;
}

.cta-section.cta-sc-inner .cta-wrap .bg-img img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    object-position: center top !important;
}

.cta-section.cta-sc-inner .cta-wrap .cta-content {
    position: relative !important;
    z-index: 3 !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 80px !important;
    max-width: 600px !important;
}

.cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block {
    display: flex !important;
    flex-direction: column !important;
    gap: 16px !important;
    max-width: 540px !important;
}

.cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block .section-title .title,
.cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block h2.title {
    font-family: 'Manrope', sans-serif !important;
    font-size: 42px !important;
    line-height: 1.15 !important;
    font-weight: 600 !important;
    color: #ffffff !important;
    margin: 0 !important;
}

/* EXTRAORDINARY CINEMATIC MEDICAL LUXURY HERO DESIGN (LIGHT CANVAS) */
.page-title-section.procedure-cinematic-hero {
    padding: 50px 0 60px 0 !important;
    background: rgb(244, 244, 244) !important;
    border-bottom: 1px solid #e0e0e0 !important;
    min-height: auto !important;
    height: auto !important;
    display: block !important;
    position: relative !important;
    overflow: hidden !important;
}

.ambient-glow-aura {
    position: absolute !important;
    top: -20% !important;
    right: -10% !important;
    width: 600px !important;
    height: 600px !important;
    background: radial-gradient(circle, rgba(176, 96, 128, 0.15) 0%, rgba(176, 96, 128, 0) 70%) !important;
    pointer-events: none !important;
    z-index: 1 !important;
}

.z-index-2 {
    z-index: 2 !important;
}

.cinematic-breadcrumb-nav .breadcrumb {
    padding: 0 !important;
    margin: 0 !important;
    background: transparent !important;
    display: flex !important;
    align-items: center !important;
}

.cinematic-breadcrumb-nav .breadcrumb-item {
    font-family: 'Manrope', sans-serif !important;
    font-size: 13px !important;
    color: #555555 !important;
}

.cinematic-breadcrumb-nav .breadcrumb-item a {
    color: #555555 !important;
    text-decoration: none !important;
    transition: color 0.2s ease !important;
}

.cinematic-breadcrumb-nav .breadcrumb-item a:hover {
    color: #b06080 !important;
}

.cinematic-breadcrumb-nav .breadcrumb-item.active {
    color: rgb(176, 96, 128) !important;
    font-weight: 600 !important;
}

.cinematic-tag-badge {
    display: inline-flex !important;
    align-items: center !important;
    padding: 6px 16px !important;
    background: rgba(176, 96, 128, 0.08) !important;
    color: #b06080 !important;
    border: 1px solid rgba(176, 96, 128, 0.2) !important;
    border-radius: 50px !important;
    font-family: 'Manrope', sans-serif !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    letter-spacing: 1px !important;
    text-transform: uppercase !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03) !important;
}

.cinematic-hero-title {
    font-family: 'Cormorant Garamond', serif !important;
    font-size: 44px !important;
    line-height: 1.18 !important;
    color: #000000 !important;
    font-weight: 700 !important;
    letter-spacing: -0.02em !important;
}

.cinematic-grid-cards {
    display: flex !important;
    gap: 16px !important;
    flex-wrap: wrap !important;
}

.glass-mini-card {
    display: inline-flex !important;
    align-items: center !important;
    gap: 12px !important;
    padding: 10px 20px !important;
    background: #ffffff !important;
    border: 1px solid #e2d2d8 !important;
    border-radius: 14px !important;
    width: auto !important;
    max-width: fit-content !important;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04) !important;
}

.glass-mini-card .card-icon {
    width: 38px !important;
    height: 38px !important;
    background: #FAF0F3 !important;
    color: #b06080 !important;
    border-radius: 10px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 15px !important;
}

.glass-mini-card .card-text {
    display: flex !important;
    flex-direction: column !important;
}

.glass-mini-card .card-text .label {
    font-family: 'Manrope', sans-serif !important;
    font-size: 11px !important;
    color: #666666 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
}

.glass-mini-card .card-text .val {
    font-family: 'Manrope', sans-serif !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    color: #111111 !important;
}

.cinematic-primary-btn {
    display: inline-flex !important;
    align-items: center !important;
    gap: 10px !important;
    padding: 14px 28px !important;
    background: linear-gradient(135deg, #b06080 0%, #c0566d 100%) !important;
    color: #ffffff !important;
    border-radius: 50px !important;
    font-family: 'Manrope', sans-serif !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    text-decoration: none !important;
    box-shadow: 0 8px 25px rgba(176, 96, 128, 0.35) !important;
    transition: all 0.3s ease !important;
}

.cinematic-primary-btn:hover {
    background: linear-gradient(135deg, #c0566d 0%, #d0667d 100%) !important;
    color: #ffffff !important;
    transform: translateY(-3px) !important;
    box-shadow: 0 12px 30px rgba(176, 96, 128, 0.45) !important;
}

.trust-indicator-text {
    font-family: 'Manrope', sans-serif !important;
    font-size: 13px !important;
    color: #444444 !important;
}

.text-gold {
    color: #b06080 !important;
}

/* RIGHT COLUMN EDITORIAL ARCH SHOWCASE */
.cinematic-image-showcase {
    position: relative !important;
}

.cinematic-image-frame {
    position: relative !important;
    border-radius: 24px !important;
    overflow: hidden !important;
    border: 3px solid #ffffff !important;
    box-shadow: 0 20px 45px rgba(0, 0, 0, 0.08), 0 4px 15px rgba(176, 96, 128, 0.08) !important;
    background: #ffffff !important;
}

.cinematic-featured-img {
    width: 100% !important;
    height: 440px !important;
    max-height: 450px !important;
    object-fit: cover !important;
    object-position: center !important;
    display: block !important;
    cursor: pointer !important;
    transition: transform 0.8s cubic-bezier(0.165, 0.84, 0.44, 1) !important;
}

.cinematic-image-frame:hover .cinematic-featured-img {
    transform: scale(1.03) !important;
}

.floating-satisfaction-card {
    position: absolute !important;
    bottom: 24px !important;
    left: 24px !important;
    background: rgba(255, 255, 255, 0.95) !important;
    backdrop-filter: blur(15px) !important;
    border: 1px solid rgba(255, 255, 255, 0.8) !important;
    padding: 12px 20px !important;
    border-radius: 16px !important;
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12) !important;
}

.pulse-status-dot {
    width: 10px !important;
    height: 10px !important;
    background-color: #22c55e !important;
    border-radius: 50% !important;
    box-shadow: 0 0 10px #22c55e !important;
}

.satisfaction-details {
    display: flex !important;
    flex-direction: column !important;
}

.satisfaction-details .score {
    font-family: 'Manrope', sans-serif !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    color: #111111 !important;
}

.satisfaction-details .desc {
    font-family: 'Manrope', sans-serif !important;
    font-size: 11px !important;
    color: #666666 !important;
}

.procedures-single-page-content {
    padding: 50px 0 80px !important;
}

@media (max-width: 991px) {
    .cinematic-hero-title {
        font-size: 34px !important;
    }
    .cinematic-featured-img {
        height: 320px !important;
    }
}

.cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block p {
    font-family: 'Manrope', sans-serif !important;
    font-size: 16.5px !important;
    line-height: 26px !important;
    color: rgba(255, 255, 255, 0.95) !important;
    font-weight: 400 !important;
    margin: 0 0 10px 0 !important;
}

.cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block .cta-btn {
    color: #ffffff !important;
    background-color: transparent !important;
    background: transparent !important;
    border: 1.5px solid #ffffff !important;
    border-radius: 0px !important;
    font-family: 'Manrope', sans-serif !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    min-height: 48px !important;
    padding: 12px 28px !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    letter-spacing: 2px !important;
    text-transform: uppercase !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 10px !important;
    width: fit-content !important;
    box-shadow: none !important;
    transition: all 0.3s ease !important;
}

.cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block .cta-btn span {
    color: #ffffff !important;
    font-family: 'Manrope', sans-serif !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    letter-spacing: 2px !important;
    text-transform: uppercase !important;
    transition: color 0.3s ease !important;
}

.cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block .cta-btn .btn-arrow {
    color: #ffffff !important;
    fill: #ffffff !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    line-height: 1 !important;
    font-size: 11px !important;
    margin-left: 4px !important;
    transition: transform 0.3s ease, color 0.3s ease, fill 0.3s ease !important;
}

.cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block .cta-btn:hover {
    background-color: #ffffff !important;
    background: #ffffff !important;
    border-color: #ffffff !important;
    color: #b06080 !important;
    box-shadow: 0 4px 15px rgba(255, 255, 255, 0.25) !important;
}

.cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block .cta-btn:hover span,
.cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block .cta-btn:hover .btn-arrow {
    color: #b06080 !important;
    fill: #b06080 !important;
}

.cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block .cta-btn:hover .btn-arrow {
    transform: translateX(4px) !important;
}

.cta-section.cta-sc-inner .cta-wrap .cta-content .meta-connect h3 {
    font-family: 'Manrope', sans-serif !important;
    font-size: 16px !important;
    line-height: 1.45 !important;
    color: rgba(255, 255, 255, 0.95) !important;
    font-weight: 400 !important;
    margin: 0 !important;
}

/* ══════════════════════════════════════════════════════════════════════════
   GALLERY & BEFORE-AFTER RESPONSIVE ARCHITECTURE (TABLETS & SMALL LAPTOPS)
   ══════════════════════════════════════════════════════════════════════════ */
.treatment-page-content .before-after-block,
.treatment-page-content .bfr-aftr-detail-block {
    max-width: 1140px !important;
    margin: 35px auto !important;
    border-radius: 8px !important;
    box-sizing: border-box !important;
}

/* TOP SECTION: Light soft-pink background container holding 3 comparison cards */
.treatment-page-content .before-after-block {
    padding: 20px 14px !important;
    background: #FAF0F2 !important;
    border-radius: 8px !important;
    display: flex !important;
    flex-wrap: wrap !important;
}

.treatment-page-content .before-after-block .before-after-item,
.treatment-page-content .before-after-block .single-showcase-item {
    flex: 0 0 33.3333% !important;
    max-width: 33.3333% !important;
    width: 33.3333% !important;
    padding: 0 7px !important;
    margin-bottom: 14px !important;
    box-sizing: border-box !important;
}

.treatment-page-content .before-after-block .before-after-item .twentytwenty-container,
.treatment-page-content .before-after-block .single-showcase-item .single-showcase-card {
    background: #ffffff !important;
    padding: 0 !important;
    border-radius: 6px !important;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05) !important;
    height: 280px !important;
    max-height: 280px !important;
    width: 100% !important;
    overflow: hidden !important;
    box-sizing: border-box !important;
    position: relative !important;
}

.treatment-page-content .before-after-block .before-after-item .twentytwenty-container img,
.treatment-page-content .before-after-block .single-showcase-item .single-showcase-card img {
    height: 280px !important;
    max-height: 280px !important;
    width: 100% !important;
    object-fit: cover !important;
    display: block !important;
    border-radius: 6px !important;
    transition: transform 0.35s ease !important;
}

.treatment-page-content .before-after-block .single-showcase-item .single-showcase-card a {
    display: block !important;
    width: 100% !important;
    height: 100% !important;
    position: relative !important;
    text-decoration: none !important;
}

.treatment-page-content .before-after-block .single-showcase-item .single-showcase-card:hover img {
    transform: scale(1.03) !important;
}

.treatment-page-content .before-after-block .single-showcase-item .single-showcase-card .single-showcase-caption {
    position: absolute !important;
    bottom: 0 !important;
    left: 0 !important;
    right: 0 !important;
    background: rgba(0, 0, 0, 0.65) !important;
    color: #ffffff !important;
    padding: 8px 12px !important;
    font-size: 13px !important;
    font-weight: 500 !important;
    text-align: center !important;
    font-family: 'Manrope', sans-serif !important;
    letter-spacing: 0.2px !important;
}

/* BOTTOM SECTION: Frame with Solid Rose/Pink Border */
.treatment-page-content .bfr-aftr-detail-block {
    background: #ffffff !important;
    border: 18px solid #c0566d !important;
    padding: 20px 14px !important;
    border-radius: 8px !important;
}

.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-single-block {
    display: block !important;
    padding-left: 0 !important;
    padding-right: 7px !important;
}

.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-single-block .twentytwenty-wrapper {
    width: 100% !important;
    height: 280px !important;
    max-height: 280px !important;
    position: relative !important;
    display: block !important;
}

.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-single-block .twentytwenty-container {
    height: 280px !important;
    max-height: 280px !important;
    width: 100% !important;
    background: #ffffff !important;
    border-radius: 4px !important;
    overflow: hidden !important;
    box-sizing: border-box !important;
}

.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-single-block .twentytwenty-container img {
    height: 280px !important;
    max-height: 280px !important;
    width: 100% !important;
    object-fit: cover !important;
    border-radius: 4px !important;
}

/* Always-Visible Before & After Comparison Labels & Case Titles */
.treatment-page-content .twentytwenty-before-label,
.treatment-page-content .twentytwenty-after-label {
    opacity: 1 !important;
    pointer-events: none !important;
}
.treatment-page-content .twentytwenty-before-label:before,
.treatment-page-content .twentytwenty-after-label:before {
    background: rgba(176, 96, 128, 0.9) !important;
    color: #ffffff !important;
    font-family: 'Manrope', sans-serif !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    letter-spacing: 0.08em !important;
    text-transform: uppercase !important;
    padding: 3px 12px !important;
    line-height: 22px !important;
    border-radius: 4px !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18) !important;
    top: 14px !important;
    margin-top: 0 !important;
}
.treatment-page-content .twentytwenty-before-label:before {
    left: 14px !important;
}
.treatment-page-content .twentytwenty-after-label:before {
    right: 14px !important;
}

/* Right Side Main Swiper Gallery */
.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block {
    padding-left: 7px !important;
    padding-right: 0 !important;
}

.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider {
    height: 280px !important;
    max-height: 280px !important;
    border-radius: 4px !important;
    overflow: hidden !important;
    background: #ffffff !important;
    position: relative !important;
}

.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide {
    position: relative !important;
    height: 280px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    border-radius: 4px !important;
    background: #ffffff !important;
    overflow: hidden !important;
}

.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide img {
    height: 280px !important;
    max-height: 280px !important;
    width: 100% !important;
    object-fit: cover !important;
    border-radius: 4px !important;
}

/* Specific styling for Normal / Single Gallery Images (non-pair) */
.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide > a,
.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide > a.popup-image,
.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide.slide-normal-image > a {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    height: 100% !important;
    background: #ffffff !important;
    text-decoration: none !important;
}

.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide > a img,
.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide > a.popup-image img,
.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide.slide-normal-image img,
.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .gallery-normal-img {
    width: 100% !important;
    height: 100% !important;
    max-height: 280px !important;
    max-width: 100% !important;
    object-fit: contain !important;
    object-position: center !important;
    border-radius: 4px !important;
    background-color: #ffffff !important;
}

.treatment-page-content .bfr-aftr-detail-block .main-slider .ba-pair-wrapper {
    display: flex !important;
    width: 100% !important;
    height: 280px !important;
    position: relative !important;
    gap: 4px !important;
    background: #ffffff !important;
}

.treatment-page-content .bfr-aftr-detail-block .main-slider .ba-pair-img {
    flex: 1 !important;
    height: 280px !important;
    position: relative !important;
    overflow: hidden !important;
}

.treatment-page-content .bfr-aftr-detail-block .main-slider .ba-pair-img img {
    width: 100% !important;
    height: 280px !important;
    object-fit: cover !important;
    border-radius: 4px !important;
}

.treatment-page-content .bfr-aftr-detail-block .main-slider .ba-badge {
    position: absolute !important;
    top: 14px !important;
    margin-top: 0 !important;
    z-index: 10 !important;
    background: rgba(176, 96, 128, 0.9) !important;
    color: #ffffff !important;
    font-family: 'Manrope', sans-serif !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    padding: 3px 12px !important;
    line-height: 22px !important;
    border-radius: 4px !important;
    letter-spacing: 0.08em !important;
    text-transform: uppercase !important;
    pointer-events: none !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18) !important;
}

.treatment-page-content .bfr-aftr-detail-block .main-slider .ba-badge-before { left: 14px !important; }
.treatment-page-content .bfr-aftr-detail-block .main-slider .ba-badge-after { right: 14px !important; }

.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .thumb-slider {
    margin-top: 12px !important;
}

.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .thumb-slider .swiper-slide {
    border-radius: 3px !important;
    overflow: hidden !important;
}

.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .thumb-slider .swiper-slide img {
    height: 60px !important;
    width: 100% !important;
    object-fit: cover !important;
    border-radius: 3px !important;
}

.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .thumb-slider .thumb-pair-wrapper {
    display: flex !important;
    width: 100% !important;
    height: 60px !important;
    gap: 2px !important;
}

.treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .thumb-slider .thumb-pair-wrapper img {
    width: 50% !important;
    height: 60px !important;
    object-fit: cover !important;
    border-radius: 3px !important;
}

/* Main Gallery Swiper Navigation Arrows */
.treatment-page-content .bfr-aftr-detail-block .swiper-button-next,
.treatment-page-content .bfr-aftr-detail-block .swiper-button-prev {
    width: 40px !important;
    height: 40px !important;
    border-radius: 50% !important;
    background-color: #000000 !important;
    opacity: 0.85 !important;
}

.treatment-page-content .bfr-aftr-detail-block .swiper-button-next:after,
.treatment-page-content .bfr-aftr-detail-block .swiper-button-prev:after {
    color: #ffffff !important;
    font-size: 14px !important;
    font-weight: bold !important;
}

/* Guard against empty dummy before-after containers */
.treatment-page-content .before-after-block .before-after-item:empty,
.treatment-page-content .before-after-block .before-after-item:not(:has(img)),
.treatment-page-content .twentytwenty-container:empty,
.treatment-page-content .twentytwenty-container:not(:has(img)),
.treatment-page-content .before-after-block:empty,
.treatment-page-content .before-after-block:not(:has(img)),
.treatment-page-content .bfr-aftr-detail-block:empty,
.treatment-page-content .bfr-aftr-detail-block:not(:has(img)) {
    display: none !important;
}

/* ══════════════════════════════════════════════════════════════════════════
   RESPONSIVE MEDIA QUERIES: SMALL DISPLAY LAPTOPS (992px – 1199.98px)
   ══════════════════════════════════════════════════════════════════════════ */
@media (min-width: 992px) and (max-width: 1199.98px) {
    .treatment-page-content .before-after-block,
    .treatment-page-content .bfr-aftr-detail-block {
        max-width: 100% !important;
        margin: 28px auto !important;
        padding: 16px 10px !important;
    }

    .treatment-page-content .bfr-aftr-detail-block {
        border-width: 14px !important;
    }

    .treatment-page-content .before-after-block .before-after-item .twentytwenty-container,
    .treatment-page-content .before-after-block .before-after-item .twentytwenty-container img,
    .treatment-page-content .before-after-block .single-showcase-item .single-showcase-card,
    .treatment-page-content .before-after-block .single-showcase-item .single-showcase-card img,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-single-block .twentytwenty-wrapper,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-single-block .twentytwenty-container,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-single-block .twentytwenty-container img,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide img,
    .treatment-page-content .bfr-aftr-detail-block .main-slider .ba-pair-wrapper,
    .treatment-page-content .bfr-aftr-detail-block .main-slider .ba-pair-img,
    .treatment-page-content .bfr-aftr-detail-block .main-slider .ba-pair-img img {
        height: 240px !important;
        max-height: 240px !important;
    }

    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide > a img,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide > a.popup-image img,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide.slide-normal-image img,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .gallery-normal-img {
        height: 100% !important;
        max-height: 240px !important;
        object-fit: contain !important;
        object-position: center !important;
    }

    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .thumb-slider .swiper-slide img,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .thumb-slider .thumb-pair-wrapper,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .thumb-slider .thumb-pair-wrapper img {
        height: 52px !important;
    }

    /* Content with Image Block on Small Laptop / Tab */
    html body .procedures-single-page-content.treatment-page-content .content-with-image,
    .procedures-single-page-content .content-with-image {
        padding: 26px 28px !important;
        gap: 28px !important;
        margin-top: 24px !important;
        margin-bottom: 32px !important;
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
    }

    html body .procedures-single-page-content.treatment-page-content .content-with-image .image-detail,
    .procedures-single-page-content .content-with-image .image-detail {
        flex: 0 0 35% !important;
        max-width: 35% !important;
        width: 35% !important;
    }

    html body .procedures-single-page-content.treatment-page-content .content-with-image .image-detail img,
    .procedures-single-page-content .content-with-image .image-detail img {
        width: 100% !important;
        height: auto !important;
        max-height: 280px !important;
        object-fit: cover !important;
        object-position: center top !important;
        border-radius: 8px !important;
    }

    html body .procedures-single-page-content.treatment-page-content .content-with-image .text-block,
    .procedures-single-page-content .content-with-image .text-block {
        flex: 1 1 60% !important;
        max-width: 62% !important;
    }

    html body .procedures-single-page-content.treatment-page-content .content-with-image .text-block h2,
    .procedures-single-page-content .content-with-image .text-block h2 {
        font-size: 24px !important;
        line-height: 1.3 !important;
        margin-bottom: 14px !important;
    }

    html body .procedures-single-page-content.treatment-page-content .content-with-image .text-block p,
    .procedures-single-page-content .content-with-image .text-block p {
        font-size: 15px !important;
        line-height: 26px !important;
    }

    .about-jajini {
        padding: 32px 30px !important;
    }

    .cta-section.cta-sc-inner .cta-wrap {
        padding: 65px 50px !important;
        min-height: 440px !important;
    }
}

/* ══════════════════════════════════════════════════════════════════════════
   RESPONSIVE MEDIA QUERIES: TABLETS / TAB VIEW (576px – 991.98px)
   ══════════════════════════════════════════════════════════════════════════ */
@media (min-width: 576px) and (max-width: 991.98px) {
    .treatment-page-content .before-after-block,
    .treatment-page-content .bfr-aftr-detail-block {
        max-width: 100% !important;
        margin: 22px auto !important;
        padding: 14px 8px !important;
    }

    /* Maintain clean 3 columns on tablet view so images never blow up */
    .treatment-page-content .before-after-block .before-after-item,
    .treatment-page-content .before-after-block .single-showcase-item {
        flex: 0 0 33.3333% !important;
        max-width: 33.3333% !important;
        width: 33.3333% !important;
        padding: 0 5px !important;
        margin-bottom: 10px !important;
    }

    .treatment-page-content .before-after-block .before-after-item .twentytwenty-container,
    .treatment-page-content .before-after-block .before-after-item .twentytwenty-container img,
    .treatment-page-content .before-after-block .single-showcase-item .single-showcase-card,
    .treatment-page-content .before-after-block .single-showcase-item .single-showcase-card img {
        height: 200px !important;
        max-height: 200px !important;
    }

    .treatment-page-content .bfr-aftr-detail-block {
        border-width: 10px !important;
    }

    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-single-block {
        flex: 0 0 42% !important;
        max-width: 42% !important;
        width: 42% !important;
        padding-right: 5px !important;
    }

    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block {
        flex: 0 0 58% !important;
        max-width: 58% !important;
        width: 58% !important;
        padding-left: 5px !important;
    }

    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-single-block .twentytwenty-wrapper,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-single-block .twentytwenty-container,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-single-block .twentytwenty-container img,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide img,
    .treatment-page-content .bfr-aftr-detail-block .main-slider .ba-pair-wrapper,
    .treatment-page-content .bfr-aftr-detail-block .main-slider .ba-pair-img,
    .treatment-page-content .bfr-aftr-detail-block .main-slider .ba-pair-img img {
        height: 200px !important;
        max-height: 200px !important;
    }

    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide > a img,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide > a.popup-image img,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide.slide-normal-image img,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .gallery-normal-img {
        height: 100% !important;
        max-height: 200px !important;
        object-fit: contain !important;
        object-position: center !important;
    }

    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .thumb-slider .swiper-slide img,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .thumb-slider .thumb-pair-wrapper,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .thumb-slider .thumb-pair-wrapper img {
        height: 48px !important;
    }

    /* Headings & Typography */
    .procedures-single-page-content .content-block > h2,
    .procedures-single-page-content .extra-content-block > h2,
    .procedures-single-page-content .content-with-image .text-block > h2,
    .procedures-single-page-content .icon-block > h3,
    .procedures-single-page-content .faq-block > .title {
        font-size: 25px !important;
        margin-top: 24px !important;
        margin-bottom: 14px !important;
    }

    .procedures-single-page-content *:not(h1):not(h2):not(h3):not(h4):not(h5):not(h6) {
        font-size: 15.5px !important;
        line-height: 28px !important;
    }

    .procedures-single-page-content p,
    .procedures-single-page-content li {
        font-size: 15.5px !important;
        line-height: 28px !important;
    }

    .procedures-single-page-content .content-block ul,
    .procedures-single-page-content .extra-content-block ul {
        gap: 10px !important;
    }

    .procedures-single-page-content .content-block ul li,
    .procedures-single-page-content .extra-content-block ul li {
        line-height: 28px !important;
    }

    /* Content with Image Block on Tablet */
    html body .procedures-single-page-content.treatment-page-content .content-with-image,
    .procedures-single-page-content .content-with-image {
        padding: 24px 22px !important;
        gap: 22px !important;
        margin: 24px 0 !important;
    }

    html body .procedures-single-page-content.treatment-page-content .content-with-image .image-detail,
    .procedures-single-page-content .content-with-image .image-detail {
        flex: 0 0 40% !important;
        max-width: 40% !important;
    }

    html body .procedures-single-page-content.treatment-page-content .content-with-image .image-detail img,
    .procedures-single-page-content .content-with-image .image-detail img {
        max-height: 250px !important;
    }

    html body .procedures-single-page-content.treatment-page-content .content-with-image .text-block,
    .procedures-single-page-content .content-with-image .text-block {
        flex: 1 1 56% !important;
        max-width: 58% !important;
    }

    /* Doctor Bio Overview */
    .treatment-page-content .about-jajini {
        padding: 30px 24px !important;
        margin: 26px 0 !important;
        gap: 20px !important;
    }

    .treatment-page-content .about-jajini .bio-content {
        width: 56% !important;
        padding-right: 15px !important;
    }

    .treatment-page-content .about-jajini .bio-content h2,
    .treatment-page-content .about-jajini .bio-content h4 {
        font-size: 22px !important;
        margin-bottom: 12px !important;
    }

    .treatment-page-content .about-jajini .bio-content p {
        font-size: 14.5px !important;
        line-height: 25px !important;
    }

    .treatment-page-content .about-jajini .bio-image {
        width: 40% !important;
    }

    .treatment-page-content .about-jajini .bio-image img {
        max-height: 260px !important;
    }

    /* At A Glance & Feature Cards */
    .icon-block .icon-item,
    .feature-cards-section .icon-item {
        padding: 22px 18px !important;
    }

    .icon-block .icon-item .text h4,
    .feature-cards-section .icon-item .text h4 {
        font-size: 17px !important;
    }

    .icon-block .icon-item .text p,
    .feature-cards-section .icon-item .text p {
        font-size: 13.5px !important;
        line-height: 20px !important;
    }

    /* FAQ Section */
    .procedures-single-page-content .faq-block {
        margin: 32px 0 !important;
    }

    .procedures-single-page-content .faq-block .accordion .accordion-button {
        padding: 16px 48px 16px 18px !important;
        font-size: 16px !important;
    }

    .procedures-single-page-content .faq-block .accordion .accordion-body {
        padding: 0 18px 18px 18px !important;
    }

    .procedures-single-page-content .faq-block .accordion .accordion-body p {
        font-size: 14.5px !important;
        line-height: 25px !important;
    }

    /* Consultation CTA */
    .cta-section.cta-sc-inner {
        padding: 0 18px !important;
        margin-top: 36px !important;
        margin-bottom: 50px !important;
    }

    .cta-section.cta-sc-inner .cta-wrap {
        padding: 50px 35px !important;
        min-height: 400px !important;
        border-radius: 18px !important;
    }

    .cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block .section-title .title,
    .cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block h2.title {
        font-size: 32px !important;
    }
}

/* ══════════════════════════════════════════════════════════════════════════
   RESPONSIVE MEDIA QUERIES: MOBILE ONLY (< 576px)
   ══════════════════════════════════════════════════════════════════════════ */
@media (max-width: 575.98px) {
    .treatment-page-content .before-after-block,
    .treatment-page-content .bfr-aftr-detail-block {
        max-width: 100% !important;
        margin: 20px auto !important;
        padding: 12px 8px !important;
    }

    .treatment-page-content .bfr-aftr-detail-block {
        border-width: 10px !important;
    }

    .treatment-page-content .before-after-block .before-after-item,
    .treatment-page-content .before-after-block .single-showcase-item {
        flex: 0 0 100% !important;
        max-width: 100% !important;
        width: 100% !important;
        margin-bottom: 12px !important;
        padding: 0 4px !important;
    }

    .treatment-page-content .before-after-block .before-after-item .twentytwenty-container,
    .treatment-page-content .before-after-block .before-after-item .twentytwenty-container img,
    .treatment-page-content .before-after-block .single-showcase-item .single-showcase-card,
    .treatment-page-content .before-after-block .single-showcase-item .single-showcase-card img,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-single-block .twentytwenty-wrapper,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-single-block .twentytwenty-container,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-single-block .twentytwenty-container img,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide,
    .treatment-page-content .bfr-aftr-detail-block .main-slider .ba-pair-wrapper,
    .treatment-page-content .bfr-aftr-detail-block .main-slider .ba-pair-img,
    .treatment-page-content .bfr-aftr-detail-block .main-slider .ba-pair-img img {
        height: 240px !important;
        max-height: 240px !important;
    }

    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide > a,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide > a.popup-image,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide.slide-normal-image > a {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 100% !important;
        height: 100% !important;
        background: #ffffff !important;
    }

    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide > a img,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide > a.popup-image img,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .swiper-slide.slide-normal-image img,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block .main-slider .gallery-normal-img {
        width: 100% !important;
        height: 100% !important;
        max-height: 240px !important;
        max-width: 100% !important;
        object-fit: contain !important;
        object-position: center !important;
        background: #ffffff !important;
    }

    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-single-block,
    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-slider-block {
        flex: 0 0 100% !important;
        max-width: 100% !important;
        width: 100% !important;
        padding: 0 !important;
    }

    .treatment-page-content .bfr-aftr-detail-block .bfr-aftr-single-block {
        margin-bottom: 12px !important;
    }

    /* ─── Doctor Bio Overview: stack vertically on mobile ─── */
    .treatment-page-content .about-jajini {
        flex-direction: column !important;
        padding: 28px 20px !important;
        gap: 24px !important;
        margin: 24px 0 !important;
    }

    .treatment-page-content .about-jajini .bio-content {
        width: 100% !important;
        padding-right: 0 !important;
        order: 1 !important;
    }

    .treatment-page-content .about-jajini .bio-content h2,
    .treatment-page-content .about-jajini .bio-content h4 {
        font-size: 22px !important;
        margin-bottom: 14px !important;
    }

    .treatment-page-content .about-jajini .bio-content p {
        font-size: 15px !important;
        line-height: 26px !important;
    }

    .treatment-page-content .about-jajini .bio-image {
        width: 100% !important;
        order: 2 !important;
    }

    .treatment-page-content .about-jajini .bio-image img {
        max-height: 300px !important;
        object-fit: cover !important;
        object-position: top center !important;
    }

    /* ─── Book a Consultation CTA: mobile-friendly layout ─── */
    .cta-section.cta-sc-inner {
        padding: 0 16px !important;
        margin-top: 36px !important;
        margin-bottom: 50px !important;
    }

    .cta-section.cta-sc-inner .cta-wrap {
        padding: 48px 28px !important;
        min-height: auto !important;
        border-radius: 16px !important;
    }

    .cta-section.cta-sc-inner .cta-wrap .cta-content {
        gap: 32px !important;
        max-width: 100% !important;
    }

    .cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block {
        gap: 14px !important;
        max-width: 100% !important;
    }

    .cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block .section-title .title,
    .cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block h2.title {
        font-size: 28px !important;
        line-height: 1.25 !important;
    }

    .cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block p {
        font-size: 15px !important;
        line-height: 24px !important;
    }

    .cta-section.cta-sc-inner .cta-wrap .cta-content .meta-connect h3 {
        font-size: 14px !important;
        line-height: 22px !important;
    }

    .cta-section.cta-sc-inner .cta-wrap .cta-content br {
        display: none !important;
    }

    /* ─── Mobile Typography & FAQ Spacing Fixes ─── */
    .procedures-single-page-content p,
    .procedures-single-page-content li,
    .procedures-single-page-content .content-block p,
    .procedures-single-page-content .extra-content-block p,
    .procedures-single-page-content .content-with-image .text-block p,
    .procedures-single-page-content .icon-item p,
    .procedures-single-page-content .accordion-body p {
        font-size: 15px !important;
        line-height: 25px !important;
        text-align: left !important;
        word-spacing: normal !important;
        letter-spacing: normal !important;
        word-break: normal !important;
        hyphens: manual !important;
    }

    html body .procedures-single-page-content.treatment-page-content .content-with-image,
    .procedures-single-page-content .content-with-image {
        flex-direction: column !important;
        padding: 24px 20px !important;
        gap: 16px !important;
        margin-top: 24px !important;
        margin-bottom: 32px !important;
        border-radius: 12px !important;
    }

    html body .procedures-single-page-content.treatment-page-content .content-with-image .image-detail,
    .procedures-single-page-content .content-with-image .image-detail {
        flex: 0 0 100% !important;
        max-width: 100% !important;
        width: 100% !important;
        display: block !important;
        margin: 0 !important;
    }

    html body .procedures-single-page-content.treatment-page-content .content-with-image .image-detail img,
    .procedures-single-page-content .content-with-image .image-detail img {
        width: 100% !important;
        max-width: 100% !important;
        height: 220px !important;
        max-height: 220px !important;
        object-fit: cover !important;
        object-position: center top !important;
        border-radius: 8px !important;
        display: block !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06) !important;
    }

    html body .procedures-single-page-content.treatment-page-content .content-with-image .text-block,
    .procedures-single-page-content .content-with-image .text-block {
        flex: 0 0 100% !important;
        max-width: 100% !important;
        width: 100% !important;
        padding: 0 !important;
    }

    html body .procedures-single-page-content.treatment-page-content .content-with-image .text-block h2,
    .procedures-single-page-content .content-with-image .text-block h2 {
        font-size: 22px !important;
        line-height: 1.3 !important;
        font-weight: 700 !important;
        color: #000000 !important;
        text-align: left !important;
        margin-top: 4px !important;
        margin-bottom: 12px !important;
        word-break: normal !important;
    }

    html body .procedures-single-page-content.treatment-page-content .content-with-image .text-block p,
    .procedures-single-page-content .content-with-image .text-block p {
        font-size: 15px !important;
        line-height: 25px !important;
        color: #444444 !important;
        text-align: left !important;
        word-spacing: normal !important;
        letter-spacing: normal !important;
        word-break: normal !important;
        margin-bottom: 0 !important;
    }

    .procedures-single-page-content .faq-block {
        margin-top: 36px !important;
        margin-bottom: 36px !important;
    }

    .procedures-single-page-content .faq-block .sub-title {
        font-size: 13px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        color: #888888 !important;
        display: block !important;
        text-align: center !important;
        margin-bottom: 6px !important;
    }

    .procedures-single-page-content .faq-block > .title,
    .procedures-single-page-content .faq-block h3.title,
    .procedures-single-page-content .faq-block h3 {
        font-size: 22px !important;
        line-height: 1.3 !important;
        font-weight: 700 !important;
        color: #000000 !important;
        letter-spacing: normal !important;
        text-align: center !important;
        margin-top: 0 !important;
    }

    .procedures-single-page-content .faq-block .accordion .accordion-item {
        margin-bottom: 16px !important;
        border-radius: 8px !important;
        background-color: #F9FAFB !important;
    }

    .procedures-single-page-content .faq-block .accordion .accordion-button {
        padding: 16px 52px 16px 18px !important;
        font-size: 15px !important;
        line-height: 1.4 !important;
        font-weight: 600 !important;
        color: #000000 !important;
        text-align: left !important;
    }

    .procedures-single-page-content .faq-block .accordion .accordion-button::after {
        right: 16px !important;
        width: 26px !important;
        height: 26px !important;
        font-size: 16px !important;
    }

    .procedures-single-page-content .faq-block .accordion .accordion-body {
        padding: 0 18px 20px 18px !important;
    }

    .procedures-single-page-content .faq-block .accordion .accordion-body p {
        font-size: 14px !important;
        line-height: 24px !important;
        text-align: left !important;
    }
}
</style>

<main>
    <!-- ══════════════════════════════════════════════════════════════
         EXQUISITE PROCEDURE HERO SECTION (MATCHING SCREENSHOT)
         ══════════════════════════════════════════════════════════════ -->
    <style>
    @keyframes procedureHeroFadeUp {
        0% {
            opacity: 0;
            transform: translateY(28px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .procedure-hero-section {
        background-color: #fbf8f5 !important;
        padding: 120px 0 50px 0 !important;
        margin-top: 0 !important;
        margin-bottom: 20px !important;
        position: relative;
        overflow: hidden;
        border-bottom: 1px solid #f0ebe4;
        animation: procedureHeroFadeUp 0.85s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .procedure-hero-section .custom-container {
        max-width: 1700px !important;
        width: 100% !important;
        margin-left: auto !important;
        margin-right: auto !important;
        padding-left: 24px !important;
        padding-right: 24px !important;
        box-sizing: border-box !important;
    }

    @media (min-width: 1400px) {
        .procedure-hero-section .custom-container {
            max-width: 1800px !important;
            padding-left: 30px !important;
            padding-right: 30px !important;
        }
    }

    @media (max-width: 1199.98px) {
        .procedure-hero-section .custom-container {
            max-width: 100% !important;
            padding-left: 20px !important;
            padding-right: 20px !important;
        }
    }

    .procedure-hero-eyebrow {
        color: rgb(176, 96, 128);
        font-family: 'Manrope', sans-serif !important;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        margin-top: 0 !important;
        margin-bottom: 14px !important;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        animation: procedureHeroFadeUp 0.75s cubic-bezier(0.16, 1, 0.3, 1) 0.1s both;
    }

    .procedure-hero-eyebrow .bullet-dot {
        font-size: 18px;
        line-height: 1;
        color: rgb(176, 96, 128);
    }

    .procedure-hero-title {
        font-family: 'Cormorant Garamond', serif !important;
        font-size: clamp(30px, 3.5vw, 44px) !important;
        font-weight: 600 !important;
        color: #1e1e1e !important;
        line-height: 1.18 !important;
        margin: 0 0 20px 0 !important;
        letter-spacing: -0.01em;
        text-transform: none !important;
        animation: procedureHeroFadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.18s both;
    }

    .procedure-hero-desc,
    .procedure-hero-desc p,
    .procedure-hero-desc * {
        font-family: 'Manrope', sans-serif !important;
        font-size: 18px !important;
        line-height: 1.65 !important;
        color: #4b5563 !important;
        margin: 0 0 16px 0 !important;
        max-width: 520px;
        animation: procedureHeroFadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.26s both;
    }

    .btn-procedure-hero-cta {
        background: rgb(176, 96, 128) !important;
        color: #ffffff !important;
        padding: 13px 28px !important;
        font-family: 'Manrope', sans-serif !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.1em !important;
        border-radius: 3px !important;
        border: none !important;
        display: inline-block !important;
        text-decoration: none !important;
        margin-top: 8px !important;
        margin-bottom: 30px !important;
        transition: all 0.3s ease !important;
        box-shadow: 0 4px 15px rgba(176, 96, 128, 0.25) !important;
        animation: procedureHeroFadeUp 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.34s both;
    }

    .btn-procedure-hero-cta:hover {
        background: rgb(155, 75, 108) !important;
        color: #ffffff !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(176, 96, 128, 0.35) !important;
    }

    .procedure-hero-stats {
        display: flex;
        align-items: flex-start;
        gap: 32px;
        margin-top: 5px;
        animation: procedureHeroFadeUp 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.4s both;
    }

    .procedure-hero-stats .stat-item {
        display: flex;
        flex-direction: column;
    }

    .procedure-hero-stats .stat-value {
        font-family: 'Manrope', sans-serif !important;
        font-size: 21px;
        font-weight: 700;
        color: rgb(176, 96, 128);
        line-height: 1.2;
        margin-bottom: 2px;
    }

    .procedure-hero-stats .stat-label {
        font-family: 'Manrope', sans-serif !important;
        font-size: 12px;
        color: #64748b;
        line-height: 1.3;
    }

    .procedure-hero-image-card {
        background: #b58d88;
        border-radius: 12px;
        overflow: hidden;
        width: 100%;
        aspect-ratio: 1 / 0.95;
        min-height: 320px;
        max-height: 460px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
        animation: procedureHeroFadeUp 0.9s cubic-bezier(0.16, 1, 0.3, 1) 0.2s both;
    }

    .procedure-hero-image-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 12px;
        display: block;
    }

    .procedure-hero-image-card .placeholder-label {
        color: #ffffff;
        font-family: 'Manrope', sans-serif !important;
        font-size: 24px;
        font-weight: 400;
        letter-spacing: 0.02em;
    }

    @media (min-width: 992px) and (max-width: 1199.98px) {
        .procedure-hero-section {
            padding: 55px 0 50px 0 !important;
        }
        .procedure-hero-title {
            font-size: 34px !important;
            margin-bottom: 16px !important;
        }
        .procedure-hero-image-card {
            max-height: 380px !important;
            min-height: 280px !important;
        }
        .procedure-hero-stats {
            gap: 24px !important;
        }
    }

    @media (min-width: 768px) and (max-width: 991.98px) {
        .procedure-hero-section {
            padding: 45px 0 45px 0 !important;
        }
        .procedure-hero-title {
            font-size: 30px !important;
            margin-bottom: 14px !important;
        }
        .procedure-hero-image-card {
            margin-top: 24px;
            aspect-ratio: 16 / 10 !important;
            max-height: 320px !important;
            min-height: 220px !important;
        }
        .procedure-hero-stats {
            gap: 20px !important;
        }
    }

    @media (max-width: 767.98px) {
        .procedure-hero-section {
            padding: 40px 0 40px 0 !important;
        }
        .procedure-hero-title {
            font-size: 28px !important;
            margin-bottom: 14px !important;
        }
        .procedure-hero-desc p {
            font-size: 16px !important;
            line-height: 1.6 !important;
        }
        .procedure-hero-image-card {
            margin-top: 24px;
            aspect-ratio: 16 / 11;
            min-height: 240px;
            max-height: 300px;
        }
    }

    /* ─── E-E-A-T Medical Review Trust Bar / Banner Card ─── */
    .procedure-hero-review-meta {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        gap: 16px !important;
        margin-top: 24px !important;
        margin-bottom: 0 !important;
        padding: 16px 20px !important;
        background: #ffffff !important;
        border: 1px solid rgba(176, 96, 128, 0.2) !important;
        border-radius: 8px !important;
        box-shadow: 0 4px 18px rgba(176, 96, 128, 0.06), 0 1px 3px rgba(0, 0, 0, 0.02) !important;
        max-width: 580px !important;
        width: 100% !important;
        box-sizing: border-box !important;
        animation: procedureHeroFadeUp 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.45s both !important;
    }

    .procedure-hero-review-meta-desktop {
        display: flex !important;
    }

    .procedure-hero-review-meta-mobile {
        display: none !important;
    }

    .procedure-hero-review-meta .review-icon-wrap {
        width: 46px !important;
        height: 46px !important;
        border-radius: 50% !important;
        background: rgba(176, 96, 128, 0.1) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-shrink: 0 !important;
        color: rgb(176, 96, 128) !important;
        font-size: 21px !important;
    }

    .procedure-hero-review-meta .review-icon-wrap i {
        color: rgb(176, 96, 128) !important;
        font-size: 21px !important;
        margin: 0 !important;
        line-height: 1 !important;
    }

    .procedure-hero-review-meta .review-text-wrap {
        flex: 1 1 auto !important;
        font-family: 'Manrope', sans-serif !important;
        font-size: 13.5px !important;
        line-height: 1.55 !important;
        color: #4b5563 !important;
        min-width: 0 !important;
    }

    .procedure-hero-review-meta .review-author-line {
        color: #2b2b2b !important;
        font-weight: 500 !important;
        margin-bottom: 6px !important;
        line-height: 1.5 !important;
        white-space: normal !important;
    }

    .procedure-hero-review-meta .review-author-line a {
        color: rgb(176, 96, 128) !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        border-bottom: 1px solid rgba(176, 96, 128, 0.35) !important;
        transition: all 0.2s ease !important;
    }

    .procedure-hero-review-meta .review-author-line a:hover {
        color: rgb(140, 60, 95) !important;
        border-bottom-color: rgb(140, 60, 95) !important;
    }

    .procedure-hero-review-meta .author-title {
        display: block !important;
        color: #4b5563 !important;
        font-weight: 500 !important;
        font-size: 13px !important;
        line-height: 1.45 !important;
        margin-top: 0 !important;
        margin-bottom: 8px !important;
    }

    .procedure-hero-review-meta .review-date-line {
        display: flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        column-gap: 8px !important;
        row-gap: 6px !important;
        font-size: 12px !important;
        line-height: 1.5 !important;
        color: #6b7280 !important;
    }

    .procedure-hero-review-meta .review-date-line .badge-verified {
        display: inline-flex !important;
        align-items: center !important;
        gap: 4px !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        color: #15803d !important;
        background: #f0fdf4 !important;
        border: 1px solid #bbf7d0 !important;
        border-radius: 10px !important;
        padding: 2px 8px !important;
        line-height: 1.4 !important;
    }

    .procedure-hero-review-meta .review-date-line .badge-verified i {
        font-size: 10px !important;
        color: #16a34a !important;
        margin: 0 !important;
    }

    .procedure-hero-review-meta .review-date-line .meta-sep {
        color: #cbd5e1 !important;
    }

    .procedure-hero-review-meta .review-date-line time {
        color: #111827 !important;
        font-weight: 600 !important;
    }

    @media (max-width: 991.98px) {
        .procedure-hero-review-meta-desktop {
            display: none !important;
        }
        .procedure-hero-review-meta-mobile {
            display: flex !important;
            margin-top: 22px !important;
            max-width: 100% !important;
        }
        .procedure-hero-review-meta {
            padding: 14px 16px !important;
            gap: 14px !important;
            max-width: 100% !important;
        }
        .procedure-hero-review-meta .review-icon-wrap {
            width: 42px !important;
            height: 42px !important;
            font-size: 18px !important;
        }
        .procedure-hero-review-meta .review-icon-wrap i {
            font-size: 18px !important;
        }
        .procedure-hero-review-meta .review-author-line {
            margin-bottom: 5px !important;
            line-height: 1.45 !important;
        }
        .procedure-hero-review-meta .author-title {
            margin-bottom: 7px !important;
            line-height: 1.4 !important;
        }
        .procedure-hero-review-meta .review-date-line {
            column-gap: 6px !important;
            row-gap: 6px !important;
            font-size: 11.5px !important;
            line-height: 1.5 !important;
        }
    }
    </style>

    <?php
    // Extract stats dynamically or smart defaults
    $stat_time     = '2–3 hrs';
    $stat_stay     = 'Day case';
    $stat_recovery = '4–6 wks';

    if ( $slug === 'therapeutic-mammoplasty' ) {
        $stat_time     = '2–3 hrs';
        $stat_stay     = 'Day case';
        $stat_recovery = '4–6 wks';
    } elseif ( $slug === 'breast-conserving-surgery' ) {
        $stat_time     = '1–2 hrs';
        $stat_stay     = 'Day case';
        $stat_recovery = '2–3 wks';
    } elseif ( $slug === 'chest-wall-perforator-flaps' ) {
        $stat_time     = '2–3.5 hrs';
        $stat_stay     = '1–2 days';
        $stat_recovery = '4–6 wks';
    } elseif ( $slug === 'mastectomy-reconstructive-options' ) {
        $stat_time     = '2–4 hrs';
        $stat_stay     = '1–2 days';
        $stat_recovery = '4–6 wks';
    } elseif ( $slug === 'breast-reduction' || $slug === 'mastopexy-breast-lift' ) {
        $stat_time     = '2–3 hrs';
        $stat_stay     = 'Day case';
        $stat_recovery = '3–6 wks';
    } elseif ( $slug === 'implant-exchange' ) {
        $stat_time     = '1.5–2 hrs';
        $stat_stay     = 'Day case';
        $stat_recovery = '2–4 wks';
    }

    // Extract hero intro paragraphs
    $hero_p1 = "An advanced form of oncoplastic breast surgery that removes breast cancer while reshaping and lifting the breast at the same time — combining the safety of cancer surgery with the aesthetic principles of a breast reduction.";
    $hero_p2 = "Particularly well suited to women with medium to large breasts, where standard breast-conserving surgery could otherwise lead to distortion or asymmetry.";

    if ( $slug === 'breast-conserving-surgery' ) {
        $hero_p1 = "Targeted surgical treatment that removes the cancer with a clear healthy margin while preserving the natural contour and tissue of the breast.";
        $hero_p2 = "Ideal for early-stage breast cancer, providing high survival rates and optimal cosmetic outcomes when combined with radiotherapy.";
    } elseif ( $slug === 'chest-wall-perforator-flaps' ) {
        $hero_p1 = "Advanced volume-replacement oncoplastic surgery using your own nearby tissue (LICAP / AICAP) to reconstruct partial breast defects seamlessly.";
        $hero_p2 = "Preserves the shape of the breast without requiring distant muscle transfers or artificial implants.";
    } elseif ( $slug === 'mastectomy-reconstructive-options' ) {
        $hero_p1 = "Complete breast tissue removal tailored to your oncological requirements with immediate or delayed reconstructive possibilities.";
        $hero_p2 = "Personalised surgical care focused on safety, symmetry, and restoring your body confidence.";
    } elseif ( $slug === 'breast-reduction' ) {
        $hero_p1 = "Surgical reduction of excess breast tissue and skin to alleviate chronic back, neck, and shoulder strain while creating a balanced silhouette.";
        $hero_p2 = "Delivers lasting physical comfort, improved posture, and enhanced proportional aesthetics.";
    } elseif ( $slug === 'mastopexy-breast-lift' ) {
        $hero_p1 = "Lifts and firms drooping breasts by removing excess skin and tightening the surrounding tissue to reshape and support the breast contour.";
        $hero_p2 = "Restores a youthful, elevated profile with or without volume-enhancing implants.";
    } elseif ( $slug === 'implant-exchange' ) {
        $hero_p1 = "Specialist revision procedure to replace or upgrade previous breast implants, address capsular contracture, or adjust shape and size.";
        $hero_p2 = "Ensures long-term breast health, updated implant safety, and refreshed aesthetic harmony.";
    }
    // Check dynamic hero field overrides with smart fallbacks
    $saved_p1  = jajini_get_procedure_field( $slug, 'hero', 'desc_p1', '' );
    $saved_p2  = jajini_get_procedure_field( $slug, 'hero', 'desc_p2', '' );
    $saved_st  = jajini_get_procedure_field( $slug, 'hero', 'stat_time', '' );
    $saved_ss  = jajini_get_procedure_field( $slug, 'hero', 'stat_stay', '' );
    $saved_sr  = jajini_get_procedure_field( $slug, 'hero', 'stat_recovery', '' );
    $saved_cta = jajini_get_procedure_field( $slug, 'hero', 'cta_text', '' );
    $saved_lnk = jajini_get_procedure_field( $slug, 'hero', 'cta_link', '' );

    if ( ! empty( $saved_p1 ) ) { $hero_p1 = $saved_p1; }
    if ( ! empty( $saved_p2 ) ) { $hero_p2 = $saved_p2; }
    if ( ! empty( $saved_st ) ) { $stat_time = $saved_st; }
    if ( ! empty( $saved_ss ) ) { $stat_stay = $saved_ss; }
    if ( ! empty( $saved_sr ) ) { $stat_recovery = $saved_sr; }
    $cta_btn_text = ! empty( $saved_cta ) ? $saved_cta : 'BOOK A CONSULTATION';
    $cta_btn_link = ! empty( $saved_lnk ) ? $saved_lnk : '/contact';

    // Medical Review & E-E-A-T Data - Resolve Actual Post & Modified Date
    $real_proc_post = null;
    if ( is_a( $post, 'WP_Post' ) && $post->ID > 0 ) {
        $real_proc_post = $post;
    } else {
        // Direct post_name lookup on 'procedure' CPT
        $found = get_page_by_path( $slug, OBJECT, 'procedure' );
        if ( $found && $found->ID > 0 ) {
            $real_proc_post = $found;
        } else {
            // Query procedure CPT by post_name
            $cpt_query = get_posts( array(
                'post_type'   => 'procedure',
                'name'        => $slug,
                'post_status' => 'any',
                'numberposts' => 1,
            ) );
            if ( ! empty( $cpt_query ) && $cpt_query[0]->ID > 0 ) {
                $real_proc_post = $cpt_query[0];
            } else {
                // Match via _jajini_procedure_data meta or partial slug
                global $wpdb;
                $meta_id = $wpdb->get_var( $wpdb->prepare(
                    "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_jajini_procedure_data' AND meta_value LIKE %s LIMIT 1",
                    '%"slug";s:' . strlen( $slug ) . ':"' . $slug . '"%'
                ) );
                if ( $meta_id ) {
                    $real_proc_post = get_post( $meta_id );
                } else {
                    $prefix_id = $wpdb->get_var( $wpdb->prepare(
                        "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'procedure' AND (post_name LIKE %s OR %s LIKE CONCAT(post_name, '%%')) ORDER BY post_modified DESC LIMIT 1",
                        $wpdb->esc_like( $slug ) . '%',
                        $slug
                    ) );
                    if ( $prefix_id ) {
                        $real_proc_post = get_post( $prefix_id );
                    }
                }
            }
        }
    }

    $last_updated_date = '';
    $last_updated_iso  = '';

    if ( $real_proc_post && ! empty( $real_proc_post->post_modified ) && '0000-00-00 00:00:00' !== $real_proc_post->post_modified ) {
        $last_updated_date = get_the_modified_date( 'j F Y', $real_proc_post->ID );
        $last_updated_iso  = get_post_modified_time( 'c', false, $real_proc_post->ID );
    }

    // Allow procedure-level custom date override if explicitly entered
    $custom_updated = jajini_get_procedure_field( $slug, 'last_updated', '' );
    if ( ! empty( $custom_updated ) ) {
        $last_updated_date = $custom_updated;
        $parsed_time       = strtotime( $custom_updated );
        if ( $parsed_time ) {
            $last_updated_iso = date( 'c', $parsed_time );
        }
    }

    // Clinical content fallback date (never dynamic today's date)
    if ( empty( $last_updated_date ) ) {
        $last_updated_date = '8 October 2026';
    }
    if ( empty( $last_updated_iso ) ) {
        $last_updated_iso = '2026-10-08T11:52:20+01:00';
    }
    ?>

    <section class="container-fluid procedure-hero-section" data-aos="fade-up">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12 col-lg-12 col-xl-11 mx-auto">
                    <div class="row align-items-center g-4 g-lg-5">
                        <!-- Left Column -->
                        <div class="col-12 col-lg-6" data-aos="fade-up" data-aos-duration="850">
                            <div class="procedure-hero-eyebrow">
                                <span class="bullet-dot">•</span> <?php echo esc_html( strtoupper( $category_name . ' PROCEDURES' ) ); ?>
                            </div>

                            <h1 class="procedure-hero-title">
                                <?php echo esc_html( jajini_get_procedure_field( $slug, 'hero', 'title', $label . ' in London' ) ); ?>
                            </h1>

                            <div class="procedure-hero-desc">
                                <?php if ( ! empty( $hero_p1 ) ) : ?><p><?php echo esc_html( $hero_p1 ); ?></p><?php endif; ?>
                                <?php if ( ! empty( $hero_p2 ) ) : ?><p><?php echo esc_html( $hero_p2 ); ?></p><?php endif; ?>
                            </div>

                            <a href="<?php echo esc_url( $cta_btn_link ); ?>"  class="btn-procedure-hero-cta">
                                <?php echo esc_html( $cta_btn_text ); ?>
                            </a>

                            <div class="procedure-hero-stats">
                                <div class="stat-item">
                                    <span class="stat-value"><?php echo esc_html( $stat_time ); ?></span>
                                    <span class="stat-label">Surgical time</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-value"><?php echo esc_html( $stat_stay ); ?></span>
                                    <span class="stat-label">Hospital stay</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-value"><?php echo esc_html( $stat_recovery ); ?></span>
                                    <span class="stat-label">Full recovery</span>
                                </div>
                            </div>

                            <!-- Desktop Review Card (Visible on lg+ screens) -->
                            <div class="procedure-hero-review-meta procedure-hero-review-meta-desktop">
                                <div class="review-icon-wrap">
                                    <i class="fas fa-user-md" aria-hidden="true"></i>
                                </div>
                                <div class="review-text-wrap">
                                    <div class="review-author-line">
                                        Written and reviewed by <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">Ms Jajini Varghese</a>
                                    </div>
                                    <div class="author-title">
                                        Consultant Oncoplastic Breast Surgeon
                                    </div>
                                    <div class="review-date-line">
                                        <span class="badge-verified"><i class="fas fa-check-circle" aria-hidden="true"></i> Medically Reviewed</span>
                                        <span class="meta-sep">•</span>
                                        <span>Last updated: <time datetime="<?php echo esc_attr( $last_updated_iso ); ?>"><?php echo esc_html( $last_updated_date ); ?></time></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Lead Clinical Photo / Image Showcase -->
                        <div class="col-12 col-lg-6" data-aos="fade-up" data-aos-duration="950" data-aos-delay="150">
                            <div class="procedure-hero-image-card">
                                <?php
                                $main_img = jajini_get_procedure_field( $slug, 'main_image', '' );
                                if ( ! empty( $main_img ) ) :
                                ?>
                                    <img src="<?php echo esc_url( $main_img ); ?>" alt="<?php echo esc_attr( $label ); ?>">
                                <?php else : ?>
                                    <span class="placeholder-label">Lead clinical photo</span>
                                <?php endif; ?>
                            </div>

                            <!-- Mobile Review Card (Visible on screens < 992px, placed AFTER hero banner image) -->
                            <div class="procedure-hero-review-meta procedure-hero-review-meta-mobile">
                                <div class="review-icon-wrap">
                                    <i class="fas fa-user-md" aria-hidden="true"></i>
                                </div>
                                <div class="review-text-wrap">
                                    <div class="review-author-line">
                                        Written and reviewed by <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">Ms Jajini Varghese</a>
                                    </div>
                                    <div class="author-title">
                                        Consultant Oncoplastic Breast Surgeon
                                    </div>
                                    <div class="review-date-line">
                                        <span class="badge-verified"><i class="fas fa-check-circle" aria-hidden="true"></i> Medically Reviewed</span>
                                        <span class="meta-sep">•</span>
                                        <span>Last updated: <time datetime="<?php echo esc_attr( $last_updated_iso ); ?>"><?php echo esc_html( $last_updated_date ); ?></time></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MAIN CONTENT CONTAINER -->
    <section class="container-fluid mainContent procedures-single-page-content treatment-page-content">
        <div class="container custom-container">
            <div class="row">

                <!-- OPENING PARAGRAPH SECTION -->
                <?php
                $opening_body = jajini_get_procedure_field( $slug, 'opening_body', '' );
                if ( ! empty( $opening_body ) ) :
                ?>
                <div class="col-12 col-lg-12 col-xl-11 mx-auto">
                    <div class="content-block opening-paragraph-block" data-aos="fade-up">
                        <?php echo wpautop( $opening_body ); ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- BEFORE & AFTER IMAGES SECTION (3 BEFORE/AFTER PAIRS + THUMBNAILS SLIDER) -->
                <?php
                $ba_data        = jajini_get_procedure_field( $slug, 'before_after', '' );
                $ba_enabled     = is_array( $ba_data ) && ! empty( $ba_data['enabled'] );
                $swiper_enabled = is_array( $ba_data ) && ! empty( $ba_data['swiper_enabled'] );
                $ba_pairs       = isset( $ba_data['pairs'] ) && is_array( $ba_data['pairs'] ) ? $ba_data['pairs'] : [];
                $single_pair    = isset( $ba_data['single_pair'] ) && is_array( $ba_data['single_pair'] ) ? $ba_data['single_pair'] : [];
                $ba_gallery     = isset( $ba_data['gallery'] ) && is_array( $ba_data['gallery'] ) ? $ba_data['gallery'] : [];

                // Clean and filter valid comparison pairs
                $valid_pairs = [];
                if ( ! empty( $ba_pairs ) && is_array( $ba_pairs ) ) {
                    foreach ( $ba_pairs as $pair ) {
                        if ( ! empty( $pair['before'] ) && ! empty( $pair['after'] ) ) {
                            $valid_pairs[] = [
                                'before' => $pair['before'],
                                'after'  => $pair['after'],
                            ];
                        }
                    }
                }

                $has_single = ! empty( $single_pair['before'] ) || ! empty( $single_pair['after'] );

                // Construct full gallery slides
                $gallery_slides = [];
                if ( ! empty( $ba_gallery ) && is_array( $ba_gallery ) ) {
                    foreach ( $ba_gallery as $gitem ) {
                        if ( is_array( $gitem ) && ! empty( $gitem['before'] ) && ! empty( $gitem['after'] ) ) {
                            $gallery_slides[] = [ 'before' => $gitem['before'], 'after' => $gitem['after'] ];
                        } elseif ( is_array( $gitem ) && ! empty( $gitem['before'] ) ) {
                            $gallery_slides[] = [ 'image' => $gitem['before'] ];
                        } elseif ( is_array( $gitem ) && ! empty( $gitem['image'] ) ) {
                            $gallery_slides[] = [ 'image' => $gitem['image'] ];
                        } elseif ( is_string( $gitem ) && ! empty( $gitem ) ) {
                            $gallery_slides[] = [ 'image' => $gitem ];
                        }
                    }
                }

                if ( ( $ba_enabled && ! empty( $valid_pairs ) ) || ( $swiper_enabled && ( $has_single || ! empty( $gallery_slides ) ) ) ) :
                ?>
                <?php if ( $ba_enabled && ! empty( $valid_pairs ) ) : ?>
                <div class="col-12 col-lg-12 col-xl-11 mx-auto my-4" data-aos="fade-up">
                    <div class="row before-after-block mb-0">
                        <?php foreach ( $valid_pairs as $p_idx => $tpair ) : 
                            $case_num = $p_idx + 1;
                            $alt_b = esc_attr( $label . ' - Before Procedure Result (Case ' . $case_num . ')' );
                            $alt_a = esc_attr( $label . ' - After Procedure Result (Case ' . $case_num . ')' );
                        ?>
                            <div class="col-12 col-md-4 before-after-item">
                                <div class="twentytwenty-container" data-before-label="Before" data-after-label="After">
                                    <img src="<?php echo esc_url( $tpair['before'] ); ?>" alt="<?php echo $alt_b; ?>" loading="lazy" />
                                    <img src="<?php echo esc_url( $tpair['after'] ); ?>" alt="<?php echo $alt_a; ?>" loading="lazy" />
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ( $swiper_enabled && ( $has_single || ! empty( $gallery_slides ) ) ) : ?>
                <div class="col-12 col-lg-12 col-xl-11 mx-auto mb-4" data-aos="fade-up">
                    <div class="row bfr-aftr-detail-block">
                        <?php if ( $has_single ) : 
                            $sb_img = ! empty( $single_pair['before'] ) ? $single_pair['before'] : $single_pair['after'];
                            $sa_img = ! empty( $single_pair['after'] ) ? $single_pair['after'] : $single_pair['before'];
                            $alt_sb = esc_attr( $label . ' - Before Procedure Comparison' );
                            $alt_sa = esc_attr( $label . ' - After Procedure Comparison' );
                        ?>
                        <div class="col-4 bfr-aftr-single-block">
                            <div class="twentytwenty-container" data-before-label="Before" data-after-label="After">
                                <img src="<?php echo esc_url( $sb_img ); ?>" alt="<?php echo $alt_sb; ?>" loading="lazy" />
                                <img src="<?php echo esc_url( $sa_img ); ?>" alt="<?php echo $alt_sa; ?>" loading="lazy" />
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if ( ! empty( $gallery_slides ) ) : ?>
                        <div class="<?php echo $has_single ? 'col-8' : 'col-12'; ?> bfr-aftr-slider-block">
                            <div class="swiper main-slider popup-gallery mb-3">
                                <div class="swiper-wrapper">
                                    <?php foreach ( $gallery_slides as $s_idx => $slide ) : 
                                        $s_num = $s_idx + 1;
                                    ?>
                                        <div class="swiper-slide <?php echo ( ! empty( $slide['before'] ) && ! empty( $slide['after'] ) ) ? 'slide-ba-pair' : 'slide-normal-image'; ?>">
                                            <?php if ( ! empty( $slide['before'] ) && ! empty( $slide['after'] ) ) : 
                                                $slide_b_alt = esc_attr( $label . ' - Before Procedure (Slide ' . $s_num . ')' );
                                                $slide_a_alt = esc_attr( $label . ' - After Procedure (Slide ' . $s_num . ')' );
                                            ?>
                                                <div class="ba-pair-wrapper">
                                                    <span class="ba-badge ba-badge-before">Before</span>
                                                    <span class="ba-badge ba-badge-after">After</span>
                                                    <div class="ba-pair-img ba-img-left">
                                                        <a href="<?php echo esc_url( $slide['before'] ); ?>" class="popup-image" title="<?php echo $slide_b_alt; ?>">
                                                            <img src="<?php echo esc_url( $slide['before'] ); ?>" alt="<?php echo $slide_b_alt; ?>" loading="lazy" />
                                                        </a>
                                                    </div>
                                                    <div class="ba-pair-img ba-img-right">
                                                        <a href="<?php echo esc_url( $slide['after'] ); ?>" class="popup-image" title="<?php echo $slide_a_alt; ?>">
                                                            <img src="<?php echo esc_url( $slide['after'] ); ?>" alt="<?php echo $slide_a_alt; ?>" loading="lazy" />
                                                        </a>
                                                    </div>
                                                </div>
                                            <?php else : 
                                                $slide_img_alt = esc_attr( $label . ' - Clinical Case Gallery (Image ' . $s_num . ')' );
                                            ?>
                                                <a href="<?php echo esc_url( $slide['image'] ); ?>" class="popup-image single-gallery-link" title="<?php echo $slide_img_alt; ?>">
                                                    <img src="<?php echo esc_url( $slide['image'] ); ?>" alt="<?php echo $slide_img_alt; ?>" class="gallery-normal-img" loading="lazy" />
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="swiper-button-next"></div>
                                <div class="swiper-button-prev"></div>
                            </div>
                            <div class="swiper thumb-slider">
                                <div class="swiper-wrapper">
                                    <?php foreach ( $gallery_slides as $s_idx => $slide ) : 
                                        $s_num = $s_idx + 1;
                                    ?>
                                        <div class="swiper-slide">
                                            <?php if ( ! empty( $slide['before'] ) && ! empty( $slide['after'] ) ) : ?>
                                                <div class="thumb-pair-wrapper">
                                                    <img src="<?php echo esc_url( $slide['before'] ); ?>" alt="<?php echo esc_attr( $label . ' - Before Thumbnail ' . $s_num ); ?>" loading="lazy" />
                                                    <img src="<?php echo esc_url( $slide['after'] ); ?>" alt="<?php echo esc_attr( $label . ' - After Thumbnail ' . $s_num ); ?>" loading="lazy" />
                                                </div>
                                            <?php else : ?>
                                                <img src="<?php echo esc_url( $slide['image'] ); ?>" alt="<?php echo esc_attr( $label . ' - Thumbnail ' . $s_num ); ?>" loading="lazy" />
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
                <?php endif; ?>

                <!-- BEFORE & AFTER GALLERY SECTION #3 (TWENTYTWENTY COMPARISON PAIRS) -->
                <?php
                $sec3_enabled = is_array( $ba_data ) && ! empty( $ba_data['section3_enabled'] );
                $sec3_title   = is_array( $ba_data ) && ! empty( $ba_data['section3_title'] ) ? $ba_data['section3_title'] : '';
                $sec3_pairs   = is_array( $ba_data ) && isset( $ba_data['section3_pairs'] ) && is_array( $ba_data['section3_pairs'] ) ? $ba_data['section3_pairs'] : [];

                if ( $sec3_enabled && ! empty( $sec3_pairs ) ) :
                ?>
                <div class="col-12 col-lg-12 col-xl-11 mx-auto my-4" data-aos="fade-up">
                    <?php if ( ! empty( $sec3_title ) ) : ?>
                        <h3 class="font-headline-md text-xl md:text-2xl font-bold mb-3" style="color: #b06080; text-align: center;">
                            <?php echo esc_html( $sec3_title ); ?>
                        </h3>
                    <?php endif; ?>
                    <div class="row before-after-block mb-0">
                        <?php foreach ( $sec3_pairs as $s3_idx => $spair ) : 
                            if ( empty( $spair['before'] ) || empty( $spair['after'] ) ) continue;
                            $s3_num = $s3_idx + 1;
                            $s3_name = ! empty( $sec3_title ) ? $sec3_title : $label;
                            $s3_display = ( ! empty( $sec3_title ) && 0 !== strcasecmp( $sec3_title, $label ) ) ? ( $label . ' (' . $sec3_title . ')' ) : $label;
                            $s3_alt_b = esc_attr( $s3_display . ' - Before Procedure Result (Case ' . $s3_num . ')' );
                            $s3_alt_a = esc_attr( $s3_display . ' - After Procedure Result (Case ' . $s3_num . ')' );
                        ?>
                            <div class="col-12 col-md-4 before-after-item">
                                <div class="twentytwenty-container" data-before-label="Before" data-after-label="After">
                                    <img src="<?php echo esc_url( $spair['before'] ); ?>" alt="<?php echo $s3_alt_b; ?>" loading="lazy" />
                                    <img src="<?php echo esc_url( $spair['after'] ); ?>" alt="<?php echo $s3_alt_a; ?>" loading="lazy" />
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- ADDITIONAL MAIN SWIPER GALLERY SECTIONS -->
                <?php
                $extra_swipers = is_array( $ba_data ) && isset( $ba_data['extra_swipers'] ) && is_array( $ba_data['extra_swipers'] ) ? $ba_data['extra_swipers'] : [];
                foreach ( $extra_swipers as $es_item ) :
                    if ( empty( $es_item['enabled'] ) ) continue;
                    $es_title       = $es_item['title'] ?? '';
                    $es_single      = $es_item['single_pair'] ?? [];
                    $es_gallery_raw = $es_item['gallery'] ?? [];
                    $es_has_single  = ! empty( $es_single['before'] ) || ! empty( $es_single['after'] );
                    $es_slides      = [];
                    foreach ( $es_gallery_raw as $eg ) {
                        if ( is_array( $eg ) && ! empty( $eg['before'] ) && ! empty( $eg['after'] ) ) {
                            $es_slides[] = [
                                'before' => $eg['before'],
                                'after'  => $eg['after'],
                            ];
                        } elseif ( is_array( $eg ) && ! empty( $eg['before'] ) ) {
                            $es_slides[] = [ 'image' => $eg['before'] ];
                        } elseif ( is_array( $eg ) && ! empty( $eg['image'] ) ) {
                            $es_slides[] = [ 'image' => $eg['image'] ];
                        } elseif ( is_string( $eg ) && ! empty( $eg ) ) {
                            $es_slides[] = [ 'image' => $eg ];
                        }
                    }
                    if ( $es_has_single || ! empty( $es_slides ) ) :
                        $es_display_name = ! empty( $es_title ) ? $es_title : $label;
                        $es_display_full = ( ! empty( $es_title ) && 0 !== strcasecmp( $es_title, $label ) ) ? ( $label . ' (' . $es_title . ')' ) : $label;
                ?>
                <div class="col-12 col-lg-12 col-xl-11 mx-auto mb-4" data-aos="fade-up">
                    <?php if ( ! empty( $es_title ) ) : ?>
                        <h3 class="font-headline-md text-xl md:text-2xl font-bold mb-3 text-center" style="color: #b06080;">
                            <?php echo esc_html( $es_title ); ?>
                        </h3>
                    <?php endif; ?>
                    <div class="row bfr-aftr-detail-block">
                        <?php if ( $es_has_single ) : 
                            $es_b_url = ! empty( $es_single['before'] ) ? $es_single['before'] : $es_single['after'];
                            $es_a_url = ! empty( $es_single['after'] ) ? $es_single['after'] : $es_single['before'];
                            $es_alt_b = esc_attr( $es_display_full . ' - Before Procedure Comparison' );
                            $es_alt_a = esc_attr( $es_display_full . ' - After Procedure Comparison' );
                        ?>
                        <div class="col-4 bfr-aftr-single-block">
                            <div class="twentytwenty-container" data-before-label="Before" data-after-label="After">
                                <img src="<?php echo esc_url( $es_b_url ); ?>" alt="<?php echo $es_alt_b; ?>" loading="lazy" />
                                <img src="<?php echo esc_url( $es_a_url ); ?>" alt="<?php echo $es_alt_a; ?>" loading="lazy" />
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if ( ! empty( $es_slides ) ) : ?>
                        <div class="<?php echo $es_has_single ? 'col-8' : 'col-12'; ?> bfr-aftr-slider-block">
                            <div class="swiper main-slider popup-gallery mb-3">
                                <div class="swiper-wrapper">
                                    <?php foreach ( $es_slides as $es_idx => $slide ) : 
                                        $es_num = $es_idx + 1;
                                    ?>
                                        <div class="swiper-slide <?php echo ( ! empty( $slide['before'] ) && ! empty( $slide['after'] ) ) ? 'slide-ba-pair' : 'slide-normal-image'; ?>">
                                            <?php if ( ! empty( $slide['before'] ) && ! empty( $slide['after'] ) ) : 
                                                $es_slide_b_alt = esc_attr( $es_display_full . ' - Before Procedure (Slide ' . $es_num . ')' );
                                                $es_slide_a_alt = esc_attr( $es_display_full . ' - After Procedure (Slide ' . $es_num . ')' );
                                            ?>
                                                <div class="ba-pair-wrapper">
                                                    <span class="ba-badge ba-badge-before">Before</span>
                                                    <span class="ba-badge ba-badge-after">After</span>
                                                    <div class="ba-pair-img ba-img-left">
                                                        <a href="<?php echo esc_url( $slide['before'] ); ?>" class="popup-image" title="<?php echo $es_slide_b_alt; ?>">
                                                            <img src="<?php echo esc_url( $slide['before'] ); ?>" alt="<?php echo $es_slide_b_alt; ?>" loading="lazy" />
                                                        </a>
                                                    </div>
                                                    <div class="ba-pair-img ba-img-right">
                                                        <a href="<?php echo esc_url( $slide['after'] ); ?>" class="popup-image" title="<?php echo $es_slide_a_alt; ?>">
                                                            <img src="<?php echo esc_url( $slide['after'] ); ?>" alt="<?php echo $es_slide_a_alt; ?>" loading="lazy" />
                                                        </a>
                                                    </div>
                                                </div>
                                            <?php else : 
                                                $es_slide_img_alt = esc_attr( $es_display_full . ' - Clinical Case Gallery (Image ' . $es_num . ')' );
                                            ?>
                                                <a href="<?php echo esc_url( $slide['image'] ); ?>" class="popup-image single-gallery-link" title="<?php echo $es_slide_img_alt; ?>">
                                                    <img src="<?php echo esc_url( $slide['image'] ); ?>" alt="<?php echo $es_slide_img_alt; ?>" class="gallery-normal-img" loading="lazy" />
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="swiper-button-next"></div>
                                <div class="swiper-button-prev"></div>
                            </div>
                            <div class="swiper thumb-slider">
                                <div class="swiper-wrapper">
                                    <?php foreach ( $es_slides as $es_idx => $slide ) : 
                                        $es_num = $es_idx + 1;
                                    ?>
                                        <div class="swiper-slide">
                                            <?php if ( ! empty( $slide['before'] ) && ! empty( $slide['after'] ) ) : ?>
                                                <div class="thumb-pair-wrapper">
                                                    <img src="<?php echo esc_url( $slide['before'] ); ?>" alt="<?php echo esc_attr( $label . ' - Before Thumbnail ' . $es_num ); ?>" loading="lazy" />
                                                    <img src="<?php echo esc_url( $slide['after'] ); ?>" alt="<?php echo esc_attr( $label . ' - After Thumbnail ' . $es_num ); ?>" loading="lazy" />
                                                </div>
                                            <?php else : ?>
                                                <img src="<?php echo esc_url( $slide['image'] ); ?>" alt="<?php echo esc_attr( $label . ' - Thumbnail ' . $es_num ); ?>" loading="lazy" />
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php
                    endif;
                endforeach;
                ?>

                <!-- ADDITIONAL BEFORE & AFTER GALLERY SECTIONS (TWENTYTWENTY COMPARISON PAIRS) -->
                <?php
                $extra_ba_sections = is_array( $ba_data ) && isset( $ba_data['extra_ba_sections'] ) && is_array( $ba_data['extra_ba_sections'] ) ? $ba_data['extra_ba_sections'] : [];
                foreach ( $extra_ba_sections as $eba_item ) :
                    if ( empty( $eba_item['enabled'] ) ) continue;
                    $eba_title = $eba_item['title'] ?? '';
                    $eba_pairs = isset( $eba_item['pairs'] ) && is_array( $eba_item['pairs'] ) ? $eba_item['pairs'] : [];

                    $valid_eba = [];
                    foreach ( $eba_pairs as $epair ) {
                        if ( ! empty( $epair['before'] ) && ! empty( $epair['after'] ) ) {
                            $valid_eba[] = $epair;
                        }
                    }

                    if ( ! empty( $valid_eba ) ) :
                        $eba_display_name = ! empty( $eba_title ) ? $eba_title : $label;
                        $eba_display_full = ( ! empty( $eba_title ) && 0 !== strcasecmp( $eba_title, $label ) ) ? ( $label . ' (' . $eba_title . ')' ) : $label;
                ?>
                <div class="col-12 col-lg-12 col-xl-11 mx-auto my-4" data-aos="fade-up">
                    <?php if ( ! empty( $eba_title ) ) : ?>
                        <h3 class="font-headline-md text-xl md:text-2xl font-bold mb-3 text-center" style="color: #b06080;">
                            <?php echo esc_html( $eba_title ); ?>
                        </h3>
                    <?php endif; ?>
                    <div class="row before-after-block mb-0">
                        <?php foreach ( $valid_eba as $eba_idx => $v_pair ) : 
                            $eba_num = $eba_idx + 1;
                            $eba_alt_b = esc_attr( $eba_display_full . ' - Before Procedure Result (Case ' . $eba_num . ')' );
                            $eba_alt_a = esc_attr( $eba_display_full . ' - After Procedure Result (Case ' . $eba_num . ')' );
                        ?>
                            <div class="col-12 col-md-4 before-after-item">
                                <div class="twentytwenty-container" data-before-label="Before" data-after-label="After">
                                    <img src="<?php echo esc_url( $v_pair['before'] ); ?>" alt="<?php echo $eba_alt_b; ?>" loading="lazy" />
                                    <img src="<?php echo esc_url( $v_pair['after'] ); ?>" alt="<?php echo $eba_alt_a; ?>" loading="lazy" />
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php
                    endif;
                endforeach;
                ?>

                <!-- 3-IMAGE SHOWCASE SECTION (SINGLE IMAGES - 3 IN A ROW PER CLIENT) -->
                <?php
                $sig_data    = jajini_get_procedure_field( $slug, 'single_images_gallery', '' );
                $sig_enabled = is_array( $sig_data ) && ! empty( $sig_data['enabled'] );
                $sig_title   = is_array( $sig_data ) && ! empty( $sig_data['title'] ) ? $sig_data['title'] : '';

                // Retrieve clients list (support both multiple clients array and legacy single images array)
                $sig_clients = [];
                if ( is_array( $sig_data ) && isset( $sig_data['clients'] ) && is_array( $sig_data['clients'] ) && ! empty( $sig_data['clients'] ) ) {
                    $sig_clients = $sig_data['clients'];
                } elseif ( is_array( $sig_data ) && isset( $sig_data['images'] ) && is_array( $sig_data['images'] ) && ! empty( $sig_data['images'] ) ) {
                    $sig_clients = [
                        [
                            'title'  => '',
                            'images' => $sig_data['images'],
                        ]
                    ];
                }

                if ( $sig_enabled && ! empty( $sig_clients ) ) :
                    if ( ! empty( $sig_title ) ) :
                ?>
                    <div class="col-12 col-lg-12 col-xl-11 mx-auto mt-4 mb-2" data-aos="fade-up">
                        <h3 class="font-headline-md text-xl md:text-2xl font-bold text-center" style="color: #b06080;">
                            <?php echo esc_html( $sig_title ); ?>
                        </h3>
                    </div>
                <?php
                    endif;

                    foreach ( $sig_clients as $c_idx => $c_item ) :
                        $c_title  = is_array( $c_item ) ? ( $c_item['title'] ?? '' ) : '';
                        $c_images = is_array( $c_item ) && isset( $c_item['images'] ) && is_array( $c_item['images'] ) ? $c_item['images'] : ( is_array( $c_item ) ? $c_item : [] );

                        $valid_sig = [];
                        if ( ! empty( $c_images ) ) {
                            foreach ( $c_images as $sitem ) {
                                $img_url = is_array( $sitem ) ? ( $sitem['image'] ?? '' ) : $sitem;
                                if ( ! empty( $img_url ) ) {
                                    $valid_sig[] = [
                                        'image'   => $img_url,
                                        'caption' => is_array( $sitem ) ? ( $sitem['caption'] ?? '' ) : '',
                                    ];
                                }
                            }
                        }

                        if ( ! empty( $valid_sig ) ) :
                ?>
                    <div class="col-12 col-lg-12 col-xl-11 mx-auto my-3" data-aos="fade-up">
                        <?php if ( ! empty( $c_title ) ) : ?>
                            <h4 class="text-lg md:text-xl font-bold mb-3 text-center" style="color: #b06080;">
                                <?php echo esc_html( $c_title ); ?>
                            </h4>
                        <?php endif; ?>
                        <div class="row before-after-block single-showcase-block mb-0 popup-gallery">
                            <?php foreach ( $valid_sig as $v_sig ) : ?>
                                <div class="col-12 col-md-4 before-after-item single-showcase-item">
                                    <div class="single-showcase-card">
                                        <a href="<?php echo esc_url( $v_sig['image'] ); ?>" class="popup-image" title="<?php echo esc_attr( $v_sig['caption'] ?: $label ); ?>">
                                            <img src="<?php echo esc_url( $v_sig['image'] ); ?>" alt="<?php echo esc_attr( $v_sig['caption'] ?: $label ); ?>" />
                                        </a>
                                        <?php if ( ! empty( $v_sig['caption'] ) ) : ?>
                                            <div class="single-showcase-caption"><?php echo esc_html( $v_sig['caption'] ); ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php
                        endif;
                    endforeach;
                endif;
                ?>

                <!-- MAIN CONTENT SECTION (HEADING, BODY, IMAGE WITH LEFT/RIGHT/NONE POSITION) -->
                <?php
                $cnt_heading = jajini_get_procedure_field( $slug, 'content', 'heading', '' );
                $cnt_body    = jajini_get_procedure_field( $slug, 'content', 'body', '' );
                $cnt_img     = jajini_get_procedure_field( $slug, 'content', 'image', '' );
                $cnt_pos     = jajini_get_procedure_field( $slug, 'content', 'image_position', 'none' );

                // Substantive content check: if body (text/media) and image are empty, do not render orphan heading or section fallback
                $cnt_body_text      = html_entity_decode( wp_strip_all_tags( $cnt_body ), ENT_QUOTES, 'UTF-8' );
                $cnt_body_text      = trim( preg_replace( '/\s+/u', ' ', $cnt_body_text ) );
                $cnt_body_has_media = (bool) preg_match( '/<(img|iframe|video|audio|svg)/i', $cnt_body );
                $has_main_content   = ( '' !== $cnt_body_text || $cnt_body_has_media || ! empty( $cnt_img ) );

                if ( $has_main_content ) :
                ?>
                <div class="col-12 col-lg-12 col-xl-11 mx-auto">
                    <?php if ( ! empty( $cnt_img ) && 'left' === $cnt_pos ) : ?>
                        <div class="content-with-image" data-aos="fade-up">
                            <div class="image-detail" data-aos="fade-up">
                                <a href="<?php echo esc_url( $cnt_img ); ?>" class="popup-image" title="<?php echo esc_attr( $cnt_heading ); ?>">
                                    <img src="<?php echo esc_url( $cnt_img ); ?>" alt="<?php echo esc_attr( $cnt_heading ); ?>" style="cursor:pointer;">
                                </a>
                            </div>
                            <div class="text-block" data-aos="fade-up">
                                <?php if ( ! empty( $cnt_heading ) ) : ?>
                                    <h2><?php echo esc_html( $cnt_heading ); ?></h2>
                                <?php endif; ?>
                                <?php if ( ! empty( $cnt_body ) ) : ?>
                                    <?php echo wpautop( $cnt_body ); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php elseif ( ! empty( $cnt_img ) && 'right' === $cnt_pos ) : ?>
                        <div class="content-with-image" data-aos="fade-up">
                            <div class="text-block" data-aos="fade-up">
                                <?php if ( ! empty( $cnt_heading ) ) : ?>
                                    <h2><?php echo esc_html( $cnt_heading ); ?></h2>
                                <?php endif; ?>
                                <?php if ( ! empty( $cnt_body ) ) : ?>
                                    <?php echo wpautop( $cnt_body ); ?>
                                <?php endif; ?>
                            </div>
                            <div class="image-detail" data-aos="fade-up">
                                <a href="<?php echo esc_url( $cnt_img ); ?>" class="popup-image" title="<?php echo esc_attr( $cnt_heading ); ?>">
                                    <img src="<?php echo esc_url( $cnt_img ); ?>" alt="<?php echo esc_attr( $cnt_heading ); ?>" style="cursor:pointer;">
                                </a>
                            </div>
                        </div>
                    <?php else : ?>
                        <div class="content-block" data-aos="fade-up">
                            <?php if ( ! empty( $cnt_heading ) ) : ?>
                                <h2><?php echo esc_html( $cnt_heading ); ?></h2>
                            <?php endif; ?>
                            <?php if ( ! empty( $cnt_body ) ) : ?>
                                <?php echo wpautop( $cnt_body ); ?>
                            <?php endif; ?>
                            <?php if ( ! empty( $cnt_img ) ) : ?>
                                <div class="image-detail mt-4" data-aos="fade-up">
                                    <a href="<?php echo esc_url( $cnt_img ); ?>" class="popup-image" title="<?php echo esc_attr( $cnt_heading ); ?>">
                                        <img src="<?php echo esc_url( $cnt_img ); ?>" alt="<?php echo esc_attr( $cnt_heading ); ?>" style="width:100%; border-radius:8px; cursor:pointer;">
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                    <!-- MAIN SECTION EXTRA CONTENT BLOCKS -->
                    <?php
                    $main_extra_blocks = jajini_get_procedure_field( $slug, 'main_extra_content', '' );
                    if ( is_array( $main_extra_blocks ) && ! empty( $main_extra_blocks ) ) :
                        foreach ( $main_extra_blocks as $meblock ) :
                            $me_heading = isset( $meblock['heading'] ) ? trim( $meblock['heading'] ) : '';
                            $me_body    = isset( $meblock['body'] ) ? trim( $meblock['body'] ) : '';
                            $me_icon    = isset( $meblock['icon'] ) ? trim( $meblock['icon'] ) : '';
                            $me_image   = isset( $meblock['image'] ) ? trim( $meblock['image'] ) : '';
                            $me_pos     = isset( $meblock['image_position'] ) ? trim( $meblock['image_position'] ) : 'none';
                            if ( empty( $me_heading ) && empty( $me_body ) ) {
                                continue;
                            }
                    ?>
                            <div class="col-12 col-lg-12 col-xl-11 mx-auto mt-4">
                                <?php if ( ! empty( $me_image ) && 'left' === $me_pos ) : ?>
                                    <div class="content-with-image" data-aos="fade-up">
                                        <div class="image-detail" data-aos="fade-up">
                                            <a href="<?php echo esc_url( $me_image ); ?>" class="popup-image" title="<?php echo esc_attr( $me_heading ); ?>">
                                                <img src="<?php echo esc_url( $me_image ); ?>" alt="<?php echo esc_attr( $me_heading ); ?>" style="cursor:pointer;">
                                            </a>
                                        </div>
                                        <div class="text-block" data-aos="fade-up">
                                            <?php if ( ! empty( $me_icon ) ) : ?>
                                                <div class="block-icon mb-3"><img src="<?php echo esc_url( $me_icon ); ?>" alt="" style="max-height:48px;"></div>
                                            <?php endif; ?>
                                            <?php if ( ! empty( $me_heading ) ) : ?>
                                                <h2><?php echo esc_html( $me_heading ); ?></h2>
                                            <?php endif; ?>
                                            <?php echo wpautop( $me_body ); ?>
                                        </div>
                                    </div>
                                <?php elseif ( ! empty( $me_image ) && 'right' === $me_pos ) : ?>
                                    <div class="content-with-image" data-aos="fade-up">
                                        <div class="text-block" data-aos="fade-up">
                                            <?php if ( ! empty( $me_icon ) ) : ?>
                                                <div class="block-icon mb-3"><img src="<?php echo esc_url( $me_icon ); ?>" alt="" style="max-height:48px;"></div>
                                            <?php endif; ?>
                                            <?php if ( ! empty( $me_heading ) ) : ?>
                                                <h2><?php echo esc_html( $me_heading ); ?></h2>
                                            <?php endif; ?>
                                            <?php echo wpautop( $me_body ); ?>
                                        </div>
                                        <div class="image-detail" data-aos="fade-up">
                                            <a href="<?php echo esc_url( $me_image ); ?>" class="popup-image" title="<?php echo esc_attr( $me_heading ); ?>">
                                                <img src="<?php echo esc_url( $me_image ); ?>" alt="<?php echo esc_attr( $me_heading ); ?>" style="cursor:pointer;">
                                            </a>
                                        </div>
                                    </div>
                                <?php else : ?>
                                    <div class="content-block" data-aos="fade-up">
                                        <?php if ( ! empty( $me_icon ) ) : ?>
                                            <div class="block-icon mb-3"><img src="<?php echo esc_url( $me_icon ); ?>" alt="" style="max-height:48px;"></div>
                                        <?php endif; ?>
                                        <?php if ( ! empty( $me_heading ) ) : ?>
                                            <h2><?php echo esc_html( $me_heading ); ?></h2>
                                        <?php endif; ?>
                                        <?php if ( ! empty( $me_body ) ) : ?>
                                            <?php echo wpautop( $me_body ); ?>
                                        <?php endif; ?>
                                        <?php if ( ! empty( $me_image ) ) : ?>
                                            <div class="image-detail mt-4" data-aos="fade-up">
                                                <a href="<?php echo esc_url( $me_image ); ?>" class="popup-image" title="<?php echo esc_attr( $me_heading ); ?>">
                                                    <img src="<?php echo esc_url( $me_image ); ?>" alt="<?php echo esc_attr( $me_heading ); ?>" style="width:100%; border-radius:8px; cursor:pointer;">
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                    <?php
                        endforeach;
                    endif;
                    ?>

                <!-- ICON GRID SECTION ("AT A GLANCE") -->
                <?php
                $glance = jajini_get_procedure_field( $slug, 'at_a_glance', '' );
                if ( is_array( $glance ) && ! empty( $glance['enabled'] ) && ! empty( $glance['items'] ) ) :
                ?>
                <div class="col-12 col-lg-12 col-xl-11 mx-auto">
                    <div class="icon-block">
                        <h3 data-aos="fade-up"><?php echo esc_html( $glance['title'] ?? 'Therapeutic Mammoplasty - At a Glance' ); ?></h3>
                        <div class="row g-3 icon-wrapper">
                            <?php foreach ( $glance['items'] as $gitem ) : ?>
                                <div class="col-6 col-sm-6 col-md-4 col-lg-3" data-aos="fade-up">
                                    <div class="icon-item">
                                        <?php if ( ! empty( $gitem['icon'] ) ) : ?>
                                            <div class="icon"><img src="<?php echo esc_url( $gitem['icon'] ); ?>" alt=""></div>
                                        <?php endif; ?>
                                        <div class="text">
                                            <h4><?php echo esc_html( $gitem['title'] ); ?></h4>
                                            <p><?php echo esc_html( $gitem['value'] ); ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-12 col-xl-11 mx-auto"><div class="line"></div></div>
                <?php endif; ?>

                <!-- ADDITIONAL CONTENT BLOCKS REPEATER (CONTENT SECTION BETWEEN AT A GLANCE & DOCTOR BIO) -->
                <?php
                $extra_blocks = jajini_get_procedure_field( $slug, 'extra_content', '' );
                if ( is_array( $extra_blocks ) && ! empty( $extra_blocks ) ) :
                    foreach ( $extra_blocks as $eblock ) :
                        $eb_heading = isset( $eblock['heading'] ) ? trim( $eblock['heading'] ) : '';
                        $eb_body    = isset( $eblock['body'] ) ? trim( $eblock['body'] ) : '';
                        $eb_icon    = isset( $eblock['icon'] ) ? trim( $eblock['icon'] ) : '';
                        $eb_image   = isset( $eblock['image'] ) ? trim( $eblock['image'] ) : '';
                        $eb_pos     = isset( $eblock['image_position'] ) ? trim( $eblock['image_position'] ) : 'none';
                        if ( empty( $eb_heading ) && empty( $eb_body ) ) {
                            continue;
                        }
                ?>
                        <div class="col-12 col-lg-12 col-xl-11 mx-auto">
                            <?php if ( ! empty( $eb_image ) && 'left' === $eb_pos ) : ?>
                                <div class="content-with-image" data-aos="fade-up">
                                    <div class="image-detail" data-aos="fade-up">
                                        <a href="<?php echo esc_url( $eb_image ); ?>" class="popup-image" title="<?php echo esc_attr( $eb_heading ); ?>">
                                            <img src="<?php echo esc_url( $eb_image ); ?>" alt="<?php echo esc_attr( $eb_heading ); ?>" style="cursor:pointer;">
                                        </a>
                                    </div>
                                    <div class="text-block" data-aos="fade-up">
                                        <?php if ( ! empty( $eb_icon ) ) : ?>
                                            <div class="block-icon mb-3"><img src="<?php echo esc_url( $eb_icon ); ?>" alt="" style="max-height:48px;"></div>
                                        <?php endif; ?>
                                        <?php if ( ! empty( $eb_heading ) ) : ?>
                                            <h2><?php echo esc_html( $eb_heading ); ?></h2>
                                        <?php endif; ?>
                                        <?php echo wpautop( $eb_body ); ?>
                                    </div>
                                </div>
                            <?php elseif ( ! empty( $eb_image ) && 'right' === $eb_pos ) : ?>
                                <div class="content-with-image" data-aos="fade-up">
                                    <div class="text-block" data-aos="fade-up">
                                        <?php if ( ! empty( $eb_icon ) ) : ?>
                                            <div class="block-icon mb-3"><img src="<?php echo esc_url( $eb_icon ); ?>" alt="" style="max-height:48px;"></div>
                                        <?php endif; ?>
                                        <?php if ( ! empty( $eb_heading ) ) : ?>
                                            <h2><?php echo esc_html( $eb_heading ); ?></h2>
                                        <?php endif; ?>
                                        <?php echo wpautop( $eb_body ); ?>
                                    </div>
                                    <div class="image-detail" data-aos="fade-up">
                                        <a href="<?php echo esc_url( $eb_image ); ?>" class="popup-image" title="<?php echo esc_attr( $eb_heading ); ?>">
                                            <img src="<?php echo esc_url( $eb_image ); ?>" alt="<?php echo esc_attr( $eb_heading ); ?>" style="cursor:pointer;">
                                        </a>
                                    </div>
                                </div>
                            <?php else : ?>
                                <div class="content-block" data-aos="fade-up">
                                    <?php if ( ! empty( $eb_icon ) ) : ?>
                                        <div class="block-icon mb-3"><img src="<?php echo esc_url( $eb_icon ); ?>" alt="" style="max-height:48px;"></div>
                                    <?php endif; ?>
                                    <?php if ( ! empty( $eb_heading ) ) : ?>
                                        <h2><?php echo esc_html( $eb_heading ); ?></h2>
                                    <?php endif; ?>
                                    <?php if ( ! empty( $eb_body ) ) : ?>
                                        <?php echo wpautop( $eb_body ); ?>
                                    <?php endif; ?>
                                    <?php if ( ! empty( $eb_image ) ) : ?>
                                        <div class="image-detail mt-4" data-aos="fade-up">
                                            <a href="<?php echo esc_url( $eb_image ); ?>" class="popup-image" title="<?php echo esc_attr( $eb_heading ); ?>">
                                                <img src="<?php echo esc_url( $eb_image ); ?>" alt="<?php echo esc_attr( $eb_heading ); ?>" style="width:100%; border-radius:8px; cursor:pointer;">
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-12 col-lg-12 col-xl-11 mx-auto"><div class="line"></div></div>
                <?php
                    endforeach;
                endif;
                ?>

                <!-- SEPARATE SECTION 1: DOCTOR BIO OVERVIEW -->
                <?php
                $bio = jajini_get_procedure_field( $slug, 'bio', '' );
                if ( is_array( $bio ) && ( ! empty( $bio['body'] ) || ! empty( $bio['title'] ) || ! empty( $bio['enabled'] ) ) ) :
                ?>
                <div class="col-12 col-lg-12 col-xl-11 mx-auto">
                    <div class="about-jajini" data-aos="fade-up">
                        <div class="bio-content" data-aos="fade-up">
                            <?php 
                            $bio_title_raw = $bio['title'] ?? 'About Ms Jajini Varghese MBBS MPhil PhD(Cantab) FRCS(Plast)';
                            if ( false !== strpos( $bio_title_raw, 'MBBS' ) ) {
                                $parts = explode( 'MBBS', $bio_title_raw, 2 );
                                $main_title = trim( $parts[0] );
                                $sub_credentials = 'MBBS' . $parts[1];
                                echo '<h2 style="margin-bottom: 20px !important;">' . esc_html( $main_title ) . '<span style="display:block; font-size: 18px !important; font-weight: 600 !important; color: #555555 !important; margin-top: 6px !important; font-family: \'Manrope\', sans-serif !important;">' . esc_html( $sub_credentials ) . '</span></h2>';
                            } else {
                                echo '<h2>' . esc_html( $bio_title_raw ) . '</h2>';
                            }
                            ?>
                            <?php echo wpautop( $bio['body'] ?? '' ); ?>

                            <div class="bio-btn-wrapper" style="margin-top: 25px;">
                                <?php
                                $r_btn_text = ! empty( $bio['btn_text'] ) ? $bio['btn_text'] : 'READ PATIENT REVIEWS HERE';
                                $r_btn_link = ! empty( $bio['btn_link'] ) ? $bio['btn_link'] : 'https://www.doctify.com/uk/specialist/jajini-varghese#reviews';
                                ?>
                                <a href="<?php echo esc_url( $r_btn_link ); ?>" target="_blank" rel="noopener noreferrer" class="btn-read-reviews">
                                    <span><?php echo esc_html( $r_btn_text ); ?></span>
                                    <span class="btn-arrow">&rarr;</span>
                                </a>
                            </div>
                        </div>
                        <?php if ( ! empty( $bio['image'] ) ) : ?>
                            <div class="bio-image" data-aos="fade-up">
                                <a href="<?php echo esc_url( $bio['image'] ); ?>" class="popup-image" title="Ms Jajini Varghese">
                                    <img src="<?php echo esc_url( $bio['image'] ); ?>" alt="Ms Jajini Varghese" style="cursor:pointer;">
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- SEPARATE SECTION 2: HIGHLIGHT FEATURE CARDS GRID (3 COLUMNS) -->
                <?php
                $feats = jajini_get_procedure_field( $slug, 'features', '' );
                if ( is_array( $feats ) && ( ! empty( $feats['items'] ) || ! empty( $feats['enabled'] ) ) ) :
                ?>
                <div class="col-12 col-lg-12 col-xl-11 mx-auto feature-cards-section">
                    <div class="row g-4">
                        <?php foreach ( $feats['items'] as $fitem ) : ?>
                            <div class="col-12 col-sm-6 col-md-6 col-lg-4" data-aos="fade-up">
                                <div class="icon-item">
                                    <?php if ( ! empty( $fitem['icon'] ) ) : ?>
                                        <div class="icon"><img src="<?php echo esc_url( $fitem['icon'] ); ?>" alt=""></div>
                                    <?php endif; ?>
                                    <div class="text">
                                        <h4><?php echo esc_html( $fitem['title'] ); ?></h4>
                                        <p><?php echo esc_html( $fitem['body'] ); ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- FAQ SECTION -->
                <?php
                $faq_items    = jajini_get_procedure_faq_items( $slug );
                $faq_subtitle = jajini_get_procedure_field( $slug, 'faq', 'subtitle', 'benefits of our service' );
                $faq_title    = jajini_get_procedure_field( $slug, 'faq', 'title', 'Frequently Asked Question' );
                if ( ! empty( $faq_items ) ) :
                ?>
                <div class="col-12 d-flex flex-column align-items-center">
                    <div class="faq-block" data-aos="fade-up">
                        <!-- <?php if ( ! empty( $faq_subtitle ) ) : ?>
                            <span class="sub-title"><?php echo esc_html( $faq_subtitle ); ?></span>
                        <?php endif; ?> -->
                        <?php if ( ! empty( $faq_title ) ) : ?>
                            <h2 class="title"><?php echo esc_html( $faq_title ); ?></h2>
                        <?php endif; ?>
                        <div class="accordion" id="faqAccordion">
                            <?php foreach ( $faq_items as $index => $item ) : ?>
                                <div class="accordion-item">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button <?php echo $index === 0 ? '' : 'collapsed'; ?>" type="button" data-bs-target="#faq-Q<?php echo ( $index + 1 ); ?>" aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>" aria-controls="faq-Q<?php echo ( $index + 1 ); ?>">
                                            <?php echo esc_html( $item['question'] ); ?>
                                        </button>
                                    </h3>
                                    <div id="faq-Q<?php echo ( $index + 1 ); ?>" class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>">
                                        <div class="accordion-body">
                                            <?php
                                            $ans      = isset( $item['answer'] ) ? trim( $item['answer'] ) : '';
                                            $ans_html = wpautop( $ans );
                                            $ans_html = preg_replace( '/^(<p>\s*(&nbsp;)?\s*<\/p>\s*)+/i', '', $ans_html );
                                            echo $ans_html;
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <!-- CONTACT / CONSULTATION CTA SECTION -->
    <section class="container-fluid mainContent cta-section cta-sc-inner" data-aos="fade-up">
        <div class="cta-wrap">
            <div class="bg-img">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/images/cta-background.jpg' ); ?>" alt="footer background">
            </div>
            <div class="cta-content">
                <div class="meta-block">
                    <div class="section-title">
                        <h2 class="title">Ready to discuss<br>your options?</h2>
                    </div>
                    <p>Book a consultation with Ms Varghese to talk through your procedure,<br>tyour goals and what to expect, with clear, honest advice at every step.</p>
                    <a class="cta-btn" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><span>BOOK A CONSULTATION</span> <svg class="btn-arrow" width="8" height="11" viewBox="0 0 8 11" fill="currentColor"><polygon points="1,1 7,5.5 1,10" fill="currentColor"/></svg></a>
                </div>
                <div class="meta-connect">
                    <h3>Send us a message or give us a call. <br> we're eager to help however we can!</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Medical WebPage Schema for Search Engines (E-E-A-T) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "MedicalWebPage",
        "name": <?php echo json_encode( $label . ' in London' ); ?>,
        "description": <?php echo json_encode( ! empty( $hero_p1 ) ? $hero_p1 : $label ); ?>,
        "url": <?php echo json_encode( get_permalink() ); ?>,
        "dateModified": <?php echo json_encode( $last_updated_iso ); ?>,
        "lastReviewed": <?php echo json_encode( $last_updated_iso ); ?>,
        "author": {
            "@type": "Person",
            "name": "Ms Jajini Varghese",
            "jobTitle": "Consultant Oncoplastic Breast Surgeon",
            "url": <?php echo json_encode( home_url( '/about/' ) ); ?>
        },
        "reviewedBy": {
            "@type": "Person",
            "name": "Ms Jajini Varghese",
            "jobTitle": "Consultant Oncoplastic Breast Surgeon",
            "url": <?php echo json_encode( home_url( '/about/' ) ); ?>
        }
    }
    </script>
</main>

<?php get_footer(); ?>