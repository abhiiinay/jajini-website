<?php
/**
 * Template Name: Sitemap
 * Description: Clean sitemap template matching theme hero banner and reference link list.
 */

include get_template_directory() . '/header.php';

// Complete sitemap dataset categorized into columns
$sitemap_data = array(
    'procedures' => array(
        'heading' => 'Procedures & Surgeries',
        'items'   => array(
            array(
                'url'   => home_url( '/procedures/breast-augmentation/' ),
                'title' => 'Breast Augmentation in London, UK',
                'meta'  => 'Breast Augmentation in London, UK | Ms Jajini Varghese, Harley St',
            ),
            array(
                'url'   => home_url( '/procedures/breast-conserving-surgery-in-london/' ),
                'title' => 'Breast Conserving Surgery in London',
                'meta'  => 'Breast Conserving Surgery London, Lumpectomy Specialist | Jajini',
            ),
            array(
                'url'   => home_url( '/procedures/breast-implant-exchange/' ),
                'title' => 'Breast Implant exchange with or without lift',
                'meta'  => 'Breast Implant Exchange With or Without Lift | Jajini',
            ),
            array(
                'url'   => home_url( '/procedures/breast-implant-removal/' ),
                'title' => 'Breast Implant Removal',
                'meta'  => 'Breast Implant Removal London, Implant Revision Surgery, Ms Jajini Varghese',
            ),
            array(
                'url'   => home_url( '/procedures/breast-reduction-surgery/' ),
                'title' => 'Breast Reduction Surgery in London',
                'meta'  => 'Breast Reduction Surgery London: Cost, Recovery & Results',
            ),
            array(
                'url'   => home_url( '/procedures/breast-uplift/' ),
                'title' => 'Breast Uplift (Mastopexy) in London, UK',
                'meta'  => 'Breast Uplift (Mastopexy) London | Ms Jajini Varghese',
            ),
            array(
                'url'   => home_url( '/procedures/chest-wall-perforator-flaps/' ),
                'title' => 'Chest Wall Perforator Flaps in London',
                'meta'  => 'Chest Wall Perforator Flaps in London | Jajini',
            ),
            array(
                'url'   => home_url( '/procedures/fat-transfer/' ),
                'title' => 'Fat Transfer',
                'meta'  => 'Breast Fat Transfer London | Grafting After Cancer Surgery | Ms Jajini Varghese',
            ),
            array(
                'url'   => home_url( '/procedures/mastectomy-and-reconstructive/' ),
                'title' => 'Mastectomy and Reconstruction Options in London',
                'meta'  => 'Breast Reconstruction London, Nipple Sparing Mastectomy, Jajini',
            ),
            array(
                'url'   => home_url( '/procedures/therapeutic-mammoplasty/' ),
                'title' => 'Therapeutic Mammoplasty in London',
                'meta'  => 'Therapeutic Mammoplasty in London, Ms Jajini Varghese',
            ),
        ),
    ),

    'conditions' => array(
        'heading' => 'Conditions We Treat',
        'items'   => array(
            array(
                'url'   => home_url( '/conditions/benign-breast-disease/' ),
                'title' => 'Benign Breast Disease',
                'meta'  => 'Benign Breast Disease Treatment London | Jajini Varghese',
            ),
            array(
                'url'   => home_url( '/conditions/breast-asymmetry/' ),
                'title' => 'Breast Asymmetry',
                'meta'  => 'Breast Asymmetry Correction London | Uneven Breast Surgery | Ms Jajini Susan Varghese',
            ),
            array(
                'url'   => home_url( '/conditions/breast-cancer/' ),
                'title' => 'Breast Cancer',
                'meta'  => 'Private Breast Cancer Treatment London, Specialist Surgeon, Ms Jajini Susan Varghese',
            ),
            array(
                'url'   => home_url( '/conditions/breast-cysts/' ),
                'title' => 'Breast Cysts',
                'meta'  => 'Breast Cysts Treatment London | Ms Jajini Susan Varghese',
            ),
            array(
                'url'   => home_url( '/conditions/capsular-contracture/' ),
                'title' => 'Capsular Contracture',
                'meta'  => 'Capsular Contracture Treatment | Ms Jajini Susan Varghese',
            ),
            array(
                'url'   => home_url( '/conditions/dense-breasts/' ),
                'title' => 'Dense Breasts',
                'meta'  => 'Dense Breasts Explained | Ms Jajini Susan Varghese',
            ),
            array(
                'url'   => home_url( '/conditions/fibroadenoma/' ),
                'title' => 'Fibroadenoma',
                'meta'  => 'Fibroadenoma Treatment London | Ms Jajini Varghese',
            ),
            array(
                'url'   => home_url( '/conditions/mastalgia/' ),
                'title' => 'Mastalgia',
                'meta'  => 'Mastalgia (Breast Pain) Treatment London | Jajini Varghese',
            ),
            array(
                'url'   => home_url( '/conditions/mastitis/' ),
                'title' => 'Mastitis',
                'meta'  => 'Mastitis Treatment London | Ms Jajini Susan Varghese',
            ),
            array(
                'url'   => home_url( '/conditions/tuberous-breasts/' ),
                'title' => 'Tuberous Breasts',
                'meta'  => 'Tuberous Breasts Treatment | Ms Jajini Susan Varghese',
            ),
        ),
    ),

    'main_pages' => array(
        'heading' => 'Main & Practice Pages',
        'items'   => array(
            array(
                'url'   => home_url( '/' ),
                'title' => 'Home',
                'meta'  => 'Ms Jajini Susan Varghese | Consultant Breast Cancer Surgeon London, Private Breast Surgeon',
            ),
            array(
                'url'   => home_url( '/about/' ),
                'title' => 'About Ms Jajini Susan Varghese',
                'meta'  => 'Consultant Plastic & Breast Oncology Surgeon | Jajini',
            ),
            array(
                'url'   => home_url( '/about/jajini-susan-varghese/' ),
                'title' => 'Ms Jajini Susan Varghese',
                'meta'  => 'Ms Jajini Susan Varghese | Consultant Plastic & Breast Oncology Surgeon London',
            ),
            array(
                'url'   => home_url( '/blogs/' ),
                'title' => 'Blogs',
                'meta'  => 'Breast Surgery Blog & Patient Guides | Jajini Varghese',
            ),
            array(
                'url'   => home_url( '/conditions/' ),
                'title' => 'Conditions',
                'meta'  => 'Breast Conditions We Treat | Ms Jajini Susan Varghese',
            ),
            array(
                'url'   => home_url( '/contact/' ),
                'title' => 'Contact',
                'meta'  => 'Contact Ms Jajini Susan Varghese | Breast Surgeon London',
            ),
            array(
                'url'   => home_url( '/diagnosis-and-prevention/' ),
                'title' => 'Diagnosis and Prevention',
                'meta'  => 'Diagnosis and Prevention | Ms Jajini Susan Varghese',
            ),
            array(
                'url'   => home_url( '/faq/' ),
                'title' => 'Frequently Asked Questions',
                'meta'  => 'Frequently Asked Questions | Ms Jajini Susan Varghese',
            ),
            array(
                'url'   => home_url( '/gallery/' ),
                'title' => 'Before & After Gallery',
                'meta'  => 'Before and After Gallery | Ms Jajini Susan Varghese',
            ),
            array(
                'url'   => home_url( '/meet-the-team/' ),
                'title' => 'Our Multi-Disciplinary Team',
                'meta'  => 'Our Multi-Disciplinary Team | Ms Jajini Susan Varghese',
            ),
            array(
                'url'   => home_url( '/procedures/' ),
                'title' => 'Our Procedures',
                'meta'  => 'Breast Surgery Procedures London | Jajini Varghese',
            ),
            array(
                'url'   => home_url( '/privacy-policy/' ),
                'title' => 'Privacy Policy',
                'meta'  => 'Privacy Policy | Ms Jajini Susan Varghese, London',
            ),
            array(
                'url'   => home_url( '/terms-and-conditions/' ),
                'title' => 'Terms & Conditions',
                'meta'  => 'Terms & Conditions | Ms Jajini Susan Varghese, London',
            ),
        ),
    ),

    'blogs' => array(
        'heading' => 'Articles & Patient Guides',
        'items'   => array(
            array(
                'url'   => home_url( '/blog/breast-implants-in-2026-latest-innovations-safety-updates-what-patients-should-know/' ),
                'title' => 'Breast Implants in 2026: Latest Innovations, Safety Updates & What Patients Should Know',
                'meta'  => 'Breast Implants in 2026: Latest Innovations & Safety',
            ),
            array(
                'url'   => home_url( '/blog/breast-reconstruction-modern-options-recovery-life-after-surgery/' ),
                'title' => 'Breast Reconstruction: Modern Options, Recovery & Life After Surgery',
                'meta'  => 'Breast Reconstruction Surgery London | Ms Jajini Varghese',
            ),
            array(
                'url'   => home_url( '/blog/dedicated-breast-surgeon-purpose-built-facility/' ),
                'title' => 'Dedicated breast surgeon, purpose-built facility',
                'meta'  => 'Dedicated Breast Surgeon, Purpose-Built Facility | Jajini',
            ),
            array(
                'url'   => home_url( '/blog/how-well-do-you-know-your-breasts/' ),
                'title' => 'How well do you know your breasts?',
                'meta'  => 'How Well Do You Know Your Breasts? | Breast Cancer Awareness',
            ),
            array(
                'url'   => home_url( '/blog/understanding-benign-breast-conditions/' ),
                'title' => 'Understanding Benign Breast Conditions: Causes, Symptoms & When to Seek Medical Advice',
                'meta'  => 'Benign Breast Conditions Explained | Ms Jajini Varghese',
            ),
        ),
    ),
);
?>

<style>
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
        .sitemap-content-area .custom-container,
        .page-title-section .custom-container,
        .pageTitle .custom-container {
            max-width: 1540px !important;
            width: 100% !important;
            margin-left: auto !important;
            margin-right: auto !important;
            padding-left: 30px !important;
            padding-right: 30px !important;
        }
    }
    .pageTitle .breadcrumb-item.active,
    .pageTitle .breadcrumb-item.active * {
        color: rgb(176, 96, 128) !important;
    }
    .page-title-section h1,
    .page-title-section .title-block h1 {
        font-family: 'Manrope', sans-serif !important;
        font-size: 34px !important;
        font-weight: 700 !important;
        color: #000000 !important;
        line-height: 1.25 !important;
    }

    /* Sitemap link lists matching reference screenshot */
    .sitemap-content-area {
        background-color: #ffffff !important;
        padding-top: 55px !important;
        padding-bottom: 90px !important;
    }

    .sitemap-columns-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 40px 32px;
        align-items: start;
    }

    @media (max-width: 1200px) {
        .sitemap-columns-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 40px 30px;
        }
    }

    @media (max-width: 640px) {
        .sitemap-columns-grid {
            grid-template-columns: 1fr;
            gap: 35px 20px;
        }
    }

    .sitemap-col {
        display: flex;
        flex-direction: column;
    }

    /* Heading: Deep blue bold matching reference image */
    .sitemap-heading {
        font-family: 'Manrope', sans-serif !important;
        font-size: 24px !important;
        font-weight: 750 !important;
        color: #0b4d75 !important;
        margin: 0 0 20px 0 !important;
        line-height: 1.25 !important;
        padding-bottom: 12px;
        border-bottom: 2px solid #e2e8f0;
        letter-spacing: -0.2px;
    }

    /* Vertical list of links */
    .sitemap-links-list {
        list-style: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    .sitemap-links-list li {
        margin-bottom: 11px !important;
        line-height: 1.45 !important;
    }

    .sitemap-links-list li a {
        color: #4a779d !important;
        font-size: 15.5px !important;
        font-weight: 500 !important;
        font-family: 'Manrope', sans-serif !important;
        text-decoration: none !important;
        display: inline-block !important;
        transition: color 0.18s ease, transform 0.18s ease !important;
        word-break: break-word;
    }

    .sitemap-links-list li a:hover {
        color: #0b4d75 !important;
        text-decoration: underline !important;
        transform: translateX(3px);
    }
</style>

<!-- Main Content Start -->
<main>

    <!-- ── 1. Breadcrumbs Matching Reference Image ── -->
    <nav class="pageTitle" aria-label="breadcrumb">
        <div class="custom-container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color: #000000 !important; text-decoration: none;">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page" style="color: rgb(176, 96, 128) !important;">Sitemap</li>
            </ol>
        </div>
    </nav>

    <!-- ── 2. Hero Banner Matching Reference Image ── -->
    <section class="container-fluid page-title-section">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="title-block text-center">
                        <h1>Sitemap</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── 3. Content Area with Clean Link Columns ── -->
    <section class="container-fluid mainContent sitemap-content-area py-5">
        <div class="container custom-container">
            <div class="sitemap-columns-grid">

                <!-- Column 1: Procedures & Surgeries -->
                <div class="sitemap-col">
                    <h2 class="sitemap-heading"><?php echo esc_html( $sitemap_data['procedures']['heading'] ); ?></h2>
                    <ul class="sitemap-links-list">
                        <?php foreach ( $sitemap_data['procedures']['items'] as $item ) : ?>
                            <li>
                                <a href="<?php echo esc_url( $item['url'] ); ?>" title="<?php echo esc_attr( $item['meta'] ); ?>">
                                    <?php echo esc_html( $item['title'] ); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Column 2: Conditions We Treat -->
                <div class="sitemap-col">
                    <h2 class="sitemap-heading"><?php echo esc_html( $sitemap_data['conditions']['heading'] ); ?></h2>
                    <ul class="sitemap-links-list">
                        <?php foreach ( $sitemap_data['conditions']['items'] as $item ) : ?>
                            <li>
                                <a href="<?php echo esc_url( $item['url'] ); ?>" title="<?php echo esc_attr( $item['meta'] ); ?>">
                                    <?php echo esc_html( $item['title'] ); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Column 3: Main & Practice Pages -->
                <div class="sitemap-col">
                    <h2 class="sitemap-heading"><?php echo esc_html( $sitemap_data['main_pages']['heading'] ); ?></h2>
                    <ul class="sitemap-links-list">
                        <?php foreach ( $sitemap_data['main_pages']['items'] as $item ) : ?>
                            <li>
                                <a href="<?php echo esc_url( $item['url'] ); ?>" title="<?php echo esc_attr( $item['meta'] ); ?>">
                                    <?php echo esc_html( $item['title'] ); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Column 4: Articles & Patient Guides -->
                <div class="sitemap-col">
                    <h2 class="sitemap-heading"><?php echo esc_html( $sitemap_data['blogs']['heading'] ); ?></h2>
                    <ul class="sitemap-links-list">
                        <?php foreach ( $sitemap_data['blogs']['items'] as $item ) : ?>
                            <li>
                                <a href="<?php echo esc_url( $item['url'] ); ?>" title="<?php echo esc_attr( $item['meta'] ); ?>">
                                    <?php echo esc_html( $item['title'] ); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

            </div>
        </div>
    </section>

</main>

<?php
include get_template_directory() . '/footer.php';
