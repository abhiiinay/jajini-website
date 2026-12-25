<?php
/**
 * Template Name: Gallery
 */
include 'header.php' ;?>
<style>
    .pageTitle .breadcrumb-item.active,
    .pageTitle .breadcrumb-item.active * {
        color: rgb(176, 96, 128) !important;
    }
    .page-title-section h1,
    .page-title-section .title-block h1,
    .gallery-page-content h1,
    .gallery-page-content h2,
    .gallery-page-content h3,
    .gallery-page-content h4 {
        font-family: 'Cormorant Garamond', serif !important;
    }
    .gallery-page-content,
    .gallery-page-content p,
    .gallery-page-content span,
    .gallery-page-content div {
        font-family: 'Manrope', sans-serif !important;
    }
    .before-after-item p,
    .gallery-item-title {
        font-family: 'Manrope', sans-serif !important;
        font-size: 18px !important;
        line-height: 1.4 !important;
        color: #b06080 !important;
        margin-top: 16px !important;
        margin-bottom: 35px !important;
    }
    .gallery-page-content .before-after-item {
        margin-bottom: 25px !important;
        width: 100% !important;
        display: flex !important;
        flex-direction: column !important;
    }

    /* Uniform Gallery Cards - Exact Same Height Across All Images */
    .gallery-page-content .twentytwenty-wrapper {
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
    }

    .gallery-page-content .twentytwenty-container,
    .gallery-page-content .single-gallery-item {
        width: 100% !important;
        height: 380px !important;
        max-height: 380px !important;
        position: relative !important;
        border-radius: 8px !important;
        overflow: hidden !important;
        background-color: #ffffff !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05) !important;
        box-sizing: border-box !important;
    }

    .gallery-page-content .twentytwenty-container img,
    .gallery-page-content .single-gallery-item img {
        width: 100% !important;
        height: 380px !important;
        max-height: 380px !important;
        object-fit: cover !important;
        object-position: center top !important;
        display: block !important;
        border-radius: 8px !important;
    }

    .gallery-page-content .twentytwenty-handle {
        z-index: 30 !important;
    }

    .gallery-page-content .twentytwenty-overlay {
        border-radius: 8px !important;
    }

    @media (min-width: 1200px) {
        .gallery-page-content .twentytwenty-wrapper,
        .gallery-page-content .twentytwenty-container,
        .gallery-page-content .single-gallery-item,
        .gallery-page-content .twentytwenty-container img,
        .gallery-page-content .single-gallery-item img {
            height: 380px !important;
            max-height: 380px !important;
        }
    }

    @media (max-width: 1199px) and (min-width: 992px) {
        .gallery-page-content .twentytwenty-wrapper,
        .gallery-page-content .twentytwenty-container,
        .gallery-page-content .single-gallery-item,
        .gallery-page-content .twentytwenty-container img,
        .gallery-page-content .single-gallery-item img {
            height: 320px !important;
            max-height: 320px !important;
        }
    }

    /* Tablet View (768px - 991px) - Uniform 270px height for all 3 columns */
    @media (max-width: 991px) and (min-width: 768px) {
        .gallery-page-content .twentytwenty-wrapper,
        .gallery-page-content .twentytwenty-container,
        .gallery-page-content .single-gallery-item,
        .gallery-page-content .twentytwenty-container img,
        .gallery-page-content .single-gallery-item img {
            height: 270px !important;
            max-height: 270px !important;
        }
    }

    /* Small Tablet / 2 Columns (576px - 767px) */
    @media (max-width: 767px) and (min-width: 576px) {
        .gallery-page-content .twentytwenty-wrapper,
        .gallery-page-content .twentytwenty-container,
        .gallery-page-content .single-gallery-item,
        .gallery-page-content .twentytwenty-container img,
        .gallery-page-content .single-gallery-item img {
            height: 310px !important;
            max-height: 310px !important;
        }
    }

        /* Mobile View (< 576px) */
    @media (max-width: 575px) {
        .gallery-page-content .before-after-item {
            max-width: 340px !important;
            margin-left: auto !important;
            margin-right: auto !important;
        }
        .gallery-page-content .twentytwenty-wrapper,
        .gallery-page-content .twentytwenty-container,
        .gallery-page-content .single-gallery-item,
        .gallery-page-content .twentytwenty-container img,
        .gallery-page-content .single-gallery-item img {
            height: 350px !important;
            max-height: 350px !important;
        }
    }

  /* Gallery CTA (matches site CTA) */
.gallery-cta-wrap {
    padding: 40px 18px 60px;
    background: #ffffff;
}
.gallery-cta-card {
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
.gallery-cta-card::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(26,26,26,0.80) 0%, rgba(26,26,26,0.55) 40%, rgba(26,26,26,0.10) 75%, rgba(26,26,26,0) 100%);
}
.gallery-cta-content {
    position: relative;
    z-index: 2;
    padding: 40px 80px;
    max-width: 560px;
    text-align: left;
}
.gallery-cta-content h2 {
    font-family: 'Manrope', sans-serif !important;
    color: #ffffff !important;
    font-size: 48px;
    font-weight: 600;
    line-height: 1.1;
    margin: 0 0 20px;
}
.gallery-cta-content p {
    font-family: 'Manrope', sans-serif !important;
    color: #ffffff !important;
    font-size: 17px;
    line-height: 1.6;
    margin: 0 0 28px;
}
.gallery-cta-btn {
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
.gallery-cta-btn::after {
    content: "";
    border-left: 6px solid currentColor;
    border-top: 4px solid transparent;
    border-bottom: 4px solid transparent;
}
.gallery-cta-btn:hover {
    background: #ffffff;
    color: #b06080 !important;
}
.gallery-cta-content .gallery-cta-sub {
    margin: 70px 0 0;
    font-size: 16px;
    line-height: 1.5;
}
@media (max-width: 767px) {
    .gallery-cta-card { min-height: 480px; border-radius: 20px; }
    .gallery-cta-card::before {
        background: linear-gradient(180deg, rgba(26,26,26,0.75) 0%, rgba(26,26,26,0.55) 100%);
    }
    .gallery-cta-content { padding: 32px 24px; }
    .gallery-cta-content h2 { font-size: 34px; }
    .gallery-cta-content .gallery-cta-sub { margin-top: 40px; }
}

/* Clinical Disclaimer & Patient Notice */
.gallery-disclaimer-wrap {
    margin-bottom: 50px !important;
}
.gallery-disclaimer-banner {
    background: #fdfbf9 !important;
    border: 1px solid #ebdcd7 !important;
    border-left: 4px solid #b06080 !important;
    border-radius: 12px !important;
    padding: 20px 26px !important;
    display: flex !important;
    align-items: flex-start !important;
    gap: 16px !important;
    box-shadow: 0 4px 18px rgba(176, 96, 128, 0.05) !important;
    text-align: left !important;
}
.gallery-disclaimer-icon {
    color: #b06080 !important;
    flex-shrink: 0 !important;
    margin-top: 2px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}
.gallery-disclaimer-icon svg {
    width: 22px !important;
    height: 22px !important;
    min-width: 22px !important;
    max-width: 22px !important;
    display: block !important;
    stroke: #b06080 !important;
}
.gallery-disclaimer-content {
    flex: 1 1 auto !important;
}
.gallery-disclaimer-heading {
    display: block !important;
    font-family: 'Manrope', sans-serif !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    letter-spacing: 1.2px !important;
    text-transform: uppercase !important;
    color: #b06080 !important;
    margin-bottom: 6px !important;
    line-height: 1.3 !important;
}
.gallery-disclaimer-text {
    font-family: 'Manrope', sans-serif !important;
    font-size: 15px !important;
    line-height: 1.6 !important;
    color: #374151 !important;
    margin: 0 !important;
    font-weight: 500 !important;
}
.gallery-disclaimer-footer {
    margin-top: 45px !important;
    margin-bottom: 20px !important;
    padding: 16px 22px !important;
    background: #fafafa !important;
    border-top: 1px solid #eee !important;
    border-radius: 8px !important;
    text-align: center !important;
}
.gallery-disclaimer-footer p {
    font-family: 'Manrope', sans-serif !important;
    font-size: 13.5px !important;
    line-height: 1.6 !important;
    color: #6b7280 !important;
    margin: 0 !important;
}
@media (max-width: 767px) {
    .gallery-disclaimer-wrap {
        margin-bottom: 35px !important;
    }
    .gallery-disclaimer-banner {
        padding: 16px 18px !important;
        gap: 12px !important;
    }
    .gallery-disclaimer-text {
        font-size: 14px !important;
    }
    .gallery-disclaimer-footer {
        margin-top: 30px !important;
    }
}
</style>
<!-- Main Content Start  -->
<main>
    <nav class="pageTitle" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color: #000000 !important; text-decoration: none;">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page" style="color: rgb(176, 96, 128) !important;">Gallery</li>
        </ol>
    </nav>

    <section class="container-fluid page-title-section">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="title-block text-center">
                        <h1 style="color: #000000 !important;"><?php echo esc_html( jajini_get_gallery_field( 'hero', 'title' ) ); ?></h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container-fluid mainContent faq-page-content gallery-page-content">
        <div class="container">
            <?php
            $gal_disclaimer = jajini_get_gallery_field( 'hero', 'disclaimer', 'Individual results vary. All images are of Ms Varghese’s own patients, published with consent, and have not been retouched.' );
            if ( ! empty( $gal_disclaimer ) ) :
            ?>
            <div class="row justify-content-center gallery-disclaimer-wrap">
                <div class="col-12 col-lg-11 col-xl-10">
                    <div class="gallery-disclaimer-banner">
                        <div class="gallery-disclaimer-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:22px!important;height:22px!important;min-width:22px!important;max-width:22px!important;stroke:#b06080;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                        </div>
                        <div class="gallery-disclaimer-content">
                            <span class="gallery-disclaimer-heading">Clinical Disclosure &amp; Patient Consent</span>
                            <p class="gallery-disclaimer-text"><?php echo esc_html( $gal_disclaimer ); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="row g-4 gy-5">
                <?php
                $gallery_items = jajini_get_gallery_items();
                foreach ( $gallery_items as $item ) :
                    $title  = isset( $item['title'] ) ? $item['title'] : '';
                    $before = isset( $item['before_image'] ) ? $item['before_image'] : '';
                    $after  = isset( $item['after_image'] ) ? $item['after_image'] : '';
                ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-4">
                    <div class="before-after-item">
                        <?php if ( ! empty( $before ) && ! empty( $after ) ) : ?>
                            <div class="twentytwenty-container">
                                <img src="<?php echo esc_url( $before ); ?>" loading="lazy" alt="Before" />
                                <img src="<?php echo esc_url( $after ); ?>" loading="lazy" alt="After" />
                            </div>
                        <?php elseif ( ! empty( $before ) ) : ?>
                            <div class="single-gallery-item">
                                <img src="<?php echo esc_url( $before ); ?>" loading="lazy" alt="" />
                            </div>
                        <?php elseif ( ! empty( $after ) ) : ?>
                            <div class="single-gallery-item">
                                <img src="<?php echo esc_url( $after ); ?>" loading="lazy" alt="" />
                            </div>
                        <?php endif; ?>
                        <?php if ( ! empty( $title ) ) : ?>
                            <p class="text-center mt-3 mb-4 fw-semibold gallery-item-title" style="color:#b06080; font-size:18px; line-height: 1.4; margin-bottom: 35px !important;"><?php echo esc_html( $title ); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php
            $gal_bottom_note = jajini_get_gallery_field( 'hero', 'bottom_note', 'Surgical and non-surgical outcomes depend on individual anatomy, tissue healing characteristics, and personal medical history. A comprehensive personal consultation is essential to evaluate individual suitability and discuss tailored treatment options.' );
            if ( ! empty( $gal_bottom_note ) ) :
            ?>
            <div class="row justify-content-center">
                <div class="col-12 col-lg-11 col-xl-10">
                    <div class="gallery-disclaimer-footer">
                        <p><strong>Please note:</strong> <?php echo esc_html( $gal_bottom_note ); ?></p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
      </section>

    <!-- CTA SECTION -->
        <!-- CTA SECTION -->
    <section class="gallery-cta-wrap">
        <div class="gallery-cta-card" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/images/cta-background.jpg' ); ?>');">
            <div class="gallery-cta-content">
                <h2>Book a<br>Consultation</h2>
                <p>Treat yourself to a beautiful appearance and<br>the self-confidence to match.</p>
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="gallery-cta-btn">Book a Consultation</a>
                <p class="gallery-cta-sub">Send us a message or give us a call.<br>We're eager to help however we can!</p>
            </div>
        </div>
    </section>

</main>


<!-- Main Content End  -->

<!-- event.move plugin -->
<script src="<?php echo esc_url( get_template_directory_uri() . '/plugins/twentytwenty/js/jquery.event.move.js' ); ?>"></script>

<!-- twentytwenty plugin -->
<script src="<?php echo esc_url( get_template_directory_uri() . '/plugins/twentytwenty/js/jquery.twentytwenty.js' ); ?>"></script>
<script>
jQuery(document).ready(function($){
  function initGalleryTwentyTwenty() {
    $(".twentytwenty-container").each(function(){
      var $el = $(this);
      if (!$el.data('plugin_twentytwenty') && !$el.parent().hasClass('twentytwenty-wrapper')) {
        $el.twentytwenty({
          default_offset_pct: 0.5,
          orientation: 'horizontal'
        });
      }
    });
  }

  initGalleryTwentyTwenty();

  $(window).on('load resize', function() {
    initGalleryTwentyTwenty();
    $(window).trigger('resize.twentytwenty');
  });
});
</script>
<?php include 'footer.php' ;?>