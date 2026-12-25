<?php
/**
 * Template Name: Privacy Policy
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
                        <strong>Ms Jajini Susan Varghese &mdash; Consultant Oncoplastic Breast Surgeon</strong><br>
                         
                        <strong>Last updated:</strong> <?php echo esc_html( $last_updated ); ?>
                    </p>

                    <div class="legal-body-content">
                        <?php
                        if ( ! empty( trim( $page_body ) ) ) {
                            echo apply_filters( 'the_content', $page_body );
                        } else {
                        ?>
                            <p>
                                Ms Jajini Susan Varghese is committed to protecting the privacy of patients and website visitors. This policy explains what personal data we collect when you interact with us &mdash; including when you browse this Website, enquire about treatment, view the Gallery, or become a patient &mdash; and how we use, protect, and share it.
                            </p>

                            <h3>Our promises</h3>
                            <ul>
                                <li><strong>Care first:</strong> We only use your sensitive personal data to provide safe, informed treatment.</li>
                                <li><strong>No marketing with medical data:</strong> Your health information, including clinical photographs, is never used for marketing without your specific, separate consent.</li>
                                <li><strong>Your choice:</strong> We only contact you about things you've asked us about, and you can change your mind at any time.</li>
                            </ul>

                            <h3>Who we are</h3>
                            <p>
                                This Website and the practice of Ms Jajini Susan Varghese, Consultant Oncoplastic Breast Surgeon, operate from:
                            </p>
                            <p>
                                <strong>The London Breast Institute</strong><br>
                                HCA Women's Health Centre, 27–29 Harley Street, London W1G 9QP<br>
                                Tel: <a href="tel:+442070345175">+44 (0)20 7034 5175</a> &middot; Email: <a href="mailto:msvarghesespa@hcahealthcare.co.uk">msvarghesespa@hcahealthcare.co.uk</a>
                            </p>
                            <p>
                                Ms Varghese also treats patients at:<br>
                                <strong>Royal Free Hospital Private Patients Unit</strong>, Pond Street, London NW3 2QG &mdash; Tel: <a href="tel:+442073177751">+44 (0)20 7317 7751</a><br>
                                <strong>Hadley Wood Hospital</strong>, 52 Moxon Street, Barnet EN5 5TS &mdash; Tel: <a href="tel:+442045027125">+44 (0)20 4502 7125</a>
                            </p>
                            <p>
                                For data protection purposes, Ms Jajini Susan Varghese is the data controller for enquiries made through this Website and for your clinical care under her direction. Where you are treated at HCA Healthcare UK (London Breast Institute), Royal Free London NHS Foundation Trust, or Hadley Wood Hospital, that organisation is an independent or joint controller for the parts of your record it holds, and its own privacy notice applies alongside this one.
                            </p>
                            <p>
                                If you have questions about this policy or how your data is handled, contact:<br>
                                📧 <a href="mailto:msvarghesespa@hcahealthcare.co.uk">msvarghesespa@hcahealthcare.co.uk</a> &middot; 📞 <a href="tel:+442070345175">+44 (0)20 7034 5175</a>
                            </p>
                            <p class="text-muted" style="font-size:14px; font-style:italic;">
                                [ICO registration number to be added here once registered/confirmed — see checklist at the end.]
                            </p>

                            <h3>Your personal and sensitive personal data</h3>
                            <p>
                                <strong>Personal Data:</strong> information that identifies you or could be used to identify you &mdash; name, email, phone number, and similar identifiers.
                            </p>
                            <p>
                                <strong>Sensitive Personal Data (Special Category Data):</strong> more sensitive information such as medical records, clinical photographs, genetic information, and health status. We only use this data to provide your care and ensure your safety. We will usually ask for your explicit consent to collect or use it, except where the law permits or requires us to process it without consent (for example, in a medical emergency). We never use your sensitive personal data, including clinical photographs, for marketing without separate, explicit consent given specifically for that purpose.
                            </p>

                            <h3>The legal bases we rely on</h3>
                            <ul>
                                <li><strong>Consent</strong> &mdash; for example, agreeing to receive updates by email, or consenting to a clinical photograph being published on this Website.</li>
                                <li><strong>Contractual necessity</strong> &mdash; for example, using your contact and payment details to arrange and confirm a consultation.</li>
                                <li><strong>Legal obligation</strong> &mdash; for example, retaining medical records for the period required by law, or verifying ID/age where required.</li>
                                <li><strong>Legitimate interests</strong> &mdash; for example, contacting you about an enquiry you've made, or using anonymised, aggregated data to understand which pages and procedures visitors are most interested in.</li>
                                <li><strong>Vital interests / provision of healthcare (Article 9(2)(h))</strong> &mdash; processing health data as necessary to provide clinical care.</li>
                            </ul>

                            <h3>When we collect your data</h3>
                            <ul>
                                <li>When you browse this Website</li>
                                <li>When you submit the Contact / "Schedule a Consult" form</li>
                                <li>When you call, email, or message the practice</li>
                                <li>When you attend a consultation or receive treatment</li>
                                <li>When you engage with our social media (Instagram, Facebook, LinkedIn, X)</li>
                                <li>When you leave a review on a third-party platform (Google, Doctify, Top Doctors, myhealthspecialist) that we may reference or link to</li>
                                <li>When you claim treatment through a medical insurer</li>
                            </ul>

                            <h3>What personal data we collect</h3>
                            <ul>
                                <li><strong>Enquiry data:</strong> name, email address, phone number, and message content submitted via the Contact/Consult form, including which procedure or condition page prompted your enquiry, where relevant</li>
                                <li><strong>Clinical data:</strong> medical history, diagnosis, treatment records, referral letters, imaging/scan results</li>
                                <li><strong>Clinical photographs:</strong> taken as part of your medical record; separately, and only with your specific written consent, used in the Gallery, on Procedures pages, in print, or in media features</li>
                                <li><strong>Insurance data:</strong> provider and policy details, where treatment is funded privately through an insurer (we work with Aetna, Allianz Care, Aviva, Bupa, The Exeter, WPA, Vitality, Cigna, AXA PPP, and Healix, among others)</li>
                                <li><strong>Technical data:</strong> IP address, browser/device type, and pages visited, via cookies and analytics</li>
                                <li><strong>Age confirmation:</strong> this Website presents a site-wide 18+ confirmation step at header level before any page loads, given that Procedures pages and the Gallery contain genuine clinical images. We do not store your name or identity from this step &mdash; only that confirmation was given, via a session-based cookie (see Cookies, below)</li>
                            </ul>

                            <h3>How and why we use your personal data</h3>
                            <ul>
                                <li>To respond to your enquiry and arrange or manage a consultation</li>
                                <li>To provide you with information about your condition and treatment options, so you can make an informed decision</li>
                                <li>To deliver your clinical care, including liaising with hospitals, referring clinicians, and your insurer where relevant</li>
                                <li>To maintain accurate clinical records, including photographs taken for treatment and monitoring purposes</li>
                                <li>With your specific, separate consent, to use clinical photographs in the Gallery, on Procedures pages, in print, or in press/media features</li>
                                <li>To send you updates or information you've asked to receive</li>
                                <li>To understand how visitors use the Website, so we can improve it</li>
                                <li>To comply with our legal and professional obligations (GMC, CQC, and applicable record-keeping law)</li>
                            </ul>

                            <h3>Clinical photography &mdash; tiered consent</h3>
                            <p>
                                Consent to surgery is separate from consent to be photographed, which is separate again from consent to have those photographs published. We use a tiered consent model:
                            </p>
                            <ul>
                                <li><strong>Level 1 &mdash; Clinical record only:</strong> Standard for every patient; used solely for your diagnosis, treatment planning, and monitoring.</li>
                                <li><strong>Level 2 &mdash; Teaching and research:</strong> Anonymised or pseudonymised use in surgical training or academic research (including Ms Varghese's research at UCL), within professional settings only.</li>
                                <li><strong>Level 3 &mdash; Publication:</strong> Use on this Website (Gallery and/or Procedures pages), in print, or in media features. This requires a separate, specific, signed consent form &mdash; distinct from your surgical consent &mdash; setting out exactly where the image may appear, whether you're identifiable, how long it may be used, and how to withdraw consent.</li>
                            </ul>
                            <p>
                                Treatment is never conditional on agreeing to Level 3 use. Withdrawing consent stops future use but cannot retract copies already downloaded, screenshotted, printed, or shared elsewhere before withdrawal.
                            </p>
                            <p>
                                We hold signed, dated records confirming that published before-and-after images are genuine and unaltered (other than routine cropping or background removal), and every such image carries a clear statement that individual results vary, consistent with ASA/CAP Code requirements.
                            </p>

                            <h3>Protecting our clinical images from unauthorised use</h3>
                            <p>
                                The clinical photographs, before-and-after images, and other original content published on this Website &mdash; including those in the Gallery and on Procedures pages &mdash; are protected by copyright and are published only with the specific, informed consent of the patients shown.
                            </p>
                            <p>You must not:</p>
                            <ul>
                                <li>Copy, download, screenshot, scrape, or reproduce any patient photograph from this Website for use elsewhere, including on other websites, social media, forums, marketing material, or apps</li>
                                <li>Use any image from this Website to represent it as the work, patient, or result of another practitioner or clinic</li>
                                <li>Remove, crop, or alter any image in a way that misrepresents the patient, the procedure, or the outcome shown</li>
                                <li>Use automated tools (scraping, crawling, or bulk-downloading software) to extract images or content from this Website</li>
                            </ul>
                            <p>
                                Unauthorised use of these images is a breach of both copyright law and the trust our patients place in us when consenting to Level 3 publication. It may also constitute misuse of another person's likeness and personal data. We actively monitor for unauthorised reproduction of our clinical images and reserve the right to pursue copyright infringement claims, request takedowns under the relevant hosting platform's policies, and pursue other legal remedies against any individual or organisation found copying or redistributing this content without permission.
                            </p>
                            <p>
                                If you believe an image from this Website has been copied, stolen, or is being used elsewhere without authorisation, please report it to us at <a href="mailto:msvarghesespa@hcahealthcare.co.uk">msvarghesespa@hcahealthcare.co.uk</a>.
                            </p>

                            <h3>How we protect your data</h3>
                            <p>
                                We use appropriate technical and organisational measures &mdash; including encrypted storage and restricted access &mdash; to protect your data from unauthorised access, loss, or misuse. Sensitive personal data, including clinical photographs, is subject to additional access restrictions and is never used for marketing without your specific consent.
                            </p>

                            <h3>How long we keep your data</h3>
                            <ul>
                                <li><strong>Clinical records:</strong> a minimum of 8 years from the end of treatment for adult patients, in line with NHS Records Management Code of Practice benchmarks (longer for certain records, e.g. those relating to minors)</li>
                                <li><strong>Contact form enquiries that don't lead to a booking:</strong> retained for up to 12 months, then deleted</li>
                                <li><strong>Level 3 (published) clinical photographs:</strong> retained until consent is withdrawn or the purpose for which they were published ends</li>
                                <li><strong>Analytics data:</strong> retained per the relevant tool's default settings</li>
                            </ul>

                            <h3>Cookies &amp; similar technologies</h3>
                            <p>
                                This Website uses cookies to operate correctly and to understand how it's used.
                            </p>
                            <ul>
                                <li><strong>Strictly necessary</strong> &mdash; e.g. the session cookie that remembers your 18+ age confirmation so you aren't asked again on every page during your visit; core site-functionality cookies</li>
                                <li><strong>Analytics</strong> &mdash; Google Analytics (via Google Site Kit), to understand visitor numbers and behaviour</li>
                                <li><strong>Embedded third-party content</strong> &mdash; YouTube videos (media features) and social sharing buttons may set their own cookies if you interact with them</li>
                            </ul>
                            <p class="text-muted" style="font-size:14px; font-style:italic;">
                                [Confirm whether any advertising/retargeting pixels &mdash; Meta Pixel, Google Ads, TikTok, LinkedIn Insight Tag &mdash; are active on the site. If so, list them here individually, and note that Gallery/Procedures page clinical images must not be used in any paid advertising, per ASA/CAP rules &mdash; organic website use only.]
                            </p>
                            <p>
                                You can manage or block cookies through your browser settings. Where required by law, a cookie banner allowing you to accept or reject non-essential cookies is shown on your first visit.
                            </p>

                            <h3>Who we share your data with</h3>
                            <p>
                                We never sell your personal data. We share it only where necessary, with:
                            </p>
                            <ul>
                                <li>Hospitals and clinical teams involved in your care &mdash; HCA Healthcare UK, Royal Free London NHS Foundation Trust, Hadley Wood Hospital</li>
                                <li>Your GP and any other referring or treating clinicians</li>
                                <li>Your medical insurer, where you are claiming privately</li>
                                <li>Website hosting, IT, and analytics providers, acting under contract as data processors</li>
                                <li>Regulatory bodies (GMC, CQC), where legally required</li>
                                <li>Professional advisers (legal, accountancy), where necessary</li>
                            </ul>

                            <h3>What are your rights?</h3>
                            <p>You have the right to:</p>
                            <ul>
                                <li>Access the personal data we hold about you</li>
                                <li>Correct inaccurate or out-of-date data</li>
                                <li>Request deletion of your data, where we're not required to keep it for legal reasons</li>
                                <li>Object to or restrict certain processing, including direct marketing</li>
                                <li>Withdraw consent at any time, for anything based on consent &mdash; including Level 3 photograph use, without affecting the lawfulness of processing carried out before withdrawal</li>
                                <li>Request data portability, where feasible</li>
                                <li>Complain to the Information Commissioner's Office (ICO) &mdash; Wycliffe House, Water Lane, Wilmslow, Cheshire SK9 5AF &middot; 0303 123 1113 &middot; <a href="https://ico.org.uk" target="_blank" rel="noopener">ico.org.uk</a></li>
                            </ul>
                            <p>
                                To exercise any of these rights, contact us using the details above. We will respond within one month, as required by law.
                            </p>

                            <h3>How to stop marketing messages</h3>
                            <ul>
                                <li>Click "unsubscribe" on any marketing email</li>
                                <li>Reply directly to any marketing email asking to be removed</li>
                                <li>Contact us directly using the details above</li>
                            </ul>
                            <p class="text-muted" style="font-size:14px;">
                                <em>This will not affect essential communications, such as appointment confirmations or clinical follow-up.</em>
                            </p>

                            <h3>Children</h3>
                            <p>
                                We do not knowingly collect personal data from anyone under 18. The Gallery and Procedures pages contain genuine clinical images that may include nudity and are age-gated site-wide, as described above. If you believe we hold data relating to a child, please contact us.
                            </p>

                            <h3>Changes to this policy</h3>
                            <p>
                                We may update this policy from time to time to reflect changes in law or our practices. The "Last updated" date at the top shows when it was last revised.
                            </p>

                            <h3>Complaints</h3>
                            <p>
                                If you're unhappy with how your data has been handled and our response hasn't resolved your concern, you can report it to the ICO at <a href="https://ico.org.uk" target="_blank" rel="noopener">ico.org.uk</a>.
                            </p>

                            <h3>Any questions?</h3>
                            <p>
                                Contact Ms Jajini Susan Varghese's practice at:<br>
                                📧 <a href="mailto:msvarghesespa@hcahealthcare.co.uk">msvarghesespa@hcahealthcare.co.uk</a> &middot; 📞 <a href="tel:+442070345175">+44 (0)20 7034 5175</a><br>
                                The London Breast Institute, HCA Women's Health Centre, 27–29 Harley Street, London W1G 9QP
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
