<?php
/**
 * header.php — Site Header / <head> Template
 *
 * Called via get_header() from every page template.
 * wp_head() outputs all enqueued styles, scripts, title tag,
 * and anything hooked to wp_head (SEO plugins, etc.).
 */
$h_data             = function_exists( 'jajini_get_header_logo' ) ? jajini_get_header_logo() : [];
$favicon_url        = ! empty( $h_data['favicon_url'] ) ? $h_data['favicon_url'] : get_template_directory_uri() . '/images/logoo.png';
$mobile_favicon_url = ! empty( $h_data['mobile_favicon_url'] ) ? $h_data['mobile_favicon_url'] : $favicon_url;
$header_logo        = ! empty( $h_data['url'] ) ? $h_data['url'] : get_template_directory_uri() . '/images/logo.svg';
$cta_text           = ! empty( $h_data['cta_text'] ) ? $h_data['cta_text'] : 'Schedule a Consult';
$cta_url            = ! empty( $h_data['cta_url'] ) ? $h_data['cta_url'] : 'https://www.hcahealthcare.co.uk/finder/step-terms-and-conditions?slug=jajini-varghese&name=Jajini%20Varghese&gmcNumber=6129072&reviewsTotal=91&search=Plastic%20Surgery&keywordId=693';

// Cache-busting version query string to prevent browsers from serving stale cached icons
$theme_ver          = wp_get_theme()->get( 'Version' );
$fav_hash           = $theme_ver . '-' . substr( md5( $favicon_url ), 0, 8 );
$fav_v_param        = ( false !== strpos( $favicon_url, '?' ) ? '&' : '?' ) . 'v=' . $fav_hash;
$mob_fav_v_param    = ( false !== strpos( $mobile_favicon_url, '?' ) ? '&' : '?' ) . 'v=' . $fav_hash;
$fav_ver_url        = $favicon_url . $fav_v_param;
$mob_fav_ver_url    = $mobile_favicon_url . $mob_fav_v_param;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<!-- Google Tag Manager -->
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-K6QZ4WV5');</script>
	<!-- End Google Tag Manager -->
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon & Mobile Touch Icons -->
    <link rel="icon" href="<?php echo esc_url( $fav_ver_url ); ?>">
    <link rel="shortcut icon" href="<?php echo esc_url( $fav_ver_url ); ?>">
    <link rel="apple-touch-icon" href="<?php echo esc_url( $mob_fav_ver_url ); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url( $mob_fav_ver_url ); ?>">
    <link rel="apple-touch-icon" sizes="152x152" href="<?php echo esc_url( $mob_fav_ver_url ); ?>">
    <link rel="apple-touch-icon" sizes="120x120" href="<?php echo esc_url( $mob_fav_ver_url ); ?>">
    <link rel="apple-touch-icon-precomposed" href="<?php echo esc_url( $mob_fav_ver_url ); ?>">
    <meta name="msapplication-TileImage" content="<?php echo esc_url( $mob_fav_ver_url ); ?>">

    <!-- Google Fonts: Cormorant Garamond + Inter + Manrope -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Inter:wght@300..700&family=Manrope:wght@300..800&display=swap" rel="stylesheet">

    <!-- Local Plugin Stylesheets -->
    <link rel="stylesheet" href="<?php echo esc_url( get_template_directory_uri() ); ?>/plugins/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="<?php echo esc_url( get_template_directory_uri() ); ?>/plugins/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo esc_url( get_template_directory_uri() ); ?>/plugins/aos/aos.css">
    <link rel="stylesheet" href="<?php echo esc_url( get_template_directory_uri() ); ?>/plugins/magnific-popup/magnific-popup.css">
    <link rel="stylesheet" href="<?php echo esc_url( get_template_directory_uri() ); ?>/plugins/twentytwenty/css/twentytwenty.css">
    <link rel="stylesheet" href="<?php echo esc_url( get_template_directory_uri() ); ?>/plugins/owl-carousel/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- Theme Stylesheets -->
    <link rel="stylesheet" href="<?php echo esc_url( get_template_directory_uri() ); ?>/css/theme-style.min.css?v=<?php echo wp_get_theme()->get( 'Version' ); ?>">
    <link rel="stylesheet" href="<?php echo esc_url( get_stylesheet_uri() ); ?>?v=<?php echo file_exists( get_stylesheet_directory() . '/style.css' ) ? filemtime( get_stylesheet_directory() . '/style.css' ) : wp_get_theme()->get( 'Version' ); ?>">

    <?php
    // Load cinematic stylesheet only on the front page
    if ( is_front_page() ) : ?>
        <link rel="stylesheet" href="<?php echo esc_url( get_template_directory_uri() ); ?>/css/home-cinematic.css?v=<?php echo file_exists( get_template_directory() . '/css/home-cinematic.css' ) ? filemtime( get_template_directory() . '/css/home-cinematic.css' ) : '3.5'; ?>">
    <?php endif; ?>

    <?php
    // wp_head() outputs:
    //  • <title> tag (from theme support 'title-tag')
    //  • style.css (enqueued in functions.php)
    //  • Any plugin/SEO <head> output
    wp_head();
    ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); // Required WordPress hook (for cookie banners, etc.) ?>

<!-- ══════════════════════════════════════════════════════════════
     CENTER-BOTTOM RECTANGULAR MEDICAL CONSENT & 18+ NOTICE (24-HR PERIODICAL)
     ══════════════════════════════════════════════════════════════ -->
<style>
/* Scroll Lock when medical consent is pending */
html.consent-scroll-locked,
body.consent-scroll-locked {
    overflow: hidden !important;
    height: 100vh !important;
    touch-action: none !important;
}

#medicalConsentBackdrop {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.45);
    backdrop-filter: blur(2px);
    -webkit-backdrop-filter: blur(2px);
    z-index: 999990;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.4s ease, visibility 0.4s ease;
}

#medicalConsentBackdrop.is-visible {
    opacity: 1;
    visibility: visible;
}

#medicalConsentCookieBanner {
    position: fixed;
    bottom: 20px;
    left: 50%;
    transform: translate(-50%, 140%);
    width: 1040px;
    max-width: calc(100% - 32px);
    background: #ffffff;
    border-radius: 0 !important;
    box-shadow: 0 16px 50px rgba(0, 0, 0, 0.2), 0 2px 10px rgba(0, 0, 0, 0.05);
    border: 1px solid #ebd4de;
    z-index: 999999;
    padding: 16px 24px;
    box-sizing: border-box;
    opacity: 0;
    visibility: hidden;
    transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.4s ease, visibility 0.4s ease;
    font-family: 'Manrope', sans-serif;
}

#medicalConsentCookieBanner.is-visible {
    transform: translate(-50%, 0);
    opacity: 1;
    visibility: visible;
}

.medical-consent-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 28px;
}

.medical-consent-content {
    flex: 1 1 auto;
}

.medical-consent-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 5px;
}

.medical-consent-icon {
    width: 26px;
    height: 26px;
    border-radius: 0 !important;
    background: #fff4f6;
    color: rgb(176, 96, 128);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 13px;
}

.medical-consent-title {
    font-family: 'Manrope', sans-serif;
    font-size: 14.5px;
    font-weight: 700;
    color: #111827;
    margin: 0;
    line-height: 1.25;
}

.medical-consent-text {
    font-family: 'Manrope', sans-serif;
    font-size: 12px;
    line-height: 1.5;
    color: #4b5563;
    margin: 0;
}

.medical-consent-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
    flex-wrap: nowrap;
}

.btn-consent-accept {
    font-family: 'Manrope', sans-serif;
    background: #ffffff !important;
    color: #b06080 !important;
    border: 1px solid #b06080 !important;
    padding: 10px 18px;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    border-radius: 0 !important;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    transition: all 0.25s ease;
    justify-content: center;
}

.btn-consent-accept:hover {
    background: #b06080 !important;
    color: #ffffff !important;
    border-color: #b06080 !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 14px rgba(176, 96, 128, 0.25);
}

.btn-consent-decline {
    font-family: 'Manrope', sans-serif;
    background: #ffffff !important;
    color: #64748b !important;
    border: 1px solid #cbd5e1 !important;
    padding: 10px 16px;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    border-radius: 0 !important;
    cursor: pointer;
    text-decoration: none;
    white-space: nowrap;
    transition: all 0.25s ease;
    justify-content: center;
}

.btn-consent-decline:hover {
    background: #f1f5f9 !important;
    color: #1e293b !important;
    border-color: #94a3b8 !important;
}

@media (max-width: 991.98px) {
    .medical-consent-inner {
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
    }
    .medical-consent-actions {
        width: 100%;
        justify-content: flex-start;
    }
    #medicalConsentCookieBanner {
        bottom: 12px;
        left: 50%;
        transform: translate(-50%, 140%);
        width: calc(100% - 24px);
        max-width: calc(100% - 24px);
        padding: 16px 18px;
    }
    #medicalConsentCookieBanner.is-visible {
        transform: translate(-50%, 0);
    }
    .medical-consent-title {
        font-size: 14px;
    }
    .medical-consent-text {
        font-size: 12px;
        line-height: 1.5;
    }
}
</style>

<!-- Backdrop overlay while consent is pending -->
<div id="medicalConsentBackdrop" aria-hidden="true"></div>

<div id="medicalConsentCookieBanner" role="dialog" aria-live="polite" aria-label="Content Warning & Age Verification">
    <div class="medical-consent-inner">
        <div class="medical-consent-content">
            <div class="medical-consent-header">
                <div class="medical-consent-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h4 class="medical-consent-title">Content Warning & Age Verification</h4>
            </div>
            <p class="medical-consent-text">
                This gallery contains medical images of real patients who have undergone surgical procedures performed by Dr. Jajini Varghese. The content is intended for educational purposes and to provide a realistic view of actual post-surgical outcomes. Please be aware that these images are graphic in nature and may include nudity. By clicking the button below, you acknowledge that you are over 18 years old and choose to view this content.
            </p>
        </div>
        <div class="medical-consent-actions">
            <button type="button" class="btn-consent-accept" id="consentBtnAccept">
                I'M OVER 18 YEARS (YES) <i class="fas fa-arrow-right" style="font-size: 0.85em;"></i>
            </button>
            <button type="button" class="btn-consent-decline" id="consentBtnDecline"
                onclick="window.location.href='https://www.google.com'">
                NO
            </button>
        </div>
    </div>
</div>

<script>
(function() {
    var CONSENT_KEY = 'jajini_medical_consent_timestamp';
    var DURATION_24H_MS = 24 * 60 * 60 * 1000; // 24 Hours in milliseconds

    function hasValidConsent() {
        try {
            var storedTime = localStorage.getItem(CONSENT_KEY);
            if (storedTime) {
                var elapsed = Date.now() - parseInt(storedTime, 10);
                if (elapsed < DURATION_24H_MS) {
                    return true;
                }
            }
        } catch(e) {}

        // Cookie Fallback
        var cookies = document.cookie.split(';');
        for (var i = 0; i < cookies.length; i++) {
            var c = cookies[i].trim();
            if (c.indexOf('jajini_medical_consent_ts=') === 0) {
                var cookieTs = parseInt(c.substring('jajini_medical_consent_ts='.length), 10);
                if (cookieTs && (Date.now() - cookieTs) < DURATION_24H_MS) {
                    return true;
                }
            }
        }
        return false;
    }

    function lockScroll() {
        document.documentElement.classList.add('consent-scroll-locked');
        document.body.classList.add('consent-scroll-locked');
    }

    function unlockScroll() {
        document.documentElement.classList.remove('consent-scroll-locked');
        document.body.classList.remove('consent-scroll-locked');
    }

    function recordConsent() {
        var now = Date.now().toString();
        try {
            localStorage.setItem(CONSENT_KEY, now);
        } catch(e) {}
        var d = new Date();
        d.setTime(d.getTime() + DURATION_24H_MS);
        document.cookie = "jajini_medical_consent_ts=" + now + "; expires=" + d.toUTCString() + "; path=/; SameSite=Lax";
    }

    var banner = document.getElementById('medicalConsentCookieBanner');
    var backdrop = document.getElementById('medicalConsentBackdrop');
    var btnAccept = document.getElementById('consentBtnAccept');
    var btnDecline = document.getElementById('consentBtnDecline');

    if (!banner || !btnAccept || !btnDecline) return;

    if (!hasValidConsent()) {
        lockScroll();
        setTimeout(function() {
            banner.classList.add('is-visible');
            if (backdrop) backdrop.classList.add('is-visible');
        }, 500);
    } else {
        unlockScroll();
    }

    btnAccept.addEventListener('click', function() {
        recordConsent();
        unlockScroll();
        banner.classList.remove('is-visible');
        if (backdrop) backdrop.classList.remove('is-visible');
        setTimeout(function() {
            banner.style.display = 'none';
            if (backdrop) backdrop.style.display = 'none';
        }, 450);
    });

    btnDecline.addEventListener('click', function() {
        unlockScroll();
        banner.classList.remove('is-visible');
        if (backdrop) backdrop.classList.remove('is-visible');
        setTimeout(function() {
            banner.style.display = 'none';
            if (backdrop) backdrop.style.display = 'none';
        }, 450);
    });
})();
</script>

<!-- ══════════════════════════════════════════════════════════════
     MOBILE HAMBURGER MENU & OFFCANVAS STYLES
     ══════════════════════════════════════════════════════════════ -->
<style id="jajini-mobile-hamburger-nav">
/* ── Fixed Header Architecture (Desktop & Mobile) ── */
header,
header.main-header,
header.inner-header {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    width: 100% !important;
    max-width: 100% !important;
    z-index: 10000 !important;
    -webkit-transform: translateZ(0) !important;
    transform: translateZ(0) !important;
    -webkit-backface-visibility: hidden !important;
    backface-visibility: hidden !important;
}

header.main-header.nav-hidden,
header.inner-header.nav-hidden,
header.nav-hidden {
    transform: translateZ(0) !important;
    -webkit-transform: translateZ(0) !important;
}

header.inner-header {
    background-color: #ffffff !important;
    background: #ffffff !important;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.06) !important;
    transition: box-shadow 0.3s ease, background-color 0.3s ease !important;
}

header.inner-header.fixed,
header.inner-header.scrolled,
header.inner-header.scrolled-past-hero,
header.main-header.fixed,
header.main-header.scrolled {
    background-color: #ffffff !important;
    background: #ffffff !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.09) !important;
}

header.main-header.fixed .navbar,
header.main-header.scrolled .navbar {
    background-color: #ffffff !important;
    background: #ffffff !important;
}

header.main-header.fixed .navbar .nav-link,
header.main-header.scrolled .navbar .nav-link {
    color: #000000 !important;
}

header.main-header.fixed .navbar .nav-link svg path,
header.main-header.scrolled .navbar .nav-link svg path {
    fill: #000000 !important;
}

header.main-header.fixed .navbar .burger-menu span,
header.main-header.scrolled .navbar .burger-menu span,
header.main-header.fixed .navbar .navbar-toggler .burger-menu span,
header.main-header.scrolled .navbar .navbar-toggler .burger-menu span {
    background-color: #b06080 !important;
    background: #b06080 !important;
}

header.main-header.fixed .navbar .cta-btn,
header.main-header.scrolled .navbar .cta-btn {
    color: #000000 !important;
    border-color: #000000 !important;
}

header.main-header.fixed .navbar .cta-btn svg path,
header.main-header.scrolled .navbar .cta-btn svg path {
    fill: #000000 !important;
}

header.inner-header .navbar,
header.inner-header.fixed .navbar {
    position: relative !important;
    top: auto !important;
    background: transparent !important;
    box-shadow: none !important;
}

body:not(.home) {
    padding-top: 85px !important;
}

@media (max-width: 1199.98px) {
    body:not(.home) {
        padding-top: 72px !important;
    }
}

@media (max-width: 575.98px) {
    body:not(.home) {
        padding-top: 68px !important;
    }
}

/* ── Responsive Header Layout & Mobile Visibility ── */
@media (min-width: 1200px) {
    header .navbar .navbar-toggler,
    .navbar .navbar-toggler,
    .navbar-toggler,
    header .navbar .other-menu .navbar-toggler {
        display: none !important;
    }
}

@media (max-width: 1199.98px) {
    header,
    header.main-header,
    header.inner-header {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        z-index: 99999 !important;
        opacity: 1 !important;
        visibility: visible !important;
        display: block !important;
        transform: none !important;
        -webkit-transform: none !important;
        transition: background-color 0.35s ease, box-shadow 0.35s ease !important;
    }

    /* Mobile: Transparent in video section */
    header.main-header:not(.fixed):not(.scrolled),
    header.main-header:not(.fixed):not(.scrolled) .navbar {
        background: transparent !important;
        background-color: transparent !important;
        background-image: none !important;
        box-shadow: none !important;
    }

    header.main-header:not(.fixed):not(.scrolled) .navbar .burger-menu span,
    header.main-header:not(.fixed):not(.scrolled) .navbar .navbar-toggler .burger-menu span {
        background-color: #ffffff !important;
        background: #ffffff !important;
    }

    header.main-header:not(.fixed):not(.scrolled) .navbar .cta-btn {
        color: #ffffff !important;
        border-color: rgba(255, 255, 255, 0.8) !important;
        background: transparent !important;
    }

    header.main-header:not(.fixed):not(.scrolled) .navbar .cta-btn svg path {
        fill: #ffffff !important;
        color: #ffffff !important;
    }

    /* Mobile: Solid white after video section & on inner pages */
    header.main-header.fixed,
    header.main-header.scrolled,
    header.inner-header,
    header.inner-header.fixed,
    header.inner-header.scrolled {
        background-color: #ffffff !important;
        background: #ffffff !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08) !important;
    }

    header.main-header.fixed .navbar,
    header.main-header.scrolled .navbar,
    header.inner-header .navbar {
        background-color: #ffffff !important;
        background: #ffffff !important;
    }

    header.main-header.fixed .navbar .burger-menu span,
    header.main-header.fixed .navbar .navbar-toggler .burger-menu span,
    header.main-header.scrolled .navbar .burger-menu span,
    header.main-header.scrolled .navbar .navbar-toggler .burger-menu span,
    header.inner-header .navbar .burger-menu span,
    header.inner-header .navbar .navbar-toggler .burger-menu span {
        background-color: #b06080 !important;
        background: #b06080 !important;
    }

    header.main-header.fixed .navbar .cta-btn,
    header.main-header.scrolled .navbar .cta-btn,
    header.inner-header .navbar .cta-btn {
        color: #000000 !important;
        border-color: #000000 !important;
        background: transparent !important;
    }

    header.main-header.fixed .navbar .cta-btn svg path,
    header.main-header.scrolled .navbar .cta-btn svg path,
    header.inner-header .navbar .cta-btn svg path {
        fill: #000000 !important;
        color: #000000 !important;
    }

    header .navbar .main-menu {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
        overflow: hidden !important;
        visibility: hidden !important;
        pointer-events: none !important;
    }

    header .navbar {
        width: 100% !important;
        max-width: 100% !important;
        padding: 12px 0 !important;
        -webkit-transform: translateZ(0) !important;
        transform: translateZ(0) !important;
        -webkit-backface-visibility: hidden !important;
        backface-visibility: hidden !important;
    }

    header .navbar .custom-container,
    header .navbar .container {
        width: 100% !important;
        max-width: 100% !important;
        padding-left: 18px !important;
        padding-right: 18px !important;
        box-sizing: border-box !important;
    }

    header .navbar .header-row {
        display: flex !important;
        flex-direction: row !important;
        justify-content: space-between !important;
        align-items: center !important;
        width: 100% !important;
        max-width: 100% !important;
        flex-wrap: nowrap !important;
        box-sizing: border-box !important;
    }

    header .navbar .logo {
        flex: 0 0 auto !important;
        max-width: 65% !important;
    }

    header .navbar .logo img {
        max-width: 145px !important;
        height: auto !important;
        display: block !important;
    }

    header .navbar .other-menu {
        display: flex !important;
        flex: 0 0 auto !important;
        align-items: center !important;
        justify-content: flex-end !important;
        margin-left: auto !important;
        gap: 12px !important;
    }

    header .navbar .navbar-toggler,
    .navbar .navbar-toggler,
    .navbar-toggler,
    header .navbar .other-menu .navbar-toggler {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        visibility: visible !important;
        opacity: 1 !important;
    }
}

header .navbar .navbar-toggler,
.navbar .navbar-toggler,
.navbar-toggler,
header .navbar .other-menu .navbar-toggler {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    outline: none !important;
    padding: 6px 4px !important;
    cursor: pointer !important;
    align-items: center !important;
    justify-content: center !important;
    text-decoration: none !important;
    transition: opacity 0.25s ease !important;
    z-index: 9999 !important;
    box-sizing: border-box !important;
}

header .navbar .navbar-toggler:hover,
header .navbar .navbar-toggler:focus,
header .navbar .navbar-toggler:active {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    outline: none !important;
    opacity: 0.8 !important;
}

header .navbar .navbar-toggler .burger-menu,
.navbar .navbar-toggler .burger-menu,
.navbar-toggler .burger-menu,
.burger-menu {
    display: flex !important;
    flex-direction: column !important;
    justify-content: space-between !important;
    align-items: center !important;
    width: 26px !important;
    height: 18px !important;
    min-width: 26px !important;
    min-height: 18px !important;
    cursor: pointer !important;
    box-sizing: border-box !important;
    margin: 0 !important;
    padding: 0 !important;
}

header .navbar .navbar-toggler .burger-menu span,
header .navbar .burger-menu span,
.navbar .navbar-toggler .burger-menu span,
.navbar-toggler .burger-menu span,
.burger-menu span,
.burger-menu span.top-bar,
.burger-menu span.middle-bar,
.burger-menu span.bottom-bar {
    display: block !important;
    width: 26px !important;
    height: 2.5px !important;
    min-height: 2.5px !important;
    border-radius: 2px !important;
    transition: all 0.25s ease !important;
    box-sizing: border-box !important;
    margin: 0 !important;
}

/* 1. Rest of the pages: rgb(176, 96, 128) */
header.inner-header .navbar .navbar-toggler .burger-menu span,
header.inner-header:not(.fixed) .navbar .navbar-toggler .burger-menu span,
header.inner-header.fixed .navbar .navbar-toggler .burger-menu span,
.navbar-toggler .burger-menu span,
.burger-menu span {
    background-color: rgb(176, 96, 128) !important;
    background: rgb(176, 96, 128) !important;
}

/* 2. Front-page: White (#ffffff) ONLY when NOT fixed/scrolled over hero */
header.main-header:not(.fixed):not(.scrolled) .navbar .navbar-toggler .burger-menu span,
header.main-header:not(.fixed):not(.scrolled) .navbar .burger-menu span {
    background-color: #ffffff !important;
    background: #ffffff !important;
}

/* Front-page scrolled fixed state (white background): rgb(176, 96, 128) */
header.main-header.fixed .navbar .navbar-toggler .burger-menu span,
header.main-header.fixed .navbar .burger-menu span,
header.main-header.scrolled .navbar .navbar-toggler .burger-menu span,
header.main-header.scrolled .navbar .burger-menu span {
    background-color: rgb(176, 96, 128) !important;
    background: rgb(176, 96, 128) !important;
}

/* Hover States for Lines */
header.main-header:not(.fixed) .navbar .navbar-toggler:hover .burger-menu span {
    background-color: #ffffff !important;
    background: #ffffff !important;
    opacity: 0.8 !important;
}

header.inner-header .navbar .navbar-toggler:hover .burger-menu span,
header.main-header.fixed .navbar .navbar-toggler:hover .burger-menu span {
    background-color: rgb(140, 70, 100) !important;
    background: rgb(140, 70, 100) !important;
}

/* ── Offcanvas Container ── */
.responsive-menu.offcanvas,
.offcanvas.responsive-menu {
    background-color: #ffffff !important;
    color: #111827 !important;
    width: 360px !important;
    max-width: 85vw !important;
    border-left: 1px solid rgba(0, 0, 0, 0.08) !important;
    box-shadow: -10px 0 40px rgba(0, 0, 0, 0.15) !important;
    z-index: 99999 !important;
}

/* ── Offcanvas Header ── */
.responsive-menu .mobile-menu-header {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 18px 24px !important;
    background-color: #ffffff !important;
    border-bottom: 1px solid #f0f0f0 !important;
}

.responsive-menu .mobile-menu-header .mobile-logo img {
    max-width: 110px !important;
    height: auto !important;
    display: block !important;
}

.responsive-menu .mobile-menu-header .close-btn {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    outline: none !important;
    padding: 6px !important;
    cursor: pointer !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    border-radius: 50% !important;
    transition: background-color 0.2s ease, transform 0.2s ease !important;
}

.responsive-menu .mobile-menu-header .close-btn:hover {
    background-color: #f3f4f6 !important;
    transform: rotate(90deg) !important;
}

.responsive-menu .mobile-menu-header .close-btn img,
.responsive-menu .mobile-menu-header .close-btn svg {
    width: 20px !important;
    height: 20px !important;
}

/* ── Offcanvas Navigation Body ── */
.responsive-menu.offcanvas .main-menu,
.responsive-menu .offcanvas-body {
    padding: 8px 0 16px 0 !important;
    background-color: #ffffff !important;
    overflow-y: auto !important;
    flex: 1 1 auto !important;
}

.responsive-menu .navbar-nav {
    list-style: none !important;
    padding: 0 !important;
    margin: 0 !important;
    width: 100% !important;
    background: transparent !important;
    display: flex !important;
    flex-direction: column !important;
}

/* Level 1: Main Links */
.responsive-menu .navbar-nav .nav-item {
    position: relative !important;
    width: 100% !important;
    border-bottom: 1px solid #f3f4f6 !important;
    list-style: none !important;
}

.responsive-menu .navbar-nav .nav-item > .nav-link,
.responsive-menu .navbar-nav .nav-item > a {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 14px 24px !important;
    font-family: 'Manrope', sans-serif !important;
    font-size: 15px !important;
    font-weight: 500 !important;
    color: #1f2937 !important;
    background: #ffffff !important;
    text-decoration: none !important;
    line-height: 1.4 !important;
    transition: background-color 0.2s ease, color 0.2s ease !important;
}

.responsive-menu .navbar-nav .nav-item > .nav-link:hover,
.responsive-menu .navbar-nav .nav-item > .nav-link:focus,
.responsive-menu .navbar-nav .nav-item.active > .nav-link {
    background-color: #f9fafb !important;
    color: #b06080 !important;
}

/* Dropdown Arrow Indicator */
.responsive-menu .navbar-nav .nav-link i,
.responsive-menu .navbar-nav .dropdown-item i {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 32px !important;
    height: 32px !important;
    margin-left: auto !important;
    cursor: pointer !important;
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

.responsive-menu .navbar-nav .nav-link i img,
.responsive-menu .navbar-nav .nav-link i svg,
.responsive-menu .navbar-nav .dropdown-item i img,
.responsive-menu .navbar-nav .dropdown-item i svg {
    width: 10px !important;
    height: 6px !important;
    display: block !important;
}

.responsive-menu .navbar-nav .nav-link i svg path,
.responsive-menu .navbar-nav .dropdown-item i svg path {
    fill: #4b5563 !important;
    opacity: 0.8 !important;
    transition: fill 0.2s ease !important;
}

/* Rotated Arrow on Open */
.responsive-menu .navbar-nav .nav-item.open > .nav-link i,
.responsive-menu .navbar-nav .sub-dropdown.open > .dropdown-item i {
    transform: rotate(180deg) !important;
}

.responsive-menu .navbar-nav .nav-item.open > .nav-link i svg path,
.responsive-menu .navbar-nav .sub-dropdown.open > .dropdown-item i svg path {
    fill: #b06080 !important;
}

/* Level 2: Submenu (Procedures Categories / Conditions Items) - REMOVE RGB(61, 61, 61) & RGB(248, 200, 220) */
.responsive-menu .navbar-nav .dropdown-menu {
    display: none; /* Collapsed by default */
    list-style: none !important;
    padding: 0 !important;
    margin: 0 !important;
    background-color: #f9fafb !important; /* Clean light off-white tone */
    border: none !important;
    border-radius: 0 !important;
    box-shadow: none !important;
    position: static !important;
    float: none !important;
    width: 100% !important;
}

.responsive-menu .navbar-nav .dropdown-menu > li {
    list-style: none !important;
    border-bottom: 1px solid #edf0f2 !important;
}

.responsive-menu .navbar-nav .dropdown-menu > li > a,
.responsive-menu .navbar-nav .dropdown-menu .dropdown-item {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 13px 24px 13px 36px !important; /* Clean indented padding */
    font-family: 'Manrope', sans-serif !important;
    font-size: 14px !important;
    font-weight: 500 !important;
    color: #374151 !important; /* Dark charcoal text, not white */
    background-color: #f9fafb !important; /* Clean light background, NOT rgb(61, 61, 61) */
    text-decoration: none !important;
    line-height: 1.4 !important;
    transition: background-color 0.2s ease, color 0.2s ease !important;
}

.responsive-menu .navbar-nav .dropdown-menu > li > a:hover,
.responsive-menu .navbar-nav .dropdown-menu > li > a:focus,
.responsive-menu .navbar-nav .dropdown-menu .dropdown-item:hover,
.responsive-menu .navbar-nav .dropdown-menu .dropdown-item:focus {
    background-color: #f1f3f5 !important; /* Subtle neutral tint, NOT rgb(248, 200, 220) */
    color: #b06080 !important;
}

/* Level 3: Nested Procedures Sub-dropdown Menu */
.responsive-menu .navbar-nav .dropdown-menu .sub-dropdown .sub-dropdown-menu {
    display: none; /* Collapsed by default */
    list-style: none !important;
    padding: 0 !important;
    margin: 0 !important;
    background-color: #f0f2f5 !important; /* Slightly deeper neutral tint */
    border: none !important;
    border-left: 3px solid #b06080 !important; /* Elegant plum accent border */
    border-radius: 0 !important;
    box-shadow: none !important;
    position: static !important;
    float: none !important;
    width: 100% !important;
}

.responsive-menu .navbar-nav .dropdown-menu .sub-dropdown .sub-dropdown-menu li {
    list-style: none !important;
    border-bottom: 1px solid #e5e7eb !important;
}

.responsive-menu .navbar-nav .dropdown-menu .sub-dropdown .sub-dropdown-menu li a {
    display: block !important;
    padding: 11px 24px 11px 44px !important;
    font-family: 'Manrope', sans-serif !important;
    font-size: 13.5px !important;
    font-weight: 400 !important;
    color: #4b5563 !important;
    background-color: #f0f2f5 !important; /* NOT dark gray/black */
    text-decoration: none !important;
    line-height: 1.4 !important;
    transition: background-color 0.2s ease, color 0.2s ease !important;
}

.responsive-menu .navbar-nav .dropdown-menu .sub-dropdown .sub-dropdown-menu li a:hover,
.responsive-menu .navbar-nav .dropdown-menu .sub-dropdown .sub-dropdown-menu li a:focus {
    background-color: #e5e8ec !important;
    color: #111827 !important;
}

/* ── Offcanvas Bottom CTA Button ── */
.responsive-menu.offcanvas .cta-btn,
.responsive-menu .cta-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 10px !important;
    margin: 18px 24px 28px 24px !important;
    width: calc(100% - 48px) !important;
    padding: 13px 24px !important;
    font-family: 'Manrope', sans-serif !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    letter-spacing: 0.06em !important;
    text-transform: uppercase !important;
    color: #111827 !important;
    background-color: #ffffff !important;
    border: 1.5px solid #111827 !important;
    border-radius: 50px !important;
    text-decoration: none !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04) !important;
    transition: all 0.25s ease !important;
    flex-shrink: 0 !important;
}

.responsive-menu.offcanvas .cta-btn i img,
.responsive-menu.offcanvas .cta-btn i svg,
.responsive-menu.offcanvas .cta-btn i svg path {
    fill: #111827 !important;
    color: #111827 !important;
    transition: all 0.25s ease !important;
}

.responsive-menu.offcanvas .cta-btn:hover,
.responsive-menu .cta-btn:hover {
    background-color: #111827 !important; /* Sleek black, NOT rgb(248, 200, 220) */
    color: #ffffff !important;
    border-color: #111827 !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15) !important;
}

.responsive-menu.offcanvas .cta-btn:hover i img,
.responsive-menu.offcanvas .cta-btn:hover i svg,
.responsive-menu.offcanvas .cta-btn:hover i svg path {
    fill: #ffffff !important;
    color: #ffffff !important;
}
</style>

    <!-- ── Desktop & Mobile Header ── -->
    <header class="<?php echo is_front_page() ? 'main-header' : 'inner-header'; ?>">
        <nav class="navbar">
            <div class="custom-container">
                <div class="header-row">

                    <!-- Logo -->
                    <div class="logo">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                            <img src="<?php echo esc_url( $header_logo ); ?>" alt="<?php bloginfo( 'name' ); ?>" width="180" height="50">
                        </a>
                    </div>

                    <!-- Desktop Navigation -->
                    <div class="main-menu">
                        <?php
                        wp_nav_menu( array(
                            'theme_location' => 'primary',
                            'container'      => false,
                            'menu_class'     => 'navbar-nav',
                            'fallback_cb'    => 'jajini_primary_menu_fallback',
                            'walker'         => class_exists( 'Jajini_Nav_Walker' ) ? new Jajini_Nav_Walker() : '',
                        ) );
                        ?>
                    </div>

                    <!-- CTA + Hamburger -->
                    <div class="other-menu">
                        <a href="<?php echo esc_url( $cta_url ); ?>" class="cta-btn">
                            <span class="cta-text"><?php echo esc_html( $cta_text ); ?></span>
                            <i class="desktop-icon"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/images/btn-icon.svg" class="svg" alt="call" width="16" height="16"></i>
                            <i class="mobile-call-icon"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/images/call-icon.svg" class="svg" alt="call" width="16" height="16"></i>
                        </a>
                        <a class="navbar-toggler" data-bs-toggle="offcanvas" href="#navbarOffcanvas" role="button" aria-controls="navbarOffcanvas" aria-label="Toggle navigation">
                            <span class="burger-menu" aria-hidden="true">
                                <span class="top-bar"></span>
                                <span class="middle-bar"></span>
                                <span class="bottom-bar"></span>
                            </span>
                        </a>
                    </div>

                </div><!-- .header-row -->
            </div><!-- .custom-container -->
        </nav>
    </header>

    <!-- ── Mobile Offcanvas Menu ── -->
    <div class="responsive-menu offcanvas offcanvas-end" tabindex="-1" id="navbarOffcanvas">
        <div class="offcanvas-header mobile-menu-header">
            <div class="mobile-logo">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                    <img src="<?php echo esc_url( $header_logo ); ?>" alt="<?php bloginfo( 'name' ); ?>" width="160" height="45">
                </a>
            </div>
            <button type="button" class="close-btn" data-bs-dismiss="offcanvas">
                <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/images/close.svg" class="svg" alt="Close Button" width="20" height="20">
            </button>
        </div>
        <div class="offcanvas-body main-menu">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'navbar-nav',
                'fallback_cb'    => 'jajini_primary_menu_fallback',
                'walker'         => class_exists( 'Jajini_Nav_Walker' ) ? new Jajini_Nav_Walker() : '',
            ) );
            ?>
        </div>
        <a href="<?php echo esc_url( $cta_url ); ?>" class="cta-btn">
            <?php echo esc_html( $cta_text ); ?> <i><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/images/btn-icon.svg" class="svg" alt="call"></i>
        </a>
    </div><!-- #navbarOffcanvas -->