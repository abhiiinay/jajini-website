<?php
/**
 * Template Name: Diagnosis and Prevention
 */
include 'header.php' ;?>
<?php
if ( ! function_exists( 'jajini_diag_linkify' ) ) {
    function jajini_diag_linkify( $escaped_html ) {
        $url = esc_url( home_url( '/contact/' ) );
        return preg_replace(
            '/\b(get in contact|get in touch)\b/i',
            '<a href="' . $url . '">$1</a>',
            $escaped_html
        );
    }
}
?>

<style>
.procedure-hero-section {
    background-color: #fbf8f5 !important;
    padding: 70px 0 45px 0 !important;
    position: relative;
    overflow: hidden;
    border-bottom: 1px solid #f0ebe4;
    margin-bottom: 20px !important;
}

.diagnosis-page-content {
    padding-top: 25px !important;
}

.diagnosis-page-content .content-block:first-child h2 {
    margin-top: 0 !important;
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

.pageTitle {
    margin-top: 0 !important;
    padding-top: 62px !important;
    padding-bottom: 15px !important;
    background-color: #ffffff !important;
    position: relative;
    z-index: 2;
}

@media (max-width: 991.98px) {
    .pageTitle {
        padding-top: 55px !important;
        padding-bottom: 15px !important;
    }
}

.pageTitle .breadcrumb {
    padding: 0 !important;
    margin: 0 !important;
    background: transparent !important;
    display: flex !important;
    align-items: center !important;
    line-height: 1.4 !important;
}

.pageTitle .breadcrumb-item {
    font-family: 'Manrope', sans-serif !important;
    font-size: 14px !important;
    color: #444444 !important;
    line-height: 1.4 !important;
}

.pageTitle .breadcrumb-item a {
    color: #444444 !important;
    text-decoration: none !important;
}

.pageTitle .breadcrumb-item.active,
.pageTitle .breadcrumb-item.active * {
    color: rgb(176, 96, 128) !important;
    font-weight: 500 !important;
}

.pageTitle .custom-container {
    max-width: 1700px !important;
    width: 100% !important;
    margin-left: auto !important;
    margin-right: auto !important;
    padding-left: 24px !important;
    padding-right: 24px !important;
    box-sizing: border-box !important;
}

@media (min-width: 1400px) {
    .pageTitle .custom-container {
        max-width: 1800px !important;
        padding-left: 30px !important;
        padding-right: 30px !important;
    }
}

.diagnosis-page-content h1,
.diagnosis-page-content h2,
.diagnosis-page-content h3,
.diagnosis-page-content h4,
.diagnosis-page-content h5,
.diagnosis-page-content h6,
.diagnosis-page-content .title,
.diagnosis-page-content .image-content-block h2,
.diagnosis-page-content .image-content-block h3,
.diagnosis-page-content .content-block h2,
.diagnosis-page-content .content-block h3 {
    font-family: 'Manrope', sans-serif !important;
    font-weight: 700 !important;
    color: rgb(176, 96, 128) !important;
}

.diagnosis-page-content,
.diagnosis-page-content p,
.diagnosis-page-content a,
.diagnosis-page-content li,
.diagnosis-page-content span,
.diagnosis-page-content div,
.diagnosis-page-content .image-content-block p,
.diagnosis-page-content .content-block p {
    font-family: 'Manrope', sans-serif !important;
}

/* Content Section Image & Layout Alignment */
.diagnosis-page-content .image-block {
    width: 100% !important;
    max-width: 100% !important;
    margin: 0 !important;
    border-radius: 12px !important;
    overflow: hidden !important;
}

.diagnosis-page-content .image-block img {
    width: 100% !important;
    height: 100% !important;
    max-height: 420px !important;
    min-height: 300px !important;
    object-fit: cover !important;
    border-radius: 12px !important;
    display: block !important;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06) !important;
}

.diagnosis-page-content .image-content-block {
    padding: 10px 0;
}

.diagnosis-page-content .image-content-block h3 {
    margin-top: 0 !important;
    margin-bottom: 16px !important;
}

.diagnosis-page-content .image-content-block p:last-child {
    margin-bottom: 0 !important;
}

@media (max-width: 991px) {
    .diagnosis-page-content .image-block {
        margin-bottom: 25px !important;
    }
    .diagnosis-page-content .image-block img {
        max-height: 320px !important;
        min-height: auto !important;
    }
}
/* ===== Link inside Diagnosis & Prevention paragraphs ===== */
.diagnosis-page-content p a {
    color: rgb(176, 96, 128) !important;
    font-weight: 600 !important;
    text-decoration: none !important;
    transition: color 0.2s ease !important;
}
.diagnosis-page-content p a:hover {
    color: #924b67 !important;
    text-decoration: none !important;
}

/* ===== CTA Section ===== */
.page-cta-wrap {
    padding: 40px 18px 60px;
    background: #ffffff;
}
.page-cta-card {
    position: relative;
    max-width: 1830px;
    margin: 0 auto;
    min-height: 580px;
    border-radius: 28px;
    overflow: hidden;
    background-size: cover;
    background-position: center right;
    background-repeat: no-repeat;
    display: flex;
    align-items: center;
}
.page-cta-card::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(26,26,26,0.80) 0%, rgba(26,26,26,0.55) 40%, rgba(26,26,26,0.10) 75%, rgba(26,26,26,0) 100%);
}
.page-cta-content {
    position: relative;
    z-index: 2;
    padding: 40px 80px;
    max-width: 760px;
    text-align: left;
}
.page-cta-content h2 {
    font-family: 'Manrope', sans-serif !important;
    color: #ffffff !important;
    font-size: 48px !important;
    font-weight: 600 !important;
    line-height: 1.1 !important;
    margin: 0 0 20px !important;
}
.page-cta-content p {
    font-family: 'Manrope', sans-serif !important;
    color: #ffffff !important;
    font-size: 17px !important;
    line-height: 1.6 !important;
    margin: 0 0 28px !important;
}
.page-cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 14px 28px;
    background: transparent;
    border: 1.5px solid #ffffff;
    color: #ffffff !important;
    font-family: 'Manrope', sans-serif !important;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    text-decoration: none !important;
    transition: all 0.3s ease;
}
.page-cta-btn::after {
    content: "";
    border-left: 6px solid currentColor;
    border-top: 4px solid transparent;
    border-bottom: 4px solid transparent;
}
.page-cta-btn:hover {
    background: #ffffff;
    color: #b06080 !important;
}
.page-cta-content .page-cta-sub {
    margin: 70px 0 0 !important;
    font-size: 16px !important;
    line-height: 1.5 !important;
}

@media (max-width: 1100px) {
    .page-cta-content h2 { font-size: 40px !important; }
    .page-cta-content { padding: 40px 40px; }
}
@media (max-width: 767px) {
    .page-cta-card { min-height: 480px; border-radius: 20px; }
    .page-cta-card::before {
        background: linear-gradient(180deg, rgba(26,26,26,0.75) 0%, rgba(26,26,26,0.55) 100%);
    }
    .page-cta-content { padding: 32px 24px; }
    .page-cta-content h2 { font-size: 34px !important; }
    .page-cta-content .page-cta-sub { margin-top: 40px !important; }
}
</style>

<!-- Main Content Start  -->
<main>
    <nav class="pageTitle" aria-label="breadcrumb">
        <div class="custom-container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color: #000000 !important; text-decoration: none;">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page" style="color: rgb(176, 96, 128) !important;">Diagnosis and prevention</li>
            </ol>
        </div>
    </nav>

    <section class="container-fluid procedure-hero-section">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12 col-lg-11 col-xl-10 mx-auto">
                    <div class="row align-items-center g-4 g-lg-5">
                        <!-- Left Column: Title & Description -->
                        <div class="col-12 col-lg-6">
                            <h1 class="procedure-hero-title">
                                <?php echo esc_html( jajini_get_diag_field( 'hero', 'title', 'Diagnosis and Prevention' ) ); ?>
                            </h1>

                            <div class="procedure-hero-desc">
                                <p><?php echo esc_html( jajini_get_diag_field( 'hero', 'desc', 'Specialist diagnosis, screening, and preventative care for breast health in London.' ) ); ?></p>
                            </div>
                        </div>

                        <!-- Right Column: Lead Clinical Photo -->
                        <div class="col-12 col-lg-6">
                            <div class="procedure-hero-image-card">
                                <?php
                                $d_hero_img = jajini_get_diag_field( 'hero', 'image', '' );
                                if ( empty( $d_hero_img ) ) {
                                    $d_hero_img = get_template_directory_uri() . '/images/doctifyjajini4.jpg';
                                }
                                ?>
                                <img src="<?php echo esc_url( $d_hero_img ); ?>" alt="Diagnosis Hero Image">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container-fluid mainContent diagnosis-page-content">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12 col-lg-11 col-xl-10 mx-auto">

                    <!-- Introduction / Hero Content -->
                    <div class="row">
                        <div class="col-12">
                            <div class="content-block" data-aos="fade-up">
                                <?php
                                $intro_sec_title = jajini_get_diag_field( 'hero', 'section_title' );
                                if ( ! empty( $intro_sec_title ) ) :
                                ?>
                                <h2><?php echo esc_html( $intro_sec_title ); ?></h2>
                                <?php endif; ?>
                                <?php
                                $hero_content = jajini_get_diag_field( 'hero', 'content' );
                                // Split on blank lines to create separate <p> blocks (preserving spacing)
                                $hero_paras = preg_split( '/\n\s*\n/', trim( $hero_content ) );
                                foreach ( $hero_paras as $para ) {
                                    $para = trim( $para );
                                    if ( ! empty( $para ) ) {
                                        echo '<p>' . jajini_diag_linkify( nl2br( esc_html( $para ) ) ) . '</p>';
                                    } else {
                                        // Blank line spacer — preserved as visual gap
                                        echo '<p>&nbsp;</p>';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12"><div class="line"></div></div>
                    </div>

                    <!-- Diagnosis Section -->
                    <?php
                    $diag_pos   = jajini_get_diag_field( 'diagnosis', 'image_position', 'left' );
                    $diag_row   = ( 'right' === $diag_pos ) ? 'row align-items-center flex-row-reverse' : 'row align-items-center';
                    ?>
                    <div class="<?php echo esc_attr( $diag_row ); ?>">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-6" data-aos="fade-up">
                            <div class="image-block">
                                <img src="<?php echo esc_url( jajini_get_diag_field( 'diagnosis', 'image' ) ); ?>" alt="<?php echo esc_attr( jajini_get_diag_field( 'diagnosis', 'title' ) ); ?>">
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-12 col-lg-6" data-aos="fade-up">
                            <div class="image-content-block">
                                <h3><?php echo esc_html( jajini_get_diag_field( 'diagnosis', 'title' ) ); ?></h3>
                                <?php
                                $diag_content = jajini_get_diag_field( 'diagnosis', 'content' );
                                $diag_paras   = preg_split( '/\n\s*\n/', trim( $diag_content ) );
                                foreach ( $diag_paras as $para ) {
                                    $para = trim( $para );
                                    if ( ! empty( $para ) ) {
                                        echo '<p>' . jajini_diag_linkify( nl2br( esc_html( $para ) ) ) . '</p>';
                                    } else {
                                        echo '<p>&nbsp;</p>';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12"><div class="line"></div></div>
                    </div>

                    <!-- Prevention Section -->
                    <?php
                    $prev_pos = jajini_get_diag_field( 'prevention', 'image_position', 'right' );
                    $prev_row = ( 'right' === $prev_pos ) ? 'row align-items-center flex-row-reverse' : 'row align-items-center';
                    ?>
                    <div class="<?php echo esc_attr( $prev_row ); ?>">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-6" data-aos="fade-up">
                            <div class="image-block">
                                <img src="<?php echo esc_url( jajini_get_diag_field( 'prevention', 'image' ) ); ?>" alt="<?php echo esc_attr( jajini_get_diag_field( 'prevention', 'title' ) ); ?>">
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-12 col-lg-6" data-aos="fade-up">
                            <div class="image-content-block">
                                <h3><?php echo esc_html( jajini_get_diag_field( 'prevention', 'title' ) ); ?></h3>
                                <?php
                                $prev_content = jajini_get_diag_field( 'prevention', 'content' );
                                $prev_paras   = preg_split( '/\n\s*\n/', trim( $prev_content ) );
                                foreach ( $prev_paras as $para ) {
                                    $para = trim( $para );
                                    if ( ! empty( $para ) ) {
                                        echo '<p>' . jajini_diag_linkify( nl2br( esc_html( $para ) ) ) . '</p>';
                                    } else {
                                        echo '<p>&nbsp;</p>';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <!-- Extra Dynamic Sections -->
                    <?php
                    $extra_sections = jajini_get_diag_extra_sections();
                    foreach ( $extra_sections as $es ) :
                        $es_pos = isset( $es['image_position'] ) ? $es['image_position'] : 'left';
                        $es_row = ( 'right' === $es_pos ) ? 'row align-items-center flex-row-reverse' : 'row align-items-center';
                        $es_img = isset( $es['image'] ) ? $es['image'] : '';
                    ?>

                    <div class="row">
                        <div class="col-12"><div class="line"></div></div>
                    </div>

                    <div class="<?php echo esc_attr( $es_row ); ?>">
                        <?php if ( ! empty( $es_img ) ) : ?>
                        <div class="col-12 col-sm-12 col-md-12 col-lg-6" data-aos="fade-up">
                            <div class="image-block">
                                <img src="<?php echo esc_url( $es_img ); ?>" alt="<?php echo esc_attr( $es['title'] ?? '' ); ?>">
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-12 col-lg-6" data-aos="fade-up">
                        <?php else : ?>
                        <div class="col-12" data-aos="fade-up">
                        <?php endif; ?>
                            <div class="image-content-block">
                                <?php if ( ! empty( $es['title'] ) ) : ?>
                                <h3><?php echo esc_html( $es['title'] ); ?></h3>
                                <?php endif; ?>
                                <?php
                                $es_content = isset( $es['content'] ) ? $es['content'] : '';
                                $es_paras   = preg_split( '/\n\s*\n/', trim( $es_content ) );
                                foreach ( $es_paras as $para ) {
                                    $para = trim( $para );
                                    if ( ! empty( $para ) ) {
                                        echo '<p>' . jajini_diag_linkify( nl2br( esc_html( $para ) ) ) . '</p>';
                                    } else {
                                        echo '<p>&nbsp;</p>';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <?php endforeach; ?>

                </div>
            </div>
        </div>
       </section>

    <!-- CTA SECTION -->
    <section class="page-cta-wrap" data-aos="fade-up">
        <div class="page-cta-card" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/images/cta-background.jpg' ); ?>');">
            <div class="page-cta-content">
                <h2>Concerned about&nbsp;a<br>breast symptom?</h2>
                <p>Book a consultation with Ms Varghese for prompt assessment, clear answers and a personalised plan.</p>
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="page-cta-btn">Book a Consultation</a>
                <p class="page-cta-sub">Send us a message or give us a call.<br>We're here to help.</p>
            </div>
        </div>
    </section>

</main>
<!-- Main Content End  -->
<?php include 'footer.php' ;?>