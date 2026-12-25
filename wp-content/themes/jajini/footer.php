<?php
$f_opts = stripslashes_deep( get_option( 'jajini_footer_options', [] ) );
$f_uri  = get_template_directory_uri();

/* ── About Column ─────────────────────────────────────────────── */
$f_logo          = ! empty( $f_opts['logo_url'] )     ? $f_opts['logo_url']     : $f_uri . '/images/logo-white.svg';
$f_about_text    = stripslashes( ( isset( $f_opts['about_text'] )    && '' !== $f_opts['about_text'] )    ? $f_opts['about_text']    : "Ms Jajini Varghese is a leading, UK trained consultant oncoplastic breast surgeon based in London with over 15 years' experience." );
$f_about_btn_txt = ( isset( $f_opts['about_btn_text'] ) && '' !== $f_opts['about_btn_text'] ) ? $f_opts['about_btn_text'] : 'More about us';
$f_about_btn_url = ! empty( $f_opts['about_btn_url'] ) ? $f_opts['about_btn_url'] : home_url( '/about/' );

/* ── Central London ────────────────────────────────────────────── */
$f_central_title   = ( isset( $f_opts['central_title'] )   && '' !== $f_opts['central_title'] )   ? $f_opts['central_title']   : 'The London Breast Institute';
$f_central_address = stripslashes( ( isset( $f_opts['central_address'] ) && '' !== $f_opts['central_address'] ) ? $f_opts['central_address'] : "HCA Women's Health Centre <br>27–29 Harley Street, London W1G 9QP" );
$f_central_tel     = ( isset( $f_opts['central_tel'] )     && '' !== $f_opts['central_tel'] )     ? $f_opts['central_tel']     : '+44 (0)20 7034 5175';
$f_central_email   = ( isset( $f_opts['central_email'] )   && '' !== $f_opts['central_email'] )   ? $f_opts['central_email']   : 'msvarghesespa@hcahealthcare.co.uk';

/* ── North London – Location 1 ─────────────────────────────────── */
$f_nl1_title   = ( isset( $f_opts['nl1_title'] )   && '' !== $f_opts['nl1_title'] )   ? $f_opts['nl1_title']   : 'Royal Free Hospital Private Patients Unit';
$f_nl1_address = stripslashes( ( isset( $f_opts['nl1_address'] ) && '' !== $f_opts['nl1_address'] ) ? $f_opts['nl1_address'] : 'Pond Street <br> London NW3 2QG' );
$f_nl1_tel     = ( isset( $f_opts['nl1_tel'] )     && '' !== $f_opts['nl1_tel'] )     ? $f_opts['nl1_tel']     : '+44 (0)20 7317 7751';
$f_nl1_email1  = ( isset( $f_opts['nl1_email1'] )  && '' !== $f_opts['nl1_email1'] )  ? $f_opts['nl1_email1']  : 'rf-tr.privateenquiries@nhs.net';
$f_nl1_email2  = ( isset( $f_opts['nl1_email2'] )  && '' !== $f_opts['nl1_email2'] )  ? $f_opts['nl1_email2']  : 'londonppu@gmail.com';
$f_nl1_sec_tel = ( isset( $f_opts['nl1_sec_tel'] ) && '' !== $f_opts['nl1_sec_tel'] ) ? $f_opts['nl1_sec_tel'] : '07956 159701';

/* ── North London – Location 2 ─────────────────────────────────── */
$f_nl2_title   = ( isset( $f_opts['nl2_title'] )   && '' !== $f_opts['nl2_title'] )   ? $f_opts['nl2_title']   : 'Hadley Wood Hospital';
$f_nl2_address = stripslashes( ( isset( $f_opts['nl2_address'] ) && '' !== $f_opts['nl2_address'] ) ? $f_opts['nl2_address'] : '52 Moxon Street <br> Barnet EN5 5TS' );
$f_nl2_tel     = ( isset( $f_opts['nl2_tel'] )     && '' !== $f_opts['nl2_tel'] )     ? $f_opts['nl2_tel']     : '+44 (0)20 4502 7125';
$f_nl2_email1  = ( isset( $f_opts['nl2_email1'] )  && '' !== $f_opts['nl2_email1'] )  ? $f_opts['nl2_email1']  : 'rf-tr.privateenquiries@nhs.net';
$f_nl2_email2  = ( isset( $f_opts['nl2_email2'] )  && '' !== $f_opts['nl2_email2'] )  ? $f_opts['nl2_email2']  : 'londonppu@gmail.com';

/* ── Social URLs ───────────────────────────────────────────────── */
$f_facebook  = ! empty( $f_opts['facebook_url'] )  ? $f_opts['facebook_url']  : 'https://www.facebook.com/people/Jajini-Varghese/100068211019536/';
$f_instagram = ! empty( $f_opts['instagram_url'] ) ? $f_opts['instagram_url'] : 'https://www.instagram.com/jajiniplaz/';
$f_linkedin  = ! empty( $f_opts['linkedin_url'] )  ? $f_opts['linkedin_url']  : 'https://www.linkedin.com/in/jajini2209/';
$f_twitter   = ! empty( $f_opts['twitter_url'] )   ? $f_opts['twitter_url']   : 'https://x.com/';

/* ── Copyright ─────────────────────────────────────────────────── */
$f_copyright = stripslashes( ( isset( $f_opts['copyright_text'] ) && '' !== $f_opts['copyright_text'] )
    ? $f_opts['copyright_text']
    : '<span class="digits">&copy;' . date_i18n( 'Y' ) . '</span> Ms Jajini Varghese. All Right Reserved.' );

/* ── Conditions List ───────────────────────────────────────────── */
$f_conditions_raw = function_exists( 'jajini_get_all_conditions' ) ? jajini_get_all_conditions() : [];
$f_conditions     = [];
if ( ! empty( $f_conditions_raw ) && is_array( $f_conditions_raw ) ) {
    foreach ( $f_conditions_raw as $c_slug => $c_item ) {
        $c_title = isset( $c_item['title'] ) && ! empty( $c_item['title'] ) ? $c_item['title'] : ucwords( str_replace( '-', ' ', $c_slug ) );
        $c_url   = function_exists( 'jajini_get_condition_url' ) ? jajini_get_condition_url( $c_slug ) : home_url( '/conditions/' . $c_slug . '/' );
        $f_conditions[] = [
            'title' => $c_title,
            'url'   => $c_url,
        ];
    }
}
if ( empty( $f_conditions ) ) {
    $f_conditions = [
        [ 'title' => 'Benign Breast Disease', 'url' => home_url( '/conditions/benign-breast-disease/' ) ],
        [ 'title' => 'Breast Asymmetry',      'url' => home_url( '/conditions/breast-asymmetry/' ) ],
        [ 'title' => 'Breast Cancer',         'url' => home_url( '/conditions/breast-cancer/' ) ],
        [ 'title' => 'Breast Cysts',          'url' => home_url( '/conditions/breast-cysts/' ) ],
        [ 'title' => 'Capsular Contracture',  'url' => home_url( '/conditions/capsular-contracture/' ) ],
        [ 'title' => 'Dense Breasts',         'url' => home_url( '/conditions/dense-breasts/' ) ],
        [ 'title' => 'Fibroadenoma',          'url' => home_url( '/conditions/fibroadenoma/' ) ],
        [ 'title' => 'Mastalgia',             'url' => home_url( '/conditions/mastalgia/' ) ],
        [ 'title' => 'Mastitis',              'url' => home_url( '/conditions/mastitis/' ) ],
        [ 'title' => 'Tuberous Breasts',      'url' => home_url( '/conditions/tuberous-breasts/' ) ],
    ];
}

/* ── Procedures List (Verified Canonical 200 URLs) ─────────────── */
$f_procedures = [
    [
        'title' => 'Breast Augmentation',
        'url'   => home_url( '/procedures/breast-augmentation/' ),
    ],
    [
        'title' => 'Breast Conserving Surgery',
        'url'   => home_url( '/procedures/breast-conserving-surgery-in-london/' ),
    ],
    [
        'title' => 'Breast Implant Exchange',
        'url'   => home_url( '/procedures/breast-implant-exchange/' ),
    ],
    [
        'title' => 'Breast Implant Removal',
        'url'   => home_url( '/procedures/breast-implant-removal/' ),
    ],
    [
        'title' => 'Breast Reduction Surgery',
        'url'   => home_url( '/procedures/breast-reduction-surgery/' ),
    ],
    [
        'title' => 'Breast Uplift (Mastopexy)',
        'url'   => home_url( '/procedures/breast-uplift/' ),
    ],
    [
        'title' => 'Chest Wall Perforator Flaps',
        'url'   => home_url( '/procedures/chest-wall-perforator-flaps/' ),
    ],
    [
        'title' => 'Fat Transfer',
        'url'   => home_url( '/procedures/fat-transfer/' ),
    ],
    [
        'title' => 'Mastectomy & Reconstruction',
        'url'   => home_url( '/procedures/mastectomy-and-reconstructive/' ),
    ],
    [
        'title' => 'Therapeutic Mammoplasty',
        'url'   => home_url( '/procedures/therapeutic-mammoplasty/' ),
    ],
];
?>
<style>
/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
   FOOTER 5-COLUMN BULLETPROOF LAYOUT
   ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
.theme-footer {
    position: relative !important;
    background-color: #0c0c0c !important;
    padding-top: 60px !important;
    padding-bottom: 0 !important;
    font-family: 'Manrope', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
    color: #ffffff !important;
    box-sizing: border-box !important;
    width: 100% !important;
    overflow-x: hidden !important;
}
.theme-footer * {
    box-sizing: border-box !important;
}

@media (min-width: 992px) {
    .theme-footer .custom-container,
    .theme-footer .container.custom-container {
        margin-left: 95px !important;
        margin-right: auto !important;
        max-width: calc(100% - 150px) !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
        box-sizing: border-box !important;
    }
    .theme-footer .footer-main-flex {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        align-items: flex-start !important;
        justify-content: space-between !important;
        gap: 16px !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }
    .theme-footer .footer-col-logo {
        flex: 0 0 25% !important;
        max-width: 25% !important;
        width: 25% !important;
    }
    .theme-footer .footer-col-conditions {
        flex: 0 0 15% !important;
        max-width: 15% !important;
        width: 15% !important;
    }
    .theme-footer .footer-col-procedures {
        flex: 0 0 20% !important;
        max-width: 20% !important;
        width: 20% !important;
    }
    .theme-footer .footer-col-quicklinks {
        flex: 0 0 12% !important;
        max-width: 12% !important;
        width: 12% !important;
    }
    .theme-footer .footer-col-address {
        flex: 0 0 26% !important;
        max-width: 26% !important;
        width: 26% !important;
    }
}

@media (max-width: 991.98px) {
    .theme-footer .custom-container,
    .theme-footer .container.custom-container {
        margin-left: auto !important;
        margin-right: auto !important;
        max-width: 100% !important;
        padding-left: 20px !important;
        padding-right: 20px !important;
    }
    .theme-footer .footer-main-flex {
        display: flex !important;
        flex-direction: column !important;
        gap: 25px !important;
        width: 100% !important;
    }
    .theme-footer .footer-col-logo,
    .theme-footer .footer-col-conditions,
    .theme-footer .footer-col-procedures,
    .theme-footer .footer-col-quicklinks,
    .theme-footer .footer-col-address {
        flex: 0 0 100% !important;
        max-width: 100% !important;
        width: 100% !important;
        text-align: left !important;
    }
}

.theme-footer .footer-col-logo .footer-logo img {
    max-width: 260px !important;
    width: 100% !important;
    height: auto !important;
    display: block !important;
}
.theme-footer .footer-about .footer-text p {
    color: #ffffff !important;
    font-size: 16px !important;
    font-weight: 300 !important;
    line-height: 27px !important;
    margin-top: 14px !important;
    margin-bottom: 18px !important;
    max-width: 90% !important;
}
.theme-footer .footer-main-flex h4 {
    color: #ffffff !important;
    font-size: 20px !important;
    font-weight: 600 !important;
    line-height: 1.3 !important;
    margin-bottom: 18px !important;
    text-align: left !important;
}
.theme-footer .footer-main-flex ul.links-list {
    list-style: none !important;
    padding: 0 !important;
    margin: 0 !important;
    text-align: left !important;
}
.theme-footer .footer-main-flex ul.links-list li {
    margin-bottom: 8px !important;
    text-align: left !important;
}
.theme-footer .footer-main-flex ul.links-list li a {
    color: #ffffff !important;
    font-size: 16px !important;
    font-weight: 300 !important;
    line-height: 28px !important;
    text-decoration: none !important;
    transition: color 0.2s ease !important;
    display: inline-block !important;
}
.theme-footer .footer-main-flex ul.links-list li a:hover {
    color: #F8C8DC !important;
}
.theme-footer .footer-col-address h5.addr-region {
    color: #ffffff !important;
    font-size: 20px !important;
    font-weight: 600 !important;
    margin-bottom: 10px !important;
    text-align: left !important;
}
.theme-footer .footer-col-address h6.clinic-name {
    color: rgb(192, 86, 109) !important;
    font-size: 16px !important;
    font-weight: 600 !important;
    margin-bottom: 5px !important;
    text-align: left !important;
}
.theme-footer .footer-col-address p.clinic-street {
    color: #ffffff !important;
    font-size: 16px !important;
    font-weight: 300 !important;
    line-height: 26px !important;
    margin: 0 0 6px 0 !important;
    text-align: left !important;
}
.theme-footer .footer-col-address ul.clinic-contact {
    list-style: none !important;
    padding: 0 !important;
    margin: 0 !important;
    text-align: left !important;
}
.theme-footer .footer-col-address ul.clinic-contact li {
    font-size: 16px !important;
    font-weight: 300 !important;
    line-height: 26px !important;
    color: #ffffff !important;
    text-align: left !important;
    margin-bottom: 3px !important;
}
.theme-footer .footer-col-address ul.clinic-contact li a {
    color: #ffffff !important;
    text-decoration: none !important;
}
.theme-footer .footer-col-address ul.clinic-contact li a:hover {
    color: #F8C8DC !important;
}
.theme-footer .footer-social-block {
    width: 100% !important;
    margin-top: 35px !important;
    padding-top: 25px !important;
    border-top: 1px solid rgba(255, 255, 255, 0.12) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
}
.theme-footer .footer-social-block h4 {
    color: #ffffff !important;
    font-size: 20px !important;
    font-weight: 500 !important;
    margin: 0 !important;
}
.theme-footer .footer-social-block .social-wrap {
    display: flex !important;
    justify-content: flex-end !important;
    gap: 12px !important;
}
.theme-footer .footer-social-block .social-wrap .social-links {
    width: 44px !important;
    height: 44px !important;
    border-radius: 50% !important;
    border: 1px solid rgba(255, 255, 255, 0.25) !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: #ffffff !important;
    text-decoration: none !important;
    transition: all 0.3s ease !important;
}
.theme-footer .footer-social-block .social-wrap .social-links:hover {
    border-color: #F8C8DC !important;
    transform: translateY(-2px);
}
.sticky-social-bar {
    position: fixed !important;
    left: 25px !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 15px !important;
    z-index: 9999 !important;
}
.sticky-social-bar .social-icon {
    width: 44px !important;
    height: 44px !important;
    background-color: rgba(12, 12, 12, 0.7) !important;
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
    border-radius: 50% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: #ffffff !important;
    font-size: 16px !important;
    text-decoration: none !important;
    transition: all 0.3s ease !important;
    backdrop-filter: blur(8px) !important;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2) !important;
}
.sticky-social-bar .social-icon.facebook:hover { background-color: #1877f2 !important; }
.sticky-social-bar .social-icon.instagram:hover { background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285AEB 90%) !important; }
.sticky-social-bar .social-icon.linkedin:hover { background-color: #0077b5 !important; }
.sticky-social-bar .social-icon.x-twitter:hover { background-color: #000000 !important; }
@media (max-width: 1280px) {
    .sticky-social-bar {
        display: none !important;
    }
}
</style>

<footer class="theme-footer">
    <div class="container custom-container">

        <!-- Main 5-Column Row: Logo | Conditions | Procedures | Quick Links | Address -->
        <div class="footer-main-flex">

            <!-- Col 1: Logo & About -->
            <div class="footer-col-logo">
                <div class="footer-about">
                    <div class="footer-logo">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                            <img src="<?php echo esc_url( $f_logo ); ?>" alt="<?php bloginfo( 'name' ); ?>">
                        </a>
                    </div>
                    <div class="footer-text">
                        <p><?php echo wp_kses_post( $f_about_text ); ?></p>
                        <div class="button-box d-flex">
                            <a href="<?php echo esc_url( $f_about_btn_url ); ?>" class="link">
                                <?php echo esc_html( $f_about_btn_txt ); ?> <i class="fas fa-caret-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Col 2: Conditions -->
            <div class="footer-col-conditions">
                <h4>Conditions</h4>
                <ul class="links-list">
                    <?php foreach ( $f_conditions as $c_item ) : ?>
                        <li><a href="<?php echo esc_url( $c_item['url'] ); ?>"><?php echo esc_html( $c_item['title'] ); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Col 3: Procedures -->
            <div class="footer-col-procedures">
                <h4>Procedures</h4>
                <ul class="links-list">
                    <?php foreach ( $f_procedures as $p_item ) : ?>
                        <li><a href="<?php echo esc_url( $p_item['url'] ); ?>"><?php echo esc_html( $p_item['title'] ); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Col 4: Quick Links -->
            <div class="footer-col-quicklinks">
                <h4>Quick Links</h4>
                <ul class="links-list">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About Us</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/diagnosis-and-prevention/' ) ); ?>">Diagnosis</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/conditions/' ) ); ?>">Conditions</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/procedures/' ) ); ?>">Procedures</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">FAQ</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact Us</a></li>
                </ul>
            </div>

            <!-- Col 5: Address (Central London on top, North London underneath) -->
            <div class="footer-col-address">
                <h4>Address</h4>
                
                <!-- Central London -->
                <div class="address-section">
                    <h5 class="addr-region">Central London</h5>
                    <div class="clinic-block">
                        <h6 class="clinic-name"><?php echo esc_html( $f_central_title ); ?></h6>
                        <p class="clinic-street"><?php echo wp_kses_post( $f_central_address ); ?></p>
                        <ul class="clinic-contact">
                            <li>Tel: <a href="tel:<?php echo esc_attr( $f_central_tel ); ?>" class="digits"><?php echo esc_html( $f_central_tel ); ?></a></li>
                            <li>E-mail: <a href="mailto:<?php echo esc_attr( $f_central_email ); ?>"><?php echo esc_html( $f_central_email ); ?></a></li>
                        </ul>
                    </div>
                </div>

                <!-- North London -->
                <div class="address-section">
                    <h5 class="addr-region">North London</h5>
                    
                    <!-- Location 1: Royal Free Hospital -->
                    <div class="clinic-block">
                        <h6 class="clinic-name"><?php echo esc_html( $f_nl1_title ); ?></h6>
                        <p class="clinic-street"><?php echo wp_kses_post( $f_nl1_address ); ?></p>
                        <ul class="clinic-contact">
                            <li>Tel: <a href="tel:<?php echo esc_attr( $f_nl1_tel ); ?>" class="digits"><?php echo esc_html( $f_nl1_tel ); ?></a></li>
                            <?php if ( ! empty( $f_nl1_email1 ) ) : ?>
                                <li>E-mail: <a href="mailto:<?php echo esc_attr( $f_nl1_email1 ); ?>"><?php echo esc_html( $f_nl1_email1 ); ?></a></li>
                            <?php endif; ?>
                            <?php if ( ! empty( $f_nl1_email2 ) ) : ?>
                                <li>E-mail: <a href="mailto:<?php echo esc_attr( $f_nl1_email2 ); ?>"><?php echo esc_html( $f_nl1_email2 ); ?></a></li>
                            <?php endif; ?>
                            <?php if ( ! empty( $f_nl1_sec_tel ) ) : ?>
                                <li>Private Secretary: <a href="tel:<?php echo esc_attr( $f_nl1_sec_tel ); ?>" class="digits"><?php echo esc_html( $f_nl1_sec_tel ); ?></a></li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <!-- Location 2: Hadley Wood Hospital -->
                    <div class="clinic-block">
                        <h6 class="clinic-name"><?php echo esc_html( $f_nl2_title ); ?></h6>
                        <p class="clinic-street"><?php echo wp_kses_post( $f_nl2_address ); ?></p>
                        <ul class="clinic-contact">
                            <li>Tel: <a href="tel:<?php echo esc_attr( $f_nl2_tel ); ?>" class="digits"><?php echo esc_html( $f_nl2_tel ); ?></a></li>
                            <?php if ( ! empty( $f_nl2_email1 ) ) : ?>
                                <li>E-mail: <a href="mailto:<?php echo esc_attr( $f_nl2_email1 ); ?>"><?php echo esc_html( $f_nl2_email1 ); ?></a></li>
                            <?php endif; ?>
                            <?php if ( ! empty( $f_nl2_email2 ) ) : ?>
                                <li>E-mail: <a href="mailto:<?php echo esc_attr( $f_nl2_email2 ); ?>"><?php echo esc_html( $f_nl2_email2 ); ?></a></li>
                            <?php endif; ?>
                            <?php if ( ! empty( $f_nl2_sec_tel ) ) : ?>
                                <li>Private Secretary: <a href="tel:<?php echo esc_attr( $f_nl2_sec_tel ); ?>" class="digits"><?php echo esc_html( $f_nl2_sec_tel ); ?></a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

            </div>

        </div><!-- .footer-main-flex -->

        <!-- Social Icons Block -->
        <div class="footer-social-block">
            <h4>Follow our Socials</h4>
            <div class="social-wrap">
                <a class="social-links" href="<?php echo esc_url( $f_facebook ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                    <span class="svgContainer">
                        <span class="icon"><i class="fab fa-facebook-f text-white" style="font-size:18px;"></i></span>
                    </span>
                    <span class="bg"></span>
                </a>
                <a class="social-links" href="<?php echo esc_url( $f_instagram ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                    <span class="svgContainer">
                        <span class="icon"><i class="fab fa-instagram text-white" style="font-size:18px;"></i></span>
                    </span>
                    <span class="bg"></span>
                </a>
                <a class="social-links" href="<?php echo esc_url( $f_linkedin ); ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                    <span class="svgContainer">
                        <span class="icon"><i class="fab fa-linkedin-in text-white" style="font-size:18px;"></i></span>
                    </span>
                    <span class="bg"></span>
                </a>
                <a class="social-links" href="<?php echo esc_url( $f_twitter ); ?>" target="_blank" rel="noopener noreferrer" aria-label="X (Twitter)">
                    <span class="svgContainer">
                        <span class="icon"><i class="fab fa-x-twitter text-white" style="font-size:18px;"></i></span>
                    </span>
                    <span class="bg"></span>
                </a>
            </div>
        </div>

    </div><!-- .container -->

    <!-- Footer Bottom Bar -->
    <style>
    @media (min-width: 992px) {
        .theme-footer .footer-bottom .copy-content {
            padding-left: 0 !important;
            text-align: left !important;
        }
        .theme-footer .footer-bottom .footer-legal-col {
            padding-right: 0 !important;
            text-align: right !important;
        }
        .theme-footer .footer-bottom .footer-legal-links {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
        }
    }
    @media (max-width: 991.98px) {
        .theme-footer .footer-bottom .copy-content {
            padding-left: 0 !important;
            text-align: center !important;
        }
        .theme-footer .footer-bottom .footer-legal-col {
            padding-right: 15px !important;
            text-align: center !important;
        }
        .theme-footer .footer-bottom .footer-legal-links {
            margin-right: 0 !important;
            justify-content: center !important;
            text-align: center !important;
            margin-top: 10px !important;
        }
    }
    </style>
    <div class="footer-bottom">
        <div class="container custom-container">
            <div class="row align-items-center">
                <div class="col-12 col-md-6 text-center text-md-start">
                    <div class="copy-content">
                        <p><?php echo wp_kses_post( $f_copyright ); ?></p>
                    </div>
                </div>
                <div class="col-12 col-md-6 footer-legal-col text-center text-md-end mt-3 mt-md-0">
                    <div class="footer-legal-links">
                        <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>
                        <span class="legal-sep">|</span>
                        <a href="<?php echo esc_url( home_url( '/terms-and-conditions/' ) ); ?>">Terms &amp; Conditions</a>
                        <span class="legal-sep">|</span>
                        <a href="<?php echo esc_url( home_url( '/sitemap/' ) ); ?>">Sitemap</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</footer>

<!-- Core & Plugin Scripts -->
<script src="<?php echo esc_url( get_template_directory_uri() ); ?>/js/jquery-3.6.1.min.js"></script>
<script src="<?php echo esc_url( get_template_directory_uri() ); ?>/js/jquery-migrate.min.js" defer></script>
<script src="<?php echo esc_url( get_template_directory_uri() ); ?>/plugins/bootstrap/bootstrap.bundle.min.js" defer></script>
<script src="<?php echo esc_url( get_template_directory_uri() ); ?>/plugins/aos/aos.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js" defer></script>
<script src="<?php echo esc_url( get_template_directory_uri() ); ?>/plugins/twentytwenty/js/jquery.event.move.js" defer></script>
<script src="<?php echo esc_url( get_template_directory_uri() ); ?>/plugins/twentytwenty/js/jquery.twentytwenty.js" defer></script>
<script src="<?php echo esc_url( get_template_directory_uri() ); ?>/js/custom-slider.js?v=<?php echo wp_get_theme()->get( 'Version' ); ?>" defer></script>
<script src="<?php echo esc_url( get_template_directory_uri() ); ?>/js/theme-script.js?v=<?php echo wp_get_theme()->get( 'Version' ); ?>" defer></script>

<!-- Floating Social Sidebar (Sticky on Desktop) -->
<div class="sticky-social-bar">
    <a href="<?php echo esc_url( $f_facebook ); ?>" target="_blank" rel="noopener noreferrer" class="social-icon facebook" aria-label="Facebook">
        <i class="fab fa-facebook-f"></i>
    </a>
    <a href="<?php echo esc_url( $f_instagram ); ?>" target="_blank" rel="noopener noreferrer" class="social-icon instagram" aria-label="Instagram">
        <i class="fab fa-instagram"></i>
    </a>
    <a href="<?php echo esc_url( $f_linkedin ); ?>" target="_blank" rel="noopener noreferrer" class="social-icon linkedin" aria-label="LinkedIn">
        <i class="fab fa-linkedin-in"></i>
    </a>
    <a href="<?php echo esc_url( $f_twitter ); ?>" target="_blank" rel="noopener noreferrer" class="social-icon x-twitter" aria-label="X (Twitter)">
        <i class="fab fa-x-twitter"></i>
    </a>
</div>

<?php
wp_footer();
?>
</body>
</html>