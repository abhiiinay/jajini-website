<?php
/**
 * Template Name: FAQ
 */
include 'header.php' ;?>
<style>
    .pageTitle .breadcrumb-item.active,
    .pageTitle .breadcrumb-item.active * {
        color: rgb(176, 96, 128) !important;
    }
    .page-title-section h1,
    .page-title-section .title-block h1 {
        font-family: 'Cormorant Garamond', serif !important;
        color: #000000 !important;
    }
    .faq-page-content h1,
    .faq-page-content h2,
    .faq-page-content h3,
    .faq-page-content h4 {
        font-family: 'Cormorant Garamond', serif !important;
    }
    .faq-page-content,
    .faq-page-content p,
    .faq-page-content li,
    .faq-page-content span,
    .faq-page-content div,
    .faq-page-content .accordion-button,
    .faq-page-content .accordion-body,
    .faq-page-content .accordion-body p,
    .accordion-button {
        font-family: 'Manrope', sans-serif !important;
    }

    .faq-page-content .accordion .accordion-item,
    .faq-page-content .accordion .accordion-header,
    .faq-page-content .accordion .accordion-button,
    .faq-page-content .accordion .accordion-button:not(.collapsed),
    .faq-page-content .accordion .accordion-collapse,
    .faq-page-content .accordion .accordion-body {
        border-radius: 6px !important;
        border: none !important;
        background-color: rgb(249, 250, 251) !important;
    }

    .faq-page-content .accordion .accordion-item {
        margin-bottom: 14px !important;
        overflow: hidden !important;
    }

    .faq-page-content .accordion .accordion-button {
        padding: 22px 68px 22px 28px !important;
        font-size: 18px !important;
        font-weight: 600 !important;
        color: #111111 !important;
        box-shadow: none !important;
        position: relative !important;
        width: 100% !important;
        text-align: left !important;
        cursor: pointer !important;
    }

    .faq-page-content .accordion .accordion-button:not(.collapsed) {
        color: #111111 !important;
        box-shadow: none !important;
    }

    /* Custom Circular +/- Icon on Right */
    .faq-page-content .accordion .accordion-button::after {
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

    .faq-page-content .accordion .accordion-button:hover::after {
        background-color: rgb(176, 96, 128) !important;
        color: #ffffff !important;
    }

    .faq-page-content .accordion .accordion-button:not(.collapsed)::after,
    .faq-page-content .accordion .accordion-button[aria-expanded="true"]::after {
        content: "–" !important;
        border-color: rgb(176, 96, 128) !important;
        color: rgb(176, 96, 128) !important;
        transform: translateY(-50%) rotate(180deg) !important;
    }

    .faq-page-content .accordion .accordion-button:not(.collapsed):hover::after,
    .faq-page-content .accordion .accordion-button[aria-expanded="true"]:hover::after {
        content: "–" !important;
        background-color: rgb(176, 96, 128) !important;
        border-color: rgb(176, 96, 128) !important;
        color: #ffffff !important;
    }

    .faq-page-content .accordion .accordion-body {
        padding: 10px 28px 28px !important;
        text-align: left !important;
    }

    .faq-page-content .accordion .accordion-body p {
        font-family: 'Manrope', sans-serif !important;
        font-size: 18px !important;
        line-height: 35px !important;
        color: #222222 !important;
        margin: 0 0 15px 0 !important;
    }

    .faq-page-content .accordion .accordion-body p:last-child {
        margin-bottom: 0 !important;
    }
        /* FAQ CTA (matches site CTA) */
    .faq-cta-wrap {
        padding: 40px 18px 60px;
        background: #ffffff;
    }
    .faq-cta-card {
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
    .faq-cta-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(26,26,26,0.80) 0%, rgba(26,26,26,0.55) 40%, rgba(26,26,26,0.10) 75%, rgba(26,26,26,0) 100%);
    }
    .faq-cta-content {
        position: relative;
        z-index: 2;
        padding: 40px 80px;
        max-width: 560px;
        text-align: left;
    }
    .faq-cta-content h2 {
        font-family: 'Manrope', sans-serif !important;
        color: #ffffff !important;
        font-size: 48px;
        font-weight: 600;
        line-height: 1.1;
        margin: 0 0 20px;
    }
    .faq-cta-content p {
        font-family: 'Manrope', sans-serif !important;
        color: #ffffff !important;
        font-size: 17px;
        line-height: 1.6;
        margin: 0 0 28px;
    }
    .faq-cta-btn {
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
    .faq-cta-btn::after {
        content: "";
        border-left: 6px solid currentColor;
        border-top: 4px solid transparent;
        border-bottom: 4px solid transparent;
    }
    .faq-cta-btn:hover {
        background: #ffffff;
        color: #b06080 !important;
    }
    .faq-cta-content .faq-cta-sub {
        margin: 70px 0 0;
        font-size: 16px;
        line-height: 1.5;
    }
    @media (max-width: 767px) {
        .faq-cta-card { min-height: 480px; border-radius: 20px; }
        .faq-cta-card::before {
            background: linear-gradient(180deg, rgba(26,26,26,0.75) 0%, rgba(26,26,26,0.55) 100%);
        }
        .faq-cta-content { padding: 32px 24px; }
        .faq-cta-content h2 { font-size: 34px; }
        .faq-cta-content .faq-cta-sub { margin-top: 40px; }
    }
</style>
</style>
<!-- Main Content Start  -->
<main>
    <nav class="pageTitle" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color: #000000 !important; text-decoration: none;">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page" style="color: rgb(176, 96, 128) !important;">Faq</li>
        </ol>
    </nav>

    <section class="container-fluid page-title-section">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="title-block text-center">
                        <h1><?php echo esc_html( jajini_get_faq_field( 'hero', 'title' ) ); ?></h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container-fluid mainContent faq-page-content">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="accordin-block p-0">
                        <div class="accordion" id="pageAccordion-04">
                            <?php
                            $faq_items = jajini_get_faq_items();
                            foreach ( $faq_items as $index => $item ) :
                                $q = isset( $item['question'] ) ? $item['question'] : '';
                                $a = isset( $item['answer'] ) ? $item['answer'] : '';
                                $head_id   = 'heading-faq-' . ( $index + 1 );
                                $target_id = 'collapse-faq-' . ( $index + 1 );
                                $is_first  = ( 0 === $index );
                            ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="<?php echo esc_attr( $head_id ); ?>">
                                    <button class="accordion-button <?php echo $is_first ? '' : 'collapsed'; ?>" type="button" data-bs-target="#<?php echo esc_attr( $target_id ); ?>" aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $target_id ); ?>">
                                        <?php echo esc_html( $q ); ?>
                                    </button>
                                </h2>
                                <div id="<?php echo esc_attr( $target_id ); ?>" class="accordion-collapse collapse <?php echo $is_first ? 'show' : ''; ?>" aria-labelledby="<?php echo esc_attr( $head_id ); ?>">
                                    <div class="accordion-body">
                                        <?php
                                        $paras = preg_split( '/\n\s*\n/', trim( $a ) );
                                        foreach ( $paras as $para ) {
                                            $para = trim( $para );
                                            if ( ! empty( $para ) ) {
                                                echo '<p>' . nl2br( esc_html( $para ) ) . '</p>';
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
            </div>
        </div>
       </section>

    <!-- CTA SECTION -->
    <section class="faq-cta-wrap">
        <div class="faq-cta-card" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/images/cta-background.jpg' ); ?>');">
            <div class="faq-cta-content">
                <h2>Book a<br>Consultation</h2>
                <p>Treat yourself to a beautiful appearance and<br>the self-confidence to match.</p>
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="faq-cta-btn">Book a Consultation</a>
                <p class="faq-cta-sub">Send us a message or give us a call.<br>We're eager to help however we can!</p>
            </div>
        </div>
    </section>

</main>
<!-- Main Content End  -->
<?php include 'footer.php' ;?>