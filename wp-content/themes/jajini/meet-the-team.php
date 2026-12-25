<?php
/**
 * Template Name: Meet the Team
 */
include 'header.php' ;?>

<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Manrope:wght@300..800&family=Source+Serif+4:ital,opsz,wght@0,8..60,300..800;1,8..60,300..800&family=Inter:wght@300..700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

<script id="tailwind-config">
    tailwind.config = {
        corePlugins: {
            preflight: false
        },
        darkMode: "class",
        theme: {
            extend: {
                "colors": {
                    "primary": "#b06080", 
                    "background": "#fdf8f4", 
                    "surface": "#ffffff",
                    "on-background": "#1a1a1a",
                    "secondary": "#9c8449", 
                    "surface-variant": "#f4ede6",
                    "outline": "#d1c7bc",
                    "on-primary": "#ffffff",
                    "primary-container": "#fcebef",
                    "secondary-container": "#f1e9db"
                },
                "borderRadius": {
                    "DEFAULT": "0px", 
                    "lg": "0px",
                    "xl": "12px",
                    "2xl": "24px",
                    "full": "9999px"
                },
                "spacing": {
                    "unit": "8px",
                    "container-max-width": "1280px",
                    "margin-mobile": "24px",
                    "section-gap": "120px",
                    "gutter": "32px",
                    "margin-desktop": "64px"
                },
                "fontFamily": {
                    "body-lg": ["Inter", "sans-serif"],
                    "display-lg-mobile": ["Inter", "sans-serif"],
                    "display-lg": ["Inter", "sans-serif"],
                    "body-md": ["Inter", "sans-serif"],
                    "testimonial-quote": ["\"Source Serif 4\"", "serif"],
                    "headline-md": ["Inter", "sans-serif"],
                    "label-sm": ["Inter", "sans-serif"]
                },
                "fontSize": {
                    "body-lg": ["20px", {"lineHeight": "32px", "fontWeight": "400"}],
                    "display-lg-mobile": ["40px", {"lineHeight": "48px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                    "display-lg": ["72px", {"lineHeight": "80px", "letterSpacing": "-0.04em", "fontWeight": "800"}],
                    "body-md": ["16px", {"lineHeight": "28px", "fontWeight": "400"}],
                    "testimonial-quote": ["28px", {"lineHeight": "42px", "fontWeight": "400"}],
                    "headline-md": ["32px", {"lineHeight": "40px", "fontWeight": "700"}],
                    "label-sm": ["14px", {"lineHeight": "18px", "letterSpacing": "0.1em", "fontWeight": "600"}]
                }
            }
        }
    }
</script>

<style>
    .text-primary {
        color: #b06080 !important;
    }
    .border-primary {
        border-color: #b06080 !important;
    }
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
        display: inline-block;
        vertical-align: middle;
    }
    .editorial-image-mask {
        clip-path: polygon(0 0, 100% 0, 100% 90%, 0 100%);
    }
    .text-overlap {
        text-shadow: 0 4px 12px rgba(253, 248, 244, 0.8);
    }
    h2,
    h3,
    h4,
    p,
    .font-headline-md,
    .font-body-lg,
    .font-body-md {
        font-family: 'Manrope', sans-serif !important;
    }
    /* Strictly disable any unwanted border box / outline injected on Header elements except cta-btn */
    header *:not(.cta-btn):not(.cta-btn *) {
        border-width: 0 !important;
        outline: 0 !important;
        outline-style: none !important;
        outline-color: transparent !important;
        box-shadow: none !important;
        -webkit-box-shadow: none !important;
    }
    header.inner-header {
        background-color: #fdf8f4 !important;
        transition: background-color 0.4s ease, box-shadow 0.4s ease !important;
        border-bottom: 0 !important;
    }
    header.inner-header.scrolled-past-hero {
        background-color: #ffffff !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08) !important;
    }

    .hero-team-buttons-wrapper {
        display: grid !important;
        grid-template-columns: 1fr !important;
        gap: 12px !important;
        width: 100% !important;
        max-width: 580px !important;
        margin-top: 1rem !important;
    }

    @media (min-width: 576px) {
        .hero-team-buttons-wrapper {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 14px !important;
        }
    }

    .hero-team-buttons-wrapper .btn-team-oncology,
    .hero-team-buttons-wrapper .btn-team-hospital,
    .hero-team-buttons-wrapper .btn-team-hadley,
    .hero-team-buttons-wrapper .btn-team-hca {
        width: 100% !important;
        min-width: 0 !important;
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        box-sizing: border-box !important;
        text-align: center !important;
    }

    .btn-team-oncology,
    .btn-team-location,
    .btn-team-hadley {
        color: #b06080 !important;
        background-color: #ffffff !important;
        border: 1.5px solid #b06080 !important;
        border-radius: 0px !important;
        font-family: 'Manrope', sans-serif !important;
        text-decoration: none !important;
        white-space: nowrap !important;
        min-height: 48px !important;
        padding: 12px 14px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        letter-spacing: 1.5px !important;
        text-transform: uppercase !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        box-shadow: none !important;
        transition: all 0.3s ease !important;
    }

    .btn-team-hospital,
    .btn-team-hca {
        color: #ffffff !important;
        background-color: rgb(176, 96, 128) !important;
        border: 1.5px solid rgb(176, 96, 128) !important;
        border-radius: 0px !important;
        font-family: 'Manrope', sans-serif !important;
        text-decoration: none !important;
        white-space: nowrap !important;
        min-height: 48px !important;
        padding: 12px 14px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        letter-spacing: 1.5px !important;
        text-transform: uppercase !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        box-shadow: none !important;
        transition: all 0.3s ease !important;
    }

    .btn-team-oncology:hover,
    .btn-team-location:hover,
    .btn-team-hadley:hover {
        background-color: #b06080 !important;
        border-color: #b06080 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 15px rgba(176, 96, 128, 0.25) !important;
    }

    .btn-team-hospital:hover,
    .btn-team-hca:hover {
        background-color: #924b67 !important;
        border-color: #924b67 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 15px rgba(176, 96, 128, 0.35) !important;
    }

    .btn-team-oncology .btn-arrow,
    .btn-team-location .btn-arrow,
    .btn-team-hadley .btn-arrow {
        color: #b06080 !important;
        font-size: 16px !important;
        line-height: 1 !important;
        transition: transform 0.3s ease !important;
    }

    .btn-team-hospital .btn-arrow,
    .btn-team-hca .btn-arrow {
        color: #ffffff !important;
        font-size: 16px !important;
        line-height: 1 !important;
        transition: transform 0.3s ease !important;
    }

    .btn-team-oncology:hover .btn-arrow,
    .btn-team-location:hover .btn-arrow,
    .btn-team-hadley:hover .btn-arrow {
        color: #ffffff !important;
        transform: translateX(4px) !important;
    }

    .btn-team-hospital:hover .btn-arrow,
    .btn-team-hca:hover .btn-arrow {
        color: #ffffff !important;
        transform: translateX(4px) !important;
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

<script>
document.addEventListener("DOMContentLoaded", function() {
    var header = document.querySelector("header.inner-header");
    if (!header) return;

    function checkHeaderScroll() {
        if (window.scrollY > 80) {
            header.classList.add("scrolled-past-hero");
        } else {
            header.classList.remove("scrolled-past-hero");
        }
    }

    window.addEventListener("scroll", checkHeaderScroll);
    checkHeaderScroll();
});
</script>

    <main class="w-full overflow-hidden bg-background text-on-background font-body-md">
        
        <!-- HERO SECTION -->
        <section class="relative pt-36 md:pt-48 pb-16 md:pb-24 px-6 md:px-12 max-w-[1280px] mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-20 items-center">
                <div class="col-span-12 lg:col-span-6 relative z-20" data-aos="fade-up">
                    <span class="font-label-sm text-label-sm text-secondary uppercase mb-4 md:mb-6 block" style="font-family: 'Manrope', sans-serif !important;">
                        <?php echo esc_html( jajini_get_team_field( 'hero', 'badge' ) ); ?>
                    </span>
                    <h1 class="hero-title-ref mb-6 md:mb-10 text-primary" style="font-family: 'Cormorant Garamond', serif !important; color: #b06080 !important; font-weight: 700 !important; font-size: 50px !important; line-height: 1.15 !important; letter-spacing: -0.01em !important; white-space: nowrap !important;">
                        <?php 
                        $hero_title = jajini_get_team_field( 'hero', 'title' );
                        if ( preg_match( '/Multi-?\s*Disciplinary\s*Team/i', $hero_title ) ) {
                            echo 'Our Multi-Disciplinary Team';
                        } else {
                            echo nl2br( esc_html( $hero_title ) );
                        }
                        ?>
                    </h1>
                    <p class="font-body-lg text-base md:text-lg text-on-background/80 max-w-lg mb-8 md:mb-12 border-l-4 border-secondary pl-6 md:pl-8" style="font-family: 'Manrope', sans-serif !important;">
                        <?php echo esc_html( jajini_get_team_field( 'hero', 'desc' ) ); ?>
                    </p>
                    <div class="flex gap-8 md:gap-12 border-t border-outline/30 pt-6 md:pt-8 mb-8">
                        <div>
                            <span class="hero-stat-num-ref block leading-none mb-1" style="font-family: 'Manrope', sans-serif !important; color: #b06080 !important; font-weight: 700 !important; font-size: 44px !important;">
                                <?php echo esc_html( jajini_get_team_field( 'hero', 'stat1_num' ) ); ?>
                            </span>
                            <span class="text-xs md:text-label-sm font-label-sm text-secondary uppercase tracking-wider mt-1 block" style="font-family: 'Manrope', sans-serif !important;">
                                <?php echo esc_html( jajini_get_team_field( 'hero', 'stat1_label' ) ); ?>
                            </span>
                        </div>
                        <div>
                            <span class="hero-stat-num-ref block leading-none mb-1" style="font-family: 'Manrope', sans-serif !important; color: #b06080 !important; font-weight: 700 !important; font-size: 44px !important;">
                                <?php echo esc_html( jajini_get_team_field( 'hero', 'stat2_num' ) ); ?>
                            </span>
                            <span class="text-xs md:text-label-sm font-label-sm text-secondary uppercase tracking-wider mt-1 block" style="font-family: 'Manrope', sans-serif !important;">
                                <?php echo esc_html( jajini_get_team_field( 'hero', 'stat2_label' ) ); ?>
                            </span>
                        </div>
                    </div>

                    <?php 
                    $oncology_url  = jajini_get_team_field( 'hero', 'oncology_btn_url', 'https://www.hcahealthcare.co.uk/locations/specialist-centres/leaders-in-oncology-care' );
                    $oncology_text = jajini_get_team_field( 'hero', 'oncology_btn_text', 'Leaders in Oncology' );
                    $hospital_url  = jajini_get_team_field( 'hero', 'hospital_btn_url', 'https://www.royalfree.nhs.uk/' );
                    $hospital_text = jajini_get_team_field( 'hero', 'hospital_btn_text', 'Royal Free Hospital' );
                    $hadley_url    = jajini_get_team_field( 'hero', 'hadley_btn_url', 'https://www.royalfreeprivatepatients.com/hospitals/hadley-wood/' );
                    $hadley_text   = jajini_get_team_field( 'hero', 'hadley_btn_text', 'Hadley Wood Hospital' );
                    $hca_url       = jajini_get_team_field( 'hero', 'hca_btn_url', 'https://www.hcahealthcare.co.uk/locations/outpatients/the-harley-street-clinic/27-29-harley-street' );
                    $hca_text      = jajini_get_team_field( 'hero', 'hca_btn_text', 'HCA Healthcare' );
                    ?>
                    <div class="hero-team-buttons-wrapper">
                        <?php if ( ! empty( $oncology_url ) || ! empty( $oncology_text ) ) : ?>
                            <!-- Leaders in Oncology Button -->
                            <a href="<?php echo esc_url( ! empty( $oncology_url ) ? $oncology_url : '#' ); ?>" <?php echo ! empty( $oncology_url ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?> class="btn-team-oncology">
                                <span><?php echo esc_html( ! empty( $oncology_text ) ? $oncology_text : 'Leaders in Oncology' ); ?></span>
                                <span class="btn-arrow">&rarr;</span>
                            </a>
                        <?php endif; ?>

                        <?php if ( ! empty( $hospital_text ) || ! empty( $hospital_url ) ) : ?>
                            <!-- Royal Free Hospital Button -->
                            <a href="<?php echo esc_url( ! empty( $hospital_url ) ? $hospital_url : '#' ); ?>" <?php echo ! empty( $hospital_url ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?> class="btn-team-hospital">
                                <span><?php echo esc_html( ! empty( $hospital_text ) ? $hospital_text : 'Royal Free Hospital' ); ?></span>
                                <span class="btn-arrow">&rarr;</span>
                            </a>
                        <?php endif; ?>

                        <?php if ( ! empty( $hadley_text ) || ! empty( $hadley_url ) ) : ?>
                            <!-- Hadley Wood Hospital Button -->
                            <a href="<?php echo esc_url( ! empty( $hadley_url ) ? $hadley_url : '#' ); ?>" <?php echo ! empty( $hadley_url ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?> class="btn-team-hadley">
                                <span><?php echo esc_html( ! empty( $hadley_text ) ? $hadley_text : 'Hadley Wood Hospital' ); ?></span>
                                <span class="btn-arrow">&rarr;</span>
                            </a>
                        <?php endif; ?>

                        <?php if ( ! empty( $hca_text ) || ! empty( $hca_url ) ) : ?>
                            <!-- HCA Healthcare Button -->
                            <a href="<?php echo esc_url( ! empty( $hca_url ) ? $hca_url : '#' ); ?>" <?php echo ! empty( $hca_url ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?> class="btn-team-hca">
                                <span><?php echo esc_html( ! empty( $hca_text ) ? $hca_text : 'HCA Healthcare' ); ?></span>
                                <span class="btn-arrow">&rarr;</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-span-12 lg:col-span-6 mt-6 lg:mt-0 relative z-10" data-aos="fade-up" data-aos-delay="150">
                    <?php 
                    $hero_slides = jajini_get_team_hero_slides();
                    $slide_count = count( $hero_slides );
                    ?>
                    <div id="teamHeroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4500">
                        
                        <?php if ( $slide_count > 1 ) : ?>
                            <!-- Carousel Indicators -->
                            <div class="carousel-indicators mb-2" style="bottom: -45px;">
                                <?php foreach ( $hero_slides as $index => $slide ) : ?>
                                    <button type="button" data-bs-target="#teamHeroCarousel" data-bs-slide-to="<?php echo $index; ?>" class="<?php echo 0 === $index ? 'active' : ''; ?>" aria-current="<?php echo 0 === $index ? 'true' : 'false'; ?>" aria-label="Slide <?php echo $index + 1; ?>" style="background-color: #b06080; width: 24px; height: 4px; border-radius: 2px; border: 0;"></button>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Carousel Inner -->
                        <div class="carousel-inner">
                            <?php foreach ( $hero_slides as $index => $slide ) : 
                                $img_url  = isset( $slide['image'] ) ? $slide['image'] : '';
                                $name_tag = isset( $slide['name'] ) ? $slide['name'] : '';
                            ?>
                                <div class="carousel-item <?php echo 0 === $index ? 'active' : ''; ?>">
                                    <div class="editorial-image-mask overflow-hidden bg-surface-variant shadow-2xl rounded-2xl w-full h-[300px] sm:h-[360px] lg:h-[410px]">
                                        <img alt="<?php echo esc_attr( ! empty( $name_tag ) ? $name_tag : 'Our Medical Leadership Team' ); ?>" class="w-full h-full object-cover object-center" src="<?php echo esc_url( $img_url ); ?>"/>
                                    </div>

                                    <?php if ( ! empty( $name_tag ) ) : ?>
                                        <!-- NAME UNDER HERO IMAGE -->
                                        <div class="mt-3 text-center">
                                            <h4 class="text-xl md:text-2xl font-bold m-0" style="color: #b06080 !important; font-family: 'Cormorant Garamond', serif !important; font-weight: 700 !important;">
                                                <?php echo esc_html( $name_tag ); ?>
                                            </h4>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- COLLABORATIVE MEDICINE SECTION (SECTION 1: IMAGE LEFT / CONTENT RIGHT) -->
        <section class="py-16 md:py-24 bg-background px-6 md:px-12">
            <div class="max-w-[1280px] mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                    <div class="col-span-12 lg:col-span-7 relative" data-aos="fade-up">
                        <div class="h-[300px] md:h-[500px] overflow-hidden shadow-xl rounded-2xl">
                            <img alt="Medical staff" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-700" src="<?php echo esc_url( jajini_get_team_field( 'collaborative', 'image' ) ); ?>"/>
                        </div>
                    </div>
                    <div class="col-span-12 lg:col-span-5 lg:-ml-20 z-20 bg-surface p-6 md:p-12 shadow-2xl border-t-8 border-secondary rounded-2xl" style="font-family: 'Manrope', sans-serif !important;" data-aos="fade-up" data-aos-delay="150">
                        <h2 class="font-headline-md text-2xl md:text-3xl text-primary font-bold mb-4 md:mb-6" style="font-family: 'Manrope', sans-serif !important;">
                            <?php echo esc_html( jajini_get_team_field( 'collaborative', 'title' ) ); ?>
                        </h2>
                        <p class="font-body-md text-[18px] text-on-background/80 leading-relaxed mb-6" style="font-family: 'Manrope', sans-serif !important; font-size: 18px !important;">
                            <?php echo esc_html( jajini_get_team_field( 'collaborative', 'desc' ) ); ?>
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ROYAL FREE HOSPITAL CARE SECTION (SECTION 2: CONTENT LEFT / IMAGE RIGHT) -->
        <section class="py-16 md:py-24 bg-background px-6 md:px-12">
            <div class="max-w-[1280px] mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                    <!-- Content on Left Side -->
                    <div class="col-span-12 lg:col-span-5 lg:-mr-20 z-20 bg-surface p-6 md:p-12 shadow-2xl border-t-8 border-primary rounded-2xl" style="font-family: 'Manrope', sans-serif !important;" data-aos="fade-up">
                        <h2 class="font-headline-md text-2xl md:text-3xl text-primary font-bold mb-4 md:mb-6" style="font-family: 'Manrope', sans-serif !important;">
                            <?php echo esc_html( jajini_get_team_field( 'royal_hospital', 'title', 'Royal Free Hospital Care' ) ); ?>
                        </h2>
                        <p class="font-body-md text-[18px] text-on-background/80 leading-relaxed mb-6" style="font-family: 'Manrope', sans-serif !important; font-size: 18px !important;">
                            <?php echo esc_html( jajini_get_team_field( 'royal_hospital', 'desc', 'Ms Jajini Varghese serves as Clinical Lead for Breast Surgery Services at Royal Free London NHS Foundation Trust. Through integrated NHS clinical pathways and state-of-the-art diagnostic imaging, we provide rapid-access breast assessment, oncoplastic surgery, and advanced breast reconstruction in a dedicated clinical environment.' ) ); ?>
                        </p>
                    </div>
                    <!-- Image on Right Side -->
                    <div class="col-span-12 lg:col-span-7 relative z-10" data-aos="fade-up" data-aos-delay="150">
                        <div class="h-[300px] md:h-[500px] overflow-hidden shadow-xl rounded-2xl">
                            <img alt="Royal Free Hospital" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-700" src="<?php echo esc_url( jajini_get_team_field( 'royal_hospital', 'image' ) ); ?>"/>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- LOCATIONS SECTION -->
        <section class="py-16 md:py-32 px-6 md:px-12 bg-white">
            <div class="max-w-[1280px] mx-auto text-center mb-16 md:mb-20" data-aos="fade-up">
                <h2 class="font-headline-md text-2xl md:text-3xl font-bold text-primary uppercase tracking-tight mb-3" style="color: #b06080 !important; font-family: 'Manrope', sans-serif !important;">
                    <?php echo esc_html( jajini_get_team_field( 'leadership', 'title', 'Our Locations' ) ); ?>
                </h2>
                <div class="w-24 h-1 bg-secondary mx-auto" style="background-color: #9c8449 !important;"></div>
            </div>
            
            <div class="max-w-[1280px] mx-auto grid grid-cols-1 md:grid-cols-3 gap-12 lg:gap-16">
                <?php
                $locations  = jajini_get_team_locations();
                $loop_index = 0;
                foreach ( $locations as $loc ) :
                    $l_name    = isset( $loc['name'] ) ? $loc['name'] : '';
                    $l_address = isset( $loc['address'] ) ? $loc['address'] : '';
                    $l_phone   = isset( $loc['phone'] ) ? $loc['phone'] : '';
                    $l_email   = isset( $loc['email'] ) ? $loc['email'] : '';
                    $l_img     = ! empty( $loc['image'] ) ? $loc['image'] : get_template_directory_uri() . '/images/about-main-02.jpg';
                    $l_link    = ! empty( $loc['link'] ) ? $loc['link'] : '#';
                    $aos_delay = ( $loop_index % 3 ) * 100;
                ?>
                <div class="flex flex-col items-center text-center group h-full justify-between" data-aos="fade-up" data-aos-delay="<?php echo esc_attr( $aos_delay ); ?>" style="font-family: 'Manrope', sans-serif !important;">
                    <!-- TOP CONTENT WRAPPER -->
                    <div class="flex flex-col items-center w-full">
                        <!-- CIRCULAR IMAGE WITH CREAM BORDER & SOFT SHADOW -->
                        <div class="w-52 h-52 md:w-60 md:h-60 rounded-full overflow-hidden mb-4 md:mb-5 border-[10px] md:border-[12px] border-[#f4eee6] shadow-xl group-hover:border-[#eaddcd] transition-all duration-500 flex-shrink-0">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?php echo esc_url( $l_img ); ?>" alt="<?php echo esc_attr( $l_name ); ?>"/>
                        </div>
                        
                        <!-- CLINIC / HOSPITAL NAME -->
                        <div class="min-h-[44px] md:min-h-[50px] flex items-center justify-center w-full mb-2">
                            <h3 class="font-headline-md text-xl md:text-2xl font-bold m-0 text-center" style="color: #b06080 !important; font-size: 21px !important; font-family: 'Manrope', sans-serif !important; font-weight: 700 !important; line-height: 1.25 !important;">
                                <?php 
                                $display_l_name = str_replace( 'Patients Unit', '<br>Patients Unit', $l_name );
                                echo wp_kses_post( nl2br( $display_l_name ) ); 
                                ?>
                            </h3>
                        </div>

                        <!-- TELEPHONE NUMBER -->
                        <div class="flex items-center justify-center w-full mb-2">
                            <?php if ( ! empty( $l_phone ) ) : ?>
                                <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $l_phone ) ); ?>" class="text-xs md:text-sm font-bold tracking-wider hover:underline" style="color: #000000 !important; font-size: 18px !important; font-family: 'Manrope', sans-serif !important; text-decoration: none;">
                                    <?php echo esc_html( $l_phone ); ?>
                                </a>
                            <?php endif; ?>
                        </div>

                        <!-- ADDRESS -->
                        <div class="min-h-[40px] md:min-h-[44px] flex items-center justify-center w-full mb-2">
                            <?php if ( ! empty( $l_address ) ) : ?>
                                <div class="font-body-md text-sm md:text-base text-on-background/75 max-w-[300px] mx-auto leading-snug" style="font-family: 'Manrope', sans-serif !important; line-height: 1.35 !important;">
                                    <?php echo nl2br( wp_kses_post( $l_address ) ); ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- EMAIL ADDRESS -->
                        <div class="flex items-center justify-center w-full mb-3">
                            <?php if ( ! empty( $l_email ) ) : ?>
                                <a href="mailto:<?php echo esc_attr( $l_email ); ?>" class="text-sm font-medium hover:underline break-all" style="color: #b06080 !important; font-family: 'Manrope', sans-serif !important; text-decoration: none;">
                                    <?php echo esc_html( $l_email ); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- VIEW LOCATION BUTTON (ALIGNED AT BOTTOM ACROSS ALL 3 CARDS) -->
                    <div class="mt-auto pt-3 w-full flex justify-center">
                        <a href="<?php echo esc_url( ! empty( $l_link ) && '#' !== $l_link ? $l_link : '#' ); ?>" class="btn-team-location inline-flex items-center justify-center gap-2 no-underline text-center">
                            <span>View Location</span>
                            <span class="btn-arrow">&rarr;</span>
                        </a>
                    </div>
                </div>
                <?php $loop_index++; endforeach; ?>
            </div>
                </section>

        <!-- CTA SECTION -->
        <section class="page-cta-wrap" data-aos="fade-up">
            <div class="page-cta-card" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/images/cta-background.jpg' ); ?>');">
                <div class="page-cta-content">
                    <h2>Speak with<br>our&nbsp;team</h2>
                    <p>Whether you need an assessment, a second opinion or ongoing care, Ms Varghese and her team are here to guide you. Book a consultation to take the first step.</p>
                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="page-cta-btn">Book a Consultation</a>
                    <p class="page-cta-sub">Send us a message or give us a call.<br>We're here to help.</p>
                </div>
            </div>
        </section>

    </main>

<?php include 'footer.php' ;?>
