<?php
/**
 * Template Name: Single Doctor
 * Template Post Type: doctor
 *
 * Clean, elegant profile page for Ms Jajini Susan Varghese
 * Matches site theme (about.php, single-procedure.php) with Manrope typography,
 * wide container layout, and interactive tabbed content.
 */

include get_template_directory() . '/header.php';
?>

<style>
/* ═══════════════════════════════════════════════════════════════════════════
   DOCTOR PROFILE STYLING (Matches Site Theme & Manrope Typography)
   ═══════════════════════════════════════════════════════════════════════════ */

:root {
    --doc-primary: #b06080;
    --doc-primary-hover: #964a68;
    --doc-primary-light: #fbf2f6;
    --doc-primary-border: #f0dde6;
    --doc-dark: #1f1b1d;
    --doc-text: #2f2a2d;
    --doc-muted: #6b6468;
    --doc-border: #ebdfe6;
    --doc-card-bg: #ffffff;
    --doc-bg-soft: #faf7f9;
    --doc-shadow: 0 6px 24px rgba(176, 96, 128, 0.06);
    --doc-shadow-hover: 0 12px 36px rgba(176, 96, 128, 0.12);
}

/* Force Manrope typography on all profile elements */
.doc-single-wrap,
.doc-single-wrap * {
    font-family: 'Manrope', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
}

.doc-single-wrap {
    background-color: #faf7f9;
    color: var(--doc-text);
    padding-bottom: 80px;
    min-height: 100vh;
    overflow-x: hidden;
}

/* ── Wide Container Matching other pages ── */
.doc-wide-container {
    max-width: 1680px;
    width: 100%;
    margin-left: auto;
    margin-right: auto;
    padding-left: 28px;
    padding-right: 28px;
    box-sizing: border-box;
}

@media (min-width: 1800px) {
    .doc-wide-container {
        max-width: 1720px;
    }
}

/* ── Breadcrumb Bar (Matches single-procedure.php) ── */
.doc-breadcrumb-bar {
    margin-top: 25px;
    background: #ffffff;
    border-bottom: 1px solid var(--doc-border);
    padding: 15px 0;
}

.doc-breadcrumb-bar .breadcrumb {
    margin: 0;
    padding: 0;
    list-style: none;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    font-size: 14px;
    font-weight: 500;
}

.doc-breadcrumb-bar .breadcrumb-item a {
    color: #444444;
    text-decoration: none;
    transition: color 0.2s ease;
}

.doc-breadcrumb-bar .breadcrumb-item a:hover {
    color: var(--doc-primary);
}

.doc-breadcrumb-bar .breadcrumb-item.active {
    color: var(--doc-primary);
    font-weight: 600;
}

.doc-breadcrumb-bar .breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    color: #999999;
    font-size: 16px;
    padding-right: 8px;
}

/* ═══════════════════════════════════════════════════════════════════════════
   1. PROFILE HEADER / OVERVIEW CARD
   ═══════════════════════════════════════════════════════════════════════════ */
.doc-hero-wrap {
    padding: 36px 0 24px;
}

.doc-profile-card {
    background: var(--doc-card-bg);
    border: 1px solid var(--doc-border);
    border-radius: 20px;
    box-shadow: var(--doc-shadow);
    padding: 42px;
}

.doc-profile-grid {
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 48px;
    align-items: start;
}

/* Left: Portrait Showcase & Actions */
.doc-avatar-pane {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.doc-avatar-frame {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    background: var(--doc-bg-soft);
    border: 1px solid var(--doc-border);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
}

.doc-avatar-img {
    width: 100%;
    height: 380px;
    object-fit: cover;
    object-position: top center;
    display: block;
}

.doc-gmc-badge {
    position: absolute;
    bottom: 14px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(31, 27, 29, 0.92);
    backdrop-filter: blur(8px);
    color: #ffffff;
    font-size: 12px;
    font-weight: 600;
    padding: 6px 16px;
    border-radius: 50px;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    letter-spacing: 0.02em;
}

.doc-gmc-badge i {
    color: #2ecc71;
    font-size: 11px;
}

.doc-avatar-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.doc-btn-primary {
    background: var(--doc-primary);
    color: #ffffff !important;
    font-size: 15px;
    font-weight: 700;
    padding: 13px 22px;
    border-radius: 10px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.25s ease;
    box-shadow: 0 4px 14px rgba(176, 96, 128, 0.28);
}

.doc-btn-primary:hover {
    background: var(--doc-primary-hover);
    color: #ffffff !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(176, 96, 128, 0.38);
}

.doc-btn-secondary {
    background: #ffffff;
    color: var(--doc-text) !important;
    border: 1px solid var(--doc-border);
    font-size: 14px;
    font-weight: 600;
    padding: 12px 20px;
    border-radius: 10px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s ease;
}

.doc-btn-secondary:hover {
    border-color: var(--doc-primary);
    color: var(--doc-primary) !important;
    background: var(--doc-primary-light);
}

.doc-rating-callout {
    background: #fffdf7;
    border: 1px solid #faeecd;
    border-radius: 10px;
    padding: 10px 14px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.doc-rating-stars {
    color: #f5a623;
    font-size: 13px;
    display: flex;
    gap: 2px;
}

.doc-rating-text {
    font-size: 12px;
    font-weight: 600;
    color: #5d4a1f;
    line-height: 1.3;
}

/* Right: Bio & Profile Dossier */
.doc-info-pane {
    display: flex;
    flex-direction: column;
}

.doc-specialty-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--doc-primary-light);
    color: var(--doc-primary);
    font-size: 12.5px;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    padding: 5px 14px;
    border-radius: 50px;
    border: 1px solid var(--doc-primary-border);
    align-self: flex-start;
    margin-bottom: 12px;
}

.doc-profile-title {
    font-size: 38px !important;
    font-weight: 800 !important;
    line-height: 1.2 !important;
    color: var(--doc-dark) !important;
    margin: 0 0 10px !important;
    letter-spacing: -0.01em;
}

.doc-degrees-row {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 18px;
}

.doc-degree-pill {
    background: var(--doc-bg-soft);
    border: 1px solid var(--doc-border);
    color: var(--doc-text);
    font-size: 13px;
    font-weight: 600;
    padding: 4px 12px;
    border-radius: 6px;
}

.doc-roles-strip {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 20px;
    padding-bottom: 18px;
    border-bottom: 1px solid var(--doc-border);
}

.doc-role-line {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14.5px;
    color: #4a4347;
    font-weight: 600;
}

.doc-role-line i {
    color: var(--doc-primary);
    font-size: 14px;
    width: 18px;
    text-align: center;
}

.doc-overview-desc {
    font-size: 15.5px;
    line-height: 1.8;
    color: #494347;
    margin-bottom: 26px;
}

.doc-overview-desc p {
    margin-bottom: 12px;
    line-height: 1.8;
}

/* Quick Stats Bar */
.doc-stats-strip {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    background: var(--doc-bg-soft);
    border: 1px solid var(--doc-border);
    border-radius: 12px;
    padding: 16px 20px;
}

.doc-stat-item {
    text-align: center;
    padding: 4px 8px;
}

.doc-stat-item + .doc-stat-item {
    border-left: 1px solid var(--doc-border);
}

.doc-stat-number {
    font-size: 24px;
    font-weight: 800;
    color: var(--doc-primary);
    line-height: 1.2;
    margin-bottom: 3px;
}

.doc-stat-label {
    font-size: 12px;
    font-weight: 600;
    color: var(--doc-muted);
    line-height: 1.3;
}

/* ═══════════════════════════════════════════════════════════════════════════
   2. INTERACTIVE TAB PILLS BAR (NO OVERVIEW PILL)
   ═══════════════════════════════════════════════════════════════════════════ */
.doc-tabs-nav-bar {
    position: relative;
    background: #faf7f9;
    padding: 14px 0;
    margin: 10px 0 24px;
}

.doc-pills-container {
    background: #ffffff;
    border: 1px solid var(--doc-border);
    border-radius: 50px;
    padding: 6px 8px;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    gap: 6px;
    overflow-x: auto;
    scrollbar-width: none;
    -ms-overflow-style: none;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
}

.doc-pills-container::-webkit-scrollbar {
    display: none;
}

.doc-tab-pill {
    background: transparent;
    border: none;
    color: #5a5257;
    font-size: 14px;
    font-weight: 600;
    padding: 10px 20px;
    border-radius: 50px;
    cursor: pointer;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.22s ease;
    text-decoration: none;
}

.doc-tab-pill i {
    font-size: 13px;
    color: #8c8288;
    transition: color 0.22s ease;
}

.doc-tab-pill:hover {
    color: var(--doc-primary);
    background: var(--doc-primary-light);
}

.doc-tab-pill:hover i {
    color: var(--doc-primary);
}

.doc-tab-pill.active {
    background: var(--doc-primary) !important;
    color: #ffffff !important;
    box-shadow: 0 4px 14px rgba(176, 96, 128, 0.32);
}

.doc-tab-pill.active i {
    color: #ffffff !important;
}

/* ═══════════════════════════════════════════════════════════════════════════
   3. TAB CONTENT PANES (SWITCHES DYNAMICALLY PER PILL)
   ═══════════════════════════════════════════════════════════════════════════ */
.doc-tab-pane {
    display: none;
    animation: docFadeIn 0.32s ease forwards;
}

.doc-tab-pane.active {
    display: block;
}

@keyframes docFadeIn {
    from {
        opacity: 0;
        transform: translateY(6px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.doc-pane-card {
    background: var(--doc-card-bg);
    border: 1px solid var(--doc-border);
    border-radius: 20px;
    box-shadow: var(--doc-shadow);
    padding: 42px;
    margin-bottom: 30px;
}

.doc-pane-header {
    margin-bottom: 32px;
    border-bottom: 1px solid var(--doc-border);
    padding-bottom: 20px;
}

.doc-pane-tag {
    display: inline-block;
    color: var(--doc-primary);
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 6px;
}

.doc-pane-title {
    font-size: 28px !important;
    font-weight: 800 !important;
    color: var(--doc-dark) !important;
    margin: 0 0 6px !important;
    line-height: 1.25 !important;
}

.doc-pane-desc {
    font-size: 15px;
    color: var(--doc-muted);
    margin: 0;
    line-height: 1.6;
}

/* ── Timeline / Credentials List ── */
.doc-timeline-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.doc-timeline-item-card {
    background: #fdfbfe;
    border: 1px solid var(--doc-border);
    border-radius: 14px;
    padding: 18px 22px;
    display: flex;
    gap: 16px;
    align-items: center;
    transition: all 0.22s ease;
}

.doc-timeline-item-card:hover {
    border-color: var(--doc-primary);
    background: #ffffff;
    box-shadow: var(--doc-shadow);
    transform: translateY(-2px);
}

.doc-item-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    background: var(--doc-primary-light);
    color: var(--doc-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.doc-item-content {
    flex: 1;
}

.doc-item-title {
    font-size: 15.5px;
    font-weight: 600;
    color: var(--doc-dark);
    margin: 0;
    line-height: 1.4;
}

/* ── Areas of Expertise Grid ── */
.doc-skills-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
}

.doc-skill-card {
    background: #ffffff;
    border: 1px solid var(--doc-border);
    border-radius: 14px;
    padding: 18px 22px;
    display: flex;
    align-items: center;
    transition: all 0.22s ease;
}

.doc-skill-card:hover {
    border-color: var(--doc-primary);
    box-shadow: var(--doc-shadow);
    transform: translateY(-2px);
}

.doc-skill-head {
    display: flex;
    align-items: center;
    gap: 14px;
    width: 100%;
}

.doc-skill-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: var(--doc-primary-light);
    color: var(--doc-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}

.doc-skill-title {
    font-size: 15px;
    font-weight: 600;
    color: var(--doc-dark);
    margin: 0;
    line-height: 1.35;
}

/* ── Awards Cards & Academic Crest ── */
.doc-awards-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.doc-award-card {
    background: #fffdfb;
    border: 1px solid #f2e3d5;
    border-radius: 14px;
    padding: 18px 22px;
    display: flex;
    gap: 16px;
    align-items: center;
    transition: all 0.22s ease;
}

.doc-award-card:hover {
    border-color: #c5832a;
    background: #ffffff;
    box-shadow: var(--doc-shadow);
    transform: translateY(-2px);
}

.doc-award-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    background: #fbf1e8;
    color: #c5832a;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.doc-academic-banner {
    background: var(--doc-bg-soft);
    border: 1px solid var(--doc-border);
    border-radius: 14px;
    padding: 26px 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
}

.doc-academic-info h4 {
    font-size: 18px;
    font-weight: 700;
    color: var(--doc-dark);
    margin: 0 0 6px;
}

.doc-academic-info p {
    font-size: 14px;
    color: var(--doc-muted);
    margin: 0;
    line-height: 1.55;
    max-width: 780px;
}

.doc-academic-links {
    display: flex;
    gap: 10px;
    flex-shrink: 0;
}

.doc-pub-btn {
    background: #ffffff;
    border: 1px solid var(--doc-border);
    color: var(--doc-text) !important;
    font-size: 13.5px;
    font-weight: 600;
    padding: 9px 18px;
    border-radius: 50px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    transition: all 0.2s ease;
}

.doc-pub-btn:hover {
    border-color: var(--doc-primary);
    color: var(--doc-primary) !important;
    background: var(--doc-primary-light);
}

/* ── Treatments Performed Grid ── */
.doc-treatments-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
}

.doc-proc-card {
    background: #ffffff;
    border: 1px solid var(--doc-border);
    border-radius: 12px;
    padding: 20px 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    transition: all 0.22s ease;
    text-decoration: none;
    color: var(--doc-dark);
}

.doc-proc-card:hover {
    border-color: var(--doc-primary);
    box-shadow: 0 6px 20px rgba(176, 96, 128, 0.10);
    transform: translateY(-2px);
    color: var(--doc-primary);
}

.doc-proc-left {
    display: flex;
    align-items: center;
    gap: 14px;
}

.doc-proc-ico {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    background: var(--doc-primary-light);
    color: var(--doc-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
    padding: 7px;
    box-sizing: border-box;
    transition: all 0.22s ease;
}

.doc-proc-icon-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
    transition: transform 0.22s ease;
}

.doc-proc-card:hover .doc-proc-ico {
    background: #f7e6ec;
}

.doc-proc-card:hover .doc-proc-icon-img {
    transform: scale(1.08);
}

.doc-proc-name {
    font-size: 15px;
    font-weight: 700;
    margin: 0;
    line-height: 1.35;
}

.doc-proc-arrow {
    color: #bbb0b7;
    font-size: 13px;
    transition: transform 0.2s ease, color 0.2s ease;
}

.doc-proc-card:hover .doc-proc-arrow {
    color: var(--doc-primary);
    transform: translateX(4px);
}

/* ── Articles & Blogs Slider & Cards ── */
.doc-blogs-slider-wrap {
    position: relative;
    padding: 6px 0 25px 0;
}

.doc-blogs-swiper {
    width: 100%;
    overflow: hidden;
    padding: 6px 4px 18px 4px;
}

.doc-blogs-swiper .swiper-wrapper {
    display: flex;
    align-items: stretch;
}

.doc-blogs-swiper .swiper-slide {
    height: auto;
    display: flex;
    box-sizing: border-box;
}

.doc-blog-card {
    background: #ffffff;
    border: 1px solid var(--doc-border);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: var(--doc-shadow);
    display: flex;
    flex-direction: column;
    width: 100%;
    transition: all 0.25s ease;
}

.doc-blog-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--doc-shadow-hover);
    border-color: var(--doc-primary-border);
}

.doc-blog-img-link {
    display: block;
    width: 100%;
    height: 235px;
    background: #fbf7f9;
    overflow: hidden;
    position: relative;
}

.doc-blog-thumb {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
    transition: transform 0.4s ease;
    display: block;
}

.doc-blog-card:hover .doc-blog-thumb {
    transform: scale(1.04);
}

.doc-blog-readtime {
    position: absolute;
    bottom: 12px;
    right: 12px;
    background: rgba(31, 27, 29, 0.85);
    backdrop-filter: blur(6px);
    color: #ffffff;
    font-size: 11.5px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 50px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    z-index: 2;
}

.doc-blog-body {
    padding: 22px 24px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.doc-blog-meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    font-size: 12.5px;
    color: #8c8288;
    font-weight: 600;
    margin-bottom: 10px;
}

.doc-blog-meta i {
    color: var(--doc-primary);
}

.doc-blog-title {
    font-size: 18px !important;
    font-weight: 700 !important;
    line-height: 1.35 !important;
    margin: 0 0 10px 0 !important;
}

.doc-blog-title a {
    color: var(--doc-dark) !important;
    text-decoration: none !important;
    transition: color 0.2s ease;
}

.doc-blog-title a:hover {
    color: var(--doc-primary) !important;
}

.doc-blog-excerpt {
    font-size: 14px;
    color: var(--doc-muted);
    line-height: 1.6;
    margin: 0 0 16px 0;
    display: -webkit-box;
    -webkit-line-clamp: 4;
    line-clamp: 4;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
}

.doc-blog-cta {
    font-size: 14px;
    font-weight: 700;
    color: var(--doc-primary) !important;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: gap 0.2s ease;
    margin-top: auto;
    padding-top: 6px;
}

.doc-blog-cta:hover {
    gap: 9px;
    color: var(--doc-primary-hover) !important;
}

/* Slider navigation arrows & pagination */
.doc-slider-arrow {
    position: absolute;
    top: calc(50% - 24px);
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #ffffff;
    border: 1px solid var(--doc-border);
    color: var(--doc-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
    transition: all 0.2s ease;
    z-index: 10;
}

.doc-slider-prev {
    left: -20px;
}

.doc-slider-next {
    right: -20px;
}

.doc-slider-arrow:hover {
    background: var(--doc-primary);
    border-color: var(--doc-primary);
    color: #ffffff;
    transform: scale(1.08);
}

.doc-slider-arrow.swiper-button-disabled {
    opacity: 0;
    pointer-events: none;
}

.doc-slider-pagination {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 14px;
}

.doc-slider-pagination .swiper-pagination-bullet {
    width: 8px;
    height: 8px;
    background: #d8cdd4;
    opacity: 1;
    border-radius: 50px;
    transition: all 0.25s ease;
    cursor: pointer;
}

.doc-slider-pagination .swiper-pagination-bullet-active {
    width: 24px;
    background: var(--doc-primary) !important;
}

/* ═══════════════════════════════════════════════════════════════════════════
   4. BOTTOM CONSULTATION CTA BANNER
   ═══════════════════════════════════════════════════════════════════════════ */
.doc-cta-banner {
    background: linear-gradient(135deg, #2b1d25 0%, #422637 60%, #4e293f 100%);
    border-radius: 20px;
    padding: 44px 50px;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 36px;
    box-shadow: 0 16px 40px rgba(43, 29, 37, 0.25);
    margin-top: 10px;
}

.doc-cta-left h3 {
    font-size: 30px !important;
    font-weight: 800 !important;
    color: #ffffff !important;
    margin: 0 0 8px !important;
    line-height: 1.25 !important;
}

.doc-cta-left p {
    font-size: 15px;
    color: #e5d7df;
    margin: 0;
    max-width: 680px;
    line-height: 1.65;
}

.doc-cta-btns {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
}

.doc-cta-btn-primary {
    background: var(--doc-primary);
    color: #ffffff !important;
    font-size: 15px;
    font-weight: 700;
    padding: 13px 26px;
    border-radius: 10px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.25s ease;
    box-shadow: 0 4px 16px rgba(176, 96, 128, 0.4);
}

.doc-cta-btn-primary:hover {
    background: var(--doc-primary-hover);
    color: #ffffff !important;
    transform: translateY(-2px);
}

.doc-cta-btn-secondary {
    background: transparent;
    color: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.35);
    font-size: 14.5px;
    font-weight: 600;
    padding: 12px 22px;
    border-radius: 10px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
}

.doc-cta-btn-secondary i {
    font-size: 14px;
    display: inline-block;
}

.doc-cta-btn-secondary i.fa-phone-alt,
.doc-cta-btn-secondary i.fa-flip-horizontal {
    display: inline-block !important;
    transform: scaleX(-1) !important;
    -webkit-transform: scaleX(-1) !important;
}

.doc-cta-btn-secondary:hover {
    background: rgba(255, 255, 255, 0.12);
    border-color: #ffffff;
    color: #ffffff !important;
}

/* ═══════════════════════════════════════════════════════════════════════════
   5. RESPONSIVE MEDIA QUERIES (COMPREHENSIVE MOBILE OPTIMIZATION)
   ═══════════════════════════════════════════════════════════════════════════ */
@media (max-width: 1199.98px) {
    .doc-profile-grid {
        grid-template-columns: 280px 1fr;
        gap: 36px;
    }
    .doc-avatar-img {
        height: 340px;
    }
    .doc-skills-grid,
    .doc-treatments-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .doc-stats-strip {
        grid-template-columns: repeat(2, 1fr);
    }
    .doc-stat-item + .doc-stat-item {
        border-left: none;
    }
    .doc-stat-item:nth-child(even) {
        border-left: 1px solid var(--doc-border);
    }
    .doc-stat-item:nth-child(n+3) {
        border-top: 1px solid var(--doc-border);
        padding-top: 12px;
    }
}

@media (max-width: 991.98px) {
    .doc-profile-grid {
        grid-template-columns: 1fr;
        gap: 28px;
    }
    .doc-avatar-pane {
        max-width: 300px;
        margin: 0 auto;
        text-align: center;
    }
    .doc-profile-card {
        padding: 32px 24px;
    }
    .doc-pane-card {
        padding: 32px 24px;
    }
    .doc-timeline-grid,
    .doc-awards-grid {
        grid-template-columns: 1fr;
    }
    .doc-academic-banner {
        flex-direction: column;
        align-items: flex-start;
    }
    .doc-cta-banner {
        flex-direction: column;
        text-align: center;
        padding: 36px 24px;
    }
    .doc-cta-left p {
        margin: 0 auto;
    }
    .doc-cta-btns {
        width: 100%;
        flex-direction: column;
    }
    .doc-cta-btn-primary,
    .doc-cta-btn-secondary {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 767.98px) {
    .doc-wide-container {
        padding-left: 16px !important;
        padding-right: 16px !important;
    }
    .doc-single-wrap {
        padding-bottom: 50px;
    }
    .doc-breadcrumb-bar {
        padding: 14px 0;
        margin-bottom: 16px;
    }
    .doc-breadcrumb-bar .breadcrumb {
        font-size: 13px;
        flex-wrap: wrap;
    }
    .doc-profile-card {
        padding: 22px 16px;
        border-radius: 16px;
    }
    .doc-avatar-pane {
        max-width: 250px;
        margin: 0 auto 16px auto;
    }
    .doc-avatar-img {
        height: 280px;
        border-radius: 14px;
    }
    .doc-avatar-actions {
        flex-direction: column;
        gap: 10px;
        width: 100%;
        margin-bottom: 12px;
    }
    .doc-btn-primary,
    .doc-btn-secondary {
        width: 100%;
        justify-content: center;
        padding: 11px 16px;
        font-size: 13.5px;
    }
    .doc-specialty-tag {
        font-size: 11px;
        padding: 4px 12px;
        margin-bottom: 8px;
    }
    .doc-profile-title {
        font-size: 26px !important;
        line-height: 1.25 !important;
        margin: 0 0 8px !important;
    }
    .doc-role-sub {
        font-size: 13.5px;
        margin-bottom: 14px;
    }
    .doc-bio-lead {
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 18px;
    }
    .doc-badges-row {
        gap: 6px;
        margin-bottom: 18px;
    }
    .doc-spec-badge {
        font-size: 11px;
        padding: 5px 10px;
    }
    .doc-stats-strip {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        padding: 14px 12px;
        border-radius: 12px;
    }
    .doc-stat-item + .doc-stat-item {
        border-left: none;
    }
    .doc-stat-item:nth-child(even) {
        border-left: 1px solid var(--doc-border);
    }
    .doc-stat-val {
        font-size: 18px !important;
        margin-bottom: 2px;
    }
    .doc-stat-lbl {
        font-size: 11px !important;
    }
    .doc-tabs-bar-wrap {
        margin: 20px 0 16px 0;
    }
    .doc-pills-container {
        border-radius: 50px;
        padding: 5px 6px;
        gap: 4px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .doc-tab-pill {
        padding: 7px 13px;
        font-size: 12px;
        gap: 5px;
    }
    .doc-pane-card {
        padding: 20px 15px;
        border-radius: 16px;
        margin-bottom: 20px;
    }
    .doc-pane-header {
        margin-bottom: 18px;
        padding-bottom: 12px;
    }
    .doc-pane-tag {
        font-size: 11px;
    }
    .doc-pane-title {
        font-size: 20px !important;
        line-height: 1.3 !important;
    }
    .doc-pane-desc {
        font-size: 13px;
        line-height: 1.5;
    }
    .doc-skills-grid,
    .doc-treatments-grid {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    .doc-timeline-grid,
    .doc-awards-grid {
        gap: 10px;
    }
    .doc-timeline-item-card,
    .doc-skill-card,
    .doc-award-card,
    .doc-proc-card {
        padding: 13px 14px;
        border-radius: 12px;
    }
    .doc-item-title,
    .doc-skill-title,
    .doc-proc-name {
        font-size: 14px;
        line-height: 1.35;
    }
    .doc-item-icon,
    .doc-award-icon {
        width: 38px;
        height: 38px;
        font-size: 15px;
    }
    .doc-proc-ico {
        width: 38px;
        height: 38px;
        padding: 6px;
    }
    .doc-blog-img-link {
        height: 190px;
    }
    .doc-blog-body {
        padding: 16px 14px;
    }
    .doc-blog-title {
        font-size: 16px !important;
    }
    .doc-blog-excerpt {
        font-size: 13px;
        margin-bottom: 14px;
    }
    .doc-slider-arrow {
        display: none !important;
    }
    .doc-cta-banner {
        padding: 26px 16px;
        border-radius: 16px;
        gap: 18px;
    }
    .doc-cta-left h3 {
        font-size: 20px !important;
        line-height: 1.3 !important;
    }
    .doc-cta-left p {
        font-size: 13.5px;
        line-height: 1.5;
    }
    .doc-cta-btns {
        flex-direction: column;
        width: 100%;
        gap: 10px;
    }
    .doc-cta-btn-primary,
    .doc-cta-btn-secondary {
        width: 100%;
        justify-content: center;
        padding: 12px 16px;
        font-size: 13.5px;
    }
}

@media (max-width: 480px) {
    .doc-stats-strip {
        grid-template-columns: 1fr;
    }
    .doc-stat-item:nth-child(even) {
        border-left: none;
        border-top: 1px solid var(--doc-border);
    }
}
</style>

<?php
if ( have_posts() ) : while ( have_posts() ) : the_post();
    $doctor_id = get_the_ID();
    $doc_data  = function_exists( 'jajini_get_doctor_data' ) ? jajini_get_doctor_data( $doctor_id ) : null;

    $doc_name       = ! empty( $doc_data['name'] ) ? $doc_data['name'] : 'Ms Jajini Susan Varghese';
    $doc_specialty  = ! empty( $doc_data['specialty'] ) ? $doc_data['specialty'] : 'Consultant Plastic & Breast Oncology Surgeon';
    $doc_photo      = ! empty( $doc_data['photo'] ) ? $doc_data['photo'] : get_template_directory_uri() . '/images/dr-jajini-susan-varghese.png';
    $doc_bio        = ! empty( $doc_data['bio'] ) ? $doc_data['bio'] : 'Dual-qualified in both plastic surgery and breast cancer surgery, Ms Jajini Susan Varghese combines oncological precision with reconstructive expertise to deliver highly personalised care. Based at The Women’s Health Centre, 27 Harley Street and Royal Free London Hospitals, she provides advanced surgical treatment focused on achieving the best possible clinical and aesthetic outcomes.';
    $doc_appt_url   = home_url( '/contact/' );
    $doc_education  = ! empty( $doc_data['education'] ) ? $doc_data['education'] : "MBBS – Prestigious Medical University\nMPhil & PhD in Breast Cancer Genetics – University of Cambridge\nFRCS (Plast) – Royal College of Surgeons of England\nSpecialist Training in Plastic Surgery – London Pan-Thames Rotation\nAesthetic Surgery Fellowship – San Antonio, Chile & Leading Centres in London & Paris\nSub-specialist Training in Breast Oncoplastic Surgery – Barts Health & Guy's and St Thomas' NHS Foundation Trusts";
    $doc_experience = ! empty( $doc_data['experience'] ) ? $doc_data['experience'] : "Consultant Plastic & Breast Oncology Surgeon – Royal Free London NHS Foundation Trust\nClinical Lead, Breast Surgery Services – Royal Free London NHS Trust\nAssociate Professor – University College London (UCL)\nNIHR Breast Surgery Lead (North London)\nSub-Module Lead, MSc in Burns, Plastic & Reconstructive Surgery\nSpecialist Practice at The Women’s Health Centre, 27 Harley Street, London";
    $doc_expertise  = ! empty( $doc_data['expertise'] ) ? $doc_data['expertise'] : "Oncoplastic Breast Surgery\nImmediate and Delayed Breast Reconstruction\nBreast Conserving Surgery & Partial Reconstruction\nBreast Reduction & Mastopexy (Breast Lift)\nFat Transfer or Lipomodelling\nChest Wall Perforator Flaps (CWPF / LICAP / LTAP / AICAP)\nBreast Asymmetry Correction & Revision Surgery\nRisk-Reducing Mastectomy & Reconstruction\nLiposuction and Liposculpting";
    $doc_awards     = ! empty( $doc_data['awards'] ) ? $doc_data['awards'] : "Outstanding Young Persons of the World Award (Medical Innovation)\nInternational Awards for Clinical Outcomes & Research in Breast Reconstruction\nFully Funded PhD Scholar in Breast Cancer Genetics – University of Cambridge\nChief Investigator – International Breast Genome Project\nFellow of the Royal College of Surgeons (FRCS Plast)\nAssociate Professor – UCL Division of Surgery and Interventional Science";
    $doc_treatments = ! empty( $doc_data['treatments'] ) ? $doc_data['treatments'] : "Breast Conserving Surgery & Oncoplastic Resection\nTherapeutic Mammoplasty\nImmediate & Delayed Breast Reconstruction\nBreast Reduction (Bilateral & Unilateral)\nMastopexy - Breast Lift\nFat Transfer or Lipomodelling\nChest Wall Perforator Flaps\nMastectomy and Reconstructive Options\nBreast Implant Removal\nImplant Exchange";
?>

<div class="doc-single-wrap">

    <!-- ── Breadcrumb Bar (Matches Theme Standards) ── -->
    <nav class="doc-breadcrumb-bar" aria-label="breadcrumb">
        <div class="doc-wide-container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo esc_html( $doc_name ); ?></li>
            </ol>
        </div>
    </nav>

    <!-- ═══════════════════════════════════════════════════════════════════════
         1. PROFILE HEADER CARD (Dossier & Overview)
         ═══════════════════════════════════════════════════════════════════════ -->
    <section class="doc-hero-wrap">
        <div class="doc-wide-container">
            <div class="doc-profile-card">
                <div class="doc-profile-grid">

                    <!-- Left: Portrait, GMC Badge & Action Buttons -->
                    <div class="doc-avatar-pane">
                        <div class="doc-avatar-frame">
                            <img src="<?php echo esc_url( $doc_photo ); ?>" alt="<?php echo esc_attr( $doc_name ); ?>" class="doc-avatar-img" />
                            <!-- <span class="doc-gmc-badge">
                                <i class="fas fa-check-circle"></i> GMC Certified Specialist
                            </span> -->
                        </div>

                        <div class="doc-avatar-actions">
                            <a href="<?php echo esc_url( $doc_appt_url ); ?>" class="doc-btn-primary">
                                <i class="far fa-calendar-check"></i> Book Consultation
                            </a>
                            <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="doc-btn-secondary">
                                <i class="far fa-envelope"></i> Enquire Clinic
                            </a>
                        </div>

                       
                    </div>

                    <!-- Right: Specialty, Title, Roles, Biography & Stats -->
                    <div class="doc-info-pane">
                        <span class="doc-specialty-tag">
                            <i class="fas fa-user-md"></i> <?php echo esc_html( $doc_specialty ); ?>
                        </span>

                        <h1 class="doc-profile-title"><?php echo esc_html( $doc_name ); ?></h1>

                        <!-- Degree Badges -->
                        <div class="doc-degrees-row">
                            <span class="doc-degree-pill">MBBS</span>
                            <span class="doc-degree-pill">MPhil</span>
                            <span class="doc-degree-pill">PhD (Cantab)</span>
                            <span class="doc-degree-pill">FRCS (Plast)</span>
                        </div>

                        <!-- Current Key Leadership Posts -->
                        <div class="doc-roles-strip">
                            <div class="doc-role-line">
                                <i class="fas fa-hospital"></i>
                                <span>Clinical Lead, Breast Surgery Services — Royal Free London NHS Trust</span>
                            </div>
                            <div class="doc-role-line">
                                <i class="fas fa-university"></i>
                                <span>Associate Professor — University College London (UCL)</span>
                            </div>
                            <div class="doc-role-line">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>The Women’s Health Centre, 27 Harley Street, London</span>
                            </div>
                        </div>

                        <!-- Overview Biography -->
                        <div class="doc-overview-desc">
                            <p><?php echo nl2br( esc_html( $doc_bio ) ); ?></p>
                        </div>

                        <!-- Key Clinical Highlights -->
                        <div class="doc-stats-strip">
                            <div class="doc-stat-item">
                                <div class="doc-stat-number">15+</div>
                                <div class="doc-stat-label">Years Surgical Experience</div>
                            </div>
                            <div class="doc-stat-item">
                                <div class="doc-stat-number">Dual</div>
                                <div class="doc-stat-label">Plastic &amp; Oncology Qualified</div>
                            </div>
                            <div class="doc-stat-item">
                                <div class="doc-stat-number">PhD</div>
                                <div class="doc-stat-label">Cambridge Breast Genetics</div>
                            </div>
                            <div class="doc-stat-item">
                                <div class="doc-stat-number">Lead</div>
                                <div class="doc-stat-label">Royal Free NHS Clinical Lead</div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════════════════════════════
         2. INTERACTIVE TAB PILLS BAR (NO "OVERVIEW" PILL)
         ═══════════════════════════════════════════════════════════════════════ -->
    <div class="doc-tabs-nav-bar" id="doc-tabs-anchor">
        <div class="doc-wide-container">
            <div class="doc-pills-container" role="tablist">
                <button type="button" class="doc-tab-pill active" data-tab="tab-education" role="tab" aria-selected="true" aria-controls="tab-education">
                    <i class="fas fa-graduation-cap"></i> Educational Details
                </button>
                <button type="button" class="doc-tab-pill" data-tab="tab-experience" role="tab" aria-selected="false" aria-controls="tab-experience">
                    <i class="fas fa-briefcase-medical"></i> Work Experience
                </button>
                <button type="button" class="doc-tab-pill" data-tab="tab-expertise" role="tab" aria-selected="false" aria-controls="tab-expertise">
                    <i class="fas fa-stethoscope"></i> Areas of Expertise
                </button>
                <button type="button" class="doc-tab-pill" data-tab="tab-awards" role="tab" aria-selected="false" aria-controls="tab-awards">
                    <i class="fas fa-award"></i> Awards &amp; Recognition
                </button>
                <button type="button" class="doc-tab-pill" data-tab="tab-treatments" role="tab" aria-selected="false" aria-controls="tab-treatments">
                    <i class="fas fa-heartbeat"></i> Treatments Performed
                </button>
                <button type="button" class="doc-tab-pill" data-tab="tab-articles" role="tab" aria-selected="false" aria-controls="tab-articles">
                    <i class="fas fa-newspaper"></i> Articles &amp; Other Blogs
                </button>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════════
         3. DYNAMIC TAB PANES (CONTENT CHANGES ACCORDING TO SELECTED PILL)
         ═══════════════════════════════════════════════════════════════════════ -->
    <div class="doc-tab-panes-wrap">
        <div class="doc-wide-container">

            <!-- ── TAB 1: EDUCATIONAL DETAILS ── -->
            <div class="doc-tab-pane active" id="tab-education" role="tabpanel" aria-labelledby="tab-education-btn">
                <div class="doc-pane-card">
                    <div class="doc-pane-header">
                        <span class="doc-pane-tag">Medical Qualifications</span>
                        <h2 class="doc-pane-title">Educational Details &amp; Fellowships</h2>
                        <p class="doc-pane-desc">Recognised formal medical qualifications, doctoral genetics research at the University of Cambridge, and advanced oncoplastic fellowships.</p>
                    </div>

                    <?php
                    $edu_items = array();
                    if ( ! empty( $doc_education ) ) {
                        $raw_edu_lines = array_filter( array_map( 'trim', explode( "\n", $doc_education ) ) );
                        $edu_icon_map  = array(
                            'mbbs'        => 'fas fa-user-md',
                            'doctor'      => 'fas fa-user-md',
                            'md'          => 'fas fa-user-md',
                            'phd'         => 'fas fa-dna',
                            'genetics'    => 'fas fa-dna',
                            'mphil'       => 'fas fa-dna',
                            'frcs'        => 'fas fa-award',
                            'fellow'      => 'fas fa-award',
                            'college'     => 'fas fa-award',
                            'training'    => 'fas fa-hospital-alt',
                            'rotation'    => 'fas fa-hospital-alt',
                            'hospital'    => 'fas fa-hospital-alt',
                            'aesthetic'   => 'fas fa-spa',
                            'fellowship'  => 'fas fa-spa',
                            'oncoplastic' => 'fas fa-shield-alt',
                            'surgery'     => 'fas fa-shield-alt',
                        );
                        foreach ( $raw_edu_lines as $eline ) {
                            $matched_icon = 'fas fa-graduation-cap';
                            $low = strtolower( $eline );
                            foreach ( $edu_icon_map as $kw => $ic ) {
                                if ( strpos( $low, $kw ) !== false ) {
                                    $matched_icon = $ic;
                                    break;
                                }
                            }
                            $edu_items[] = array(
                                'title' => $eline,
                                'icon'  => $matched_icon,
                            );
                        }
                    }
                    ?>

                    <div class="doc-timeline-grid">
                        <?php foreach ( $edu_items as $item ) : ?>
                            <div class="doc-timeline-item-card">
                                <div class="doc-item-icon"><i class="<?php echo esc_attr( $item['icon'] ); ?>"></i></div>
                                <div class="doc-item-content">
                                    <h3 class="doc-item-title"><?php echo esc_html( $item['title'] ); ?></h3>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- ── TAB 2: WORK EXPERIENCE ── -->
            <div class="doc-tab-pane" id="tab-experience" role="tabpanel">
                <div class="doc-pane-card">
                    <div class="doc-pane-header">
                        <span class="doc-pane-tag">Clinical Leadership</span>
                        <h2 class="doc-pane-title">Work Experience &amp; Appointments</h2>
                        <p class="doc-pane-desc">Senior NHS clinical leadership, academic positions at University College London, and private oncoplastic practice in Central London.</p>
                    </div>

                    <?php
                    $exp_items = array();
                    if ( ! empty( $doc_experience ) ) {
                        $raw_exp_lines = array_filter( array_map( 'trim', explode( "\n", $doc_experience ) ) );
                        $exp_icon_map  = array(
                            'consultant'    => 'fas fa-hospital-user',
                            'surgeon'       => 'fas fa-hospital-user',
                            'clinical lead' => 'fas fa-clipboard-check',
                            'lead'          => 'fas fa-clipboard-check',
                            'director'      => 'fas fa-clipboard-check',
                            'professor'     => 'fas fa-university',
                            'university'    => 'fas fa-university',
                            'ucl'           => 'fas fa-university',
                            'nihr'          => 'fas fa-microscope',
                            'research'      => 'fas fa-microscope',
                            'msc'           => 'fas fa-book-reader',
                            'module'        => 'fas fa-book-reader',
                            'lecturer'      => 'fas fa-book-reader',
                            'teaching'      => 'fas fa-book-reader',
                            'practice'      => 'fas fa-map-pin',
                            'harley'        => 'fas fa-map-pin',
                            'clinic'        => 'fas fa-map-pin',
                            'hospital'      => 'fas fa-hospital-alt',
                        );
                        foreach ( $raw_exp_lines as $xline ) {
                            $matched_icon = 'fas fa-briefcase-medical';
                            $low = strtolower( $xline );
                            foreach ( $exp_icon_map as $kw => $ic ) {
                                if ( strpos( $low, $kw ) !== false ) {
                                    $matched_icon = $ic;
                                    break;
                                }
                            }
                            $exp_items[] = array(
                                'title' => $xline,
                                'icon'  => $matched_icon,
                            );
                        }
                    }
                    ?>

                    <div class="doc-timeline-grid">
                        <?php foreach ( $exp_items as $item ) : ?>
                            <div class="doc-timeline-item-card">
                                <div class="doc-item-icon"><i class="<?php echo esc_attr( $item['icon'] ); ?>"></i></div>
                                <div class="doc-item-content">
                                    <h3 class="doc-item-title"><?php echo esc_html( $item['title'] ); ?></h3>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- ── TAB 3: AREAS OF EXPERTISE ── -->
            <div class="doc-tab-pane" id="tab-expertise" role="tabpanel">
                <div class="doc-pane-card">
                    <div class="doc-pane-header">
                        <span class="doc-pane-tag">Surgical Specialisms</span>
                        <h2 class="doc-pane-title">Areas of Clinical Specialism &amp; Expertise</h2>
                        <p class="doc-pane-desc">Specialized oncoplastic techniques combining complete cancer clearance with aesthetic reconstruction and symmetry preservation.</p>
                    </div>

                    <?php
                    $expertise_items = array();
                    if ( ! empty( $doc_expertise ) ) {
                        $raw_expertise_lines = array_filter( array_map( 'trim', explode( "\n", $doc_expertise ) ) );
                        $expertise_icon_map  = array(
                            'oncoplastic'    => 'fas fa-heartbeat',
                            'cancer'         => 'fas fa-heartbeat',
                            'reconstruction' => 'fas fa-hand-holding-medical',
                            'mammoplasty'    => 'fas fa-shield-alt',
                            'reduction'      => 'fas fa-compress-arrows-alt',
                            'mastopexy'      => 'fas fa-compress-arrows-alt',
                            'uplift'         => 'fas fa-compress-arrows-alt',
                            'lift'           => 'fas fa-compress-arrows-alt',
                            'fat transfer'   => 'fas fa-spa',
                            'lipomodelling'  => 'fas fa-spa',
                            'liposuction'    => 'fas fa-spa',
                            'perforator'     => 'fas fa-wave-square',
                            'flaps'          => 'fas fa-wave-square',
                            'cwpf'           => 'fas fa-wave-square',
                            'licap'          => 'fas fa-wave-square',
                            'mastectomy'     => 'fas fa-dna',
                            'risk'           => 'fas fa-dna',
                            'implant'        => 'fas fa-gem',
                            'revision'       => 'fas fa-gem',
                            'augmentation'   => 'fas fa-gem',
                            'asymmetry'      => 'fas fa-balance-scale',
                            'correction'     => 'fas fa-balance-scale',
                        );
                        foreach ( $raw_expertise_lines as $sline ) {
                            $matched_icon = 'fas fa-stethoscope';
                            $low = strtolower( $sline );
                            foreach ( $expertise_icon_map as $kw => $ic ) {
                                if ( strpos( $low, $kw ) !== false ) {
                                    $matched_icon = $ic;
                                    break;
                                }
                            }
                            $expertise_items[] = array(
                                'title' => $sline,
                                'icon'  => $matched_icon,
                            );
                        }
                    }
                    ?>

                    <div class="doc-skills-grid">
                        <?php foreach ( $expertise_items as $item ) : ?>
                            <div class="doc-skill-card">
                                <div class="doc-skill-head">
                                    <div class="doc-skill-icon"><i class="<?php echo esc_attr( $item['icon'] ); ?>"></i></div>
                                    <h3 class="doc-skill-title"><?php echo esc_html( $item['title'] ); ?></h3>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- ── TAB 4: AWARDS & RECOGNITION ── -->
            <div class="doc-tab-pane" id="tab-awards" role="tabpanel">
                <div class="doc-pane-card">
                    <div class="doc-pane-header">
                        <span class="doc-pane-tag">Honours &amp; Research</span>
                        <h2 class="doc-pane-title">Awards, Research &amp; Recognition</h2>
                        <p class="doc-pane-desc">International acclaim in medical innovation, genetics breakthroughs, and distinguished surgical fellowship honours.</p>
                    </div>

                    <?php
                    $awards_items = array();
                    if ( ! empty( $doc_awards ) ) {
                        $raw_award_lines = array_filter( array_map( 'trim', explode( "\n", $doc_awards ) ) );
                        foreach ( $raw_award_lines as $aline ) {
                            $awards_items[] = array(
                                'title' => $aline,
                            );
                        }
                    }
                    ?>

                    <div class="doc-awards-grid">
                        <?php foreach ( $awards_items as $item ) : ?>
                            <div class="doc-award-card">
                                <div class="doc-award-icon"><i class="fas fa-trophy"></i></div>
                                <div class="doc-item-content">
                                    <h3 class="doc-item-title"><?php echo esc_html( $item['title'] ); ?></h3>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Academic Crest & Publication Links -->
                    <!-- <div class="doc-academic-banner">
                        <div class="doc-academic-info">
                            <h4>Academic Publications &amp; Genomic Research</h4>
                            <p>Author of numerous peer-reviewed clinical articles published in top-tier medical oncology and plastic surgery journals. Explore Dr Jajini’s research indices:</p>
                        </div>
                        <div class="doc-academic-links">
                            <a href="https://pubmed.ncbi.nlm.nih.gov/?term=Jajini+Varghese" target="_blank" rel="noopener noreferrer" class="doc-pub-btn">
                                <i class="fas fa-book-medical" style="color: var(--doc-primary);"></i> PubMed
                            </a>
                            <a href="https://scholar.google.com/scholar?q=Jajini+Varghese" target="_blank" rel="noopener noreferrer" class="doc-pub-btn">
                                <i class="fas fa-graduation-cap" style="color: #4285f4;"></i> Scholar
                            </a>
                            <a href="https://orcid.org/" target="_blank" rel="noopener noreferrer" class="doc-pub-btn">
                                <i class="fas fa-id-badge" style="color: #a6ce39;"></i> ORCID
                            </a>
                        </div>
                    </div> -->
                </div>
            </div>

            <!-- ── TAB 5: TREATMENTS PERFORMED ── -->
            <div class="doc-tab-pane" id="tab-treatments" role="tabpanel">
                <div class="doc-pane-card">
                    <div class="doc-pane-header">
                        <span class="doc-pane-tag">Surgical Care</span>
                        <h2 class="doc-pane-title">Treatments Performed by <?php echo esc_html( $doc_name ); ?></h2>
                        <p class="doc-pane-desc">Specialized oncological, reconstructive, and cosmetic breast procedures performed with meticulous precision by Ms Jajini Susan Varghese.</p>
                    </div>

                    <?php
                    $all_procs = function_exists( 'jajini_get_all_procedures' ) ? jajini_get_all_procedures() : array();
                    
                    // Fallback to CPT procedures if needed
                    if ( empty( $all_procs ) ) {
                        $cpt_procs = get_posts( array(
                            'post_type'      => 'procedure',
                            'posts_per_page' => -1,
                            'post_status'    => 'publish',
                            'orderby'        => 'title',
                            'order'          => 'ASC',
                        ) );
                        foreach ( $cpt_procs as $cp ) {
                            $all_procs[ $cp->post_name ] = array(
                                'title' => $cp->post_title,
                                'slug'  => $cp->post_name,
                            );
                        }
                    }

                    // Default procedure icons map matching procedures.php
                    $default_proc_icons = array(
                        'therapeutic-mammoplasty'             => '/wp-content/uploads/2026/08/remove-2.png',
                        'breast-conserving-surgery-in-london' => '/wp-content/uploads/2026/08/mammography-1.png',
                        'mastectomy-and-reconstructive'       => '/wp-content/uploads/2026/08/mastectomy-2.png',
                        'chest-wall-perforator-flaps'         => '/wp-content/uploads/2026/08/breast-3.png',
                        'fat-transfer'                        => '/wp-content/uploads/2026/08/breast-augmentation-5.png',
                        'breast-augmentation'                 => '/wp-content/uploads/2026/08/breast-augmentation-4.png',
                        'breast-uplift'                       => '/wp-content/uploads/2026/08/lifting.png',
                        'breast-implant-removal'              => '/wp-content/uploads/2026/08/implant-removl.png',
                        'breast-reduction-surgery'            => '/wp-content/uploads/2026/08/breast-reduction-3.png',
                        'breast-implant-exchange'             => '/wp-content/uploads/2026/08/implant-2.png',
                    );

                    $proc_icon_map = array(
                        'mammoplasty'    => 'fas fa-shield-alt',
                        'conserving'     => 'fas fa-heartbeat',
                        'reconstruction' => 'fas fa-hand-holding-medical',
                        'reconstructive' => 'fas fa-hand-holding-medical',
                        'reduction'      => 'fas fa-compress-arrows-alt',
                        'mastopexy'      => 'fas fa-arrow-circle-up',
                        'uplift'         => 'fas fa-arrow-circle-up',
                        'fat-transfer'   => 'fas fa-spa',
                        'lipomodelling'  => 'fas fa-spa',
                        'perforator'     => 'fas fa-wave-square',
                        'flaps'          => 'fas fa-wave-square',
                        'mastectomy'     => 'fas fa-notes-medical',
                        'implant'        => 'fas fa-gem',
                        'augmentation'   => 'fas fa-gem',
                    );
                    ?>

                    <div class="doc-treatments-grid">
                        <?php foreach ( $all_procs as $p_slug => $proc_data ) : 
                            $p_title = ! empty( $proc_data['title'] ) ? $proc_data['title'] : ucwords( str_replace( '-', ' ', $p_slug ) );
                            $p_url   = function_exists( 'jajini_get_procedure_url' ) ? jajini_get_procedure_url( $p_slug ) : home_url( '/procedures/' . $p_slug . '/' );

                            // Fetch procedure icon from procedure data (same as procedures.php)
                            $p_icon = ! empty( $proc_data['icon'] ) ? $proc_data['icon'] : '';
                            if ( empty( $p_icon ) && isset( $default_proc_icons[ $p_slug ] ) ) {
                                $p_icon = home_url( $default_proc_icons[ $p_slug ] );
                            }

                            // Normalize URL for reliable loading on both local environment and production
                            $p_icon_url = '';
                            if ( ! empty( $p_icon ) ) {
                                $p_icon_url = $p_icon;
                                if ( strpos( $p_icon_url, '/wp-content/uploads/' ) !== false ) {
                                    $upload_dir = wp_upload_dir();
                                    $parts = explode( '/wp-content/uploads/', $p_icon_url );
                                    if ( isset( $parts[1] ) ) {
                                        $p_icon_url = trailingslashit( $upload_dir['baseurl'] ) . $parts[1];
                                    }
                                }
                            }

                            // Determine matched fallback fontawesome icon
                            $matched_icon = 'fas fa-hand-holding-medical';
                            $haystack = strtolower( $p_slug . ' ' . $p_title );
                            foreach ( $proc_icon_map as $needle => $icon_class ) {
                                if ( strpos( $haystack, $needle ) !== false ) {
                                    $matched_icon = $icon_class;
                                    break;
                                }
                            }
                        ?>
                            <a href="<?php echo esc_url( $p_url ); ?>" class="doc-proc-card">
                                <div class="doc-proc-left">
                                    <div class="doc-proc-ico">
                                        <?php if ( ! empty( $p_icon_url ) ) : ?>
                                            <img src="<?php echo esc_url( $p_icon_url ); ?>" alt="<?php echo esc_attr( $p_title ); ?>" class="doc-proc-icon-img" />
                                        <?php else : ?>
                                            <i class="<?php echo esc_attr( $matched_icon ); ?>"></i>
                                        <?php endif; ?>
                                    </div>
                                    <h4 class="doc-proc-name"><?php echo esc_html( $p_title ); ?></h4>
                                </div>
                                <i class="fas fa-chevron-right doc-proc-arrow"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- ── TAB 6: ARTICLES & OTHER BLOGS ── -->
            <div class="doc-tab-pane" id="tab-articles" role="tabpanel">
                <div class="doc-pane-card">
                    <div class="doc-pane-header">
                        <span class="doc-pane-tag">Medical Insights</span>
                        <h2 class="doc-pane-title">Articles &amp; Other Blogs</h2>
                        <p class="doc-pane-desc">Expert patient guides, surgical insights, and clinical recovery advice authored or medically reviewed by <?php echo esc_html( $doc_name ); ?>.</p>
                    </div>

                    <?php
                    $doc_blogs_query = new WP_Query( array(
                        'post_type'      => 'blog',
                        'posts_per_page' => -1,
                        'post_status'    => 'publish',
                        'meta_query'     => array(
                            array(
                                'key'     => '_blog_doctor_id',
                                'value'   => $doctor_id,
                                'compare' => '=',
                            ),
                        ),
                    ) );

                    $found_blog_ids = array();
                    $blog_posts_to_show = array();

                    if ( $doc_blogs_query->have_posts() ) {
                        while ( $doc_blogs_query->have_posts() ) {
                            $doc_blogs_query->the_post();
                            $found_blog_ids[] = get_the_ID();
                            $blog_posts_to_show[] = get_post();
                        }
                        wp_reset_postdata();
                    }

                    // Backfill with other published blogs so there are at least 3-6 cards available
                    $backfill_query = new WP_Query( array(
                        'post_type'      => 'blog',
                        'posts_per_page' => 12,
                        'post_status'    => 'publish',
                        'post__not_in'   => $found_blog_ids,
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    ) );

                    if ( $backfill_query->have_posts() ) {
                        while ( $backfill_query->have_posts() ) {
                            $backfill_query->the_post();
                            if ( stripos( get_the_title(), 'hello world' ) !== false ) {
                                continue;
                            }
                            $blog_posts_to_show[] = get_post();
                        }
                        wp_reset_postdata();
                    }

                    $total_blog_cards = count( $blog_posts_to_show );

                    if ( ! empty( $blog_posts_to_show ) ) :
                    ?>
                    <div class="doc-blogs-slider-wrap">
                        <div class="swiper doc-blogs-swiper">
                            <div class="swiper-wrapper">
                                <?php foreach ( $blog_posts_to_show as $b_post ) : 
                                    $b_id = $b_post->ID;
                                    
                                    $b_title = get_post_meta( $b_id, '_blog_card_title', true );
                                    if ( empty( $b_title ) ) $b_title = get_the_title( $b_id );

                                    $b_date = get_post_meta( $b_id, '_blog_card_date', true );
                                    if ( empty( $b_date ) ) $b_date = get_the_date( 'F j, Y', $b_id );

                                    $b_author = get_post_meta( $b_id, '_blog_card_author', true );
                                    if ( empty( $b_author ) ) $b_author = $doc_name;

                                    $b_read = get_post_meta( $b_id, '_blog_card_read_time', true );
                                    if ( empty( $b_read ) ) {
                                        $b_cnt = get_post_field( 'post_content', $b_id );
                                        $b_wc = str_word_count( strip_tags( $b_cnt ) );
                                        $b_read = ceil( $b_wc / 200 );
                                        if ( $b_read < 1 ) $b_read = 3;
                                    }

                                    $b_image = get_post_meta( $b_id, '_blog_card_image', true );
                                    if ( empty( $b_image ) ) {
                                        $b_image = get_the_post_thumbnail_url( $b_id, 'medium_large' );
                                        $b_ext = get_post_meta( $b_id, '_thumbnail_ext_url', true );
                                        if ( ! $b_image && ! empty( $b_ext ) ) $b_image = $b_ext;
                                    }
                                    if ( empty( $b_image ) ) {
                                        $b_image = get_template_directory_uri() . '/images/conditions/dense-breasts.webp';
                                    }

                                    $b_desc = get_post_meta( $b_id, '_blog_card_description', true );
                                    if ( empty( $b_desc ) ) {
                                        $b_desc_raw = get_post_meta( $b_id, '_blog_main_description', true );
                                        if ( empty( $b_desc_raw ) ) $b_desc_raw = get_post_field( 'post_content', $b_id );
                                        $b_desc = wp_trim_words( strip_tags( $b_desc_raw ), 32, '...' );
                                    }

                                    $b_link = get_permalink( $b_id );
                                ?>
                                <div class="swiper-slide">
                                    <article class="doc-blog-card">
                                        <a href="<?php echo esc_url( $b_link ); ?>" class="doc-blog-img-link">
                                            <img src="<?php echo esc_url( $b_image ); ?>" alt="<?php echo esc_attr( $b_title ); ?>" class="doc-blog-thumb" loading="lazy" />
                                            <span class="doc-blog-readtime"><i class="far fa-clock"></i> <?php echo esc_html( $b_read ); ?> min</span>
                                        </a>
                                        <div class="doc-blog-body">
                                            <div class="doc-blog-meta">
                                                <span><i class="far fa-user"></i> <?php echo esc_html( $b_author ); ?></span>
                                                <span><i class="far fa-calendar-alt"></i> <?php echo esc_html( $b_date ); ?></span>
                                            </div>
                                            <h3 class="doc-blog-title">
                                                <a href="<?php echo esc_url( $b_link ); ?>"><?php echo esc_html( $b_title ); ?></a>
                                            </h3>
                                            <p class="doc-blog-excerpt"><?php echo esc_html( $b_desc ); ?></p>
                                            <a href="<?php echo esc_url( $b_link ); ?>" class="doc-blog-cta">
                                                Read Full Article <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </div>
                                    </article>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <?php if ( $total_blog_cards > 3 ) : ?>
                            <button type="button" class="doc-slider-arrow doc-slider-prev" aria-label="Previous Slide">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button type="button" class="doc-slider-arrow doc-slider-next" aria-label="Next Slide">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                            <div class="doc-slider-pagination"></div>
                        <?php endif; ?>
                    </div>
                    <?php else : ?>
                        <p class="text-muted">No published articles found at this time.</p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════════
         4. BOTTOM CONSULTATION CTA BANNER
         ═══════════════════════════════════════════════════════════════════════ -->
    <section class="doc-bottom-cta-wrap">
        <div class="doc-wide-container">
            <div class="doc-cta-banner">
                <div class="doc-cta-left">
                    <h3>Schedule a Consultation with <?php echo esc_html( $doc_name ); ?></h3>
                    <p>Offering discreet, personalized consultations in Harley Street and North London for breast cancer surgery, oncoplastic reconstruction, and aesthetic breast procedures.</p>
                </div>
                <div class="doc-cta-btns">
                    <a href="<?php echo esc_url( $doc_appt_url ); ?>" class="doc-cta-btn-primary">
                        <i class="far fa-calendar-check"></i> Book Consultation
                    </a>
                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="doc-cta-btn-secondary">
                        <i class="fas fa-phone-alt fa-flip-horizontal" style="display: inline-block; transform: scaleX(-1); -webkit-transform: scaleX(-1);"></i> Contact Clinic
                    </a>
                </div>
            </div>
        </div>
    </section>

</div><!-- /.doc-single-wrap -->

<script data-no-optimize="1">
document.addEventListener('DOMContentLoaded', function() {
    var tabPills = document.querySelectorAll('.doc-tab-pill');
    var tabPanes = document.querySelectorAll('.doc-tab-pane');
    var tabsAnchor = document.getElementById('doc-tabs-anchor');

    function activateTab(tabId, shouldScroll) {
        if (!tabId) return;

        var targetPane = document.getElementById(tabId);
        if (!targetPane) return;

        // Update pills
        tabPills.forEach(function(pill) {
            if (pill.getAttribute('data-tab') === tabId) {
                pill.classList.add('active');
                pill.setAttribute('aria-selected', 'true');
            } else {
                pill.classList.remove('active');
                pill.setAttribute('aria-selected', 'false');
            }
        });

        // Update panes
        tabPanes.forEach(function(pane) {
            if (pane.id === tabId) {
                pane.classList.add('active');
            } else {
                pane.classList.remove('active');
            }
        });

        // Trigger Swiper layout recalculation when articles tab becomes visible
        if (tabId === 'tab-articles') {
            setTimeout(function() {
                if (window.docBlogsSwiper) {
                    window.docBlogsSwiper.update();
                } else {
                    initDocBlogsSwiper();
                }
            }, 60);
        }

        // Smooth scroll if clicked while scrolled far down
        if (shouldScroll && tabsAnchor) {
            var anchorRect = tabsAnchor.getBoundingClientRect();
            if (anchorRect.top < 0) {
                var offset = 90;
                var targetTop = window.pageYOffset + anchorRect.top - offset;
                window.scrollTo({
                    top: targetTop,
                    behavior: 'smooth'
                });
            }
        }
    }

    // Attach click listeners to pills
    tabPills.forEach(function(pill) {
        pill.addEventListener('click', function(e) {
            e.preventDefault();
            var tabId = this.getAttribute('data-tab');
            activateTab(tabId, true);

            // Update URL hash without page jump
            if (history.pushState) {
                history.pushState(null, null, '#' + tabId);
            } else {
                location.hash = '#' + tabId;
            }
        });
    });

    // Check if initial URL has a valid tab hash
    if (window.location.hash) {
        var hashId = window.location.hash.replace('#', '');
        var matchingPane = document.getElementById(hashId);
        if (matchingPane) {
            activateTab(hashId, false);
        }
    }

    // ── Swiper Slider Initialization for Articles & Blogs ──
    function initDocBlogsSwiper() {
        if (typeof Swiper === 'undefined') return;
        var swiperEl = document.querySelector('.doc-blogs-swiper');
        if (!swiperEl || swiperEl.swiper) return;

        window.docBlogsSwiper = new Swiper('.doc-blogs-swiper', {
            slidesPerView: 1,
            spaceBetween: 18,
            watchOverflow: true,
            observer: true,
            observeParents: true,
            grabCursor: true,
            navigation: {
                nextEl: '.doc-slider-next',
                prevEl: '.doc-slider-prev',
            },
            pagination: {
                el: '.doc-slider-pagination',
                clickable: true,
            },
            breakpoints: {
                576: {
                    slidesPerView: 2,
                    spaceBetween: 20,
                },
                992: {
                    slidesPerView: 3,
                    spaceBetween: 26,
                }
            }
        });
    }

    initDocBlogsSwiper();
    window.addEventListener('load', initDocBlogsSwiper);
});
</script>

<?php endwhile; endif; ?>

<?php
include get_template_directory() . '/footer.php';
