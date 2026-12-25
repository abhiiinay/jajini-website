<?php
/**
 * Template Name: Procedures
 */

include get_template_directory() . '/header.php';

$all_categories = jajini_get_all_procedure_categories();
$all_procedures = jajini_get_all_procedures();
?>

<style>
.procedure-hero-section {
    background-color: #fbf8f5 !important;
    padding: 70px 0 65px 0 !important;
    position: relative;
    overflow: hidden;
    border-bottom: 1px solid #f0ebe4;
    margin-bottom: 40px !important;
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
    margin-bottom: 16px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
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
}

.procedure-hero-desc,
.procedure-hero-desc p,
.procedure-hero-desc * {
    font-family: 'Manrope', sans-serif !important;
    font-size: 18px !important;
    line-height: 1.65 !important;
    color: #4b5563 !important;
    margin: 0 !important;
    max-width: 520px;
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
}

.procedure-hero-image-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 12px;
    display: block;
}

.pageTitle,
.pageTitle *,
.pageTitle .breadcrumb-item {
    font-family: 'Manrope', sans-serif !important;
}

.category-block-wrap {
    margin-bottom: 90px !important;
    padding-bottom: 40px !important;
    border-bottom: 1px solid #f0f2f5 !important;
}

.category-block-wrap:last-child {
    margin-bottom: 30px !important;
    border-bottom: none !important;
}

.specialties-heading {
    font-family: 'Manrope', sans-serif !important;
    font-size: 28px !important;
    font-weight: 700 !important;
    color: #000000 !important;
    margin-top: 20px !important;
    margin-bottom: 35px !important;
    padding-bottom: 12px !important;
    position: relative !important;
    display: inline-block !important;
}

.specialties-heading::after {
    content: '' !important;
    position: absolute !important;
    bottom: 0 !important;
    left: 0 !important;
    width: 60px !important;
    height: 3px !important;
    background: linear-gradient(135deg, rgb(192, 86, 109), rgb(220, 120, 140)) !important;
    border-radius: 3px !important;
}

.specialty-item-link {
    text-decoration: none !important;
    display: block !important;
}

.specialty-item {
    display: flex !important;
    align-items: center !important;
    margin-bottom: 12px !important;
    transition: all 0.25s ease !important;
}

.specialty-icon-wrapper {
    width: 48px !important;
    height: 48px !important;
    border-radius: 50% !important;
    background-color: transparent !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0 !important;
    overflow: hidden !important;
    transition: all 0.25s ease !important;
}

.specialty-icon-img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
}

.specialty-icon-wrapper i {
    font-size: 22px !important;
    color: rgb(192, 86, 109) !important;
}

.specialty-divider-line {
    width: 1px !important;
    height: 48px !important;
    background-color: #ccd0d4 !important;
    margin: 0 16px !important;
    flex-shrink: 0 !important;
}

.specialty-name {
    font-family: 'Manrope', sans-serif !important;
    font-size: 15px !important;
    font-weight: 600 !important;
    color: #36222b !important;
    line-height: 1.4 !important;
    transition: color 0.25s ease !important;
}

.procedures-main-section,
.procedures-main-section *,
.cta-section.cta-sc-inner,
.cta-section.cta-sc-inner * {
    font-family: 'Manrope', sans-serif !important;
}

.specialty-item-link:hover .specialty-name {
    color: rgb(192, 86, 109) !important;
}

.specialty-item-link:hover .specialty-icon-wrapper {
    transform: scale(1.08) !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
}

/* ── Exact Consultation CTA Banner Styling & Alignment ── */
.cta-section.cta-sc-inner {
    padding: 0 50px !important;
    margin-bottom: 90px !important;
}

.cta-section.cta-sc-inner .cta-wrap {
    border-radius: 24px !important;
    overflow: hidden !important;
    padding: 100px 80px !important;
    min-height: 520px !important;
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
    gap: 60px !important;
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

@media (max-width: 1199px) {
    .cta-section.cta-sc-inner {
        padding: 0 20px !important;
        margin-bottom: 60px !important;
    }
    .cta-section.cta-sc-inner .cta-wrap {
        padding: 50px 35px !important;
        border-radius: 18px !important;
        min-height: auto !important;
    }
    .cta-section.cta-sc-inner .cta-wrap .cta-content {
        gap: 36px !important;
        max-width: 100% !important;
    }
    .cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block .section-title .title,
    .cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block h2.title {
        font-size: 32px !important;
        line-height: 1.2 !important;
    }
    .cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block p {
        font-size: 15px !important;
        line-height: 1.5 !important;
    }
    .cta-section.cta-sc-inner .cta-wrap .cta-content .meta-connect h3 {
        font-size: 15px !important;
        line-height: 1.45 !important;
    }
}

@media (max-width: 767px) {
    .cta-section.cta-sc-inner {
        padding: 0 15px !important;
        margin-bottom: 50px !important;
    }
    .cta-section.cta-sc-inner .cta-wrap {
        padding: 40px 24px !important;
        border-radius: 16px !important;
    }
    .cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block .section-title .title,
    .cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block h2.title {
        font-size: 26px !important;
        line-height: 1.25 !important;
    }
    .cta-section.cta-sc-inner .cta-wrap .cta-content .meta-block p {
        font-size: 14px !important;
        line-height: 1.5 !important;
    }
    .cta-section.cta-sc-inner .cta-wrap .cta-content .meta-connect h3 {
        font-size: 14px !important;
        line-height: 1.45 !important;
    }
}
</style>

<main>
    <nav class="pageTitle" aria-label="breadcrumb">
        <div class="custom-container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color: #000000 !important; text-decoration: none;">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Procedures</li>
            </ol>
        </div>
    </nav>

    <section class="container-fluid procedure-hero-section">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12 col-lg-11 col-xl-10 mx-auto">
                    <div class="row align-items-center g-4 g-lg-5">
                        <!-- Left Column -->
                        <div class="col-12 col-lg-6">
                            <h1 class="procedure-hero-title">
                                <?php echo esc_html( jajini_get_procedures_hero_field( 'title', 'Our Procedures' ) ); ?>
                            </h1>

                            <div class="procedure-hero-desc">
                                <p><?php echo esc_html( jajini_get_procedures_hero_field( 'desc', 'Explore our comprehensive range of specialized oncoplastic, reconstructive, and cosmetic breast procedures.' ) ); ?></p>
                            </div>
                        </div>

                        <!-- Right Column: Lead Clinical Photo -->
                        <div class="col-12 col-lg-6">
                            <div class="procedure-hero-image-card">
                                <?php
                                $p_hero_img = jajini_get_procedures_hero_field( 'image', '' );
                                if ( empty( $p_hero_img ) ) {
                                    $p_hero_img = get_template_directory_uri() . '/images/doctifyjajini4.jpg';
                                }
                                ?>
                                <img src="<?php echo esc_url( $p_hero_img ); ?>" alt="Procedures Hero Image">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container-fluid procedures-main-section" style="background-color: #ffffff !important; padding: 40px 0 80px !important;">
        <div class="container">
            <?php foreach ( $all_categories as $cat_slug => $cat ) : ?>
                <?php
                $cat_procs = array_filter( $all_procedures, function( $p ) use ( $cat_slug ) {
                    return isset( $p['category'] ) && $p['category'] === $cat_slug;
                });
                ?>
                <div class="category-block-wrap" id="cat-<?php echo esc_attr( $cat_slug ); ?>">
                    <h2 class="specialties-heading"><?php echo esc_html( $cat['name'] ); ?></h2>
                    
                    <div class="row g-4">
                        <?php if ( empty( $cat_procs ) ) : ?>
                            <div class="col-12">
                                <p style="font-family:'Manrope',sans-serif; font-size:16px; color:#888;">No specialities listed under this section yet.</p>
                            </div>
                        <?php else : ?>
                            <?php foreach ( $cat_procs as $p_slug => $proc ) : ?>
                                <?php
                                $p_title = isset( $proc['title'] ) ? $proc['title'] : ucwords( str_replace( '-', ' ', $p_slug ) );
                                $p_url   = jajini_get_procedure_url( $p_slug );
                                $p_icon  = isset( $proc['icon'] ) ? $proc['icon'] : '';
                                ?>
                                <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                                    <a href="<?php echo esc_url( $p_url ); ?>" class="specialty-item-link">
                                        <div class="specialty-item">
                                            <div class="specialty-icon-wrapper">
                                                <?php if ( ! empty( $p_icon ) ) : ?>
                                                    <img src="<?php echo esc_url( $p_icon ); ?>" alt="" class="specialty-icon-img" />
                                                <?php else : ?>
                                                    <i class="fas fa-hand-holding-medical"></i>
                                                <?php endif; ?>
                                            </div>
                                            <div class="specialty-divider-line"></div>
                                            <div class="specialty-name">
                                                <?php echo esc_html( $p_title ); ?>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="container-fluid mainContent cta-section cta-sc-inner" data-aos="fade-up">
        <div class="cta-wrap">
            <div class="bg-img">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/images/cta-background.jpg' ); ?>" alt="footer background">
            </div>
            <div class="cta-content">
                <div class="meta-block">
                    <div class="section-title">
                        <h2 class="title">Book a <br> Consultation</h2>
                    </div>
                    <p>Treat yourself to a beautiful appearance and <br>the self-confidence to match.</p>
                    <a class="cta-btn" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><span>BOOK A CONSULTATION</span> <svg class="btn-arrow" width="8" height="11" viewBox="0 0 8 11" fill="currentColor"><polygon points="1,1 7,5.5 1,10" fill="currentColor"/></svg></a>
                </div>
                <div class="meta-connect">
                    <h3>Send us a message or give us a call. <br> we're eager to help however we can!</h3>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include get_template_directory() . '/footer.php'; ?>
