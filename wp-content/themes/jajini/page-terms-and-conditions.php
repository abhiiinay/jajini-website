<?php
/**
 * Template Name: Terms and Conditions
 */
include 'header.php'; ?>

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
        .legal-page-content .custom-container,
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
    .legal-page-content h2,
    .legal-page-content h3,
    .legal-page-content h4 {
        font-family: 'Manrope', sans-serif !important;
        color: #000000 !important;
        margin-top: 36px;
        margin-bottom: 14px;
        font-weight: 700;
    }
    .legal-page-content h2 {
        font-size: 28px !important;
    }
    .legal-page-content h3 {
        font-size: 24px !important;
    }
    .legal-page-content h4 {
        font-size: 20px !important;
    }
    .legal-page-content p,
    .legal-page-content li,
    .legal-page-content span,
    .legal-page-content div {
        color: #000000 !important;
        font-family: 'Manrope', sans-serif !important;
        font-size: 18px !important;
        line-height: 1.8 !important;
    }
    .legal-page-content a {
        color: #000000 !important;
        font-family: 'Manrope', sans-serif !important;
        font-size: 18px !important;
        text-decoration: underline;
        transition: color 0.2s ease;
    }
    .legal-page-content a:hover {
        color: rgb(176, 96, 128) !important;
    }
    .legal-page-content ul {
        margin: 12px 0 20px 24px;
        padding: 0;
    }
    .legal-page-content ul li {
        margin-bottom: 10px;
    }
    .legal-page-content .legal-meta {
        font-size: 16px !important;
        color: #555555 !important;
        margin-bottom: 24px;
    }
    .legal-page-content .legal-meta * {
        color: #555555 !important;
    }
</style>

<!-- Main Content Start  -->
<main>

    <nav class="pageTitle" aria-label="breadcrumb">
        <div class="custom-container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color: #000000 !important; text-decoration: none;">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page" style="color: rgb(176, 96, 128) !important;"><?php echo esc_html( get_the_title() ); ?></li>
            </ol>
        </div>
    </nav>

    <section class="container-fluid page-title-section">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="title-block text-center">
                        <h1><?php echo esc_html( get_the_title() ); ?></h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php
    $legal_post_id   = get_the_ID();
    $last_updated    = get_post_meta( $legal_post_id, '_legal_last_updated', true );
    if ( empty( $last_updated ) ) {
        $last_updated = get_the_modified_date( 'F j, Y' );
    }
    $page_body       = get_post_field( 'post_content', $legal_post_id );
    ?>

    <section class="container-fluid mainContent legal-page-content py-5">
        <div class="container custom-container">
            <div class="row justify-content-center">
                <div class="col-12 col-xl-11">

                    <p class="legal-meta">
                        
                        <strong>Last updated:</strong> <?php echo esc_html( $last_updated ); ?>
                    </p>

                    <div class="legal-body-content">
                        <?php
                        if ( ! empty( trim( $page_body ) ) ) {
                            echo apply_filters( 'the_content', $page_body );
                        } else {
                        ?>
                            <p>
                                Welcome to www.jajini.com, the website of Ms Jajini Susan Varghese, Consultant Oncoplastic Breast Surgeon. Ms Varghese practises from The London Breast Institute (HCA Women's Health Centre, 27–29 Harley Street, London W1G 9QP), the Royal Free Hospital Private Patients Unit, and Hadley Wood Hospital.
                            </p>
                            <p>
                                <strong>By accessing or using this Website, you agree to be bound by these Terms. If you do not agree, please do not use the Website.</strong>
                            </p>

                            <h3>1. Who we are</h3>
                            <p>
                                References to "we", "us", or "our" mean Ms Jajini Susan Varghese and her practice as described above. Ms Varghese is a Consultant Oncoplastic Breast Surgeon registered with the General Medical Council (GMC). Treatment delivered at HCA Healthcare UK, Royal Free London NHS Foundation Trust, or Hadley Wood Hospital is also subject to the terms, policies, and regulatory oversight (including Care Quality Commission registration, where applicable) of those organisations.
                            </p>
                            <p>
                                Contact: 📧 <a href="mailto:msvarghesespa@hcahealthcare.co.uk">msvarghesespa@hcahealthcare.co.uk</a> &middot; 📞 <a href="tel:+442070345175">+44 (0)20 7034 5175</a>
                            </p>

                            <h3>2. Age restriction and clinical image content</h3>
                            <p>
                                This Website contains genuine clinical photographs of real patients, including before-and-after surgical images, which may include nudity. Access to this content is restricted to visitors aged 18 or over, confirmed via a site-wide age-verification step. By using this Website, you confirm that you are 18 years of age or older. If you are under 18, you must leave the Website immediately.
                            </p>

                            <h3>3. Not medical advice</h3>
                            <p>
                                The content of this Website &mdash; including information on the Conditions, Procedures, FAQ, and Blog pages &mdash; is provided for general informational purposes only. It is not medical advice, is not a substitute for an in-person consultation, diagnosis, or treatment from a qualified clinician, and should not be relied upon to make decisions about your health.
                            </p>
                            <p>
                                No doctor-patient relationship is created by browsing this Website, submitting an enquiry, or reading any content on it. A doctor-patient relationship, and the duty of care that comes with it, begins only once a formal consultation has taken place and been accepted by Ms Varghese or her clinical team.
                            </p>
                            <p>
                                If you have a medical concern, please seek advice from your GP or another appropriately qualified healthcare professional. If you believe you are experiencing a medical emergency, contact emergency services immediately.
                            </p>

                            <h3>4. Individual results vary</h3>
                            <p>
                                Any before-and-after photographs, case studies, testimonials, or descriptions of outcomes shown on this Website reflect the results of specific individual patients and are provided for illustrative purposes only. They are not a guarantee, promise, or prediction of the results any other patient will achieve. Surgical and treatment outcomes vary based on individual anatomy, health, healing, and other factors, and will be discussed with you individually as part of your consultation.
                            </p>
                            <p>
                                We hold signed, dated records confirming that published before-and-after images are genuine and unaltered other than routine cropping or background adjustment for consistency, in line with ASA/CAP Code requirements for the advertising of cosmetic and surgical procedures.
                            </p>

                            <h3>5. Protecting our clinical images &mdash; copyright and intellectual property</h3>
                            <p>
                                All content on this Website &mdash; including text, clinical images, diagrams, design, logos, and audio/video &mdash; is the property of Ms Jajini Susan Varghese or used under licence, and is protected by UK and international copyright law.
                            </p>
                            <p>
                                <strong>Clinical images:</strong> The clinical photographs and before-and-after images published on this Website are of real patients who have given specific, informed consent for their images to appear here. You must not under any circumstances:
                            </p>
                            <ul>
                                <li>Copy, download, screenshot, scrape, or reproduce any clinical photograph from this Website for use on another website, on social media, in print, in advertising, or in any other medium</li>
                                <li>Use or display any image from this Website to represent it as the work or patient of another surgeon, practitioner, or clinic</li>
                                <li>Modify, crop, or alter any image in a way that misrepresents the patient, the procedure, or the outcome shown</li>
                                <li>Use automated software (such as web scrapers, crawlers, or harvesting tools) to systematically extract images or other content from this Website</li>
                            </ul>
                            <p>
                                Unauthorised use of clinical images is a serious breach of copyright and patient privacy. We actively monitor for unauthorised use of our content and will pursue legal action, including claims for damages and statutory copyright infringement remedies, against individuals or organisations that misappropriate our materials.
                            </p>

                            <h3>6. Enquiries, consultations, and bookings</h3>
                            <p>
                                Submitting an enquiry through the Contact or "Schedule a Consult" form does not constitute a confirmed appointment. We will contact you using the details you provide to discuss availability, fees, and next steps.
                            </p>
                            <p>
                                Fees for consultations, procedures, and hospital care will be clearly communicated to you before you commit to treatment. If you are funding treatment through private medical insurance, it is your responsibility to confirm that your insurer covers the proposed consultation or procedure, and to obtain pre-authorisation where required.
                            </p>

                            <h3>7. Accuracy of information</h3>
                            <p>
                                We make every effort to keep the information on this Website accurate and up to date. However, medical knowledge evolves, and information may become outdated. We do not warrant that all content is complete, accurate, or current at any given time.
                            </p>

                            <h3>8. Links to other websites</h3>
                            <p>
                                This Website may link to external websites, including hospital sites (HCA Healthcare, Royal Free Hospital), medical directories, professional associations (BAPRAS, ABS), or third-party review platforms. These links are provided for convenience only. We have no control over the content, privacy practices, or availability of those sites and accept no responsibility for them.
                            </p>

                            <h3>9. Privacy and cookies</h3>
                            <p>
                                Your use of this Website is also governed by our <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>, which explains how we collect, store, and process your personal data, including the use of cookies and other tracking technologies.
                            </p>

                            <h3>10. Limitation of liability</h3>
                            <p>
                                To the maximum extent permitted by English law, Ms Jajini Susan Varghese and her practice exclude all liability for any direct, indirect, incidental, or consequential loss or damage arising out of or in connection with:
                            </p>
                            <ul>
                                <li>Your use of, or inability to use, this Website</li>
                                <li>Any reliance placed on the content of this Website</li>
                                <li>Any interruption, technical fault, virus, or malware that may affect your device through use of this Website</li>
                            </ul>
                            <p>
                                Nothing in these Terms limits or excludes liability for death or personal injury resulting from negligence, fraud, or fraudulent misrepresentation, or any other liability that cannot be excluded or limited under English law.
                            </p>

                            <h3>11. Changes to these terms</h3>
                            <p>
                                We may update these Terms at any time without prior notice. The "Last updated" date at the top of this page indicates when changes were last made. Your continued use of the Website after any change constitutes your acceptance of the new Terms.
                            </p>

                            <h3>12. Governing law and jurisdiction</h3>
                            <p>
                                These Terms, and any dispute or claim arising out of or in connection with them (including non-contractual disputes or claims), are governed by and construed in accordance with the laws of England and Wales. The courts of England and Wales have exclusive jurisdiction.
                            </p>

                            <h3>13. Contact us</h3>
                            <p>
                                If you have any questions about these Terms, please contact:<br>
                                <strong>Ms Jajini Susan Varghese</strong><br>
                                The London Breast Institute, HCA Women's Health Centre, 27–29 Harley Street, London W1G 9QP<br>
                                📧 <a href="mailto:msvarghesespa@hcahealthcare.co.uk">msvarghesespa@hcahealthcare.co.uk</a> &middot; 📞 <a href="tel:+442070345175">+44 (0)20 7034 5175</a>
                            </p>

                            <h3 class="mt-4">Related policy</h3>
                            <p>
                                These Terms should be read alongside our <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy &amp; Cookie Policy</a>, which explains how we collect, use, and protect personal data &mdash; including clinical photographs &mdash; in more detail.
                            </p>
                        <?php } ?>
                    </div>

                </div>
            </div>
        </div>
    </section>

</main>
<!-- Main Content End  -->

<?php include 'footer.php'; ?>
