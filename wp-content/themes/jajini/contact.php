<?php
/**
 * Template Name: Contact
 */
include 'header.php' ;?>

<style>
    .procedure-hero-section {
        background-color: #fbf8f5 !important;
        padding: 70px 0 45px 0 !important;
        position: relative;
        overflow: hidden;
        border-bottom: 1px solid #f0ebe4;
        margin-bottom: 30px !important;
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
    @media (min-width: 992px) {
        .contact-page-content .custom-container,
        .page-title-section .custom-container,
        .pageTitle .custom-container,
        .procedure-hero-section .custom-container {
            max-width: calc(100% - 130px) !important;
            width: calc(100% - 130px) !important;
            margin-left: 90px !important;
            margin-right: 40px !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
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

    /* All text elements in contact page forced to black */
    .pageTitle .breadcrumb-item.active,
    .pageTitle .breadcrumb-item.active * {
        color: rgb(176, 96, 128) !important;
        font-weight: 500 !important;
    }
    .page-title-section h1,
    .page-title-section .title-block h1,
    .contact-page-content h1,
    .contact-page-content h2,
    .contact-page-content h3,
    .contact-page-content h4,
    .contact-page-content h5,
    .contact-page-content h6,
    .contact-page-content .title {
        font-family: 'Cormorant Garamond', serif !important;
    }
    .pageTitle *,
    .page-title-section p,
    .contact-page-content,
    .contact-page-content p,
    .contact-page-content a,
    .contact-page-content li,
    .contact-page-content label,
    .contact-page-content input,
    .contact-page-content textarea,
    .contact-page-content select,
    .contact-page-content .wpcf7-form-control,
    .contact-page-content span {
        color: #000000 !important;
        font-family: 'Manrope', sans-serif !important;
    }
    /* Contact Form Label & Input Styling - Increased gaps between headings and inputs */
    .contact-form label,
    .contact-form .form-label,
    .contact-form .wpcf7-list-item-label,
    .contact-page-content .contact-form label {
        font-size: 17px !important;
        font-weight: 500 !important;
        color: #000000 !important;
        font-family: 'Manrope', sans-serif !important;
        text-transform: none !important;
        margin-bottom: 12px !important;
        display: block !important;
        line-height: 1.4 !important;
    }
    .contact-form .form-group,
    .contact-page-content .contact-form .form-group {
        margin-bottom: 18px !important;
    }
    .contact-form input,
    .contact-form input.form-control,
    .contact-form select,
    .contact-form select.form-control,
    .contact-form .wpcf7-form-control:not(textarea),
    .contact-page-content .contact-form input,
    .contact-page-content .contact-form input.form-control,
    .contact-page-content .contact-form select {
        font-size: 16px !important;
        font-weight: 500 !important;
        color: #000000 !important;
        font-family: 'Manrope', sans-serif !important;
        text-transform: none !important;
        height: 56px !important;
        padding: 10px 22px !important;
    }
    .contact-form textarea,
    .contact-form textarea.form-control,
    .contact-page-content .contact-form textarea,
    .contact-page-content .contact-form textarea.form-control,
    .jajini-ajax-contact-form textarea {
        height: 150px !important;
        min-height: 150px !important;
        padding: 14px 22px !important;
        font-size: 16px !important;
        font-weight: 500 !important;
        color: #000000 !important;
        font-family: 'Manrope', sans-serif !important;
        text-transform: none !important;
        resize: vertical !important;
    }
    .contact-form select,
    .contact-form select.form-select,
    .contact-page-content .contact-form select {
        height: 56px !important;
        padding: 10px 22px !important;
        font-size: 16px !important;
        font-weight: 500 !important;
        color: #000000 !important;
        font-family: 'Manrope', sans-serif !important;
        text-transform: none !important;
        background-color: #ffffff !important;
        border: 1px solid rgba(0, 0, 0, 0.2) !important;
        border-radius: 4px !important;
        cursor: pointer !important;
    }
    .contact-form input::placeholder,
    .contact-form textarea::placeholder,
    .contact-form .form-control::placeholder {
        font-size: 16px !important;
        font-weight: 400 !important;
        text-transform: none !important;
    }
    .contact-form .button_box {
        margin-top: 15px !important;
    }
    .contact-form i,
    .contact-form .fas,
    .contact-form .far,
    .contact-form .fab,
    .contact-form .fa {
        font-family: "Font Awesome 5 Free" !important;
        font-weight: 900 !important;
    }
    .contact-page-content a,
    .contact-page-content a,
    .contact-page-content address a {
        text-decoration: none !important;
        color: #000000 !important;
        transition: color 0.3s ease, opacity 0.3s ease !important;
    }
    .contact-page-content a[href^="tel:"]:hover,
    .contact-page-content a[href^="mailto:"]:hover,
    .contact-page-content address a[href^="tel:"]:hover,
    .contact-page-content address a[href^="mailto:"]:hover {
        color: #b06080 !important;
        text-decoration: none !important;
    }
    /* Location Name / Address Details set to black */
    .contact-page-content address h3,
    .location-name-text {
        color: #000000 !important;
    }
    /* Location Badge color set to rgb(176, 96, 128) */
    .location-badge-text,
    .contact-page-content address h3 span.location-badge-text {
        color: rgb(176, 96, 128) !important;
    }
    /* Cloudflare Turnstile */
    .contact-form .cf-turnstile,
    .contact-page-content .cf-turnstile {
        margin-top: 8px !important;
        margin-bottom: 4px !important;
    }
    /* Contact Form Privacy Notice */
    .contact-form-privacy-notice,
    .contact-page-content .contact-form-privacy-notice {
        font-family: 'Manrope', sans-serif !important;
        font-size: 14px !important;
        line-height: 1.6 !important;
        color: #555555 !important;
        margin: 6px 0 0 0 !important;
    }
    .contact-page-content .contact-form-privacy-notice a,
    .contact-form .contact-form-privacy-notice a,
    .contact-form-privacy-notice .privacy-policy-link {
        color: rgb(176, 96, 128) !important;
        text-decoration: underline !important;
        font-weight: 500 !important;
        transition: color 0.3s ease !important;
    }
    .contact-page-content .contact-form-privacy-notice a:hover,
    .contact-form .contact-form-privacy-notice a:hover,
    .contact-form-privacy-notice .privacy-policy-link:hover {
        color: #000000 !important;
        text-decoration: underline !important;
    }
    /* Submit Button Styling matching reference image: Black rectangular outline, black text & arrow, no animation */
    .contact-page-content .contact-form .button-link,
    .contact-form .button-link,
    .button_box .button-link {
        color: #000000 !important;
        background-color: transparent !important;
        background: transparent !important;
        border: 1.5px solid #000000 !important;
        border-radius: 0px !important;
        font-family: 'Manrope', sans-serif !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        letter-spacing: 2px !important;
        text-transform: uppercase !important;
        text-decoration: none !important;
        white-space: nowrap !important;
        min-height: 48px !important;
        padding: 12px 28px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 10px !important;
        box-shadow: none !important;
        animation: none !important;
        transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease !important;
    }

    .contact-page-content .contact-form .button-link span,
    .contact-form .button-link span {
        color: #000000 !important;
        font-family: 'Manrope', sans-serif !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        letter-spacing: 2px !important;
        text-transform: uppercase !important;
        transition: color 0.3s ease !important;
    }

    .contact-page-content .contact-form .button-link .btn-arrow,
    .contact-form .button-link .btn-arrow,
    .contact-page-content .contact-form .button-link svg.btn-arrow,
    .contact-form .button-link svg.btn-arrow,
    .contact-page-content .contact-form .button-link i,
    .contact-form .button-link i {
        color: #000000 !important;
        fill: #000000 !important;
        display: inline-flex !important;
        align-items: center !important;
        vertical-align: middle !important;
        animation: none !important;
        transition: color 0.3s ease, fill 0.3s ease !important;
    }

    .contact-page-content .contact-form .button-link:hover,
    .contact-form .button-link:hover,
    .button_box .button-link:hover {
        background-color: rgb(176, 96, 128) !important;
        background: rgb(176, 96, 128) !important;
        border-color: rgb(176, 96, 128) !important;
        color: #ffffff !important;
        animation: none !important;
        box-shadow: 0 4px 15px rgba(176, 96, 128, 0.3) !important;
    }

    .contact-page-content .contact-form .button-link:hover span,
    .contact-form .button-link:hover span,
    .contact-page-content .contact-form .button-link:hover .btn-arrow,
    .contact-form .button-link:hover .btn-arrow,
    .contact-page-content .contact-form .button-link:hover svg.btn-arrow,
    .contact-form .button-link:hover svg.btn-arrow,
    .contact-page-content .contact-form .button-link:hover svg.btn-arrow polygon,
    .contact-form .button-link:hover svg.btn-arrow polygon,
    .contact-page-content .contact-form .button-link:hover i,
    .contact-form .button-link:hover i {
        color: #ffffff !important;
        fill: #ffffff !important;
        animation: none !important;
    }

    @keyframes jajini-spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .contact-page-content .contact-form .button-link .btn-spinner,
    .contact-form .button-link .btn-spinner,
    .button_box .button-link .btn-spinner {
        display: inline-block !important;
        vertical-align: middle !important;
        animation: jajini-spin 1s linear infinite !important;
        color: inherit !important;
    }

    .contact-page-content .contact-form .button-link:disabled,
    .contact-form .button-link:disabled,
    .button_box .button-link:disabled {
        opacity: 0.75 !important;
        cursor: not-allowed !important;
        pointer-events: none !important;
    }

    .contact-page-content address .sp-line {
        background-color: #000000 !important;
    }
    .contact-page-content address hr {
        border-color: #000000 !important;
    }
    /* Spacing between address column & contact form */
    @media (min-width: 992px) {
        .contact-page-content .contact-form {
            padding-left: 55px !important;
        }
    }
    @media (max-width: 991px) {
        .contact-page-content .contact-form {
            margin-top: 50px !important;
        }
    }

    /* 3-Column Clinic Maps Section */
    .contact-maps-section {
        margin-top: 55px !important;
        margin-bottom: 25px !important;
        padding-top: 10px;
    }
    .contact-maps-section .section-header {
        margin-bottom: 24px;
    }
    .contact-maps-section,
    .contact-maps-section *,
    .contact-map-card,
    .contact-map-card *,
    .contact-map-card h1,
    .contact-map-card h2,
    .contact-map-card h3,
    .contact-map-card h4,
    .contact-map-card h5,
    .contact-map-card h6,
    .contact-map-card p,
    .contact-map-card span,
    .contact-map-card a,
    .contact-map-card .contact-map-title,
    .contact-map-card .contact-map-address,
    .contact-map-card .contact-map-badge,
    .contact-map-card .contact-map-directions-link,
    .contact-map-card .contact-map-directions-link span,
    .contact-maps-section .section-title,
    .contact-maps-section .section-subtitle {
        font-family: 'Manrope', sans-serif !important;
    }
    .contact-maps-section .section-subtitle {
        font-size: 13px !important;
        font-weight: 700 !important;
        letter-spacing: 1.5px !important;
        text-transform: uppercase !important;
        color: rgb(176, 96, 128) !important;
        display: block;
        margin-bottom: 4px;
    }
    .contact-maps-section .section-title {
        font-size: clamp(22px, 2.2vw, 28px) !important;
        font-weight: 700 !important;
        color: #1e1e1e !important;
        margin: 0 !important;
        line-height: 1.3 !important;
    }
    .contact-map-card {
        background: #ffffff !important;
        border: 1px solid #e8e2dc !important;
        border-radius: 14px !important;
        overflow: hidden !important;
        display: flex !important;
        flex-direction: column !important;
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease, border-color 0.3s ease !important;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04) !important;
        height: 100% !important;
    }
    .contact-map-card:hover {
        transform: translateY(-5px) !important;
        box-shadow: 0 12px 30px rgba(176, 96, 128, 0.12) !important;
        border-color: rgba(176, 96, 128, 0.4) !important;
    }
    .contact-map-header {
        padding: 20px 22px 18px !important;
        background: #fbf8f5 !important;
        border-bottom: 1px solid #f0ebe4 !important;
        flex-shrink: 0 !important;
    }
    .contact-map-badge {
        display: inline-block !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        letter-spacing: 1.2px !important;
        text-transform: uppercase !important;
        color: rgb(176, 96, 128) !important;
        margin-bottom: 5px !important;
        line-height: 1.2 !important;
    }
    .contact-map-title {
        font-size: 18px !important;
        font-weight: 700 !important;
        color: #1e1e1e !important;
        margin: 0 !important;
        line-height: 1.35 !important;
        letter-spacing: -0.01em !important;
    }
    .contact-map-frame {
        position: relative !important;
        width: 100% !important;
        height: 320px !important;
        background: #f3eee9 !important;
        flex-grow: 1 !important;
    }
    .contact-map-frame iframe {
        width: 100% !important;
        height: 100% !important;
        border: 0 !important;
        display: block !important;
    }
    .contact-map-footer {
        padding: 14px 20px !important;
        background: #ffffff !important;
        border-top: 1px solid #f0ebe4 !important;
        text-align: center !important;
    }
    .contact-map-directions-link {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        letter-spacing: 0.3px !important;
        color: #1e1e1e !important;
        text-decoration: none !important;
        transition: color 0.25s ease !important;
        line-height: 1 !important;
    }
    .contact-map-directions-link span {
        font-size: 13.5px !important;
        font-weight: 600 !important;
        color: inherit !important;
        display: inline-block !important;
        line-height: 1 !important;
    }
    .contact-map-directions-link svg,
    .contact-map-card .contact-map-footer svg,
    .contact-map-card svg,
    .contact-maps-section svg {
        width: 16px !important;
        height: 16px !important;
        min-width: 16px !important;
        max-width: 16px !important;
        min-height: 16px !important;
        max-height: 16px !important;
        display: inline-block !important;
        vertical-align: middle !important;
        flex-shrink: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    .contact-map-directions-link svg.contact-map-ext-icon {
        width: 14px !important;
        height: 14px !important;
        min-width: 14px !important;
        max-width: 14px !important;
        min-height: 14px !important;
        max-height: 14px !important;
        transition: transform 0.25s ease !important;
    }
    .contact-map-directions-link:hover {
        color: rgb(176, 96, 128) !important;
        text-decoration: none !important;
    }
    .contact-map-directions-link:hover svg.contact-map-ext-icon {
        transform: translate(2px, -2px) !important;
    }
</style>

<!-- Main Content Start  -->

<main>

    <nav class="pageTitle" aria-label="breadcrumb">
        <div class="custom-container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color: #000000 !important; text-decoration: none;">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page" style="color: rgb(176, 96, 128) !important;">Contact</li>
            </ol>
        </div>
    </nav>

    <section class="container-fluid procedure-hero-section">
        <div class="container-fluid custom-container">
            <div class="row align-items-center g-4 g-lg-5">
                <!-- Left Column: Title & Description -->
                <div class="col-12 col-lg-6">
                    <h1 class="procedure-hero-title">
                        <?php echo esc_html( jajini_get_contact_field( 'hero', 'title', 'Contact' ) ); ?>
                    </h1>

                    <div class="procedure-hero-desc">
                        <?php
                        $cnt_hero_desc = jajini_get_contact_field( 'hero', 'desc', '' );
                        if ( empty( $cnt_hero_desc ) ) {
                            $cnt_hero_desc = jajini_get_contact_field( 'hero', 'subtitle', 'Discreet, personalised care across leading London locations. Appointments can be arranged directly with your preferred clinic.' );
                        }
                        ?>
                        <p><?php echo esc_html( $cnt_hero_desc ); ?></p>
                    </div>
                </div>

                <!-- Right Column: Lead Clinical Photo -->
                <div class="col-12 col-lg-6">
                    <div class="procedure-hero-image-card">
                        <?php
                        $cnt_hero_img = jajini_get_contact_field( 'hero', 'image', '' );
                        if ( empty( $cnt_hero_img ) ) {
                            $cnt_hero_img = get_template_directory_uri() . '/images/doctifyjajini4.jpg';
                        }
                        ?>
                        <img src="<?php echo esc_url( $cnt_hero_img ); ?>" alt="<?php echo esc_attr( jajini_get_contact_field( 'hero', 'title', 'Contact' ) ); ?>">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container-fluid mainContent contact-page-content">
        <div class="container-fluid custom-container">
            <div class="row">
                <div class="col-12 col-sm-12 col-md-12 col-lg-6">
                    <address>
                        <h2 class="title"><?php echo esc_html( jajini_get_contact_field( 'hero', 'heading' ) ); ?></h2>
                        <br>
                        <p><?php echo esc_html( jajini_get_contact_field( 'hero', 'subtitle' ) ); ?></p>

                        <div class="sp-line" data-aos="fade-up"></div>

                        <?php
                        $locations = jajini_get_contact_locations();
                        foreach ( $locations as $index => $loc ) :
                            $badge      = isset( $loc['badge'] ) ? $loc['badge'] : '';
                            $name       = isset( $loc['name'] ) ? $loc['name'] : '';
                            $phone      = isset( $loc['phone'] ) ? $loc['phone'] : '';
                            $email      = isset( $loc['email'] ) ? $loc['email'] : '';
                            $sec_phone  = isset( $loc['secretary_phone'] ) ? $loc['secretary_phone'] : '';
                            $pers_email = isset( $loc['personal_email'] ) ? $loc['personal_email'] : '';
                        ?>
                            <h3>
                                <?php if ( ! empty( $badge ) ) : ?>
                                    <span class="location-badge-text" style="color: rgb(176, 96, 128) !important;"><?php echo esc_html( $badge ); ?></span>
                                <?php endif; ?>
                                <span class="location-name-text" style="color: #000000 !important;"><?php echo nl2br( esc_html( $name ) ); ?></span>
                                <?php if ( ! empty( $phone ) ) : ?>
                                    <br>T: <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9\+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
                                <?php endif; ?>
                                <?php if ( ! empty( $email ) ) : ?>
                                    <br>T: <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
                                <?php endif; ?>
                            </h3>
                            <?php if ( ! empty( $sec_phone ) ) : ?>
                                <p>Private Secretary: <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9\+]/', '', $sec_phone ) ); ?>"><?php echo esc_html( $sec_phone ); ?></a></p>
                            <?php endif; ?>
                            <?php if ( ! empty( $pers_email ) ) : ?>
                                <p>Personal Email: <a href="mailto:<?php echo esc_attr( $pers_email ); ?>"><?php echo esc_html( $pers_email ); ?></a></p>
                            <?php endif; ?>
                            <?php if ( $index < count( $locations ) - 1 ) : ?>
                                <hr>
                            <?php endif; ?>
                        <?php endforeach; ?>

                    </address>
                </div>

                <div class="col-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="contact-form">
                        <?php echo do_shortcode( '[jajini_contact_form]' ); ?>
                    </div>
                </div>

                <!-- 3-COLUMN MAPS SECTION -->
                <?php
                $contact_maps = jajini_get_contact_maps();
                if ( ! empty( $contact_maps ) ) :
                ?>
                <div class="col-12">
                    <div class="contact-maps-section" data-aos="fade-up">
                        <div class="section-header">
                            <span class="section-subtitle">Locations &amp; Access</span>
                            <h2 class="section-title">Our Clinic Locations on Map</h2>
                        </div>
                        <div class="row g-4">
                            <?php foreach ( $contact_maps as $cmap ) : ?>
                                <div class="col-12 col-md-6 col-lg-4 d-flex">
                                    <div class="contact-map-card w-100">
                                        <div class="contact-map-header">
                                            <span class="contact-map-badge"><?php echo esc_html( $cmap['badge'] ); ?></span>
                                            <h3 class="contact-map-title"><?php echo esc_html( $cmap['title'] ); ?></h3>
                                        </div>
                                        <div class="contact-map-frame">
                                            <iframe src="<?php echo esc_url( $cmap['src'] ); ?>" width="100%" height="320" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                        </div>
                                        <div class="contact-map-footer">
                                            <a href="<?php echo esc_url( $cmap['link'] ); ?>" target="_blank" rel="noopener noreferrer" class="contact-map-directions-link">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="contact-map-pin-icon" style="width:16px!important;height:16px!important;min-width:16px!important;max-width:16px!important;min-height:16px!important;max-height:16px!important;color:rgb(176,96,128);stroke:rgb(176,96,128);display:inline-block;vertical-align:middle;flex-shrink:0;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                                <span>Get Directions</span>
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="contact-map-ext-icon" style="width:14px!important;height:14px!important;min-width:14px!important;max-width:14px!important;min-height:14px!important;max-height:14px!important;display:inline-block;vertical-align:middle;flex-shrink:0;"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                                            </a>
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

</main>
<!-- Main Content End  -->

<?php include 'footer.php' ;?>